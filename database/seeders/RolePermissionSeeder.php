<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Seeder;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        $admin = Role::where('slug', 'admin')
            ->firstOrFail();

        $adminPermissions = Permission::query()
            ->whereIn('slug', [
                'categories.view',
                'categories.create',
                'categories.update',
                'categories.delete',
                'categories.toggle',

                'products.view',
                'products.create',
                'products.update',
                'products.delete',
                'products.toggle',

                'inventory.view',
                'inventory.update',

                'discounts.view',
                'discounts.create',
                'discounts.update',
                'discounts.delete',
                'discounts.toggle',
            ])
            ->pluck('id');

        $admin->permissions()->sync($adminPermissions);
    }
}