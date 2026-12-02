<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;

class AdviserServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        // Adviser-only: stricter than 'manage-org', which any officer passes.
        Gate::define('adviser', function (User $user) {
            return Str::lower(trim((string) $user->memberProfile?->roles)) === 'adviser';
        });
    }
}
