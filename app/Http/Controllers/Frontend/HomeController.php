<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Concerns\WithGalleryFilters;
use App\Http\Controllers\Controller;
use App\Models\Album;
use App\Models\Photo;
use App\Models\Post;
use App\Models\Video;
use Inertia\Inertia;
use Inertia\Response;

class HomeController extends Controller
{
    use WithGalleryFilters;

    public function index(): Response
    {
        $featuredPhotos = Photo::query()
            ->with('album')
            ->featured()
            ->latest()
            ->take(8)
            ->get();

        $latestAlbums = Album::query()
            ->with('category')
            ->withCount('photos')
            ->published()
            ->latest('event_date')
            ->take(6)
            ->get();

        $latestPosts = Post::query()
            ->published()
            ->latest('published_at')
            ->take(3)
            ->get();

        $stats = [
            'albums' => Album::query()->published()->count(),
            'photos' => Photo::query()->count(),
            'videos' => Video::query()->published()->count(),
            'posts' => Post::query()->published()->count(),
        ];

        return Inertia::render('frontend/Home', [
            'featuredPhotos' => $featuredPhotos,
            'latestAlbums' => $latestAlbums,
            'latestPosts' => $latestPosts,
            'stats' => $stats,
        ]);
    }
}
