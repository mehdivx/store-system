
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->unsignedInteger('reserved_stock')
                ->default(0)
                ->after('stock');
        });

        /*
         * Existing pending orders already deducted stock
         * during checkout. Restore their quantities to stock
         * and represent them as reservations instead.
         */
        $reservations = DB::table('order_items')
            ->join(
                'orders',
                'orders.id',
                '=',
                'order_items.order_id'
            )
            ->where('orders.status', 'pending')
            ->whereNotNull('order_items.product_id')
            ->select(
                'order_items.product_id',
                DB::raw('SUM(order_items.quantity) AS quantity')
            )
            ->groupBy('order_items.product_id')
            ->get();

        foreach ($reservations as $reservation) {
            $quantity = (int) $reservation->quantity;

            DB::table('products')
                ->where('id', $reservation->product_id)
                ->update([
                    'stock' => DB::raw("stock + {$quantity}"),
                    'reserved_stock' => $quantity,
                ]);
        }
    }

    public function down(): void
    {
        /*
         * Restore the old inventory representation for
         * orders that are still pending.
         */
        $reservations = DB::table('order_items')
            ->join(
                'orders',
                'orders.id',
                '=',
                'order_items.order_id'
            )
            ->where('orders.status', 'pending')
            ->whereNotNull('order_items.product_id')
            ->select(
                'order_items.product_id',
                DB::raw('SUM(order_items.quantity) AS quantity')
            )
            ->groupBy('order_items.product_id')
            ->get();

        foreach ($reservations as $reservation) {
            $quantity = (int) $reservation->quantity;

            DB::table('products')
                ->where('id', $reservation->product_id)
                ->update([
                    'stock' => DB::raw(
                        "stock - {$quantity}"
                    ),
                ]);
        }

        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn('reserved_stock');
        });
    }
};
