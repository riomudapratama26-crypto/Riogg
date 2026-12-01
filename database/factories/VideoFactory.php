<?php

namespace Database\Factories;

use App\Models\Video;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Video>
 */
class VideoFactory extends Factory
{
    /** @return array<string, mixed> */
    public function definition(): array
    {
        $title = fake()->unique()->sentence(3);

        return [
            'title' => $title,
            'slug' => Str::slug($title).'-'.fake()->unique()->uuid(),
            'description' => fake()->paragraph(),
            'source_type' => 'youtube',
            'video_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
            'file_path' => null,
            'thumbnail_path' => 'placeholders/school.svg',
            'event_date' => fake()->dateTimeBetween('-2 years', 'now')->format('Y-m-d'),
            'is_published' => true,
        ];
    }
}
