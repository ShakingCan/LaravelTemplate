<?php

namespace Tests\Feature\Adviser;

use App\Models\FinancialEntry;
use App\Models\IdDesign;

class FinanceAndIdDesignTest extends AdviserTestCase
{
    private function entry(array $attrs = []): FinancialEntry
    {
        return FinancialEntry::create(array_merge([
            'academic_term_id' => AcademicTermHolder::$id,
            'type' => 'inflow', 'amount' => 100, 'description' => 'Membership fees',
            'entry_date' => '2026-09-01', 'status' => FinancialEntry::PRESIDENT_VALIDATED,
        ], $attrs));
    }

    protected function setUp(): void
    {
        parent::setUp();
        AcademicTermHolder::$id = $this->term()->id;
    }

    public function test_adviser_validates_an_entry_the_president_approved(): void
    {
        $adviser = $this->adviser();
        $this->actingAs($adviser);
        $e = $this->entry();

        $this->patch("/adviser/finance/{$e->id}/approve")->assertSessionHas('success');

        $e->refresh();
        $this->assertSame('validated', $e->status);
        $this->assertSame($adviser->id, $e->adviser_validated_by);
        $this->assertNotNull($e->adviser_validated_at);
    }

    public function test_adviser_cannot_skip_the_president_or_act_twice(): void
    {
        $this->actingAs($this->adviser());
        $pending = $this->entry(['status' => FinancialEntry::PENDING]);
        $done = $this->entry(['status' => FinancialEntry::VALIDATED]);
        $rejected = $this->entry(['status' => FinancialEntry::REJECTED]);

        foreach ([$pending, $done, $rejected] as $e) {
            $this->patch("/adviser/finance/{$e->id}/approve")->assertSessionHasErrors('entry');
            $this->patch("/adviser/finance/{$e->id}/reject", ['rejection_reason' => 'x'])->assertSessionHasErrors('entry');
        }
        $this->assertSame('pending', $pending->fresh()->status);
        $this->assertSame('validated', $done->fresh()->status);
        $this->assertSame('rejected', $rejected->fresh()->status);
    }

    public function test_rejecting_needs_a_reason_and_is_recorded(): void
    {
        $adviser = $this->adviser();
        $this->actingAs($adviser);
        $e = $this->entry();

        $this->patch("/adviser/finance/{$e->id}/reject", [])->assertSessionHasErrors('rejection_reason');
        $this->assertSame('president_validated', $e->fresh()->status);

        $this->patch("/adviser/finance/{$e->id}/reject", ['rejection_reason' => 'No receipt'])->assertSessionHas('success');
        $e->refresh();
        $this->assertSame('rejected', $e->status);
        $this->assertSame('No receipt', $e->rejection_reason);
        $this->assertSame($adviser->id, $e->rejected_by);
    }

    public function test_totals_count_validated_entries_only_and_filters_work(): void
    {
        $this->actingAs($this->adviser());
        $this->entry(['type' => 'inflow', 'amount' => 1000, 'status' => 'validated', 'description' => 'Fees']);
        $this->entry(['type' => 'outflow', 'amount' => 250.50, 'status' => 'validated', 'description' => 'Tarpaulin']);
        $this->entry(['type' => 'inflow', 'amount' => 9999, 'status' => 'pending', 'description' => 'Unverified']);
        $this->entry(['type' => 'outflow', 'amount' => 5000, 'status' => 'rejected', 'description' => 'Rejected spend']);

        $page = $this->get('/adviser/finance')->assertOk();
        $page->assertSee('749.50')->assertSee('1,000.00')->assertSee('250.50');
        $page->assertSee('Unverified'); // visible to the adviser (FR-033), just not counted

        $this->get('/adviser/finance?status=rejected')->assertSee('Rejected spend')->assertDontSee('Tarpaulin');
        $this->get('/adviser/finance?type=outflow&status=validated')->assertSee('Tarpaulin')->assertDontSee('Fees');
        $this->get('/adviser/finance?search=Tarp')->assertSee('Tarpaulin')->assertDontSee('Unverified');
        $this->get('/adviser/finance?from=2026-10-01')->assertSee('No entries match these filters.');
        $this->get('/adviser/finance?status=bogus')->assertSessionHasErrors('status');
    }

