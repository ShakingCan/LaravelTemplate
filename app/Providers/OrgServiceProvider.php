<?php

namespace App\Providers;

use App\Models\MemberProfile;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;



class OrgServiceProvider extends ServiceProvider
{
    /** A role containing any of these words can manage content. Edit to match your org. */
    public const OFFICER_KEYWORDS = [
        'admin', 'adviser', 'president', 'secretary', 'treasurer',
        'auditor', 'officer', 'committee head',
    ];

    public function boot(): void
    {
        Gate::define('manage-org', function (User $user) {
            $role = Str::lower((string) MemberProfile::where('user_id', $user->id)->value('roles'));

            return Str::contains($role, self::OFFICER_KEYWORDS);
        });

        // Supplies the top bar variables to every page that uses the layout.
View::composer(['layouts.org', 'membermodule'], function ($view) {
    $data = $view->getData();
    $user = auth()->user();
    $profile = $user ? MemberProfile::where('user_id', $user->id)->first() : null;
    $org = Setting::forScope('org');

    $name = $data['currentUserProfileName'] ?? ($user?->name ?? 'Guest');

    $view->with([
        'currentUserProfileName' => $name,
        'currentUserRoles'       => $data['currentUserRoles'] ?? ($profile?->roles ?? 'Member'),
        'currentUserProfileId'   => $data['currentUserProfileId'] ?? ($profile?->id ?? null),
        'initials'               => $data['initials'] ?? (
            Str::upper(
                collect(explode(' ', trim($name)))
                    ->filter()
                    ->take(2)
                    ->map(fn ($w) => Str::substr($w, 0, 1))
                    ->implode('')
            ) ?: 'U'
        ),
        'orgName'                => $data['orgName'] ?? ($org['org_name'] ?? 'SITE Org'),
        'activeTerm'             => $data['activeTerm'] ?? ($org['active_term'] ?? 'Not set'),
    ]);
});
    }
}
