<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('order_items', function (Blueprint $table) {
            $table->ulid('id')->primary();

            $table->foreignUlid('order_id')
                ->constrained('orders')
                ->cascadeOnDelete();

            /*
             * Product relation is kept when possible,
             * but the order itself does NOT depend on
             * the product still existing.
             */
            $table->foreignUlid('product_id')
                ->nullable()
                ->constrained('products')
                ->nullOnDelete();

            /*
             * Product snapshot at purchase time.
             */
            $table->string('product_name');
            $table->string('product_sku')->nullable();
            $table->string('product_image')->nullable();

            /*
             * Price at the exact moment of checkout.
             */
            $table->unsignedBigInteger('unit_price');

            $table->unsignedInteger('quantity');

            $table->unsignedBigInteger('line_total');

            $table->timestamps();

            $table->index('order_id');
            $table->index('product_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_items');
    }
};