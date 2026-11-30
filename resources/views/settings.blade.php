@extends('layouts.org')
@section('title', 'Settings')

@section('content')
<style>
    .two-col {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 20px;
    align-items: start;
}

.form-box {
    display: flex;
    flex-direction: column;
    gap: 12px;
    height: auto;
}

.form-box .field {
    display: flex;
    flex-direction: column;
    gap: 6px;
}

.form-box input[type="text"],
.form-box input[type="email"],
.form-box input[type="password"],
.form-box select,
.form-box textarea {
    width: 100%;
    height: auto;
    min-height: 38px;
}

.form-box textarea {
    resize: vertical;
}

.form-box button[type="submit"] {
    align-self: flex-start;
    height: auto;
}
</style>
    <div class="page-header">
        <div>
            <span class="term-pill">CONFIGURATION</span>
            <h1 class="page-title">Settings</h1>
            <p class="page-subtitle">Organization details, your preferences and password.</p>
        </div>
    </div>

    <div class="two-col">
        @can('manage-org')
    <form class="form-box" action="{{ route('settings.organization') }}" method="POST">
        @csrf @method('PUT')
        <h2>Organization &amp; Landing Page</h2>

        <label class="field">Organization / Brand name
            <input type="text" name="org_name" value="{{ old('org_name', $org['org_name'] ?? 'SITE Org') }}" required>
        </label>

        <label class="field">Active term
            <input type="text" name="active_term" value="{{ old('active_term', $org['active_term'] ?? '') }}" placeholder="A.Y. 2026–2027, 1st Semester" required>
        </label>

        <label class="field">Contact email
            <input type="email" name="contact_email" value="{{ old('contact_email', $org['contact_email'] ?? '') }}">
        </label>

        <label class="field">Accent color (hex)
            <input type="color" name="accent_color" value="{{ old('accent_color', $org['accent_color'] ?? '#2563eb') }}">
        </label>

        <label class="field">Landing page headline
            <input type="text" name="hero_title" value="{{ old('hero_title', $org['hero_title'] ?? 'Society of Information Technology Enthusiasts') }}" required>
        </label>

        <label class="field">Hero paragraph 1
            <textarea name="hero_paragraph_1" rows="3" required>{{ old('hero_paragraph_1', $org['hero_paragraph_1'] ?? 'Welcome to the official student portal of our college IT organization. We bring together student developers, network administrators, UI/UX designers, and tech builders to collaborate on hackathons, coding workshops, and campus system projects.') }}</textarea>
        </label>

        <label class="field">Hero paragraph 2
            <textarea name="hero_paragraph_2" rows="3" required>{{ old('hero_paragraph_2', $org['hero_paragraph_2'] ?? 'Log in or register an account to view upcoming tech talks, access meeting minutes, track organization events, and stay updated with announcements from your student officers.') }}</textarea>
        </label>

        <label class="field">Default color mode
            <select name="theme_mode">
                <option value="light" @selected(old('theme_mode', $org['theme_mode'] ?? 'light') === 'light')>Light</option>
                <option value="dark" @selected(old('theme_mode', $org['theme_mode'] ?? 'light') === 'dark')>Dark</option>
            </select>
        </label>

        <button type="submit" class="btn btn-primary">Save Organization</button>
    </form>
@endcan

        <form class="form-box" action="{{ route('settings.preferences') }}" method="POST">
            @csrf @method('PUT')
            <h2>My Preferences</h2>
            <label class="field">Rows per page
                <select name="per_page">
                    @foreach ([10, 25, 50] as $n)
                        <option value="{{ $n }}" @selected($perPage === $n)>{{ $n }}</option>
                    @endforeach
                </select>
            </label>
            <button type="submit" class="btn btn-primary">Save Preferences</button>
        </form>

        <form class="form-box" action="{{ route('settings.password') }}" method="POST">
            @csrf @method('PUT')
            <h2>Change Password</h2>
            <label class="field">Current password <input type="password" name="current_password" autocomplete="current-password" required></label>
            <label class="field">New password <input type="password" name="password" autocomplete="new-password" minlength="8" required></label>
            <label class="field">Confirm new password <input type="password" name="password_confirmation" autocomplete="new-password" required></label>
            <button type="submit" class="btn btn-primary">Change Password</button>
        </form>
    </div>
@endsection
