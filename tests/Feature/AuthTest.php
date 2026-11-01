<?php

namespace Tests\Feature;

use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthTest extends TestCase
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
    }

    public function test_user_can_register_with_valid_data_and_receives_remember_login(): void
    {
        $oldSessionId = session()->getId();

        $response = $this->post('/register', [
            'name' => 'Mahdi Muslim',
            'email' => 'mahdi@example.com',
            'phone' => '07701234567',
            'password' => 'StrongPassword123!',
            'password_confirmation' => 'StrongPassword123!',
            'terms' => true,
        ]);

        $response->assertRedirect('/');

        $this->assertAuthenticated();

        $user = User::where('email', 'mahdi@example.com')->first();

        $this->assertNotNull($user);
        $this->assertTrue($user->hasRole('customer'));
        $this->assertTrue(Hash::check('StrongPassword123!', $user->password));

        $this->assertNotNull($user->remember_token);
        $this->assertNotNull($user->remember_token_rotated_at);
        $this->assertNotNull($user->remember_expires_at);

        $this->assertTrue(
            $user->remember_expires_at->between(
                now()->addDays(29)->subMinute(),
                now()->addDays(30)->addMinute()
            )
        );

        $this->assertNotSame($oldSessionId, session()->getId());

        $response->assertCookie(
            Auth::guard('web')->getRecallerName()
        );
    }

    public function test_registration_rejects_duplicate_email(): void
    {
        User::factory()->create([
            'email' => 'mahdi@example.com',
        ]);

        $response = $this->from('/register')->post('/register', [
            'name' => 'Another User',
            'email' => 'mahdi@example.com',
            'phone' => '07701234567',
            'password' => 'StrongPassword123!',
            'password_confirmation' => 'StrongPassword123!',
            'terms' => true,
        ]);

        $response->assertRedirect('/register');
        $response->assertSessionHasErrors('email');
    }

    public function test_registration_rejects_duplicate_phone(): void
    {
        User::factory()->create([
            'phone' => '+9647701234567',
        ]);

        $response = $this->from('/register')->post('/register', [
            'name' => 'Another User',
            'email' => 'another@example.com',
            'phone' => '07701234567',
            'password' => 'StrongPassword123!',
            'password_confirmation' => 'StrongPassword123!',
            'terms' => true,
        ]);

        $response->assertRedirect('/register');
        $response->assertSessionHasErrors('phone');
    }

    public function test_registration_rejects_weak_password(): void
    {
        $response = $this->from('/register')->post('/register', [
            'name' => 'Mahdi Muslim',
            'email' => 'mahdi@example.com',
            'phone' => '07701234567',
            'password' => 'password',
            'password_confirmation' => 'password',
            'terms' => true,
        ]);

        $response->assertRedirect('/register');
        $response->assertSessionHasErrors('password');

        $this->assertDatabaseMissing('users', [
            'email' => 'mahdi@example.com',
        ]);
    }

    public function test_user_can_login_with_valid_credentials_and_receives_remember_login(): void
    {
        $user = User::factory()->create([
            'email' => 'mahdi@example.com',
            'password' => 'StrongPassword123!',
        ]);

        $oldSessionId = session()->getId();

        $response = $this->post('/login', [
            'email' => 'MAHDI@EXAMPLE.COM',
            'password' => 'StrongPassword123!',
        ]);

        $response->assertRedirect('/');

        $this->assertAuthenticatedAs($user);

        $user->refresh();

        $this->assertNotNull($user->remember_token);
        $this->assertNotNull($user->remember_token_rotated_at);
        $this->assertNotNull($user->remember_expires_at);

        $this->assertTrue(
            $user->remember_expires_at->between(
                now()->addDays(29)->subMinute(),
                now()->addDays(30)->addMinute()
            )
        );

        $this->assertNotSame($oldSessionId, session()->getId());

        $response->assertCookie(
            Auth::guard('web')->getRecallerName()
        );
    }

    public function test_login_rejects_wrong_password(): void
    {
        User::factory()->create([
            'email' => 'mahdi@example.com',
            'password' => 'StrongPassword123!',
        ]);

        $response = $this->from('/login')->post('/login', [
            'email' => 'mahdi@example.com',
            'password' => 'WrongPassword123!',
        ]);

        $response->assertRedirect('/login');
        $response->assertSessionHasErrors('email');

        $this->assertGuest();
    }
}
