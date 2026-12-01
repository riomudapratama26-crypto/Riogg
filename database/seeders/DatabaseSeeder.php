<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\Album;
use App\Models\Category;
use App\Models\Photo;
use App\Models\Post;
use App\Models\SchoolProfile;
use App\Models\User;
use App\Models\Video;
use App\Models\VisitorLog;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->seedUsers();
        $this->seedProfile();

        if (Category::query()->count() === 0) {
            $this->seedGallery();
        }

        if (Video::query()->count() === 0) {
            Video::factory()->count(4)->create();
        }

        if (Post::query()->count() === 0) {
            Post::factory()->count(3)->create();
        }

        if (VisitorLog::query()->count() === 0) {
            VisitorLog::factory()->count(25)->create();
        }
    }

    private function seedGallery(): void
    {
        $categories = collect([
            'Kegiatan Belajar' => 'kegiatan-belajar',
            'Upacara Sekolah' => 'upacara-sekolah',
            'Ekstrakurikuler' => 'ekstrakurikuler',
            'Prestasi Siswa' => 'prestasi-siswa',
        ])->map(fn (string $slug, string $name) => Category::query()->create([
            'name' => $name,
            'slug' => $slug,
            'description' => "Dokumentasi {$name} di SMK TI Dwiguna.",
            'is_active' => true,
        ]));

        foreach ($categories as $index => $category) {
            foreach (range(1, 2) as $albumNumber) {
                $album = Album::factory()->create([
                    'category_id' => $category->id,
                    'is_featured' => $index === 0 && $albumNumber === 1,
                    'title' => sprintf('%s - Angkatan %d', $category->name, 2024 + $albumNumber),
                ]);

                Photo::factory()->count(4)->create([
                    'album_id' => $album->id,
                    'is_featured' => $index === 0 && $albumNumber === 1,
                ]);
            }
        }
    }

    private function seedUsers(): void
    {
        $accounts = [
            ['name' => 'Administrator', 'email' => 'admin@smktidwiguna.test', 'role' => UserRole::Admin],
            ['name' => 'Guru Dokumentasi', 'email' => 'editor@smktidwiguna.test', 'role' => UserRole::Editor],
            ['name' => 'Siswa Contoh', 'email' => 'siswa@smktidwiguna.test', 'role' => UserRole::Siswa],
        ];

        foreach ($accounts as $account) {
            User::query()->firstOrCreate(
                ['email' => $account['email']],
                [
                    'name' => $account['name'],
                    'password' => Hash::make('password'),
                    'role' => $account['role'],
                    'email_verified_at' => now(),
                ],
            );
        }
    }

    private function seedProfile(): void
    {
        if (SchoolProfile::query()->exists()) {
            return;
        }

        SchoolProfile::factory()->create();
    }
}
