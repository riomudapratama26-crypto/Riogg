<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Concerns\WithGalleryFilters;
use App\Http\Controllers\Controller;
use App\Models\Album;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class AlbumController extends Controller
{
    use WithGalleryFilters;

    public function index(Request $request): Response
    {
        $filters = $this->galleryFilters($request);

        $albums = Album::query()
            ->with('category')
            ->withCount('photos')
            ->published()
            ->when($filters['search'], fn ($query, string $search) => $query->search($search))
            ->when($filters['category'], fn ($query, int $category) => $query->where('category_id', $category))
            ->when($filters['year'], fn ($query, int $year) => $query->year($year))
            ->latest('event_date')
            ->paginate(12)
            ->withQueryString();

        return Inertia::render('frontend/Albums', [
            'albums' => $albums,
            'categories' => $this->categoryOptions(),
            'years' => $this->yearOptions(),
            'filters' => $filters,
        ]);
    }

    public function show(Album $album): Response
    {
        abort_unless($album->is_published, 404);

        $album->load(['category', 'photos' => fn ($photos) => $photos->orderBy('sort_order')]);

        return Inertia::render('frontend/AlbumDetail', [
            'album' => $album,
            'photos' => $album->photos,
        ]);
    }
}
