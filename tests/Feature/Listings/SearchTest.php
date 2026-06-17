<?php
namespace Tests\Feature\Listings;

use App\Models\Listing;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SearchTest extends TestCase {
    use RefreshDatabase;
    private User $user;
    
    protected function setUp(): void {
        parent::setUp();
        $this->user = User::factory()->create();
    }
    public function test_listings_can_be_filtered_by_search(): void {
        $user = User::factory()->create();
        Listing::factory()->create([
            'user_id' => $user->id,
            'title' => 'Mjolnir Sacred Relic',
            'tags' => 'thor, hammer',
            'description' => 'The hammer of Thor.'
        ]);
        Listing::factory()->create([
            'user_id' => $user->id,
            'title' => 'Tesseract Artifact',
            'tags' => 'space, infinity',
            'description' => 'A glowing, cube-shaped containment vessel',
        ]);

        $this->get('/?search=Mjolnir')
            ->assertSee('Mjolnir Sacred Relic')
            ->assertDontSee('Tesseract Artifact');
    }
    public function test_listings_can_be_filtered_by_category(): void {
        $user = User::factory()->create();
        Listing::factory()->create([
            'user_id' => $user->id,
            'category' => 'Artifact',
            'title' => 'Casket of Ancient Winters'
        ]);
        Listing::factory()->create([
            'user_id' => $user->id,
            'category' => 'Lore Entry',
            'title' => 'Ragnarok Story'
        ]);

        $this->get('/?category=Artifact')
            ->assertSee('Casket of Ancient Winters')
            ->assertDontSee('Ragnarok Story');
    }
    // #9 Issue
    public function test_search_returns_matching_listings(): void {
        Listing::factory()->create([
            'user_id' => $this->user->id,
            'title' => 'Loki Variant Figure',
            'tags' => 'variant, mcu, figure'
        ]);
        Listing::factory()->create([
            'user_id' => $this->user->id,
            'title' => 'Thor Hammer Replica',
            'tags' => 'thor, asgard, hammer'
        ]);
        $response = $this->get('/?search=loki');
        $response->assertStatus(200);
        $response->assertSee('Loki Variant Figure');
        $response->assertDontSee('Thor Hammer Replica');
    }
    public function test_search_empty_string_returns_all_listings(): void {
        Listing::factory()->create([
            'user_id' => $this->user->id
        ]);
        $response = $this->get('/?search=');
        $response->assertStatus(200);
        $response->assertDontSee('No listings found');
    }
    public function test_tag_filter_returns_matching_listings(): void {
        Listing::factory()->create([
            'user_id' => $this->user->id,
            'title' => 'Loki Variant Figure',
            'tags' => 'TVA, Variant, Trickster'
        ]);
        Listing::factory()->create([
            'user_id' => $this->user->id,
            'title' => 'Thor Hammer Replica',
            'tags' => 'Asgard, Thor'
        ]);
        $response = $this->get('/?tag=TVA');
        $response->assertStatus(200);
        $response->assertSee('Loki Variant Figure');
        $response->assertDontSee('Thor Hammer Replica');
    }
    //Sanitization
    public function test_search_percent_wildcard_does_not_return_all_listings(): void {
        Listing::factory()->count(3)->create([
            'user_id' => $this->user->id,
            'title' => 'Loki Variant Figure'
        ]);
        $response = $this->get('/?search=%');
        $response->assertStatus(200);
        $response->assertSee('No listings found');
    }
    public function test_search_underscore_does_not_act_wildcard(): void {
        Listing::factory()->count(3)->create([
            'user_id' => $this->user->id,
            'title' => 'Loki Variant Figure'
        ]);
        $response = $this->get('/?search=_');
        $response->assertStatus(200);
        $response->assertSee('No listings found');
    }
    public function test_tag_filter_percent_wildcard_does_not_return_all_listings(): void {
        Listing::factory()->count(3)->create([
            'user_id' => $this->user->id,
            'tags' => 'TVA, Variant, Trickster'
        ]);
        $response = $this->get('/?tag=%');
        $response->assertStatus(200);
        $response->assertSee('No listings found');
    }
}

