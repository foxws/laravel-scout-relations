<?php

declare(strict_types=1);

namespace Foxws\ScoutRelations\Tests\Fixtures;

use Foxws\ScoutRelations\Concerns\HasSearchableRelations;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

/**
 * Child whose searchable relations point at its parents.
 */
class Reply extends Model
{
    use HasSearchableRelations;

    protected $guarded = [];

    public function searchableRelations(): array
    {
        return ['post', 'subject'];
    }

    public function post(): BelongsTo
    {
        return $this->belongsTo(Post::class);
    }

    public function subject(): MorphTo
    {
        return $this->morphTo();
    }
}
