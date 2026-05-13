<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
    <title>@yield('title', 'FindMunaUkri | Jobs, Community, Interview Prep & Mock Tests')</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700;14..32,800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--bg-primary);
            color: var(--text-primary);
            transition: background 0.3s ease, color 0.2s ease;
            scroll-behavior: smooth;
        }

        /* ========== LIGHT / DARK MODERN THEME ========== */
        :root {
            --bg-primary: #f8fafc;
            --bg-secondary: #ffffff;
            --card-bg: #ffffff;
            --text-primary: #0f172a;
            --text-secondary: #475569;
            --text-muted: #64748b;
            --accent: #3b82f6;
            --accent-dark: #2563eb;
            --accent-glow: rgba(59,130,246,0.15);
            --border-light: #e2e8f0;
            --shadow-sm: 0 10px 25px -5px rgba(0,0,0,0.05), 0 8px 10px -6px rgba(0,0,0,0.02);
            --shadow-md: 0 20px 30px -12px rgba(0,0,0,0.1);
            --shadow-lg: 0 25px 40px -12px rgba(0,0,0,0.15);
            --gradient-primary: linear-gradient(120deg, #3b82f6, #a855f7);
            --gradient-hero: radial-gradient(circle at 10% 30%, rgba(59,130,246,0.08) 0%, rgba(168,85,247,0.03) 80%);
            --badge-bg: #eef2ff;
            --carousel-bg: #ffffff;
        }

        body.dark {
            --bg-primary: #0b1120;
            --bg-secondary: #111827;
            --card-bg: #1e293b;
            --text-primary: #f1f5f9;
            --text-secondary: #cbd5e1;
            --text-muted: #94a3b8;
            --accent: #60a5fa;
            --accent-dark: #3b82f6;
            --accent-glow: rgba(96,165,250,0.2);
            --border-light: #334155;
            --gradient-hero: radial-gradient(circle at 10% 30%, rgba(96,165,250,0.12) 0%, rgba(139,92,246,0.05) 90%);
            --badge-bg: #1e293b;
            --carousel-bg: #1e293b;
        }

        .container {
            max-width: 1280px;
            margin: 0 auto;
            padding: 0 2rem;
        }

        /* Glassmorphic Navbar */
        .navbar {
            position: sticky;
            top: 0;
            z-index: 100;
            backdrop-filter: blur(16px);
            background: rgba(var(--bg-secondary-rgb), 0.75);
            border-bottom: 1px solid var(--border-light);
            transition: all 0.3s;
        }
        :root { --bg-secondary-rgb: 255,255,255; }
        body.dark { --bg-secondary-rgb: 17,24,39; }

        .nav-container {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1rem 0;
            flex-wrap: wrap;
            gap: 1rem;
        }
        .logo {
            font-size: 1.9rem;
            font-weight: 800;
            background: var(--gradient-primary);
            background-clip: text;
            -webkit-background-clip: text;
            color: transparent;
            letter-spacing: -0.02em;
        }
        .nav-links {
            display: flex;
            gap: 2rem;
            align-items: center;
        }
        .nav-links a {
            text-decoration: none;
            color: var(--text-primary);
            font-weight: 500;
            transition: 0.2s;
        }
        .nav-links a:hover { color: var(--accent); }
        .theme-toggle {
            background: var(--card-bg);
            border: 1px solid var(--border-light);
            border-radius: 2.5rem;
            padding: 0.5rem 1.2rem;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 0.6rem;
            font-weight: 500;
            transition: 0.2s;
        }

        /* Hero section with carousel integration */
        .hero {
            padding: 3rem 0 4rem;
            background: var(--gradient-hero);
            position: relative;
            overflow: hidden;
        }
        .hero-grid {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 2rem;
        }
        .hero-content {
            flex: 1.2;
            min-width: 280px;
        }
        .hero-badge {
            background: var(--accent);
            color: white;
            padding: 0.3rem 1rem;
            border-radius: 40px;
            font-size: 0.85rem;
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            font-weight: 600;
            margin-bottom: 1.5rem;
        }
        .hero-content h1 {
            font-size: clamp(2.3rem, 5vw, 4rem);
            font-weight: 800;
            line-height: 1.2;
            margin-bottom: 1.2rem;
        }
        .gradient-text {
            background: var(--gradient-primary);
            background-clip: text;
            -webkit-background-clip: text;
            color: transparent;
        }
        .hero-desc {
            font-size: 1.1rem;
            color: var(--text-secondary);
            margin-bottom: 2rem;
            max-width: 540px;
        }
        .btn-group {
            display: flex;
            gap: 1rem;
            flex-wrap: wrap;
        }
        .btn-primary {
            background: var(--accent);
            color: white;
            border: none;
            padding: 0.85rem 2rem;
            border-radius: 60px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s;
            box-shadow: 0 4px 12px rgba(59,130,246,0.3);
        }
        .btn-primary:hover {
            background: var(--accent-dark);
            transform: translateY(-3px);
            box-shadow: 0 12px 20px -8px var(--accent);
        }
        .btn-outline {
            background: transparent;
            border: 1px solid var(--border-light);
            padding: 0.85rem 2rem;
            border-radius: 60px;
            font-weight: 500;
            cursor: pointer;
            transition: 0.2s;
        }
        .btn-outline:hover {
            border-color: var(--accent);
            color: var(--accent);
        }

        /* Carousel Container - Professional Cards */
        .carousel-section {
            margin: 2rem 0 3rem;
        }
        .swiper {
            width: 100%;
            padding: 1rem 0 2.5rem;
        }
        .swiper-slide {
            background: var(--carousel-bg);
            border-radius: 1.5rem;
            padding: 1.8rem;
            box-shadow: var(--shadow-sm);
            border: 1px solid var(--border-light);
            transition: transform 0.3s;
            height: auto;
        }
        .swiper-slide:hover {
            transform: translateY(-8px);
            box-shadow: var(--shadow-md);
            border-color: var(--accent);
        }
        .slide-icon {
            font-size: 2.2rem;
            color: var(--accent);
            margin-bottom: 1rem;
        }
        .slide-title {
            font-size: 1.4rem;
            font-weight: 700;
            margin-bottom: 0.75rem;
        }
        .slide-desc {
            color: var(--text-secondary);
            font-size: 0.9rem;
            margin-bottom: 1rem;
        }
        .slide-btn {
            background: none;
            border: none;
            color: var(--accent);
            font-weight: 600;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
        }

        /* Feature cards grid (Eye-catching) */
        .section {
            padding: 4rem 0;
        }
        .section-title {
            text-align: center;
            font-size: 2.2rem;
            font-weight: 700;
            margin-bottom: 1rem;
        }
        .section-sub {
            text-align: center;
            color: var(--text-muted);
            max-width: 680px;
            margin: 0 auto 3rem;
        }
        .cards-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 2rem;
        }
        .feature-card {
            background: var(--card-bg);
            border-radius: 2rem;
            padding: 2rem 1.5rem;
            border: 1px solid var(--border-light);
            transition: all 0.3s cubic-bezier(0.2, 0.9, 0.4, 1.1);
            backdrop-filter: blur(4px);
        }
        .feature-card:hover {
            transform: translateY(-12px);
            box-shadow: var(--shadow-lg);
            border-color: var(--accent);
        }
        .card-icon {
            width: 70px;
            height: 70px;
            background: var(--bg-primary);
            border-radius: 1.5rem;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            color: var(--accent);
            margin-bottom: 1.5rem;
        }

        /* Stats */
        .stats-banner {
            background: var(--card-bg);
            border-radius: 2rem;
            margin: 1rem 0;
            border: 1px solid var(--border-light);
        }
        .stats-grid {
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            padding: 2.5rem;
            gap: 2rem;
            text-align: center;
        }
        .stat-number {
            font-size: 2.8rem;
            font-weight: 800;
            color: var(--accent);
        }

        /* Community CTA */
        .community-cta {
            background: linear-gradient(125deg, var(--bg-secondary) 0%, var(--card-bg) 100%);
            border-radius: 2rem;
            padding: 3rem;
            margin: 2rem 0;
            border: 1px solid var(--border-light);
        }

        footer {
            background: var(--bg-secondary);
            border-top: 1px solid var(--border-light);
            padding: 3rem 0 2rem;
            margin-top: 3rem;
        }

        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(30px);}
            to { opacity: 1; transform: translateY(0);}
        }
        .reveal {
            opacity: 0;
            transform: translateY(25px);
            transition: all 0.7s ease;
        }
        .reveal.active {
            opacity: 1;
            transform: translateY(0);
        }

        @media (max-width: 800px) {
            .nav-container { flex-direction: column; }
            .stats-grid { flex-direction: column; gap: 1.5rem; }
        }
    </style>
    @stack('styles')
