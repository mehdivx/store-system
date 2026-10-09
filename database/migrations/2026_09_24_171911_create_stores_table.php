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
        Schema::create('stores', function (Blueprint $table) {
            $table->ulid('id')->primary();

            // Basic information
            $table->string('name', 150);
            $table->string('slug', 180)->unique();
            $table->text('description')->nullable();
            $table->string('site_name', 150)->nullable();
            $table->string('logo_path')->nullable();

            // Contact information
            $table->string('phone', 30)->nullable();
            $table->string('whatsapp', 30)->nullable();
            $table->string('email')->nullable();
            $table->string('address')->nullable();

            // Store settings
            $table->string('currency', 10)->default('IQD');
            $table->unsignedBigInteger('delivery_fee')->default(0);
            $table->unsignedBigInteger('minimum_order')->default(0);

            // Store status
            $table->boolean('accept_orders')->default(true);
            $table->boolean('is_active')
                ->default(true)
                ->index();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stores');
    }
};