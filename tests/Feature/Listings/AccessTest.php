<?php

namespace Tests\Feature\Listings;

use App\Models\Listing;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AccessTest extends TestCase {
    use RefreshDatabase;

    //Guest Access

    public function test_guest_cannot_access_create_form(): void {
        $this->get('/listings/create')->assertRedirect('/login');
    }
    public function test_guest_cannot_access_edit_form(): void {
        $listing = Listing::factory()->create();
        $this->get("/listings/{$listing->id}/edit")->assertRedirect('/login');
    }
    public function test_guest_cannot_access_manage_page(): void {
        $this->get('/listings/manage')->assertRedirect('/login');
    }
    public function test_guest_cannot_create_listing(): void {
        $this->post('/listings', [
            'title' => 'Test Entry',
            'source' => 'Marvel Store',
            'category' => 'Artifact',
            'origin' => 'MCU',
            'tags' => 'loki, tva',
            'description' => 'Some lore details here.'
        ])->assertRedirect('/login');

        $this->assertDatabaseMissing('listings', ['title' => 'Test Entry']);
    }
    public function test_guest_cannot_update_listing(): void {
        $listing = Listing::factory()->create();
        $this->put("/listings/{$listing->id}", [
            'title' => 'Name Title',
            'source' => 'Name Source',
            'category' => 'Artifact',
            'origin' => 'MCU',
            'tags' => 'hacked',
            'description' => 'blah blah description'
        ])->assertRedirect('/login');
    }
    //Authenticated Access
    public function test_authenticated_user_can_access_manage_page(): void {
        $user = User::factory()->create();
        $this->actingAs($user)->get('/listings/manage')->assertStatus(200);
    }
    public function test_guest_cannot_delete_listing(): void {
        $user = User::factory()->create();
        $listing = Listing::factory()->create(['user_id' => $user->id]);
        $response = $this->delete("/listings/{$listing->id}");
        $response->assertRedirect('/login');
    }
}