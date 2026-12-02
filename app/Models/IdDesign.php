<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class IdDesign extends Model
{
    public const PENDING_PRESIDENT = 'pending_president';
    public const PENDING_ADVISER = 'pending_adviser';
    public const ACTIVE = 'active';
    public const RETIRED = 'retired';
    public const REJECTED = 'rejected';

    public const STATUS_LABELS = [
        self::PENDING_PRESIDENT => 'Awaiting president',
        self::PENDING_ADVISER => 'Awaiting adviser',
        self::ACTIVE => 'Active',
        self::RETIRED => 'Retired',
        self::REJECTED => 'Rejected',
    ];

    protected $fillable = [
        'label', 'front_path', 'back_path', 'submitted_by', 'status',
        'president_approved_by', 'president_approved_at', 'adviser_approved_by', 'adviser_approved_at',
        'rejected_by', 'rejected_at', 'rejection_reason', 'activated_at', 'retired_at',
    ];

    protected $casts = [
        'president_approved_at' => 'datetime',
        'adviser_approved_at' => 'datetime',
        'rejected_at' => 'datetime',
        'activated_at' => 'datetime',
        'retired_at' => 'datetime',
    ];

    public function submitter()
    {
        return $this->belongsTo(User::class, 'submitted_by');
    }

    public function scopeAwaitingAdviser(Builder $query): Builder
    {
        return $query->where('status', self::PENDING_ADVISER);
    }
}
