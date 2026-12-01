<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Album;
use App\Models\Category;
use App\Models\Photo;
use App\Models\Post;
use App\Models\User;
use App\Models\Video;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function index(): Response
    {
        $stats = [
            'categories' => Category::query()->count(),
            'albums' => Album::query()->count(),
            'photos' => Photo::query()->count(),
            'videos' => Video::query()->count(),
            'posts' => Post::query()->count(),
            'users' => User::query()->count(),
        ];

        $recentPhotos = Photo::query()
            ->with('album')
            ->latest()
            ->take(6)
            ->get();

        return Inertia::render('admin/Dashboard', [
            'stats' => $stats,
            'recentPhotos' => $recentPhotos,
        ]);
    }
}
