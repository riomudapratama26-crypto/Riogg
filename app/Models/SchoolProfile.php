<?php

namespace App\Models;

use Database\Factories\SchoolProfileFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property string $school_name
 * @property string|null $tagline
 * @property string|null $about
 * @property string|null $address
 * @property string|null $phone
 * @property string|null $email
 * @property string|null $website
 * @property string|null $logo_path
 * @property string|null $hero_image_path
 * @property string|null $whatsapp_number
 * @property string|null $facebook_url
 * @property string|null $instagram_url
 * @property string|null $youtube_url
 * @property int|null $founded_year
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
#[Fillable([
    'school_name', 'tagline', 'about', 'address', 'phone', 'email', 'website',
    'logo_path', 'hero_image_path', 'whatsapp_number', 'facebook_url',
    'instagram_url', 'youtube_url', 'founded_year',
])]
class SchoolProfile extends Model
{
    /** @use HasFactory<SchoolProfileFactory> */
    use HasFactory;

    /** @return array<string, string> */
    protected function casts(): array
    {
        return ['founded_year' => 'integer'];
    }

    public static function current(): self
    {
        return static::query()->first() ?? new static(['school_name' => config('app.name')]);
    }
}
