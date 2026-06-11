<?php

namespace Tests\Feature\Listings;

use App\Models\Listing;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;


class MassAssignmentTest extends TestCase {
    use RefreshDatabase;
    private function validListingData(array $overrides = []): array {
        return array_merge([
            'source' => 'Marvel Store',
            'title' => 'Loki Variant Figure',
            'category' => 'Artifact',
            'origin' => 'MCU',
            'contact' => null,
            'website' => null,
            'tags' => 'TVA, Variant',
            'description' => 'A rare Loki Variant Collectible.'
        ], $overrides);
    }
    public function test_user_cannot_assign_custom_user_id_when_creating_listing(): void {
        Storage::fake('public');
        $authenticatedUser = User::factory()->create();
        $targetUser = User::factory()->create();
        $this->actingAs($authenticatedUser);
        $payload = $this->validListingData(['user_id' => $targetUser->id,]);

        $this->post('/listings', $payload);
        $listing = Listing::first();
        $this->assertNotNull($listing);
        $this->assertEquals($authenticatedUser->id, $listing->user_id);
        $this->assertNotEquals($targetUser->id, $listing->user_id);
    }
    public function test_listing_user_id_always_authenticated_user(): void {
        Storage::fake('public');
        $authenticatedUser = User::factory()->create();
        $this->actingAs($authenticatedUser);
        $this->post('/listings', $this->validListingData());
        $listing = Listing::first();

        $this->assertNotNull($listing);
        $this->assertEquals($authenticatedUser->id, $listing->user_id);
    }
    public function test_user_id_not_in_fillable(): void {
        $listing = new Listing();
        $this->assertNotContains('user_id', $listing->getFillable());
    }
}
