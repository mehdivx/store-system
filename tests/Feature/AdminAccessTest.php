<?php

namespace Tests\Feature;

use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class AdminAccessTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Role::create([
            'name' => 'Customer',
            'slug' => 'customer',
            'description' => 'Customer role',
        ]);

        Role::create([
            'name' => 'Admin',
            'slug' => 'admin',
            'description' => 'Admin role',
        ]);

        Route::middleware(['web', 'auth', 'admin'])
            ->get('/__test/admin-access', function () {
                return response('OK');
            });
    }

    public function test_guest_cannot_access_admin_middleware(): void
    {
        $response = $this->get('/__test/admin-access');

        $response->assertRedirect();
    }

    public function test_customer_is_forbidden_from_admin_middleware(): void
    {
        $user = User::factory()->create();

        $user->roles()->attach(
            Role::where('slug', 'customer')->first()->id
        );

        $response = $this
            ->actingAs($user)
            ->get('/__test/admin-access');

        $response->assertForbidden();
    }

    public function test_admin_can_pass_admin_middleware(): void
    {
        $user = User::factory()->create();

        $user->roles()->attach(
            Role::where('slug', 'admin')->first()->id
        );

        $response = $this
            ->actingAs($user)
            ->get('/__test/admin-access');

        $response->assertOk();
        $response->assertSee('OK');
    }
}
