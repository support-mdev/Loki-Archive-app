<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class RateLimitTest extends TestCase {
    use RefreshDatabase;

    protected function setUp(): void {
        parent::setUp();
        Cache::flush();
    }
    public function test_login_rate_limited(): void {
        $user = User::factory()->create();
        for ($i = 0; $i < 6; $i++) {
            $response = $this->post('/login', [
                'email'    => $user->email,
                'password' => 'wrong-password',
            ]);
        }
        $response->assertStatus(429);
    }
}