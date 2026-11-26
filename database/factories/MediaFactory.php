<?php

namespace Database\Factories;

use App\Models\Media;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Media>
 */
class MediaFactory extends Factory
{
    public function definition(): array
    {
        return [
            'title' => fake()->unique()->words(3, true),
            'type' => fake()->randomElement(['anime', 'drama', 'manga', 'light_novel']),
            'genre' => fake()->randomElement(['Action', 'Adventure', 'Drama', 'Fantasy', 'Romance']),
            'description' => fake()->sentence(),
            'release_year' => fake()->numberBetween(2000, 2025),
            'cover_url' => null,
        ];
    }
}
