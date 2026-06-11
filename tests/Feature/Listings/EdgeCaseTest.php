<?php

namespace Tests\Feature\Listings;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EdgeCaseTest extends TestCase {
    use RefreshDatabase;

    public function test_nonexistent_listing_returns_404(): void {
        $response = $this->get('/listings/99999');
        $response->assertStatus(404);
    }
}