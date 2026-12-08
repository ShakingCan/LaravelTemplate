@php
    $org = \App\Models\Setting::forScope('org');
    $user = auth()->user();
    $profile = $user?->memberProfile;

    $orgName = $org['org_name'] ?? 'BITS OrgS';
    $logoUrl = asset('images/BITSlogo.png');
    $globalDefaultTheme = (($org['theme_mode'] ?? 'light') === 'dark') ? 'dark' : 'light';

    $studentName = $currentUserProfileName ?? ($user?->name ?? 'Student Member');
    $studentRole = $currentUserRoles ?? ($profile?->roles ?? 'Student');
    $studentProfileId = $currentUserProfileId ?? ($profile?->id ?? null);
    $studentProgram = trim(($profile?->course_year ?? '') . (!empty($profile?->section) ? ' - ' . $profile->section : ''));

    $navAvatar = $currentUserAvatarPath ?? ($profile?->avatar_path ?? null);
    $studentInitials = $initials ?? (collect(explode(' ', trim($studentName)))
        ->filter()
        ->map(fn ($part) => strtoupper(substr($part, 0, 1)))
        ->take(2)
        ->join('') ?: 'ST');

    $termLabel = $activeTerm ?? ($org['active_term'] ?? 'Active Term');
@endphp

<!DOCTYPE html>
<html lang="en" data-theme="{{ $globalDefaultTheme }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Student Portal') — {{ $orgName }}</title>
    <link rel="stylesheet" href="{{ asset('css/org.css') }}">
    @stack('styles')
    <style>
.chip-row {
    display: flex;
    align-items: center;
    gap: 8px;
    flex-wrap: wrap;
}

.chip {
    display: inline-flex;
    align-items: center;
    padding: 6px 14px;
    border-radius: 999px;
    font-size: 12px;
    font-weight: 600;
    border: 1px solid #e5e7eb;
    background-color: #f4f6f9;
    color: #374151;
    text-decoration: none;
    margin-top : 14px;
}

.chip:hover {
    border-color: #cbd5e1;
    background-color: #e5e7eb;
}

.chip.active {
    background-color: #2563eb;
    border-color: #2563eb;
    color: #ffffff;
}

    </style>
</head>
<body>
<header class="topbar">
    <a href="{{ Route::has('student.dashboard') ? route('student.dashboard') : url('/student/student-dashboard') }}" class="brand">
        <div class="logo-box" aria-hidden="true">
            @if (!empty($logoUrl))
                <img src="{{ $logoUrl }}" alt="{{ $orgName }} logo">
            @else
                &lt;/&gt;
            @endif
        </div>
        <span class="brand-name">{{ $orgName }}</span>
    </a>

    @if (Route::has('announcements.index'))
        <form class="topbar-search" action="{{ route('announcements.index') }}" method="GET">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search announcements or updates..." aria-label="Search announcements">
        </form>
    @endif

    <div class="topbar-right">
        <div class="admin-meta">
            <div class="admin-name">{{ $studentName }}</div>
            <div class="admin-role">
                {{ $studentRole }}{{ $studentProgram !== '' ? ' · ' . $studentProgram : '' }}
            </div>
        </div>

        @if (!empty($navAvatar))
            <img
                src="{{ asset('storage/' . $navAvatar) }}"
                alt="{{ $studentName }}"
                class="avatar-circle"
                style="object-fit: cover;"
            >
        @else
            <div class="avatar-circle">{{ $studentInitials }}</div>
        @endif

        @if ($studentProfileId && Route::has('members.show'))
            <a href="{{ route('student.student-member-profile', $studentProfileId) }}" class="btn">View Profile</a>
        @elseif (Route::has('profile.create'))
            <a href="{{ route('profile.create') }}" class="btn">Complete Profile</a>
        @endif
    </div>
</header>

<div class="app-shell">
    <aside class="sidebar">
       <div>
    <div class="nav-section-label">Student Portal</div>
    <ul class="nav-list">
        <li>
            <a
                href="{{ Route::has('student.dashboard') ? route('student.dashboard') : url('/student/student-dashboard') }}"
                @class(['nav-link', 'active' => request()->routeIs('student.dashboard*') || request()->is('student/student-dashboard*')])
            >Dashboard</a>
        </li>

        <li>
            <a
                href="{{ Route::has('student.membermodule') ? route('student.membermodule') : url('/student/membermodule') }}"
                @class(['nav-link', 'active' => request()->routeIs('student.membermodule*') || request()->is('student/membermodule*')])
            >Members</a>
        </li>

        @if (Route::has('student.events'))
            <li>
                <a
                    href="{{ route('student.events') }}"
                    @class(['nav-link', 'active' => request()->routeIs('student.events*') || request()->is('student/events*')])
                >Events &amp; Calendar</a>
            </li>
        @endif

        @if (Route::has('student.announcements'))
            <li>
                <a
                    href="{{ route('student.announcements') }}"
                    @class(['nav-link', 'active' => request()->routeIs('student.announcements*') || request()->is('student/announcements*')])
                >Announcements</a>
            </li>
        @endif

        @if (Route::has('student.documents'))
            <li>
                <a
                    href="{{ route('student.documents') }}"
                    @class(['nav-link', 'active' => request()->routeIs('student.documents*') || request()->is('student/documents*')])
                >Documents</a>
            </li>
        @endif
    </ul>

    <div class="nav-section-label">Account</div>
    <ul class="nav-list">
        @if (Route::has('student.student-member-profile'))
            <li>
                <a
                    href="{{ route('student.student-member-profile') }}"
                    @class(['nav-link', 'active' => request()->routeIs('student.student-member-profile*') || request()->is('student/student-member-profile*')])
                >My Profile</a>
            </li>
        @elseif ($studentProfileId && Route::has('members.show'))
            <li>
                <a
                    href="{{ route('members.show', $studentProfileId) }}"
                    @class(['nav-link', 'active' => request()->routeIs('members.show*') || request()->is('members/' . $studentProfileId . '*')])
                >My Profile</a>
            </li>
        @elseif (Route::has('profile.create'))
            <li>
                <a
                    href="{{ route('profile.create') }}"
                    @class(['nav-link', 'active' => request()->routeIs('profile.create*') || request()->is('profile/create*')])
                >Complete Profile</a>
            </li>
        @endif
    </ul>
</div>

        <div class="sidebar-footer">
            <div>Active Term: {{ $termLabel }}</div>
            @if (Route::has('logout'))
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="logout-link">Log Out</button>
                </form>
            @else
                <a href="/login" class="logout-link">Log Out</a>
            @endif
        </div>
    </aside>

    <main class="main-content">
        @if (session('success'))
            <div class="alert" role="status">{{ session('success') }}</div>
        @endif
        @if ($errors->any())
            <div class="alert alert-error" role="alert">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        @yield('content')
    </main>
</div>

@stack('scripts')
</body>
</html>