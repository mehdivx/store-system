<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_access_profile(): void
    {
        $this->get('/profile')
            ->assertRedirect('/login');
    }

    public function test_unverified_user_cannot_access_profile(): void
    {
        $user = User::factory()->create([
            'email_verified_at' => null,
            'remember_token' => str_repeat('a', 60),
            'remember_expires_at' => now()->addDays(30),
            'remember_token_rotated_at' => now(),
        ]);

        $this->actingAs($user)
            ->get('/profile')
            ->assertRedirect('/email/verify');
    }

    public function test_user_can_only_see_their_own_profile(): void
    {
        $userA = User::factory()->create([
            'name' => 'User A',
            'email' => 'usera@example.com',
            'phone' => '+9647701234567',
            'email_verified_at' => now(),
            'remember_token' => str_repeat('a', 60),
            'remember_expires_at' => now()->addDays(30),
            'remember_token_rotated_at' => now(),
        ]);

        User::factory()->create([
            'name' => 'User B',
            'email' => 'userb@example.com',
            'phone' => '+9647701234568',
            'email_verified_at' => now(),
        ]);

        $response = $this->actingAs($userA)->get('/profile');

        $response->assertOk();
        $response->assertSee('User A');
        $response->assertSee('usera@example.com');
        $response->assertDontSee('userb@example.com');
    }

    public function test_user_can_update_only_their_own_profile(): void
    {
        $userA = User::factory()->create([
            'name' => 'User A',
            'email' => 'usera@example.com',
            'phone' => '+9647701234567',
            'email_verified_at' => now(),
            'remember_token' => str_repeat('a', 60),
            'remember_expires_at' => now()->addDays(30),
            'remember_token_rotated_at' => now(),
        ]);

        $userB = User::factory()->create([
            'name' => 'User B',
            'email' => 'userb@example.com',
            'phone' => '+9647701234568',
            'email_verified_at' => now(),
        ]);

        $response = $this->actingAs($userA)->put('/profile', [
            'name' => 'Updated A',
            'email' => 'updateda@example.com',
            'phone' => '+9647701234569',
        ]);

       

        $this->assertDatabaseHas('users', [
            'id' => $userA->id,
            'name' => 'Updated A',
            'email' => 'updateda@example.com',
            'phone' => '+9647701234569',
            'email_verified_at' => null,
        ]);

        $this->assertDatabaseHas('users', [
            'id' => $userB->id,
            'name' => 'User B',
            'email' => 'userb@example.com',
            'phone' => '+9647701234568',
        ]);
    }

  public function test_password_change_requires_current_password(): void
{
    $user = User::factory()->create([
        'password' => 'OldPassword123!',
        'email_verified_at' => now(),
        'remember_token' => str_repeat('a', 60),
        'remember_expires_at' => now()->addDays(30),
        'remember_token_rotated_at' => now(),
    ]);

    $response = $this->actingAs($user)->put('/profile/password', [
        'current_password' => 'WrongPassword123!',
        'new_password' => 'NewPassword123!',
        'new_password_confirmation' => 'NewPassword123!',
    ]);
$response->assertUnprocessable();
$response->assertJsonValidationErrors([
    'current_password' => 'كلمة المرور الحالية غير صحيحة.',
]);

    $user->refresh();

    $this->assertTrue(
        Hash::check('OldPassword123!', $user->password)
    );

    $this->assertFalse(
        Hash::check('NewPassword123!', $user->password)
    );
}

    public function test_user_can_change_password_and_keep_current_session(): void
    {
        $user = User::factory()->create([
            'password' => 'OldPassword123!',
            'email_verified_at' => now(),
            'remember_token' => str_repeat('a', 60),
            'remember_expires_at' => now()->addDays(10),
            'remember_token_rotated_at' => now(),
        ]);

        $oldRememberToken = $user->remember_token;

        $response = $this->actingAs($user)->put('/profile/password', [
            'current_password' => 'OldPassword123!',
            'new_password' => 'NewPassword123!',
            'new_password_confirmation' => 'NewPassword123!',
        ]);

       

        $user->refresh();

        $this->assertTrue(Hash::check('NewPassword123!', $user->password));
        $this->assertFalse(Hash::check('OldPassword123!', $user->password));

        $this->assertNotSame($oldRememberToken, $user->remember_token);
        $this->assertNotNull($user->remember_token_rotated_at);
        $this->assertNotNull($user->remember_expires_at);

        $this->assertTrue(
            $user->remember_expires_at->between(
                now()->addDays(29)->subMinute(),
                now()->addDays(30)->addMinute()
            )
        );

        $this->assertAuthenticatedAs($user);
    }

    public function test_password_change_revokes_other_database_sessions(): void
    {
        config(['session.driver' => 'database']);

        $user = User::factory()->create([
            'password' => 'OldPassword123!',
            'email_verified_at' => now(),
            'remember_token' => str_repeat('a', 60),
            'remember_expires_at' => now()->addDays(10),
            'remember_token_rotated_at' => now(),
        ]);

        DB::table('sessions')->insert([
            'id' => 'other-device-session',
            'user_id' => $user->getAuthIdentifier(),
            'ip_address' => '127.0.0.1',
            'user_agent' => 'Other device',
            'payload' => '',
            'last_activity' => now()->timestamp,
        ]);

        $this->actingAs($user)
            ->put('/profile/password', [
                'current_password' => 'OldPassword123!',
                'new_password' => 'NewPassword123!',
                'new_password_confirmation' => 'NewPassword123!',
            ])
            ->assertRedirect('/profile');

        $this->assertDatabaseMissing('sessions', [
            'id' => 'other-device-session',
        ]);

        $this->assertAuthenticatedAs($user);
    }
}
