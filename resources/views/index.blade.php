@php
    $orgName = $org['org_name'] ?? 'BITS OrgS';
    $logoUrl = asset('images/BITSlogo.png') ?? null; // e.g. asset('images/logo.png') or $org['logo_path']
    $accent = $org['accent_color'] ?? '#2563eb';
    $defaultTheme = ($org['theme_mode'] ?? 'light') === 'dark' ? 'dark' : 'light';
    $heroTitle = $org['hero_title'] ?? 'Society of Information Technology Enthusiasts';
    $heroP1 = $org['hero_paragraph_1'] ?? 'Welcome to the official student portal of our college IT organization. We bring together student developers, network administrators, UI/UX designers, and tech builders to collaborate on hackathons, coding workshops, and campus system projects.';
    $heroP2 = $org['hero_paragraph_2'] ?? 'Log in or register an account to view upcoming tech talks, access meeting minutes, track organization events, and stay updated with announcements from your student officers.';
@endphp
<!DOCTYPE html>
<html lang="en" data-theme="{{ $defaultTheme }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $orgName }} — {{ $heroTitle }}</title>
    <style>
        :root {
            --accent: {{ $accent }};
            --bg-page: #f4f6f9;
            --bg-surface: #ffffff;
            --bg-hover: #eff6ff;
            --border-color: #e5e7eb;
            --text-main: #111827;
            --text-body: #1f2937;
            --text-muted: #4b5563;
        }

        html[data-theme="dark"] {
            --bg-page: #0f172a;
            --bg-surface: #1e293b;
            --bg-hover: rgba(255, 255, 255, 0.08);
            --border-color: #334155;
            --text-main: #f8fafc;
            --text-body: #e2e8f0;
            --text-muted: #94a3b8;
        }

        *, *::before, *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: Arial, Helvetica, sans-serif;
        }

        body {
            background-color: var(--bg-page);
            color: var(--text-body);
            transition: background-color 0.2s ease, color 0.2s ease;
        }

        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 16px 40px;
            background-color: var(--bg-surface);
            border-bottom: 1px solid var(--border-color);
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
            color: var(--text-main);
        }

        .logo-box {
            width: 40px;
            height: 40px;
            background-color: var(--accent);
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

        .nav-actions {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .btn {
            text-decoration: none;
            padding: 8px 16px;
            border-radius: 6px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            font-family: inherit;
        }

        .btn-theme {
            color: var(--text-main);
            border: 1px solid var(--border-color);
            background-color: transparent;
        }

        .btn-theme:hover {
            background-color: var(--bg-hover);
        }

        .btn-login {
            color: var(--accent);
            border: 1px solid var(--accent);
            background-color: transparent;
        }

        .btn-login:hover {
            background-color: var(--bg-hover);
        }

        .btn-signup {
            color: #ffffff;
            background-color: var(--accent);
            border: 1px solid var(--accent);
        }

        .btn-signup:hover {
            filter: brightness(0.92);
        }

        .hero {
            max-width: 820px;
            margin: 80px auto;
            padding: 0 24px;
            text-align: center;
        }

        .hero h1 {
            font-size: 36px;
            margin-bottom: 16px;
            color: var(--text-main);
        }

        .hero p {
            font-size: 16px;
            line-height: 1.6;
            color: var(--text-muted);
            margin-bottom: 20px;
        }
    </style>
</head>
<body>

    <header class="navbar">
        <a href="/" class="brand">
            <div class="logo-box" aria-hidden="true">
                @if (!empty($logoUrl))
                    <img src="{{ $logoUrl }}" alt="{{ $orgName }} logo">
                @else
                    &lt;/&gt;
                @endif
            </div>
            <span class="brand-name">{{ $orgName }}</span>
        </a>

        <div class="nav-actions">
            <a href="/login" class="btn btn-login">Log In</a>
            <a href="/signup" class="btn btn-signup">Sign Up</a>
        </div>
    </header>

    <main class="hero">
        <h1>{{ $heroTitle }}</h1>
        <p>{{ $heroP1 }}</p>
        <p>{{ $heroP2 }}</p>
    </main>

    <script>
        (function () {
            const root = document.documentElement;
            const btn = document.getElementById('themeToggleBtn');
            const storageKey = 'site_org_theme';

            const saved = localStorage.getItem(storageKey);
            if (saved === 'dark' || saved === 'light') {
                root.setAttribute('data-theme', saved);
            }

            function syncButtonLabel() {
                const isDark = root.getAttribute('data-theme') === 'dark';
                if (btn) {
                    btn.textContent = isDark ? 'Light Mode' : 'Dark Mode';
                }
            }

            syncButtonLabel();

            if (btn) {
                btn.addEventListener('click', function () {
                    const next = root.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
                    root.setAttribute('data-theme', next);
                    localStorage.setItem(storageKey, next);
                    syncButtonLabel();
                });
            }
        })();
    </script>

</body>
</html>