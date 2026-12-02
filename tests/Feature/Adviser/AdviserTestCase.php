<?php

namespace Tests\Feature\Adviser;

use App\Models\AcademicTerm;
use App\Models\MemberProfile;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

abstract class AdviserTestCase extends TestCase
{
    use RefreshDatabase;

    protected function person(string $role = 'Student', array $profile = [], array $user = []): User
    {
        $u = User::factory()->create($user);
        MemberProfile::create(array_merge([
            'user_id' => $u->id,
            'student_number' => '2026-' . str_pad((string) $u->id, 5, '0', STR_PAD_LEFT),
            'course_year' => 'BSIT 2',
            'roles' => $role,
            'student_status' => $role === 'Adviser' ? null : 'Regular',
        ], $profile));

        return $u;
    }

    protected function adviser(): User
    {
        return $this->person('Adviser');
    }

    protected function term(array $attrs = []): AcademicTerm
    {
        return AcademicTerm::create(array_merge([
            'academic_year' => '2026-2027',
            'name' => '1st Semester',
            'starts_on' => '2026-08-01',
            'ends_on' => '2026-12-20',
            'is_active' => true,
        ], $attrs));
    }

    protected function role(User $user): ?string
    {
        return MemberProfile::where('user_id', $user->id)->value('roles');
    }
}
