<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Smart SMS — Pro Academic &amp; Student Course Platform</title>
    <style>
        :root {
            --bg-dark: #050811;
            --bg-card: #0c1222;
            --bg-card-2: #121c36;
            --primary: #3b82f6;
            --primary-soft: rgba(59, 130, 246, 0.14);
            --violet: #8b5cf6;
            --emerald: #10b981;
            --amber: #f59e0b;
            --rose: #f43f5e;
            --text-main: #f8fafc;
            --text-sub: #94a3b8;
            --line: rgba(148, 163, 184, 0.15);
            --line-bright: rgba(96, 165, 250, 0.48);
            --radius: 18px;
            --ease: cubic-bezier(0.22, 1, 0.36, 1);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
            background: var(--bg-dark);
            color: var(--text-main);
            line-height: 1.65;
            overflow-x: hidden;
        }

        .aurora-layer {
            position: fixed;
            inset: 0;
            z-index: -2;
            overflow: hidden;
            pointer-events: none;
        }

        .blob {
            position: absolute;
            border-radius: 50%;
            filter: blur(125px);
            opacity: 0.28;
            animation: floatBlob 16s ease-in-out infinite alternate;
        }

        .blob-a {
            width: 560px;
            height: 560px;
            background: radial-gradient(circle, #2563eb, transparent 70%);
            top: -150px;
            left: -130px;
        }

        .blob-b {
            width: 500px;
            height: 500px;
            background: radial-gradient(circle, #7c3aed, transparent 70%);
            top: 28%;
            right: -150px;
            animation-delay: -5s;
        }

        .blob-c {
            width: 460px;
            height: 460px;
            background: radial-gradient(circle, #059669, transparent 70%);
            bottom: -160px;
            left: 30%;
            animation-delay: -10s;
        }

        @keyframes floatBlob {
            0% { transform: translate(0, 0) scale(1); }
            100% { transform: translate(45px, 35px) scale(1.12); }
        }

        .grid-bg {
            position: fixed;
            inset: 0;
            z-index: -1;
            background-image:
                linear-gradient(to right, rgba(255, 255, 255, 0.025) 1px, transparent 1px),
                linear-gradient(to bottom, rgba(255, 255, 255, 0.025) 1px, transparent 1px);
            background-size: 46px 46px;
            mask-image: radial-gradient(ellipse at center, #000 35%, transparent 88%);
            pointer-events: none;
        }

        .top-progress {
            position: fixed;
            top: 0;
            left: 0;
            height: 3px;
            width: 0%;
            background: linear-gradient(90deg, #3b82f6, #8b5cf6, #10b981);
            z-index: 2000;
        }

        .nav-wrap {
            position: sticky;
            top: 14px;
            z-index: 1000;
            max-width: 1220px;
            margin: 14px auto 0;
            padding: 0 20px;
        }

        .navbar {
            background: rgba(12, 18, 34, 0.85);
            backdrop-filter: blur(18px);
            border: 1px solid var(--line);
            border-radius: 16px;
            padding: 12px 22px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 16px 42px rgba(0, 0, 0, 0.45);
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 10px;
            color: var(--text-main);
            text-decoration: none;
            font-weight: 800;
            font-size: 1.12rem;
        }

        .brand-mark {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            background: linear-gradient(135deg, #3b82f6, #8b5cf6);
            display: grid;
            place-items: center;
            font-weight: 900;
            box-shadow: 0 0 22px rgba(59, 130, 246, 0.45);
        }

        .nav-tabs {
            display: flex;
            gap: 6px;
            list-style: none;
            background: rgba(5, 8, 17, 0.65);
            padding: 5px;
            border-radius: 11px;
            border: 1px solid var(--line);
        }

        .nav-tab {
            background: transparent;
            border: none;
            color: var(--text-sub);
            font-size: 0.88rem;
            font-weight: 600;
            padding: 8px 18px;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.25s var(--ease);
        }

        .nav-tab:hover {
            color: var(--text-main);
        }

        .nav-tab.active {
            background: linear-gradient(135deg, rgba(59, 130, 246, 0.25), rgba(139, 92, 246, 0.25));
            color: #fff;
            box-shadow: inset 0 0 0 1px rgba(96, 165, 250, 0.45);
        }

        .nav-actions {
            display: flex;
            gap: 10px;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 9px 18px;
            border-radius: 10px;
            font-size: 0.88rem;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            border: 1px solid transparent;
            transition: all 0.3s var(--ease);
        }

        .btn-ghost {
            background: rgba(255, 255, 255, 0.03);
            color: var(--text-main);
            border-color: var(--line);
        }

        .btn-ghost:hover {
            border-color: #60a5fa;
            background: rgba(59, 130, 246, 0.14);
            transform: translateY(-2px);
        }

        .btn-primary {
            background: linear-gradient(135deg, #3b82f6, #4f46e5);
            color: #fff;
            box-shadow: 0 8px 24px rgba(59, 130, 246, 0.4);
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 30px rgba(59, 130, 246, 0.65);
        }

        .btn-sm {
            padding: 6px 13px;
            font-size: 0.8rem;
            border-radius: 8px;
        }

        .burger {
            display: none;
            background: var(--bg-card-2);
            color: #fff;
            border: 1px solid var(--line);
            border-radius: 9px;
            padding: 7px 12px;
            font-size: 1.1rem;
            cursor: pointer;
        }

        .page-view {
            display: none;
        }

        .page-view.active {
            display: block;
            animation: pageIn 0.5s var(--ease) forwards;
        }

        @keyframes pageIn {
            from {
                opacity: 0;
                transform: translateY(18px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .container {
            max-width: 1220px;
            margin: 0 auto;
            padding: 50px 24px 76px;
        }

        .hero {
            display: grid;
            grid-template-columns: 1.08fr 0.92fr;
            gap: 38px;
            align-items: center;
            min-height: 68vh;
        }

        .eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 6px 14px;
            border-radius: 999px;
            background: var(--primary-soft);
            border: 1px solid rgba(96, 165, 250, 0.35);
            color: #93c5fd;
            font-size: 0.8rem;
            font-weight: 600;
            margin-bottom: 16px;
        }

        .dot-live {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: var(--emerald);
            animation: pulseDot 2s infinite;
        }

        @keyframes pulseDot {
            0% { box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.75); }
            70% { box-shadow: 0 0 0 8px rgba(16, 185, 129, 0); }
            100% { box-shadow: 0 0 0 0 rgba(16, 185, 129, 0); }
        }

        .hero h1 {
            font-size: clamp(2.15rem, 4.3vw, 3.45rem);
            line-height: 1.12;
            font-weight: 800;
            letter-spacing: -0.03em;
            margin-bottom: 16px;
        }

        .grad-text {
            background: linear-gradient(120deg, #60a5fa, #a78bfa, #34d399);
            background-size: 200% auto;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            animation: shine 5s linear infinite;
        }

        @keyframes shine {
            to { background-position: 200% center; }
        }

        .hero p {
            color: var(--text-sub);
            font-size: 1rem;
            max-width: 560px;
            margin-bottom: 24px;
        }

        .hero-btns {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 28px;
        }

        .hero-metrics {
            display: flex;
            flex-wrap: wrap;
            gap: 26px;
            padding-top: 18px;
            border-top: 1px solid var(--line);
            color: var(--text-sub);
            font-size: 0.82rem;
        }

        .hero-metrics strong {
            display: block;
            color: var(--text-main);
            font-size: 1.12rem;
        }

        .preview-panel {
            background: linear-gradient(160deg, rgba(18, 28, 54, 0.94), rgba(9, 14, 28, 0.97));
            border: 1px solid rgba(96, 165, 250, 0.25);
            border-radius: 22px;
            padding: 22px;
            box-shadow: 0 28px 70px rgba(0, 0, 0, 0.55);
            transition: transform 0.2s ease-out;
        }

        .panel-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-bottom: 12px;
            margin-bottom: 14px;
            border-bottom: 1px solid var(--line);
            font-size: 0.84rem;
        }

        .student-course-card {
            background: rgba(5, 8, 17, 0.72);
            border: 1px solid var(--line);
            border-radius: 13px;
            padding: 11px 14px;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            transition: border-color 0.25s ease, transform 0.25s ease;
        }

        .student-course-card:hover {
            border-color: var(--line-bright);
            transform: translateX(4px);
        }

        .avatar-circle {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            background: linear-gradient(135deg, rgba(59, 130, 246, 0.25), rgba(139, 92, 246, 0.25));
            border: 1px solid rgba(96, 165, 250, 0.35);
            display: grid;
            place-items: center;
            font-weight: 700;
            font-size: 0.82rem;
            color: #93c5fd;
            flex-shrink: 0;
        }

        .course-pill {
            font-size: 0.72rem;
            font-weight: 600;
            padding: 4px 10px;
            border-radius: 999px;
            background: rgba(16, 185, 129, 0.14);
            color: #34d399;
            border: 1px solid rgba(16, 185, 129, 0.3);
            white-space: nowrap;
        }

        .course-pill.violet {
            background: rgba(139, 92, 246, 0.16);
            color: #c4b5fd;
            border-color: rgba(139, 92, 246, 0.35);
        }

        .course-pill.amber {
            background: rgba(245, 158, 11, 0.15);
            color: #fcd34d;
            border-color: rgba(245, 158, 11, 0.35);
        }

        .course-pill.rose {
            background: rgba(244, 63, 94, 0.15);
            color: #fda4af;
            border-color: rgba(244, 63, 94, 0.35);
        }

        .block-space {
            margin-top: 56px;
        }

        .sec-head {
            text-align: center;
            max-width: 680px;
            margin: 0 auto 38px;
        }

        .sec-head h2 {
            font-size: clamp(1.75rem, 3.1vw, 2.45rem);
            font-weight: 800;
            margin-bottom: 10px;
        }

        .sec-head p {
            color: var(--text-sub);
        }

        .grid-3 {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 24px;
        }

        .grid-2 {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
        }

        .course-media-card {
            background: var(--bg-card);
            border: 1px solid var(--line);
            border-radius: var(--radius);
            overflow: hidden;
            display: flex;
            flex-direction: column;
            transition: transform 0.35s var(--ease), border-color 0.35s ease, box-shadow 0.35s ease;
        }

        .course-media-card:hover {
            transform: translateY(-8px);
            border-color: var(--line-bright);
            box-shadow: 0 22px 45px rgba(0, 0, 0, 0.45);
        }

        .course-banner {
            position: relative;
            width: 100%;
            height: 175px;
            overflow: hidden;
            border-bottom: 1px solid var(--line);
        }

        .course-banner svg {
            width: 100%;
            height: 100%;
            display: block;
            transition: transform 0.5s var(--ease);
        }

        .course-media-card:hover .course-banner svg {
            transform: scale(1.06);
        }

        .banner-tag {
            position: absolute;
            top: 12px;
            left: 12px;
            background: rgba(5, 8, 17, 0.78);
            backdrop-filter: blur(8px);
            border: 1px solid rgba(255, 255, 255, 0.14);
            color: #f8fafc;
            font-size: 0.72rem;
            font-weight: 700;
            padding: 4px 10px;
            border-radius: 999px;
        }

        .course-body {
            padding: 20px 22px 22px;
            display: flex;
            flex-direction: column;
            flex: 1;
        }

        .course-body h3 {
            font-size: 1.12rem;
            margin-bottom: 8px;
        }

        .course-body p {
            color: var(--text-sub);
            font-size: 0.89rem;
            margin-bottom: 14px;
            flex: 1;
        }

        .course-students-line {
            font-size: 0.8rem;
            color: #93c5fd;
            background: rgba(59, 130, 246, 0.1);
            border: 1px solid rgba(59, 130, 246, 0.22);
            padding: 7px 11px;
            border-radius: 9px;
            margin-bottom: 14px;
        }

        .course-foot {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding-top: 12px;
            border-top: 1px solid var(--line);
            font-size: 0.8rem;
            color: var(--text-sub);
        }

        .spot-card {
            background: var(--bg-card);
            border: 1px solid var(--line);
            border-radius: var(--radius);
            padding: 24px;
            position: relative;
            overflow: hidden;
            transition: transform 0.35s var(--ease), border-color 0.35s ease;
        }

        .spot-card::before {
            content: "";
            position: absolute;
            inset: 0;
            background: radial-gradient(320px circle at var(--mx, 50%) var(--my, 50%), rgba(96, 165, 250, 0.14), transparent 60%);
            opacity: 0;
            transition: opacity 0.3s ease;
            pointer-events: none;
        }

        .spot-card:hover::before {
            opacity: 1;
        }

        .spot-card:hover {
            transform: translateY(-6px);
            border-color: var(--line-bright);
        }

        .icon-sq {
            width: 42px;
            height: 42px;
            border-radius: 11px;
            background: var(--primary-soft);
            border: 1px solid rgba(96, 165, 250, 0.3);
            display: grid;
            place-items: center;
            font-weight: 800;
            color: #93c5fd;
            margin-bottom: 14px;
        }

        .spot-card h3 {
            font-size: 1.1rem;
            margin-bottom: 8px;
        }

        .spot-card p {
            color: var(--text-sub);
            font-size: 0.9rem;
        }

        .roster-box {
            background: var(--bg-card);
            border: 1px solid var(--line);
            border-radius: var(--radius);
            padding: 24px;
        }

        .controls-bar {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            align-items: center;
            gap: 14px;
            margin-bottom: 20px;
        }

        .search-input {
            background: var(--bg-dark);
            border: 1px solid var(--line);
            color: var(--text-main);
            padding: 9px 14px;
            border-radius: 10px;
            font-size: 0.86rem;
            min-width: 240px;
            outline: none;
        }

        .search-input:focus {
            border-color: #60a5fa;
        }

        .filter-pills {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }

        .f-btn {
            background: var(--bg-dark);
            color: var(--text-sub);
            border: 1px solid var(--line);
            padding: 7px 14px;
            border-radius: 9px;
            font-size: 0.82rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.25s ease;
        }

        .f-btn.active {
            background: var(--primary);
            color: #fff;
            border-color: var(--primary);
        }

        .roster-item {
            background: rgba(5, 8, 17, 0.68);
            border: 1px solid var(--line);
            border-radius: 14px;
            padding: 15px 16px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 14px;
            transition: border-color 0.25s ease, transform 0.25s ease;
        }

        .roster-item:hover {
            border-color: rgba(96, 165, 250, 0.4);
            transform: translateY(-2px);
        }

        .course-thumb-mini {
            width: 54px;
            height: 54px;
            border-radius: 12px;
            overflow: hidden;
            flex-shrink: 0;
            border: 1px solid rgba(255, 255, 255, 0.12);
        }

        .course-thumb-mini svg {
            width: 100%;
            height: 100%;
            display: block;
        }

        .roster-item .meta {
            font-size: 0.8rem;
            color: var(--text-sub);
            margin-top: 2px;
        }

        .roster-item .course-taken {
            font-size: 0.84rem;
            color: #93c5fd;
            font-weight: 600;
            margin-top: 3px;
        }

        .module-row {
            background: var(--bg-card);
            border: 1px solid var(--line);
            border-radius: 14px;
            padding: 18px 20px;
            display: flex;
            align-items: flex-start;
            gap: 16px;
        }

        .step-badge {
            background: var(--primary-soft);
            color: #93c5fd;
            border: 1px solid rgba(96, 165, 250, 0.3);
            font-weight: 800;
            font-size: 0.82rem;
            padding: 6px 10px;
            border-radius: 9px;
            flex-shrink: 0;
        }

        .modal-bg {
            position: fixed;
            inset: 0;
            background: rgba(3, 6, 15, 0.82);
            backdrop-filter: blur(8px);
            display: none;
            align-items: center;
            justify-content: center;
            padding: 20px;
            z-index: 2500;
        }

        .modal-bg.open {
            display: flex;
        }

        .syllabus-box {
            width: 100%;
            max-width: 520px;
            background: var(--bg-card);
            border: 1px solid var(--line-bright);
            border-radius: 20px;
            padding: 26px;
            box-shadow: 0 28px 80px rgba(0, 0, 0, 0.65);
            animation: pageIn 0.3s var(--ease);
        }

        .syllabus-list {
            margin: 14px 0 20px;
            padding-left: 18px;
            color: var(--text-sub);
            font-size: 0.9rem;
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .cta-box {
            margin-top: 48px;
            background: linear-gradient(135deg, rgba(37, 99, 235, 0.22), rgba(139, 92, 246, 0.16));
            border: 1px solid rgba(96, 165, 250, 0.35);
            border-radius: var(--radius);
            padding: 32px;
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            align-items: center;
            gap: 18px;
        }

        footer {
            border-top: 1px solid var(--line);
            background: rgba(8, 12, 24, 0.92);
            padding: 40px 24px 24px;
            color: var(--text-sub);
            font-size: 0.85rem;
        }

        .footer-inner {
            max-width: 1220px;
            margin: 0 auto;
        }

        .footer-grid {
            display: grid;
            grid-template-columns: 1.4fr 1fr 1fr 1fr;
            gap: 28px;
            padding-bottom: 28px;
            border-bottom: 1px solid var(--line);
            margin-bottom: 20px;
        }

        .footer-grid h4 {
            color: var(--text-main);
            font-size: 0.92rem;
            margin-bottom: 10px;
        }

        .footer-links {
            list-style: none;
            display: flex;
            flex-direction: column;
            gap: 7px;
        }

        .footer-links a,
        .footer-links button {
            background: none;
            border: none;
            padding: 0;
            color: var(--text-sub);
            text-decoration: none;
            font-size: 0.84rem;
            cursor: pointer;
            text-align: left;
        }

        .footer-links a:hover,
        .footer-links button:hover {
            color: #60a5fa;
        }

        @media (max-width: 960px) {
            .hero,
            .grid-3,
            .grid-2,
            .footer-grid {
                grid-template-columns: 1fr;
            }
            .hero {
                min-height: auto;
            }
        }

        @media (max-width: 768px) {
            .burger {
                display: inline-block;
            }
            .navbar {
                flex-wrap: wrap;
            }
            .nav-tabs,
            .nav-actions {
                display: none;
                width: 100%;
                flex-direction: column;
                margin-top: 12px;
            }
            .navbar.open .nav-tabs,
            .navbar.open .nav-actions {
                display: flex;
            }
        }
    </style>
</head>
<body>

    <div class="aurora-layer">
        <div class="blob blob-a"></div>
        <div class="blob blob-b"></div>
        <div class="blob blob-c"></div>
    </div>
    <div class="grid-bg"></div>
    <div class="top-progress" id="topProgress"></div>

    <div class="nav-wrap">
        <header class="navbar" id="navbar">
            <a href="#home" class="brand" onclick="showView('home')">
                <span class="brand-mark">S</span>
                <span>Smart SMS</span>
            </a>

            <ul class="nav-tabs">
                <li><button class="nav-tab active" data-view="home" onclick="showView('home')">Home</button></li>
                <li><button class="nav-tab" data-view="about" onclick="showView('about')">About</button></li>
                <li><button class="nav-tab" data-view="features" onclick="showView('features')">Features</button></li>
            </ul>

            <div class="nav-actions">
                <a href="/login" class="btn btn-ghost">Login</a>
                <a href="/register" class="btn btn-primary">Register</a>
            </div>

            <button class="burger" onclick="toggleBurger()">☰</button>
        </header>
    </div>

    <!-- PAGE 1: HOME -->
    <main class="page-view active" id="view-home">
        <div class="container">
            <div class="hero">
                <div>
                    <div class="eyebrow">
                        <span class="dot-live"></span>
                        <span>Academic Portal • Student &amp; Course Directory</span>
                    </div>

                    <h1>
                        Manage Students &amp; <span class="grad-text">Enrolled Courses</span> Like a Pro
                    </h1>

                    <p>
                        Smart SMS tracks every student, the exact course they are studying,
                        their active or inactive status, and role-based access—connected seamlessly
                        with Register, Login, and Dashboard workflows.
                    </p>

                    <div class="hero-btns">
                        <a href="/register" class="btn btn-primary">Register Account →</a>
                        <a href="/login" class="btn btn-ghost">Login</a>
                        <button class="btn btn-ghost" onclick="showView('about')">View Student Courses</button>
                    </div>

                    <div class="hero-metrics">
                        <div>
                            <strong data-num="12">0</strong>
                            <span>Active Students</span>
                        </div>
                        <div>
                            <strong data-num="6">0</strong>
                            <span>Visual Course Tracks</span>
                        </div>
                        <div>
                            <strong data-num="3">0</strong>
                            <span>Protected Roles</span>
                        </div>
                        <div>
                            <strong data-num="100">0</strong>
                            <span>Laravel &amp; MySQL Ready</span>
                        </div>
                    </div>
                </div>

                <div class="preview-panel" id="heroCard">
                    <div class="panel-top">
                        <strong>Who Is Taking Which Course</strong>
                        <span style="color:#34d399; font-size:0.78rem; font-weight:600;">● Live Enrollments</span>
                    </div>

                    <div class="student-course-card">
                        <div style="display:flex; align-items:center; gap:10px;">
                            <div class="avatar-circle">AK</div>
                            <div>
                                <div style="font-weight:700; font-size:0.88rem;">Ayesha Khan</div>
                                <div style="font-size:0.74rem; color:var(--text-sub);">Batch 2026 • Active</div>
                            </div>
                        </div>
                        <span class="course-pill">Full-Stack Laravel</span>
                    </div>

                    <div class="student-course-card">
                        <div style="display:flex; align-items:center; gap:10px;">
                            <div class="avatar-circle">BA</div>
                            <div>
                                <div style="font-weight:700; font-size:0.88rem;">Bilal Ahmed</div>
                                <div style="font-size:0.74rem; color:var(--text-sub);">Batch 2026 • Active</div>
                            </div>
                        </div>
                        <span class="course-pill violet">Bootstrap 5 &amp; UI</span>
                    </div>

                    <div class="student-course-card">
                        <div style="display:flex; align-items:center; gap:10px;">
                            <div class="avatar-circle">ZF</div>
                            <div>
                                <div style="font-weight:700; font-size:0.88rem;">Zainab Fatima</div>
                                <div style="font-size:0.74rem; color:var(--text-sub);">Batch 2026 • Active</div>
                            </div>
                        </div>
                        <span class="course-pill amber">MySQL &amp; Eloquent</span>
                    </div>

                    <div class="student-course-card">
                        <div style="display:flex; align-items:center; gap:10px;">
                            <div class="avatar-circle">HT</div>
                            <div>
                                <div style="font-weight:700; font-size:0.88rem;">Hamza Tariq</div>
                                <div style="font-size:0.74rem; color:var(--text-sub);">Batch 2026 • Active</div>
                            </div>
                        </div>
                        <span class="course-pill rose">Core PHP &amp; APIs</span>
                    </div>

                    <div class="student-course-card" style="margin-bottom:0;">
                        <div style="display:flex; align-items:center; gap:10px;">
                            <div class="avatar-circle">MM</div>
                            <div>
                                <div style="font-weight:700; font-size:0.88rem;">Mahnoor Malik</div>
                                <div style="font-size:0.74rem; color:var(--text-sub);">Batch 2026 • Active</div>
                            </div>
                        </div>
                        <span class="course-pill">Laravel Auth &amp; Gates</span>
                    </div>
                </div>
            </div>

            <div class="block-space">
                <div class="sec-head">
                    <div class="eyebrow">Visual Course Catalog</div>
                    <h2>Courses &amp; Enrolled Students</h2>
                    <p>
                        Each course card displays its dedicated visual artwork, core topics,
                        and the students currently enrolled in that track.
                    </p>
                </div>

                <div class="grid-3">
                    <div class="course-media-card">
                        <div class="course-banner">
                            <span class="banner-tag">Backend &amp; MVC</span>
                            <svg viewBox="0 0 400 180" xmlns="http://www.w3.org/2000/svg">
                                <defs>
                                    <linearGradient id="gradLaravel" x1="0%" y1="0%" x2="100%" y2="100%">
                                        <stop offset="0%" stop-color="#1e1b4b"/>
                                        <stop offset="50%" stop-color="#312e81"/>
                                        <stop offset="100%" stop-color="#be123c"/>
                                    </linearGradient>
                                </defs>
                                <rect width="400" height="180" fill="url(#gradLaravel)"/>
                                <circle cx="330" cy="40" r="70" fill="#f43f5e" opacity="0.22"/>
                                <rect x="34" y="34" width="210" height="112" rx="12" fill="#090d1a" stroke="#6366f1" stroke-opacity="0.5"/>
                                <circle cx="50" cy="48" r="4" fill="#ef4444"/>
                                <circle cx="62" cy="48" r="4" fill="#f59e0b"/>
                                <circle cx="74" cy="48" r="4" fill="#10b981"/>
                                <rect x="48" y="66" width="110" height="8" rx="4" fill="#818cf8"/>
                                <rect x="48" y="82" width="165" height="7" rx="3.5" fill="#475569"/>
                                <rect x="48" y="96" width="140" height="7" rx="3.5" fill="#fb7185"/>
                                <rect x="48" y="110" width="120" height="7" rx="3.5" fill="#34d399"/>
                                <polygon points="315,58 355,80 355,124 315,146 275,124 275,80" fill="none" stroke="#fda4af" stroke-width="3"/>
                                <text x="315" y="108" text-anchor="middle" fill="#fff" font-family="Segoe UI, sans-serif" font-weight="800" font-size="16">MVC</text>
                            </svg>
                        </div>
                        <div class="course-body">
                            <h3>Full-Stack Laravel Development</h3>
                            <p>Master routing, controllers, Blade templating, Eloquent ORM, migrations, and middleware architecture.</p>
                            <div class="course-students-line">
                                <strong>Enrolled:</strong> Ayesha Khan, Mahnoor Malik, Sana Javed
                            </div>
                            <div class="course-foot">
                                <span>12 Modules • Project Based</span>
                                <button class="btn btn-ghost btn-sm" onclick="openSyllabus('laravel')">View Syllabus</button>
                            </div>
                        </div>
                    </div>

                    <div class="course-media-card">
                        <div class="course-banner">
                            <span class="banner-tag">Frontend &amp; Design</span>
                            <svg viewBox="0 0 400 180" xmlns="http://www.w3.org/2000/svg">
                                <defs>
                                    <linearGradient id="gradUI" x1="0%" y1="0%" x2="100%" y2="100%">
                                        <stop offset="0%" stop-color="#0f172a"/>
                                        <stop offset="50%" stop-color="#1d4ed8"/>
                                        <stop offset="100%" stop-color="#7c3aed"/>
                                    </linearGradient>
                                </defs>
                                <rect width="400" height="180" fill="url(#gradUI)"/>
                                <circle cx="70" cy="150" r="80" fill="#38bdf8" opacity="0.2"/>
                                <rect x="42" y="30" width="180" height="120" rx="12" fill="#0b1224" stroke="#60a5fa" stroke-opacity="0.5"/>
                                <rect x="56" y="46" width="68" height="36" rx="7" fill="#2563eb"/>
                                <rect x="134" y="46" width="72" height="36" rx="7" fill="#7c3aed"/>
                                <rect x="56" y="92" width="150" height="42" rx="7" fill="#1e293b"/>
                                <rect x="242" y="48" width="116" height="86" rx="12" fill="#0b1224" stroke="#a78bfa" stroke-opacity="0.55"/>
                                <circle cx="300" cy="82" r="16" fill="#38bdf8" fill-opacity="0.25" stroke="#38bdf8" stroke-width="2"/>
                                <rect x="266" y="108" width="68" height="8" rx="4" fill="#c4b5fd"/>
                            </svg>
                        </div>
                        <div class="course-body">
                            <h3>Bootstrap 5 &amp; Responsive UI</h3>
                            <p>Build modern admin dashboards, glassmorphic interfaces, responsive grids, and interactive components.</p>
                            <div class="course-students-line">
                                <strong>Enrolled:</strong> Bilal Ahmed, Hira Siddiqui, Eman Zahra
                            </div>
                            <div class="course-foot">
                                <span>10 Modules • UI Labs</span>
                                <button class="btn btn-ghost btn-sm" onclick="openSyllabus('ui')">View Syllabus</button>
                            </div>
                        </div>
                    </div>

                    <div class="course-media-card">
                        <div class="course-banner">
                            <span class="banner-tag">Database &amp; APIs</span>
                            <svg viewBox="0 0 400 180" xmlns="http://www.w3.org/2000/svg">
                                <defs>
                                    <linearGradient id="gradDB" x1="0%" y1="0%" x2="100%" y2="100%">
                                        <stop offset="0%" stop-color="#064e3b"/>
                                        <stop offset="55%" stop-color="#0f766e"/>
                                        <stop offset="100%" stop-color="#1e3a8a"/>
                                    </linearGradient>
                                </defs>
                                <rect width="400" height="180" fill="url(#gradDB)"/>
                                <ellipse cx="120" cy="54" rx="56" ry="16" fill="#10b981" fill-opacity="0.3" stroke="#6ee7b7" stroke-width="2"/>
                                <path d="M64 54 v34 c0 9 25 16 56 16 s56-7 56-16 V54" fill="none" stroke="#6ee7b7" stroke-width="2"/>
                                <path d="M64 88 v34 c0 9 25 16 56 16 s56-7 56-16 V88" fill="none" stroke="#6ee7b7" stroke-width="2"/>
                                <rect x="215" y="40" width="145" height="100" rx="12" fill="#071318" stroke="#34d399" stroke-opacity="0.5"/>
                                <rect x="232" y="58" width="90" height="8" rx="4" fill="#34d399"/>
                                <rect x="232" y="76" width="110" height="7" rx="3.5" fill="#94a3b8"/>
                                <rect x="232" y="92" width="80" height="7" rx="3.5" fill="#fbbf24"/>
                                <rect x="232" y="108" width="100" height="7" rx="3.5" fill="#60a5fa"/>
                            </svg>
                        </div>
                        <div class="course-body">
                            <h3>MySQL, PHP &amp; Eloquent ORM</h3>
                            <p>Design relational tables, foreign keys, soft deletes, search queries, pagination, and secure REST endpoints.</p>
                            <div class="course-students-line">
                                <strong>Enrolled:</strong> Zainab Fatima, Hamza Tariq, Usama Raza
                            </div>
                            <div class="course-foot">
                                <span>11 Modules • Schema Design</span>
                                <button class="btn btn-ghost btn-sm" onclick="openSyllabus('db')">View Syllabus</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- PAGE 2: ABOUT -->
    <section class="page-view" id="view-about">
        <div class="container">
            <div class="sec-head">
                <div class="eyebrow">About Platform &amp; Student Roster</div>
                <h2>Student &amp; Course Enrollment Directory</h2>
                <p>
                    Inspect every student along with their course thumbnail, enrolled track,
                    email address, and live search or category filter.
                </p>
            </div>

            <div class="roster-box">
                <div class="controls-bar">
                    <div>
                        <h3 style="font-size:1.15rem;">Enrolled Students &amp; Their Courses</h3>
                        <p style="font-size:0.84rem; color:var(--text-sub);">Search by student name or filter by course category</p>
                    </div>

                    <div style="display:flex; flex-wrap:wrap; gap:10px; align-items:center;">
                        <input type="text" id="rosterSearch" class="search-input" placeholder="Search student or course..." oninput="applyRosterFilter()">
                        <div class="filter-pills">
                            <button class="f-btn active" data-filter="all" onclick="setRosterTrack('all', this)">All</button>
                            <button class="f-btn" data-filter="laravel" onclick="setRosterTrack('laravel', this)">Laravel</button>
                            <button class="f-btn" data-filter="ui" onclick="setRosterTrack('ui', this)">UI &amp; Bootstrap</button>
                            <button class="f-btn" data-filter="db" onclick="setRosterTrack('db', this)">MySQL &amp; PHP</button>
                        </div>
                    </div>
                </div>

                <div class="grid-2" id="rosterCards">
                    <div class="roster-item" data-track="laravel" data-text="ayesha khan full-stack laravel development">
                        <div style="display:flex; align-items:center; gap:14px;">
                            <div class="course-thumb-mini">
                                <svg viewBox="0 0 60 60"><rect width="60" height="60" fill="#312e81"/><text x="30" y="35" text-anchor="middle" fill="#fda4af" font-weight="800" font-size="14" font-family="sans-serif">LV</text></svg>
                            </div>
                            <div>
                                <div style="font-weight:700; font-size:0.95rem;">Ayesha Khan</div>
                                <div class="course-taken">Taking: Full-Stack Laravel Development</div>
                                <div class="meta">ayesha.khan@tsdev.edu.pk • Status: Active</div>
                            </div>
                        </div>
                        <span class="course-pill">Laravel</span>
                    </div>

                    <div class="roster-item" data-track="ui" data-text="bilal ahmed bootstrap 5 responsive ui">
                        <div style="display:flex; align-items:center; gap:14px;">
                            <div class="course-thumb-mini">
                                <svg viewBox="0 0 60 60"><rect width="60" height="60" fill="#1d4ed8"/><text x="30" y="35" text-anchor="middle" fill="#bfdbfe" font-weight="800" font-size="14" font-family="sans-serif">UI</text></svg>
                            </div>
                            <div>
                                <div style="font-weight:700; font-size:0.95rem;">Bilal Ahmed</div>
                                <div class="course-taken">Taking: Bootstrap 5 &amp; Responsive UI</div>
                                <div class="meta">bilal.ahmed@tsdev.edu.pk • Status: Active</div>
                            </div>
                        </div>
                        <span class="course-pill violet">UI &amp; Bootstrap</span>
                    </div>

                    <div class="roster-item" data-track="db" data-text="zainab fatima mysql eloquent orm">
                        <div style="display:flex; align-items:center; gap:14px;">
                            <div class="course-thumb-mini">
                                <svg viewBox="0 0 60 60"><rect width="60" height="60" fill="#065f46"/><text x="30" y="35" text-anchor="middle" fill="#6ee7b7" font-weight="800" font-size="14" font-family="sans-serif">DB</text></svg>
                            </div>
                            <div>
                                <div style="font-weight:700; font-size:0.95rem;">Zainab Fatima</div>
                                <div class="course-taken">Taking: MySQL Database &amp; Eloquent ORM</div>
                                <div class="meta">zainab.fatima@tsdev.edu.pk • Status: Active</div>
                            </div>
                        </div>
                        <span class="course-pill amber">MySQL &amp; PHP</span>
                    </div>

                    <div class="roster-item" data-track="laravel" data-text="hamza tariq laravel auth middleware gates">
                        <div style="display:flex; align-items:center; gap:14px;">
                            <div class="course-thumb-mini">
                                <svg viewBox="0 0 60 60"><rect width="60" height="60" fill="#312e81"/><text x="30" y="35" text-anchor="middle" fill="#fda4af" font-weight="800" font-size="14" font-family="sans-serif">LV</text></svg>
                            </div>
                            <div>
                                <div style="font-weight:700; font-size:0.95rem;">Hamza Tariq</div>
                                <div class="course-taken">Taking: Laravel Auth, Middleware &amp; Gates</div>
                                <div class="meta">hamza.tariq@tsdev.edu.pk • Status: Active</div>
                            </div>
                        </div>
                        <span class="course-pill">Laravel</span>
                    </div>

                    <div class="roster-item" data-track="laravel" data-text="mahnoor malik full-stack laravel development">
                        <div style="display:flex; align-items:center; gap:14px;">
                            <div class="course-thumb-mini">
                                <svg viewBox="0 0 60 60"><rect width="60" height="60" fill="#312e81"/><text x="30" y="35" text-anchor="middle" fill="#fda4af" font-weight="800" font-size="14" font-family="sans-serif">LV</text></svg>
                            </div>
                            <div>
                                <div style="font-weight:700; font-size:0.95rem;">Mahnoor Malik</div>
                                <div class="course-taken">Taking: Full-Stack Laravel Development</div>
                                <div class="meta">mahnoor.malik@tsdev.edu.pk • Status: Active</div>
                            </div>
                        </div>
                        <span class="course-pill">Laravel</span>
                    </div>

                    <div class="roster-item" data-track="db" data-text="usama raza core php web systems">
                        <div style="display:flex; align-items:center; gap:14px;">
                            <div class="course-thumb-mini">
                                <svg viewBox="0 0 60 60"><rect width="60" height="60" fill="#7f1d1d"/><text x="30" y="35" text-anchor="middle" fill="#fecaca" font-weight="800" font-size="14" font-family="sans-serif">PHP</text></svg>
                            </div>
                            <div>
                                <div style="font-weight:700; font-size:0.95rem;">Usama Raza</div>
                                <div class="course-taken">Taking: Core PHP &amp; Web Systems</div>
                                <div class="meta">usama.raza@tsdev.edu.pk • Status: Inactive</div>
                            </div>
                        </div>
                        <span class="course-pill rose">MySQL &amp; PHP</span>
                    </div>

                    <div class="roster-item" data-track="ui" data-text="hira siddiqui responsive admin ui blade">
                        <div style="display:flex; align-items:center; gap:14px;">
                            <div class="course-thumb-mini">
                                <svg viewBox="0 0 60 60"><rect width="60" height="60" fill="#4c1d95"/><text x="30" y="35" text-anchor="middle" fill="#ddd6fe" font-weight="800" font-size="14" font-family="sans-serif">UI</text></svg>
                            </div>
                            <div>
                                <div style="font-weight:700; font-size:0.95rem;">Hira Siddiqui</div>
                                <div class="course-taken">Taking: Responsive Admin UI &amp; Blade</div>
                                <div class="meta">hira.siddiqui@tsdev.edu.pk • Status: Active</div>
                            </div>
                        </div>
                        <span class="course-pill violet">UI &amp; Bootstrap</span>
                    </div>

                    <div class="roster-item" data-track="db" data-text="daniyal sheikh relational mysql soft deletes">
                        <div style="display:flex; align-items:center; gap:14px;">
                            <div class="course-thumb-mini">
                                <svg viewBox="0 0 60 60"><rect width="60" height="60" fill="#065f46"/><text x="30" y="35" text-anchor="middle" fill="#6ee7b7" font-weight="800" font-size="14" font-family="sans-serif">DB</text></svg>
                            </div>
                            <div>
                                <div style="font-weight:700; font-size:0.95rem;">Daniyal Sheikh</div>
                                <div class="course-taken">Taking: Relational MySQL &amp; Soft Deletes</div>
                                <div class="meta">daniyal.sheikh@tsdev.edu.pk • Status: Active</div>
                            </div>
                        </div>
                        <span class="course-pill amber">MySQL &amp; PHP</span>
                    </div>
                </div>
            </div>

            <div class="grid-3 block-space">
                <div class="spot-card">
                    <div class="icon-sq">01</div>
                    <h3>Register → Login → Dashboard</h3>
                    <p>
                        Users register via the navbar Register button, log in with credentials,
                        and enter the protected dashboard immediately.
                    </p>
                </div>
                <div class="spot-card">
                    <div class="icon-sq">02</div>
                    <h3>Course-Mapped Student Records</h3>
                    <p>
                        Every student has an assigned course track, status badge, contact info,
                        and full CRUD support in the backend.
                    </p>
                </div>
                <div class="spot-card">
                    <div class="icon-sq">03</div>
                    <h3>Role &amp; Gate Protection</h3>
                    <p>
                        Admin, Teacher, and Student roles work with custom middleware and Gates
                        for safe access control.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- PAGE 3: FEATURES -->
    <section class="page-view" id="view-features">
        <div class="container">
            <div class="sec-head">
                <div class="eyebrow">Platform Capabilities &amp; Specialized Tracks</div>
                <h2>Advanced Modules &amp; System Features</h2>
                <p>
                    Explore specialized technical tracks with visual artwork alongside the core
                    student management workflow.
                </p>
            </div>

            <div class="grid-3">
                <div class="course-media-card">
                    <div class="course-banner">
                        <span class="banner-tag">Security &amp; Auth</span>
                        <svg viewBox="0 0 400 180" xmlns="http://www.w3.org/2000/svg">
                            <defs>
                                <linearGradient id="gradSec" x1="0%" y1="0%" x2="100%" y2="100%">
                                    <stop offset="0%" stop-color="#0f172a"/>
                                    <stop offset="100%" stop-color="#1e40af"/>
                                </linearGradient>
                            </defs>
                            <rect width="400" height="180" fill="url(#gradSec)"/>
                            <path d="M200 32 L255 54 V98 C255 130 230 148 200 156 C170 148 145 130 145 98 V54 Z" fill="#1d4ed8" fill-opacity="0.35" stroke="#60a5fa" stroke-width="2.5"/>
                            <circle cx="200" cy="88" r="10" fill="#93c5fd"/>
                            <rect x="196" y="96" width="8" height="18" rx="3" fill="#93c5fd"/>
                        </svg>
                    </div>
                    <div class="course-body">
                        <h3>Laravel Auth, Middleware &amp; Gates</h3>
                        <p>Session authentication, Remember Me tokens, custom route middleware, and role-based Gates.</p>
                        <div class="course-students-line">
                            <strong>Enrolled:</strong> Hamza Tariq, Talha Mahmood
                        </div>
                        <div class="course-foot">
                            <span>8 Modules • Security Lab</span>
                            <button class="btn btn-ghost btn-sm" onclick="openSyllabus('auth')">View Syllabus</button>
                        </div>
                    </div>
                </div>

                <div class="course-media-card">
                    <div class="course-banner">
                        <span class="banner-tag">Analytics &amp; Charts</span>
                        <svg viewBox="0 0 400 180" xmlns="http://www.w3.org/2000/svg">
                            <defs>
                                <linearGradient id="gradChart" x1="0%" y1="0%" x2="100%" y2="100%">
                                    <stop offset="0%" stop-color="#111827"/>
                                    <stop offset="100%" stop-color="#4c1d95"/>
                                </linearGradient>
                            </defs>
                            <rect width="400" height="180" fill="url(#gradChart)"/>
                            <rect x="85" y="105" width="28" height="45" rx="6" fill="#60a5fa"/>
                            <rect x="130" y="75" width="28" height="75" rx="6" fill="#a78bfa"/>
                            <rect x="175" y="55" width="28" height="95" rx="6" fill="#34d399"/>
                            <rect x="220" y="82" width="28" height="68" rx="6" fill="#fbbf24"/>
                            <rect x="265" y="42" width="28" height="108" rx="6" fill="#f472b6"/>
                        </svg>
                    </div>
                    <div class="course-body">
                        <h3>Admin Dashboard &amp; Live Metrics</h3>
                        <p>Real-time KPI counters, Chart.js visualizations, recent directories, and status ratios.</p>
                        <div class="course-students-line">
                            <strong>Enrolled:</strong> Hira Siddiqui, Sana Javed
                        </div>
                        <div class="course-foot">
                            <span>9 Modules • Dashboard UI</span>
                            <button class="btn btn-ghost btn-sm" onclick="openSyllabus('ui')">View Syllabus</button>
                        </div>
                    </div>
                </div>

                <div class="course-media-card">
                    <div class="course-banner">
                        <span class="banner-tag">Backend Core</span>
                        <svg viewBox="0 0 400 180" xmlns="http://www.w3.org/2000/svg">
                            <defs>
                                <linearGradient id="gradPhp" x1="0%" y1="0%" x2="100%" y2="100%">
                                    <stop offset="0%" stop-color="#090d16"/>
                                    <stop offset="100%" stop-color="#065f46"/>
                                </linearGradient>
                            </defs>
                            <rect width="400" height="180" fill="url(#gradPhp)"/>
                            <rect x="75" y="42" width="250" height="96" rx="14" fill="#052e16" stroke="#34d399" stroke-opacity="0.55"/>
                            <text x="200" y="98" text-anchor="middle" fill="#6ee7b7" font-family="monospace" font-weight="800" font-size="24">PHP CRUD</text>
                        </svg>
                    </div>
                    <div class="course-body">
                        <h3>Core PHP, CRUD &amp; Soft Deletes</h3>
                        <p>Validated forms, search &amp; status filters, pagination, and recoverable Trash Bin workflows.</p>
                        <div class="course-students-line">
                            <strong>Enrolled:</strong> Usama Raza, Omer Farooq
                        </div>
                        <div class="course-foot">
                            <span>10 Modules • Backend Core</span>
                            <button class="btn btn-ghost btn-sm" onclick="openSyllabus('db')">View Syllabus</button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="block-space">
                <div class="sec-head">
                    <div class="eyebrow">How It Works</div>
                    <h2>4-Step Student &amp; System Workflow</h2>
                </div>

                <div class="grid-2">
                    <div class="module-row">
                        <div class="step-badge">STEP 01</div>
                        <div>
                            <h3 style="font-size:1rem; margin-bottom:4px;">Register or Login</h3>
                            <p style="font-size:0.88rem; color:var(--text-sub);">
                                Click Register in the navbar to create a new account or log in with
                                existing credentials.
                            </p>
                        </div>
                    </div>

                    <div class="module-row">
                        <div class="step-badge">STEP 02</div>
                        <div>
                            <h3 style="font-size:1rem; margin-bottom:4px;">View Smart Dashboard</h3>
                            <p style="font-size:0.88rem; color:var(--text-sub);">
                                Inspect live student counts, status breakdown, chart analytics, and
                                recent student courses.
                            </p>
                        </div>
                    </div>

                    <div class="module-row">
                        <div class="step-badge">STEP 03</div>
                        <div>
                            <h3 style="font-size:1rem; margin-bottom:4px;">Manage Students &amp; Courses</h3>
                            <p style="font-size:0.88rem; color:var(--text-sub);">
                                Admins can add new students with their course, edit details, search,
                                filter, and view profiles.
                            </p>
                        </div>
                    </div>

                    <div class="module-row">
                        <div class="step-badge">STEP 04</div>
                        <div>
                            <h3 style="font-size:1rem; margin-bottom:4px;">Safe Trash &amp; Restore</h3>
                            <p style="font-size:0.88rem; color:var(--text-sub);">
                                Soft-deleted entries stay recoverable in the Trash Bin until restored
                                or force-deleted.
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="cta-box">
                <div>
                    <h3 style="font-size:1.3rem; margin-bottom:4px;">Ready to explore the live dashboard?</h3>
                    <p style="color:var(--text-sub); font-size:0.9rem;">
                        Register a new user or login now to test student records, courses, and CRUD.
                    </p>
                </div>
                <div style="display:flex; gap:12px;">
                    <a href="/register" class="btn btn-primary">Register Now</a>
                    <a href="/login" class="btn btn-ghost">Login</a>
                </div>
            </div>
        </div>
    </section>

    <div class="modal-bg" id="syllabusModal" onclick="closeSyllabus(event)">
        <div class="syllabus-box">
            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:10px;">
                <h3 id="sylTitle" style="font-size:1.2rem;">Course Syllabus</h3>
                <button class="btn btn-ghost btn-sm" onclick="document.getElementById('syllabusModal').classList.remove('open')">✕</button>
            </div>
            <p id="sylStudents" style="font-size:0.84rem; color:#34d399; font-weight:600;"></p>
            <ul class="syllabus-list" id="sylList"></ul>
            <div style="display:flex; justify-content:flex-end; gap:10px;">
                <button class="btn btn-ghost btn-sm" onclick="document.getElementById('syllabusModal').classList.remove('open')">Close</button>
                <a href="/register" class="btn btn-primary btn-sm">Register to Enroll</a>
            </div>
        </div>
    </div>

    <footer>
        <div class="footer-inner">
            <div class="footer-grid">
                <div>
                    <div class="brand" style="margin-bottom:10px;">
                        <span class="brand-mark">S</span>
                        <span>Smart SMS</span>
                    </div>
                    <p style="font-size:0.84rem; color:var(--text-sub);">
                        Complete Student Management &amp; Course Tracking portal built with Laravel,
                        MySQL, Blade, and Bootstrap 5.
                    </p>
                </div>

                <div>
                    <h4>Pages</h4>
                    <ul class="footer-links">
                        <li><button onclick="showView('home')">Home</button></li>
                        <li><button onclick="showView('about')">About &amp; Courses</button></li>
                        <li><button onclick="showView('features')">Features &amp; Workflow</button></li>
                    </ul>
                </div>

                <div>
                    <h4>Account</h4>
                    <ul class="footer-links">
                        <li><a href="/register">Register</a></li>
                        <li><a href="/login">Login</a></li>
                    </ul>
                </div>

                <div>
                    <h4>Course Tracks</h4>
                    <ul class="footer-links">
                        <li><button onclick="goToTrack('laravel')">Full-Stack Laravel</button></li>
                        <li><button onclick="goToTrack('ui')">Bootstrap 5 &amp; UI</button></li>
                        <li><button onclick="goToTrack('db')">MySQL &amp; PHP</button></li>
                    </ul>
                </div>
            </div>

            <div style="text-align:center; font-size:0.82rem;">
              
            </div>
        </div>
    </footer>

    <script>
        let activeRosterTrack = 'all';

        const syllabusData = {
            laravel: {
                title: 'Full-Stack Laravel Development',
                students: 'Enrolled Students: Ayesha Khan, Mahnoor Malik, Sana Javed',
                modules: [
                    'Module 1: Laravel Routing, Controllers & Resource Actions',
                    'Module 2: Blade Layouts, Components & Conditional Directives',
                    'Module 3: Database Migrations, Seeders & Eloquent Relationships',
                    'Module 4: Form Request Validation, Flash Alerts & CRUD Operations'
                ]
            },
            ui: {
                title: 'Bootstrap 5 & Responsive UI',
                students: 'Enrolled Students: Bilal Ahmed, Hira Siddiqui, Eman Zahra',
                modules: [
                    'Module 1: Responsive Grid Systems & Modern Admin Layouts',
                    'Module 2: Interactive Cards, Modals & Glassmorphic Components',
                    'Module 3: Data Tables, Status Badges & Form Validation States',
                    'Module 4: Dashboard KPI Cards & Chart.js Visual Integration'
                ]
            },
            db: {
                title: 'MySQL, PHP & Eloquent ORM',
                students: 'Enrolled Students: Zainab Fatima, Hamza Tariq, Usama Raza, Daniyal Sheikh',
                modules: [
                    'Module 1: Relational Schema Design & Foreign Key Constraints',
                    'Module 2: Search Queries, Status Filtering & Pagination',
                    'Module 3: Soft Deletes, Trash Recovery & Force Delete Safety',
                    'Module 4: Query Optimization & Database Seeding'
                ]
            },
            auth: {
                title: 'Laravel Auth, Middleware & Gates',
                students: 'Enrolled Students: Hamza Tariq, Talha Mahmood',
                modules: [
                    'Module 1: Registration, Login & Password Hashing',
                    'Module 2: Session Guard & Remember Me Authentication',
                    'Module 3: Custom Middleware (AuthorizeUser & CheckAdmin)',
                    'Module 4: Role-Based Authorization Gates and Policies'
                ]
            }
        };

        function openSyllabus(key) {
            const data = syllabusData[key];
            if (!data) return;
            document.getElementById('sylTitle').textContent = data.title;
            document.getElementById('sylStudents').textContent = data.students;
            const list = document.getElementById('sylList');
            list.innerHTML = data.modules.map(m => `<li>${m}</li>`).join('');
            document.getElementById('syllabusModal').classList.add('open');
        }

        function closeSyllabus(e) {
            if (e.target.id === 'syllabusModal') {
                document.getElementById('syllabusModal').classList.remove('open');
            }
        }

        function showView(viewName) {
            document.querySelectorAll('.page-view').forEach(v => v.classList.remove('active'));
            document.querySelectorAll('.nav-tab').forEach(t => t.classList.remove('active'));

            const targetView = document.getElementById('view-' + viewName);
            const targetTab = document.querySelector(`.nav-tab[data-view="${viewName}"]`);

            if (targetView) targetView.classList.add('active');
            if (targetTab) targetTab.classList.add('active');

            document.getElementById('navbar').classList.remove('open');
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }

        function toggleBurger() {
            document.getElementById('navbar').classList.toggle('open');
        }

        function setRosterTrack(track, btn) {
            activeRosterTrack = track;
            document.querySelectorAll('.f-btn').forEach(b => b.classList.remove('active'));
            if (btn) btn.classList.add('active');
            applyRosterFilter();
        }

        function goToTrack(track) {
            showView('about');
            const btn = document.querySelector(`.f-btn[data-filter="${track}"]`);
            setRosterTrack(track, btn);
        }

        function applyRosterFilter() {
            const q = (document.getElementById('rosterSearch')?.value || '').toLowerCase().trim();
            document.querySelectorAll('#rosterCards .roster-item').forEach(item => {
                const trackMatch = activeRosterTrack === 'all' || item.getAttribute('data-track') === activeRosterTrack;
                const textMatch = !q || (item.getAttribute('data-text') || '').includes(q);
                item.style.display = (trackMatch && textMatch) ? 'flex' : 'none';
            });
        }

        document.querySelectorAll('.spot-card').forEach(card => {
            card.addEventListener('mousemove', e => {
                const r = card.getBoundingClientRect();
                card.style.setProperty('--mx', (e.clientX - r.left) + 'px');
                card.style.setProperty('--my', (e.clientY - r.top) + 'px');
            });
        });

        const heroCard = document.getElementById('heroCard');
        if (heroCard) {
            heroCard.addEventListener('mousemove', e => {
                const r = heroCard.getBoundingClientRect();
                const x = (e.clientX - r.left) / r.width - 0.5;
                const y = (e.clientY - r.top) / r.height - 0.5;
                heroCard.style.transform = `perspective(1000px) rotateY(${x * 6}deg) rotateX(${-y * 6}deg)`;
            });
            heroCard.addEventListener('mouseleave', () => {
                heroCard.style.transform = 'perspective(1000px) rotateY(0deg) rotateX(0deg)';
            });
        }

        window.addEventListener('scroll', () => {
            const top = document.documentElement.scrollTop;
            const h = document.documentElement.scrollHeight - document.documentElement.clientHeight;
            document.getElementById('topProgress').style.width = (h > 0 ? (top / h) * 100 : 0) + '%';
        });

        document.querySelectorAll('[data-num]').forEach(el => {
            const target = +el.getAttribute('data-num');
            let cur = 0;
            const inc = Math.max(1, Math.ceil(target / 25));
            const timer = setInterval(() => {
                cur += inc;
                if (cur >= target) {
                    el.textContent = target + '+';
                    clearInterval(timer);
                } else {
                    el.textContent = cur;
                }
            }, 35);
        });
    </script>
</body>
</html>