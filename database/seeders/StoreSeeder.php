<?php

namespace Database\Seeders;

use App\Models\Store;
use Illuminate\Database\Seeder;

class StoreSeeder extends Seeder
{
    public function run(): void
    {
        Store::query()->firstOrCreate([], [
            'name' => 'روافد',
            'slug' => 'rawafid',
            'site_name' => 'روافد',
            'currency' => 'IQD',
            'delivery_fee' => 0,
            'minimum_order' => 0,
            'accept_orders' => true,
            'is_active' => true,
        ]);
    }
}