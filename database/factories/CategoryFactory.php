<?php

namespace Database\Factories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Category>
 */
class CategoryFactory extends Factory
{
    /** @return array<string, mixed> */
    public function definition(): array
    {
        $name = fake()->unique()->randomElement([
            'Kegiatan Belajar',
            'Upacara Sekolah',
            'Ekstrakurikuler',
            'Kegiatan Bersama',
            'Prestasi Siswa',
            'Kunjungan Industri',
        ]);

        return [
            'name' => $name,
            'slug' => Str::slug($name).'-'.fake()->unique()->uuid(),
            'description' => fake()->sentence(),
            'is_active' => true,
        ];
    }
}
