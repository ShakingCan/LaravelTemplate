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
    <title>Member Directory &amp; Roster — SITE Org</title>
    <style>
        /* =====================================================================
           [COMMENT 1: GLOBAL RESET & BASE THEME TOKENS]
           Matches your existing #f4f6f9 background, #2563eb primary accent,
           and Arial font family.
           ===================================================================== */
      /* Fix typo in [COMMENT 1] */
*, *::before, *::after {
    box-sizing: border-box;
    margin: 0;
    padding: 0;
    font-family: Arial, Helvetica, sans-serif;
}

/* Add inside [COMMENT 9] after td { ... } */
.member-cell {
    display: flex;
    align-items: center;
    gap: 10px;
}

.member-avatar {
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
    flex-shrink: 0;
    overflow: hidden;
}

.member-avatar img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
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
           Holds the brand logo/link on the left, global search in the center,
           and notification / current admin profile on the right.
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
            gap: 16px;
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
           [COMMENT 3: APP SHELL (LEFT SIDEBAR + MAIN CONTENT WORKSPACE)]
           Splits the viewport into a fixed-width sidebar on the left and a
           scrollable main workspace on the right.
           ===================================================================== */
        .app-shell {
            display: flex;
            flex: 1;
            min-height: calc(100vh - 64px);
        }

        /* =====================================================================
           [COMMENT 4: LEFT SIDEBAR NAVIGATION]
           Contains section labels, module links (with "Members" active),
           active term indicator, and logout action.
           ===================================================================== */
 /*       .sidebar {
            width: 230px;
            background-color: #ffffff;
            border-right: 1px solid #e5e7eb;
            padding: 20px 0;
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
            padding: 0 ;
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
            padding: 9px ;
           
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
           [COMMENT 5: MAIN WORKSPACE AREA]
           Holds the page header, KPI summary cards, filter/search toolbar,
           roster table container, and pagination bar.
           ===================================================================== */
        .main-content {
            flex: 1;
            padding: 28px 32px;
            max-width: 100%;
            overflow-x: auto;
            background: linear-gradient(180deg, #eff6ff 0%, #e0edff 52%, #dbeafe 100%);
        }

        /* =====================================================================
           [COMMENT 6: PAGE HEADER & PRIMARY ACTION BUTTONS]
           Title, subtitle, and top-right actions (Batch Actions, Export, Add).
           ===================================================================== */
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

        .btn-primary {
            background-color: #2563eb;
            border-color: #2563eb;
            color: #ffffff;
        }

        .btn-primary:hover {
            background-color: #1d4ed8;
        }

        /* =====================================================================
           [COMMENT 7: KPI SUMMARY STAT CARDS]
           Four-column grid for high-level roster metrics.
           ===================================================================== */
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
           [COMMENT 8: FILTER BAR & SEGMENT PILLS]
           Search input, dropdown filters, and quick category/program chips.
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
        }

        .filter-select {
            padding: 9px 12px;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            font-size: 13px;
            background-color: #ffffff;
            color: #374151;
            min-width: 170px;
        }

        .filter-search:focus,
        .filter-select:focus {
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
            cursor: pointer;
        }

        .chip.active {
            background-color: #2563eb;
            border-color: #2563eb;
            color: #ffffff;
        }

        /* =====================================================================
           [COMMENT 9: MEMBER DIRECTORY TABLE & PAGINATION]
        
           ===================================================================== */
        .table-card {
            background-color: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.03);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
        }

        thead {
            background-color: #f9fafb;
            border-bottom: 1px solid #e5e7eb;
        }

        th {
            padding: 12px 16px;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #6b7280;
            white-space: nowrap;
        }

        td {
            padding: 14px 16px;
            border-bottom: 1px solid #f3f4f6;
            font-size: 13px;
            color: #374151;
            vertical-align: middle;
        }

        .empty-state {
            text-align: center;
            padding: 44px 20px;
            color: #6b7280;
            font-size: 14px;
        }

        .pagination-bar {
            padding: 12px 18px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            font-size: 12px;
            color: #6b7280;
            background-color: #ffffff;
        }

        .page-buttons {
            display: flex;
            gap: 6px;
        }

        .page-btn {
            padding: 5px 10px;
            border: 1px solid #d1d5db;
            border-radius: 6px;
            background-color: #ffffff;
            color: #374151;
            font-size: 12px;
            cursor: pointer;
        }

        .page-btn.active {
            background-color: #2563eb;
            border-color: #2563eb;
            color: #ffffff;
            font-weight: 700;
        }
  .header-right-stack {
    display: flex;
    flex-direction: column;
    align-items: flex-end;
    gap: 10px;
}

