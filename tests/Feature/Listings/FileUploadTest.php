<?php

namespace Tests\Feature\Listings;

use App\Models\Listing;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class FileUploadTest extends TestCase {
    use RefreshDatabase;
    private User $user;

    protected function setUp(): void {
        parent::setUp();
        $this->user = User::factory()->create();
    }

    private function validListingData(array $overrides = []): array {
        return array_merge([
            'source'      => 'Marvel Store',
            'title'       => 'Loki Variant Figure',
            'category'    => 'Artifact',
            'origin'      => 'MCU',
            'contact'     => null,
            'website'     => null,
            'tags'        => 'TVA, Variant',
            'description' => 'A rare Loki variant collectible.',
        ], $overrides);
    }
    public function test_non_image_file_is_rejected(): void {
        Storage::fake('public');
        $this->actingAs($this->user);
        $response = $this->post('/listings', $this->validListingData([
            'image' => UploadedFile::fake()->create('document.pdf', 500, 'application/pdf'),
        ]));

        $response->assertSessionHasErrors(['image']);
    }
    public function test_old_image_deleted_when_updating_listing(): void {
        Storage::fake('public');
        $this->actingAs($this->user);
        $oldImage = UploadedFile::fake()->create('old.jpg', 100, 'image/jpeg');
        $oldPath = $oldImage->store('images', 'public');
        $listing = Listing::factory()->create([
            'user_id' => $this->user->id,
            'image'   => $oldPath,
        ]);
        $newImage = UploadedFile::fake()->create('new.jpg', 100, 'image/jpeg');
        $this->put("/listings/{$listing->id}", array_merge($this->validListingData(), [
            'image' => $newImage,
        ]));
        Storage::disk('public')->assertMissing($oldPath);
        Storage::disk('public')->assertExists($listing->fresh()->image);
    }
    // --- Image Handling ---
    public function test_deleting_listing_removes_image_from_storage(): void {
        Storage::fake('public');
        $user = User::factory()->create();
        $file = UploadedFile::fake()->createWithContent(
            'loki.jpg',
            base64_decode('/9j/4AAQSkZJRgABAQEASABIAAD/2wBDAAgGBgcGBQgHBwcJCQgKDBQNDAsLDBkSEw8U' .
            'HRofHh0aHBwgJC4nICIsIxwcKDcpLDAxNDQ0Hyc5PTgyPC4zNDL/2wBDAQkJCQwLDBgN' .
            'DRgyIRwhMjIyMjIyMjIyMjIyMjIyMjIyMjIyMjIyMjIyMjIyMjIyMjIyMjIyMjIyMjIy' .
            'MjIyMjL/wAARCAABAAEDASIAAhEBAxEB/8QAFAABAAAAAAAAAAAAAAAAAAAACf/EABQQAQAA' .
            'AAAAAAAAAAAAAAAAAP/EABQBAQAAAAAAAAAAAAAAAAAAAAD/xAAUEQEAAAAAAAAAAAAAAAAA' .
            'AAAA/9oADAMBAAIRAxEAPwCwABmX/9k=')
        );

        $this->actingAs($user)->post('/listings', [
            'title' => 'Image Test Entry',
            'source' => 'Test Source',
            'category' => 'Artifact',
            'origin' => 'MCU',
            'tags' => 'loki',
            'description' => 'Testing image deletion on destroy.',
            'image' => $file,
        ]);
        $listing = Listing::where('title', 'Image Test Entry')->first();
        $imagePath = $listing->image;
        Storage::disk('public')->assertExists($imagePath);
        $this->actingAs($user)->delete("/listings/{$listing->id}");
        Storage::disk('public')->assertMissing($imagePath);
    }
}