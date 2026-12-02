<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AcademicTerm extends Model
{
    protected $fillable = ['academic_year', 'name', 'starts_on', 'ends_on', 'is_active'];

    protected $casts = [
        'starts_on' => 'date',
        'ends_on' => 'date',
        'is_active' => 'boolean',
    ];

    public function officerAssignments()
    {
        return $this->hasMany(OfficerAssignment::class);
    }

    public function financialEntries()
    {
        return $this->hasMany(FinancialEntry::class);
    }

    public function getLabelAttribute(): string
    {
        return "A.Y. {$this->academic_year} — {$this->name}";
    }

    public static function current(): ?self
    {
        return static::where('is_active', true)->first();
    }

    public static function currentId(): ?int
    {
        return static::where('is_active', true)->value('id');
    }
}
