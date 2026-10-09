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
        Schema::table('orders', function (Blueprint $table) {
            $table->uuid('checkout_token')->nullable();
        });

        $orders = DB::table('orders')
            ->select('id')
            ->whereNull('checkout_token')
            ->get();

        foreach ($orders as $order) {
            DB::table('orders')
                ->where('id', $order->id)
                ->update([
                    'checkout_token' => (string) Str::uuid(),
                ]);
        }

        Schema::table('orders', function (Blueprint $table) {
            $table->unique('checkout_token');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropUnique([
                'checkout_token',
            ]);

            $table->dropColumn('checkout_token');
        });
    }
};