    public function test_default_term_is_the_active_one_and_all_terms_is_available(): void
    {
        $this->actingAs($this->adviser());
        $old = $this->term(['name' => 'Summer', 'starts_on' => '2026-05-01', 'ends_on' => '2026-06-30', 'is_active' => false]);
        $this->entry(['description' => 'Current term spend']);
        $this->entry(['description' => 'Old term spend', 'academic_term_id' => $old->id]);

        $this->get('/adviser/finance')->assertSee('Current term spend')->assertDontSee('Old term spend');
        $this->get('/adviser/finance?term=')->assertSee('Current term spend')->assertSee('Old term spend');
        $this->get("/adviser/finance?term={$old->id}")->assertSee('Old term spend')->assertDontSee('Current term spend');
    }

    // ---------- ID designs ----------

    private function design(string $status, string $label): IdDesign
    {
        return IdDesign::create([
            'label' => $label, 'front_path' => "id-designs/{$label}-front.png", 'back_path' => "id-designs/{$label}-back.png",
            'status' => $status, 'president_approved_at' => now(), 'activated_at' => $status === 'active' ? now() : null,
        ]);
    }

    public function test_approving_a_design_activates_it_and_retires_the_old_one(): void
    {
        $adviser = $this->adviser();
        $this->actingAs($adviser);
        $old = $this->design('active', 'v1');
        $new = $this->design('pending_adviser', 'v2');

        $this->get('/adviser/id-designs')->assertOk()->assertSee('v1')->assertSee('v2')->assertSee('id-designs/v2-front.png');
        $this->patch("/adviser/id-designs/{$new->id}/approve")->assertSessionHas('success');

        $this->assertSame('active', $new->fresh()->status);
        $this->assertSame($adviser->id, $new->fresh()->adviser_approved_by);
        $this->assertSame('retired', $old->fresh()->status);
        $this->assertNotNull($old->fresh()->retired_at);
        $this->assertSame(1, IdDesign::where('status', 'active')->count());
    }

    public function test_pending_designs_never_replace_the_active_one(): void
    {
        $this->actingAs($this->adviser());
        $active = $this->design('active', 'v1');
        $awaitingPresident = $this->design('pending_president', 'v2');
        $awaitingAdviser = $this->design('pending_adviser', 'v3');

        $this->patch("/adviser/id-designs/{$awaitingPresident->id}/approve")->assertSessionHasErrors('design');
        $this->patch("/adviser/id-designs/{$awaitingAdviser->id}/reject", ['rejection_reason' => 'Blurry logo'])->assertSessionHas('success');

        $this->assertSame('active', $active->fresh()->status);
        $this->assertSame('pending_president', $awaitingPresident->fresh()->status);
        $this->assertSame('rejected', $awaitingAdviser->fresh()->status);
        $this->assertSame('Blurry logo', $awaitingAdviser->fresh()->rejection_reason);
        $this->patch("/adviser/id-designs/{$awaitingAdviser->id}/approve")->assertSessionHasErrors('design'); // already decided
    }

    public function test_rejecting_a_design_needs_a_reason(): void
    {
        $this->actingAs($this->adviser());
        $d = $this->design('pending_adviser', 'v2');

        $this->patch("/adviser/id-designs/{$d->id}/reject", [])->assertSessionHasErrors('rejection_reason');
        $this->assertSame('pending_adviser', $d->fresh()->status);
    }

    public function test_id_page_handles_an_empty_state(): void
    {
        $this->actingAs($this->adviser());
        $this->get('/adviser/id-designs')->assertOk()->assertSee('No design has been approved yet.')->assertSee('No designs are waiting for you.');
    }
}

class AcademicTermHolder
{
    public static ?int $id = null;
}
