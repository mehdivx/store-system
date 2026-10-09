<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('coupon_usages', function (Blueprint $table) {
            $table->ulid('id')->primary();

            $table->foreignUlid('coupon_id')
                ->constrained('coupons')
                ->restrictOnDelete();

            $table->foreignUlid('user_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->foreignUlid('order_id')
                ->unique()
                ->constrained('orders')
                ->restrictOnDelete();

            /*
            |--------------------------------------------------------------------------
            | Coupon Snapshot
            |--------------------------------------------------------------------------
            |
            | نخزن معلومات الكوبون وقت الاستخدام حتى يبقى السجل
            | صحيح حتى لو تغير الكوبون لاحقاً.
            |
            */

            $table->string('code_snapshot', 30);

            $table->string('discount_type', 20);

            $table->unsignedBigInteger('discount_value');

            $table->unsignedBigInteger('order_subtotal');

            $table->unsignedBigInteger('discount_amount');

            /*
            |--------------------------------------------------------------------------
            | Customer Snapshot
            |--------------------------------------------------------------------------
            */

            $table->string('customer_name', 100)
                ->nullable();

            $table->string('customer_email', 255)
                ->nullable();

            $table->string('customer_phone', 20)
                ->nullable();

            /*
            |--------------------------------------------------------------------------
            | Request Information
            |--------------------------------------------------------------------------
            */

            $table->ipAddress('ip_address')
                ->nullable();

            $table->text('user_agent')
                ->nullable();

            $table->dateTime('used_at');

            $table->timestamps();

            /*
            |--------------------------------------------------------------------------
            | Indexes
            |--------------------------------------------------------------------------
            */

            $table->index([
                'coupon_id',
                'user_id',
            ]);

            $table->index([
                'coupon_id',
                'used_at',
            ]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('coupon_usages');
    }
};