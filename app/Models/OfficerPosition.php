<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OfficerPosition extends Model
{
    /** Values written to member_profiles.roles. Matches MemberProfileController::ROLES. */
    public const SYSTEM_ROLES = ['President', 'VP', 'Treasurer', 'Officer'];

    protected $fillable = [
        'title', 'sort_order', 'system_role', 'max_holders',
        'responsibilities', 'eligibility', 'is_active',
    ];

    protected $casts = ['is_active' => 'boolean'];

    public function assignments()
    {
        return $this->hasMany(OfficerAssignment::class);
    }
}
