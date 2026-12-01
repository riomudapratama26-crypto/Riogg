<?php

namespace Database\Factories;

use App\Models\VisitorLog;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<VisitorLog>
 */
class VisitorLogFactory extends Factory
{
    /** @return array<string, mixed> */
    public function definition(): array
    {
        return [
            'ip_address' => fake()->ipv4(),
            'path' => fake()->randomElement(['/', '/foto', '/album', '/video', '/berita']),
            'user_agent' => fake()->userAgent(),
            'visited_at' => fake()->dateTimeBetween('-30 days', 'now'),
        ];
    }
}
