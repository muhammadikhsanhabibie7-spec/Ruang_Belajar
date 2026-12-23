<?php
$meta = $major['meta'];
$courses = $major['courses'] ?? [];
$benefits = $meta['benefits'] ?? [];
$outcomes = $meta['outcomes'] ?? [];
$pid = (int) $major['id'];
$codeLower = strtolower((string) $major['code']);
$formatRupiah = static fn (int $n): string => 'Rp ' . number_format($n, 0, ',', '.');
$minPrice = !empty($packages) ? min(array_map(static fn ($p) => (int) $p['price_discount'], $packages)) : 249000;
$isIntl = \App\Core\Lang::isInternational();
$videoFile = in_array(strtoupper((string) $major['code']), ['TI', 'SI', 'MI', 'DKV'], true)
    ? 'videos/learning_session.mp4'
    : 'videos/learning_session_class.mp4';
?>
<!DOCTYPE html>
<html lang="<?= e(\App\Core\Lang::current()) ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($title ?? 'Kursus Nonformal UP SKILLING ' . $major['name']) ?></title>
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
            --accent: <?= e($meta['accent'] ?? '#1d4ed8') ?>;
            --orange: #f97316;
            --orange-dark: #ea580c;
            --line: #e2e8f0;
            --shadow: 0 14px 36px rgba(12, 31, 92, 0.08);
        }
        * { box-sizing: border-box; }
        html { scroll-behavior: smooth; }
        body {
            margin: 0;
            font-family: "DM Sans", system-ui, sans-serif;
            color: var(--ink);
            background: #ffffff;
            line-height: 1.65;
        }
        a { text-decoration: none; }

        /* Sticky Clean Topbar */
        .top-nav {
            background: rgba(255, 255, 255, 0.96);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid var(--line);
            position: sticky;
            top: 0;
            z-index: 1030;
        }
        .brand-mark {
            display: inline-grid;
            place-items: center;
            width: 36px; height: 36px;
            border-radius: 10px;
            background: linear-gradient(135deg, #fbbf24 0%, #f59e0b 100%);
            color: #070e33;
            font-weight: 800;
            margin-right: 10px;
        }
        .btn-cta-orange {
            background: linear-gradient(135deg, #fb923c 0%, #f97316 100%);
            color: #fff !important;
            border: 0;
            border-radius: 999px;
            font-weight: 800;
            padding: 10px 24px;
            box-shadow: 0 8px 20px rgba(249, 115, 22, 0.3);
            transition: 0.2s ease;
        }
        .btn-cta-orange:hover {
            background: linear-gradient(135deg, #f97316 0%, #ea580c 100%);
            transform: translateY(-2px);
            box-shadow: 0 12px 26px rgba(249, 115, 22, 0.4);
        }

        /* Split Full-Width Hero (Signature Ruangguru Privat Style!) */
        .major-hero {
            position: relative;
            overflow: hidden;
            background: <?= e($meta['gradient']) ?>;
            color: #fff;
            min-height: 490px;
            display: flex;
            align-items: center;
        }
        .major-hero-photo {
            position: absolute;
            top: 0; right: 0; bottom: 0;
            width: 56%;
            background-image: url('<?= e(asset('images/majors/' . ($meta['image'] ?? 'ti.jpg'))) ?>');
            background-size: cover;
            background-position: center;
            z-index: 0;
        }
        .major-hero-photo::before {
            content: "";
            position: absolute;
            inset: 0;
            background: linear-gradient(90deg, var(--accent) 0%, rgba(12, 31, 92, 0.72) 28%, rgba(12, 31, 92, 0.22) 68%, rgba(12, 31, 92, 0.35) 100%);
        }
        .major-hero::before {
            content: "";
            position: absolute;
            inset: 0;
            background: linear-gradient(90deg, rgba(7, 14, 51, 0.94) 0%, rgba(12, 31, 92, 0.88) 46%, rgba(12, 31, 92, 0.12) 100%);
            z-index: 1;
        }
        .major-hero-inner {
            position: relative;
            z-index: 2;
            padding: 54px 0;
        }
        .major-hero h1 {
            font-size: clamp(1.9rem, 3.6vw, 2.85rem);
            font-weight: 800;
            line-height: 1.18;
            margin: 12px 0 10px;
        }
        .hero-trust-box {
            background: rgba(7, 14, 51, 0.45);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 18px;
            padding: 18px 22px;
            max-width: 470px;
            margin: 22px 0;
        }
        .hero-trust-row {
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 0.94rem;
            font-weight: 600;
            margin-bottom: 10px;
        }
        .hero-trust-row:last-child { margin-bottom: 0; }
        .hero-trust-icon {
            width: 32px; height: 32px;
            border-radius: 10px;
            background: rgba(251, 191, 36, 0.2);
            color: #fcd34d;
            display: inline-grid;
            place-items: center;
            flex-shrink: 0;
        }
        .hero-order-pill {
            background: #fff;
            border-radius: 999px;
            padding: 6px 6px 6px 18px;
            max-width: 600px;
            display: flex;
            align-items: center;
            gap: 10px;
            box-shadow: 0 14px 32px rgba(7, 14, 51, 0.28);
        }
        .hero-order-pill select {
            border: 0;
            outline: 0;
            box-shadow: none !important;
            font-weight: 600;
            color: var(--ink);
            font-size: 0.92rem;
            background: transparent;
        }

        /* 3-Column Value Strip (Soft Mint/Blue Panel) */
        .value-strip {
            background: #f0f9ff;
            border-bottom: 1px solid #e0f2fe;
            padding: 46px 0;
        }
        .value-card {
            background: #fff;
            border: 1px solid #e0f2fe;
            border-radius: 18px;
            padding: 22px 24px;
            height: 100%;
            box-shadow: 0 10px 26px rgba(12, 31, 92, 0.05);
            display: flex;
            align-items: flex-start;
            gap: 16px;
        }
        .value-icon {
            width: 52px; height: 52px;
            border-radius: 14px;
            display: grid; place-items: center;
            font-size: 1.45rem;
            flex-shrink: 0;
        }

        /* Section Titles */
        .sec-pad { padding: 68px 0; }
        .sec-title {
            font-size: clamp(1.55rem, 2.6vw, 2.15rem);
            font-weight: 800;
            color: var(--ink);
            margin-bottom: 10px;
        }

        /* Benefit Cards & Curriculum */
        .benefit-box {
            background: #fff;
            border: 1px solid var(--line);
            border-radius: 18px;
            padding: 22px;
            height: 100%;
            box-shadow: var(--shadow);
            transition: 0.24s ease;
        }
        .benefit-box:hover {
            transform: translateY(-4px);
            border-color: #93c5fd;
        }
        .benefit-ic {
            width: 46px; height: 46px;
            border-radius: 13px;
            display: inline-grid; place-items: center;
            font-size: 1.25rem;
            margin-bottom: 14px;
        }
        .course-row-card {
            background: #fff;
            border: 1px solid var(--line);
            border-radius: 16px;
            padding: 16px 20px;
            transition: 0.2s;
        }
        .course-row-card:hover {
            border-color: #93c5fd;
            background: #f8fbff;
        }

        /* Iconic 3 Mentor Cards (Signature Ruangguru Privat Style!) */
        .mentor-card-wrap { padding-top: 48px; height: 100%; }
        .mentor-card {
            background: linear-gradient(165deg, #0b3b75 0%, #0e4f94 55%, #07264d 100%);
            color: #fff;
            border-radius: 22px;
            padding: 62px 24px 26px;
            position: relative;
            height: 100%;
            box-shadow: 0 18px 40px rgba(7, 38, 77, 0.2);
            transition: 0.25s ease;
        }
        .mentor-card:hover { transform: translateY(-6px); }
        .mentor-avatar {
            width: 92px; height: 92px;
            border-radius: 50%;
            border: 4px solid #fff;
            position: absolute;
            top: -46px;
            left: 50%;
            transform: translateX(-50%);
            display: grid; place-items: center;
            font-size: 1.85rem;
            font-weight: 800;
            color: #fff;
            box-shadow: 0 10px 24px rgba(0, 0, 0, 0.22);
        }
        .mentor-list {
            list-style: none;
            padding: 0;
            margin: 16px 0 0;
        }
        .mentor-list li {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            font-size: 0.86rem;
            color: rgba(255, 255, 255, 0.9);
            margin-bottom: 10px;
        }
        .mentor-list i { color: #38bdf8; margin-top: 3px; flex-shrink: 0; }

        /* 3 Student Testimonial Cards */
        .testi-wrap { padding-top: 34px; height: 100%; }
        .testi-card {
            background: #fff;
            border: 1px solid var(--line);
            border-radius: 20px;
            padding: 46px 24px 20px;
            position: relative;
            height: 100%;
            display: flex;
            flex-direction: column;
            box-shadow: var(--shadow);
        }
        .testi-avatar {
            width: 64px; height: 64px;
            border-radius: 50%;
            border: 3px solid #fff;
            position: absolute;
            top: -32px;
            left: 24px;
            display: grid; place-items: center;
            font-weight: 800;
            font-size: 1.2rem;
            color: #fff;
            box-shadow: 0 8px 18px rgba(12, 31, 92, 0.18);
        }

        /* 6 Easy Steps Grid */
        .easy-step-card {
            background: #fff;
            border: 1px solid var(--line);
            border-radius: 20px;
            padding: 26px 22px;
            height: 100%;
            text-align: center;
            box-shadow: 0 10px 26px rgba(12, 31, 92, 0.05);
            transition: 0.22s;
        }
        .easy-step-card:hover { transform: translateY(-4px); border-color: #93c5fd; }
        .easy-step-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 44px; height: 44px;
            border-radius: 14px;
            background: #0ea5e9;
            color: #fff;
            font-weight: 800;
            font-size: 1.1rem;
            margin-bottom: 14px;
            box-shadow: 0 8px 18px rgba(14, 165, 233, 0.25);
        }
        .easy-step-art {
            width: 72px; height: 72px;
            margin: 0 auto 14px;
            border-radius: 20px;
            background: #eff6ff;
            color: var(--brand);
            display: grid; place-items: center;
            font-size: 2rem;
        }

        /* FAQ Accordion */
        .faq-acc .accordion-item {
            border: 1px solid var(--line);
            border-radius: 14px !important;
            overflow: hidden;
            margin-bottom: 12px;
            box-shadow: 0 4px 12px rgba(12, 31, 92, 0.04);
        }
        .faq-acc .accordion-button {
            font-weight: 700;
            color: var(--ink);
            background: #fff;
            padding: 16px 20px;
        }
        .faq-acc .accordion-button:not(.collapsed) {
            background: #eff6ff;
            color: var(--brand);
            box-shadow: none;
        }

        /* Other Majors Directory */
        .other-major-link {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 12px 14px;
            border-radius: 12px;
            border: 1px solid var(--line);
            background: #fff;
            color: var(--ink);
            font-weight: 600;
            font-size: 0.9rem;
            transition: 0.2s;
        }
        .other-major-link:hover, .other-major-link.current {
            border-color: var(--brand);
            background: #eff6ff;
            color: var(--brand);
        }

        /* Floating Tanya Konsultan Pill */
        .floating-consultant {
            position: fixed;
            right: 22px;
            bottom: 22px;
            z-index: 1050;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%);
            color: #fff !important;
            padding: 11px 18px;
            border-radius: 999px;
            font-weight: 800;
            font-size: 0.84rem;
            box-shadow: 0 12px 28px rgba(2, 132, 199, 0.38);
            transition: 0.2s;
        }
        .floating-consultant:hover {
            transform: translateY(-3px);
            box-shadow: 0 16px 34px rgba(2, 132, 199, 0.48);
        }

        /* Per-Major Articles & Autoplay Video Stage */
        .major-article-card {
            background: #fff;
            border: 1px solid var(--line);
            border-radius: 20px;
            overflow: hidden;
            height: 100%;
            display: flex;
            flex-direction: column;
            box-shadow: var(--shadow);
        }
        .major-article-cover {
            position: relative;
            height: 185px;
            overflow: hidden;
            display: block;
        }
        .major-article-cover img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.55s cubic-bezier(0.22, 1, 0.36, 1);
        }
        .major-article-card:hover .major-article-cover img { transform: scale(1.08); }
        .major-article-cover::after {
            content: "";
            position: absolute;
            inset: 0;
            background: linear-gradient(180deg, rgba(7,14,51,0.12) 0%, rgba(7,14,51,0.72) 100%);
        }
        .rb-video-stage {
            position: relative;
            border-radius: 22px;
            overflow: hidden;
            border: 2px solid rgba(255, 255, 255, 0.24);
            background: #04091e;
            box-shadow: 0 24px 54px rgba(0, 0, 0, 0.42);
            aspect-ratio: 16 / 9;
        }
        .rb-video-stage video {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }
        .rb-video-hud {
            position: absolute;
            inset: 0;
            pointer-events: none;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 16px;
            background: linear-gradient(180deg, rgba(7,14,51,0.45) 0%, rgba(7,14,51,0) 35%, rgba(7,14,51,0) 68%, rgba(7,14,51,0.68) 100%);
        }
        .rb-video-pill {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: rgba(7, 14, 51, 0.74);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.24);
            color: #fff;
            border-radius: 999px;
            padding: 6px 14px;
            font-size: 0.74rem;
            font-weight: 800;
            letter-spacing: 0.5px;
        }
        .rb-video-btn {
            pointer-events: auto;
            width: 38px;
            height: 38px;
            border-radius: 50%;
            border: 1px solid rgba(255, 255, 255, 0.28);
            background: rgba(7, 14, 51, 0.74);
            backdrop-filter: blur(10px);
            color: #fff;
            display: inline-grid;
            place-items: center;
            cursor: pointer;
            transition: 0.2s;
        }
        .rb-video-btn:hover {
            background: #fbbf24;
            color: #070e33;
            border-color: #fbbf24;
            transform: scale(1.08);
        }

        @media (max-width: 991.98px) {
            .major-hero-photo { width: 100%; opacity: 0.32; }
            .major-hero::before { background: rgba(7, 14, 51, 0.78); }
            .hero-order-pill { flex-direction: column; border-radius: 18px; padding: 12px; }
            .hero-order-pill .btn-cta-orange { width: 100%; }
        }
    </style>
</head>
<body>

<!-- STICKY TOP NAVBAR -->
<nav class="navbar navbar-expand-lg top-nav">
    <div class="container py-1">
        <a class="navbar-brand d-flex align-items-center fw-bold text-dark rb-scroll-brand" href="<?= e(url('/')) ?>">
            <?= rb_brand_logo(false, lang_t('brand_sub'), 36) ?>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#detailNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="detailNav">
            <ul class="navbar-nav mx-auto gap-lg-2">
                <li class="nav-item"><a class="nav-link fw-semibold" href="#benefit">Benefit &amp; Modul Kursus</a></li>
                <li class="nav-item"><a class="nav-link fw-semibold" href="#mentor">Tutor &amp; Mentor</a></li>
                <li class="nav-item"><a class="nav-link fw-semibold" href="#artikel-jurusan"><?= e(lang_t('nav_articles')) ?></a></li>
                <li class="nav-item"><a class="nav-link fw-semibold" href="<?= e(url('/trial?prodi=' . $pid)) ?>"><?= e(lang_t('nav_trial')) ?></a></li>
                <li class="nav-item"><a class="nav-link fw-semibold" href="<?= e(url('/faq')) ?>"><?= e(lang_t('nav_faq')) ?></a></li>
            </ul>
            <div class="d-flex flex-wrap align-items-center gap-2 mt-2 mt-lg-0">
                <?= rb_lang_switcher(false) ?>
                <a href="<?= e(url('/trial?prodi=' . $pid)) ?>" class="btn btn-outline-primary btn-sm rounded-pill px-3 fw-bold">
                    <i class="bi bi-gift-fill me-1"></i>Free Trial
                </a>
                <a href="<?= e(url('/beli-paket?prodi=' . $pid)) ?>" class="btn btn-cta-orange btn-shimmer btn-sm px-4 py-2">
                    <?= e(lang_t('btn_subscribe_now')) ?>
                </a>
            </div>
        </div>
    </div>
</nav>

<!-- SPLIT FULL-WIDTH HERO BANNER (CHRISTMAS EDITION) -->
<section class="major-hero">
    <div class="major-hero-photo"></div>
    <?php include dirname(__DIR__) . '/partials/xmas_hero_decor.php'; ?>
    <div class="container major-hero-inner">
        <div class="row align-items-center">
            <div class="col-lg-7">
                <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                    <span class="badge bg-warning text-dark fw-bold rounded-pill px-3 py-2">
                        <i class="bi <?= e($meta['icon']) ?> me-1"></i>KURSUS NONFORMAL UP SKILLING &bull; <?= e($major['code']) ?>
                    </span>
                    <span class="badge rounded-pill px-3 py-2 fw-semibold" style="background:rgba(255,255,255,0.16);border:1px solid rgba(255,255,255,0.34);color:#ffffff;backdrop-filter:blur(8px);">
                        Berbasis Praktik &bull; <?= e($major['faculty']) ?>
                    </span>
                </div>

                <h1><?= e(lang_t('detail_hero_prefix')) ?> <?= e($major['name']) ?></h1>
                <p class="text-white-50 mb-0" style="font-size:1.02rem;max-width:540px;">
                    Kursus nonformal terstruktur Level 1 (Foundation) hingga Level 4 (Specialist) lengkap dengan Proyek Akhir &amp; Sertifikat Digital. <?= e($meta['tagline']) ?>
                </p>

                <!-- 3-Bullet Trust Card -->
                <div class="hero-trust-box">
                    <div class="hero-trust-row">
                        <span class="hero-trust-icon"><i class="bi bi-person-check-fill"></i></span>
                        <span>Dibimbing langsung oleh tutor &amp; praktisi bidang <?= e($major['name']) ?></span>
                    </div>
                    <div class="hero-trust-row">
                        <span class="hero-trust-icon"><i class="bi bi-sliders"></i></span>
                        <span>Belajar fleksibel via Self-Paced, Live Webinar, hingga Mentoring Kelas Kecil</span>
                    </div>
                    <div class="hero-trust-row">
                        <span class="hero-trust-icon"><i class="bi bi-shield-check"></i></span>
                        <span>Tugas Mandiri per pertemuan masuk ke Sertifikat Kompetensi Digital PDF</span>
                    </div>
                </div>

                <!-- Inline Quick Package Picker & Submit -->
                <form method="GET" action="<?= e(url('/beli-paket')) ?>" class="hero-order-pill">
                    <input type="hidden" name="prodi" value="<?= $pid ?>">
                    <i class="bi bi-box2-heart-fill text-primary fs-5 d-none d-md-inline"></i>
                    <select name="paket" class="form-select flex-grow-1" aria-label="Pilih Paket Belajar">
                        <?php foreach ($packages as $pkg): ?>
                            <option value="<?= e($pkg['slug']) ?>" <?= (int) $pkg['is_featured'] === 1 ? 'selected' : '' ?>>
                                <?= e($pkg['name']) ?> &mdash; <?= e($formatRupiah((int) $pkg['price_discount'])) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <button type="submit" class="btn btn-cta-orange text-nowrap">
                        <?= e(lang_t('btn_register_buy')) ?> <i class="bi bi-arrow-right ms-1"></i>
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>

<!-- 3-COLUMN VALUE PROPOSITION STRIP -->
<section class="value-strip">
    <div class="container">
        <h2 class="h4 fw-bold text-center mb-4"><?= e(lang_t('detail_why_prefix')) ?> <?= e($major['name']) ?> <?= e(lang_t('detail_why_suffix')) ?></h2>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="value-card">
                    <div class="value-icon bg-warning-subtle text-warning-emphasis"><i class="bi bi-star-fill"></i></div>
                    <div>
                        <div class="fw-bold fs-5 text-dark">4.9 / 5 <i class="bi bi-star-fill text-warning fs-6"></i></div>
                        <div class="small text-muted">Rata-rata kepuasan peserta setelah menyelesaikan kursus nonformal UP SKILLING &amp; Portal LMS.</div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="value-card">
                    <div class="value-icon bg-primary-subtle text-primary"><i class="bi bi-wallet2"></i></div>
                    <div>
                        <div class="fw-bold fs-5 text-dark">Mulai <?= e($formatRupiah($minPrice)) ?> <span class="fs-6 fw-normal text-muted">/program</span></div>
                        <div class="small text-muted">Biaya kursus terjangkau (3 pilihan tier), termasuk modul 8–12 sesi, Tugas Mandiri &amp; Sertifikat Digital.</div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="value-card">
                    <div class="value-icon bg-success-subtle text-success"><i class="bi bi-laptop-fill"></i></div>
                    <div>
                        <div class="fw-bold fs-5 text-dark">Online, Tatap Muka &amp; Hybrid</div>
                        <div class="small text-muted">Metode belajar fleksibel untuk pelajar, pencari kerja, karyawan &amp; umum — lengkap dengan rekaman sesi.</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- SECTION BENEFIT EKSKLUSIF & KURIKULUM MODUL KURSUS -->
<section class="sec-pad container" id="benefit">
    <div class="text-center mb-5">
        <span class="badge bg-primary-subtle text-primary rounded-pill px-3 py-2 fw-bold mb-2">BENEFIT &amp; KURIKULUM NONFORMAL</span>
        <h2 class="sec-title">Benefit Eksklusif untuk Peserta <?= e($major['name']) ?></h2>
        <p class="text-muted mx-auto" style="max-width:660px;">
            Seluruh fasilitas di bawah langsung aktif begitu kamu mendaftar kursus dan masuk melalui <strong>Portal Peserta Ruang Belajar</strong>.
        </p>
    </div>

    <div class="row g-4 mb-5">
        <?php foreach ($benefits as $bf): ?>
            <div class="col-md-6 col-lg-4">
                <div class="benefit-box">
                    <div class="benefit-ic bg-<?= e($bf['color']) ?>-subtle text-<?= e($bf['color']) === 'warning' ? 'warning-emphasis' : e($bf['color']) ?>">
                        <i class="bi <?= e($bf['icon']) ?>"></i>
                    </div>
                    <h3 class="h6 fw-bold text-dark mb-2"><?= e($bf['title']) ?></h3>
                    <p class="small text-muted mb-0"><?= e($bf['desc']) ?></p>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <!-- Kurikulum Modul Kursus & Prospek Karier -->
    <div class="p-4 p-lg-5 rounded-4 border" style="background:#f8fafc;">
        <div class="row g-4 align-items-start">
            <div class="col-lg-8">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
                    <div>
                        <h3 class="h5 fw-bold text-dark mb-1"><i class="bi bi-journal-bookmark-fill text-primary me-2"></i>Daftar Modul Kursus <?= e($major['name']) ?></h3>
                        <p class="small text-muted mb-0">Tersedia <?= count($courses) ?> modul praktik inti lengkap dengan panduan PDF/Excel, video, Tugas Mandiri &amp; Proyek Akhir.</p>
                    </div>
                    <span class="badge bg-primary rounded-pill px-3 py-2"><?= count($courses) ?> Modul Kursus</span>
                </div>
                <div class="d-grid gap-3">
                    <?php foreach ($courses as $idx => $c): ?>
                        <div class="course-row-card">
                            <div class="d-flex justify-content-between align-items-start gap-3 flex-wrap flex-sm-nowrap">
                                <div class="d-flex align-items-start gap-3">
                                    <span class="badge rounded-3 d-inline-grid fw-bold flex-shrink-0" style="place-items:center;width:34px;height:34px;background:var(--accent);color:#fff;">
                                        <?= str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT) ?>
                                    </span>
                                    <div>
                                        <div class="d-flex flex-wrap align-items-center gap-2">
                                            <span class="badge bg-light text-dark border"><?= e($c['code']) ?></span>
                                            <strong class="text-dark"><?= e($c['name']) ?></strong>
                                            <span class="badge bg-success-subtle text-success-emphasis" style="font-size:0.7rem;"><?= e($c['course_type']) ?></span>
                                        </div>
                                        <div class="small text-muted mt-1"><?= e($c['description']) ?></div>
                                        <div class="d-flex flex-wrap gap-3 mt-2" style="font-size:0.76rem;">
                                            <span class="text-primary fw-semibold"><i class="bi bi-file-earmark-pdf me-1"></i>8–12 Sesi LMS</span>
                                            <span class="text-success fw-semibold"><i class="bi bi-chat-left-text me-1"></i>Diskusi Tutor</span>
                                            <span class="text-warning-emphasis fw-semibold"><i class="bi bi-pencil-square me-1"></i>Tugas Mandiri &amp; Sertifikat</span>
                                        </div>
                                    </div>
                                </div>
                                <span class="badge bg-info-subtle text-info-emphasis border border-info-subtle text-nowrap px-3 py-2">
                                    <?= max(8, (int) $c['credits'] * 4) ?> Jam &bull; Level <?= min(4, max(1, (int) ceil(((int) $c['semester_recommended']) / 2))) ?>
                                </span>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="bg-white border rounded-4 p-4 shadow-sm mb-3">
                    <div class="text-uppercase fw-bold text-primary mb-2" style="font-size:0.72rem;letter-spacing:0.9px;">
                        <i class="bi bi-compass-fill me-1"></i>Prospek Karier &amp; Portofolio
                    </div>
                    <p class="small text-muted mb-3">Setiap Proyek Akhir di jalur UP SKILLING ini membangun portofolio nyata yang siap digunakan untuk karier:</p>
                    <div class="d-grid gap-2 mb-4">
                        <?php foreach ($outcomes as $oc): ?>
                            <div class="p-2 px-3 rounded-3 bg-primary-subtle text-primary fw-bold small">
                                <i class="bi bi-check-circle-fill me-2"></i><?= e($oc) ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <a href="<?= e(url('/beli-paket?prodi=' . $pid)) ?>" class="btn btn-cta-orange w-100 py-2">
                        Daftar Kursus <?= e($major['code']) ?> Sekarang <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- SECTION 3 TUTOR & MENTOR TERBAIK -->
<section class="sec-pad" id="mentor" style="background:#f8fafc;border-top:1px solid var(--line);border-bottom:1px solid var(--line);">
    <div class="container">
        <div class="text-center mb-5">
            <span class="badge bg-info-subtle text-info-emphasis rounded-pill px-3 py-2 fw-bold mb-2">TUTOR &amp; PRAKTISI TERSELEKSI</span>
            <h2 class="sec-title">Kursus <?= e($major['name']) ?> Bersama Pengajar Praktisi Terbaik</h2>
            <p class="text-muted mx-auto" style="max-width:620px;">Dibimbing langsung oleh tutor bersertifikat dan praktisi industri yang sabar, komunikatif, dan berpengalaman melatih skill <?= e($major['name']) ?>.</p>
        </div>

        <div class="row g-4">
            <?php foreach ($mentors as $mt): ?>
                <div class="col-md-4">
                    <div class="mentor-card-wrap">
                        <div class="mentor-card">
                            <div class="mentor-avatar" style="background:<?= e($mt['avatar_bg']) ?>;">
                                <?= e($mt['initials']) ?>
                            </div>
                            <div class="text-center pb-3 border-bottom border-white border-opacity-15">
                                <h3 class="h5 fw-bold text-white mb-1"><?= e($mt['name']) ?></h3>
                                <div class="small text-info fw-semibold"><?= e($mt['role']) ?></div>
                            </div>
                            <div class="small fw-bold text-warning mt-3">Pengalaman dan prestasi</div>
                            <ul class="mentor-list">
                                <li><i class="bi bi-patch-check-fill"></i><span><?= e($mt['experience']) ?></span></li>
                                <li><i class="bi bi-bookmark-star-fill"></i><span>Spesialisasi: <?= e($mt['specialty']) ?></span></li>
                                <li><i class="bi bi-mortarboard-fill"></i><span><?= e($mt['credential']) ?></span></li>
                            </ul>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- SECTION TESTIMONI PESERTA -->
<section class="sec-pad container" id="testimoni">
    <div class="text-center mb-5">
        <span class="badge bg-warning-subtle text-warning-emphasis rounded-pill px-3 py-2 fw-bold mb-2">CERITA SUKSES PESERTA</span>
        <h2 class="sec-title">Pengalaman Mereka Belajar di Akademi UP SKILLING Ruang Belajar</h2>
        <p class="text-muted">Ribuan peserta dari berbagai kalangan (pelajar, pencari kerja, karyawan &amp; pemilik usaha) sudah berhasil menguasai skill baru dan meraih Sertifikat Digital.</p>
    </div>

    <div class="row g-4 mb-5">
        <?php $avColors = ['#1d4ed8', '#0f766e', '#9333ea']; ?>
        <?php foreach ($testimonials as $ti => $ts): ?>
            <?php
                $tp = preg_split('/\s+/', trim($ts['name'])) ?: ['M'];
                $tInit = strtoupper(substr($tp[0], 0, 1) . substr($tp[1] ?? $tp[0], 0, 1));
            ?>
            <div class="col-md-4">
                <div class="testi-wrap">
                    <div class="testi-card">
                        <div class="testi-avatar" style="background:<?= e($avColors[$ti % 3]) ?>;"><?= e($tInit) ?></div>
                        <h3 class="h6 fw-bold text-dark mb-0"><?= e($ts['name']) ?></h3>
                        <div class="small text-muted mb-3"><?= e($ts['campus']) ?></div>
                        <p class="small text-secondary flex-grow-1 mb-4">&ldquo;<?= e($ts['quote']) ?>&rdquo;</p>
                        <div class="pt-3 border-top d-flex justify-content-between align-items-center gap-2">
                            <div class="small text-muted lh-sm">
                                <span class="d-block">Kursus <?= e($major['name']) ?></span>
                                <strong class="text-dark">dengan <?= e($ts['mentor']) ?></strong>
                            </div>
                            <span class="badge bg-warning-subtle text-warning-emphasis fw-bold px-2 py-2 text-nowrap">
                                <?= e($ts['rating']) ?> <i class="bi bi-star-fill text-warning"></i>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <div class="text-center">
        <a href="<?= e(url('/beli-paket?prodi=' . $pid)) ?>" class="btn btn-cta-orange px-5 py-3 fs-6">
            <i class="bi bi-bag-check-fill me-2"></i>Daftar Kursus <?= e($major['name']) ?> Sekarang
        </a>
    </div>
</section>

<!-- SECTION 6 LANGKAH MUDAH BELAJAR -->
<section class="sec-pad" style="background:linear-gradient(180deg,#f0f9ff 0%,#ffffff 100%);border-top:1px solid #e0f2fe;">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="sec-title">Langkah Mudah Belajar di Ruang Belajar Nonformal</h2>
            <p class="text-muted">Proses instan dari pilih kursus &amp; tier hingga langsung masuk Portal Peserta &amp; Ruang Kelas Interaktif.</p>
        </div>

        <?php
        $steps6 = [
            ['num' => '1', 'icon' => 'bi-ui-checks-grid', 'title' => 'Pilih Kursus & Tier', 'desc' => 'Pilih program ' . $major['name'] . ' dan tentukan tier belajar (Self-Paced, Standard + Live Webinar, atau Mentoring Kelas Kecil).'],
            ['num' => '2', 'icon' => 'bi-person-vcard-fill', 'title' => 'Lengkapi Formulir Peserta', 'desc' => 'Isi nama lengkap (untuk Sertifikat Digital), instansi/profesi, username, Gmail aktif, dan kata sandi.'],
            ['num' => '3', 'icon' => 'bi-credit-card-2-front-fill', 'title' => 'Pilih Mode & Pembayaran', 'desc' => 'Tentukan mode belajar (Online/Tatap Muka/Hybrid) serta metode bayar QRIS, VA BCA/Mandiri, atau E-Wallet.'],
            ['num' => '4', 'icon' => 'bi-patch-check-fill', 'title' => 'Aktivasi & Kode Referensi', 'desc' => 'Pesanan langsung aktif otomatis dengan Kode Invoice, Kode Referensi Pesanan unik & akses ruang kelas.'],
            ['num' => '5', 'icon' => 'bi-box-arrow-in-right', 'title' => 'Langsung ke Login Peserta', 'desc' => 'Sistem otomatis mengarahkan Anda ke halaman Login Peserta dengan username yang siap digunakan.'],
            ['num' => '6', 'icon' => 'bi-laptop-fill', 'title' => 'Belajar & Raih Sertifikat!', 'desc' => 'Akses modul 8–12 pertemuan, rekaman sesi, selesaikan Tugas Mandiri & Proyek Akhir lalu unduh Sertifikat Digital PDF.'],
        ];
        ?>
        <div class="row g-4 mb-5">
            <?php foreach ($steps6 as $st): ?>
                <div class="col-md-6 col-lg-4">
                    <div class="easy-step-card">
                        <div class="d-flex justify-content-center align-items-center gap-2 mb-3">
                            <span class="easy-step-badge mb-0"><?= e($st['num']) ?>.</span>
                        </div>
                        <div class="easy-step-art"><i class="bi <?= e($st['icon']) ?>"></i></div>
                        <h3 class="h6 fw-bold text-dark mb-2"><?= e($st['title']) ?></h3>
                        <p class="small text-muted mb-0"><?= e($st['desc']) ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="text-center">
            <a href="<?= e(url('/beli-paket?prodi=' . $pid)) ?>" class="btn btn-cta-orange px-5 py-3">
                Daftar Sekarang <i class="bi bi-arrow-right ms-1"></i>
            </a>
        </div>
    </div>
</section>

<!-- SECTION ARTIKEL & PANDUAN BELAJAR KHUSUS JALUR INI -->
<?php if (!empty($majorArticles)): ?>
<section class="sec-pad container" id="artikel-jurusan">
    <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
        <div>
            <span class="badge bg-primary-subtle text-primary rounded-pill px-3 py-2 fw-bold mb-2">
                <i class="bi bi-journal-richtext me-1"></i>RUANG BELAJAR JOURNAL &bull; <?= e($major['code']) ?>
            </span>
            <h2 class="sec-title mb-1"><?= e(lang_t('detail_articles_title')) ?> <?= e($major['name']) ?></h2>
            <p class="text-muted mb-0">Panduan belajar praktis, bedah studi kasus, dan strategi upgrade skill langsung dari tutor spesialis <?= e($major['name']) ?>.</p>
        </div>
        <a href="<?= e(url('/articles?jurusan=' . $codeLower)) ?>" class="btn btn-outline-primary rounded-pill px-4 fw-bold">
            <?= e(lang_t('btn_all_articles')) ?> <i class="bi bi-arrow-right ms-1"></i>
        </a>
    </div>

    <div class="row g-4">
        <?php foreach ($majorArticles as $art): ?>
            <?php
                $aTitle = $isIntl ? (string) $art['title_en'] : (string) $art['title'];
                $aExcerpt = $isIntl ? (string) $art['excerpt_en'] : (string) $art['excerpt'];
            ?>
            <div class="col-md-6" data-reveal="up">
                <article class="major-article-card rb-card-pop">
                    <a href="<?= e(url('/articles/' . $art['slug'])) ?>" class="major-article-cover">
                        <img src="<?= e(asset('images/majors/' . $art['cover_image'])) ?>" alt="<?= e($aTitle) ?>" loading="lazy">
                        <span class="badge position-absolute top-0 start-0 m-3 rounded-pill px-3 py-2 fw-bold" style="z-index:2;background:rgba(7,14,51,0.82);color:#fcd34d;border:1px solid rgba(255,255,255,0.24);">
                            <?= e($art['prodi_code']) ?> &bull; <?= e($art['prodi_name']) ?>
                        </span>
                        <span class="badge position-absolute bottom-0 end-0 m-3 rounded-pill px-2 py-1" style="z-index:2;background:rgba(15,23,42,0.78);color:#fff;font-size:0.74rem;">
                            <i class="bi bi-clock me-1"></i><?= (int) $art['read_minutes'] ?> <?= e(lang_t('read_min')) ?>
                        </span>
                    </a>
                    <div class="p-4 d-flex flex-column flex-grow-1">
                        <div class="small text-muted mb-2">
                            <i class="bi bi-person-circle text-primary me-1"></i><?= e($art['author_name']) ?>
                            &nbsp;&bull;&nbsp;
                            <i class="bi bi-eye me-1"></i><?= number_format((int) $art['views_count']) ?> views
                        </div>
                        <h3 class="h5 fw-bold text-dark mb-2" style="line-height:1.4;">
                            <a href="<?= e(url('/articles/' . $art['slug'])) ?>" class="text-dark"><?= e($aTitle) ?></a>
                        </h3>
                        <p class="small text-muted mb-4 flex-grow-1"><?= e($aExcerpt) ?></p>
                        <div class="d-flex justify-content-between align-items-center pt-3 border-top">
                            <span class="small text-secondary fw-semibold">Tutor Spesialis <?= e($major['name']) ?></span>
                            <a href="<?= e(url('/articles/' . $art['slug'])) ?>" class="btn btn-sm btn-primary rounded-pill px-3 fw-bold" style="background:var(--brand);border-color:var(--brand);">
                                <?= e(lang_t('btn_read_article')) ?> &rarr;
                            </a>
                        </div>
                    </div>
                </article>
            </div>
        <?php endforeach; ?>
    </div>
</section>
<?php endif; ?>

<!-- SECTION STEP-BY-STEP INTERAKTIF MULTI-POV (LATAR PUTIH BERSIH TANPA KOTAK — GAYA KODLAND) -->
<section id="video-belajar" style="background:#ffffff;padding:76px 0;">
    <div class="container">
        <?php
            $reelId = 'rbMajorReel';
            $reelContext = (string) $major['name'];
            $reelPoster = 'images/majors/' . ($meta['image'] ?? 'ti.jpg');
            $reelProdiId = $pid;
            include dirname(__DIR__) . '/partials/learning_reel.php';
        ?>
    </div>
</section>

<!-- SECTION FAQ ACCORDION ("Paling Sering Ditanyakan") -->
<section class="sec-pad container" id="faq">
    <div class="text-center mb-4">
        <h2 class="sec-title">Paling Sering Ditanyakan</h2>
        <p class="text-muted">Jawaban cepat seputar kursus nonformal UP SKILLING, tutor, Tugas Mandiri, dan Sertifikat Digital Ruang Belajar.</p>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-9">
            <div class="accordion faq-acc" id="majorFaqAccordion">
                <?php foreach ($faqs as $fi => $fq): ?>
                    <div class="accordion-item">
                        <h3 class="accordion-header" id="faqHead<?= $fi ?>">
                            <button class="accordion-button <?= $fi > 0 ? 'collapsed' : '' ?>" type="button" data-bs-toggle="collapse" data-bs-target="#faqBody<?= $fi ?>">
                                <?= e($fq['q']) ?>
                            </button>
                        </h3>
                        <div id="faqBody<?= $fi ?>" class="accordion-collapse collapse <?= $fi === 0 ? 'show' : '' ?>" data-bs-parent="#majorFaqAccordion">
                            <div class="accordion-body text-muted small">
                                <?= e($fq['a']) ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>

<!-- SECTION PILIHAN JALUR UP SKILLING LAINNYA -->
<section class="py-5" style="background:#f8fafc;border-top:1px solid var(--line);">
    <div class="container">
        <h2 class="h4 fw-bold text-center mb-4">Pilihan Jalur UP SKILLING Nonformal Lainnya</h2>
        <div class="row g-3 mb-4">
            <?php foreach ($allMajors as $om): ?>
                <?php $isCurr = ((int) $om['id'] === $pid); ?>
                <div class="col-sm-6 col-md-4 col-lg-3">
                    <a href="<?= e(url('/jurusan/' . strtolower((string) $om['code']))) ?>" class="other-major-link <?= $isCurr ? 'current' : '' ?>">
                        <i class="bi <?= e($om['meta']['icon']) ?>" style="color:<?= e($om['meta']['accent']) ?>;font-size:1.15rem;"></i>
                        <span><?= e($om['name']) ?></span>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
        <div class="text-center">
            <a href="<?= e(url('/up-skilling')) ?>" class="btn btn-cta-orange px-4">
                <i class="bi bi-grid-fill me-2"></i>Lihat Semua 40 Kursus UP SKILLING Nonformal
            </a>
        </div>
    </div>
</section>

<!-- FOOTER -->
<footer class="py-4 text-center text-white-50 small" style="background:#070e33;">
    <div class="container d-flex flex-wrap justify-content-between align-items-center gap-2">
        <span>&copy; <?= date('Y') ?> <strong class="text-white">Ruang Belajar</strong> &mdash; <?= e($appConfig['author'] ?? 'Muhammad Ikhsan Habibie') ?>. All Rights Reserved.</span>
        <div class="d-flex gap-3">
            <a href="<?= e(url('/')) ?>" class="text-white-50">Beranda</a>
            <a href="<?= e(url('/beli-paket?prodi=' . $pid)) ?>" class="text-warning fw-bold">Daftar Kursus</a>
            <a href="<?= e(url('/login/mahasiswa')) ?>" class="text-white-50">Login Peserta</a>
            <a href="<?= e(url('/login/dosen')) ?>" class="text-white-50">Portal Tutor</a>
            <a href="<?= e(url('/login/admin')) ?>" class="text-white-50">Admin</a>
        </div>
    </div>
</footer>

<!-- FLOATING TANYA KONSULTAN -->
<a href="https://wa.me/<?= e($appConfig['whatsapp'] ?? '6281234567890') ?>?text=Halo%20Ruang%20Belajar%2C%20saya%20tertarik%20kursus%20UP%20SKILLING%20<?= urlencode((string) $major['name']) ?>"
   target="_blank" rel="noopener" class="floating-consultant">
    <i class="bi bi-headset fs-5"></i>
    <span><?= e(lang_t('float_consult')) ?></span>
</a>

<script src="<?= e(asset('vendor/bootstrap/js/bootstrap.bundle.min.js')) ?>"></script>
<script src="<?= e(asset('js/animations.js')) ?>"></script>
<script src="<?= e(asset('js/christmas.js')) ?>"></script>
</body>
</html>
