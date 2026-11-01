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

        Route::middleware(['web', 'auth', 'verified', 'admin'])
            ->get('/__test/admin-access-verified', function () {
                return response('OK');
            });
    }

    private function createAuthenticatedUser(string $role, bool $verified = true): User
    {
        $user = User::factory()->create([
            'email_verified_at' => $verified ? now() : null,
            'remember_token' => str_repeat('a', 60),
            'remember_expires_at' => now()->addDays(30),
            'remember_token_rotated_at' => now(),
        ]);

        $user->roles()->attach(
            Role::where('slug', $role)->firstOrFail()->id
        );

        return $user;
    }

    public function test_guest_cannot_access_admin_middleware(): void
    {
        $this->get('/__test/admin-access')
            ->assertRedirect('/login');
    }

    public function test_customer_is_forbidden_from_admin_middleware(): void
    {
        $user = $this->createAuthenticatedUser('customer');

        $this->actingAs($user)
            ->get('/__test/admin-access')
            ->assertForbidden();
    }

    public function test_admin_can_pass_admin_middleware(): void
    {
        $user = $this->createAuthenticatedUser('admin');

        $this->actingAs($user)
            ->get('/__test/admin-access')
            ->assertOk()
            ->assertSee('OK');
    }

    public function test_unverified_admin_cannot_access_verified_admin_route(): void
    {
        $user = $this->createAuthenticatedUser('admin', false);

        $this->actingAs($user)
            ->get('/__test/admin-access-verified')
            ->assertRedirect('/email/verify');
    }
}
