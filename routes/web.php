<?php

use App\Http\Controllers\Admin\AlbumController as AdminAlbumController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PhotoController as AdminPhotoController;
use App\Http\Controllers\Admin\PostController as AdminPostController;
use App\Http\Controllers\Admin\SchoolProfileController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\VideoController as AdminVideoController;
use App\Http\Controllers\Frontend\AboutController;
use App\Http\Controllers\Frontend\AlbumController;
use App\Http\Controllers\Frontend\ContactController;
use App\Http\Controllers\Frontend\HomeController;
use App\Http\Controllers\Frontend\PhotoController;
use App\Http\Controllers\Frontend\PostController;
use App\Http\Controllers\Frontend\VideoController;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Route;

Route::middleware('visitor.log')->group(function (): void {
    Route::get('/', [HomeController::class, 'index'])->name('home');
    Route::get('/foto', [PhotoController::class, 'index'])->name('gallery.photos');
    Route::get('/album', [AlbumController::class, 'index'])->name('gallery.albums');
    Route::get('/album/{album:slug}', [AlbumController::class, 'show'])->name('gallery.album.show');
    Route::get('/video', [VideoController::class, 'index'])->name('gallery.videos');
    Route::get('/berita', [PostController::class, 'index'])->name('posts.index');
    Route::get('/berita/{post:slug}', [PostController::class, 'show'])->name('posts.show');
    Route::get('/tentang', [AboutController::class, 'index'])->name('about');
    Route::get('/kontak', [ContactController::class, 'index'])->name('contact');
    Route::post('/kontak', [ContactController::class, 'store'])
        ->middleware('throttle:6,1')
        ->withoutMiddleware('visitor.log')
        ->name('contact.store');
});

Route::middleware(['auth', 'verified'])->group(function (): void {
    Route::get('/dashboard', function (): RedirectResponse {
        $destination = request()->user()?->role?->canManageContent()
            ? route('admin.dashboard')
            : route('home');

        return redirect()->to($destination);
    })->name('dashboard');

    Route::prefix('admin')->name('admin.')->middleware('role:admin,editor')->group(function (): void {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        Route::resource('categories', AdminCategoryController::class)->except(['show']);
        Route::resource('albums', AdminAlbumController::class)->except(['show']);
        Route::resource('photos', AdminPhotoController::class)->except(['show']);
        Route::resource('videos', AdminVideoController::class)->except(['show']);
        Route::resource('posts', AdminPostController::class)->except(['show']);

        Route::middleware('role:admin')->group(function (): void {
            Route::resource('users', UserController::class)->except(['show']);
            Route::get('settings', [SchoolProfileController::class, 'index'])->name('settings.index');
            Route::put('settings', [SchoolProfileController::class, 'update'])->name('settings.update');
        });
    });
});

require __DIR__.'/settings.php';
