<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_access_profile(): void
    {
        $response = $this->get('/profile');

        $response->assertRedirect('/login');
    }

    public function test_unverified_user_cannot_access_profile(): void
    {
        $user = User::factory()->create([
            'email_verified_at' => null,
        ]);

        $response = $this->actingAs($user)->get('/profile');

        $response->assertRedirect('/email/verify');
    }

    public function test_user_can_only_see_their_own_profile(): void
    {
        $userA = User::factory()->create([
            'name' => 'User A',
            'email' => 'usera@example.com',
            'phone' => '+9647701234567',
            'email_verified_at' => now(),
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
            'phone' => '07701234569',
        ]);

        $response->assertRedirect('/profile');

        $this->assertDatabaseHas('users', [
            'id' => $userA->id,
            'name' => 'Updated A',
            'email' => 'updateda@example.com',
            'phone' => '07701234569',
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
        ]);

        $response = $this->actingAs($user)->put('/profile/password', [
            'current_password' => 'WrongPassword123!',
            'new_password' => 'NewPassword123!',
            'new_password_confirmation' => 'NewPassword123!',
        ]);

        $response->assertStatus(422);

        $user->refresh();

        $this->assertTrue(Hash::check('OldPassword123!', $user->password));
        $this->assertFalse(Hash::check('NewPassword123!', $user->password));
    }

    public function test_user_can_change_password_with_correct_current_password(): void
    {
        $user = User::factory()->create([
            'password' => 'OldPassword123!',
            'email_verified_at' => now(),
        ]);

        $response = $this->actingAs($user)->put('/profile/password', [
            'current_password' => 'OldPassword123!',
            'new_password' => 'NewPassword123!',
            'new_password_confirmation' => 'NewPassword123!',
        ]);

        $response->assertRedirect('/profile');

        $user->refresh();

        $this->assertTrue(Hash::check('NewPassword123!', $user->password));
        $this->assertFalse(Hash::check('OldPassword123!', $user->password));
    }
}
