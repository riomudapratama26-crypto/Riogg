<?php

use App\Models\Album;
use App\Models\Category;
use App\Models\Photo;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

beforeEach(function () {
    $this->actingAs(User::factory()->admin()->create());
    Storage::fake('public');
});

test('admin dapat membuat kategori dan slug duplikat ditolak', function () {
    $this->post(route('admin.categories.store'), [
        'name' => 'Kegiatan Belajar',
        'slug' => 'kegiatan-belajar',
        'is_active' => true,
    ])->assertRedirect(route('admin.categories.index'));

    $this->assertDatabaseHas('categories', ['slug' => 'kegiatan-belajar']);

    $this->post(route('admin.categories.store'), [
        'name' => 'Kegiatan Belajar Lain',
        'slug' => 'kegiatan-belajar',
    ])->assertSessionHasErrors('slug');
});

test('admin dapat membuat album', function () {
    $category = Category::factory()->create();

    $this->post(route('admin.albums.store'), [
        'category_id' => $category->id,
        'title' => 'Hari Karya 2026',
        'event_date' => '2026-05-12',
        'is_published' => true,
    ])->assertRedirect(route('admin.albums.index'));

    $this->assertDatabaseHas('albums', ['title' => 'Hari Karya 2026']);
});

test('admin dapat mengunggah beberapa foto sekaligus', function () {
    $album = Album::factory()->create();

    $this->post(route('admin.photos.store'), [
        'album_id' => $album->id,
        'title' => 'Dokumentasi',
        'photos' => [
            UploadedFile::fake()->image('pertama.jpg'),
            UploadedFile::fake()->image('kedua.jpg'),
        ],
    ])->assertRedirect(route('admin.photos.index'));

    expect(Photo::query()->where('album_id', $album->id)->count())->toBe(2);
});

test('memperbarui foto tidak mereset urutan ketika sort order tidak dikirim', function () {
    $photo = Photo::factory()->create(['sort_order' => 7]);

    $this->put(route('admin.photos.update', $photo), [
        'album_id' => $photo->album_id,
        'title' => 'Judul baru',
    ])->assertRedirect(route('admin.photos.index'));

    $this->assertDatabaseHas('photos', [
        'id' => $photo->id,
        'title' => 'Judul baru',
        'sort_order' => 7,
    ]);
});

test('menghapus album ikut menghapus fotonya', function () {
    $album = Album::factory()->create();
    $photos = Photo::factory()->count(3)->create(['album_id' => $album->id]);

    $this->delete(route('admin.albums.destroy', $album))
        ->assertRedirect(route('admin.albums.index'));

    foreach ($photos as $photo) {
        $this->assertDatabaseMissing('photos', ['id' => $photo->id]);
    }
});
