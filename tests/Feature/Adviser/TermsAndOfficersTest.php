<?php

namespace Tests\Feature\Adviser;

use App\Models\AcademicTerm;
use App\Models\OfficerAssignment;
use App\Models\OfficerPosition;
use App\Models\Setting;
use App\Services\OfficerRoleSync;

class TermsAndOfficersTest extends AdviserTestCase
{
    private function position(array $attrs = []): OfficerPosition
    {
        return OfficerPosition::create(array_merge(['title' => 'President', 'sort_order' => 1, 'system_role' => 'President', 'max_holders' => 1], $attrs));
    }

    public function test_term_validation_rules(): void
    {
        $this->actingAs($this->adviser());
        $this->term(['is_active' => false]);

        // second year must follow the first
        $this->post('/adviser/terms', ['academic_year' => '2026-2028', 'name' => '2nd Semester', 'starts_on' => '2027-01-05', 'ends_on' => '2027-05-30'])
            ->assertSessionHasErrors('academic_year');
        // end before start
        $this->post('/adviser/terms', ['academic_year' => '2026-2027', 'name' => '2nd Semester', 'starts_on' => '2027-05-30', 'ends_on' => '2027-01-05'])
            ->assertSessionHasErrors('ends_on');
        // overlaps the existing term
        $this->post('/adviser/terms', ['academic_year' => '2026-2027', 'name' => '2nd Semester', 'starts_on' => '2026-12-01', 'ends_on' => '2027-05-30'])
            ->assertSessionHasErrors('starts_on');
        // duplicate name in the same year
        $this->post('/adviser/terms', ['academic_year' => '2026-2027', 'name' => '1st Semester', 'starts_on' => '2027-01-05', 'ends_on' => '2027-05-30'])
            ->assertSessionHasErrors('name');

        $this->post('/adviser/terms', ['academic_year' => '2026-2027', 'name' => '2nd Semester', 'starts_on' => '2027-01-05', 'ends_on' => '2027-05-30'])
            ->assertSessionHasNoErrors();
        $this->assertSame(2, AcademicTerm::count());
    }

    public function test_editing_a_term_does_not_clash_with_itself(): void
    {
        $this->actingAs($this->adviser());
        $term = $this->term();

        $this->put("/adviser/terms/{$term->id}", ['academic_year' => '2026-2027', 'name' => '1st Semester', 'starts_on' => '2026-08-05', 'ends_on' => '2026-12-22'])
            ->assertSessionHasNoErrors();
        $this->assertSame('2026-08-05', $term->fresh()->starts_on->toDateString());
    }

    public function test_activating_a_term_deactivates_others_and_updates_sidebar_setting(): void
    {
        $this->actingAs($this->adviser());
        $old = $this->term();
        $new = $this->term(['name' => '2nd Semester', 'starts_on' => '2027-01-05', 'ends_on' => '2027-05-30', 'is_active' => false]);

        $this->patch("/adviser/terms/{$new->id}/activate")->assertSessionHas('success');

        $this->assertFalse($old->fresh()->is_active);
        $this->assertTrue($new->fresh()->is_active);
        $this->assertSame(1, AcademicTerm::where('is_active', true)->count());
        $this->assertSame('A.Y. 2026-2027 — 2nd Semester', Setting::forScope('org')['active_term']);
    }

    public function test_term_with_records_or_active_term_cannot_be_deleted(): void
    {
        $this->actingAs($this->adviser());
        $active = $this->term();
        $past = $this->term(['name' => 'Summer', 'starts_on' => '2026-05-01', 'ends_on' => '2026-06-30', 'is_active' => false]);
        $empty = $this->term(['name' => 'Midyear', 'starts_on' => '2027-06-01', 'ends_on' => '2027-07-30', 'is_active' => false]);
        OfficerAssignment::create(['user_id' => $this->person()->id, 'officer_position_id' => $this->position()->id, 'academic_term_id' => $past->id]);

        $this->delete("/adviser/terms/{$active->id}")->assertSessionHasErrors('term');
        $this->delete("/adviser/terms/{$past->id}")->assertSessionHasErrors('term');
        $this->delete("/adviser/terms/{$empty->id}")->assertSessionHas('success');
        $this->assertSame(2, AcademicTerm::count());
    }

