<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    // --- Successful Registration ---

    public function test_user_can_register(): void
    {
        $this->post('/users', [
            'name' => 'Loki Laufeyson',
            'email' => 'loki@asgard.com',
            'password' => 'glorious',
            'password_confirmation' => 'glorious'
        ])->assertRedirect('/');

        $this->assertDatabaseHas('users', ['email' => 'loki@asgard.com']);
    }

    public function test_user_is_logged_in_after_registration(): void
    {
        $this->post('/users', [
            'name' => 'Loki Laufeyson',
            'email' => 'loki@asgard.com',
            'password' => 'glorious',
            'password_confirmation' => 'glorious'
        ]);

        $this->assertAuthenticated();
    }

    // --- Registration Validation ---

    public function test_registration_requires_valid_email(): void
    {
        $this->post('/users', [
            'name' => 'Loki',
            'email' => 'random-email-asgard',
            'password' => 'glorious',
            'password_confirmation' => 'glorious'
        ])->assertSessionHasErrors('email');
    }

    public function test_registration_requires_unique_email(): void
    {
        User::factory()->create(['email' => 'loki@asgard.com']);

        $this->post('/users', [
            'name' => 'Loki Laufey',
            'email' => 'loki@asgard.com',
            'password' => 'glorious',
            'password_confirmation' => 'glorious',
        ])->assertSessionHasErrors('email');
    }

    public function test_registration_requires_password_confirmation(): void
    {
        $this->post('/users', [
            'name' => 'Loki',
            'email' => 'loki@asgard.com',
            'password' => 'glorious',
            'password_confirmation' => 'Lglorious'
        ])->assertSessionHasErrors('password');
    }

    public function test_registration_requires_minimum_password_length(): void
    {
        $this->post('/users', [
            'name' => 'Loki',
            'email' => 'loki@asgard.com',
            'password' => 'glor',
            'password_confirmation' => 'glor'
        ])->assertSessionHasErrors('password');
    }

    public function test_registration_requires_minimum_name_length(): void
    {
        $this->post('/users', [
            'name' => 'Lo',
            'email' => 'loki@asgard.com',
            'password' => 'glorious',
            'password_confirmation' => 'glorious'
        ])->assertSessionHasErrors('name');
    }
}
