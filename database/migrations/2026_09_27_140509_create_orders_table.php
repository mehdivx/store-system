<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->ulid('id')->primary();

            $table->string('order_number')->unique();

            $table->foreignUlid('user_id')
                ->constrained('users')
                ->restrictOnDelete();

            /*
             * Snapshot of customer information
             * at the moment of ordering.
             */
            $table->string('customer_name');
            $table->string('customer_email')->nullable();
            $table->string('customer_phone', 20);

            /*
             * Delivery information
             */
            $table->string('province', 100);
            $table->string('city', 100);
            $table->text('address');
            $table->text('notes')->nullable();

            /*
             * Payment
             */
            $table->string('payment_method', 50);

            /*
             * Order status
             */
            $table->string('status', 30)
                ->default('processing');

            /*
             * Money values are stored as integer Iraqi dinars.
             */
            $table->unsignedBigInteger('subtotal');
            $table->unsignedBigInteger('shipping_fee');
            $table->unsignedBigInteger('total');

            $table->timestamps();

            $table->index('user_id');
            $table->index('status');
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};