    public function test_assigning_an_officer_updates_role_and_removal_reverts_it(): void
    {
        $this->actingAs($this->adviser());
        $term = $this->term();
        $pos = $this->position();
        $student = $this->person();

        $this->post('/adviser/assignments', ['user_id' => $student->id, 'officer_position_id' => $pos->id, 'academic_term_id' => $term->id])
            ->assertSessionHasNoErrors();
        $this->assertSame('President', $this->role($student));

        $assignment = OfficerAssignment::first();
        $this->assertNotNull($assignment->assigned_by);

        $this->delete("/adviser/assignments/{$assignment->id}");
        $this->assertSame('Student', $this->role($student));
    }

    public function test_highest_position_decides_the_role(): void
    {
        $this->actingAs($this->adviser());
        $term = $this->term();
        $student = $this->person();
        $secretary = $this->position(['title' => 'Secretary', 'sort_order' => 4, 'system_role' => 'Officer']);
        $treasurer = $this->position(['title' => 'Treasurer', 'sort_order' => 3, 'system_role' => 'Treasurer']);

        foreach ([$secretary, $treasurer] as $p) {
            $this->post('/adviser/assignments', ['user_id' => $student->id, 'officer_position_id' => $p->id, 'academic_term_id' => $term->id]);
        }

        $this->assertSame('Treasurer', $this->role($student));
    }

    public function test_assignment_rules(): void
    {
        $this->actingAs($this->adviser());
        $term = $this->term();
        $pos = $this->position();
        $a = $this->person();
        $b = $this->person();
        $dropped = $this->person('Student', ['student_status' => 'Dropped']);
        $alumni = $this->person('Student', ['student_status' => 'Alumni']);
        $adviser = $this->adviser();
        $payload = fn ($u) => ['user_id' => $u->id, 'officer_position_id' => $pos->id, 'academic_term_id' => $term->id];

        $this->post('/adviser/assignments', $payload($dropped))->assertSessionHasErrors('user_id');
        $this->post('/adviser/assignments', $payload($alumni))->assertSessionHasErrors('user_id');
        $this->post('/adviser/assignments', $payload($adviser))->assertSessionHasErrors('user_id');

        $this->post('/adviser/assignments', $payload($a))->assertSessionHasNoErrors();
        $this->post('/adviser/assignments', $payload($a))->assertSessionHasErrors('user_id');            // duplicate
        $this->post('/adviser/assignments', $payload($b))->assertSessionHasErrors('officer_position_id'); // seat limit of 1

        $this->assertSame(1, OfficerAssignment::count());
    }

    public function test_inactive_positions_cannot_be_assigned(): void
    {
        $this->actingAs($this->adviser());
        $term = $this->term();
        $pos = $this->position(['is_active' => false]);

        $this->post('/adviser/assignments', ['user_id' => $this->person()->id, 'officer_position_id' => $pos->id, 'academic_term_id' => $term->id])
            ->assertSessionHasErrors('officer_position_id');
    }

    public function test_assigning_in_a_past_term_does_not_change_the_current_role(): void
    {
        $this->actingAs($this->adviser());
        $this->term();
        $past = $this->term(['name' => 'Summer', 'starts_on' => '2026-05-01', 'ends_on' => '2026-06-30', 'is_active' => false]);
        $student = $this->person('Student');

        $this->post('/adviser/assignments', ['user_id' => $student->id, 'officer_position_id' => $this->position()->id, 'academic_term_id' => $past->id])
            ->assertSessionHasNoErrors();

        $this->assertSame('Student', $this->role($student));
    }

