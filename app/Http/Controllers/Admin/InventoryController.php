<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Policies\InventoryPolicy;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;
use Throwable;

class InventoryController extends Controller
{
    public function index(): View
    {
        $this->authorize(
            'viewAny',
            [InventoryPolicy::class, Product::class]
        );

        $products = Product::query()
            ->with('category')
            ->orderBy('name')
            ->get();

        $categories = Category::query()
            ->where('is_visible', true)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        return view('admin.inventory', [
            'products' => $products,
            'categories' => $categories,
        ]);
    }

    public function update(
        Request $request,
        Product $product
    ): JsonResponse {
        $this->authorize(
            'update',
            [InventoryPolicy::class, $product]
        );

        $validated = $request->validate([
            'stock' => [
                'required',
                'integer',
                'min:0',
            ],
        ]);

        try {
            $result = DB::transaction(function () use (
                $product,
                $validated
            ) {
                $lockedProduct = Product::query()
                    ->whereKey($product->getKey())
                    ->lockForUpdate()
                    ->firstOrFail();

                $oldStock = (int) $lockedProduct->stock;
                $newStock = (int) $validated['stock'];

                $lockedProduct->update([
                    'stock' => $newStock,
                ]);

                return [
                    'product' => $lockedProduct,
                    'old_stock' => $oldStock,
                    'new_stock' => (int) $lockedProduct->stock,
                ];
            });

            return response()->json([
                'message' => 'تم تحديث كمية المخزون بنجاح.',
                'product' => [
                    'id' => $result['product']->id,
                    'stock' => $result['new_stock'],
                ],
                'old_stock' => $result['old_stock'],
                'new_stock' => $result['new_stock'],
            ]);
        } catch (Throwable $e) {
            Log::error('Inventory update failed.', [
                'product_id' => $product->id,
                'user_id' => $request->user()?->id,
                'exception' => $e,
            ]);

            return response()->json([
                'message' => 'حدث خطأ أثناء تحديث المخزون.',
            ], 500);
        }
    }

    public function adjust(
        Request $request,
        Product $product
    ): JsonResponse {
        $this->authorize(
            'update',
            [InventoryPolicy::class, $product]
        );

        $validated = $request->validate([
            'amount' => [
                'required',
                'integer',
                'not_in:0',
            ],
        ]);

        try {
            $result = DB::transaction(function () use (
                $product,
                $validated
            ) {
                $lockedProduct = Product::query()
                    ->whereKey($product->getKey())
                    ->lockForUpdate()
                    ->firstOrFail();

                $oldStock = (int) $lockedProduct->stock;
                $amount = (int) $validated['amount'];
                $newStock = $oldStock + $amount;

                if ($newStock < 0) {
                    return [
                        'invalid' => true,
                        'old_stock' => $oldStock,
                        'new_stock' => $newStock,
                    ];
                }

                $lockedProduct->update([
                    'stock' => $newStock,
                ]);

                return [
                    'invalid' => false,
                    'product' => $lockedProduct,
                    'old_stock' => $oldStock,
                    'new_stock' => (int) $lockedProduct->stock,
                ];
            });

            if ($result['invalid']) {
                return response()->json([
                    'message' => 'ما يصير المخزون يصير أقل من صفر.',
                ], 422);
            }

            return response()->json([
                'message' => 'تم تحديث المخزون بنجاح.',
                'product' => [
                    'id' => $result['product']->id,
                    'stock' => $result['new_stock'],
                ],
                'old_stock' => $result['old_stock'],
                'new_stock' => $result['new_stock'],
            ]);
        } catch (Throwable $e) {
            Log::error('Inventory adjustment failed.', [
                'product_id' => $product->id,
                'user_id' => $request->user()?->id,
                'exception' => $e,
            ]);

            return response()->json([
                'message' => 'حدث خطأ أثناء تعديل المخزون.',
            ], 500);
        }
    }
}
