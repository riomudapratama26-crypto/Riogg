<?php

namespace App\Models;

use Database\Factories\VisitorLogFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int|null $user_id
 * @property string $ip_address
 * @property string $path
 * @property string|null $user_agent
 * @property Carbon $visited_at
 */
#[Fillable(['user_id', 'ip_address', 'path', 'user_agent'])]
class VisitorLog extends Model
{
    /** @use HasFactory<VisitorLogFactory> */
    use HasFactory;

    public $timestamps = false;

    /** @return array<string, string> */
    protected function casts(): array
    {
        return ['visited_at' => 'datetime'];
    }

    public static function record(Request $request): void
    {
        static::query()->create([
            'user_id' => $request->user()?->id,
            'ip_address' => $request->ip() ?? '0.0.0.0',
            'path' => '/'.ltrim($request->path(), '/'),
            'user_agent' => $request->userAgent(),
        ]);
    }

    /** @return BelongsTo<User, $this> */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
