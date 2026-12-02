<?php

namespace App\Services;

use App\Models\AcademicTerm;
use App\Models\MemberProfile;
use App\Models\OfficerAssignment;

/**
 * Keeps member_profiles.roles in step with officer assignments of the ACTIVE term, so the
 * existing role checks (manage-org gate, member list chips) follow the assignments.
 *
 *  - The highest position (lowest sort_order) held in the active term decides the role.
 *  - No assignment in the active term -> 'Student'.
 *  - Advisers are never touched, and only users who have at least one assignment are synced.
 */
class OfficerRoleSync
{
    public static function syncUser(int $userId): void
    {
        $profile = MemberProfile::where('user_id', $userId)->first();
        $term = AcademicTerm::current();

        if (! $profile || ! $term || strtolower((string) $profile->roles) === 'adviser') {
            return;
        }

        $role = OfficerAssignment::query()
            ->where('officer_assignments.user_id', $userId)
            ->where('officer_assignments.academic_term_id', $term->id)
            ->join('officer_positions', 'officer_positions.id', '=', 'officer_assignments.officer_position_id')
            ->orderBy('officer_positions.sort_order')
            ->orderBy('officer_positions.id')
            ->value('officer_positions.system_role') ?? 'Student';

        if ($profile->roles !== $role) {
            $profile->update(['roles' => $role]);
        }
    }

    public static function syncAll(): void
    {
        OfficerAssignment::query()->distinct()->pluck('user_id')
            ->each(fn ($id) => static::syncUser((int) $id));
    }
}
