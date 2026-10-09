<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->foreignUlid('coupon_id')
                ->nullable()
                ->after('shipping_fee')
                ->constrained('coupons')
                ->nullOnDelete();

            $table->string('coupon_code', 30)
                ->nullable()
                ->after('coupon_id');

            $table->unsignedBigInteger('coupon_discount')
                ->default(0)
                ->after('coupon_code');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropForeign([
                'coupon_id',
            ]);

            $table->dropColumn([
                'coupon_id',
                'coupon_code',
                'coupon_discount',
            ]);
        });
    }
};