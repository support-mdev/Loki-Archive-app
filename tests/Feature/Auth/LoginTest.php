<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LoginTest extends TestCase {
    use RefreshDatabase;

    // --- Successful Login and Logout ---
    public function test_user_can_login(): void {
        $user = User::factory()->create(['password' => bcrypt('glorious')]);

        $this->post('/login', [
            'email' => $user->email,
            'password' => 'glorious'
        ])->assertRedirect('/');

        $this->assertAuthenticatedAs($user);
    }
    public function test_user_can_logout(): void {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post('/logout')
            ->assertRedirect('/');

        $this->assertGuest();
    }
    // --- Failed Login ---
    public function test_user_cannot_login_with_wrong_password(): void {
        $user = User::factory()->create();

        $this->post('/login', [
            'email' => $user->email,
            'password' => 'wrongpassword'
        ])->assertSessionHasErrors('email');

        $this->assertGuest();
    }
}