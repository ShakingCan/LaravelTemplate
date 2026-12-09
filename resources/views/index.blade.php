@php
    $orgName = $org['org_name'] ?? 'BITS OrgS';
    $logoUrl = asset('images/BITSlogo.png') ?? null;
    $accent = $org['accent_color'] ?? '#2563eb';
    $heroTitle = $org['hero_title'] ?? 'Society of Information Technology Enthusiasts';
    $heroP1 = $org['hero_paragraph_1'] ?? 'Welcome to the official student portal of our college IT organization. We bring together student developers, network administrators, UI/UX designers, and tech builders to collaborate on hackathons, coding workshops, and campus system projects.';
    $heroP2 = $org['hero_paragraph_2'] ?? 'Log in or register an account to view upcoming tech talks, access meeting minutes, track organization events, and stay updated with announcements from your student officers.';

    $featureCards = [
        [
            'title' => "Hackathons &<br>Workshops",
            'image' => asset('images/card1colored.png'), 
            'alt'   => 'Hackathons & Workshops',
        ],
        [
            'title' => "Campus System<br>Projects",
            'image' => asset('images/card2colored.png'),
            'alt'   => 'Campus System Projects',
        ],
        [
            'title' => "Tech Talks &<br>Updates",
            'image' => asset('images/card3colored.png'),
            'alt'   => 'Tech Talks & Updates',
        ],
    ];
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $orgName }} — {{ $heroTitle }}</title>
    <style>
        :root {
            --accent: {{ $accent }};
            --bg-surface: rgba(255, 255, 255, 0.92);
            --bg-hover: #eff6ff;
            --border-color: #dbeafe;
            --text-main: #0f172a;
            --text-body: #1e293b;
            --text-muted: #475569;
        }

        *, *::before, *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: Arial, Helvetica, sans-serif;
        }

        body {
            background: linear-gradient(180deg, #eff6ff 0%, #e0edff 52%, #dbeafe 100%);
            color: var(--text-body);
            min-height: 100vh;
        }

        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 16px 40px;
           background: linear-gradient(180deg, #ffffff 0%, #f0f5ff 50%, #eff6ff 100%);
           /*background-color: linear-gradient(180deg, #eff6ff 0%, #e0edff 52%, #dbeafe 100%);*/
           /* the line between header and body|| border-bottom: 1px solid var(--border-color);*/
            backdrop-filter: blur(8px);
              border-bottom: none;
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
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: background-color 0.15s ease, transform 0.15s ease, filter 0.15s ease;
        }

        .btn-login {
            color: var(--accent);
            border: 1px solid var(--accent);
            background-color: transparent;
        }

        .btn-login:hover {
            background-color: var(--bg-hover);
        }

        .btn-signup,
        .btn-cta {
            color: #ffffff;
            background-color: var(--accent);
            border: 1px solid var(--accent);
        }

        .btn-signup:hover,
        .btn-cta:hover {
            filter: brightness(0.92);
        }

        .btn-cta {
            padding: 10px 22px;
            border-radius: 8px;
            margin-top: 4px;
        }

        .landing-container {
            max-width: 980px;
            margin: 0 auto;
            padding: 24px 24px 44px;
        }

        .hero {
            max-width: 800px;
            margin: 0 auto 24px;
            padding: 8px 16px;
            text-align: center;
        }

        .hero h1 {
            font-size: 35px;
            line-height: 1.2;
            margin-bottom: 12px;
            color: var(--text-main);
        }

        .hero p {
            font-size: 15px;
            line-height: 1.55;
            color: var(--text-muted);
            margin-bottom: 10px;
        }

        .feature-cards-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 20px;
        }

        .feature-card {
            background: linear-gradient(180deg, rgba(255, 255, 255, 0.88) 0%, #e7f0ff 100%);
            border: 1px solid #bfdbfe;
            border-radius: 14px;
            padding: 24px 18px;
            box-shadow: 0 8px 22px rgba(37, 99, 235, 0.08);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            gap: 12px;
            min-height: 175px;
            transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease, background 0.2s ease;
        }

        .feature-card:hover {
            background: linear-gradient(180deg, #eff6ff 0%, #dbeafe 100%);
            transform: translateY(-4px);
            box-shadow: 0 14px 28px rgba(37, 99, 235, 0.16);
            border-color: var(--accent);
        }

        .feature-card-img {
            width: 60px;
            height: 60px;
            object-fit: contain;
            display: block;
            transition: transform 0.2s ease;
        }

        .feature-card:hover .feature-card-img {
            transform: scale(1.06);
        }

        .feature-card-title {
            font-size: 18px;
            font-weight: 700;
            line-height: 1.25;
            color: #184887;
        }

        @media (max-width: 820px) {
            .feature-cards-grid {
                grid-template-columns: 1fr;
            }

            .hero h1 {
                font-size: 29px;
            }

            .navbar {
                padding: 14px 20px;
            }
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

        <div class="nav-actions">
            <a href="/login" class="btn btn-login">Log In</a>
            <a href="/signup" class="btn btn-signup">Sign Up</a>
        </div>
    </header>

    <main class="landing-container">
        <section class="hero">
            <h1>{{ $heroTitle }}</h1>
            <p>{{ $heroP1 }}</p>
            <p>{{ $heroP2 }}</p>
            <a href="/signup" class="btn btn-cta">Get Started</a>
        </section>

        <section class="feature-cards-grid" aria-label="Organization highlights">
            @foreach ($featureCards as $card)
                <article class="feature-card">
                    <img src="{{ $card['image'] }}" alt="{{ $card['alt'] }}" class="feature-card-img">
                    <h2 class="feature-card-title">{!! $card['title'] !!}</h2>
                </article>
            @endforeach
        </section>
    </main>

</body>
</html>