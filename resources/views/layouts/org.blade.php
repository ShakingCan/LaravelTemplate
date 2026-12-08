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
                <li><a href="{{ route('dashboard') }}" @class(['nav-link', 'active' => request()->routeIs('dashboard')])>Dashboard</a></li>
                <li><a href="{{ url('/membermodule') }}" @class(['nav-link', 'active' => request()->is('membermodule*', 'members*') || request()->routeIs('membermodule', 'members.*')])>Members</a></li>
                @if (Route::has('events.index'))
                    <li><a href="{{ route('events.index') }}" @class(['nav-link', 'active' => request()->routeIs('events.*')])>Events &amp; Calendar</a></li>
                @endif
                <li><a href="{{ route('documents.index') }}" @class(['nav-link', 'active' => request()->routeIs('documents.*')])>Documents</a></li>
                <li><a href="{{ route('announcements.index') }}" @class(['nav-link', 'active' => request()->routeIs('announcements.*')])>Announcements</a></li>
                @can('manage-org')
                <li><a href="{{ route('activity-logs.index') }}" @class(['nav-link', 'active' => request()->routeIs('activity-logs.*')])>Activity Logs</a></li>
                    <li><a href="{{ route('reports.index') }}" @class(['nav-link', 'active' => request()->routeIs('reports.*')])>Reports</a></li>
                    
                @endcan
                <li><a href="{{ route('settings.index') }}" @class(['nav-link', 'active' => request()->routeIs('settings.*')])>Settings</a></li>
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
