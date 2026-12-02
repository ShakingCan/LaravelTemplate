<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Member — SITE Org</title>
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
            display: flex;
            flex-direction: column;
        }

        .topbar {
            background-color: #ffffff;
            border-bottom: 1px solid #e2e8f0;
            padding: 16px 32px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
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

        .brand-badge {
            background-color: #2563eb;
            color: #ffffff;
            font-size: 12px;
            font-weight: 700;
            padding: 4px 8px;
            border-radius: 6px;
            letter-spacing: 0.4px;
        }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .account-pill {
            font-size: 13px;
            color: #475569;
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
            padding: 6px 12px;
            border-radius: 999px;
        }

        .account-pill strong {
            color: #0f172a;
            font-weight: 600;
        }

        .page-wrapper {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 16px;
        }

        .onboarding-card {
            width: 100%;
            max-width: 620px;
            background-color: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04), 0 4px 12px rgba(15, 23, 42, 0.03);
            overflow: hidden;
        }

        .card-header {
            padding: 28px 32px 20px;
            border-bottom: 1px solid #f1f5f9;
        }

        .step-tag {
            display: inline-block;
            font-size: 12px;
            font-weight: 600;
            color: #2563eb;
            background-color: #eff6ff;
            padding: 4px 10px;
            border-radius: 999px;
            margin-bottom: 10px;
        }

        .card-header h1 {
            font-size: 22px;
            font-weight: 700;
            color: #0f172a;
            margin-bottom: 6px;
        }

        .card-header p {
            font-size: 14px;
            color: #64748b;
        }

        .error-box {
            margin: 20px 32px 0;
            padding: 12px 16px;
            background-color: #fef2f2;
            border: 1px solid #fecaca;
            border-radius: 8px;
            color: #b91c1c;
            font-size: 13px;
        }

        .error-box ul {
            margin-left: 18px;
            margin-top: 4px;
        }

        .card-body {
            padding: 24px 32px 32px;
        }

        .section-title {
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #2563eb;
            margin-bottom: 14px;
            padding-bottom: 6px;
            border-bottom: 1px solid #f1f5f9;
        }

        .section-spacer {
            margin-top: 24px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 18px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .form-group.full-width {
            grid-column: 1 / -1;
        }

        label {
            font-size: 13px;
            font-weight: 600;
            color: #334155;
        }

        .optional-tag {
            font-weight: 400;
            color: #94a3b8;
            font-size: 12px;
        }

        input[type="text"],
        input[type="email"],
        input[type="password"],
        input[type="tel"],
        input[type="date"],
        select,
        textarea {
            width: 100%;
            padding: 10px 12px;
            font-family: inherit;
            font-size: 14px;
            color: #0f172a;
            background-color: #ffffff;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            transition: border-color 0.15s ease, box-shadow 0.15s ease;
        }

        input:disabled,
        select:disabled {
            background-color: #f8fafc;
            color: #94a3b8;
            cursor: not-allowed;
        }

        textarea {
            resize: vertical;
            min-height: 88px;
        }

        input::placeholder,
        textarea::placeholder {
            color: #94a3b8;
        }

        input:focus,
        select:focus,
        textarea:focus {
            outline: none;
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
        }

        .field-hint {
            font-size: 12px;
            color: #64748b;
        }

        .form-actions {
            margin-top: 28px;
            padding-top: 20px;
            border-top: 1px solid #f1f5f9;
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 12px;
        }

        .btn-secondary {
            background-color: #ffffff;
            color: #334155;
            font-size: 14px;
            font-weight: 600;
            padding: 10px 18px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            cursor: pointer;
            text-decoration: none;
        }

        .btn-secondary:hover {
            background-color: #f8fafc;
        }

        .btn-primary {
            background-color: #2563eb;
            color: #ffffff;
            font-size: 14px;
            font-weight: 600;
            padding: 10px 20px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            transition: background-color 0.15s ease;
        }

        .btn-primary:hover {
            background-color: #1d4ed8;
        }

        @media (max-width: 560px) {
            .topbar {
                padding: 14px 16px;
                flex-direction: column;
                align-items: flex-start;
                gap: 8px;
            }

            .card-header, .card-body {
                padding-left: 20px;
                padding-right: 20px;
            }

            .form-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>

    <header class="topbar">
        <a href="{{ route('membermodule') }}" class="brand">
            <span class="brand-badge">SITE</span>
            <span>SITE Org</span>
        </a>
        <div class="topbar-right">
            <div class="account-pill">
                Signed in as <strong>{{ $currentUserProfileName }}</strong> ({{ $currentUserRoles }})
            </div>
        </div>
    </header>

    <main class="page-wrapper">
        <section class="onboarding-card" aria-labelledby="add-member-title">
            <div class="card-header">
                <span class="step-tag">Member Roster · New Account &amp; Profile</span>
                <h1 id="add-member-title">Add New Member</h1>
                <p>Create the member's login account and fill out their organization profile in one step.</p>
            </div>

            @if ($errors->any())
                <div class="error-box" role="alert">
                    <strong>Please check the following fields:</strong>
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="card-body">
                <form action="{{ route('members.admin.store') }}" method="POST">
                    @csrf

                    <div class="section-title">1. Account Credentials</div>
                    <div class="form-grid">
                        <div class="form-group full-width">
                            <label for="name">Full Name</label>
                            <input
                                type="text"
                                id="name"
                                name="name"
                                value="{{ old('name') }}"
                                placeholder="e.g. Juan Dela Cruz"
                                required
                                autofocus
                            >
                        </div>

                        <div class="form-group">
                            <label for="email">Email Address</label>
                            <input
                                type="email"
                                id="email"
                                name="email"
                                value="{{ old('email') }}"
                                placeholder="e.g. juan@siteorg.edu.ph"
                                required
                            >
                        </div>

                        <div class="form-group">
                            <label for="password">Initial Password</label>
                            <input
                                type="password"
                                id="password"
                                name="password"
                                placeholder="Minimum 8 characters"
                                required
                            >
                        </div>
                    </div>

                    <div class="section-title section-spacer">2. Member Profile Details</div>
                    <div class="form-grid">
                        <div class="form-group">
                            <label for="roles">Role / Position</label>
                            <select id="roles" name="roles" required>
                                @foreach ($rolesList ?? ['Treasurer', 'President', 'VP', 'Student', 'Adviser', 'Officer'] as $roleOption)
                                    <option value="{{ $roleOption }}" {{ old('roles', 'Student') === $roleOption ? 'selected' : '' }}>
                                        {{ $roleOption }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group" id="studentStatusGroup">
                            <label for="student_status">Student Status</label>
                            <select id="student_status" name="student_status">
                                @foreach ($studentStatuses ?? ['Regular', 'Irregular', 'Dropped', 'Alumni'] as $statusOption)
                                    <option value="{{ $statusOption }}" {{ old('student_status', 'Regular') === $statusOption ? 'selected' : '' }}>
                                        {{ $statusOption }}
                                    </option>
                                @endforeach
                            </select>
                            <span class="field-hint">Applies to Student accounts.</span>
                        </div>

                        <div class="form-group">
                            <label for="birthdate">Birthdate</label>
                            <input
                                type="date"
                                id="birthdate"
                                name="birthdate"
                                value="{{ old('birthdate') }}"
                                max="{{ now()->subDay()->toDateString() }}"
                                required
                            >
                        </div>

                        <div class="form-group">
    <label for="student_number">Student ID <span class="optional-tag" id="studentIdHint">(Optional)</span></label>
    <input
        type="text"
        id="student_number"
        name="student_number"
        value="{{ old('student_number') }}"
        placeholder="e.g. 2023-00142"
    >
</div>

<div class="form-group">
    <label for="course_year">Program &amp; Year Level <span class="optional-tag" id="courseYearHint">(Optional)</span></label>
    <input
        type="text"
        id="course_year"
        name="course_year"
        value="{{ old('course_year') }}"
        placeholder="e.g. BSIT 3rd Year"
    >
</div>

<div class="form-group">
    <label for="section">Section <span class="optional-tag" id="sectionHint">(Optional)</span></label>
    <input
        type="text"
        id="section"
        name="section"
        value="{{ old('section') }}"
        placeholder="e.g. A"
    >
</div>

                        <div class="form-group full-width">
                            <label for="contact_number">Contact Number <span class="optional-tag">(Optional)</span></label>
                            <input
                                type="tel"
                                id="contact_number"
                                name="contact_number"
                                value="{{ old('contact_number') }}"
                                placeholder="e.g. 09171234567"
                            >
                        </div>

                        <div class="form-group full-width">
                            <label for="bio">Short Bio / Skills <span class="optional-tag">(Optional)</span></label>
                            <textarea
                                id="bio"
                                name="bio"
                                placeholder="e.g. Frontend UI/UX, backend development, or documentation..."
                            >{{ old('bio') }}</textarea>
                        </div>
                    </div>

                    <div class="form-actions">
                        <button type="button"
                                class="btn-secondary"
                                onclick="window.history.length > 1 ? history.back() : (window.location.href = '{{ route('membermodule') }}')">
                            Cancel
                        </button>
                        <button type="submit" class="btn-primary">Create Member &amp; Save Profile</button>
                    </div>
                </form>
            </div>
        </section>
    </main>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const roleSelect = document.getElementById('roles');
            const statusSelect = document.getElementById('student_status');
            const studentIdInput = document.getElementById('student_number');

            function syncRoleFields() {
                const isStudent = roleSelect.value === 'Student';
                statusSelect.disabled = !isStudent;
                statusSelect.required = isStudent;
                studentIdInput.required = isStudent;
            }

            syncRoleFields();
            roleSelect.addEventListener('change', syncRoleFields);
        });
    </script>
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const roleSelect = document.getElementById('roles');
        const statusSelect = document.getElementById('student_status');
        const studentIdInput = document.getElementById('student_number');
        const courseYearInput = document.getElementById('course_year');
        const studentIdHint = document.getElementById('studentIdHint');
        const courseYearHint = document.getElementById('courseYearHint');

        function syncRoleFields() {
            const isStudent = roleSelect.value === 'Student';

            statusSelect.disabled = !isStudent;
            statusSelect.required = isStudent;

            studentIdInput.required = isStudent;
            courseYearInput.required = isStudent;

            const tagText = isStudent ? '(Required for Students)' : '(Optional)';
            if (studentIdHint) studentIdHint.textContent = tagText;
            if (courseYearHint) courseYearHint.textContent = tagText;
            if (sectionHint) sectionHint.textContent = tagText;
        }

        syncRoleFields();
        roleSelect.addEventListener('change', syncRoleFields);
    });
</script>
</body>
</html>