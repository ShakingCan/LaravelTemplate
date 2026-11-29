<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Complete Member Profile — BitsOrganization</title>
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

        /* Top Header Bar */
        .topbar {
            background-color: #ffffff;
            border-bottom: 1px solid #e2e8f0;
            padding: 16px 32px;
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

        /* Main Centered Container */
        .page-wrapper {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 16px;
        }

        .onboarding-card {
            width: 100%;
            max-width: 560px;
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

        /* Alert / Validation Errors */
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

        /* Form Body */
        .card-body {
            padding: 24px 32px 32px;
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
        input[type="tel"],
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

        textarea {
            resize: vertical;
            min-height: 88px;
        }

        input[type="text"]::placeholder,
        input[type="tel"]::placeholder,
        textarea::placeholder {
            color: #94a3b8;
        }

        input[type="text"]:focus,
        input[type="tel"]:focus,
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

        /* Footer Actions */
        .form-actions {
            margin-top: 28px;
            padding-top: 20px;
            border-top: 1px solid #f1f5f9;
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 12px;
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

        .btn-primary:active {
            background-color: #1e40af;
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
        <div class="brand">
            <span class="brand-badge">BITS</span>
            <span>BitsOrganization</span>
        </div>
        <div class="account-pill">
            Signed in as <strong>{{ auth()->user()->name }}</strong> ({{ auth()->user()->email }})
        </div>
    </header>

    <main class="page-wrapper">
        <section class="onboarding-card" aria-labelledby="onboarding-title">
            <div class="card-header">
                <span class="step-tag">Step 2 of 2 · Member Profile</span>
                <h1 id="onboarding-title">Complete Your Member Information</h1>
                <p>Fill out your academic and organization details to link your profile to the member roster.</p>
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
                <form action="{{ route('profile.store') }}" method="POST">
                    @csrf

                    <div class="form-grid">
                        <div class="form-group">
                            <label for="student_number">Student ID</label>
                            <input
                                type="text"
                                id="student_number"
                                name="student_number"
                                value="{{ old('student_number') }}"
                                placeholder="e.g. 2023-00142"
                                required
                                autofocus
                            >
                        </div>

                        <div class="form-group">
                            <label for="contact_number">Contact Number <span class="optional-tag">(Optional)</span></label>
                            <input
                                type="tel"
                                id="contact_number"
                                name="contact_number"
                                value="{{ old('contact_number') }}"
                                placeholder="e.g. 09171234567"
                            >
                        </div>

                        <div class="form-group">
                            <label for="course_year">Program &amp; Year</label>
                            <input
                                type="text"
                                id="course_year"
                                name="course_year"
                                value="{{ old('course_year') }}"
                                placeholder="e.g. BSIT 3rd Year"
                                required
                            >
                        </div>

                        <div class="form-group">
                            <label for="section">Section <span class="optional-tag">(Optional)</span></label>
                            <input
                                type="text"
                                id="section"
                                name="section"
                                value="{{ old('section') }}"
                                placeholder="e.g. A"
                            >
                        </div>

                        <div class="form-group full-width">
                            <label for="roles">Position / Role</label>
                            <select id="roles" name="roles">
                                <option value="Member" {{ old('roles', 'Member') === 'Member' ? 'selected' : '' }}>Member</option>
                                <option value="Officer" {{ old('roles') === 'Officer' ? 'selected' : '' }}>Officer</option>
                                <option value="Committee Head" {{ old('roles') === 'Committee Head' ? 'selected' : '' }}>Committee Head</option>
                                <option value="Secretary" {{ old('roles') === 'Secretary' ? 'selected' : '' }}>Secretary</option>
                                <option value="Treasurer" {{ old('roles') === 'Treasurer' ? 'selected' : '' }}>Treasurer</option>
                            </select>
                            <span class="field-hint">Defaults to regular Member if you don't hold an officer title.</span>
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
                        <button type="submit" class="btn-primary">Save &amp; Continue to Roster</button>
                    </div>
                </form>
            </div>
        </section>
    </main>

</body>
</html>