<?php

namespace Database\Seeders;

use App\Models\AcademicTerm;
use App\Models\Event;
use App\Models\FinancialEntry;
use App\Models\IdDesign;
use App\Models\MemberProfile;
use App\Models\OfficerAssignment;
use App\Models\OfficerPosition;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

/**
 * DEMO DATA ONLY — fills every adviser page so you can look around. Do not run in production.
 *
 *   php artisan db:seed --class=AdviserDemoSeeder
 *
 * Log in as "Demo Adviser" / password "password" (all demo accounts use that password).
 */
class AdviserDemoSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(OfficerPositionSeeder::class);

        $adviser = $this->person('Demo Adviser', 'adviser@demo.test', 'Adviser', null, null);

        $names = ['Maria Santos', 'Juan Dela Cruz', 'Ana Reyes', 'Carlo Mendoza', 'Bea Lim', 'Paolo Garcia', 'Nina Torres', 'Ramon Cruz', 'Liza Flores', 'Migo Ramos'];
        $programs = ['BSIT 1', 'BSIT 2', 'BSIT 3', 'BSIT 4', 'BSCS 1', 'BSCS 2'];
        $statuses = ['Regular', 'Regular', 'Regular', 'Regular', 'Irregular', 'Irregular', 'Regular', 'Dropped', 'Alumni', 'Regular'];
        $students = [];
        foreach ($names as $i => $name) {
            $students[] = $this->person($name, strtolower(str_replace(' ', '.', $name)) . '@demo.test', 'Student', $programs[$i % 6], $statuses[$i], sprintf('2026-%05d', $i + 1));
        }

        $term = AcademicTerm::firstOrCreate(
            ['academic_year' => '2026-2027', 'name' => '1st Semester'],
            ['starts_on' => now()->subMonths(2)->toDateString(), 'ends_on' => now()->addMonths(2)->toDateString(), 'is_active' => true]
        );
        AcademicTerm::firstOrCreate(
            ['academic_year' => '2026-2027', 'name' => '2nd Semester'],
            ['starts_on' => now()->addMonths(3)->toDateString(), 'ends_on' => now()->addMonths(8)->toDateString(), 'is_active' => false]
        );
        Setting::putMany('org', ['active_term' => $term->label]);

        foreach ([['President', 0], ['Treasurer', 1], ['Secretary', 2], ['Auditor', 3]] as [$title, $idx]) {
            OfficerAssignment::firstOrCreate([
                'user_id' => $students[$idx]->id,
                'officer_position_id' => OfficerPosition::where('title', $title)->value('id'),
                'academic_term_id' => $term->id,
            ], ['assigned_by' => $adviser->id]);
            \App\Services\OfficerRoleSync::syncUser($students[$idx]->id);
        }

        if (FinancialEntry::count() === 0) {
            $rows = [
                ['inflow', 1500, 'Membership fees — batch 1', 'validated'],
                ['inflow', 800, 'T-shirt pre-orders', 'validated'],
                ['outflow', 350.75, 'Tarpaulin printing', 'validated'],
                ['outflow', 1200, 'General assembly snacks', 'president_validated'],
                ['inflow', 400, 'Event registration', 'president_validated'],
                ['outflow', 90, 'Office supplies', 'pending'],
                ['outflow', 2500, 'Unreceipted purchase', 'rejected'],
            ];
            foreach ($rows as $i => [$type, $amount, $desc, $status]) {
                FinancialEntry::create([
                    'academic_term_id' => $term->id, 'type' => $type, 'amount' => $amount, 'description' => $desc,
                    'entry_date' => now()->subDays(20 - $i * 2), 'recorded_by' => $students[3]->id, 'status' => $status,
                    'president_validated_by' => in_array($status, ['president_validated', 'validated']) ? $students[0]->id : null,
                    'president_validated_at' => in_array($status, ['president_validated', 'validated']) ? now()->subDays(3) : null,
                    'rejection_reason' => $status === 'rejected' ? 'No official receipt' : null,
                ]);
            }
        }

        if (IdDesign::count() === 0) {
            $svg = fn (string $label, string $color) => '<svg xmlns="http://www.w3.org/2000/svg" width="320" height="200"><rect width="320" height="200" rx="14" fill="' . $color . '"/><text x="160" y="105" font-family="Arial" font-size="22" fill="#fff" text-anchor="middle">' . $label . '</text></svg>';
            foreach ([['id-designs/demo-v1-front.svg', 'id-designs/demo-v1-back.svg', 'Classic ID', '#2563eb', 'active'],
                      ['id-designs/demo-v2-front.svg', 'id-designs/demo-v2-back.svg', 'Modern ID', '#0f766e', 'pending_adviser']] as [$f, $b, $label, $color, $status]) {
                Storage::disk('public')->put($f, $svg($label . ' — front', $color));
                Storage::disk('public')->put($b, $svg($label . ' — back', $color));
                IdDesign::create([
                    'label' => $label, 'front_path' => $f, 'back_path' => $b, 'status' => $status, 'submitted_by' => $students[4]->id,
                    'president_approved_by' => $students[0]->id, 'president_approved_at' => now()->subDay(),
                    'activated_at' => $status === 'active' ? now()->subMonth() : null,
                ]);
            }
        }

        if (Event::count() === 0) {
            Event::create(['title' => 'General Assembly', 'category' => 'General', 'status' => 'upcoming', 'starts_at' => now()->addDays(5), 'venue' => 'Main Auditorium', 'capacity' => 150]);
            Event::create(['title' => 'Coding Workshop', 'category' => 'Technical Skills', 'status' => 'upcoming', 'starts_at' => now()->addDays(12), 'venue' => 'Lab 2', 'capacity' => 40]);
        }
    }

    private function person(string $name, string $email, string $role, ?string $program, ?string $status, ?string $number = null): User
    {
        $user = User::firstOrCreate(['email' => $email], ['name' => $name, 'password' => 'password', 'email_verified_at' => now()]);
        MemberProfile::firstOrCreate(['user_id' => $user->id], [
            'student_number' => $number, 'course_year' => $program, 'section' => $program ? 'A' : null,
            'birthdate' => $program ? '2005-01-15' : null, 'student_status' => $status, 'roles' => $role,
        ]);

        return $user;
    }
}
