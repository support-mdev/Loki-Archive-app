<?php

namespace Tests\Feature\Listings;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CrudTest extends TestCase
{
    use RefreshDatabase;

    // --- Create ---

    public function test_authenticated_user_can_create_listing(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post('/listings', [
            'title' => 'Loki Variant Figure',
            'source' => 'Marvel Store',
            'category' => 'Artifact',
            'origin' => 'MCU',
            'tags' => 'loki, tva',
            'description' => 'A detailed description of the Loki Variant Figure.'
        ])->assertRedirect('/');

        $this->assertDatabaseHas('listings', ['title' => 'Loki Variant Figure']);
    }

    public function test_listing_requires_all_fields(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post('/listings', [])
            ->assertSessionHasErrors(['title', 'description', 'source', 'category', 'origin', 'tags']);
    }

}