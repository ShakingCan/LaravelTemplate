<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SITE — Society of Information Technology Enthusiasts</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: Arial, Helvetica, sans-serif;
        }

        body {
            background-color: #f4f6f9;
            color: #1f2937;
        }

        /* Top Navbar */
        .navbar {
            display: flex;
            justify-content: space-between;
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
        }

        .brand-name {
            font-size: 20px;
            font-weight: 700;
            letter-spacing: 0.5px;
        }

        .nav-actions {
            display: flex;
            gap: 12px;
        }

        .btn {
            text-decoration: none;
            padding: 8px 18px;
            border-radius: 6px;
            font-size: 14px;
            font-weight: 600;
        }

        .btn-login {
            color: #2563eb;
            border: 1px solid #2563eb;
            background-color: transparent;
        }

        .btn-login:hover {
            background-color: #eff6ff;
        }

        .btn-signup {
            color: #ffffff;
            background-color: #2563eb;
            border: 1px solid #2563eb;
        }

        .btn-signup:hover {
            background-color: #1d4ed8;
        }

        /* Main Content */
        .hero {
            max-width: 820px;
            margin: 80px auto;
            padding: 0 24px;
            text-align: center;
        }

        .hero h1 {
            font-size: 36px;
            margin-bottom: 16px;
            color: #111827;
        }

        .hero p {
            font-size: 16px;
            line-height: 1.6;
            color: #4b5563;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>

    <header class="navbar">
        <a href="/" class="brand">
            <div class="logo-box">&lt;/&gt;</div>
            <span class="brand-name">SITE Org</span>
        </a>

        <div class="nav-actions">
            <a href="/login" class="btn btn-login">Log In</a>
            <a href="/signup" class="btn btn-signup">Sign Up</a>
        </div>
    </header>

    <main class="hero">
        <h1>Society of Information Technology Enthusiasts</h1>
        <p>
            Welcome to the official student portal of our college IT organization. We bring together
            student developers, network administrators, UI/UX designers, and tech builders to collaborate
            on hackathons, coding workshops, and campus system projects.
        </p>
        <p>
            Log in or register an account to view upcoming tech talks, access meeting minutes,
            track organization events, and stay updated with announcements from your student officers.
        </p>
    </main>

</body>
</html>