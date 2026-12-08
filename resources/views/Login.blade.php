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
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Login — {{ $orgName }}</title>
    <style>
        *, *::before, *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: Arial, Helvetica, sans-serif;
        }

        body {
           background: linear-gradient(180deg, #eff6ff 0%, #e0edff 52%, #dbeafe 100%);
            color: #1f2937;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* Top Navbar */
        .navbar {
            display: flex;
            align-items: center;
            padding: 16px 40px;
            background-color: #ffffff;
            
            background: linear-gradient(180deg, #ffffff 0%, #f0f5ff 50%, #eff6ff 100%);
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
            color: #111827;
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
            font-size: 20px;
            font-weight: 700;
            letter-spacing: 0.5px;
        }

        /* Centered Login Container */
        .main-container {
            flex: 1;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 28px 20px;
        }

        .login-card {
            position: relative;
            background-color: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            padding: 34px 36px 30px;
            width: 100%;
            max-width: 430px;
            box-shadow: 0 12px 30px rgba(37, 99, 235, 0.08);
            overflow: hidden;
        }

        .login-card::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 5px;
            background-color: #2c6cf7;
        }

        .card-brand {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            margin-bottom: 14px;
        }

        .card-logo-box {
            width: 24px;
            height: 24px;
            background-color: #2563eb;
            color: #ffffff;
            font-size: 10px;
            font-weight: 700;
            border-radius: 5px;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            flex-shrink: 0;
        }

        .card-logo-box img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .card-brand-name {
            font-size: 14px;
            font-weight: 700;
            color: #0f172a;
        }

        .login-header {
            text-align: center;
            margin-bottom: 22px;
        }

        .login-header h2 {
            font-size: 28px;
            font-weight: 700;
            color: #0f172a;
            margin-bottom: 6px;
        }

        .login-header p {
            font-size: 14px;
            color: #64748b;
        }

        .login-card form {
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        .field-group {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .field-label {
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.6px;
            text-transform: uppercase;
            color: #475569;
        }

        .input-wrapper {
            position: relative;
            display: flex;
            align-items: center;
        }

        .input-icon {
            position: absolute;
            left: 12px;
            color: #94a3b8;
            pointer-events: none;
            display: flex;
            align-items: center;
        }

        .login-card input[type="text"],
        .login-card input[type="password"] {
            width: 100%;
            padding: 11px 40px 11px 38px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-size: 14px;
            color: #0f172a;
            background-color: #ffffff;
            transition: border-color 0.15s ease, box-shadow 0.15s ease;
        }

        .login-card input[name="loginname"] {
            padding-right: 14px;
        }

        .login-card input:focus {
            outline: none;
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
        }

        .login-card input.input-error {
            border-color: #dc2626;
        }

        .toggle-password {
            position: absolute;
            right: 10px;
            background: none;
            border: none;
            color: #64748b;
            cursor: pointer;
            padding: 4px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .toggle-password:hover {
            color: #0f172a;
        }

        .error-text {
            color: #dc2626;
            font-size: 13px;
            margin-top: -4px;
        }

        .login-submit-btn {
            width: 100%;
            padding: 12px;
            background-color: #2563eb;
            color: #ffffff;
            border: none;
            border-radius: 8px;
            font-size: 15px;
            font-weight: 700;
            cursor: pointer;
            margin-top: 4px;
            transition: background-color 0.15s ease;
        }

        .login-submit-btn:hover {
            background-color: #1d4ed8;
        }

        .signup-trigger {
            margin-top: 20px;
            text-align: center;
            font-size: 13px;
            color: #64748b;
        }

        .signup-trigger a {
            color: #2563eb;
            font-weight: 700;
            text-decoration: none;
        }

        .signup-trigger a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

    <header class="navbar">
        <a href="/index" class="brand">
            <div class="logo-box" aria-hidden="true">
                @if (!empty($logoUrl))
                    <img src="{{ $logoUrl }}" alt="{{ $orgName }} logo">
                @else
                    &lt;/&gt;
                @endif
            </div>
            <span class="brand-name">{{ $orgName }}</span>
        </a>
    </header>

    <main class="main-container">
        <div class="login-card">
            <div class="card-brand">
                <div class="card-logo-box" aria-hidden="true">
                    @if (!empty($logoUrl))
                        <img src="{{ $logoUrl }}" alt="{{ $orgName }} logo">
                    @else
                        &lt;/&gt;
                    @endif
                </div>
                <span class="card-brand-name">{{ $orgName }}</span>
            </div>

            <div class="login-header">
                <h2>Log in</h2>
                <p>Enter your credentials to access the {{ $orgName }} portal.</p>
            </div>

            <form action="/login" method="POST">
                @csrf

                <div class="field-group">
                    <label class="field-label" for="loginname">Username</label>
                    <div class="input-wrapper">
                       <span class="input-icon" aria-hidden="true">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor">
                                <circle cx="12" cy="7" r="4.5"></circle>
                                <path d="M4 20c0-3.8 3.6-6.5 8-6.5s8 2.7 8 6.5c0 .8-.6 1.5-1.5 1.5h-13C4.6 21.5 4 20.8 4 20z"></path>
                            </svg>
                        </span>
                        <input
                            id="loginname"
                            name="loginname"
                            type="text"
                            placeholder="e.g., Juan DelaCruz"
                            value="{{ old('loginname') }}"
                            class="{{ $errors->has('loginname') ? 'input-error' : '' }}"
                            required
                        >
                    </div>
                </div>

                <div class="field-group">
                    <label class="field-label" for="loginpassword">Password</label>
                    <div class="input-wrapper">
                        <span class="input-icon" aria-hidden="true">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <rect x="5" y="11" width="14" height="10" rx="2"></rect>
                                <path d="M8 11V7a4 4 0 0 1 8 0v4"></path>
                            </svg>
                        </span>
                        <input
                            id="loginpassword"
                            name="loginpassword"
                            type="password"
                            placeholder="Password"
                            class="{{ $errors->has('loginpassword') || $errors->has('loginname') ? 'input-error' : '' }}"
                            required
                        >
                        <button type="button" class="toggle-password" id="togglePassword" aria-label="Show or hide password">
                            <svg id="eyeIcon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                <circle cx="12" cy="12" r="3"></circle>
                            </svg>
                        </button>
                    </div>
                </div>

                @if ($errors->has('loginname'))
                    <p class="error-text">{{ $errors->first('loginname') }}</p>
                @elseif ($errors->has('loginpassword'))
                    <p class="error-text">{{ $errors->first('loginpassword') }}</p>
                @endif

                <button type="submit" class="login-submit-btn">Log in</button>
            </form>

            <!-- sign up trigger -->
            <div class="signup-trigger">
                Don't have an account? <a href="/signup">Sign Up</a>
            </div>
        </div>
    </main>

    <script>
        (function () {
            const toggleBtn = document.getElementById('togglePassword');
            const passwordInput = document.getElementById('loginpassword');

            if (toggleBtn && passwordInput) {
                toggleBtn.addEventListener('click', function () {
                    const isHidden = passwordInput.type === 'password';
                    passwordInput.type = isHidden ? 'text' : 'password';
                });
            }
        })();
    </script>

</body>
</html>