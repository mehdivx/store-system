<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('stores', function (Blueprint $table) {
            $table->string('instagram_url', 500)
                ->nullable()
                ->after('address');

            $table->string('facebook_url', 500)
                ->nullable()
                ->after('instagram_url');

            $table->string('tiktok_url', 500)
                ->nullable()
                ->after('facebook_url');

            $table->string('telegram_url', 500)
                ->nullable()
                ->after('tiktok_url');

            $table->string('x_url', 500)
                ->nullable()
                ->after('telegram_url');

            $table->longText('terms')
                ->nullable()
                ->after('x_url');

            $table->longText('privacy_policy')
                ->nullable()
                ->after('terms');
        });
    }

    public function down(): void
    {
        Schema::table('stores', function (Blueprint $table) {
            $table->dropColumn([
                'instagram_url',
                'facebook_url',
                'tiktok_url',
                'telegram_url',
                'x_url',
                'terms',
                'privacy_policy',
            ]);
        });
    }
};