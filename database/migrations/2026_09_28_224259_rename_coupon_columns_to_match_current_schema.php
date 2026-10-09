<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('coupons', function (Blueprint $table) {
            $table->renameColumn(
                'min_order_amount',
                'minimum_order'
            );

            $table->renameColumn(
                'usage_limit_per_customer',
                'customer_usage_limit'
            );

            $table->renameColumn(
                'used_count',
                'usage_count'
            );
        });
    }

    public function down(): void
    {
        Schema::table('coupons', function (Blueprint $table) {
            $table->renameColumn(
                'minimum_order',
                'min_order_amount'
            );

            $table->renameColumn(
                'customer_usage_limit',
                'usage_limit_per_customer'
            );

            $table->renameColumn(
                'usage_count',
                'used_count'
            );
        });
    }
};
