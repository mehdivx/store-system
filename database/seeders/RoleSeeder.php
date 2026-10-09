<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        Role::firstOrCreate(
            ['slug' => 'admin'],
            [
                'name' => 'مدير',
                'description' => 'مدير النظام',
            ]
        );

        Role::firstOrCreate(
            ['slug' => 'customer'],
            [
                'name' => 'عميل',
                'description' => 'مستخدم المتجر',
            ]
        );
    }
}