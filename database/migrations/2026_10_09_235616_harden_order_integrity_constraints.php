
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        /*
        |--------------------------------------------------------------------------
        | 1. Validate existing financial data
        |--------------------------------------------------------------------------
        */

        $invalidOrderItem = DB::table('order_items')
            ->whereRaw(
                'line_total <> (unit_price * quantity)'
            )
            ->exists();

        if ($invalidOrderItem) {
            throw new \RuntimeException(
                'Cannot add order integrity constraints: '
                . 'an order item has an invalid line_total.'
            );
        }

        $invalidOrderTotal = DB::table('orders')
            ->whereRaw(
                '(total + coupon_discount) '
                . '<> (subtotal + shipping_fee)'
            )
            ->exists();

        if ($invalidOrderTotal) {
            throw new \RuntimeException(
                'Cannot add order integrity constraints: '
                . 'an order has inconsistent financial totals.'
            );
        }

        /*
        |--------------------------------------------------------------------------
        | 2. Backfill missing checkout tokens
        |--------------------------------------------------------------------------
        */

        DB::table('orders')
            ->select('id')
            ->whereNull('checkout_token')
            ->orderBy('id')
            ->chunkById(500, function ($orders): void {
                foreach ($orders as $order) {
                    DB::table('orders')
                        ->where('id', $order->id)
                        ->whereNull('checkout_token')
                        ->update([
                            'checkout_token' => (string) Str::uuid(),
                        ]);
                }
            }, 'id');

        /*
        |--------------------------------------------------------------------------
        | 3. Require checkout token for every order
        |--------------------------------------------------------------------------
        */

        Schema::table('orders', function (Blueprint $table) {
            $table->uuid('checkout_token')
                ->nullable(false)
                ->change();
        });

        /*
        |--------------------------------------------------------------------------
        | 4. Enforce financial integrity
        |--------------------------------------------------------------------------
        */

        DB::statement(
            'ALTER TABLE order_items
             ADD CONSTRAINT chk_order_items_line_total
             CHECK (line_total = unit_price * quantity)'
        );

        DB::statement(
            'ALTER TABLE orders
             ADD CONSTRAINT chk_orders_financial_total
             CHECK (
                 total + coupon_discount
                 = subtotal + shipping_fee
             )'
        );
    }

    public function down(): void
    {
        /*
        |--------------------------------------------------------------------------
        | 1. Remove financial integrity constraints
        |--------------------------------------------------------------------------
        */

        DB::statement(
            'ALTER TABLE orders
             DROP CONSTRAINT chk_orders_financial_total'
        );

        DB::statement(
            'ALTER TABLE order_items
             DROP CONSTRAINT chk_order_items_line_total'
        );

        /*
        |--------------------------------------------------------------------------
        | 2. Restore nullable checkout token
        |--------------------------------------------------------------------------
        */

        Schema::table('orders', function (Blueprint $table) {
            $table->uuid('checkout_token')
                ->nullable()
                ->change();
        });
    }
};
