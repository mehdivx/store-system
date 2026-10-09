<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('discounts', function (Blueprint $table) {
            $table->ulid('id')->primary();

            $table->foreignUlid('product_id')
                ->constrained('products')
                ->cascadeOnDelete();

            $table->enum('type', [
                'percentage',
                'fixed',
            ]);

            $table->unsignedBigInteger('value');

            $table->dateTime('starts_at');
            $table->dateTime('ends_at');

            $table->boolean('is_enabled')->default(true);

            $table->timestamps();

            $table->index([
                'product_id',
                'is_enabled',
            ]);

            $table->index([
                'starts_at',
                'ends_at',
            ]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('discounts');
    }
};