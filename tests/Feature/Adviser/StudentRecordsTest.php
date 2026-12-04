<?php

namespace Tests\Feature\Adviser;

use App\Models\MemberProfile;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class StudentRecordsTest extends AdviserTestCase
{
    private function csv(array $rows, array $header = ['name', 'email', 'student_number', 'course_year', 'section', 'contact_number', 'birthdate', 'student_status']): UploadedFile
    {
        $lines = [implode(',', $header)];
        foreach ($rows as $r) {
            $lines[] = implode(',', array_map(fn ($c) => str_contains($c, ',') ? "\"{$c}\"" : $c, $r));
        }

        return UploadedFile::fake()->createWithContent('students.csv', implode("\n", $lines) . "\n");
    }

    private function preview(UploadedFile $file)
    {
        return $this->post('/adviser/students/import/preview', ['file' => $file]);
    }

    public function test_listing_filters_search_and_sort(): void
    {
        $this->actingAs($this->adviser());
        $this->person('Student', ['course_year' => 'BSIT 3', 'student_status' => 'Dropped'], ['name' => 'Zed Dropped']);
        $this->person('Student', ['course_year' => 'BSCS 1'], ['name' => 'Amy Regular']);
        $this->person('Student', ['course_year' => 'BSIT 3', 'student_status' => 'Alumni'], ['name' => 'Bob Alumni']);

        $this->get('/adviser/students')->assertOk()
            ->assertSeeInOrder(['Amy Regular', 'Bob Alumni', 'Zed Dropped']);
        $this->get('/adviser/students?status=Dropped')->assertSee('Zed Dropped')->assertDontSee('Amy Regular');
        $this->get('/adviser/students?program=BSCS+1')->assertSee('Amy Regular')->assertDontSee('Zed Dropped');
        $this->get('/adviser/students?search=bob')->assertSee('Bob Alumni')->assertDontSee('Amy Regular');
        $this->get('/adviser/students?status=Nonsense')->assertSessionHasErrors('status');
    }

    public function test_advisers_are_not_listed_as_students(): void
    {
        $this->actingAs($this->adviser());
        $this->person('Adviser', [], ['name' => 'Second Adviser']);
        $this->person('Student', [], ['name' => 'Some Student']);

        $this->get('/adviser/students')->assertSee('Some Student')->assertDontSee('Second Adviser');
    }

    public function test_adviser_can_edit_any_student_record(): void
    {
        $this->actingAs($this->adviser());
        $student = $this->person('Student', [], ['email_verified_at' => now()]);
        $profile = $student->memberProfile;

        $this->put("/adviser/students/{$profile->id}", [
            'name' => 'Renamed Student', 'email' => 'new@example.com', 'student_number' => '2026-99999',
            'course_year' => 'BSIT 4', 'section' => 'B', 'contact_number' => '0912', 'birthdate' => '2004-02-01', 'student_status' => 'Irregular',
        ])->assertSessionHasNoErrors();

        $student->refresh();
        $profile->refresh();
        $this->assertSame('Renamed Student', $student->name);
        $this->assertSame('new@example.com', $student->email);
        $this->assertNull($student->email_verified_at, 'a changed email must be re-verified');
        $this->assertSame('Irregular', $profile->student_status);
        $this->assertSame('2026-99999', $profile->student_number);
        $this->assertSame('Student', $profile->roles, 'roles must not be touched');
    }

    public function test_editing_keeps_verification_when_email_is_unchanged(): void
    {
        $this->actingAs($this->adviser());
        $student = $this->person('Student', [], ['email_verified_at' => now()]);

        $this->put("/adviser/students/{$student->memberProfile->id}", [
            'name' => $student->name, 'email' => $student->email, 'student_number' => $student->memberProfile->student_number,
            'course_year' => 'BSIT 2', 'student_status' => 'Regular',
        ])->assertSessionHasNoErrors();

        $this->assertNotNull($student->fresh()->email_verified_at);
    }

    public function test_edit_validation_and_adviser_profiles_are_protected(): void
    {
        $this->actingAs($adviser = $this->adviser());
        $a = $this->person('Student', ['student_number' => 'A-1']);
        $b = $this->person('Student', ['student_number' => 'B-1']);
        $base = ['name' => 'X Person', 'email' => 'x@example.com', 'student_number' => 'A-1', 'course_year' => 'BSIT 1', 'student_status' => 'Regular'];

        $this->put("/adviser/students/{$b->memberProfile->id}", $base)->assertSessionHasErrors('student_number');
        $this->put("/adviser/students/{$a->memberProfile->id}", ['student_status' => 'Bogus'] + $base)->assertSessionHasErrors('student_status');
        $this->put("/adviser/students/{$a->memberProfile->id}", ['name' => $b->name] + $base)->assertSessionHasErrors('name');
        $this->put("/adviser/students/{$adviser->memberProfile->id}", $base)->assertNotFound();
    }

    public function test_template_downloads_as_csv(): void
    {
        $this->actingAs($this->adviser());

        $this->get('/adviser/students/template')->assertOk()->assertHeader('Content-Type', 'text/csv; charset=UTF-8')
            ->assertStreamedContent("name,email,student_number,course_year,section,contact_number,birthdate,student_status\n\"Juan Dela Cruz\",juan@example.com,2026-00001,\"BSIT 2\",A,09123456789,2005-03-14,Regular\n");
    }

    public function test_preview_writes_nothing_and_classifies_rows(): void
    {
        Storage::fake('local');
        $this->actingAs($this->adviser());
        $existing = $this->person('Student', ['student_number' => 'S-100'], ['name' => 'Existing One', 'email' => 'e1@example.com']);

        $response = $this->preview($this->csv([
            ['New Person', 'new@example.com', 'S-200', 'BSIT 1', 'A', '0912', '2005-01-02', 'regular'],      // create
            ['Existing One Renamed', 'e1@example.com', 'S-100', 'BSIT 4', '', '', '', 'Alumni'],           // update
            ['Bad Email', 'not-an-email', 'S-300', '', '', '', '', ''],                                    // error
            ['Bad Date', 'bd@example.com', 'S-301', '', '', '', '05/01/2005', ''],                          // error
            ['Bad Status', 'bs@example.com', 'S-302', '', '', '', '', 'Graduated'],                         // error
            ['Dup Number', 'dn@example.com', 'S-200', '', '', '', '', ''],                                 // error (dup in file)
        ]))->assertOk();

        $response->assertViewHas('counts', ['create' => 1, 'update' => 1, 'error' => 4]);
        $this->assertSame(2, User::count()); // the adviser and the existing student
        $this->assertDatabaseMissing('users', ['email' => 'new@example.com']);
        $this->assertSame('BSIT 2', $existing->memberProfile->fresh()->course_year);
        $this->assertCount(1, Storage::disk('local')->files('imports'));
    }

    public function test_commit_creates_and_updates_and_skips_bad_rows(): void
    {
        Storage::fake('local');
        $adviser = $this->adviser();
        $this->actingAs($adviser);
        $existing = $this->person('Student', ['student_number' => 'S-100', 'section' => 'Z', 'contact_number' => '0999', 'course_year' => 'BSIT 2'], ['name' => 'Existing One', 'email' => 'e1@example.com']);

        $token = $this->preview($this->csv([
            ['New Person', 'new@example.com', 'S-200', 'BSIT 1', 'A', '0912', '2005-01-02', 'irregular'],
            ['Existing One', 'e1@example.com', 'S-100', 'BSIT 4', '', '', '', ''],
            ['Broken', 'broken', 'S-300', '', '', '', '', ''],
        ]))->viewData('token');

        $this->post('/adviser/students/import/commit', ['token' => $token])
            ->assertRedirect('/adviser/students')->assertSessionHas('success', 'Import complete: 1 created, 1 updated, 1 skipped.');

        $new = User::where('email', 'new@example.com')->first();
        $this->assertNotNull($new);
        $this->assertTrue($new->password_reset_required);
        $this->assertNull($new->email_verified_at);
        $this->assertSame('Student', $new->memberProfile->roles);
        $this->assertSame('Irregular', $new->memberProfile->student_status);
        $this->assertSame('2005-01-02', $new->memberProfile->birthdate instanceof \DateTimeInterface ? $new->memberProfile->birthdate->format('Y-m-d') : $new->memberProfile->birthdate);

        $p = $existing->memberProfile->fresh();
        $this->assertSame('BSIT 4', $p->course_year);
        $this->assertSame('Z', $p->section, 'blank cells must not erase data');
        $this->assertSame('0999', $p->contact_number);
        $this->assertDatabaseMissing('users', ['email' => 'broken']);
        $this->assertCount(0, Storage::disk('local')->files('imports'), 'temp file is removed');
    }

    public function test_import_never_changes_adviser_roles_or_hijacks_other_accounts(): void
    {
        Storage::fake('local');
        $this->actingAs($this->adviser());
        $other = $this->adviser();
        $taken = $this->person('Student', ['student_number' => 'S-1'], ['name' => 'Taken Name', 'email' => 'taken@example.com']);
        $this->person('Student', ['student_number' => 'S-2'], ['name' => 'Has Profile', 'email' => 'hp@example.com']);

        $response = $this->preview($this->csv([
            ['Hacked Adviser', 'x@example.com', $other->memberProfile->student_number, '', '', '', '', ''],   // adviser profile
            ['Another', 'taken@example.com', 'S-NEW', '', '', '', '', ''],                                     // email of a member with a different number
            ['Taken Name', 'fresh@example.com', 'S-FRESH', '', '', '', '', ''],                                // name already used
            ['Takeover', 'hp@example.com', 'S-1', '', '', '', '', ''],                                          // S-1 is taken's, email is someone else's
        ]));

        $response->assertViewHas('counts', ['create' => 0, 'update' => 0, 'error' => 4]);
    }

    public function test_import_links_an_existing_user_without_a_profile(): void
    {
        Storage::fake('local');
        $this->actingAs($this->adviser());
        $bare = User::factory()->create(['email' => 'bare@example.com', 'name' => 'Bare User']);

        $token = $this->preview($this->csv([['Bare User', 'bare@example.com', 'S-777', 'BSIT 1', '', '', '', '']]))->viewData('token');
        $this->post('/adviser/students/import/commit', ['token' => $token]);

        $this->assertSame('S-777', $bare->fresh()->memberProfile->student_number);
        $this->assertSame(1, User::where('email', 'bare@example.com')->count());
    }

    public function test_import_file_problems(): void
    {
        Storage::fake('local');
        $this->actingAs($this->adviser());

        $this->preview($this->csv([['A', 'a@example.com']], ['name', 'email']))->assertSessionHasErrors('file');                   // missing column
        $this->preview(UploadedFile::fake()->createWithContent('empty.csv', ''))->assertSessionHasErrors('file');                     // empty
        $this->preview($this->csv([], ['name', 'email', 'student_number']))->assertSessionHasErrors('file');                          // header only
        $this->post('/adviser/students/import/preview', [])->assertSessionHasErrors('file');                                           // no file
        $this->post('/adviser/students/import/preview', ['file' => UploadedFile::fake()->create('x.pdf', 10, 'application/pdf')])->assertSessionHasErrors('file');

        $bom = UploadedFile::fake()->createWithContent('bom.csv', "\xEF\xBB\xBFName,Email,Student Number\nBom Person,bom@example.com,S-BOM\n");
        $this->preview($bom)->assertViewHas('counts', ['create' => 1, 'update' => 0, 'error' => 0]); // BOM + Title Case headers
    }

    public function test_commit_rejects_bad_or_foreign_tokens(): void
    {
        Storage::fake('local');
        $this->actingAs($this->adviser());
        $token = $this->preview($this->csv([['A Person', 'a@example.com', 'S-1', '', '', '', '', '']]))->viewData('token');

        $this->post('/adviser/students/import/commit', ['token' => 'nope'])->assertSessionHasErrors('token');
        $this->post('/adviser/students/import/commit', ['token' => str_repeat('a', 32)])->assertNotFound();

        $this->actingAs($this->adviser()); // a different adviser cannot use the first one's upload
        $this->post('/adviser/students/import/commit', ['token' => $token])->assertNotFound();
        $this->assertDatabaseMissing('users', ['email' => 'a@example.com']);
    }

    public function test_commit_revalidates_so_a_stale_preview_cannot_create_duplicates(): void
    {
        Storage::fake('local');
        $this->actingAs($this->adviser());
        $token = $this->preview($this->csv([['A Person', 'a@example.com', 'S-1', '', '', '', '', '']]))->viewData('token');

        $this->person('Student', ['student_number' => 'S-9'], ['name' => 'A Person', 'email' => 'someone@example.com']); // name now taken

        $this->post('/adviser/students/import/commit', ['token' => $token])->assertSessionHas('success', 'Import complete: 0 created, 0 updated, 1 skipped.');
        $this->assertDatabaseMissing('users', ['email' => 'a@example.com']);
    }
}
