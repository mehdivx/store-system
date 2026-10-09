<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Throwable;

class ProductController extends Controller
{
    public function index(): View
    {
        $this->authorize('viewAny', Product::class);

        $products = Product::query()
            ->with('category')
            ->latest()
            ->get();

        $categories = Category::query()
            ->where('is_visible', true)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        return view('admin.products', [
            'products' => $products,
            'categories' => $categories,
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $this->authorize('create', Product::class);

        $validated = $request->validate([
            'category_id' => [
                'required',
                'string',
                'exists:categories,id',
            ],

            'name' => [
                'required',
                'string',
                'min:2',
                'max:255',
            ],

            'description' => [
                'nullable',
                'string',
                'max:5000',
            ],

            'sku' => [
                'nullable',
                'string',
                'max:100',
                'unique:products,sku',
            ],

            'price' => [
                'required',
                'integer',
                'min:0',
            ],

            'old_price' => [
                'nullable',
                'integer',
                'min:0',
                'gte:price',
            ],

            'stock' => [
                'required',
                'integer',
                'min:0',
            ],

            'icon' => [
                'nullable',
                'string',
                'max:50',
            ],

            'is_featured' => [
                'boolean',
            ],

            'is_visible' => [
                'boolean',
            ],

            'image' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
            ],
        ]);

        $imagePath = null;

        try {
            /*
             * Store the image before the database transaction.
             * If the transaction fails, the catch block removes it.
             */
            if ($request->hasFile('image')) {
                $imagePath = $request->file('image')
                    ->store('products', 'public');

                if ($imagePath === false) {
                    throw new \RuntimeException(
                        'Failed to store product image.'
                    );
                }
            }

            $product = DB::transaction(function () use (
                $validated,
                $imagePath
            ) {
                return Product::create([
                    'category_id' => $validated['category_id'],

                    'name' => trim($validated['name']),

                    'slug' => $this->generateUniqueSlug(
                        $validated['name']
                    ),

                    'description' => isset($validated['description'])
                        ? trim($validated['description'])
                        : null,

                    'sku' => isset($validated['sku'])
                        ? trim($validated['sku'])
                        : null,

                    'price' => $validated['price'],

                    'old_price' => $validated['old_price'] ?? null,

                    'stock' => $validated['stock'],

                    'image_path' => $imagePath,

                    'icon' => isset($validated['icon'])
                        ? trim($validated['icon'])
                        : null,

                    'is_featured' => $validated['is_featured'] ?? false,

                    'is_visible' => $validated['is_visible'] ?? true,
                ]);
            });

            $imagePath = null;

            $product->load('category');

            return response()->json([
                'message' => 'تم إنشاء المنتج بنجاح.',
                'product' => $product,
            ], 201);
        } catch (Throwable $e) {
            /*
             * The database transaction may have failed after the
             * image was stored. Remove the orphaned file.
             */
            if ($imagePath !== null) {
                Storage::disk('public')->delete($imagePath);
            }

            Log::error('Product creation failed.', [
                'user_id' => $request->user()?->id,
                'exception' => $e,
            ]);

            return response()->json([
                'message' => 'حدث خطأ أثناء إنشاء المنتج.',
            ], 500);
        }
    }

    public function update(
        Request $request,
        Product $product
    ): JsonResponse {
        $this->authorize('update', $product);

        $validated = $request->validate([
            'category_id' => [
                'required',
                'string',
                'exists:categories,id',
            ],

            'name' => [
                'required',
                'string',
                'min:2',
                'max:255',
            ],

            'description' => [
                'nullable',
                'string',
                'max:5000',
            ],

            'sku' => [
                'nullable',
                'string',
                'max:100',
                'unique:products,sku,' . $product->id,
            ],

            'price' => [
                'required',
                'integer',
                'min:0',
            ],

            'old_price' => [
                'nullable',
                'integer',
                'min:0',
                'gte:price',
            ],

            'stock' => [
                'required',
                'integer',
                'min:0',
            ],

            'icon' => [
                'nullable',
                'string',
                'max:50',
            ],

            'is_featured' => [
                'boolean',
            ],

            'is_visible' => [
                'boolean',
            ],

            'image' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
            ],
        ]);

        $newImagePath = null;

        try {
            $result = DB::transaction(function () use (
                $validated,
                $request,
                $product,
                &$newImagePath
            ) {
                /*
                 * Lock the actual database row first.
                 * This is important because stock, price and image
                 * data may be changed by another request concurrently.
                 */
                $lockedProduct = Product::query()
                    ->whereKey($product->getKey())
                    ->lockForUpdate()
                    ->firstOrFail();

                /*
                 * Capture the old image only after acquiring the lock.
                 * This prevents using a stale image path.
                 */
                $oldImagePath = $lockedProduct->image_path;

                $name = trim($validated['name']);

                $nameChanged =
                    $lockedProduct->name !== $name;

                if ($request->hasFile('image')) {
                    $newImagePath = $request->file('image')
                        ->store('products', 'public');

                    if ($newImagePath === false) {
                        throw new \RuntimeException(
                            'Failed to store product image.'
                        );
                    }
                }

                $lockedProduct->update([
                    'category_id' => $validated['category_id'],

                    'name' => $name,

                    'description' => isset($validated['description'])
                        ? trim($validated['description'])
                        : null,

                    'sku' => isset($validated['sku'])
                        ? trim($validated['sku'])
                        : null,

                    'price' => $validated['price'],

                    'old_price' => $validated['old_price'] ?? null,

                    'stock' => $validated['stock'],

                    'icon' => isset($validated['icon'])
                        ? trim($validated['icon'])
                        : null,

                    'is_featured' => $validated['is_featured'] ?? false,

                    'is_visible' => $validated['is_visible'] ?? true,

                    'image_path' =>
                        $newImagePath ?? $oldImagePath,
                ]);

                if ($nameChanged) {
                    $lockedProduct->update([
                        'slug' => $this->generateUniqueSlug(
                            $name,
                            $lockedProduct->id
                        ),
                    ]);
                }

                return [
                    'product' => $lockedProduct->fresh('category'),
                    'old_image_path' => $oldImagePath,
                ];
            });

            /*
             * The DB transaction has successfully committed.
             * Only now is it safe to delete the old image.
             */
            if (
                $newImagePath !== null &&
                $result['old_image_path'] !== null
            ) {
                Storage::disk('public')->delete(
                    $result['old_image_path']
                );
            }

            $product = $result['product'];

            /*
             * The new image is now owned by the committed product,
             * so the catch block must not delete it.
             */
            $newImagePath = null;

            return response()->json([
                'message' => 'تم تعديل المنتج بنجاح.',
                'product' => $product,
            ]);
        } catch (Throwable $e) {
            /*
             * If the transaction failed, remove the newly uploaded
             * image because no product is referencing it.
             */
            if ($newImagePath !== null) {
                Storage::disk('public')->delete($newImagePath);
            }

            Log::error('Product update failed.', [
                'product_id' => $product->id,
                'user_id' => $request->user()?->id,
                'exception' => $e,
            ]);

            return response()->json([
                'message' => 'حدث خطأ أثناء تعديل المنتج.',
            ], 500);
        }
    }

