<?php

namespace App\Models;

use Database\Factories\PhotoFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $album_id
 * @property string|null $title
 * @property string|null $caption
 * @property string $file_path
 * @property string|null $thumbnail_path
 * @property Carbon|null $taken_at
 * @property int $sort_order
 * @property bool $is_featured
 * @property int $views_count
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
#[Fillable([
    'album_id', 'title', 'caption', 'file_path', 'thumbnail_path',
    'taken_at', 'sort_order', 'is_featured',
])]
class Photo extends Model
{
    /** @use HasFactory<PhotoFactory> */
    use HasFactory;

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'taken_at' => 'date',
            'sort_order' => 'integer',
            'is_featured' => 'boolean',
            'views_count' => 'integer',
        ];
    }

    /** @param Builder<Photo> $query */
    public function scopeFeatured(Builder $query): void
    {
        $query->where('is_featured', true);
    }

    /** @param Builder<Photo> $query */
    public function scopeSearch(Builder $query, ?string $term): void
    {
        if ($term) {
            $query->where(function (Builder $builder) use ($term): void {
                $builder->where('title', 'like', "%{$term}%")
                    ->orWhere('caption', 'like', "%{$term}%")
                    ->orWhereHas('album', function (Builder $album) use ($term): void {
                        $album->where('title', 'like', "%{$term}%");
                    });
            });
        }
    }

    /** @param Builder<Photo> $query */
    public function scopeYear(Builder $query, ?int $year): void
    {
        if ($year) {
            $query->where(function (Builder $builder) use ($year): void {
                $builder->whereYear('photos.taken_at', $year)
                    ->orWhereHas('album', function (Builder $album) use ($year): void {
                        $album->whereYear('event_date', $year);
                    });
            });
        }
    }

    public function registerView(): void
    {
        $this->increment('views_count');
    }

    /** @return BelongsTo<Album, $this> */
    public function album(): BelongsTo
    {
        return $this->belongsTo(Album::class);
    }
}
