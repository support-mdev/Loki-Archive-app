<?php

namespace Database\Factories;

use App\Models\Listing;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Listing>
 */
class ListingFactory extends Factory
{

    public function definition(): array
    {
        return [
            'user_id' => \App\Models\User::factory(),
            'title' => $this->faker->sentence(),
            'source' => $this->faker->company(),
            'category' => $this->faker->randomElement(['Artifact', 'Norse Mythology', 'Variant Record', 'Timeline Event', 'Sacred Relic', 'Merchantry Object', 'Lore Entry']),
            'origin' => $this->faker->randomElement(['MCU','Norse Mythology', 'Comics', 'TVA']),
            'tags' => 'loki, trickster, asgard',
            'contact' => null,
            'website' => $this->faker->url(),
            'image' => null,
            'description' => $this->faker->paragraph(5),
        ];
    }
}
