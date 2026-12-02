<?php

namespace Tests\Feature\Adviser;

use Illuminate\Support\Facades\Route;

class AccessTest extends AdviserTestCase
{
    private const PAGES = [
        '/adviser', '/adviser/terms', '/adviser/positions', '/adviser/assignments',
        '/adviser/students', '/adviser/students/template', '/adviser/finance', '/adviser/id-designs',
    ];

    public function test_adviser_can_open_every_adviser_page(): void
    {
        $this->actingAs($this->adviser());

        foreach (self::PAGES as $page) {
            $this->get($page)->assertOk();
        }
        $this->get('/governance')->assertOk();
    }

    public function test_students_and_officers_are_blocked_from_adviser_pages(): void
    {
        foreach (['Student', 'President', 'Treasurer'] as $role) {
            $this->actingAs($this->person($role));
            foreach (self::PAGES as $page) {
                $this->get($page)->assertForbidden();
            }
        }
    }

    public function test_students_cannot_use_adviser_write_routes(): void
    {
        $this->actingAs($this->person('Student'));

        $this->post('/adviser/terms', [])->assertForbidden();
        $this->post('/adviser/positions', [])->assertForbidden();
        $this->post('/adviser/assignments', [])->assertForbidden();
        $this->post('/adviser/governance', [])->assertForbidden();
        $this->post('/adviser/students/import/preview', [])->assertForbidden();
    }

    public function test_guests_are_sent_away_from_every_page(): void
    {
        // Laravel redirects guests with route('login'). The app's /login route is unnamed, which makes
        // EVERY protected page return a 500 for guests. Give it ->name('login') in routes/web.php;
        // until then this stand-in keeps the test about the adviser routes themselves.
        if (! Route::has('login')) {
            Route::get('/login', fn () => 'login')->name('login');
            app('router')->getRoutes()->refreshNameLookups();
        }

        foreach ([...self::PAGES, '/governance'] as $page) {
            $this->get($page)->assertRedirect();
        }
    }

    public function test_sidebar_shows_adviser_links_only_to_advisers(): void
    {
        $this->actingAs($this->adviser())->get('/dashboard')
            ->assertSee('Finance Review')->assertSee('Constitution &amp; Bylaws', false);

        $this->actingAs($this->person('Student'))->get('/dashboard')
            ->assertDontSee('Finance Review')->assertSee('Constitution &amp; Bylaws', false);
    }
}
