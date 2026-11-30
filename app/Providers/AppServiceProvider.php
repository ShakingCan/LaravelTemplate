<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {

View::composer('layouts.org', function ($view) {
    $data = $view->getData();
    $user = auth()->user();

    $resolvedName = $data['currentUserProfileName'] ?? ($user?->name ?? 'Guest');
    $resolvedRoles = $data['currentUserRoles'] ?? ($user?->memberProfile?->roles ?? 'Member');
    $resolvedInitials = $data['initials'] ?? (
        collect(explode(' ', trim($resolvedName)))
            ->filter()
            ->map(fn ($part) => strtoupper(substr($part, 0, 1)))
            ->take(2)
            ->join('') ?: 'U'
    );
    $resolvedProfileId = $data['currentUserProfileId'] ?? $user?->memberProfile?->id;

    $view->with([
        'orgName'                => $data['orgName'] ?? 'SITE Org',
        'currentUserProfileName' => $resolvedName,
        'currentUserRoles'       => $resolvedRoles,
        'initials'               => $resolvedInitials,
        'currentUserProfileId'   => $resolvedProfileId,
    ]);
});

        //
    }
}