    public function destroy(
        Request $request,
        Product $product
    ): JsonResponse {
        $this->authorize('delete', $product);

        try {
            $imagePath = DB::transaction(function () use ($product) {
                /*
                 * Lock the row before deleting it.
                 */
                $lockedProduct = Product::query()
                    ->whereKey($product->getKey())
                    ->lockForUpdate()
                    ->firstOrFail();

                $imagePath = $lockedProduct->image_path;

                $lockedProduct->delete();

                return $imagePath;
            });

            /*
             * Delete the physical file only after the database
             * transaction has successfully committed.
             */
            if ($imagePath !== null) {
                Storage::disk('public')->delete($imagePath);
            }

            return response()->json([
                'message' => 'تم حذف المنتج بنجاح.',
            ]);
        } catch (Throwable $e) {
            Log::error('Product deletion failed.', [
                'product_id' => $product->id,
                'user_id' => $request->user()?->id,
                'exception' => $e,
            ]);

            return response()->json([
                'message' => 'حدث خطأ أثناء حذف المنتج.',
            ], 500);
        }
    }

    public function toggle(
        Request $request,
        Product $product
    ): JsonResponse {
        $this->authorize('toggle', $product);

        try {
            $updatedProduct = DB::transaction(
                function () use ($product) {
                    /*
                     * Prevent two simultaneous toggle requests from
                     * both reading the same visibility state.
                     */
                    $lockedProduct = Product::query()
                        ->whereKey($product->getKey())
                        ->lockForUpdate()
                        ->firstOrFail();

                    $lockedProduct->update([
                        'is_visible' =>
                            ! $lockedProduct->is_visible,
                    ]);

                    return $lockedProduct;
                }
            );

            return response()->json([
                'message' => $updatedProduct->is_visible
                    ? 'تم إظهار المنتج.'
                    : 'تم إخفاء المنتج.',

                'is_visible' =>
                    (bool) $updatedProduct->is_visible,
            ]);
        } catch (Throwable $e) {
            Log::error(
                'Product visibility toggle failed.',
                [
                    'product_id' => $product->id,
                    'user_id' => $request->user()?->id,
                    'exception' => $e,
                ]
            );

            return response()->json([
                'message' =>
                    'حدث خطأ أثناء تغيير ظهور المنتج.',
            ], 500);
        }
    }

    private function generateUniqueSlug(
        string $name,
        ?string $ignoreId = null
    ): string {
        $baseSlug = Str::slug($name);

        if ($baseSlug === '') {
            $baseSlug = 'product';
        }

        $slug = $baseSlug;
        $counter = 2;

        while (
            Product::query()
                ->where('slug', $slug)
                ->when(
                    $ignoreId,
                    fn ($query) => $query->where(
                        'id',
                        '!=',
                        $ignoreId
                    )
                )
                ->exists()
        ) {
            $slug = $baseSlug . '-' . $counter;
            $counter++;
        }

        return $slug;
    }
}
