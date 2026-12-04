<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class FinancialEntry extends Model
{
    public const PENDING = 'pending';
    public const PRESIDENT_VALIDATED = 'president_validated';
    public const VALIDATED = 'validated';
    public const REJECTED = 'rejected';

    public const STATUS_LABELS = [
        self::PENDING => 'Pending president',
        self::PRESIDENT_VALIDATED => 'Awaiting adviser',
        self::VALIDATED => 'Validated',
        self::REJECTED => 'Rejected',
    ];

    protected $fillable = [
        'academic_term_id', 'type', 'amount', 'description', 'entry_date', 'recorded_by', 'status',
        'president_validated_by', 'president_validated_at', 'adviser_validated_by', 'adviser_validated_at',
        'rejected_by', 'rejected_at', 'rejection_reason',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'entry_date' => 'date',
        'president_validated_at' => 'datetime',
        'adviser_validated_at' => 'datetime',
        'rejected_at' => 'datetime',
    ];

    public function term()
    {
        return $this->belongsTo(AcademicTerm::class, 'academic_term_id');
    }

    public function recorder()
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }

    public function scopeAwaitingAdviser(Builder $query): Builder
    {
        return $query->where('status', self::PRESIDENT_VALIDATED);
    }
}
