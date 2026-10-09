<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreCategoryRequest;
use App\Http\Requests\Admin\UpdateCategoryRequest;
use App\Models\Category;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Throwable;

class CategoryController extends Controller
{
    public function index()
    {
        $this->authorize('viewAny', Category::class);

        $categories = Category::query()
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        return view('admin.categories', compact('categories'));
    }

    public function store(
        StoreCategoryRequest $request
    ): JsonResponse {
        $this->authorize('create', Category::class);

        $validated = $request->validated();

        try {
            $category = DB::transaction(function () use ($validated) {
                $sortOrder = (int) $validated['sort_order'];

                // Serialize operations that modify category ordering.
                Category::query()
                    ->orderBy('id')
                    ->lockForUpdate()
                    ->get();

                Category::query()
                    ->where('sort_order', '>=', $sortOrder)
                    ->increment('sort_order');

                return Category::create([
                    'name' => $validated['name'],
                    'slug' => $this->generateUniqueSlug(
                        $validated['name']
                    ),
                    'description' => $validated['description'] ?? null,
                    'icon' => $validated['icon'] ?? null,
                    'sort_order' => $sortOrder,
                    'is_visible' => $validated['is_visible'] ?? true,
                ]);
            });

            return response()->json([
                'message' => 'تم إنشاء القسم بنجاح.',
                'category' => $category,
            ], 201);
        } catch (Throwable $e) {
            Log::error('Category creation failed.', [
                'exception' => $e,
            ]);

            return response()->json([
                'message' => 'حدث خطأ غير متوقع. حاول مرة أخرى.',
            ], 500);
        }
    }

    public function update(
        UpdateCategoryRequest $request,
        Category $category
    ): JsonResponse {
        $this->authorize('update', $category);

        $validated = $request->validated();

        try {
            DB::transaction(function () use (
                $category,
                $validated
            ) {
                // Serialize operations that modify category ordering.
                Category::query()
                    ->orderBy('id')
                    ->lockForUpdate()
                    ->get();

                // Use the latest database state after acquiring locks.
                $category->refresh();

                $oldSortOrder = (int) $category->sort_order;
                $newSortOrder = (int) $validated['sort_order'];

                if ($oldSortOrder !== $newSortOrder) {
                    if ($newSortOrder < $oldSortOrder) {
                        Category::query()
                            ->whereKeyNot($category->id)
                            ->whereBetween(
                                'sort_order',
                                [$newSortOrder, $oldSortOrder - 1]
                            )
                            ->increment('sort_order');
                    } else {
                        Category::query()
                            ->whereKeyNot($category->id)
                            ->whereBetween(
                                'sort_order',
                                [$oldSortOrder + 1, $newSortOrder]
                            )
                            ->decrement('sort_order');
                    }
                }

                $category->update([
                    'name' => $validated['name'],
                    'slug' => $this->generateUniqueSlug(
                        $validated['name'],
                        $category
                    ),
                    'description' => $validated['description'] ?? null,
                    'icon' => $validated['icon'] ?? null,
                    'sort_order' => $newSortOrder,
                    'is_visible' => $validated['is_visible'] ?? true,
                ]);
            });

            return response()->json([
                'message' => 'تم تعديل القسم بنجاح.',
                'category' => $category->fresh(),
            ]);
        } catch (Throwable $e) {
            Log::error('Category update failed.', [
                'category_id' => $category->id,
                'exception' => $e,
            ]);

            return response()->json([
                'message' => 'حدث خطأ غير متوقع. حاول مرة أخرى.',
            ], 500);
        }
    }

    public function destroy(
        Category $category
    ): JsonResponse {
        $this->authorize('delete', $category);

        try {
            DB::transaction(function () use ($category) {
                // Serialize operations that modify category ordering.
                Category::query()
                    ->orderBy('id')
                    ->lockForUpdate()
                    ->get();

                // Use the latest database state after acquiring locks.
                $category->refresh();

                $sortOrder = (int) $category->sort_order;

                $category->delete();

                Category::query()
                    ->where('sort_order', '>', $sortOrder)
                    ->decrement('sort_order');
            });

            return response()->json([
                'message' => 'تم حذف القسم بنجاح.',
            ]);
        } catch (Throwable $e) {
            Log::error('Category deletion failed.', [
                'category_id' => $category->id,
                'exception' => $e,
            ]);

            return response()->json([
                'message' => 'حدث خطأ غير متوقع. حاول مرة أخرى.',
            ], 500);
        }
    }

    public function toggle(
        Category $category
    ): JsonResponse {
        $this->authorize('toggle', $category);

        try {
            $isVisible = DB::transaction(function () use ($category) {
                // Lock and retrieve the latest database state.
                $category = Category::query()
                    ->whereKey($category->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                $category->update([
                    'is_visible' => ! $category->is_visible,
                ]);

                return (bool) $category->is_visible;
            });

            return response()->json([
                'message' => $isVisible
                    ? 'تم إظهار القسم.'
                    : 'تم إخفاء القسم.',
                'is_visible' => $isVisible,
            ]);
        } catch (Throwable $e) {
            Log::error('Category visibility toggle failed.', [
                'category_id' => $category->id,
                'exception' => $e,
            ]);

            return response()->json([
                'message' => 'حدث خطأ غير متوقع. حاول مرة أخرى.',
            ], 500);
        }
    }

    private function generateUniqueSlug(
        string $name,
        ?Category $ignore = null
    ): string {
        $baseSlug = Str::slug($name);

        if ($baseSlug === '') {
            $baseSlug = 'category';
        }

        $slug = $baseSlug;
        $counter = 2;

        while (
            Category::query()
                ->where('slug', $slug)
                ->when(
                    $ignore,
                    fn ($query) => $query->whereKeyNot($ignore->id)
                )
                ->exists()
        ) {
            $slug = $baseSlug . '-' . $counter;
            $counter++;
        }

        return $slug;
    }
}
