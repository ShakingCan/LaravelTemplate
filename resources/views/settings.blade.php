@extends('layouts.org')
@section('title', 'Settings')

@section('content')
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
                <h2>Organization</h2>
                <label class="field">Organization name <input type="text" name="org_name" value="{{ old('org_name', $org['org_name'] ?? 'SITE Org') }}" required></label>
                <label class="field">Active term <input type="text" name="active_term" value="{{ old('active_term', $org['active_term'] ?? '') }}" placeholder="A.Y. 2026–2027, 1st Semester" required></label>
                <label class="field">Contact email <input type="email" name="contact_email" value="{{ old('contact_email', $org['contact_email'] ?? '') }}"></label>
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
