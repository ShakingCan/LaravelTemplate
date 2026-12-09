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
    <title>Events &amp; Calendar — SITE Org</title>
    <style>
        /* =====================================================================
           [COMMENT 1: GLOBAL RESET & BASE THEME TOKENS]
           Matches #f4f6f9 background, #2563eb primary accent, and Arial font.
           ===================================================================== */
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: Arial, Helvetica, sans-serif;
        }

        body {
            background-color: #f4f6f9;
            color: #1f2937;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* =====================================================================
           [COMMENT 2: TOP GLOBAL HEADER BAR]
           Matches member directory topbar height, brand badge, and right slot.
           ===================================================================== */
        .topbar {
            height: 64px;
            background-color: #ffffff;
            border-bottom: 1px solid #e5e7eb;
            padding: 0 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            position: sticky;
            top: 0;
            z-index: 20;
            background: linear-gradient(180deg, #ffffff 0%, #ffffff 60%, #eff6ff 100%);
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
            color: #111827;
            flex-shrink: 0;
        }

             .logo-box {
    width: 40px;
    height: 40px;
    background-color: #2563eb;
    color: #ffffff;
    font-weight: bold;
    font-size: 18px;
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
    flex-shrink: 0;
}

            .logo-box img {
    width: 100%;
    height: 100%;
    object-fit: cover;
  
    display: block;
}

        .brand-name {
            font-size: 18px;
            font-weight: 700;
            letter-spacing: 0.4px;
        }

        .topbar-search {
            flex: 1;
            max-width: 520px;
        }

        .topbar-search input {
            width: 100%;
            padding: 8px 14px;
            background-color: #f4f6f9;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            font-size: 13px;
            color: #1f2937;
        }

        .topbar-search input:focus {
            outline: none;
            border-color: #2563eb;
            background-color: #ffffff;
        }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: 14px;
            flex-shrink: 0;
        }

        .admin-meta {
            text-align: right;
            line-height: 1.25;
        }

        .admin-name {
            font-size: 13px;
            font-weight: 700;
            color: #111827;
        }

        .admin-role {
            font-size: 11px;
            color: #6b7280;
        }

        .avatar-circle {
            width: 34px;
            height: 34px;
            border-radius: 999px;
            background-color: #eff6ff;
            color: #2563eb;
            border: 1px solid #bfdbfe;
            font-size: 12px;
            font-weight: 700;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* =====================================================================
           [COMMENT 3: APP SHELL & LEFT SIDEBAR NAVIGATION]
           ===================================================================== */
        .app-shell {
            display: flex;
            flex: 1;
            min-height: calc(100vh - 64px);
        }

    /*    .sidebar {
            width: 230px;
            background-color: #ffffff;
            border-right: 1px solid #e5e7eb;
            padding: 20px 14px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            flex-shrink: 0;
        }

        .nav-section-label {
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.6px;
            color: #9ca3af;
            padding: 0 10px;
            margin-bottom: 8px;
        }

        .nav-list {
            list-style: none;
            display: flex;
            flex-direction: column;
            gap: 4px;
            margin-bottom: 20px;
        }

        .nav-link {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 9px 12px;
            border-radius: 8px;
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            color: #4b5563;
        }

        .nav-link:hover {
            background-color: #f4f6f9;
            color: #111827;
        }

        .nav-link.active {
            background-color: #eff6ff;
            color: #2563eb;
            font-weight: 700;
        }
            */
                .sidebar { width: 230px; background: #fff; border-right: 1px solid #e5e7eb; padding-top: 20px; display: flex; flex-direction: column; justify-content: space-between; flex-shrink: 0;position: sticky; top: 64px; height: calc(100vh - 64px); }
.nav-section-label { font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: .6px; color: #9ca3af; padding: 0 10px; margin-bottom: 8px; }
.nav-list { list-style: none; display: flex; flex-direction: column; gap: 4px; margin-bottom: 20px; }
.nav-link { display: flex; align-items: center; gap: 10px; padding: 9px 12px; text-decoration: none; font-size: 14px; font-weight: 500; color: #4b5563; }
.nav-link:hover { background: #f4f6f9; color: #111827; }
.nav-link.active { background: #eff6ff; color: #2563eb; font-weight: 700; }

        .sidebar-footer {
            border-top: 1px solid #e5e7eb;
            padding-top: 14px;
            display: flex;
            flex-direction: column;
            gap: 10px;
            font-size: 12px;
            color: #6b7280;
        }

        .logout-link {
            color: #dc2626;
            text-decoration: none;
            font-weight: 600;
            font-size: 14px;
        }

        /* =====================================================================
           [COMMENT 4: MAIN WORKSPACE, HEADER & KPI CARDS]
           ===================================================================== */
        .main-content {
            flex: 1;
            padding: 28px 32px;
            max-width: 100%;
            overflow-x: auto;
            background: linear-gradient(180deg, #eff6ff 0%, #e0edff 52%, #dbeafe 100%);
        }

        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            flex-wrap: wrap;
            gap: 16px;
            margin-bottom: 22px;
        }

        .term-pill {
            display: inline-block;
            font-size: 11px;
            font-weight: 700;
            color: #2563eb;
            background-color: #eff6ff;
            padding: 4px 10px;
            border-radius: 999px;
            margin-bottom: 8px;
        }

        .page-title {
            font-size: 26px;
            font-weight: 700;
            color: #111827;
            margin-bottom: 4px;
        }

        .page-subtitle {
            font-size: 14px;
            color: #6b7280;
        }

        .header-actions {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 9px 14px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            border: 1px solid #d1d5db;
            background-color: #ffffff;
            color: #374151;
        }

        .btn:hover {
            background-color: #f9fafb;
        }

        .btn.active-view {
            border-color: #2563eb;
            color: #2563eb;
            background-color: #eff6ff;
        }

        .btn-primary {
            background-color: #2563eb;
            border-color: #2563eb;
            color: #ffffff;
        }

        .btn-primary:hover {
            background-color: #1d4ed8;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(180px, 1fr));
            gap: 16px;
            margin-bottom: 20px;
        }

        .stat-card {
            background-color: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            padding: 18px 20px;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.03);
        }

        .stat-label {
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #6b7280;
            margin-bottom: 10px;
        }

        .stat-value-row {
            display: flex;
            align-items: baseline;
            gap: 8px;
        }

        .stat-number {
            font-size: 28px;
            font-weight: 700;
            color: #111827;
        }

        .stat-note {
            font-size: 12px;
            font-weight: 600;
            color: #6b7280;
        }

        /* =====================================================================
           [COMMENT 5: FILTER TOOLBAR & SEGMENT CHIPS]
           ===================================================================== */
        .filter-card {
            background-color: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            padding: 16px 18px;
            margin-bottom: 20px;
            display: flex;
            flex-direction: column;
            gap: 14px;
        }

        .filter-row {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
        }

        .filter-search {
            flex: 1;
            min-width: 240px;
            padding: 9px 12px;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            font-size: 13px;
            color: #1f2937;
        }

        .filter-search:focus {
            outline: none;
            border-color: #2563eb;
        }

        .chip-row {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
        }

        .chip {
            padding: 5px 12px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 600;
            border: 1px solid #e5e7eb;
            background-color: #f4f6f9;
            color: #374151;
            text-decoration: none;
        }

        .chip.active {
            background-color: #2563eb;
            border-color: #2563eb;
            color: #ffffff;
        }

        /* =====================================================================
           [COMMENT 6: FEATURED EVENT BANNER, EVENT CARDS & CALENDAR GRID]
           ===================================================================== */
        .featured-card {
            background-color: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.03);
            display: grid;
            grid-template-columns: 1.6fr 1fr;
            gap: 20px;
        }

        .status-pill {
            display: inline-block;
            font-size: 11px;
            font-weight: 700;
            color: #2563eb;
            background-color: #eff6ff;
            padding: 4px 10px;
            border-radius: 999px;
            margin-bottom: 10px;
        }

        .featured-title {
            font-size: 20px;
            font-weight: 700;
            color: #111827;
            margin-bottom: 8px;
        }

        .featured-desc {
            font-size: 13px;
            color: #4b5563;
            line-height: 1.5;
            margin-bottom: 14px;
        }

        .meta-list {
            display: flex;
            flex-direction: column;
            gap: 6px;
            font-size: 13px;
            color: #374151;
        }

        .featured-side {
            background-color: #f9fafb;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            padding: 16px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            gap: 14px;
        }

        .events-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(260px, 1fr));
            gap: 16px;
        }

        .event-card {
            background-color: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            padding: 18px;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.03);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            gap: 12px;
        }

        .event-title {
            font-size: 16px;
            font-weight: 700;
            color: #111827;
            margin-bottom: 6px;
        }

        .event-desc {
            font-size: 13px;
            color: #6b7280;
            line-height: 1.45;
        }

        .calendar-card {
            background-color: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            padding: 18px;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.03);
        }

        .calendar-grid {
            display: grid;
            grid-template-columns: repeat(7, minmax(110px, 1fr));
            gap: 8px;
        }

        .calendar-day {
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            min-height: 105px;
            padding: 8px;
            background-color: #f9fafb;
            font-size: 12px;
        }

        .calendar-day-num {
            font-weight: 700;
            color: #111827;
            margin-bottom: 6px;
        }

        .calendar-event-item {
            background-color: #eff6ff;
            color: #1d4ed8;
            border-radius: 6px;
            padding: 4px 6px;
            font-size: 11px;
            font-weight: 600;
            margin-top: 4px;
            word-break: break-word;
        }

        .empty-state {
            background-color: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            text-align: center;
            padding: 44px 20px;
            color: #6b7280;
            font-size: 14px;
        }

        @media (max-width: 1024px) {
            .stats-grid {
                grid-template-columns: repeat(2, minmax(160px, 1fr));
            }
            .events-grid,
            .featured-card {
                grid-template-columns: 1fr;
            }
        }
                .nav-link svg {
    width: 17px;
    height: 17px;
    flex-shrink: 0;
}
    </style>
</head>
<body>

    <!-- =====================================================================
         [COMMENT 7: TOP NAVBAR MARKUP]
         ===================================================================== -->
    <header class="topbar">
        <a href="/dashboard" class="brand">
           <div class="logo-box" aria-hidden="true">
                @if (!empty($logoUrl))
                    <img src="{{ $logoUrl }}" alt="{{ $orgName }} logo">
                @else
                    &lt;/&gt;
                @endif
            </div>
            <span class="brand-name">{{ $orgName }}</span>
        </a>

        <div class="topbar-search">
            <form method="GET" action="{{ route('events.index') }}">
                <input type="hidden" name="filter" value="{{ $filter }}">
                <input type="hidden" name="view" value="{{ $view }}">
                <input type="text" name="q" value="{{ $search }}" placeholder="Search events, venues, or categories..." aria-label="Global search">
            </form>
        </div>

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
            @if ($currentUserProfileId)
                <a href="{{ route('members.show', $currentUserProfileId) }}" class="btn">View Profile</a>
            @else
                <a href="{{ route('profile.create') }}" class="btn">Complete Profile</a>
            @endif
        </div>
    </header>

    <div class="app-shell">
        <!-- =================================================================
             [COMMENT 8: LEFT SIDEBAR MARKUP]
             ================================================================= -->
        <aside class="sidebar">
            <div>
                <div class="nav-section-label">Operations</div>
               <ul class="nav-list">
                    <li><a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M3 10.5L12 3l9 7.5"></path>
                <path d="M5 9.5V19a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1V9.5"></path>
                <path d="M9.5 20v-6h5v6"></path>
            </svg>
                <span>Dashboard</span></a></li>

                    <li><a href="{{ route('membermodule') }}" @class(['nav-link', 'active' => request()->routeIs('membermodule', 'members.*')])> <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path>
                <circle cx="9" cy="7" r="4"></circle>
                <path d="M22 21v-2a4 4 0 0 0-3-3.87"></path>
                <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
            </svg>
                <span>Members</span></a></li>

                  <li>
    <a
        href="{{ route('events.index') }}"
        @class(['nav-link', 'active' => request()->routeIs('events.*') || request()->is('events', 'events/*')])
    >
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <rect x="3" y="4" width="18" height="17" rx="2"></rect>
            <line x1="16" y1="2" x2="16" y2="6"></line>
            <line x1="8" y1="2" x2="8" y2="6"></line>
            <line x1="3" y1="10" x2="21" y2="10"></line>
        </svg>
        <span>Events &amp; Calendar</span>
    </a>
</li>

                   <li><a href="{{ route('documents.index') }}" class="nav-link {{ request()->routeIs('documents.*') ? 'active' : '' }}"> <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                <polyline points="14 2 14 8 20 8"></polyline>
                <line x1="8" y1="13" x2="16" y2="13"></line>
                <line x1="8" y1="17" x2="13" y2="17"></line>
            </svg>  
                <span>Documents</span></a></li>

                    <li><a href="{{ route('announcements.index') }}" class="nav-link {{ request()->routeIs('announcements.*') ? 'active' : '' }}"> <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
    <path d="M3 11v2a1 1 0 0 0 1 1h2l11 4V6L6 10H4a1 1 0 0 0-1 1z"></path>
    <path d="M8 14.5l1 4.5h2.5l-1-4.5"></path>
    <path d="M16 6c1.4 0 2.5 2.7 2.5 6s-1.1 6-2.5 6"></path>
</svg>
                <span>Announcements</span></a></li>

                    <li><a href="{{ route('activity-logs.index') }}" @class(['nav-link', 'active' => request()->routeIs('activity-logs.*')])><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
    <path d="M3 12a9 9 0 1 0 3-6.7L3 8"></path>
    <path d="M3 3v5h5"></path>
    <path d="M12 7v5l3 2"></path>
</svg>
                <span>Activity Logs</span></a></li>

                    <li><a href="{{ route('reports.index') }}" class="nav-link {{ request()->routeIs('reports.*') ? 'active' : '' }}">  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
    <polyline points="14 2 14 8 20 8"></polyline>
    <line x1="8" y1="17" x2="8" y2="14"></line>
    <line x1="12" y1="17" x2="12" y2="12"></line>
    <line x1="16" y1="17" x2="16" y2="15"></line>
</svg>
                    <span>Reports</span></a></li>

                    <li><a href="{{ route('settings.index') }}" class="nav-link {{ request()->routeIs('settings.*') ? 'active' : '' }}"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
    <circle cx="12" cy="12" r="3"></circle>
    <path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z"></path>
</svg>
                <span>Settings</span></a></li>

             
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

        <!-- =================================================================
             [COMMENT 9: MAIN WORKSPACE CONTENT]
             ================================================================= -->
        <main class="main-content">

            <div class="page-header">
                <div>
                    <span class="term-pill">ORGANIZATION SCHEDULE</span>
                    <h1 class="page-title">Activities &amp; Events Management</h1>
                    <p class="page-subtitle">Orchestrate workshops, hackathons, general assemblies, and organization events.</p>
                </div>

                <div class="header-actions">
                    <a href="{{ route('events.index', array_merge(request()->query(), ['view' => 'list'])) }}"
                       class="btn {{ $view !== 'calendar' ? 'active-view' : '' }}">List View</a>
                    <a href="{{ route('events.index', array_merge(request()->query(), ['view' => 'calendar'])) }}"
                       class="btn {{ $view === 'calendar' ? 'active-view' : '' }}">Calendar Grid</a>
                    <a href="{{ route('events.create') }}" class="btn btn-primary">+ Create New Event</a>
                </div>
            </div>

            <section class="stats-grid" aria-label="Events summary">
                <div class="stat-card">
                    <div class="stat-label">Total Events</div>
                    <div class="stat-value-row">
                        <span class="stat-number">{{ $stats['total'] }}</span>
                        <span class="stat-note">Scheduled</span>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-label">Upcoming &amp; Active</div>
                    <div class="stat-value-row">
                        <span class="stat-number">{{ $stats['upcoming'] }}</span>
                        <span class="stat-note">Live / Soon</span>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-label">Total Participants</div>
                    <div class="stat-value-row">
                        <span class="stat-number">{{ $stats['participants'] }}</span>
                        <span class="stat-note">Registered</span>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-label">Draft Proposals</div>
                    <div class="stat-value-row">
                        <span class="stat-number">{{ $stats['drafts'] }}</span>
                        <span class="stat-note">Pending</span>
                    </div>
                </div>
            </section>

            <section class="filter-card" aria-label="Event filters">
                <form method="GET" action="{{ route('events.index') }}">
                    <input type="hidden" name="filter" value="{{ $filter }}">
                    <input type="hidden" name="view" value="{{ $view }}">
                    <div class="filter-row">
                        <input type="text"
                               name="q"
                               value="{{ $search }}"
                               class="filter-search"
                               placeholder="Filter by title, venue, category, or event code...">
                        <button type="submit" class="btn btn-primary">Search</button>
                    </div>
                </form>

                <div class="chip-row">
                    <a href="{{ route('events.index', ['filter' => 'all', 'view' => $view, 'q' => $search]) }}"
                       class="chip {{ $filter === 'all' ? 'active' : '' }}">All Events</a>
                    <a href="{{ route('events.index', ['filter' => 'upcoming', 'view' => $view, 'q' => $search]) }}"
                       class="chip {{ $filter === 'upcoming' ? 'active' : '' }}">Upcoming &amp; Active</a>
                    <a href="{{ route('events.index', ['filter' => 'completed', 'view' => $view, 'q' => $search]) }}"
                       class="chip {{ $filter === 'completed' ? 'active' : '' }}">Completed</a>
                    <a href="{{ route('events.index', ['filter' => 'draft', 'view' => $view, 'q' => $search]) }}"
                       class="chip {{ $filter === 'draft' ? 'active' : '' }}">Draft Proposals</a>
                </div>
            </section>

            @if ($featuredEvent)
                <section class="featured-card" aria-label="Featured event">
                    <div>
                        <span class="status-pill">{{ strtoupper($featuredEvent->status) }} &bull; {{ $featuredEvent->category }}</span>
                        <h2 class="featured-title">{{ $featuredEvent->title }}</h2>
                        <p class="featured-desc">{{ $featuredEvent->description ?? 'No event summary provided yet.' }}</p>
                        <div class="meta-list">
                            <div><strong>Schedule:</strong> {{ optional($featuredEvent->starts_at)->format('M d, Y · g:i A') ?? 'TBA' }}</div>
                            <div><strong>Venue:</strong> {{ $featuredEvent->venue ?? 'TBA' }}</div>
                            <div><strong>Registration:</strong> {{ $featuredEvent->registered_count }} / {{ $featuredEvent->capacity }} attendees</div>
                                                   <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 8px; padding-top: 10px; border-top: 1px solid #f3f4f6;">
    <span style="font-size: 11px; font-weight: 700; color: #6b7280;">{{ $featuredEvent->code ?? 'EVT-' . $featuredEvent->id }}</span>
    <a href="{{ route('events.edit', $featuredEvent) }}" class="btn">Edit Event</a>
</div>
                        </div>
                    </div>

                    <div class="featured-side">
                        <div>
                            <div class="stat-label" style="margin-bottom: 4px;">Event Code</div>
                            <div style="font-size: 14px; font-weight: 700; color: #111827;">
                                {{ $featuredEvent->code ?? 'EVT-' . $featuredEvent->id }}
                            </div>
                        </div>
                        <div>
                            <div style="font-size: 13px; font-weight: 700; color: #111827;">
                                {{ $featuredEvent->organizer_name ?? 'SITE Org Committee' }}
                            </div>
                            <div style="font-size: 12px; color: #6b7280;">
                                {{ $featuredEvent->organizer_role ?? 'Event Coordinator' }}
                            </div>
                        </div>
                    </div>
                </section>
            @endif

            @if ($view === 'calendar')
                @php
                    $startOfMonth = now()->startOfMonth();
                    $daysInMonth  = now()->daysInMonth;
                    $eventsByDay  = $events->groupBy(fn ($e) => optional($e->starts_at)->format('Y-m-d'));
                @endphp
                <section class="calendar-card" aria-label="Monthly events calendar">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 14px;">
                        <h2 style="font-size: 16px; font-weight: 700; color: #111827;">{{ now()->format('F Y') }}</h2>
                        <span style="font-size: 12px; color: #6b7280;">Showing events matching current filters</span>
                    </div>
                    <div class="calendar-grid">
                        @for ($day = 1; $day <= $daysInMonth; $day++)
                            @php $dateKey = $startOfMonth->copy()->day($day)->format('Y-m-d'); @endphp
                            <div class="calendar-day">
                                <div class="calendar-day-num">{{ $day }}</div>
                                @foreach ($eventsByDay->get($dateKey, collect()) as $dayEvent)
                                    <div class="calendar-event-item">{{ $dayEvent->title }}</div>
                                @endforeach
                            </div>
                        @endfor
                    </div>
                </section>
            @else
                <section class="events-grid" aria-label="Events list">
                    @forelse ($events as $event)
                    
                        <article class="event-card">
                            <div>
                                
                                <span class="status-pill">{{ ucfirst($event->status) }} &bull; {{ $event->category }}</span>
                                <h3 class="event-title">{{ $event->title }}</h3>
                                <p class="event-desc">{{ \Illuminate\Support\Str::limit($event->description, 115) }}</p>
                            </div>
                            <div class="meta-list">
                                <div><strong>Date:</strong> {{ optional($event->starts_at)->format('M d, Y · g:i A') ?? 'TBA' }}</div>
                                <div><strong>Venue:</strong> {{ $event->venue ?? 'TBA' }}</div>
                                <div><strong>Capacity:</strong> {{ $event->registered_count }} / {{ $event->capacity }}</div>
                            </div>
                            <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 8px; padding-top: 10px; border-top: 1px solid #f3f4f6;">
    <span style="font-size: 11px; font-weight: 700; color: #6b7280;">{{ $event->code ?? 'EVT-' . $event->id }}</span>
    <a href="{{ route('events.edit', $event) }}" class="btn">Edit Event</a>
</div>
                        </article>
                    @empty
                        <div class="empty-state" style="grid-column: 1 / -1;">
                            No events found matching your current filter.
                        </div>
                    @endforelse
                </section>
            @endif

        </main>
    </div>

</body>
</html>