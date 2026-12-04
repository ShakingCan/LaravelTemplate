<?php

namespace Tests\Feature\Adviser;

use App\Models\Event;
use App\Models\FinancialEntry;
use App\Models\GovernanceDocument;
use App\Models\IdDesign;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class GovernanceAndDashboardTest extends AdviserTestCase
{
    private function pdf(string $name = 'constitution.pdf'): UploadedFile
    {
        return UploadedFile::fake()->create($name, 100, 'application/pdf');
    }

    public function test_adviser_uploads_a_document_then_new_versions(): void
    {
        Storage::fake('local');
        $this->actingAs($adviser = $this->adviser());

        $this->post('/adviser/governance', ['title' => 'Organization Constitution', 'type' => 'constitution', 'file' => $this->pdf()])
            ->assertSessionHasNoErrors();
        $doc = GovernanceDocument::first();
        $this->assertSame(1, $doc->versions()->count());
        $this->assertSame($adviser->id, $doc->versions()->first()->uploaded_by);

        $this->post("/adviser/governance/{$doc->id}/versions", ['file' => $this->pdf('amended.pdf'), 'change_notes' => 'Article IV amended', 'effective_on' => '2026-10-01'])
            ->assertSessionHasNoErrors();

        $this->assertSame([2, 1], $doc->versions()->pluck('version_no')->all());
        $this->assertSame(2, $doc->fresh()->latestVersion->version_no);
        $this->assertSame('Article IV amended', $doc->fresh()->latestVersion->change_notes);
        $this->assertCount(2, Storage::disk('local')->allFiles('governance'));
    }

    public function test_only_one_constitution_and_one_bylaws_but_many_others(): void
    {
        Storage::fake('local');
        $this->actingAs($this->adviser());

        $this->post('/adviser/governance', ['title' => 'Constitution', 'type' => 'constitution', 'file' => $this->pdf()])->assertSessionHasNoErrors();
        $this->post('/adviser/governance', ['title' => 'Constitution again', 'type' => 'constitution', 'file' => $this->pdf()])->assertSessionHasErrors('type');
        $this->post('/adviser/governance', ['title' => 'Memo A', 'type' => 'other', 'file' => $this->pdf()])->assertSessionHasNoErrors();
        $this->post('/adviser/governance', ['title' => 'Memo B', 'type' => 'other', 'file' => $this->pdf()])->assertSessionHasNoErrors();

        $this->assertSame(3, GovernanceDocument::count());
    }

    public function test_upload_validation(): void
    {
        Storage::fake('local');
        $this->actingAs($this->adviser());

        $this->post('/adviser/governance', ['title' => 'X', 'type' => 'bylaws'])->assertSessionHasErrors('file');
        $this->post('/adviser/governance', ['title' => 'X', 'type' => 'bylaws', 'file' => UploadedFile::fake()->create('run.php', 5, 'application/x-php')])->assertSessionHasErrors('file');
        $this->post('/adviser/governance', ['title' => 'X', 'type' => 'bylaws', 'file' => UploadedFile::fake()->create('big.pdf', 11000, 'application/pdf')])->assertSessionHasErrors('file');
        $this->post('/adviser/governance', ['title' => 'X', 'type' => 'nonsense', 'file' => $this->pdf()])->assertSessionHasErrors('type');
        $this->assertSame(0, GovernanceDocument::count());
    }

    public function test_members_can_read_and_download_the_current_version_only(): void
    {
        Storage::fake('local');
        $this->actingAs($this->adviser());
        $this->post('/adviser/governance', ['title' => 'Bylaws', 'type' => 'bylaws', 'file' => $this->pdf('v1.pdf')]);
        $doc = GovernanceDocument::first();
        $this->post("/adviser/governance/{$doc->id}/versions", ['file' => $this->pdf('v2.pdf')]);
        [$v2, $v1] = [$doc->versions()->where('version_no', 2)->first(), $doc->versions()->where('version_no', 1)->first()];

        $this->actingAs($this->person('Student'));
        $this->get('/governance')->assertOk()->assertSee('Bylaws')->assertDontSee('+ Upload Governance Document');
        $this->get("/governance/versions/{$v2->id}/download")->assertOk();
        $this->get("/governance/versions/{$v1->id}/download")->assertForbidden();

        $this->actingAs($this->adviser());
        $this->get("/governance/versions/{$v1->id}/download")->assertOk();
    }

    public function test_students_cannot_manage_governance_documents(): void
    {
        Storage::fake('local');
        $this->actingAs($this->adviser());
        $this->post('/adviser/governance', ['title' => 'Bylaws', 'type' => 'bylaws', 'file' => $this->pdf()]);
        $doc = GovernanceDocument::first();

        $this->actingAs($this->person('Treasurer'));
        $this->post('/adviser/governance', ['title' => 'Mine', 'type' => 'other', 'file' => $this->pdf()])->assertForbidden();
        $this->post("/adviser/governance/{$doc->id}/versions", ['file' => $this->pdf()])->assertForbidden();
        $this->delete("/adviser/governance/{$doc->id}")->assertForbidden();
        $this->assertDatabaseHas('governance_documents', ['id' => $doc->id]);
    }

    public function test_deleting_removes_the_files_and_versions(): void
    {
        Storage::fake('local');
        $this->actingAs($this->adviser());
        $this->post('/adviser/governance', ['title' => 'Bylaws', 'type' => 'bylaws', 'file' => $this->pdf()]);
        $doc = GovernanceDocument::first();
        $this->post("/adviser/governance/{$doc->id}/versions", ['file' => $this->pdf()]);

        $this->delete("/adviser/governance/{$doc->id}")->assertSessionHas('success');

        $this->assertDatabaseCount('governance_documents', 0);
        $this->assertDatabaseCount('governance_document_versions', 0);
        $this->assertCount(0, Storage::disk('local')->allFiles('governance'));
    }

    public function test_missing_file_on_disk_is_a_404_not_a_crash(): void
    {
        Storage::fake('local');
        $this->actingAs($this->adviser());
        $this->post('/adviser/governance', ['title' => 'Bylaws', 'type' => 'bylaws', 'file' => $this->pdf()]);
        $version = GovernanceDocument::first()->versions()->first();
        Storage::disk('local')->delete($version->file_path);

        $this->get("/governance/versions/{$version->id}/download")->assertNotFound();
    }

    // ---------- dashboard ----------

    public function test_dashboard_renders_empty(): void
    {
        $this->actingAs($this->adviser());

        $this->get('/adviser')->assertOk()->assertSee('NO ACTIVE TERM')->assertSee('Nothing is waiting for you.')->assertSee('No upcoming events.');
    }

    public function test_dashboard_numbers(): void
    {
        $this->actingAs($this->adviser());
        $term = $this->term(['starts_on' => now()->subMonth()->toDateString(), 'ends_on' => now()->addDays(10)->toDateString()]);
        $this->person('Student', ['student_status' => 'Regular', 'course_year' => 'BSIT 2']);
        $this->person('Student', ['student_status' => 'Irregular', 'course_year' => 'BSIT 2']);
        $this->person('Student', ['student_status' => 'Dropped', 'course_year' => 'BSCS 1']);
        $this->person('Student', ['student_status' => 'Alumni', 'course_year' => 'BSCS 1']);

        FinancialEntry::create(['academic_term_id' => $term->id, 'type' => 'inflow', 'amount' => 500, 'description' => 'Dues', 'entry_date' => now(), 'status' => 'validated']);
        FinancialEntry::create(['academic_term_id' => $term->id, 'type' => 'outflow', 'amount' => 120, 'description' => 'Printing', 'entry_date' => now(), 'status' => 'validated']);
        FinancialEntry::create(['academic_term_id' => $term->id, 'type' => 'outflow', 'amount' => 70, 'description' => 'Banner', 'entry_date' => now(), 'status' => 'president_validated', 'president_validated_at' => now()]);
        IdDesign::create(['label' => 'Spring ID', 'front_path' => 'a.png', 'back_path' => 'b.png', 'status' => 'pending_adviser', 'president_approved_at' => now()]);
        Event::create(['title' => 'General Assembly', 'status' => 'upcoming', 'starts_at' => now()->addDays(3), 'category' => 'General', 'capacity' => 50]);
        Event::create(['title' => 'Old Event', 'status' => 'completed', 'starts_at' => now()->subDays(3), 'category' => 'General', 'capacity' => 50]);

        $page = $this->get('/adviser')->assertOk();
        $stats = $page->viewData('stats');

        $this->assertSame(2, $stats['Active Students']);          // adviser not counted; dropped and alumni excluded
        $this->assertSame(2, $stats['Pending Approvals']);        // 1 finance + 1 ID design
        $this->assertSame(1, $stats['Upcoming Events']);
        $this->assertSame(4, $page->viewData('totalStudents'));
        $this->assertEquals(500.0, $page->viewData('inflow'));
        $this->assertEquals(120.0, $page->viewData('outflow'));   // the 70 is not validated yet
        $page->assertSee('General Assembly')->assertDontSee('Old Event')->assertSee('Spring ID')->assertSee('Banner')->assertSee('380.00');
        $this->assertSame(['BSCS 1' => 2, 'BSIT 2' => 2], $page->viewData('byProgram')->all());
    }
}
