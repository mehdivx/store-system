<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('categories', function (Blueprint $table) {
            $table->ulid('id')->primary();

            $table->string('name', 100);
            $table->string('slug', 120)->unique();

            $table->text('description')->nullable();

            $table->string('icon', 20)
                ->nullable();

            $table->unsignedInteger('sort_order')
                ->default(1);

            $table->boolean('is_visible')
                ->default(true)
                ->index();

            $table->timestamps();

            $table->index([
                'is_visible',
                'sort_order',
            ]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('categories');
    }
};