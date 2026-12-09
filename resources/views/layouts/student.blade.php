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
        .nav-link svg {
    width: 17px;
    height: 17px;
    flex-shrink: 0;
}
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
.card-link,
.btn.btn-link {
    background: transparent;
    border: none;
    box-shadow: none;
    padding: 0;
    color: #2563eb;
    font-size: 0.875rem;
    font-weight: 600;
    text-decoration: none;
    cursor: pointer;
}

.card-link:hover,
.btn.btn-link:hover {
    color: #1d4ed8;
    text-decoration: underline;
    background: transparent;
}
.btn-danger {
    background-color: #dc2626;
    border-color: #dc2626;
    color: #ffffff;
}

.btn-danger:hover {
    background-color: #b91c1c;
    border-color: #b91c1c;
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
        <a href="{{ route('student.dashboard') }}" class="nav-link {{ request()->routeIs('student.dashboard') ? 'active' : '' }}">
            <!-- Dashboard (Home) -->
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M3 10.5L12 3l9 7.5"></path>
                <path d="M5 9.5V19a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1V9.5"></path>
                <path d="M9.5 20v-6h5v6"></path>
            </svg>
            <span>Dashboard</span>
        </a>
    </li>

     <li>
        <a href="{{ route('student.membermodule') }}" class="nav-link {{ request()->routeIs('student.membermodule*') ? 'active' : '' }}">
            <!-- Members (Users) -->
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path>
                <circle cx="9" cy="7" r="4"></circle>
                <path d="M22 21v-2a4 4 0 0 0-3-3.87"></path>
                <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
            </svg>
            <span>Members</span>
        </a>
    </li>

        <li>
        <a href="{{ route('student.events') }}" class="nav-link {{ request()->routeIs('student.events*') ? 'active' : '' }}">
            <!-- Events & Calendar -->
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <rect x="3" y="4" width="18" height="17" rx="2"></rect>
                <line x1="16" y1="2" x2="16" y2="6"></line>
                <line x1="8" y1="2" x2="8" y2="6"></line>
                <line x1="3" y1="10" x2="21" y2="10"></line>
            </svg>
            <span>Events &amp; Calendar</span>
        </a>
    </li>

       <li>
        <a href="{{ route('student.announcements') }}" class="nav-link {{ request()->routeIs('student.announcements*') ? 'active' : '' }}">
            <!-- Announcements (Megaphone) -->
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
    <path d="M3 11v2a1 1 0 0 0 1 1h2l11 4V6L6 10H4a1 1 0 0 0-1 1z"></path>
    <path d="M8 14.5l1 4.5h2.5l-1-4.5"></path>
    <path d="M16 6c1.4 0 2.5 2.7 2.5 6s-1.1 6-2.5 6"></path>
</svg>
            <span>Announcements</span>
        </a>
    </li>

        <li>
        <a href="{{ route('student.documents') }}" class="nav-link {{ request()->routeIs('student.documents*') ? 'active' : '' }}">
            <!-- Documents (File) -->
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                <polyline points="14 2 14 8 20 8"></polyline>
                <line x1="8" y1="13" x2="16" y2="13"></line>
                <line x1="8" y1="17" x2="13" y2="17"></line>
            </svg>
            <span>Documents</span>
        </a>
    </li>
    </ul>

    <div class="nav-section-label">Account</div>
    <ul class="nav-list">
        @if (Route::has('student.student-member-profile'))
           <li>
        <a href="{{ route('student.student-member-profile') }}" class="nav-link {{ request()->routeIs('student.student-member-profile*') ? 'active' : '' }}">
            <!-- My Profile (User) -->
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                <circle cx="12" cy="7" r="4"></circle>
            </svg>
            <span>My Profile</span>
        </a>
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