<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateStoreSettingsRequest;
use App\Models\Store;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

class StoreSettingsController extends Controller
{
    public function edit()
    {
        /*
         * Single-store MVP.
         *
         * The store must already exist through the initial
         * database seeding/deployment process.
         */
        $store = Store::query()->first();

        abort_unless(
            $store,
            Response::HTTP_NOT_FOUND,
            'تعذر العثور على بيانات المتجر.'
        );

        return view(
            'admin.store-settings',
            compact('store')
        );
    }

    public function update(
        UpdateStoreSettingsRequest $request
    ): JsonResponse {
        $validated = $request->validated();

        $newLogo = null;
        $oldLogo = null;
        $storeId = null;

        try {
            /*
             * Upload the new logo before changing the database.
             */
            if ($request->hasFile('logo')) {
                $newLogo = $request
                    ->file('logo')
                    ->store('logos', 'public');

                if (! $newLogo) {
                    throw new RuntimeException(
                        'Failed to store the new store logo.'
                    );
                }
            }

            $store = DB::transaction(function () use (
                $validated,
                $newLogo,
                &$oldLogo,
                &$storeId
            ) {
                /*
                 * Lock the single store row to protect concurrent
                 * settings updates.
                 */
                $store = Store::query()
                    ->lockForUpdate()
                    ->first();

                if (! $store) {
                    abort(
                        Response::HTTP_NOT_FOUND,
                        'تعذر العثور على بيانات المتجر.'
                    );
                }

                $storeId = $store->id;
                $oldLogo = $store->logo_path;

                $store->update([
                    // Store information
                    'name' =>
                        $validated['name'],

                    'site_name' =>
                        $validated['site_name'] ?? null,

                    'description' =>
                        $validated['description'] ?? null,

                    // Contact information
                    'phone' =>
                        $validated['phone'] ?? null,

                    'whatsapp' =>
                        $validated['whatsapp'] ?? null,

                    'email' =>
                        $validated['email'] ?? null,

                    'address' =>
                        $validated['address'] ?? null,

                    // Social media
                    'instagram_url' =>
                        $validated['instagram_url'] ?? null,

                    'facebook_url' =>
                        $validated['facebook_url'] ?? null,

                    'tiktok_url' =>
                        $validated['tiktok_url'] ?? null,

                    'telegram_url' =>
                        $validated['telegram_url'] ?? null,

                    'x_url' =>
                        $validated['x_url'] ?? null,

                    // Legal pages
                    'terms' =>
                        $validated['terms'] ?? null,

                    'privacy_policy' =>
                        $validated['privacy_policy'] ?? null,

                    // Store settings
                    'currency' =>
                        $validated['currency'],

                    'delivery_fee' =>
                        $validated['delivery_fee'],

                    'minimum_order' =>
                        $validated['minimum_order'],

                    'accept_orders' =>
                        $validated['accept_orders'] ?? false,

                    'is_active' =>
                        $validated['is_active'] ?? false,

                    // Logo
                    'logo_path' =>
                        $newLogo ?? $store->logo_path,
                ]);

                return $store->fresh();
            });

            /*
             * Delete the old logo only after the database transaction
             * succeeds and the new logo is saved in the database.
             */
            if (
                $newLogo !== null
                && $oldLogo !== null
                && $oldLogo !== $newLogo
            ) {
                try {
                    $deleted = Storage::disk('public')
                        ->delete($oldLogo);

                    if (! $deleted) {
                        Log::warning(
                            'Failed to delete old store logo.',
                            [
                                'store_id' => $store->id,
                                'old_logo' => $oldLogo,
                            ]
                        );
                    }
                } catch (Throwable $e) {
                    Log::warning(
                        'Failed to delete old store logo.',
                        [
                            'store_id' => $store->id,
                            'old_logo' => $oldLogo,
                            'exception' => $e,
                        ]
                    );
                }
            }

            return response()->json([
                'message' =>
                    'تم حفظ إعدادات المتجر بنجاح.',

                'store' =>
                    $store,
            ]);
        } catch (Throwable $e) {
            /*
             * If the database update failed after uploading the new
             * logo, try to remove the unreferenced uploaded file.
             */
            if ($newLogo !== null) {
                try {
                    $deleted = Storage::disk('public')
                        ->delete($newLogo);

                    if (! $deleted) {
                        Log::error(
                            'Failed to clean up new store logo after update failure.',
                            [
                                'store_id' => $storeId,
                                'new_logo' => $newLogo,
                            ]
                        );
                    }
                } catch (Throwable $cleanupException) {
                    Log::error(
                        'Failed to clean up new store logo after update failure.',
                        [
                            'store_id' => $storeId,
                            'new_logo' => $newLogo,
                            'cleanup_exception' => $cleanupException,
                        ]
                    );
                }
            }

            Log::error(
                'Store settings update failed.',
                [
                    'store_id' => $storeId,
                    'user_id' => $request->user()?->id,
                    'exception' => $e,
                ]
            );

            if (
                $e instanceof
                \Symfony\Component\HttpKernel\Exception\HttpException
            ) {
                throw $e;
            }

            return response()->json([
                'message' =>
                    'حدث خطأ غير متوقع. حاول مرة أخرى.',
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }
}