<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreCouponRequest;
use App\Http\Requests\Admin\UpdateCouponRequest;
use App\Models\Coupon;
use App\Models\CouponUsage;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class CouponController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Index
    |--------------------------------------------------------------------------
    */

    public function index(Request $request): View
    {
        $validated = $request->validate([
            'search' => [
                'nullable',
                'string',
                'max:30',
            ],

            'status' => [
                'nullable',
                'in:active,scheduled,expired,disabled,exhausted',
            ],
        ]);

        $search = isset($validated['search'])
            ? trim($validated['search'])
            : null;

        $status = $validated['status'] ?? null;

        $query = Coupon::query()
            ->withCount('usages');

        /*
        |--------------------------------------------------------------------------
        | Search
        |--------------------------------------------------------------------------
        */

        if ($search !== null && $search !== '') {
            $query->where(
                'code',
                'like',
                '%' . strtoupper($search) . '%'
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Status Filter
        |--------------------------------------------------------------------------
        */

        if ($status !== null) {
            $this->applyStatusFilter(
                $query,
                $status
            );
        }

        $coupons = $query
            ->latest()
            ->paginate(20)
            ->withQueryString();

        /*
        |--------------------------------------------------------------------------
        | Statistics
        |--------------------------------------------------------------------------
        */

        $now = now();

        $totalCoupons = Coupon::query()
            ->count();

        $activeCoupons = Coupon::query()
            ->where('is_enabled', true)
            ->where('starts_at', '<=', $now)
            ->where('ends_at', '>=', $now)
            ->whereColumn(
                'usage_count',
                '<',
                'usage_limit'
            )
            ->count();

        $scheduledCoupons = Coupon::query()
            ->where('is_enabled', true)
            ->where('starts_at', '>', $now)
            ->count();

        $totalUsages = CouponUsage::query()
            ->count();

        $totalDiscount = CouponUsage::query()
            ->sum('discount_amount');

        return view('admin.coupons', [
            'coupons' => $coupons,
            'search' => $search,
            'status' => $status,

            'stats' => [
                'total' => $totalCoupons,
                'active' => $activeCoupons,
                'scheduled' => $scheduledCoupons,
                'usages' => $totalUsages,
                'discount' => (int) $totalDiscount,
            ],
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | Store
    |--------------------------------------------------------------------------
    */

    public function store(
        StoreCouponRequest $request
    ): RedirectResponse {
        $validated = $request->validated();

        $startsAt = $this->parseDate(
            $validated['starts_at']
        );

        $endsAt = $this->parseDate(
            $validated['ends_at'],
            true
        );

        DB::transaction(function () use (
            $validated,
            $startsAt,
            $endsAt
        ): void {
            Coupon::create([
                'code' => $this->normalizeCode(
                    $validated['code']
                ),

                'type' =>
                    $validated['type'],

                'value' =>
                    (int) $validated['value'],

                'minimum_order' =>
                    (int) $validated['minimum_order'],

                'usage_limit' =>
                    (int) $validated['usage_limit'],

                'usage_count' =>
                    0,

                'customer_usage_limit' =>
                    (int) $validated[
                        'customer_usage_limit'
                    ],

                'starts_at' =>
                    $startsAt,

                'ends_at' =>
                    $endsAt,

                'is_enabled' =>
                    true,
            ]);
        });

        return redirect()
            ->route('admin.coupons.index')
            ->with(
                'success',
                'تم إنشاء الكوبون بنجاح.'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | Update
    |--------------------------------------------------------------------------
    */

    public function update(
        UpdateCouponRequest $request,
        Coupon $coupon
    ): RedirectResponse {
        $validated = $request->validated();

        DB::transaction(function () use (
            $validated,
            $coupon
        ): void {
            /*
             * Lock the coupon before checking usage or changing
             * any of its business-critical fields.
             */
            $coupon = Coupon::query()
                ->lockForUpdate()
                ->findOrFail(
                    $coupon->getKey()
                );

            $actualUsage = CouponUsage::query()
                ->where(
                    'coupon_id',
                    $coupon->getKey()
                )
                ->count();

            $startsAt = $this->parseDate(
                $validated['starts_at']
            );

            $endsAt = $this->parseDate(
                $validated['ends_at'],
                true
            );

            /*
             * Once a coupon has been used, its financial identity
             * must remain immutable.
             *
             * Dates may still be changed.
             */
            if ($actualUsage > 0) {
                $changedLockedField =
                    $this->normalizeCode(
                        $validated['code']
                    ) !== $coupon->code
                    ||
                    $validated['type'] !==
                        $coupon->type
                    ||
                    (int) $validated['value'] !==
                        (int) $coupon->value
                    ||
                    (int) $validated['minimum_order'] !==
                        (int) $coupon->minimum_order
                    ||
                    (int) $validated['usage_limit'] !==
                        (int) $coupon->usage_limit
                    ||
                    (int) $validated[
                        'customer_usage_limit'
                    ] !==
                        (int) $coupon->customer_usage_limit;

                if ($changedLockedField) {
                    throw ValidationException::withMessages([
                        'code' =>
                            'لا يمكن تعديل بيانات الكوبون الأساسية بعد استخدامه.',
                    ]);
                }

                /*
                 * Never reduce the usage limit below actual usage.
                 */
                if (
                    (int) $validated['usage_limit']
                    < $actualUsage
                ) {
                    throw ValidationException::withMessages([
                        'usage_limit' =>
                            'حد الاستخدام لا يمكن أن يكون أقل من عدد مرات استخدام الكوبون الحالية.',
                    ]);
                }

                $coupon->update([
                    'starts_at' =>
                        $startsAt,

                    'ends_at' =>
                        $endsAt,
                ]);

                return;
            }

            /*
             * Unused coupon: all editable fields are allowed.
             */
            $coupon->update([
                'code' =>
                    $this->normalizeCode(
                        $validated['code']
                    ),

                'type' =>
                    $validated['type'],

                'value' =>
                    (int) $validated['value'],

                'minimum_order' =>
                    (int) $validated['minimum_order'],

                'usage_limit' =>
                    (int) $validated['usage_limit'],

                'customer_usage_limit' =>
                    (int) $validated[
                        'customer_usage_limit'
                    ],

                'starts_at' =>
                    $startsAt,

                'ends_at' =>
                    $endsAt,
            ]);
        });

        return redirect()
            ->route('admin.coupons.index')
            ->with(
                'success',
                'تم تحديث الكوبون بنجاح.'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | Toggle
    |--------------------------------------------------------------------------
    */

    public function toggle(
        Request $request,
        Coupon $coupon
    ): RedirectResponse {
        $enabled = DB::transaction(
            function () use ($coupon): bool {
                $coupon = Coupon::query()
                    ->lockForUpdate()
                    ->findOrFail(
                        $coupon->getKey()
                    );

                $now = now();

                /*
                 * Disabling is always allowed.
                 */
                if ($coupon->is_enabled) {
                    $coupon->update([
                        'is_enabled' => false,
                    ]);

                    return false;
                }

                /*
                 * A coupon cannot be re-enabled if it has expired.
                 */
                if ($now->gt($coupon->ends_at)) {
                    throw ValidationException::withMessages([
                        'coupon' =>
                            'لا يمكن تفعيل كوبون انتهت مدة صلاحيته.',
                    ]);
                }

                /*
                 * A coupon cannot be enabled when its usage limit
                 * has already been reached.
                 */
                if (
                    $coupon->usage_count >=
                    $coupon->usage_limit
                ) {
                    throw ValidationException::withMessages([
                        'coupon' =>
                            'لا يمكن تفعيل كوبون استنفد حد الاستخدام.',
                    ]);
                }

                $coupon->update([
                    'is_enabled' => true,
                ]);

                return true;
            }
        );

        return back()->with(
            'success',
            $enabled
                ? 'تم تفعيل الكوبون.'
                : 'تم تعطيل الكوبون.'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Show
    |--------------------------------------------------------------------------
    */

    public function show(
        Request $request,
        string $coupon
    ): View {
        $coupon = Coupon::withTrashed()
            ->findOrFail($coupon);

        $validated = $request->validate([
            'search' => [
                'nullable',
                'string',
                'max:255',
            ],
        ]);

        $search = isset($validated['search'])
            ? trim($validated['search'])
            : null;

        /*
        |--------------------------------------------------------------------------
        | Usage Query
        |--------------------------------------------------------------------------
        */

        $usageQuery = $coupon
            ->usages()
            ->with([
                'user',
                'order',
            ]);

        if ($search !== null && $search !== '') {
            $usageQuery->where(function (
                Builder $query
            ) use ($search): void {
                $query
                    ->where(
                        'customer_name',
                        'like',
                        '%' . $search . '%'
                    )
                    ->orWhere(
                        'customer_phone',
                        'like',
                        '%' . $search . '%'
                    )
                    ->orWhere(
                        'customer_email',
                        'like',
                        '%' . $search . '%'
                    )
                    ->orWhereHas(
                        'order',
                        function (
                            Builder $orderQuery
                        ) use ($search): void {
                            $orderQuery->where(
                                'order_number',
                                'like',
                                '%' . $search . '%'
                            );
                        }
                    );
            });
        }

        $usages = $usageQuery
            ->latest('used_at')
            ->paginate(20)
            ->withQueryString();

        /*
        |--------------------------------------------------------------------------
        | Usage Statistics
        |--------------------------------------------------------------------------
        */

        $usageStatsQuery = CouponUsage::query()
            ->where(
                'coupon_id',
                $coupon->getKey()
            );

        $usageCount = (clone $usageStatsQuery)
            ->count();

        $totalDiscount = (clone $usageStatsQuery)
            ->sum('discount_amount');

        $uniqueCustomers = (clone $usageStatsQuery)
            ->whereNotNull('user_id')
            ->distinct('user_id')
            ->count('user_id');

        return view('admin.coupons.show', [
            'coupon' => $coupon,

            'usages' => $usages,

            'search' => $search,

            'usageStats' => [
                'count' =>
                    $usageCount,

                'discount' =>
                    (int) $totalDiscount,

                'customers' =>
                    $uniqueCustomers,
            ],
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | Destroy
    |--------------------------------------------------------------------------
    */

    public function destroy(
        Coupon $coupon
    ): RedirectResponse {
        DB::transaction(function () use ($coupon): void {
            $coupon = Coupon::query()
                ->lockForUpdate()
                ->findOrFail(
                    $coupon->getKey()
                );

            /*
             * Soft delete the coupon only.
             *
             * Usage history must remain intact.
             */
            $coupon->delete();
        });

        return redirect()
            ->route('admin.coupons.index')
            ->with(
                'success',
                'تم حذف الكوبون.'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | Status Filter
    |--------------------------------------------------------------------------
    */

    private function applyStatusFilter(
        Builder $query,
        string $status
    ): void {
        $now = now();

        match ($status) {
            'disabled' => $query
                ->where(
                    'is_enabled',
                    false
                ),

            'scheduled' => $query
                ->where(
                    'is_enabled',
                    true
                )
                ->where(
                    'starts_at',
                    '>',
                    $now
                ),

            'expired' => $query
                ->where(
                    'is_enabled',
                    true
                )
                ->where(
                    'starts_at',
                    '<=',
                    $now
                )
                ->where(
                    'ends_at',
                    '<',
                    $now
                ),

            'exhausted' => $query
                ->where(
                    'is_enabled',
                    true
                )
                ->where(
                    'starts_at',
                    '<=',
                    $now
                )
                ->where(
                    'ends_at',
                    '>=',
                    $now
                )
                ->whereColumn(
                    'usage_count',
                    '>=',
                    'usage_limit'
                ),

            'active' => $query
                ->where(
                    'is_enabled',
                    true
                )
                ->where(
                    'starts_at',
                    '<=',
                    $now
                )
                ->where(
                    'ends_at',
                    '>=',
                    $now
                )
                ->whereColumn(
                    'usage_count',
                    '<',
                    'usage_limit'
                ),

            default => null,
        };
    }

    /*
    |--------------------------------------------------------------------------
    | Helpers
    |--------------------------------------------------------------------------
    */

    private function normalizeCode(
        string $code
    ): string {
        return strtoupper(
            trim($code)
        );
    }

    private function parseDate(
        string $date,
        bool $endOfDay = false
    ): Carbon {
        $carbon = Carbon::createFromFormat(
            'Y-m-d',
            $date,
            config('app.timezone')
        );

        return $endOfDay
            ? $carbon->endOfDay()
            : $carbon->startOfDay();
    }
}

