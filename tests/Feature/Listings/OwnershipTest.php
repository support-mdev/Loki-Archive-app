<?php

namespace Tests\Feature\Listings;

use App\Models\Listing;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OwnershipTest extends TestCase {
    use RefreshDatabase;
    //Ownership Access
    public function test_non_owner_cannot_access_edit_form(): void {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();
        $listing = Listing::factory()->create(['user_id' => $owner->id]);
        $this->actingAs($otherUser)->get("/listings/{$listing->id}/edit")->assertForbidden();
    }
        // --- Update ---

    public function test_owner_can_update_their_listing(): void
    {
        $user = User::factory()->create();
        $listing = Listing::factory()->create(['user_id' => $user->id]);

        $this->actingAs($user)->put("/listings/{$listing->id}", [
            'title' => 'Updated Title',
            'source' => 'Updated Source',
            'category' => 'Artifact',
            'origin' => 'MCU',
            'tags' => 'loki',
            'description' => 'Updated description'
        ])->assertRedirect();

        $this->assertDatabaseHas('listings', [
            'id' => $listing->id,
            'title' => 'Updated Title'
        ]);
    }

    public function test_non_owner_cannot_update_listings(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();
        $listing = Listing::factory()->create(['user_id' => $owner->id]);

        $this->actingAs($otherUser)->put("/listings/{$listing->id}", [
            'title' => 'Hacked Title',
            'source' => 'Hacked',
            'category' => 'Artifact',
            'origin' => 'MCU',
            'tags' => 'hacked',
            'description' => 'Hacked description'
        ])->assertForbidden();

        $this->assertDatabaseMissing('listings', ['title' => 'Hacked Title']);
    }

    // --- Delete ---

    public function test_owner_can_delete_their_listing(): void
    {
        $user = User::factory()->create();
        $listing = Listing::factory()->create(['user_id' => $user->id]);

        $this->actingAs($user)
            ->delete("/listings/{$listing->id}")
            ->assertRedirect('/');

        $this->assertDatabaseMissing('listings', ['id' => $listing->id]);
    }

    public function test_non_owner_cannot_delete_listings(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();
        $listing = Listing::factory()->create(['user_id' => $owner->id]);

        $this->actingAs($otherUser)
            ->delete("/listings/{$listing->id}")
            ->assertForbidden();

        $this->assertDatabaseHas('listings', ['id' => $listing->id]);
    }
}
