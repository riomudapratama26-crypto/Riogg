<?php

namespace App\Http\Controllers\Concerns;

use App\Models\Album;
use App\Models\Category;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;

trait WithGalleryFilters
{
    /**
     * @return array{search: string, category: int|null, year: int|null}
     */
    protected function galleryFilters(Request $request): array
    {
        $category = $request->integer('category');
        $year = $request->integer('year');

        return [
            'search' => trim($request->string('search')->toString()),
            'category' => $category > 0 ? $category : null,
            'year' => $year > 0 ? $year : null,
        ];
    }

    /** @return Collection<int, Category> */
    protected function categoryOptions(): Collection
    {
        return Category::query()->active()->orderBy('name')->get(['id', 'name', 'slug']);
    }

    /** @return Collection<int, Album> */
    protected function albumOptions(): Collection
    {
        return Album::query()->orderByDesc('event_date')->get(['id', 'title']);
    }

    /** @return array<int, int> */
    protected function yearOptions(): array
    {
        return Album::query()
            ->whereNotNull('event_date')
            ->pluck('event_date')
            ->map(fn ($date): int => (int) $date->format('Y'))
            ->unique()
            ->sortDesc()
            ->values()
            ->all();
    }
}
