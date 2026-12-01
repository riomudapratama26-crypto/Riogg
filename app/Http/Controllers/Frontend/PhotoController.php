<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Concerns\WithGalleryFilters;
use App\Http\Controllers\Controller;
use App\Models\Photo;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class PhotoController extends Controller
{
    use WithGalleryFilters;

    public function index(Request $request): Response
    {
        $filters = $this->galleryFilters($request);

        $photos = Photo::query()
            ->with('album.category')
            ->whereHas('album', fn ($album) => $album->published())
            ->when($filters['search'], fn ($query, string $search) => $query->search($search))
            ->when(
                $filters['category'],
                fn ($query, int $category) => $query->whereHas(
                    'album',
                    fn ($album) => $album->where('category_id', $category),
                ),
            )
            ->when($filters['year'], fn ($query, int $year) => $query->year($year))
            ->latest('taken_at')
            ->paginate(12)
            ->withQueryString();

        return Inertia::render('frontend/Photos', [
            'photos' => $photos,
            'categories' => $this->categoryOptions(),
            'years' => $this->yearOptions(),
            'filters' => $filters,
        ]);
    }
}