</head>
<body>
<nav class="navbar">
    <div class="container nav-container">
        <div class="logo">findmunaukri<span style="color: var(--accent);">.in</span></div>
        <div class="nav-links">
            <a href="#">Jobs</a><a href="#">Community</a><a href="#">Interview</a><a href="#">MCQ Tests</a><a href="#">Mocks</a>
            <div class="theme-toggle" id="darkModeToggle"><i class="fas fa-moon"></i><span>Theme</span></div>
        </div>
    </div>
</nav>

@yield('content')

<footer>
    <div class="container footer-grid" style="display: flex; justify-content: space-between; flex-wrap: wrap; gap: 2rem;">
        <div><div class="logo" style="font-size: 1.5rem;">findmunaukri.in</div><p style="margin-top: 0.5rem;">Empower your career journey.</p></div>
        <div><h4>Platform</h4><p>Jobs</p><p>Community</p><p>Interview Help</p><p>MCQ Tests</p><p>Mock Exams</p></div>
        <div><h4>Resources</h4><p>Blog</p><p>Success Stories</p><p>FAQ</p></div>
        <div><i class="fab fa-linkedin" style="font-size: 1.5rem; margin-right: 1rem;"></i><i class="fab fa-twitter" style="font-size: 1.5rem;"></i><p style="margin-top: 1rem;">© 2025 findmunaukri.in</p></div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
@stack('scripts')
</body>
</html>
