<?php

namespace Tests\Feature\Listings;

use App\Models\Listing;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FactoryTest extends TestCase {
    use RefreshDatabase;

    public function test_listing_factory_creates_valid_listing(): void {
        $user = User::factory()->create();
        $listing = Listing::factory()->create(['user_id' => $user->id]);

        $this->assertDatabaseHas('listings', ['id' => $listing->id]);
        $this->assertNotEmpty($listing->title);
        $this->assertNotEmpty($listing->tags);
        $this->assertNotEmpty($listing->description);
        $this->assertEquals($user->id, $listing->user_id);
    }
    public function test_database_seeder_runs_successfully(): void {
        $this->seed();
        $this->assertDatabaseCount('users', 1);
        $this->assertDatabaseCount('listings', 6);
    }
}