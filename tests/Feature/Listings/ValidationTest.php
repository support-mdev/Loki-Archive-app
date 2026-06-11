<?php

namespace Tests\Feature\Listings;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ValidationTest extends TestCase {
    use RefreshDatabase;
    private User $user;

    protected function setUp(): void {
        parent::setUp();
        $this->user = User::factory()->create();
    }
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
    public function test_listing_fields_enforce_max_lengths(): void {
        Storage::fake('public');
        $this->actingAs($this->user);
        $response = $this->post('/listings', [
            'source'      => str_repeat('a', 256),
            'title'       => str_repeat('a', 256),
            'category'    => 'Artifact',
            'origin'      => str_repeat('a', 256),
            'contact'     => str_repeat('a', 244) . '@example.com',
            'website'     => 'https://' . str_repeat('a', 248) . '.com',
            'tags'        => str_repeat('a', 256),
            'description' => str_repeat('a', 5001),
        ]);

        $response->assertSessionHasErrors([
            'source',
            'title',
            'origin',
            'tags',
            'description',
        ]);
    }
    public function test_invalid_website_is_rejected(): void {
        Storage::fake('public');
        $this->actingAs($this->user);
        $response = $this->post('/listings', $this->validListingData([
            'website' => 'not-a-valid-url',
        ]));

        $response->assertSessionHasErrors(['website']);
    }
    public function test_invalid_contact_is_rejected(): void {
        Storage::fake('public');
        $this->actingAs($this->user);
        $response = $this->post('/listings', $this->validListingData([
            'contact' => 'not-an-email',
        ]));

        $response->assertSessionHasErrors(['contact']);
    }
    public function test_listing_created_without_optional_fields(): void {
        Storage::fake('public');
        $this->actingAs($this->user);
        $response = $this->post('/listings', $this->validListingData([
            'contact' => null,
            'website' => null,
            'image'   => null,
        ]));

        $response->assertRedirect('/');
        $this->assertDatabaseHas('listings', ['title' => 'Loki Variant Figure']);
    }
}
