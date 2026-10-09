<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('coupons', function (Blueprint $table) {
            $table->ulid('id')->primary();

            $table->string('code', 30)->unique();

            $table->string('type', 20);

            $table->unsignedBigInteger('value');

            $table->unsignedBigInteger('min_order_amount')
                ->default(0);

            $table->unsignedInteger('usage_limit');

            $table->unsignedInteger('usage_limit_per_customer');

            $table->unsignedInteger('used_count')
                ->default(0);

            $table->dateTime('starts_at');

            $table->dateTime('ends_at');

            $table->boolean('is_enabled')
                ->default(true);

            $table->timestamps();

            $table->index([
                'is_enabled',
                'starts_at',
                'ends_at',
            ]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('coupons');
    }
};