.batch-bar {
    display: none;
    align-items: center;
    justify-content: flex-end;
    flex-wrap: wrap;
    gap: 10px;
    background-color: #eff6ff;
    border: 1px solid #bfdbfe;
    border-radius: 10px;
    padding: 10px 14px;
    margin-bottom: 0;
}

.batch-bar.visible {
    display: flex;
}

.batch-count-label {
    font-size: 13px;
    font-weight: 700;
    color: #1e40af;
    margin-right: 4px;
}

.batch-status-banner {
    background-color: #ecfdf5;
    border: 1px solid #a7f3d0;
    color: #065f46;
    padding: 10px 14px;
    border-radius: 8px;
    font-size: 13px;
    font-weight: 600;
}

.batch-controls {
    display: flex;
    align-items: center;
    gap: 8px;
    flex-wrap: wrap;
}

.btn-danger {
    background-color: #dc2626;
    border-color: #dc2626;
    color: #ffffff;
}

.btn-danger:hover {
    background-color: #b91c1c;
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
         [COMMENT 10: TOP NAVBAR MARKUP]
         Brand logo linking to /index, search input, and admin account slot.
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
            <input type="text" placeholder="Search members, records, or roles..." aria-label="Global search">
        </div>

        <div class="topbar-right">
            <!-- <a href = "{{ route('members.show', $currentUserProfileId) }}" style = "display: none;"></a> -->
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
             [COMMENT 11: LEFT SIDEBAR MARKUP]
             Navigation links for your org modules; swap hrefs to match routes.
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

                    <li><a href="{{ route('events.index') }}"class="nav-link" {{ request()->routeIs('events.*') ? 'active' : '' }}> <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <rect x="3" y="4" width="18" height="17" rx="2"></rect>
                <line x1="16" y1="2" x2="16" y2="6"></line>
                <line x1="8" y1="2" x2="8" y2="6"></line>
                <line x1="3" y1="10" x2="21" y2="10"></line>
            </svg>
                    <span>Events &amp; Calendar</span></a></li>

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
             [COMMENT 12: MAIN CONTENT WORKSPACE MARKUP]
             Header, 4 stat cards, filter controls, and empty roster table.
             ================================================================= -->
        <main class="main-content">

     <!-- [COMMENT 13: PAGE TITLE & ACTION BUTTONS] -->
<div class="page-header">
    <div>
        <span class="term-pill">ORGANIZATION ROSTER</span>
        <h1 class="page-title">Member Directory &amp; Roster</h1>
        <p class="page-subtitle">Manage member profiles, roles, program info, and verification status.</p>
    </div>

        <div class="header-right-stack">
            <div class="header-actions">
                
                <button type="button" class="btn" id="toggleBatchBtn">Batch Actions</button>
                
                <a href="{{ route('members.admin.create') }}" class="btn btn-primary">+ Add Member</a>
            </div>

            @if (session('status'))
                <div class="batch-status-banner">
                    {{ session('status') }}
                </div>
            @endif

            <form id="batchForm" action="{{ route('members.batch') }}" method="POST" class="batch-bar">
                @csrf
                <div id="batchHiddenInputs"></div>

                <div class="batch-count-label">
                    <span id="selectedCount">0</span> member(s) selected
                </div>

                <div class="batch-controls">
                    <select name="action" id="batchActionSelect" class="filter-select" required>
                        
                        <option value="verify">Mark Email as Verified</option>
                        <option value="change_role">Assign Role</option>
                        <option value="delete">Delete Selected</option>
                        <option value="reset_password">Reset Password</option>
                    </select>

                    <select name="target_role" id="batchRoleSelect" class="filter-select" style="display:none;">
                        <option value="Student">Student</option>
                        <option value="Adviser">Adviser</option>
                        <option value="Secretary">Secretary</option>
                    </select>

                    <button type="submit" id="batchSubmitBtn" class="btn btn-primary">Apply</button>
                    <button type="button" id="clearSelectionBtn" class="btn">Clear</button>
                </div>
            </form>
        </div>
    </div>

            <!-- [COMMENT 14: KPI METRIC CARDS] -->
            <!-- Replace placeholder dashes/numbers with controller variables later -->
            <section class="stats-grid" aria-label="Roster summary">
                <div class="stat-card">
                    <div class="stat-label">Total Members</div>
                    <div class="stat-value-row">
                        <span class="stat-number">{{ $totalMembers }}</span>
                        <span class="stat-note">Total</span>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-label">Verified Members</div>
                    <div class="stat-value-row">
                        <span class="stat-number">{{ $totalVerifiedMembers }}</span>
                        <span class="stat-note">Cleared</span>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-label">Pending Verification</div>
                    <div class="stat-value-row">
                        <span class="stat-number">{{ $totalunverifiedMembers }}</span>
                        <span class="stat-note">Review</span>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-label">Officers &amp; Leads</div>
                    <div class="stat-value-row">
                        <span class="stat-number">{{ $totalHigherUps }}</span>
                        <span class="stat-note">Assigned</span>
                    </div>
                </div>
            </section>

            <!-- [COMMENT 15: SEARCH, DROPDOWN FILTERS & QUICK CHIPS] -->
           <section class="filter-card" aria-label="Member filters">
    <form action="{{ url('/membermodule') }}" method="GET">
        <div class="filter-row">

            <input
                type="text"
                name="search"
                class="filter-search"
                placeholder="Search by name, student ID, program, or email..."
                value="{{ $searchQuery }}"
            >

            <button type="submit" class="btn btn-primary">Search</button>

            <select class="filter-select" aria-label="Filter by unit or role">
                <option value="">Role / Unit: All</option>
            </select>

        </div>
    </form>

    <div class="chip-row">
    <button type="button" id="allMembers" class="chip active">All Members</button>
    <button type="button" id="officers" class="chip">Officers</button>
    <button type="button" id="treasurer" class="chip">Treasurer</button>
    <button type="button" id="members" class="chip">Members</button>
    <script>
document.addEventListener('DOMContentLoaded', () => {
    const chips = document.querySelectorAll('.chip-row .chip');
    const searchInput = document.getElementById('searchInput'); // change to your actual search input ID if different
    const rows = Array.from(document.querySelectorAll('section.table-card tbody tr'))
        .filter(row => !row.querySelector('.empty-state'));

    let activeRoleFilter = 'all';

    // Map button IDs to role matching logic
    const roleMatchers = {
        allMembers: () => true,
        officers: (role) => role.includes('officer') || role.includes('committee head') || role.includes('secretary'),
        treasurer: (role) => role.includes('treasurer'),
        members: (role) => role === 'member' || role.includes('member'),
    };

    function applyFilters() {
        const query = searchInput ? searchInput.value.trim().toLowerCase() : '';
        let visibleCount = 0;

        rows.forEach(row => {
            const role = (row.dataset.role || 'member').toLowerCase();
            const text = row.textContent.toLowerCase();

            const matchesChip = roleMatchers[activeRoleFilter]
                ? roleMatchers[activeRoleFilter](role)
                : true;
            const matchesSearch = !query || text.includes(query);

            const show = matchesChip && matchesSearch;
            row.style.display = show ? '' : 'none';
            if (show) visibleCount++;
        });

        const countLabel = document.querySelector('.pagination-bar span');
        if (countLabel) {
            countLabel.textContent = `Showing ${visibleCount} results`;
        }
    }

    chips.forEach(chip => {
        chip.addEventListener('click', () => {
            chips.forEach(c => c.classList.remove('active'));
            chip.classList.add('active');
            activeRoleFilter = chip.id;
            applyFilters();
        });
    });

    if (searchInput) {
        searchInput.addEventListener('input', applyFilters);
    }
});
</script>
</div>
</section>

            <!-- [COMMENT 16: ROSTER TABLE & PAGINATION] -->
<section class="table-card" aria-label="Members table">
    <table>
        <thead>
            <tr>
                <th style="width: 36px;"><input type="checkbox" id="selectAllCheckbox" aria-label="Select all members"></th>
                <th>Member Details</th>
                <th>Student ID</th>
                <th>Program &amp; Section</th>
                <th>Position / Role</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
       <tbody>
   @forelse ($profiles as $profile)
    <tr data-role="{{ strtolower($profile->roles ?? 'member') }}">
       <td><input type="checkbox" class="member-checkbox" value="{{ $profile->id }}" aria-label="Select member"></td>
        <td>
    @php
        $memberName = $profile->user->name ?? 'Unknown User';
        $rowInitials = collect(explode(' ', trim($memberName)))
            ->filter()
            ->map(fn ($part) => strtoupper(substr($part, 0, 1)))
            ->take(2)
            ->join('') ?: 'U';
    @endphp

    <div class="member-cell">
        <div class="member-avatar">
            @if (!empty($profile->avatar_path))
                <img src="{{ asset('storage/' . $profile->avatar_path) }}" alt="{{ $memberName }}">
            @else
                {{ $rowInitials }}
            @endif
        </div>
        <div>
            <div class="member-name">{{ $memberName }}</div>
            <div class="member-email">{{ $profile->user->email ?? 'No email' }}</div>
        </div>
    </div>
</td>
        <td>{{ $profile->student_number ?? '—' }}</td>
        <td>{{ $profile->course_year ?? '—' }} {{ $profile->section ? '- ' . $profile->section : '' }}</td>
        <td>{{ $profile->roles ?? 'Member' }}</td>
        <td>Active</td>
        <td>
            <a href="{{ route('members.show', $profile->id) }}" class="btn">View</a>
        </td>
    </tr>
@empty
        <tr>
            <td colspan="7" class="empty-state">
                No member records found in <code>member_profiles</code>.
            </td>
        </tr>
    @endforelse
</tbody>
    </table>

  <div class="pagination-bar">
    <span>
        Showing {{ $profiles->firstItem() ?? 0 }}–{{ $profiles->lastItem() ?? 0 }}
        of {{ $profiles->total() }} results
        (Page {{ $profiles->currentPage() }} of {{ $profiles->lastPage() }})
    </span>

    <div class="page-buttons">
        @if ($profiles->onFirstPage())
            <button type="button" class="page-btn" disabled>Previous</button>
        @else
            <a href="{{ $profiles->previousPageUrl() }}" class="page-btn" style="text-decoration:none;">Previous</a>
        @endif

        @for ($page = 1; $page <= $profiles->lastPage(); $page++)
            <a
                href="{{ $profiles->url($page) }}"
                class="page-btn {{ $page === $profiles->currentPage() ? 'active' : '' }}"
                style="text-decoration:none;"
            >{{ $page }}</a>
        @endfor

        @if ($profiles->hasMorePages())
            <a href="{{ $profiles->nextPageUrl() }}" class="page-btn" style="text-decoration:none;">Next</a>
        @else
            <button type="button" class="page-btn" disabled>Next</button>
        @endif
    </div>
</div>
</section>

        </main>
    </div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const selectAll = document.getElementById('selectAllCheckbox');
    const rowCheckboxes = Array.from(document.querySelectorAll('.member-checkbox'));
    const batchBar = document.getElementById('batchForm');
    const toggleBatchBtn = document.getElementById('toggleBatchBtn');
    const selectedCountEl = document.getElementById('selectedCount');
    const hiddenInputsContainer = document.getElementById('batchHiddenInputs');
    const actionSelect = document.getElementById('batchActionSelect');
    const roleSelect = document.getElementById('batchRoleSelect');
    const submitBtn = document.getElementById('batchSubmitBtn');
    const clearBtn = document.getElementById('clearSelectionBtn');

    function syncSelectionUI() {
        const checked = rowCheckboxes.filter(cb => cb.checked);
        const count = checked.length;

        selectedCountEl.textContent = count;
        toggleBatchBtn.textContent = `Batch Actions (${count})`;

        if (count > 0) {
            batchBar.classList.add('visible');
        } else {
            batchBar.classList.remove('visible');
        }

        // Sync hidden member_ids[] inputs inside #batchForm
        hiddenInputsContainer.innerHTML = '';
        checked.forEach(cb => {
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = 'member_ids[]';
            input.value = cb.value;
            hiddenInputsContainer.appendChild(input);
        });

        // Update "Select All" indeterminate/checked state based on visible rows
        const visibleCheckboxes = rowCheckboxes.filter(cb => cb.closest('tr').style.display !== 'none');
        selectAll.checked = visibleCheckboxes.length > 0 && visibleCheckboxes.every(cb => cb.checked);
        selectAll.indeterminate = visibleCheckboxes.some(cb => cb.checked) && !selectAll.checked;
    }

    selectAll.addEventListener('change', () => {
        rowCheckboxes.forEach(cb => {
            if (cb.closest('tr').style.display !== 'none') {
                cb.checked = selectAll.checked;
            }
        });
        syncSelectionUI();
    });

    rowCheckboxes.forEach(cb => cb.addEventListener('change', syncSelectionUI));

    toggleBatchBtn.addEventListener('click', () => {
        batchBar.classList.toggle('visible');
    });

    clearBtn.addEventListener('click', () => {
        rowCheckboxes.forEach(cb => cb.checked = false);
        selectAll.checked = false;
        selectAll.indeterminate = false;
        syncSelectionUI();
    });

    actionSelect.addEventListener('change', () => {
        const val = actionSelect.value;
        roleSelect.style.display = val === 'change_role' ? 'inline-block' : 'none';
        roleSelect.required = val === 'change_role';

        if (val === 'delete') {
            submitBtn.classList.remove('btn-primary');
            submitBtn.classList.add('btn-danger');
            submitBtn.textContent = 'Delete Selected';
        } else {
            submitBtn.classList.remove('btn-danger');
            submitBtn.classList.add('btn-primary');
            submitBtn.textContent = 'Apply';
        }
    });

    batchBar.addEventListener('submit', (e) => {
        const count = rowCheckboxes.filter(cb => cb.checked).length;
        if (count === 0) {
            e.preventDefault();
            alert('Select at least one member first.');
            return;
        }
        if (actionSelect.value === 'delete') {
            if (!confirm(`Permanently delete ${count} selected member account(s)? This cannot be undone.`)) {
                e.preventDefault();
            }
        }
    });
});
</script>

</body>
</html>