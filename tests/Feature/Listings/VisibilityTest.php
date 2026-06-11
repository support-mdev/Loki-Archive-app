<?php

namespace Tests\Feature\Listings;

use App\Models\Listing;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class VisibilityTest extends TestCase
{
    use RefreshDatabase;

    public function test_homepage_loads_successfully(): void
    {
        $this->get('/')->assertStatus(200);
    }

    public function test_single_listing_page_loads_successfully(): void
    {
        $listing = Listing::factory()->create();
        $this->get("/listings/{$listing->id}")->assertStatus(200);
    }

}