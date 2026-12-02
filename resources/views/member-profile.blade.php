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
            overflow: hidden;
        }

        .profile-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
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

        .btn-primary {
            background-color: #2563eb;
            border-color: #2563eb;
            color: #ffffff;
            cursor: pointer;
        }

        .btn-primary:hover {
            background-color: #1d4ed8;
            border-color: #1d4ed8;
        }

        .edit-card {
            display: none;
            background-color: #ffffff;
            border: 1px solid #bfdbfe;
            border-radius: 12px;
            overflow: hidden;
        }

        .edit-card.open {
            display: block;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 18px;
            padding: 24px 28px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .form-group.full-width {
            grid-column: 1 / -1;
        }

        .form-input,
        .form-textarea {
            width: 100%;
            padding: 9px 12px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-size: 14px;
            color: #0f172a;
            font-family: inherit;
            background-color: #ffffff;
        }

        .form-input[type="file"] {
            padding: 7px 10px;
            font-size: 13px;
        }

        .form-input:focus,
        .form-textarea:focus {
            outline: none;
            border-color: #2563eb;
        }

        .field-hint {
            font-size: 12px;
            color: #64748b;
        }

        .form-actions {
            padding: 0 28px 24px;
            display: flex;
            justify-content: flex-end;
            gap: 10px;
        }

        .alert-success {
            background-color: #ecfdf5;
            border: 1px solid #a7f3d0;
            color: #065f46;
            padding: 12px 16px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
        }

        .alert-error {
            background-color: #fef2f2;
            border: 1px solid #fecaca;
            color: #991b1b;
            padding: 12px 16px;
            border-radius: 8px;
            font-size: 13px;
        }

        @media (max-width: 640px) {
            .form-grid { grid-template-columns: 1fr; padding-left: 20px; padding-right: 20px; }
            .form-actions { padding-left: 20px; padding-right: 20px; }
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
        @if (session('status'))
            <div class="alert-success">{{ session('status') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert-error">
                <strong>Please fix the following:</strong>
                <ul style="margin-left: 18px; margin-top: 4px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <section class="profile-hero">
            <div class="hero-left">
                <div class="profile-avatar">
                    @if (!empty($profile->avatar_path))
                        <img src="{{ asset('storage/' . $profile->avatar_path) }}" alt="{{ $profile->user->name ?? 'Member' }}'s profile picture">
                    @else
                        {{ $initials }}
                    @endif
                </div>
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

            @if ($isOwnProfile)
                <div>
                    <button type="button" id="toggleEditBtn" class="btn btn-primary">Edit Profile</button>
                </div>
            @endif
        </section>

        @if ($isOwnProfile)
            <section id="editProfileCard" class="edit-card {{ $errors->any() ? 'open' : '' }}">
                <div class="details-header">
                    <h2>Edit Personal Details</h2>
                </div>

                <form action="{{ route('members.update', $profile->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="form-grid">
                        <div class="form-group full-width">
                            <label for="avatar" class="detail-label">Profile Picture</label>
                            <input
                                type="file"
                                id="avatar"
                                name="avatar"
                                class="form-input"
                                accept="image/jpeg,image/png,image/webp"
                            >
                            <span class="field-hint">JPG, PNG, or WebP up to 2MB. Leave blank to keep your current picture.</span>
                        </div>

                        <div class="form-group">
                            <label for="name" class="detail-label">Full Name</label>
                            <input
                                type="text"
                                id="name"
                                name="name"
                                class="form-input"
                                value="{{ old('name', $profile->user->name ?? '') }}"
                                required
                            >
                        </div>

                        <div class="form-group">
                            <label for="contact_number" class="detail-label">Contact Number</label>
                            <input
                                type="text"
                                id="contact_number"
                                name="contact_number"
                                class="form-input"
                                value="{{ old('contact_number', $profile->contact_number) }}"
                            >
                        </div>

                        <div class="form-group">
                            <label for="course_year" class="detail-label">Program &amp; Year</label>
                            <input
                                type="text"
                                id="course_year"
                                name="course_year"
                                class="form-input"
                                value="{{ old('course_year', $profile->course_year) }}"
                                required
                            >
                        </div>

                        <div class="form-group">
                            <label for="section" class="detail-label">Section</label>
                            <input
                                type="text"
                                id="section"
                                name="section"
                                class="form-input"
                                value="{{ old('section', $profile->section) }}"
                            >
                        </div>

                        <div class="form-group full-width">
                            <label for="bio" class="detail-label">Bio / Skills</label>
                            <textarea
                                id="bio"
                                name="bio"
                                rows="4"
                                class="form-textarea"
                            >{{ old('bio', $profile->bio) }}</textarea>
                        </div>
                    </div>

                    <div class="form-actions">
                        <button type="button" id="cancelEditBtn" class="btn">Cancel</button>
                        <button type="submit" class="btn btn-primary">Save Changes</button>
                    </div>
                </form>
            </section>
        @endif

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

    @if ($isOwnProfile)
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                const toggleBtn = document.getElementById('toggleEditBtn');
                const cancelBtn = document.getElementById('cancelEditBtn');
                const editCard = document.getElementById('editProfileCard');

                if (toggleBtn && editCard) {
                    toggleBtn.addEventListener('click', () => {
                        editCard.classList.toggle('open');
                    });
                }

                if (cancelBtn && editCard) {
                    cancelBtn.addEventListener('click', () => {
                        editCard.classList.remove('open');
                    });
                }
            });
        </script>
    @endif
</body>
</html>