    public function test_activating_a_term_moves_officer_roles_and_never_touches_advisers_or_unassigned_users(): void
    {
        $this->actingAs($this->adviser());
        $old = $this->term();
        $new = $this->term(['name' => '2nd Semester', 'starts_on' => '2027-01-05', 'ends_on' => '2027-05-30', 'is_active' => false]);
        $pos = $this->position();

        $outgoing = $this->person('President');
        $incoming = $this->person('Student');
        $manualOfficer = $this->person('Treasurer');   // set by hand, never assigned here
        OfficerAssignment::create(['user_id' => $outgoing->id, 'officer_position_id' => $pos->id, 'academic_term_id' => $old->id]);
        OfficerAssignment::create(['user_id' => $incoming->id, 'officer_position_id' => $pos->id, 'academic_term_id' => $new->id]);

        $this->patch("/adviser/terms/{$new->id}/activate");

        $this->assertSame('Student', $this->role($outgoing));
        $this->assertSame('President', $this->role($incoming));
        $this->assertSame('Treasurer', $this->role($manualOfficer));

        // advisers are skipped even if somebody assigned them
        $adviser = $this->adviser();
        OfficerAssignment::create(['user_id' => $adviser->id, 'officer_position_id' => $pos->id, 'academic_term_id' => $old->id]);
        OfficerRoleSync::syncAll();
        $this->assertSame('Adviser', $this->role($adviser));
    }

    public function test_position_crud_and_delete_protection(): void
    {
        $this->actingAs($this->adviser());

        $this->post('/adviser/positions', ['title' => 'Secretary', 'sort_order' => 4, 'system_role' => 'Officer', 'max_holders' => 1, 'responsibilities' => 'Keeps minutes', 'eligibility' => 'Regular student', 'is_active' => 1])
            ->assertSessionHasNoErrors();
        $this->post('/adviser/positions', ['title' => 'Secretary', 'sort_order' => 5, 'system_role' => 'Officer', 'max_holders' => 1])
            ->assertSessionHasErrors('title');
        $this->post('/adviser/positions', ['title' => 'Boss', 'sort_order' => 1, 'system_role' => 'Adviser', 'max_holders' => 1])
            ->assertSessionHasErrors('system_role'); // cannot grant the adviser role

        $pos = OfficerPosition::where('title', 'Secretary')->first();
        $this->put("/adviser/positions/{$pos->id}", ['title' => 'Secretary', 'sort_order' => 4, 'system_role' => 'Officer', 'max_holders' => 2])
            ->assertSessionHasNoErrors();
        $this->assertSame(2, $pos->fresh()->max_holders);
        $this->assertFalse($pos->fresh()->is_active); // unchecked box = inactive

        $term = $this->term();
        OfficerAssignment::create(['user_id' => $this->person()->id, 'officer_position_id' => $pos->id, 'academic_term_id' => $term->id]);
        $this->delete("/adviser/positions/{$pos->id}")->assertSessionHasErrors('position');
        $this->assertDatabaseHas('officer_positions', ['id' => $pos->id]);
    }

    public function test_assignment_and_position_pages_render_with_data(): void
    {
        $this->actingAs($this->adviser());
        $term = $this->term();
        $pos = $this->position(['responsibilities' => 'Leads the org', 'eligibility' => 'Third year and up']);
        $student = $this->person('Student', [], ['name' => 'Maria Santos']);
        OfficerAssignment::create(['user_id' => $student->id, 'officer_position_id' => $pos->id, 'academic_term_id' => $term->id]);

        $this->get('/adviser/assignments')->assertOk()->assertSee('Maria Santos')->assertSee('President');
        $this->get('/adviser/assignments?search=nobody')->assertOk()->assertSee('No assignments for this term yet.');
        $this->get('/adviser/positions')->assertOk()->assertSee('Leads the org')->assertSee('Third year and up');
        $this->get('/adviser/terms')->assertOk()->assertSee('1st Semester')->assertSee('Active');
    }
}
