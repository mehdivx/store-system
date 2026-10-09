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
        Schema::create('products', function (Blueprint $table) {
            $table->ulid('id')->primary();

            $table->foreignUlid('category_id')
                ->constrained('categories')
                ->restrictOnDelete();

            $table->string('name');

            $table->string('slug')
                ->unique();

            $table->text('description')
                ->nullable();

            $table->string('sku')
                ->nullable()
                ->unique();

            $table->unsignedBigInteger('price');

            $table->unsignedBigInteger('old_price')
                ->nullable();

            $table->unsignedInteger('stock')
                ->default(0);

            $table->string('image_path')
                ->nullable();

            $table->string('icon', 50)
                ->nullable();

            $table->boolean('is_featured')
                ->default(false);

            $table->boolean('is_visible')
                ->default(true);

            $table->timestamps();

            $table->index('category_id');
            $table->index('is_visible');
            $table->index('is_featured');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};