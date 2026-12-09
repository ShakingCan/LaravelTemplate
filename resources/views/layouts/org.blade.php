@php
    $org = \App\Models\Setting::forScope('org');
    $orgName = $org['org_name'] ?? 'BITS OrgS';
    $logoUrl = asset('images/BITSlogo.png') ?? null;
@endphp

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') — brand name</title>
    <link rel="stylesheet" href="{{ asset('css/org.css') }}">
    @php
    $globalDefaultTheme = (($org['theme_mode'] ?? 'light') === 'dark') ? 'dark' : 'light';
@endphp

</head>
<body>
<header class="topbar">
    <a href="{{ route('dashboard') }}" class="brand">
        
            <div class="logo-box" aria-hidden="true">
                @if (!empty($logoUrl))
                    <img src="{{ $logoUrl }}" alt="{{ $orgName }} logo">
                @else
                    &lt;/&gt;
                @endif
            </div>
            <span class="brand-name">{{ $orgName }}</span>
    </a>

      
        

    <form class="topbar-search" action="{{ route('documents.index') }}" method="GET">
        <input type="text" name="search" placeholder="Search documents..." aria-label="Search documents">
    </form>


    
    <div class="topbar-right">
        
        <div class="admin-meta">
            <div class="admin-name">{{ $currentUserProfileName }}</div>
            <div class="admin-role">{{ $currentUserRoles }}</div>
        </div>
        @php
    $navAvatar = $currentUserAvatarPath ?? (auth()->user()?->memberProfile?->avatar_path ?? null);
@endphp

@if (!empty($navAvatar))
    <img
        src="{{ asset('storage/' . $navAvatar) }}"
        alt="{{ $currentUserProfileName ?? 'Profile' }}"
        class="avatar-circle"
        style="object-fit: cover;"
    >
@else
    <div class="avatar-circle">{{ $initials }}</div>
@endif
        @if ($currentUserProfileId && Route::has('members.show'))
            <a href="{{ route('members.show', $currentUserProfileId) }}" class="btn">View Profile</a>
        @elseif (Route::has('profile.create'))
            <a href="{{ route('profile.create') }}" class="btn">Complete Profile</a>
        @endif
    </div>


</header>

<div class="app-shell">
  <aside class="sidebar">
    <div>
        <div class="nav-section-label">Operations</div>
        <ul class="nav-list">
            @if (request()->is('adviser*') || auth()->user()?->can('adviser'))
                @include('partials.adviser-nav')
            @else
                <li><a href="{{ route('dashboard') }}" @class(['nav-link', 'active' => request()->routeIs('dashboard')])>
                      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M3 10.5L12 3l9 7.5"></path>
                <path d="M5 9.5V19a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1V9.5"></path>
                <path d="M9.5 20v-6h5v6"></path>
            </svg>
                <span>Dashboard</span></a></li>

                <li><a href="{{ url('/membermodule') }}" @class(['nav-link', 'active' => request()->is('membermodule*', 'members*') || request()->routeIs('membermodule', 'members.*')])>
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path>
                <circle cx="9" cy="7" r="4"></circle>
                <path d="M22 21v-2a4 4 0 0 0-3-3.87"></path>
                <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
            </svg>
                <span>Members</span></a></li>
                @if (Route::has('events.index'))
                    <li><a href="{{ route('events.index') }}" @class(['nav-link', 'active' => request()->routeIs('events.*')])>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <rect x="3" y="4" width="18" height="17" rx="2"></rect>
                <line x1="16" y1="2" x2="16" y2="6"></line>
                <line x1="8" y1="2" x2="8" y2="6"></line>
                <line x1="3" y1="10" x2="21" y2="10"></line>
            </svg>
                    <span>Events &amp; Calendar</span></a></li>
                @endif
                <li><a href="{{ route('documents.index') }}" @class(['nav-link', 'active' => request()->routeIs('documents.*')])>
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                <polyline points="14 2 14 8 20 8"></polyline>
                <line x1="8" y1="13" x2="16" y2="13"></line>
                <line x1="8" y1="17" x2="13" y2="17"></line>
            </svg>  
                <span>Documents</span></a></li>
                <li><a href="{{ route('announcements.index') }}" @class(['nav-link', 'active' => request()->routeIs('announcements.*')])>
                     <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
    <path d="M3 11v2a1 1 0 0 0 1 1h2l11 4V6L6 10H4a1 1 0 0 0-1 1z"></path>
    <path d="M8 14.5l1 4.5h2.5l-1-4.5"></path>
    <path d="M16 6c1.4 0 2.5 2.7 2.5 6s-1.1 6-2.5 6"></path>
</svg>
                <span>Announcements</span></a></li>
                @can('manage-org')
                <li><a href="{{ route('activity-logs.index') }}" @class(['nav-link', 'active' => request()->routeIs('activity-logs.*')])>
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
    <path d="M3 12a9 9 0 1 0 3-6.7L3 8"></path>
    <path d="M3 3v5h5"></path>
    <path d="M12 7v5l3 2"></path>
</svg>
                <span>Activity Logs</span></a></li>
                    <li><a href="{{ route('reports.index') }}" @class(['nav-link', 'active' => request()->routeIs('reports.*')])>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
    <polyline points="14 2 14 8 20 8"></polyline>
    <line x1="8" y1="17" x2="8" y2="14"></line>
    <line x1="12" y1="17" x2="12" y2="12"></line>
    <line x1="16" y1="17" x2="16" y2="15"></line>
</svg>
                    <span>Reports</span></a></li>
                    
                @endcan
                <li><a href="{{ route('settings.index') }}" @class(['nav-link', 'active' => request()->routeIs('settings.*')])>
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
    <circle cx="12" cy="12" r="3"></circle>
    <path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z"></path>
</svg>
                <span>Settings</span></a></li>
            @endif
        </ul>
    </div>

    <div class="sidebar-footer">
        <div>Active Term: {{ $activeTerm }}</div>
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

</body>
</html>
