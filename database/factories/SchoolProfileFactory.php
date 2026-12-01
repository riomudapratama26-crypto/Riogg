<?php

namespace Database\Factories;

use App\Models\SchoolProfile;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<SchoolProfile>
 */
class SchoolProfileFactory extends Factory
{
    /** @return array<string, mixed> */
    public function definition(): array
    {
        return [
            'school_name' => 'SMK TI Dwiguna',
            'tagline' => 'Membangun Generasi Digital yang Berkarakter',
            'about' => fake()->paragraphs(2, true),
            'address' => fake()->address(),
            'phone' => fake()->phoneNumber(),
            'email' => 'info@smktidwiguna.sch.id',
            'website' => 'https://smktidwiguna.sch.id',
            'logo_path' => 'placeholders/school.svg',
            'hero_image_path' => 'placeholders/school.svg',
            'whatsapp_number' => '6281234567890',
            'facebook_url' => 'https://facebook.com/smktidwiguna',
            'instagram_url' => 'https://instagram.com/smktidwiguna',
            'youtube_url' => 'https://youtube.com/@smktidwiguna',
            'founded_year' => 2010,
        ];
    }
}
