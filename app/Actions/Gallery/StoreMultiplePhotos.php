<?php

namespace App\Actions\Gallery;

use App\Models\Album;
use App\Models\Photo;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Collection;

class StoreMultiplePhotos
{
    /**
     * @param  array<int, UploadedFile>  $files
     * @param  array<string, mixed>  $attributes
     * @return Collection<int, Photo>
     */
    public function handle(Album $album, array $files, array $attributes = []): Collection
    {
        return collect($files)->map(function (UploadedFile $file) use ($album, $attributes): Photo {
            $path = $file->store("albums/{$album->id}", 'public');

            return Photo::query()->create([
                'album_id' => $album->id,
                'title' => $attributes['title'] ?? null,
                'caption' => $attributes['caption'] ?? null,
                'file_path' => $path,
                'thumbnail_path' => $attributes['thumbnail_path'] ?? $path,
                'taken_at' => $attributes['taken_at'] ?? $album->event_date,
                'sort_order' => (int) ($attributes['sort_order'] ?? 0),
                'is_featured' => (bool) ($attributes['is_featured'] ?? false),
            ]);
        });
    }
}
