
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('cart_items', function (Blueprint $table) {

            $table->ulid('id')->primary();

            $table->foreignUlid('user_id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->foreignUlid('product_id')
                ->constrained('products')
                ->cascadeOnDelete();

            $table->unsignedInteger('quantity');

            /*
            |--------------------------------------------------------------------------
            | Snapshot بيانات المنتج
            |--------------------------------------------------------------------------
            */

            $table->string('name');

            $table->string('sku')
                ->nullable();

            $table->unsignedBigInteger('price');

            $table->string('image_path')
                ->nullable();

            $table->timestamps();

            /*
            |--------------------------------------------------------------------------
            | لا يمكن للمستخدم إضافة نفس المنتج كسطرين
            |--------------------------------------------------------------------------
            */

            $table->unique([
                'user_id',
                'product_id',
            ]);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cart_items');
    }
};