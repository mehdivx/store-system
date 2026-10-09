<?php

namespace Tests\Feature;

use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PermissionTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_has_permission_through_assigned_role(): void
    {
        $role = Role::create([
            'name' => 'Admin',
            'slug' => 'admin',
        ]);

        $permission = Permission::create([
            'name' => 'Update Products',
            'slug' => 'products.update',
        ]);

        $role->permissions()->attach($permission->id);

        $user = User::factory()->create();

        $user->roles()->attach($role->id);

        $this->assertTrue(
            $user->hasPermission('products.update')
        );
    }

    public function test_user_without_permission_is_denied(): void
    {
        $role = Role::create([
            'name' => 'Admin',
            'slug' => 'admin',
        ]);

        $permission = Permission::create([
            'name' => 'Update Products',
            'slug' => 'products.update',
        ]);

        $role->permissions()->attach($permission->id);

        $user = User::factory()->create();

        $user->roles()->attach($role->id);

        $this->assertFalse(
            $user->hasPermission('products.delete')
        );
    }

    public function test_user_with_multiple_roles_gets_permissions_from_any_role(): void
    {
        $adminRole = Role::create([
            'name' => 'Admin',
            'slug' => 'admin',
        ]);

        $inventoryRole = Role::create([
            'name' => 'Inventory Manager',
            'slug' => 'inventory-manager',
        ]);

        $permission = Permission::create([
            'name' => 'Update Inventory',
            'slug' => 'inventory.update',
        ]);

        $inventoryRole->permissions()->attach($permission->id);

        $user = User::factory()->create();

        $user->roles()->attach([
            $adminRole->id,
            $inventoryRole->id,
        ]);

        $this->assertTrue(
            $user->hasPermission('inventory.update')
        );
    }
}