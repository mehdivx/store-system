<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            RoleSeeder::class,
            PermissionSeeder::class,
            RolePermissionSeeder::class,
        ]);

        $admin = Role::query()
            ->where('slug', 'admin')
            ->firstOrFail();

        $admin->permissions()->sync(
            Permission::query()->pluck('id')
        );
    }
}