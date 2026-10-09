<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Discount;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Throwable;

class DiscountController extends Controller
{
    private const TYPES = [
        'percentage',
        'fixed',
    ];

    public function index(): View
    {
        $this->authorize('viewAny', Discount::class);

        $discounts = Discount::query()
            ->with([
                'product:id,name,sku,price,image_path,icon',
            ])
            ->latest()
            ->get();

        $products = Product::query()
            ->select([
                'id',
                'name',
                'sku',
                'price',
                'image_path',
                'icon',
            ])
            ->orderBy('name')
            ->get();

        return view('admin.discounts', [
            'discounts' => $discounts,
            'products' => $products,
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $this->authorize('create', Discount::class);

        $validated = $this->validateDiscount($request);

        $startsAt = Carbon::createFromFormat(
            'Y-m-d',
            $validated['start_date'],
            config('app.timezone')
        )->startOfDay();

        $endsAt = Carbon::createFromFormat(
            'Y-m-d',
            $validated['end_date'],
            config('app.timezone')
        )->endOfDay();

        try {
            $discount = DB::transaction(function () use (
                $validated,
                $startsAt,
                $endsAt
            ) {
                /*
                 * Lock the product first.
                 *
                 * All discount operations for the same product
                 * use this lock before checking overlaps.
                 */
                $product = Product::query()
                    ->whereKey($validated['product_id'])
                    ->lockForUpdate()
                    ->firstOrFail();

                $this->validateDiscountValue(
                    $validated['type'],
                    (int) $validated['value'],
                    (int) $product->price
                );

                $this->ensureNoOverlap(
                    $product->id,
                    $startsAt,
                    $endsAt
                );

                return Discount::create([
                    'product_id' => $product->id,
                    'type' => $validated['type'],
                    'value' => (int) $validated['value'],
                    'starts_at' => $startsAt,
                    'ends_at' => $endsAt,
                    'is_enabled' => true,
                ]);
            });

            return response()->json([
                'message' => 'تم إنشاء الخصم بنجاح.',
                'discount' => $discount->load('product'),
            ], 201);
        } catch (ValidationException $e) {
            throw $e;
        } catch (Throwable $e) {
            Log::error('Discount creation failed.', [
                'product_id' =>
                    $validated['product_id'] ?? null,

                'user_id' =>
                    $request->user()?->id,

                'exception' => $e,
            ]);

            return response()->json([
                'message' => 'تعذر إنشاء الخصم.',
            ], 500);
        }
    }

    public function update(
        Request $request,
        Discount $discount
    ): JsonResponse {
        $this->authorize('update', $discount);

        $validated = $this->validateDiscount($request);

        $startsAt = Carbon::createFromFormat(
            'Y-m-d',
            $validated['start_date'],
            config('app.timezone')
        )->startOfDay();

        $endsAt = Carbon::createFromFormat(
            'Y-m-d',
            $validated['end_date'],
            config('app.timezone')
        )->endOfDay();

        try {
            $updatedDiscount = DB::transaction(
                function () use (
                    $discount,
                    $validated,
                    $startsAt,
                    $endsAt
                ) {
                    /*
                     * Lock the target product first.
                     *
                     * This matches the locking strategy used by
                     * store() and toggle() when enabling a discount.
                     */
                    $lockedProduct = Product::query()
                        ->whereKey($validated['product_id'])
                        ->lockForUpdate()
                        ->firstOrFail();

                    /*
                     * Then lock the discount itself.
                     */
                    $lockedDiscount = Discount::query()
                        ->whereKey($discount->getKey())
                        ->lockForUpdate()
                        ->firstOrFail();

                    $this->validateDiscountValue(
                        $validated['type'],
                        (int) $validated['value'],
                        (int) $lockedProduct->price
                    );

                    $this->ensureNoOverlap(
                        $lockedProduct->id,
                        $startsAt,
                        $endsAt,
                        $lockedDiscount->id
                    );

                    $lockedDiscount->update([
                        'product_id' =>
                            $lockedProduct->id,

                        'type' =>
                            $validated['type'],

                        'value' =>
                            (int) $validated['value'],

                        'starts_at' =>
                            $startsAt,

                        'ends_at' =>
                            $endsAt,
                    ]);

                    return $lockedDiscount
                        ->fresh()
                        ->load('product');
                }
            );

            return response()->json([
                'message' => 'تم تعديل الخصم بنجاح.',
                'discount' => $updatedDiscount,
            ]);
        } catch (ValidationException $e) {
            throw $e;
        } catch (Throwable $e) {
            Log::error('Discount update failed.', [
                'discount_id' =>
                    $discount->id,

                'user_id' =>
                    $request->user()?->id,

                'exception' => $e,
            ]);

            return response()->json([
                'message' => 'تعذر تعديل الخصم.',
            ], 500);
        }
    }

    public function destroy(
        Request $request,
        Discount $discount
    ): JsonResponse {
        $this->authorize('delete', $discount);

        $discountId = $discount->id;

        try {
            DB::transaction(function () use ($discount) {
                $lockedDiscount = Discount::query()
                    ->whereKey($discount->getKey())
                    ->lockForUpdate()
                    ->firstOrFail();

                $lockedDiscount->delete();
            });

            return response()->json([
                'message' => 'تم حذف الخصم بنجاح.',
                'id' => $discountId,
            ]);
        } catch (Throwable $e) {
            Log::error('Discount deletion failed.', [
                'discount_id' =>
                    $discountId,

                'user_id' =>
                    $request->user()?->id,

                'exception' => $e,
            ]);

            return response()->json([
                'message' => 'تعذر حذف الخصم.',
            ], 500);
        }
    }

    public function toggle(
        Request $request,
        Discount $discount
    ): JsonResponse {
        $this->authorize('toggle', $discount);

        try {
            $result = DB::transaction(
                function () use ($discount) {
                    /*
                     * Lock the discount first so its current state
                     * cannot change while this operation is running.
                     */
                    $lockedDiscount = Discount::query()
                        ->whereKey($discount->getKey())
                        ->lockForUpdate()
                        ->firstOrFail();

                    $now = now();

                    /*
                     * Expired discounts cannot be enabled again.
                     */
                    if (
                        $now->gt(
                            $lockedDiscount->ends_at
                        )
                    ) {
                        if ($lockedDiscount->is_enabled) {
                            $lockedDiscount->update([
                                'is_enabled' => false,
                            ]);
                        }

                        throw ValidationException::withMessages([
                            'discount' =>
                                'هذا الخصم انتهت مدته ولا يمكن تشغيله مرة أخرى.',
                        ]);
                    }

                    /*
                     * If currently enabled, simply disable it.
                     */
                    if ($lockedDiscount->is_enabled) {
                        $lockedDiscount->update([
                            'is_enabled' => false,
                        ]);

                        return $lockedDiscount->fresh();
                    }

                    /*
                     * To enable it, lock the product before checking
                     * overlapping active discounts.
                     */
                    $lockedProduct = Product::query()
                        ->whereKey(
                            $lockedDiscount->product_id
                        )
                        ->lockForUpdate()
                        ->firstOrFail();

                    $this->ensureNoOverlap(
                        $lockedProduct->id,
                        $lockedDiscount->starts_at,
                        $lockedDiscount->ends_at,
                        $lockedDiscount->id
                    );

                    $lockedDiscount->update([
                        'is_enabled' => true,
                    ]);

                    return $lockedDiscount->fresh();
                }
            );

            $isEnabled = (bool) $result->is_enabled;

            return response()->json([
                'message' => $isEnabled
                    ? 'تم تشغيل الخصم.'
                    : 'تم إيقاف الخصم.',

                'is_enabled' =>
                    $isEnabled,
            ]);
        } catch (ValidationException $e) {
            throw $e;
        } catch (Throwable $e) {
            Log::error('Discount toggle failed.', [
                'discount_id' =>
                    $discount->id,

                'user_id' =>
                    $request->user()?->id,

                'exception' => $e,
            ]);

            return response()->json([
                'message' => 'تعذر تغيير حالة الخصم.',
            ], 500);
        }
    }

    /**
     * Validate common discount input.
     */
    private function validateDiscount(
        Request $request
    ): array {
        return $request->validate([
            'product_id' => [
                'required',
                'string',
                'exists:products,id',
            ],

            'type' => [
                'required',
                Rule::in(self::TYPES),
            ],

            'value' => [
                'required',
                'integer',
                'min:1',
            ],

            'start_date' => [
                'required',
                'date_format:Y-m-d',
            ],

            'end_date' => [
                'required',
                'date_format:Y-m-d',
                'after_or_equal:start_date',
            ],
        ]);
    }

    /**
     * Validate discount value against the product price.
     */
    private function validateDiscountValue(
        string $type,
        int $value,
        int $productPrice
    ): void {
        if (
            $type === 'percentage' &&
            $value > 100
        ) {
            throw ValidationException::withMessages([
                'value' =>
                    'نسبة الخصم لا يمكن أن تتجاوز 100%.',
            ]);
        }

        if (
            $type === 'fixed' &&
            $value >= $productPrice
        ) {
            throw ValidationException::withMessages([
                'value' =>
                    'قيمة الخصم يجب أن تكون أقل من سعر المنتج.',
            ]);
        }
    }

    /**
     * Ensure there is no enabled discount overlapping
     * the requested period for the product.
     */
    private function ensureNoOverlap(
        string|int $productId,
        Carbon $startsAt,
        Carbon $endsAt,
        string|int|null $ignoreDiscountId = null
    ): void {
        $overlapping = Discount::query()
            ->where(
                'product_id',
                $productId
            )
            ->where(
                'is_enabled',
                true
            )
            ->when(
                $ignoreDiscountId !== null,
                fn ($query) => $query->where(
                    'id',
                    '!=',
                    $ignoreDiscountId
                )
            )
            ->where(
                'starts_at',
                '<=',
                $endsAt
            )
            ->where(
                'ends_at',
                '>=',
                $startsAt
            )
            ->exists();

        if ($overlapping) {
            throw ValidationException::withMessages([
                'start_date' =>
                    'يوجد خصم آخر متداخل مع هذه المدة لهذا المنتج.',
            ]);
        }
    }
}
