<?php

namespace Database\Factories;

use App\Models\Post;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Post>
 */
class PostFactory extends Factory
{
    /** @return array<string, mixed> */
    public function definition(): array
    {
        $title = fake()->unique()->sentence(4);

        return [
            'title' => $title,
            'slug' => Str::slug($title).'-'.fake()->unique()->uuid(),
            'excerpt' => fake()->sentence(),
            'body' => fake()->paragraphs(3, true),
            'cover_image_path' => 'placeholders/school.svg',
            'published_at' => fake()->dateTimeBetween('-1 year', 'now'),
            'is_published' => true,
        ];
    }
}
