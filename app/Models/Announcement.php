<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Announcement extends Model
{
    protected $fillable = [
        'created_by', 'title', 'body', 'audience', 'status',
        'is_pinned', 'publish_at', 'expires_at',
    ];

    protected $casts = [
        'is_pinned' => 'boolean',
        'publish_at' => 'datetime',
        'expires_at' => 'datetime',
    ];

    public function author()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /** Published, already started, not yet expired. */
    public function scopeLive(Builder $query): Builder
    {
        return $query->where('status', 'published')
            ->where(fn ($q) => $q->whereNull('publish_at')->orWhere('publish_at', '<=', now()))
            ->where(fn ($q) => $q->whereNull('expires_at')->orWhere('expires_at', '>', now()));
    }

    /** Officers see everything; members see only live posts addressed to all. */
    public function scopeVisibleTo(Builder $query, User $user): Builder
    {
        return $user->can('manage-org') ? $query : $query->live()->where('audience', 'all');
    }
}
