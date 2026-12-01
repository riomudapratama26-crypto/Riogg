<?php

use App\Enums\UserRole;
use App\Models\Album;
use App\Models\Category;
use App\Models\Photo;
use App\Models\Post;
use App\Models\SchoolProfile;
use App\Models\User;
use App\Models\Video;
use Illuminate\Support\Facades\Gate;

test('siswa tidak dapat mengakses halaman admin', function () {
    $user = User::factory()->create(['role' => UserRole::Siswa]);

    $this->actingAs($user)
        ->get(route('admin.dashboard'))
        ->assertForbidden();
});

test('editor dapat mengelola konten tetapi tidak dapat mengelola pengguna', function () {
    $editor = User::factory()->editor()->create();

    $this->actingAs($editor)
        ->get(route('admin.categories.index'))
        ->assertOk();

    $this->actingAs($editor)
        ->get(route('admin.users.index'))
        ->assertForbidden();
});

test('admin dapat mengelola pengguna', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)
        ->get(route('admin.users.index'))
        ->assertOk();
});

test('editor diizinkan mengelola konten sedangkan siswa tidak', function () {
    $editor = User::factory()->editor()->create();
    $siswa = User::factory()->create(['role' => UserRole::Siswa]);
    $contentModels = [Category::class, Album::class, Photo::class, Video::class, Post::class];

    foreach ($contentModels as $modelClass) {
        foreach (['viewAny', 'create'] as $ability) {
            expect(Gate::forUser($editor)->allows($ability, $modelClass))->toBeTrue();
            expect(Gate::forUser($siswa)->allows($ability, $modelClass))->toBeFalse();
        }
    }
});

test('hanya admin diizinkan mengelola pengguna dan pengaturan sekolah', function () {
    $admin = User::factory()->admin()->create();
    $editor = User::factory()->editor()->create();

    expect(Gate::forUser($admin)->allows('viewAny', User::class))->toBeTrue()
        ->and(Gate::forUser($admin)->allows('update', SchoolProfile::current()))->toBeTrue()
        ->and(Gate::forUser($editor)->allows('viewAny', User::class))->toBeFalse()
        ->and(Gate::forUser($editor)->allows('update', SchoolProfile::current()))->toBeFalse();
});

test('siswa dialihkan ke beranda dari dashboard', function () {
    $siswa = User::factory()->create(['role' => UserRole::Siswa]);

    $this->actingAs($siswa)
        ->get(route('dashboard'))
        ->assertRedirect(route('home'));
});
