<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $profile->user->name ?? 'Member' }} — Profile | SITE Org</title>
    <style>
        *, *::before, *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Oxygen, Ubuntu, Cantarell, sans-serif;
            background-color: #f4f6f9;
            color: #1e293b;
            line-height: 1.5;
            min-height: 100vh;
        }

        .topbar {
            background-color: #ffffff;
            border-bottom: 1px solid #e2e8f0;
            padding: 14px 32px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 10px;
            font-weight: 700;
            font-size: 16px;
            color: #0f172a;
            text-decoration: none;
        }

        .logo-box {
            background-color: #2563eb;
            color: #ffffff;
            font-size: 12px;
            font-weight: 700;
            padding: 5px 8px;
            border-radius: 6px;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 13px;
            font-weight: 600;
            color: #334155;
            background-color: #ffffff;
            border: 1px solid #cbd5e1;
            padding: 8px 14px;
            border-radius: 8px;
            text-decoration: none;
            transition: background-color 0.15s ease, border-color 0.15s ease;
        }

        .btn:hover {
            background-color: #f8fafc;
            border-color: #94a3b8;
        }

        .container {
            max-width: 880px;
            margin: 32px auto;
            padding: 0 20px 48px;
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .profile-hero {
            background-color: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 28px 32px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            flex-wrap: wrap;
        }

        .hero-left {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .profile-avatar {
            width: 68px;
            height: 68px;
            border-radius: 50%;
            background-color: #eff6ff;
            border: 2px solid #bfdbfe;
            color: #2563eb;
            font-size: 22px;
            font-weight: 700;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .hero-meta h1 {
            font-size: 22px;
            font-weight: 700;
            color: #0f172a;
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        .you-pill {
            font-size: 11px;
            font-weight: 600;
            color: #2563eb;
            background-color: #eff6ff;
            border: 1px solid #bfdbfe;
            padding: 2px 8px;
            border-radius: 999px;
        }

        .hero-email {
            font-size: 14px;
            color: #64748b;
            margin-top: 2px;
        }

        .badge-row {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-top: 10px;
            flex-wrap: wrap;
        }

        .role-badge {
            font-size: 12px;
            font-weight: 600;
            color: #1e40af;
            background-color: #dbeafe;
            padding: 4px 10px;
            border-radius: 6px;
        }

        .status-badge {
            font-size: 12px;
            font-weight: 600;
            padding: 4px 10px;
            border-radius: 6px;
        }

        .status-verified {
            color: #15803d;
            background-color: #dcfce7;
        }

        .status-pending {
            color: #b45309;
            background-color: #fef3c7;
        }

        .details-card {
            background-color: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            overflow: hidden;
        }

        .details-header {
            padding: 18px 28px;
            border-bottom: 1px solid #f1f5f9;
        }

        .details-header h2 {
            font-size: 15px;
            font-weight: 700;
            color: #0f172a;
        }

        .details-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 24px;
            padding: 24px 28px;
        }

        .detail-item {
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .detail-item.full-width {
            grid-column: 1 / -1;
            padding-top: 16px;
            border-top: 1px solid #f1f5f9;
        }

        .detail-label {
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.5px;
            text-transform: uppercase;
            color: #64748b;
        }

        .detail-value {
            font-size: 15px;
            font-weight: 500;
            color: #0f172a;
        }

        .detail-muted {
            color: #94a3b8;
            font-style: italic;
        }

        .bio-text {
            font-size: 14px;
            color: #334155;
            line-height: 1.6;
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 14px 16px;
            margin-top: 4px;
        }

        @media (max-width: 640px) {
            .topbar { padding: 14px 16px; }
            .profile-hero, .details-header, .details-grid { padding-left: 20px; padding-right: 20px; }
            .details-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>

    <header class="topbar">
        <a href="/index" class="brand">
            <div class="logo-box">&lt;/&gt;</div>
            <span>SITE Org</span>
        </a>
        <button type="button" class="btn" onclick="history.back()">&larr; Back</button>
    </header>

    <main class="container">
        <section class="profile-hero">
            <div class="hero-left">
                <div class="profile-avatar">{{ $initials }}</div>
                <div class="hero-meta">
                    <h1>
                        {{ $profile->user->name ?? 'Unknown Member' }}
                        @if ($isOwnProfile)
                            <span class="you-pill">Your Profile</span>
                        @endif
                    </h1>
                    <div class="hero-email">{{ $profile->user->email ?? 'No email linked' }}</div>
                    <div class="badge-row">
                        <span class="role-badge">{{ $profile->roles ?? 'Member' }}</span>
                        @if ($profile->user?->email_verified_at)
                            <span class="status-badge status-verified">Verified Email</span>
                        @else
                            <span class="status-badge status-pending">Pending Verification</span>
                        @endif
                    </div>
                </div>
            </div>
        </section>

        <section class="details-card">
            <div class="details-header">
                <h2>Academic &amp; Organization Record</h2>
            </div>

            <div class="details-grid">
                <div class="detail-item">
                    <span class="detail-label">Student ID</span>
                    <span class="detail-value">{{ $profile->student_number ?? '—' }}</span>
                </div>

                <div class="detail-item">
                    <span class="detail-label">Program &amp; Year</span>
                    <span class="detail-value">{{ $profile->course_year ?? '—' }}</span>
                </div>

                <div class="detail-item">
                    <span class="detail-label">Section</span>
                    <span class="detail-value">
                        @if ($profile->section)
                            Section {{ $profile->section }}
                        @else
                            <span class="detail-muted">Not specified</span>
                        @endif
                    </span>
                </div>

                <div class="detail-item">
                    <span class="detail-label">Contact Number</span>
                    <span class="detail-value">
                        @if ($profile->contact_number)
                            {{ $profile->contact_number }}
                        @else
                            <span class="detail-muted">Not provided</span>
                        @endif
                    </span>
                </div>

                <div class="detail-item">
                    <span class="detail-label">Joined Roster</span>
                    <span class="detail-value">{{ $profile->created_at?->format('M d, Y') ?? '—' }}</span>
                </div>

                <div class="detail-item">
                    <span class="detail-label">Email Verified At</span>
                    <span class="detail-value">
                        @if ($profile->user?->email_verified_at)
                            {{ $profile->user->email_verified_at->format('M d, Y · h:i A') }}
                        @else
                            <span class="detail-muted">Unverified</span>
                        @endif
                    </span>
                </div>

                <div class="detail-item full-width">
                    <span class="detail-label">Bio / Skills</span>
                    @if ($profile->bio)
                        <p class="bio-text">{{ $profile->bio }}</p>
                    @else
                        <span class="detail-value detail-muted">No bio added yet.</span>
                    @endif
                </div>
            </div>
        </section>
    </main>

</body>
</html>