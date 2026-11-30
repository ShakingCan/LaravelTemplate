<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Document extends Model
{
    public const CATEGORIES = ['Minutes', 'Resolution', 'Financial', 'Form', 'Policy', 'Other'];

    protected $fillable = [
        'uploaded_by', 'title', 'description', 'category', 'visibility',
        'file_path', 'original_name', 'file_size',
    ];

    public function uploader()
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    public function scopeVisibleTo(Builder $query, User $user): Builder
    {
        return $user->can('manage-org') ? $query : $query->where('visibility', 'members');
    }
}
