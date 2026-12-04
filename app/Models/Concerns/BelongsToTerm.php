<?php

namespace App\Models\Concerns;

use App\Models\AcademicTerm;
use Illuminate\Database\Eloquent\Builder;

/**
 * Optional (FR-016). Add `use BelongsToTerm;` to Event, Announcement or Document
 * (their tables already have academic_term_id after the migration). New rows are
 * stamped with the active term automatically.
 */
trait BelongsToTerm
{
    public static function bootBelongsToTerm(): void
    {
        static::creating(function ($model) {
            if (empty($model->academic_term_id)) {
                $model->academic_term_id = AcademicTerm::currentId();
            }
        });
    }

    public function academicTerm()
    {
        return $this->belongsTo(AcademicTerm::class);
    }

    public function scopeForTerm(Builder $query, ?int $termId): Builder
    {
        return $termId ? $query->where($this->getTable() . '.academic_term_id', $termId) : $query;
    }
}
