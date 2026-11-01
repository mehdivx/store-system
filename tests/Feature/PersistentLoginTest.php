<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class PersistentLoginTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_always_issues_a_30_day_remember_cookie(): void
    {
        $user = User::factory()->create([
            'email_verified_at' => now(),
            'password' => 'CurrentPass123!',
        ]);

        $response = $this->post(route('login.store'), [
            'email' => $user->email,
            'password' => 'CurrentPass123!',
        ]);

        $response->assertRedirect('/');

        $user->refresh();

        $this->assertAuthenticatedAs($user);

        $this->assertNotNull($user->remember_token);
        $this->assertNotNull($user->remember_token_rotated_at);
        $this->assertNotNull($user->remember_expires_at);

        $this->assertTrue(
            $user->remember_expires_at->between(
                now()->addDays(29)->subMinute(),
                now()->addDays(30)->addMinute()
            )
        );

        $response->assertCookie(
            Auth::guard('web')->getRecallerName()
        );
    }

    public function test_expired_remember_login_ends_the_current_session(): void
    {
        $user = User::factory()->create([
            'email_verified_at' => now(),
            'remember_token' => str_repeat('a', 60),
            'remember_expires_at' => now()->subSecond(),
            'remember_token_rotated_at' => now()->subDays(2),
        ]);

        $this->actingAs($user)
            ->get('/profile')
            ->assertRedirect(route('login'));

        $this->assertGuest();
    }

    public function test_logout_invalidates_remember_login(): void
    {
        $user = User::factory()->create([
            'remember_token' => str_repeat('a', 60),
            'remember_expires_at' => now()->addDays(30),
            'remember_token_rotated_at' => now(),
        ]);

        $oldRememberToken = $user->remember_token;

        $this->actingAs($user)
            ->post(route('logout'))
            ->assertRedirect('/');

        $this->assertGuest();

        $user->refresh();

        $this->assertNotSame(
            $oldRememberToken,
            $user->remember_token
        );

        $this->assertNull($user->remember_expires_at);
    }

    public function test_remember_token_is_rotated_after_24_hours_without_ending_active_session(): void
    {
        $user = User::factory()->create([
            'email_verified_at' => now(),
            'remember_token' => str_repeat('a', 60),
            'remember_expires_at' => now()->addDays(30),
            'remember_token_rotated_at' => now()->subDay(),
        ]);

        $oldRememberToken = $user->remember_token;

        $this->travel(1)->seconds();

        $this->actingAs($user)
            ->get('/profile')
            ->assertSuccessful();

        $user->refresh();

        $this->assertNotSame(
            $oldRememberToken,
            $user->remember_token
        );

        $this->assertTrue(
            $user->remember_token_rotated_at->greaterThan(
                now()->subMinute()
            )
        );

        $this->assertNotNull($user->remember_expires_at);

        $this->assertAuthenticatedAs($user);
    }

    public function test_password_change_keeps_current_session_and_renews_remember_login(): void
    {
        config(['session.driver' => 'database']);

        $user = User::factory()->create([
            'email_verified_at' => now(),
            'password' => 'CurrentPass123!',
            'remember_token' => str_repeat('a', 60),
            'remember_expires_at' => now()->addDays(10),
            'remember_token_rotated_at' => now(),
        ]);

        DB::table('sessions')->insert([
            'id' => 'other-device-session',
            'user_id' => $user->getAuthIdentifier(),
            'ip_address' => '127.0.0.1',
            'user_agent' => 'Test device',
            'payload' => '',
            'last_activity' => now()->timestamp,
        ]);

        $oldRememberToken = $user->remember_token;

        $response = $this->actingAs($user)
            ->put('/profile/password', [
                'current_password' => 'CurrentPass123!',
                'new_password' => 'NewSecurePass456!',
                'new_password_confirmation' => 'NewSecurePass456!',
            ]);

        $response->assertRedirect(route('profile'));

        $user->refresh();

        $this->assertNotSame(
            $oldRememberToken,
            $user->remember_token
        );

        $this->assertNotNull($user->remember_expires_at);
        $this->assertNotNull($user->remember_token_rotated_at);

        $this->assertTrue(
            $user->remember_expires_at->between(
                now()->addDays(29)->subMinute(),
                now()->addDays(30)->addMinute()
            )
        );

        $this->assertDatabaseMissing('sessions', [
            'id' => 'other-device-session',
        ]);

        $this->assertAuthenticatedAs($user);
    }
}
