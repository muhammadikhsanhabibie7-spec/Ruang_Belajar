<?php
$formatRupiah = static fn (int $amount): string => 'Rp ' . number_format($amount, 0, ',', '.');
$isIntl = \App\Core\Lang::isInternational();
$academies = $academies ?? [];
$upskillingCourses = $upskillingCourses ?? [];
$featuredTutors = $featuredTutors ?? [];
$workshops = $workshops ?? [];
$seminars = $seminars ?? [];
?>
<!DOCTYPE html>
<html lang="<?= e(\App\Core\Lang::current()) ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($title ?? 'Ruang Belajar — UP SKILLING, Kursus Nonformal, Workshop & Seminar') ?></title>
    <link rel="icon" type="image/png" href="<?= e(asset('images/logo-lp3i.png')) ?>">
    <link rel="stylesheet" href="<?= e(asset('vendor/bootstrap/css/bootstrap.min.css')) ?>">
    <link rel="stylesheet" href="<?= e(asset('vendor/bootstrap-icons/font/bootstrap-icons.min.css')) ?>">
    <link rel="stylesheet" href="<?= e(asset('css/animations.css')) ?>">
    <link rel="stylesheet" href="<?= e(asset('css/christmas.css')) ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Playfair+Display:wght@700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --ink: #0f172a;
            --muted: #64748b;
            --brand: #0c1f5c;
            --brand-dark: #070e33;
            --brand-mid: #1d4ed8;
            --teal: #0f766e;
            --mint: #eef4ff;
            --gold: #f59e0b;
            --line: #e2e8f0;
            --shadow: 0 14px 38px rgba(12, 31, 92, 0.09);
            --shadow-lg: 0 22px 52px rgba(12, 31, 92, 0.14);
        }
        * { box-sizing: border-box; }
        html { scroll-behavior: smooth; }
        body {
            margin: 0;
            background: #ffffff;
            color: var(--ink);
            font-family: "DM Sans", system-ui, -apple-system, sans-serif;
            line-height: 1.65;
        }
        a { text-decoration: none; }
        body::before {
            content: "";
            position: fixed;
            top: 0; left: 0;
            width: 100%; height: 14px;
            background: #f1f5f9;
            z-index: 1029;
            pointer-events: none;
        }
        main section[id] { scroll-margin-top: 96px; }
        h1, h2, h3, .serif { font-family: "Playfair Display", Georgia, serif; }

        /* Floating Wide Breathable Sticky Navbar */
        .navbar-custom {
            width: min(1480px, calc(100vw - 28px));
            max-width: min(1480px, calc(100vw - 28px));
            left: 50%;
            right: auto;
            transform: translateX(-50%);
            background: linear-gradient(135deg, #070e33 0%, #0c1f5c 58%, #16368a 100%);
            border: 1px solid rgba(255, 255, 255, 0.14);
            border-radius: 18px;
            margin-top: 14px;
            padding: 11px 26px;
            box-shadow: 0 12px 30px rgba(7, 14, 51, 0.22);
        }
        .navbar-custom .navbar-nav { gap: 6px; }
        .navbar-custom .nav-link {
            color: rgba(255, 255, 255, 0.86);
            font-size: 0.91rem;
            font-weight: 600;
            padding: 9px 14px !important;
            border-radius: 10px;
            white-space: nowrap;
            transition: 0.2s;
        }
        .navbar-custom .nav-link:hover,
        .navbar-custom .nav-link.active {
            color: #fff;
            background: rgba(255, 255, 255, 0.14);
        }
        .navbar-toggler { border-color: rgba(255,255,255,0.35); }
        .navbar-toggler-icon { filter: brightness(0) invert(1); }
        .navbar-datetime {
            color: rgba(255, 255, 255, 0.72);
            border-left: 1px solid rgba(255, 255, 255, 0.18);
            padding-left: 14px;
            margin-left: 10px;
            min-width: 138px;
            line-height: 1.3;
            font-size: 0.72rem;
        }
        .navbar-datetime .jam {
            display: block;
            color: #fcd34d;
            font-size: 0.95rem;
            font-weight: 700;
            letter-spacing: 0.8px;
            font-variant-numeric: tabular-nums;
        }
        .dropdown-menu {
            border: 1px solid var(--line);
            border-radius: 16px;
            box-shadow: var(--shadow-lg);
            padding: 10px;
        }
        .dropdown-item {
            border-radius: 10px;
            padding: 9px 13px;
            font-size: 0.88rem;
            font-weight: 600;
        }
        .dropdown-item:hover { background: var(--mint); color: var(--brand-mid); }
        .btn-nav-login {
            background: rgba(255,255,255,0.12);
            color: #fff;
            border: 1px solid rgba(255,255,255,0.28);
            border-radius: 10px;
            font-size: 0.84rem;
            font-weight: 700;
            padding: 8px 14px;
            transition: 0.2s;
        }
        .btn-nav-login:hover { background: #fff; color: var(--brand-dark); }
        .btn-nav-buy {
            background: linear-gradient(135deg, #fbbf24 0%, #f59e0b 100%);
            color: #070e33;
            border: 0;
            border-radius: 10px;
            font-size: 0.84rem;
            font-weight: 800;
            padding: 8px 15px;
            transition: 0.2s;
        }
        .btn-nav-buy:hover { background: #fcd34d; color: #070e33; transform: translateY(-1px); }

        /* Hero Panel */
        .hero { padding-top: 108px; }
        .hero-panel {
            position: relative;
            overflow: hidden;
            border-radius: 26px;
            background: linear-gradient(130deg, #070e33 0%, #0c1f5c 48%, #0f4c81 82%, #0f766e 100%);
            box-shadow: var(--shadow-lg);
        }
        .hero-content { position: relative; z-index: 3; padding: 58px 54px; color: #fff; }
        .eyebrow {
            color: #fcd34d;
            text-transform: uppercase;
            letter-spacing: 1.8px;
            font-size: 0.74rem;
            font-weight: 800;
        }
        .hero h1 { font-size: clamp(2.1rem, 4.2vw, 3.35rem); line-height: 1.13; margin: 14px 0 18px; }
        .hero p.lead-copy { color: rgba(255, 255, 255, 0.86); font-size: 1.02rem; max-width: 580px; }
        .btn-gold {
            background: linear-gradient(135deg, #fbbf24 0%, #f59e0b 100%);
            color: #070e33;
            border: 0;
            border-radius: 999px;
            padding: 13px 26px;
            font-weight: 800;
            box-shadow: 0 10px 24px rgba(245, 158, 11, 0.34);
            transition: 0.2s;
        }
        .btn-gold:hover { background: #fcd34d; color: #070e33; transform: translateY(-2px); }
        .btn-outline-pill {
            border: 1.5px solid rgba(255, 255, 255, 0.42);
            color: #fff;
            border-radius: 999px;
            padding: 12px 24px;
            font-weight: 700;
            transition: 0.2s;
        }
        .btn-outline-pill:hover { background: #fff; color: var(--brand-dark); }
        .hero-stats {
            display: flex;
            flex-wrap: wrap;
            gap: 26px;
            margin-top: 32px;
            padding-top: 24px;
            border-top: 1px solid rgba(255, 255, 255, 0.16);
        }
        .hero-stats strong { display: block; font-size: 1.38rem; color: #fcd34d; line-height: 1.1; }
        .hero-stats span { font-size: 0.8rem; color: rgba(255, 255, 255, 0.8); }
        .hero-preview-card {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(14px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 22px;
            padding: 24px;
            color: #fff;
        }
        .hero-mini-row {
            display: flex;
            align-items: center;
            gap: 12px;
            background: rgba(7, 14, 51, 0.45);
            border: 1px solid rgba(255, 255, 255, 0.12);
            border-radius: 14px;
            padding: 11px 14px;
            margin-bottom: 10px;
        }
        .hero-mini-icon {
            width: 38px; height: 38px;
            border-radius: 11px;
            display: grid; place-items: center;
            flex-shrink: 0;
            font-size: 1.05rem;
        }

        /* Sections */
        .section { padding: 72px 0 0; }
        .section-heading { margin-bottom: 32px; }
        .section-heading .eyebrow { color: var(--brand-mid); }
        .section-heading h2 { font-size: clamp(1.85rem, 3vw, 2.5rem); margin: 8px 0 10px; color: var(--ink); }
        .section-heading p { color: var(--muted); max-width: 680px; margin: 0 auto; }

        /* 3 Academy Cards */
        .academy-card {
            background: #fff;
            border: 1px solid var(--line);
            border-radius: 24px;
            overflow: hidden;
            height: 100%;
            display: flex;
            flex-direction: column;
            box-shadow: var(--shadow);
            transition: 0.28s ease;
        }
        .academy-card:hover { transform: translateY(-6px); box-shadow: var(--shadow-lg); }
        .academy-banner {
            position: relative;
            padding: 24px;
            min-height: 170px;
            color: #fff;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }
        .academy-banner img {
            position: absolute; inset: 0;
            width: 100%; height: 100%; object-fit: cover;
            opacity: 0.34;
            transition: transform 0.55s ease;
        }
        .academy-card:hover .academy-banner img { transform: scale(1.08); }
        .dept-chip {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            color: #334155;
            border-radius: 8px;
            padding: 4px 9px;
            font-size: 0.74rem;
            font-weight: 600;
            margin: 0 5px 6px 0;
        }

        /* Filter Bar & Course Cards */
        .search-pill-box {
            background: #ffffff;
            border: 1px solid var(--line);
            border-radius: 20px;
            padding: 18px 22px;
            box-shadow: 0 8px 24px rgba(12, 31, 92, 0.05);
        }
        .filter-pill {
            border: 1px solid var(--line);
            background: #f8fafc;
            color: var(--ink);
            border-radius: 999px;
            padding: 8px 16px;
            font-size: 0.84rem;
            font-weight: 700;
            cursor: pointer;
            transition: 0.2s;
        }
        .filter-pill:hover, .filter-pill.active {
            background: var(--brand);
            color: #fff;
            border-color: var(--brand);
            box-shadow: 0 6px 16px rgba(12, 31, 92, 0.18);
        }
        .filter-pill.kids-pill.active {
            background: linear-gradient(135deg, #2563eb 0%, #16a34a 100%);
            border-color: transparent;
        }
        .course-card {
            background: #fff;
            border: 1px solid var(--line);
            border-radius: 20px;
            overflow: hidden;
            height: 100%;
            display: flex;
            flex-direction: column;
            box-shadow: var(--shadow);
            transition: 0.26s ease;
        }
        .course-card:hover { transform: translateY(-6px); box-shadow: var(--shadow-lg); border-color: #93c5fd; }
        .course-card.is-kids { border-color: #bbf7d0; }
        .course-head {
            position: relative;
            padding: 16px 18px;
            min-height: 132px;
            color: #fff;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }
        .course-head img {
            position: absolute; inset: 0;
            width: 100%; height: 100%; object-fit: cover;
            opacity: 0.34;
            transition: transform 0.55s ease;
        }
        .course-card:hover .course-head img { transform: scale(1.08); }
        .course-body { padding: 18px 20px 20px; display: flex; flex-direction: column; flex: 1; }
        .tool-chip {
            display: inline-block;
            background: #f1f5f9;
            color: #334155;
            border: 1px solid #e2e8f0;
            border-radius: 7px;
            padding: 2px 8px;
            font-size: 0.72rem;
            font-weight: 600;
            margin: 0 4px 5px 0;
        }

        /* 5 Pillars & 4 Levels */
        .pillar-card {
            background: #fff;
            border: 1px solid var(--line);
            border-radius: 18px;
            padding: 22px 20px;
            height: 100%;
            box-shadow: var(--shadow);
            transition: 0.24s ease;
        }
        .pillar-card:hover { transform: translateY(-4px); border-color: #93c5fd; }
        .pillar-icon {
            width: 48px; height: 48px;
            border-radius: 14px;
            display: grid; place-items: center;
            font-size: 1.3rem;
            margin-bottom: 14px;
        }

        /* 2-Choice Workshop & Seminar Cards */
        .event-portal-card {
            background: #fff;
            border: 1.5px solid var(--line);
            border-radius: 24px;
            overflow: hidden;
            height: 100%;
            display: flex;
            flex-direction: column;
            box-shadow: var(--shadow);
            transition: 0.26s ease;
        }
        .event-portal-card:hover { transform: translateY(-6px); box-shadow: var(--shadow-lg); }

        /* 4-in-a-Row Featured Tutors Container (Before Video — per Pak Nasril!) */
        .tutor-card {
            background: #fff;
            border: 1px solid var(--line);
            border-radius: 22px;
            overflow: hidden;
            height: 100%;
            display: flex;
            flex-direction: column;
            box-shadow: var(--shadow);
            transition: 0.28s ease;
        }
        .tutor-card:hover { transform: translateY(-6px); box-shadow: var(--shadow-lg); border-color: #93c5fd; }
        .tutor-photo-wrap {
            position: relative;
            aspect-ratio: 4 / 3;
            overflow: hidden;
            background: #e2e8f0;
        }
        .tutor-photo-wrap img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center top;
            transition: transform 0.55s cubic-bezier(0.22, 1, 0.36, 1);
        }
        .tutor-card:hover .tutor-photo-wrap img { transform: scale(1.06); }
        .tutor-skill-pill {
            display: inline-block;
            background: #eff6ff;
            color: #1d4ed8;
            border: 1px solid #bfdbfe;
            border-radius: 999px;
            padding: 3px 10px;
            font-size: 0.72rem;
            font-weight: 700;
            margin: 0 4px 5px 0;
        }

        /* Articles, Contact & Footer */
        .home-article-card {
            background: #fff;
            border: 1px solid var(--line);
            border-radius: 20px;
            overflow: hidden;
            height: 100%;
            display: flex;
            flex-direction: column;
            box-shadow: var(--shadow);
        }
        .home-article-cover { position: relative; height: 165px; overflow: hidden; display: block; }
        .home-article-cover img { width: 100%; height: 100%; object-fit: cover; transition: transform 0.55s ease; }
        .home-article-card:hover .home-article-cover img { transform: scale(1.08); }
        .home-article-cover::after {
            content: "";
            position: absolute; inset: 0;
            background: linear-gradient(180deg, rgba(7,14,51,0.12) 0%, rgba(7,14,51,0.72) 100%);
        }
        .contact-section { padding: 64px 0; background: rgba(248, 250, 252, 0.8); margin-top: 64px; }
        .contact-box {
            max-width: 740px;
            margin: auto;
            padding: 36px 28px;
            background: #fff;
            border: 1px solid var(--line);
            border-radius: 22px;
            box-shadow: var(--shadow);
        }
        .contact-icon {
            width: 54px; height: 54px;
            background: var(--mint);
            color: var(--brand);
            border-radius: 15px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.4rem;
            margin: 0 auto 14px;
        }
        .site-footer-new {
            background: #070e33;
            color: #e2e8f0;
            padding: 64px 0 0;
            border-top: 1px solid rgba(255,255,255,0.08);
        }
        .site-footer-new h3, .site-footer-new h4 { color: #fff; font-family: "DM Sans", sans-serif; font-weight: 700; }
        .site-footer-new h4 { font-size: 0.96rem; margin-bottom: 18px; }
        .site-footer-new .footer-brand { font-family: "Playfair Display", Georgia, serif; font-size: 1.75rem; margin-bottom: 14px; }
        .site-footer-new .footer-brand span { color: #fbbf24; }
        .site-footer-new ul { list-style: none; padding: 0; margin: 0; }
        .site-footer-new li { margin-bottom: 10px; font-size: 0.88rem; }
        .site-footer-new a { color: #cbd5e1; transition: 0.2s; }
        .site-footer-new a:hover { color: #fcd34d; padding-left: 4px; }
        .site-footer-new .social-link {
            display: inline-grid; place-items: center;
            width: 40px; height: 40px; margin-right: 8px;
            border: 1px solid rgba(255,255,255,0.24);
            border-radius: 50%; color: #fff; font-size: 1.05rem; transition: 0.2s ease;
        }
        .site-footer-new .social-link:hover { background: #f59e0b; color: #070e33; border-color: #f59e0b; padding: 0; transform: translateY(-3px); }
        .footer-bottom-new {
            margin-top: 36px; padding: 20px 0;
            border-top: 1px solid rgba(255,255,255,0.12);
            text-align: center; font-size: 0.84rem; color: #94a3b8;
        }
        .floating-consultant {
            position: fixed; right: 22px; bottom: 22px; z-index: 1050;
            display: inline-flex; align-items: center; gap: 10px;
            background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%);
            color: #fff !important;
            padding: 11px 18px; border-radius: 999px;
            font-weight: 800; font-size: 0.84rem;
            box-shadow: 0 12px 28px rgba(2, 132, 199, 0.38);
            transition: 0.2s;
        }
        .floating-consultant:hover { transform: translateY(-3px); box-shadow: 0 16px 34px rgba(2, 132, 199, 0.48); }

        @media (max-width: 991.98px) {
            .navbar-custom { margin-top: 8px; padding: 10px 16px; }
            .hero-content { padding: 38px 24px; }
        }
    </style>
</head>
<body>

<!-- FLOATING WIDE STICKY NAVBAR (UP SKILLING + 2-CHOICE WORKSHOP & SEMINAR) -->
<nav class="navbar navbar-expand-lg navbar-custom fixed-top">
    <a class="navbar-brand d-flex align-items-center rb-scroll-brand" href="<?= e(url('/')) ?>#top">
        <?= rb_brand_logo(true, lang_t('brand_sub'), 36) ?>
    </a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menuUtama" aria-controls="menuUtama" aria-expanded="false" aria-label="Buka navigasi">
        <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="menuUtama">
        <ul class="navbar-nav mx-auto align-items-lg-center">
            <!-- UP SKILLING 3-ACADEMY DROPDOWN -->
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle fw-bold" href="#upskilling" id="upskillingDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="bi bi-rocket-takeoff-fill text-warning me-1"></i><?= e(lang_t('nav_majors')) ?>
                </a>
                <ul class="dropdown-menu" aria-labelledby="upskillingDropdown" style="min-width:320px;">
                    <li class="px-3 py-1 text-uppercase text-muted fw-bold" style="font-size:0.68rem;letter-spacing:1px;">3 Academy Utama (40 Kursus)</li>
                    <?php foreach ($academies as $ac): ?>
                        <li>
                            <a class="dropdown-item d-flex align-items-center justify-content-between gap-3" href="<?= e(url('/up-skilling?academy=' . strtolower((string) $ac['code']))) ?>">
                                <span><i class="bi <?= e($ac['icon_class']) ?> me-2" style="color:<?= e($ac['accent_color']) ?>;"></i><?= e($ac['name']) ?></span>
                                <span class="badge bg-light text-secondary border"><?= (int) $ac['course_count'] ?></span>
                            </a>
                        </li>
                    <?php endforeach; ?>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <a class="dropdown-item d-flex align-items-center justify-content-between" href="#katalog-kursus" onclick="rbSelectCatalogTab('kids')">
                            <span><i class="bi bi-controller text-success me-2"></i>Kids Coding &amp; Creative Tech (8–17 Thn)</span>
                            <span class="badge bg-success-subtle text-success">4</span>
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item fw-bold text-primary" href="<?= e(url('/up-skilling')) ?>">
                            <i class="bi bi-grid-fill me-2"></i>Lihat Master Katalog 40 Kursus &rarr;
                        </a>
                    </li>
                </ul>
            </li>

            <!-- WORKSHOP & SEMINAR (2 PILIHAN — SESUAI ARAHAN PAK NASRIL) -->
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" href="#events" id="eventDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                    <?= e(lang_t('nav_events')) ?>
                </a>
                <ul class="dropdown-menu" aria-labelledby="eventDropdown" style="min-width:280px;">
                    <li class="px-3 py-1 text-uppercase text-muted fw-bold" style="font-size:0.68rem;letter-spacing:1px;">Pilih Jenis Kegiatan</li>
                    <li>
                        <a class="dropdown-item d-flex align-items-start gap-2" href="<?= e(url('/seminar')) ?>">
                            <i class="bi bi-mic-fill text-primary fs-5 mt-1"></i>
                            <div>
                                <div class="fw-bold text-dark">1. Seminar</div>
                                <div class="small text-muted" style="font-size:0.75rem;">Wawasan industri, Q&amp;A pakar &amp; E-Sertifikat Gmail</div>
                            </div>
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item d-flex align-items-start gap-2" href="<?= e(url('/workshop')) ?>">
                            <i class="bi bi-tools text-warning-emphasis fs-5 mt-1"></i>
                            <div>
                                <div class="fw-bold text-dark">2. Workshop</div>
                                <div class="small text-muted" style="font-size:0.75rem;">Pelatihan singkat + praktik (Unity, Scratch, Coretax)</div>
                            </div>
                        </a>
                    </li>
                </ul>
            </li>

            <li class="nav-item"><a class="nav-link" href="#tutor">Tim Tutor</a></li>
            <li class="nav-item"><a class="nav-link" href="<?= e(url('/articles')) ?>"><?= e(lang_t('nav_articles')) ?></a></li>
            <li class="nav-item"><a class="nav-link" href="<?= e(url('/trial')) ?>"><?= e(lang_t('nav_trial')) ?></a></li>
            <li class="nav-item"><a class="nav-link" href="<?= e(url('/faq')) ?>"><?= e(lang_t('nav_faq')) ?></a></li>
        </ul>

        <div class="d-flex flex-wrap align-items-center gap-2 mt-3 mt-lg-0">
            <?= rb_lang_switcher(true) ?>
            <a href="<?= e(url('/login/mahasiswa')) ?>" class="btn btn-nav-login text-nowrap">
                <i class="bi bi-box-arrow-in-right me-1"></i><?= e(lang_t('btn_login')) ?>
            </a>
            <a href="<?= e(url('/beli-paket')) ?>" class="btn btn-nav-buy btn-shimmer text-nowrap">
                <i class="bi bi-bag-check-fill me-1"></i><?= e(lang_t('btn_buy_pkg')) ?>
            </a>
        </div>

        <div class="navbar-datetime d-none d-xxl-block">
            <span id="tanggalSekarang">Memuat tanggal...</span>
            <span class="jam" id="jamSekarang">00:00:00</span>
        </div>
    </div>
</nav>

<main id="top">
    <!-- HERO SECTION (NONFORMAL UP SKILLING + CHRISTMAS AMBIENCE) -->
    <section class="hero container">
        <div class="hero-panel is-xmas">
            <?php include dirname(__DIR__) . '/partials/xmas_hero_decor.php'; ?>
            <div class="hero-content">
                <div class="row g-4 align-items-center">
                    <div class="col-lg-7" data-reveal="left">
                        <div class="eyebrow"><i class="bi bi-stars me-1"></i><?= e(lang_t('hero_eyebrow')) ?></div>
                        <h1><?= e(lang_t('hero_title')) ?></h1>
                        <p class="lead-copy">
                            <?= e(lang_t('hero_desc')) ?>
                        </p>
                        <div class="d-flex flex-wrap gap-3 mt-4">
                            <a href="#katalog-kursus" class="btn btn-gold btn-shimmer">
                                <i class="bi bi-rocket-takeoff-fill me-2"></i><?= e(lang_t('btn_buy_pkg_full')) ?>
                            </a>
                            <a href="<?= e(url('/workshop')) ?>" class="btn btn-outline-pill rb-gold-pulse" style="background:rgba(56,189,248,0.18);border-color:#7dd3fc;">
                                <i class="bi bi-tools me-2 text-warning"></i>Ikut Workshop &amp; Seminar
                            </a>
                            <a href="<?= e(url('/trial')) ?>" class="btn btn-outline-pill" style="background:rgba(255,255,255,0.08);">
                                <i class="bi bi-gift-fill me-2 text-warning"></i><?= e(lang_t('btn_free_trial')) ?>
                            </a>
                        </div>

                        <div class="hero-stats">
                            <div>
                                <strong data-counter="3" data-suffix=" Academy">3 Academy</strong>
                                <span>IT, Business &amp; Finance</span>
                            </div>
                            <div>
                                <strong data-counter="18" data-suffix=" Departemen">18 Departemen</strong>
                                <span>Kids hingga Profesional</span>
                            </div>
                            <div>
                                <strong data-counter="<?= (int) ($stats['upskilling_courses'] ?? 40) ?>" data-suffix=" Kursus"><?= (int) ($stats['upskilling_courses'] ?? 40) ?> Kursus</strong>
                                <span>8–12 Pertemuan &bull; 23–36 Jam</span>
                            </div>
                            <div>
                                <strong>Sertifikat Digital</strong>
                                <span>Penilaian Tugas per Pertemuan</span>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-5" data-reveal="right">
                        <div class="hero-preview-card rb-float">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <span class="badge bg-warning text-dark fw-bold px-3 py-2 rounded-pill">
                                    <i class="bi bi-patch-check-fill me-1"></i>Pendidikan Nonformal
                                </span>
                                <span class="small text-white-50">Sertifikat Digital</span>
                            </div>

                            <div class="hero-mini-row">
                                <div class="hero-mini-icon bg-primary text-white"><i class="bi bi-collection-play-fill"></i></div>
                                <div>
                                    <div class="fw-bold small">1. Pilih Kursus UP SKILLING &amp; Tier</div>
                                    <div class="text-white-50" style="font-size:0.78rem;">Self-Paced, Standard + Live Webinar, atau Mentoring</div>
                                </div>
                            </div>

                            <div class="hero-mini-row">
                                <div class="hero-mini-icon bg-warning text-dark"><i class="bi bi-journal-code"></i></div>
                                <div>
                                    <div class="fw-bold small">2. Belajar 8–12 Sesi + Tugas Mandiri</div>
                                    <div class="text-white-50" style="font-size:0.78rem;">Setiap pertemuan dinilai langsung dari tugas mandiri &amp; praktik</div>
                                </div>
                            </div>

                            <div class="hero-mini-row mb-3">
                                <div class="hero-mini-icon bg-success text-white"><i class="bi bi-award-fill"></i></div>
                                <div>
                                    <div class="fw-bold small">3. Final Project &amp; Sertifikat Digital PDF</div>
                                    <div class="text-white-50" style="font-size:0.78rem;">Skor evaluasi &amp; portofolio tercantum resmi di Sertifikat</div>
                                </div>
                            </div>

                            <a href="<?= e(url('/beli-paket')) ?>" class="btn btn-light w-100 fw-bold text-primary rounded-3 py-2">
                                Mulai Daftar UP SKILLING Sekarang <i class="bi bi-arrow-right ms-1"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- SECTION 1: 3 ACADEMY UTAMA "UP SKILLING" -->
    <section class="section container" id="upskilling">
        <div class="section-heading text-center">
            <div class="eyebrow"><i class="bi bi-rocket-takeoff-fill me-1"></i><?= e(lang_t('sec_majors_eyebrow')) ?></div>
            <h2><?= e(lang_t('sec_majors_title')) ?></h2>
            <p><?= e(lang_t('sec_majors_sub')) ?></p>
        </div>

        <div class="row g-4">
            <?php foreach ($academies as $ac): ?>
                <?php $acLow = strtolower((string) $ac['code']); ?>
                <div class="col-lg-4" data-reveal="up">
                    <article class="academy-card rb-card-pop">
                        <div class="academy-banner" style="background:<?= e($ac['gradient_css']) ?>;">
                            <img src="<?= e(asset('images/majors/' . $ac['cover_image'])) ?>" alt="<?= e($ac['name']) ?>" loading="lazy">
                            <div class="position-relative d-flex justify-content-between align-items-start" style="z-index:2;">
                                <span class="d-inline-grid rounded-3" style="width:46px;height:46px;place-items:center;background:rgba(255,255,255,0.2);backdrop-filter:blur(8px);border:1px solid rgba(255,255,255,0.3);font-size:1.35rem;">
                                    <i class="bi <?= e($ac['icon_class']) ?>"></i>
                                </span>
                                <span class="badge rounded-pill px-3 py-2 fw-bold" style="background:rgba(7,14,51,0.68);border:1px solid rgba(255,255,255,0.28);color:#fcd34d;">
                                    <?= (int) $ac['course_count'] ?> Kursus &bull; 6 Departemen
                                </span>
                            </div>
                            <div class="position-relative mt-3" style="z-index:2;">
                                <div class="small fw-bold text-uppercase" style="color:rgba(255,255,255,0.8);letter-spacing:1px;font-size:0.7rem;">UP SKILLING ACADEMY</div>
                                <h3 class="h4 fw-bold text-white mt-1 mb-0" style="font-family:'DM Sans',sans-serif;"><?= e($ac['name']) ?></h3>
                            </div>
                        </div>

                        <div class="p-4 d-flex flex-column flex-grow-1">
                            <p class="small text-muted mb-3"><?= e($ac['tagline']) ?></p>

                            <div class="mb-4">
                                <div class="text-uppercase fw-bold text-muted mb-2" style="font-size:0.68rem;letter-spacing:0.8px;">6 Departemen Pelatihan</div>
                                <div>
                                    <?php foreach ($ac['departments'] as $dept): ?>
                                        <span class="dept-chip"><i class="bi bi-check2 text-success"></i><?= e($dept) ?></span>
                                    <?php endforeach; ?>
                                </div>
                            </div>

                            <div class="mt-auto d-grid gap-2">
                                <a href="#katalog-kursus" onclick="rbSelectCatalogTab('<?= e($acLow) ?>')" class="btn btn-primary fw-bold rounded-3 py-2" style="background:<?= e($ac['accent_color']) ?>;border-color:<?= e($ac['accent_color']) ?>;">
                                    <i class="bi bi-funnel-fill me-1"></i>Lihat <?= (int) $ac['course_count'] ?> Kursus <?= e($ac['short_name']) ?>
                                </a>
                                <a href="<?= e(url('/up-skilling?academy=' . $acLow)) ?>" class="btn btn-outline-secondary btn-sm rounded-3 fw-semibold">
                                    Buka Halaman Katalog Penuh &rarr;
                                </a>
                            </div>
                        </div>
                    </article>
                </div>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- SECTION 2: MASTER KATALOG 40 KURSUS UP SKILLING INTERAKTIF -->
    <section class="section container" id="katalog-kursus">
        <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
            <div class="section-heading mb-0">
                <div class="eyebrow"><i class="bi bi-collection-fill me-1"></i>Master Katalog Kursus Online</div>
                <h2 class="mb-1">Jelajahi Program UP SKILLING Sesuai Targetmu</h2>
                <p class="mx-0 mb-0">Tersedia 9 program <strong>Flagship Tahap 1</strong> paling diminati hingga total <strong>40 program kursus</strong> lengkap dengan silabus 8–12 pertemuan dan 3 pilihan paket harga.</p>
            </div>
            <a href="<?= e(url('/up-skilling')) ?>" class="btn btn-outline-primary rounded-pill px-4 fw-bold">
                Semua 40 Kursus <i class="bi bi-arrow-right ms-1"></i>
            </a>
        </div>

        <!-- Smart Filter Bar -->
        <div class="search-pill-box mb-4">
            <div class="row g-3 align-items-center justify-content-between">
                <div class="col-xl-8 d-flex flex-wrap gap-2" id="catalogTabBar">
                    <button type="button" class="filter-pill active" data-tab="phase1">★ Unggulan Tahap 1 (9)</button>
                    <button type="button" class="filter-pill kids-pill" data-tab="kids"><i class="bi bi-controller me-1"></i>Kids Coding (4)</button>
                    <button type="button" class="filter-pill" data-tab="it">IT Academy (16)</button>
                    <button type="button" class="filter-pill" data-tab="bm">Business (12)</button>
                    <button type="button" class="filter-pill" data-tab="af">Finance (12)</button>
                    <button type="button" class="filter-pill" data-tab="all">Semua (40)</button>
                </div>
                <div class="col-xl-4">
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0 rounded-start-pill ps-3"><i class="bi bi-search text-primary"></i></span>
                        <input type="search" id="courseSearchInput" class="form-control border-start-0 rounded-end-pill"
                               placeholder="Cari kursus: Scratch, Unity, Laravel, Coretax, Excel...">
                    </div>
                </div>
            </div>
        </div>

        <!-- Courses Grid (All 40 courses rendered cleanly; JS filters instantly!) -->
        <div class="row g-4" id="upskillingGrid">
            <?php foreach ($upskillingCourses as $uc): ?>
                <?php
                    $isKids = (int) $uc['is_kids'] === 1;
                    $isPhase1 = (int) $uc['launch_phase'] === 1;
                    $acLow = strtolower((string) $uc['academy_code']);
                    $detailUrl = url('/up-skilling/' . strtolower((string) $uc['code']));
                    $enrollUrl = url('/beli-paket?kursus=' . urlencode((string) $uc['code']) . '&tier=standard');
                    $searchBlob = mb_strtolower($uc['code'] . ' ' . $uc['title'] . ' ' . $uc['department'] . ' ' . $uc['tools'] . ' ' . $uc['target_audience'] . ' ' . $uc['academy_name'], 'UTF-8');
                    $cardGrad = $isKids
                        ? 'linear-gradient(135deg, #1d4ed8 0%, #059669 100%)'
                        : (string) $uc['gradient_css'];
                ?>
                <div class="col-md-6 col-xl-4 course-item"
                     data-academy="<?= e($acLow) ?>"
                     data-kids="<?= $isKids ? '1' : '0' ?>"
                     data-phase="<?= (int) $uc['launch_phase'] ?>"
                     data-search="<?= e($searchBlob) ?>"
                     style="<?= $isPhase1 ? '' : 'display:none;' ?>">
                    <article class="course-card rb-card-pop <?= $isKids ? 'is-kids' : '' ?>">
                        <a href="<?= e($detailUrl) ?>" class="course-head text-decoration-none" style="background:<?= e($cardGrad) ?>;">
                            <img src="<?= e(asset('images/majors/' . $uc['cover_image'])) ?>" alt="<?= e($uc['title']) ?>" loading="lazy">
                            <div class="position-relative d-flex justify-content-between align-items-start gap-2" style="z-index:2;">
                                <div class="d-flex flex-wrap gap-1">
                                    <span class="badge rounded-pill px-2 py-1 fw-bold" style="background:rgba(7,14,51,0.75);color:#fcd34d;border:1px solid rgba(255,255,255,0.25);font-size:0.72rem;">
                                        <?= e($uc['code']) ?> &bull; <?= e($uc['academy_short']) ?>
                                    </span>
                                    <?php if ($isKids && !empty($uc['age_badge'])): ?>
                                        <span class="badge rounded-pill px-2 py-1 fw-bold" style="background:#c5f536;color:#0f172a;font-size:0.72rem;">
                                            <i class="bi bi-stars me-1"></i><?= e($uc['age_badge']) ?>
                                        </span>
                                    <?php endif; ?>
                                </div>
                                <?php if ($isPhase1): ?>
                                    <span class="badge bg-warning text-dark fw-bold rounded-pill" style="font-size:0.68rem;">★ Batch Aktif</span>
                                <?php endif; ?>
                            </div>
                            <div class="position-relative mt-3" style="z-index:2;">
                                <div class="small" style="color:rgba(255,255,255,0.82);font-size:0.72rem;"><?= e($uc['department']) ?></div>
                                <h3 class="h6 fw-bold text-white mt-1 mb-0" style="font-family:'DM Sans',sans-serif;line-height:1.35;"><?= e($uc['title']) ?></h3>
                            </div>
                        </a>

                        <div class="course-body">
                            <div class="d-flex flex-wrap gap-2 mb-2" style="font-size:0.75rem;">
                                <span class="badge bg-primary-subtle text-primary rounded-pill"><?= e($uc['level']) ?></span>
                                <span class="badge bg-light text-dark border rounded-pill"><i class="bi bi-calendar3 me-1"></i><?= (int) $uc['duration_sessions'] ?> Pertemuan</span>
                                <span class="badge bg-light text-muted border rounded-pill"><i class="bi bi-clock me-1"></i><?= e($uc['total_hours']) ?></span>
                            </div>

                            <p class="small text-muted mb-2" style="font-size:0.81rem;"><?= e($uc['competency_target']) ?></p>

                            <div class="mb-3">
                                <?php foreach (array_slice($uc['tools_list'], 0, 4) as $tl): ?>
                                    <span class="tool-chip"><?= e($tl) ?></span>
                                <?php endforeach; ?>
                            </div>

                            <div class="p-2 px-3 rounded-3 bg-light border mb-3 mt-auto">
                                <div class="d-flex justify-content-between align-items-center" style="font-size:0.72rem;">
                                    <span class="text-muted">Self-Paced s.d. Mentoring</span>
                                    <span class="badge bg-success-subtle text-success fw-bold">Sertifikat Digital</span>
                                </div>
                                <div class="d-flex justify-content-between align-items-baseline mt-1">
                                    <strong class="text-primary" style="font-size:1.02rem;">
                                        <?= e($formatRupiah((int) $uc['price_self_paced'])) ?>
                                        <span class="fw-normal text-muted" style="font-size:0.74rem;">– <?= e($formatRupiah((int) $uc['price_mentoring'])) ?></span>
                                    </strong>
                                </div>
                            </div>

                            <div class="d-grid gap-2">
                                <a href="<?= e($detailUrl) ?>" class="btn btn-primary btn-sm fw-bold py-2 rounded-3" style="background:<?= e($uc['accent_color']) ?>;border-color:<?= e($uc['accent_color']) ?>;">
                                    <i class="bi bi-journal-text me-1"></i>Lihat Silabus &amp; 3 Tier Harga &rarr;
                                </a>
                                <a href="<?= e($enrollUrl) ?>" class="btn btn-outline-secondary btn-sm rounded-3 fw-semibold">
                                    <i class="bi bi-bag-check me-1"></i>Daftar Kursus Ini
                                </a>
                            </div>
                        </div>
                    </article>
                </div>
            <?php endforeach; ?>
        </div>
        <div id="catalogEmptyMsg" class="alert alert-warning rounded-4 text-center py-4 mt-3 d-none">
            Kursus yang Anda cari belum ditemukan. Coba kata kunci lain atau pilih tab <strong>Semua (40)</strong>.
        </div>
    </section>

    <!-- SECTION 3: 5 PILAR STANDAR PEMBELAJARAN & 4 JENJANG KOMPETENSI -->
    <section class="section container" id="standar-belajar">
        <div class="section-heading text-center">
            <div class="eyebrow">Standar Penyelenggaraan Kursus Nonformal</div>
            <h2>5 Model Pembelajaran Modern + 4 Jenjang Kompetensi</h2>
            <p>Setiap program kursus berdurasi 23–36 jam belajar (8–12 pertemuan, akses materi 90–180 hari) dengan penilaian langsung dari tugas mandiri masuk ke dalam <strong>Sertifikat Digital</strong>.</p>
        </div>

        <div class="row g-3 mb-4">
            <?php
            $pillars = [
                ['icon' => 'bi-play-btn-fill', 'bg' => 'primary', 'title' => '1. Self-Paced Learning', 'desc' => 'Video pembelajaran (8–12 jam), modul PDF, latihan & kuis yang dapat diakses fleksibel kapan saja.'],
                ['icon' => 'bi-camera-video-fill', 'bg' => 'success', 'title' => '2. Live Webinar', 'desc' => 'Pertemuan langsung (4–6 jam) bersama instruktur untuk demo, diskusi interaktif & tanya jawab.'],
                ['icon' => 'bi-pencil-square', 'bg' => 'warning', 'title' => '3. Practical Assignment', 'desc' => 'Tugas mandiri praktik (5–8 jam) di setiap pertemuan — skornya masuk langsung ke evaluasi Sertifikat.'],
                ['icon' => 'bi-kanban-fill', 'bg' => 'info', 'title' => '4. Final Project', 'desc' => 'Proyek akhir nyata (5–8 jam) sebagai bukti kompetensi & etalase portofolio siap kerja/karier.'],
                ['icon' => 'bi-award-fill', 'bg' => 'danger', 'title' => '5. Digital Certificate', 'desc' => 'Sertifikat penyelesaian PDF bernomor unik & terverifikasi digital lengkap dengan rekap nilai tugas.'],
            ];
            ?>
            <?php foreach ($pillars as $pl): ?>
                <div class="col-md-6 col-xl">
                    <div class="pillar-card rb-card-pop">
                        <div class="pillar-icon bg-<?= e($pl['bg']) ?>-subtle text-<?= e($pl['bg']) === 'warning' ? 'warning-emphasis' : e($pl['bg']) ?>">
                            <i class="bi <?= e($pl['icon']) ?>"></i>
                        </div>
                        <h3 class="h6 fw-bold mb-2" style="font-family:'DM Sans',sans-serif;"><?= e($pl['title']) ?></h3>
                        <p class="small text-muted mb-0" style="font-size:0.8rem;"><?= e($pl['desc']) ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- 4 Competency Levels Bar -->
        <div class="bg-white border rounded-4 p-4 shadow-sm">
            <div class="row g-3 align-items-center">
                <div class="col-lg-3">
                    <div class="small fw-bold text-primary text-uppercase" style="letter-spacing:0.8px;">Jenjang Kompetensi</div>
                    <h3 class="h5 fw-bold mb-1" style="font-family:'DM Sans',sans-serif;">Dari Pemula hingga Spesialis</h3>
                    <p class="small text-muted mb-0">Bebas mulai dari level yang paling pas dengan kemampuanmu saat ini.</p>
                </div>
                <div class="col-lg-9">
                    <div class="row g-2">
                        <div class="col-sm-6 col-md-3">
                            <div class="p-3 rounded-3 bg-primary-subtle border border-primary-subtle h-100">
                                <span class="badge bg-primary mb-1">Level 1</span>
                                <div class="fw-bold small text-dark">Foundation (Pemula)</div>
                                <div class="text-muted" style="font-size:0.75rem;">Memahami konsep &amp; menggunakan tools dasar.</div>
                            </div>
                        </div>
                        <div class="col-sm-6 col-md-3">
                            <div class="p-3 rounded-3 bg-success-subtle border border-success-subtle h-100">
                                <span class="badge bg-success mb-1">Level 2</span>
                                <div class="fw-bold small text-dark">Intermediate (Menengah)</div>
                                <div class="text-muted" style="font-size:0.75rem;">Mampu mengerjakan proyek &amp; tugas secara mandiri.</div>
                            </div>
                        </div>
                        <div class="col-sm-6 col-md-3">
                            <div class="p-3 rounded-3 bg-warning-subtle border border-warning-subtle h-100">
                                <span class="badge bg-warning text-dark mb-1">Level 3</span>
                                <div class="fw-bold small text-dark">Professional (Lanjutan)</div>
                                <div class="text-muted" style="font-size:0.75rem;">Mampu menghasilkan solusi atau produk siap pakai.</div>
                            </div>
                        </div>
                        <div class="col-sm-6 col-md-3">
                            <div class="p-3 rounded-3 bg-danger-subtle border border-danger-subtle h-100">
                                <span class="badge bg-danger mb-1">Level 4</span>
                                <div class="fw-bold small text-dark">Specialist (Spesialis)</div>
                                <div class="text-muted" style="font-size:0.75rem;">Menangani kebutuhan profesional &amp; industri khusus.</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- SECTION 4: KEGIATAN WORKSHOP & SEMINAR (2 PILIHAN — SESUAI ARAHAN PAK NASRIL!) -->
    <section class="section container" id="events">
        <div class="section-heading text-center">
            <div class="eyebrow"><i class="bi bi-calendar2-event-fill me-1"></i>Kegiatan &amp; Perkenalan Program</div>
            <h2>Ikuti Seminar &amp; Workshop Praktik Langsung</h2>
            <p>Kenalan dulu dengan kualitas pengajaran kami melalui <strong>2 pilihan kegiatan</strong> — daftar dengan <strong>alamat Gmail aktif</strong> untuk menerima E-Sertifikat resmi langsung ke email Anda!</p>
        </div>

        <div class="row g-4">
            <!-- PILIHAN 1: SEMINAR -->
            <div class="col-lg-6" data-reveal="left">
                <div class="event-portal-card">
                    <div class="p-4 text-white position-relative overflow-hidden" style="background:linear-gradient(135deg,#0c1f5c 0%,#1d4ed8 100%);">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="badge bg-warning text-dark fw-bold rounded-pill px-3 py-2">PILIHAN 1 &bull; SEMINAR</span>
                            <span class="small fw-semibold" style="color:#bfdbfe;"><i class="bi bi-envelope-check-fill me-1"></i>E-Sertifikat via Gmail</span>
                        </div>
                        <h3 class="h3 fw-bold text-white mb-2">Seminar Wawasan &amp; Tren Industri</h3>
                        <p class="small text-white-50 mb-0">
                            Pemaparan tren AI, teknologi digital, strategi pemasaran UMKM, hingga literasi keuangan modern disertai sesi tanya jawab terbuka bersama praktisi.
                        </p>
                    </div>
                    <div class="p-4 d-flex flex-column flex-grow-1">
                        <div class="small fw-bold text-uppercase text-muted mb-2" style="font-size:0.72rem;letter-spacing:0.8px;">Jadwal Seminar Terdekat (<?= count($seminars) ?> Event)</div>
                        <div class="d-grid gap-2 mb-4">
                            <?php foreach (array_slice($seminars, 0, 2) as $sm): ?>
                                <a href="<?= e(url('/events/' . $sm['slug'])) ?>" class="p-3 rounded-3 border bg-light text-dark d-flex justify-content-between align-items-center gap-2">
                                    <div>
                                        <div class="fw-bold small"><?= e($sm['title']) ?></div>
                                        <div class="text-muted" style="font-size:0.75rem;">
                                            <i class="bi bi-calendar-event text-primary me-1"></i><?= e(format_date_id($sm['event_date'])) ?> &bull; <?= e($sm['event_time']) ?>
                                        </div>
                                    </div>
                                    <span class="badge bg-primary rounded-pill">Daftar</span>
                                </a>
                            <?php endforeach; ?>
                        </div>
                        <a href="<?= e(url('/seminar')) ?>" class="btn btn-primary fw-bold rounded-pill py-2 mt-auto" style="background:#1d4ed8;border-color:#1d4ed8;">
                            <i class="bi bi-mic-fill me-2"></i>Lihat Semua Template &amp; Daftar Seminar &rarr;
                        </a>
                    </div>
                </div>
            </div>

            <!-- PILIHAN 2: WORKSHOP -->
            <div class="col-lg-6" data-reveal="right">
                <div class="event-portal-card">
                    <div class="p-4 text-white position-relative overflow-hidden" style="background:linear-gradient(135deg,#065f46 0%,#0f766e 60%,#0284c7 100%);">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="badge bg-warning text-dark fw-bold rounded-pill px-3 py-2">PILIHAN 2 &bull; WORKSHOP</span>
                            <span class="small fw-semibold" style="color:#a7f3d0;"><i class="bi bi-tools me-1"></i>Pelatihan Singkat + Praktik</span>
                        </div>
                        <h3 class="h3 fw-bold text-white mb-2">Workshop Praktik Langsung (Hands-On)</h3>
                        <p class="small text-white-50 mb-0">
                            Pelatihan singkat disertai praktik seru langsung bikin karya — seperti <strong>Workshop Dasar Game 3D Unity</strong>, <strong>Scratch Kids</strong>, dan <strong>Excel Coretax</strong> sebagai gerbang kenalan sebelum lanjut kelas penuh!
                        </p>
                    </div>
                    <div class="p-4 d-flex flex-column flex-grow-1">
                        <div class="small fw-bold text-uppercase text-muted mb-2" style="font-size:0.72rem;letter-spacing:0.8px;">Jadwal Workshop Praktik (<?= count($workshops) ?> Event)</div>
                        <div class="d-grid gap-2 mb-4">
                            <?php foreach (array_slice($workshops, 0, 2) as $ws): ?>
                                <a href="<?= e(url('/events/' . $ws['slug'])) ?>" class="p-3 rounded-3 border bg-light text-dark d-flex justify-content-between align-items-center gap-2">
                                    <div>
                                        <div class="fw-bold small"><?= e($ws['title']) ?></div>
                                        <div class="text-muted" style="font-size:0.75rem;">
                                            <i class="bi bi-calendar-event text-success me-1"></i><?= e(format_date_id($ws['event_date'])) ?> &bull; <?= e($ws['event_time']) ?>
                                        </div>
                                    </div>
                                    <span class="badge bg-success rounded-pill">Praktik</span>
                                </a>
                            <?php endforeach; ?>
                        </div>
                        <a href="<?= e(url('/workshop')) ?>" class="btn btn-success fw-bold rounded-pill py-2 mt-auto" style="background:#059669;border-color:#059669;">
                            <i class="bi bi-tools me-2"></i>Lihat Semua Template &amp; Daftar Workshop &rarr;
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- =========================================================================
         SECTION 5: CONTAINER TIM TUTOR (1 BARIS, 4 ORANG: FOTO + NAMA + SKILL)
         POSISI TEPAT SEBELUM VIDEO — SESUAI ARAHAN PAK NASRIL!
         ========================================================================= -->
    <section class="section container" id="tutor">
        <div class="section-heading text-center">
            <div class="eyebrow"><i class="bi bi-people-fill me-1"></i>Pengajar &amp; Praktisi Berpengalaman</div>
            <h2>Kenali Tim Tutor Profesional Ruang Belajar</h2>
            <p>Dibimbing langsung oleh instruktur aktif yang ramah, komunikatif, dan berpengalaman praktik di bidang Kids Coding, Software Engineering, Bisnis Digital, serta Akuntansi &amp; Perpajakan.</p>
        </div>

        <div class="row g-4">
            <?php foreach ($featuredTutors as $tut): ?>
                <div class="col-sm-6 col-lg-3" data-reveal="up">
                    <article class="tutor-card rb-card-pop">
                        <div class="tutor-photo-wrap">
                            <img src="<?= e(asset('images/' . $tut['photo_path'])) ?>" alt="<?= e($tut['full_name']) ?>" loading="lazy">
                            <span class="badge position-absolute bottom-0 start-0 m-2 rounded-pill px-3 py-1 fw-bold" style="background:rgba(7,14,51,0.82);color:#fcd34d;border:1px solid rgba(255,255,255,0.24);font-size:0.72rem;">
                                <i class="bi bi-patch-check-fill me-1"></i><?= (int) $tut['experience_years'] ?>+ Thn Pengalaman
                            </span>
                        </div>
                        <div class="p-3 p-lg-4 d-flex flex-column flex-grow-1">
                            <h3 class="h6 fw-bold text-dark mb-1" style="font-family:'DM Sans',sans-serif;"><?= e($tut['full_name']) ?></h3>
                            <div class="small fw-semibold text-primary mb-2" style="font-size:0.78rem;"><?= e($tut['role_title']) ?></div>
                            <p class="small text-muted mb-3 flex-grow-1" style="font-size:0.79rem;line-height:1.5;"><?= e($tut['bio_short']) ?></p>
                            <div class="pt-2 border-top">
                                <div class="text-uppercase text-muted fw-bold mb-1" style="font-size:0.65rem;letter-spacing:0.7px;">Keahlian / Skill Utama</div>
                                <div>
                                    <?php foreach ($tut['skills'] as $sk): ?>
                                        <span class="tutor-skill-pill"><?= e($sk) ?></span>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        </div>
                    </article>
                </div>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- SECTION 6: STEP-BY-STEP INTERAKTIF MULTI-POV (LATAR PUTIH BERSIH TANPA KOTAK — GAYA KODLAND) -->
    <section id="video-belajar" style="background:#ffffff;padding:78px 0;margin-top:64px;">
        <div class="container">
            <?php
                $reelId = 'rbHomeReel';
                $reelContext = 'UP SKILLING Ruang Belajar';
                $reelPoster = 'images/majors/ti.jpg';
                $reelProdiId = 0;
                include dirname(__DIR__) . '/partials/learning_reel.php';
            ?>
        </div>
    </section>

    <!-- SECTION 7: ARTIKEL JURNAL PILIHAN -->
    <?php if (!empty($featuredArticles)): ?>
    <section class="section container" id="articles">
        <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
            <div class="section-heading mb-0">
                <div class="eyebrow"><i class="bi bi-journal-richtext me-1"></i><?= e(lang_t('sec_articles_eyebrow')) ?></div>
                <h2 class="mb-2"><?= e(lang_t('sec_articles_title')) ?></h2>
                <p class="mx-0 mb-0"><?= e(lang_t('sec_articles_sub')) ?></p>
            </div>
            <a href="<?= e(url('/articles')) ?>" class="btn btn-outline-primary rounded-pill px-4 py-2 fw-bold">
                <?= e(lang_t('btn_all_articles')) ?> <i class="bi bi-arrow-right ms-1"></i>
            </a>
        </div>

        <div class="row g-4">
            <?php foreach ($featuredArticles as $art): ?>
                <?php
                    $artTitle = $isIntl ? (string) $art['title_en'] : (string) $art['title'];
                    $artExcerpt = $isIntl ? (string) $art['excerpt_en'] : (string) $art['excerpt'];
                ?>
                <div class="col-md-6 col-xl-3" data-reveal="up">
                    <article class="home-article-card rb-card-pop">
                        <a href="<?= e(url('/articles/' . $art['slug'])) ?>" class="home-article-cover">
                            <img src="<?= e(asset('images/majors/' . $art['cover_image'])) ?>" alt="<?= e($artTitle) ?>" loading="lazy">
                            <span class="badge position-absolute top-0 start-0 m-3 rounded-pill px-3 py-2 fw-bold" style="z-index:2;background:rgba(7,14,51,0.82);color:#fcd34d;border:1px solid rgba(255,255,255,0.25);">
                                UP SKILLING &bull; <?= e($art['prodi_code']) ?>
                            </span>
                            <span class="badge position-absolute bottom-0 end-0 m-3 rounded-pill px-2 py-1" style="z-index:2;background:rgba(15,23,42,0.78);color:#fff;font-size:0.72rem;">
                                <i class="bi bi-clock me-1"></i><?= (int) $art['read_minutes'] ?> <?= e(lang_t('read_min')) ?>
                            </span>
                        </a>
                        <div class="p-3 p-lg-4 d-flex flex-column flex-grow-1">
                            <div class="small text-muted mb-1" style="font-size:0.76rem;">
                                <i class="bi bi-person-circle text-primary me-1"></i><?= e($art['author_name']) ?>
                            </div>
                            <h3 class="h6 fw-bold text-dark mb-2" style="font-family:'DM Sans',sans-serif;line-height:1.4;">
                                <a href="<?= e(url('/articles/' . $art['slug'])) ?>" class="text-dark"><?= e($artTitle) ?></a>
                            </h3>
                            <p class="small text-muted mb-3 flex-grow-1" style="font-size:0.82rem;"><?= e($artExcerpt) ?></p>
                            <a href="<?= e(url('/articles/' . $art['slug'])) ?>" class="btn btn-sm btn-outline-primary rounded-pill fw-bold mt-auto align-self-start px-3">
                                <?= e(lang_t('btn_read_article')) ?> &rarr;
                            </a>
                        </div>
                    </article>
                </div>
            <?php endforeach; ?>
        </div>
    </section>
    <?php endif; ?>

    <!-- CONTACT US SECTION -->
    <section class="contact-section" id="contact">
        <div class="container">
            <div class="contact-box text-center">
                <div class="contact-icon"><i class="bi bi-headset"></i></div>
                <span class="eyebrow" style="color:var(--brand-mid);">KONSULTASI GRATIS</span>
                <h2 class="h3 fw-bold mt-2 mb-2">Bingung Pilih Program UP SKILLING, Workshop atau Kelas Anak?</h2>
                <p class="text-muted small mx-auto mb-4" style="max-width:540px;">
                    Tim konsultan Ruang Belajar siap membantu memilihkan kursus yang tepat — mulai dari Kids Coding (8–16 tahun), pelatihan kerja IT/Bisnis/Akuntansi, hingga pelatihan corporate &amp; workshop komunitas.
                </p>
                <div class="d-flex flex-wrap justify-content-center gap-3">
                    <a href="<?= e(url('/beli-paket')) ?>" class="btn btn-primary rounded-pill px-4 py-2 fw-bold" style="background:var(--brand);border-color:var(--brand);">
                        <i class="bi bi-bag-check-fill me-2"></i>Daftar Kursus UP SKILLING
                    </a>
                    <a href="<?= e(url('/workshop')) ?>" class="btn btn-outline-primary rounded-pill px-4 py-2 fw-bold">
                        <i class="bi bi-tools me-2"></i>Coba Workshop Praktik Dulu
                    </a>
                    <a href="https://wa.me/<?= e($appConfig['whatsapp'] ?? '6281234567890') ?>" target="_blank" rel="noopener" class="btn btn-success rounded-pill px-4 py-2 fw-bold">
                        <i class="bi bi-whatsapp me-2"></i>Konsultasi via WhatsApp
                    </a>
                </div>
            </div>
        </div>
    </section>
</main>

<!-- SNOWY EVERGREEN HILLS HORIZON + FESTIVE CHRISTMAS GREETING STRIP -->
<div class="rb-xmas-snow-hills" aria-hidden="true">
    <svg viewBox="0 0 1440 80" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg">
        <path d="M0 44C180 12 360 66 560 40C760 14 960 62 1180 34C1310 18 1390 28 1440 36V80H0Z" fill="#e2e8f0" fill-opacity="0.65"/>
        <path d="M0 58C220 26 420 74 680 48C940 22 1160 68 1440 44V80H0Z" fill="#7f1d1d"/>
        <g fill="#065f46" fill-opacity="0.9">
            <polygon points="90,56 76,78 104,78"/><polygon points="90,42 79,62 101,62"/>
            <polygon points="122,60 112,78 132,78"/><polygon points="122,49 114,65 130,65"/>
            <polygon points="1310,54 1295,78 1325,78"/><polygon points="1310,40 1299,60 1321,60"/>
            <polygon points="1348,58 1336,78 1360,78"/><polygon points="1348,46 1339,64 1357,64"/>
        </g>
    </svg>
</div>
<div class="rb-xmas-footer-banner text-center">
    <div class="container">
        🎄 Selamat Menyambut Natal 2026 &amp; Tahun Baru 2027 &mdash; Tingkatkan Skill &amp; Raih Sertifikat Digital Bersama UP SKILLING Ruang Belajar! ✨
    </div>
</div>

<!-- RICH DARK FOOTER -->
<footer class="site-footer-new">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-4 col-sm-6">
                <h3 class="footer-brand">Ruang Belajar<span>.</span></h3>
                <p class="small text-white-50">
                    Platform pendidikan nonformal &amp; UP SKILLING multi-academy yang memadukan Self-Paced Learning, Live Webinar, Tugas Mandiri, Final Project, dan Sertifikat Digital terverifikasi untuk anak hingga profesional.
                </p>
                <address class="small text-white-50 mb-0">
                    <?= e($appConfig['address']) ?><br>
                    Telp: <?= e($appConfig['phone']) ?><br>
                    Email: <?= e($appConfig['email']) ?>
                </address>
            </div>

            <div class="col-lg-2 col-sm-6">
                <h4>Program &amp; Portal</h4>
                <ul>
                    <li><a href="<?= e(url('/up-skilling')) ?>">UP SKILLING (40 Kursus)</a></li>
                    <li><a href="<?= e(url('/seminar')) ?>">1. Seminar</a></li>
                    <li><a href="<?= e(url('/workshop')) ?>">2. Workshop Praktik</a></li>
                    <li><a href="<?= e(url('/articles')) ?>"><?= e(lang_t('nav_articles')) ?></a></li>
                    <li><a href="<?= e(url('/trial')) ?>" class="text-info fw-semibold"><?= e(lang_t('nav_trial')) ?></a></li>
                    <li><a href="<?= e(url('/faq')) ?>"><?= e(lang_t('nav_faq')) ?></a></li>
                    <li><a href="<?= e(url('/login/mahasiswa')) ?>" class="text-warning fw-semibold">Login Peserta</a></li>
                    <li><a href="<?= e(url('/login/dosen')) ?>">Portal Tutor / Mentor</a></li>
                    <li><a href="<?= e(url('/login/admin')) ?>" class="text-white-50">Login Admin</a></li>
                </ul>
            </div>

            <div class="col-lg-3 col-sm-6">
                <h4>3 Academy UP SKILLING</h4>
                <ul>
                    <?php foreach ($academies as $ac): ?>
                        <li>
                            <a href="<?= e(url('/up-skilling?academy=' . strtolower((string) $ac['code']))) ?>">
                                <?= e($ac['name']) ?> (<?= (int) $ac['course_count'] ?>)
                            </a>
                        </li>
                    <?php endforeach; ?>
                    <li><a href="<?= e(url('/up-skilling/it-01')) ?>">Kids Coding with Scratch</a></li>
                    <li><a href="<?= e(url('/up-skilling/it-06')) ?>">PHP &amp; MySQL Web Dev</a></li>
                    <li><a href="<?= e(url('/up-skilling/af-05')) ?>">Perpajakan &amp; Coretax</a></li>
                </ul>
            </div>

            <div class="col-lg-3 col-sm-6">
                <h4>Ikuti Ruang Belajar</h4>
                <div class="mb-4 d-flex align-items-center">
                    <a class="social-link" href="#contact" aria-label="Instagram" title="Instagram"><i class="bi bi-instagram"></i></a>
                    <a class="social-link" href="#contact" aria-label="YouTube" title="YouTube"><i class="bi bi-youtube"></i></a>
                    <a class="social-link" href="#contact" aria-label="TikTok" title="TikTok"><i class="bi bi-tiktok"></i></a>
                    <a class="social-link" href="#contact" aria-label="LinkedIn" title="LinkedIn"><i class="bi bi-linkedin"></i></a>
                </div>
                <h4 class="mb-2">Info Workshop &amp; Promo</h4>
                <form id="newsletterForm">
                    <div class="input-group">
                        <input type="email" class="form-control form-control-sm rounded-start-pill border-0 px-3" placeholder="Alamat Gmail Anda..." required>
                        <button type="submit" class="btn btn-warning btn-sm rounded-end-pill fw-bold px-3">Kirim</button>
                    </div>
                </form>
            </div>
        </div>

        <div class="footer-bottom-new">
            &copy; <?= date('Y') ?> <strong>Ruang Belajar</strong> &mdash; Dikembangkan oleh <strong><?= e($appConfig['author'] ?? 'Muhammad Ikhsan Habibie') ?></strong>. All Rights Reserved.
        </div>
    </div>
</footer>

<a href="https://wa.me/<?= e($appConfig['whatsapp'] ?? '6281234567890') ?>?text=Halo%20Ruang%20Belajar%2C%20saya%20tertarik%20program%20UP%20SKILLING%20dan%20Workshop"
   target="_blank" rel="noopener" class="floating-consultant">
    <i class="bi bi-headset fs-5"></i>
    <span><?= e(lang_t('float_consult')) ?></span>
</a>

<script src="<?= e(asset('vendor/bootstrap/js/bootstrap.bundle.min.js')) ?>"></script>
<script src="<?= e(asset('js/animations.js')) ?>"></script>
<script src="<?= e(asset('js/christmas.js')) ?>"></script>
<script>
// Live Localized Date & Clock
function updateDateTime() {
    const now = new Date();
    const langMap = { id: 'id-ID', en: 'en-US', ja: 'ja-JP', ms: 'ms-MY' };
    const locale = langMap[document.documentElement.lang] || 'id-ID';
    const tgl = document.getElementById('tanggalSekarang');
    const jam = document.getElementById('jamSekarang');
    if (tgl) {
        tgl.textContent = new Intl.DateTimeFormat(locale, {
            weekday: 'long', day: 'numeric', month: 'long', year: 'numeric'
        }).format(now);
    }
    if (jam) {
        jam.textContent = now.toLocaleTimeString(locale, {
            hour: '2-digit', minute: '2-digit', second: '2-digit', hour12: false
        });
    }
}
updateDateTime();
setInterval(updateDateTime, 1000);

// Interactive 40-Course UP SKILLING Catalog Filter & Search
let activeCatalogTab = 'phase1';
const tabBtns = document.querySelectorAll('#catalogTabBar .filter-pill');
const courseCards = document.querySelectorAll('#upskillingGrid .course-item');
const searchInput = document.getElementById('courseSearchInput');
const emptyMsg = document.getElementById('catalogEmptyMsg');

function applyCatalogFilter() {
    const q = (searchInput?.value || '').trim().toLowerCase();
    let visible = 0;
    courseCards.forEach((card) => {
        const ac = card.dataset.academy || '';
        const isKids = card.dataset.kids === '1';
        const phase = card.dataset.phase || '1';
        const hay = card.dataset.search || '';

        let matchTab = true;
        if (q === '') {
            if (activeCatalogTab === 'phase1') matchTab = (phase === '1');
            else if (activeCatalogTab === 'kids') matchTab = isKids;
            else if (activeCatalogTab === 'it' || activeCatalogTab === 'bm' || activeCatalogTab === 'af') matchTab = (ac === activeCatalogTab);
            else matchTab = true;
        } else {
            matchTab = hay.includes(q);
            if (activeCatalogTab === 'kids') matchTab = matchTab && isKids;
            else if (activeCatalogTab === 'it' || activeCatalogTab === 'bm' || activeCatalogTab === 'af') matchTab = matchTab && (ac === activeCatalogTab);
        }

        card.style.display = matchTab ? '' : 'none';
        if (matchTab) visible++;
    });
    emptyMsg?.classList.toggle('d-none', visible > 0);
}

window.rbSelectCatalogTab = function (tab) {
    activeCatalogTab = tab;
    tabBtns.forEach((b) => b.classList.toggle('active', b.dataset.tab === tab));
    applyCatalogFilter();
};

tabBtns.forEach((btn) => {
    btn.addEventListener('click', () => window.rbSelectCatalogTab(btn.dataset.tab || 'phase1'));
});
searchInput?.addEventListener('input', applyCatalogFilter);

document.getElementById('newsletterForm')?.addEventListener('submit', (e) => {
    e.preventDefault();
    alert('Terima kasih! Informasi jadwal Workshop, Seminar & promo UP SKILLING akan dikirim ke Gmail Anda.');
    e.target.reset();
});
</script>
</body>
</html>
