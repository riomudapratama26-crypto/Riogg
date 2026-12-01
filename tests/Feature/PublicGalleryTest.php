<?php

use App\Models\Album;
use App\Models\Category;
use App\Models\Photo;
use Inertia\Testing\AssertableInertia as Assert;

test('halaman galeri hanya menampilkan foto dari album terpublikasi', function () {
    $category = Category::factory()->create();
    $published = Album::factory()->create(['category_id' => $category->id, 'is_published' => true]);
    $draft = Album::factory()->create(['category_id' => $category->id, 'is_published' => false]);

    $visible = Photo::factory()->create(['album_id' => $published->id, 'title' => 'Foto Publik']);
    $hidden = Photo::factory()->create(['album_id' => $draft->id, 'title' => 'Foto Draf']);

    $this->get(route('gallery.photos'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('frontend/Photos')
            ->where('photos.data.0.title', $visible->title)
            ->missing('photos.data.1')
            ->etc());
});

test('pengunjung dapat memfilter foto berdasarkan kategori dan tahun', function () {
    $category = Category::factory()->create(['name' => 'Prestasi']);
    $other = Category::factory()->create(['name' => 'Olahraga']);

    $album = Album::factory()->create([
        'category_id' => $category->id,
        'event_date' => '2025-06-10',
        'is_published' => true,
    ]);
    Album::factory()->create([
        'category_id' => $other->id,
        'event_date' => '2024-06-10',
        'is_published' => true,
    ]);

    Photo::factory()->create(['album_id' => $album->id, 'title' => 'Foto Prestasi']);

    $this->get(route('gallery.photos', ['category' => $category->id, 'year' => 2025]))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->where('filters.category', $category->id)
            ->where('filters.year', 2025)
            ->where('photos.total', 1)
            ->etc());
});

test('kunjungan halaman publik tercatat di visitor logs', function () {
    $this->get(route('home'))->assertOk();

    $this->assertDatabaseHas('visitor_logs', ['path' => '/']);
});
