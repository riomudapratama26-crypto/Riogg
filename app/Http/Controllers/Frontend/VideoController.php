<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Concerns\WithGalleryFilters;
use App\Http\Controllers\Controller;
use App\Models\Video;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class VideoController extends Controller
{
    use WithGalleryFilters;

    public function index(Request $request): Response
    {
        $filters = $this->galleryFilters($request);

        $videos = Video::query()
            ->published()
            ->when($filters['search'], fn ($query, string $search) => $query->search($search))
            ->when($filters['year'], fn ($query, int $year) => $query->whereYear('event_date', $year))
            ->latest('event_date')
            ->paginate(12)
            ->withQueryString();

        return Inertia::render('frontend/Videos', [
            'videos' => $videos,
            'years' => $this->yearOptions(),
            'filters' => $filters,
        ]);
    }
}
