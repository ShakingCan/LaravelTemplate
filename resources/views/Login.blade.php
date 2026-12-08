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
    <title>Login — SITE Org</title>
    <style>
      *, *::before, *::after {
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

        /* Top Navbar */
        .navbar {
            display: flex;
            align-items: center;
            padding: 16px 40px;
            background-color: #ffffff;
            border-bottom: 1px solid #e5e7eb;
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
            padding: 24px;
        }

        .login-card {
            background-color: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            padding: 32px;
            width: 100%;
            max-width: 380px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        }

        .login-card h2 {
            font-size: 24px;
            color: #111827;
            margin-bottom: 20px;
            text-align: center;
        }

        .login-card form {
            display: flex;
            flex-direction: column;
            gap: 14px;
        }

        .login-card input {
            padding: 10px 12px;
            border: 1px solid #d1d5db;
            border-radius: 6px;
            font-size: 14px;
        }

        .login-card input:focus {
            outline: none;
            border-color: #2563eb;
        }

        .login-card input.input-error {
            border-color: #dc2626;
        }

        .error-text {
            color: #dc2626;
            font-size: 13px;
            margin-top: -6px;
        }

        .login-card button {
            padding: 10px;
            background-color: #2563eb;
            color: #ffffff;
            border: none;
            border-radius: 6px;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            margin-top: 4px;
        }

        .login-card button:hover {
            background-color: #1d4ed8;
        }

        .signup-trigger {
            margin-top: 18px;
            padding-top: 16px;
            border-top: 1px solid #e5e7eb;
            text-align: center;
            font-size: 14px;
            color: #4b5563;
        }

        .signup-trigger a {
            color: #2563eb;
            font-weight: 600;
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
            <h2>Log in</h2>
            <form action="/login" method="POST">
                @csrf
                <input
                    name="loginname"
                    type="text"
                    placeholder="Username"
                    value="{{ old('loginname') }}"
                    class="{{ $errors->has('loginname') ? 'input-error' : '' }}"
                    required
                >
                <input
                    name="loginpassword"
                    type="password"
                    placeholder="Password"
                    class="{{ $errors->has('loginpassword') || $errors->has('loginname') ? 'input-error' : '' }}"
                    required
                >

                @if ($errors->has('loginname'))
                    <p class="error-text">{{ $errors->first('loginname') }}</p>
                @elseif ($errors->has('loginpassword'))
                    <p class="error-text">{{ $errors->first('loginpassword') }}</p>
                @endif

                <button type="submit">Log in</button>
            </form>

            <!-- sign up trigger -->
            <div class="signup-trigger">
                Don't have an account? <a href="/signup">Sign Up</a>
            </div>
        </div>
    </main>

</body>
</html>