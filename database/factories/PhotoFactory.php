<?php

namespace Database\Factories;

use App\Models\Album;
use App\Models\Photo;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Photo>
 */
class PhotoFactory extends Factory
{
    /** @return array<string, mixed> */
    public function definition(): array
    {
        return [
            'album_id' => Album::factory(),
            'title' => fake()->sentence(3),
            'caption' => fake()->paragraph(),
            'file_path' => 'placeholders/school.svg',
            'thumbnail_path' => 'placeholders/school.svg',
            'taken_at' => fake()->dateTimeBetween('-2 years', 'now')->format('Y-m-d'),
            'sort_order' => fake()->numberBetween(0, 20),
            'is_featured' => false,
        ];
    }

    public function featured(): static
    {
        return $this->state(fn (array $attributes) => ['is_featured' => true]);
    }
}
