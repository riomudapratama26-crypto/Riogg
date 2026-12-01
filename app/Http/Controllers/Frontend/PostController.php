<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Concerns\WithGalleryFilters;
use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class PostController extends Controller
{
    use WithGalleryFilters;

    public function index(Request $request): Response
    {
        $filters = $this->galleryFilters($request);

        $posts = Post::query()
            ->published()
            ->when($filters['search'], fn ($query, string $search) => $query->search($search))
            ->latest('published_at')
            ->paginate(9)
            ->withQueryString();

        return Inertia::render('frontend/Posts', [
            'posts' => $posts,
            'filters' => $filters,
        ]);
    }

    public function show(Post $post): Response
    {
        abort_unless($post->is_published && $post->published_at?->isPast(), 404);

        return Inertia::render('frontend/PostDetail', ['post' => $post]);
    }
}
