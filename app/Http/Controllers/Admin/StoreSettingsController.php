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
         *
         * Creating it from a request could cause duplicate
         * initialization under concurrent requests.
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
             *
             * If the database transaction fails, the new file
             * is removed in the catch block.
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
                 * There is only one store in this MVP.
                 *
                 * Lock the row so concurrent settings updates
                 * operate on the latest database state.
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
                    /*
                    |--------------------------------------------------------------------------
                    | Store Information
                    |--------------------------------------------------------------------------
                    */

                    'name' =>
                        $validated['name'],

                    'site_name' =>
                        $validated['site_name'] ?? null,

                    'description' =>
                        $validated['description'] ?? null,

                    /*
                    |--------------------------------------------------------------------------
                    | Contact Information
                    |--------------------------------------------------------------------------
                    */

                    'phone' =>
                        $validated['phone'] ?? null,

                    'whatsapp' =>
                        $validated['whatsapp'] ?? null,

                    'email' =>
                        $validated['email'] ?? null,

                    'address' =>
                        $validated['address'] ?? null,

                    /*
                    |--------------------------------------------------------------------------
                    | Social Media
                    |--------------------------------------------------------------------------
                    */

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

                    /*
                    |--------------------------------------------------------------------------
                    | Legal Pages
                    |--------------------------------------------------------------------------
                    */

                    'terms' =>
                        $validated['terms'] ?? null,

                    'privacy_policy' =>
                        $validated['privacy_policy'] ?? null,

                    /*
                    |--------------------------------------------------------------------------
                    | Store Settings
                    |--------------------------------------------------------------------------
                    */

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

                    /*
                    |--------------------------------------------------------------------------
                    | Logo
                    |--------------------------------------------------------------------------
                    */

                    'logo_path' =>
                        $newLogo ?? $store->logo_path,
                ]);

                return $store->fresh();
            });

            /*
             * The database transaction has committed successfully.
             *
             * Only now remove the old physical logo.
             */
            if (
                $newLogo !== null
                && $oldLogo !== null
                && $oldLogo !== $newLogo
            ) {
                try {
                    Storage::disk('public')->delete($oldLogo);
                } catch (Throwable $e) {
                    /*
                     * The database already references the new logo.
                     *
                     * A failed cleanup should not turn a successful
                     * settings update into a failed request.
                     */
                    Log::warning(
                        'Failed to delete old store logo.',
                        [
                            'store_id' =>
                                $store->id,

                            'old_logo' =>
                                $oldLogo,

                            'exception' =>
                                $e,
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
             * If the database update failed after the new logo was
             * uploaded, remove the unreferenced new file.
             */
            if ($newLogo !== null) {
                try {
                    Storage::disk('public')->delete($newLogo);
                } catch (Throwable $cleanupException) {
                    Log::error(
                        'Failed to clean up new store logo after update failure.',
                        [
                            'new_logo' =>
                                $newLogo,

                            'cleanup_exception' =>
                                $cleanupException,
                        ]
                    );
                }
            }

            Log::error(
                'Store settings update failed.',
                [
                    'store_id' =>
                        $storeId,

                    'user_id' =>
                        $request->user()?->id,

                    'exception' =>
                        $e,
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
