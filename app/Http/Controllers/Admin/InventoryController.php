<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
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
        $this->authorize('inventory.viewAny');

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
        $this->authorize('inventory.update', $product);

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
            ): array {
                $lockedProduct = Product::query()
                    ->whereKey($product->getKey())
                    ->lockForUpdate()
                    ->firstOrFail();

                $oldStock = (int) $lockedProduct->stock;
                $reservedStock = max(
                    0,
                    (int) $lockedProduct->reserved_stock
                );
                $newStock = (int) $validated['stock'];

                if ($newStock < $reservedStock) {
                    return [
                        'invalid' => true,
                        'old_stock' => $oldStock,
                        'new_stock' => $newStock,
                        'reserved_stock' => $reservedStock,
                    ];
                }

                $lockedProduct->stock = $newStock;
                $lockedProduct->save();

                return [
                    'invalid' => false,
                    'product' => $lockedProduct,
                    'old_stock' => $oldStock,
                    'new_stock' => (int) $lockedProduct->stock,
                    'reserved_stock' => $reservedStock,
                ];
            });

            if ($result['invalid']) {
                return response()->json([
                    'message' => 'لا يمكن أن يكون المخزون أقل من الكمية المحجوزة للطلبات.',
                    'reserved_stock' => $result['reserved_stock'],
                    'available_stock' => max(
                        0,
                        $result['old_stock'] - $result['reserved_stock']
                    ),
                ], 422);
            }

            return response()->json([
                'message' => 'تم تحديث كمية المخزون بنجاح.',
                'product' => [
                    'id' => $result['product']->id,
                    'stock' => $result['new_stock'],
                    'reserved_stock' => $result['reserved_stock'],
                    'available_stock' => max(
                        0,
                        $result['new_stock'] - $result['reserved_stock']
                    ),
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
        $this->authorize('inventory.update', $product);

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
            ): array {
                $lockedProduct = Product::query()
                    ->whereKey($product->getKey())
                    ->lockForUpdate()
                    ->firstOrFail();

                $oldStock = (int) $lockedProduct->stock;
                $reservedStock = max(
                    0,
                    (int) $lockedProduct->reserved_stock
                );
                $amount = (int) $validated['amount'];
                $newStock = $oldStock + $amount;

                if ($newStock < $reservedStock) {
                    return [
                        'invalid' => true,
                        'old_stock' => $oldStock,
                        'new_stock' => $newStock,
                        'reserved_stock' => $reservedStock,
                    ];
                }

                $lockedProduct->stock = $newStock;
                $lockedProduct->save();

                return [
                    'invalid' => false,
                    'product' => $lockedProduct,
                    'old_stock' => $oldStock,
                    'new_stock' => (int) $lockedProduct->stock,
                    'reserved_stock' => $reservedStock,
                ];
            });

            if ($result['invalid']) {
                return response()->json([
                    'message' => 'لا يمكن أن يكون المخزون أقل من الكمية المحجوزة للطلبات.',
                    'reserved_stock' => $result['reserved_stock'],
                    'available_stock' => max(
                        0,
                        $result['old_stock'] - $result['reserved_stock']
                    ),
                ], 422);
            }

            return response()->json([
                'message' => 'تم تعديل المخزون بنجاح.',
                'product' => [
                    'id' => $result['product']->id,
                    'stock' => $result['new_stock'],
                    'reserved_stock' => $result['reserved_stock'],
                    'available_stock' => max(
                        0,
                        $result['new_stock'] - $result['reserved_stock']
                    ),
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
