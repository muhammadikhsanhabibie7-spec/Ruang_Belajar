<?php
$isWorkshop = ($eventType ?? 'workshop') === 'workshop';
$heroGrad = $isWorkshop
    ? 'linear-gradient(135deg, #064e3b 0%, #0f766e 58%, #0284c7 100%)'
    : 'linear-gradient(135deg, #070e33 0%, #0c1f5c 58%, #1d4ed8 100%)';
?>
<!DOCTYPE html>
<html lang="<?= e(\App\Core\Lang::current()) ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($title ?? 'Workshop & Seminar — Ruang Belajar') ?></title>
    <link rel="icon" type="image/png" href="<?= e(asset('images/logo-lp3i.png')) ?>">
    <link rel="stylesheet" href="<?= e(asset('vendor/bootstrap/css/bootstrap.min.css')) ?>">
    <link rel="stylesheet" href="<?= e(asset('vendor/bootstrap-icons/font/bootstrap-icons.min.css')) ?>">
    <link rel="stylesheet" href="<?= e(asset('css/animations.css')) ?>">
    <link rel="stylesheet" href="<?= e(asset('css/christmas.css')) ?>">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Playfair+Display:wght@700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: "DM Sans", system-ui, sans-serif; color: #0f172a; }
        h1, h2, .serif { font-family: "Playfair Display", Georgia, serif; }
        a { text-decoration: none; }
        .top-bar { background: linear-gradient(135deg,#070e33 0%,#0c1f5c 62%,#16368a 100%); padding: 13px 0; position: sticky; top: 0; z-index: 1030; box-shadow: 0 10px 26px rgba(7,14,51,0.18); }
        .ev-hero { background: <?= e($heroGrad) ?>; color: #fff; padding: 54px 0 64px; position: relative; overflow: hidden; }
        .mode-switch { display: inline-flex; background: rgba(7,14,51,0.45); border: 1px solid rgba(255,255,255,0.22); border-radius: 999px; padding: 5px; gap: 6px; }
        .mode-switch a { color: rgba(255,255,255,0.85); padding: 8px 22px; border-radius: 999px; font-weight: 800; font-size: 0.86rem; transition: 0.2s; }
        .mode-switch a.active { background: #fbbf24; color: #070e33; box-shadow: 0 6px 16px rgba(251,191,36,0.35); }
        .ev-card { background: #fff; border: 1px solid #e2e8f0; border-radius: 22px; overflow: hidden; height: 100%; display: flex; flex-direction: column; box-shadow: 0 14px 36px rgba(12,31,92,0.08); }
        .ev-cover { position: relative; height: 195px; overflow: hidden; }
        .ev-cover img { width: 100%; height: 100%; object-fit: cover; transition: transform 0.55s ease; }
        .ev-card:hover .ev-cover img { transform: scale(1.07); }
        .ev-cover::after { content: ""; position: absolute; inset: 0; background: linear-gradient(180deg, rgba(7,14,51,0.12) 0%, rgba(7,14,51,0.75) 100%); }
    </style>
</head>
<body>

<nav class="top-bar">
    <div class="container d-flex justify-content-between align-items-center flex-wrap gap-2">
        <a href="<?= e(url('/')) ?>" class="text-decoration-none rb-scroll-brand">
            <?= rb_brand_logo(true, lang_t('brand_sub'), 36) ?>
        </a>
        <div class="d-flex align-items-center gap-2 flex-wrap">
            <a href="<?= e(url('/up-skilling')) ?>" class="btn btn-outline-light btn-sm rounded-pill px-3">UP SKILLING</a>
            <a href="<?= e(url('/seminar')) ?>" class="btn <?= !$isWorkshop ? 'btn-warning text-dark fw-bold' : 'btn-outline-light' ?> btn-sm rounded-pill px-3">1. Seminar</a>
            <a href="<?= e(url('/workshop')) ?>" class="btn <?= $isWorkshop ? 'btn-warning text-dark fw-bold' : 'btn-outline-light' ?> btn-sm rounded-pill px-3">2. Workshop</a>
            <a href="<?= e(url('/login/mahasiswa')) ?>" class="btn btn-outline-light btn-sm rounded-pill px-3">Login</a>
            <?= rb_lang_switcher(true) ?>
        </div>
    </div>
</nav>

<section class="ev-hero text-center">
    <?php include dirname(__DIR__) . '/partials/xmas_hero_decor.php'; ?>
    <div class="container position-relative" style="z-index:3;">
        <div class="mb-4">
            <div class="mode-switch">
                <a href="<?= e(url('/seminar')) ?>" class="<?= !$isWorkshop ? 'active' : '' ?>">
                    <i class="bi bi-mic-fill me-1"></i>1. Seminar
                </a>
                <a href="<?= e(url('/workshop')) ?>" class="<?= $isWorkshop ? 'active' : '' ?>">
                    <i class="bi bi-tools me-1"></i>2. Workshop Praktik
                </a>
            </div>
        </div>

        <h1 class="display-6 fw-bold mb-2">
            <?= $isWorkshop ? 'Template Khusus Kegiatan Workshop (Pelatihan Singkat + Praktik)' : 'Template Khusus Kegiatan Seminar Nasional & Wawasan Industri' ?>
        </h1>
        <p class="text-white-50 mx-auto mb-3" style="max-width:700px;">
            <?= $isWorkshop
                ? 'Kenalan dulu dengan metode praktik Ruang Belajar! Ikuti pelatihan singkat disertai praktek seru (seperti membuat Game 3D Unity, Scratch Kids, hingga Excel Coretax) — daftar dengan Gmail aktif untuk menerima E-Sertifikat resmi.'
                : 'Ikuti sesi pemaparan tren industri terkini di bidang AI, Digital Marketing, Bisnis, dan Keuangan Modern bersama praktisi ahli disertai sesi Q&A interaktif & pengiriman E-Sertifikat langsung ke Gmail Anda.' ?>
        </p>
        <div class="d-inline-flex align-items-center gap-2 px-3 py-2 rounded-pill small fw-semibold" style="background:rgba(255,255,255,0.14);border:1px solid rgba(255,255,255,0.28);">
            <i class="bi bi-envelope-check-fill text-warning"></i>
            <span>Wajib mendaftar menggunakan <strong>alamat Gmail aktif (@gmail.com)</strong> untuk pengiriman E-Sertifikat otomatis!</span>
        </div>
    </div>
</section>

<main class="container py-5">
    <?php foreach ($flashMessages as $flash): ?>
        <div class="alert alert-<?= e($flash['type']) ?> rounded-4 shadow-sm mb-4"><?= e($flash['message']) ?></div>
    <?php endforeach; ?>

    <?php if (!empty($confirmedTicket)): ?>
        <div class="p-4 rounded-4 border border-2 border-success bg-white shadow-sm mb-5">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
                <span class="badge bg-success rounded-pill px-3 py-2"><i class="bi bi-check-circle-fill me-1"></i>PENDAFTARAN BERHASIL</span>
                <span class="badge bg-light text-dark border fw-bold px-3 py-2">Tiket: <?= e($confirmedTicket['ticket_code']) ?></span>
            </div>
            <h2 class="h5 fw-bold text-dark mb-1">Halo <?= e($confirmedTicket['full_name']) ?>, Kursimu di "<?= e($confirmedTicket['event_title']) ?>" Sudah Terdaftar!</h2>
            <p class="small text-muted mb-0">
                E-Sertifikat resmi kegiatan akan dikirim langsung ke alamat Gmail: <strong class="text-primary"><?= e($confirmedTicket['gmail']) ?></strong> setelah sesi selesai.
            </p>
        </div>
    <?php endif; ?>

    <div class="row g-4">
        <?php foreach ($events as $ev): ?>
            <?php $sisa = max(0, (int) $ev['quota'] - (int) $ev['registered_count']); ?>
            <div class="col-md-6 col-lg-4" data-reveal="up">
                <article class="ev-card rb-card-pop">
                    <a href="<?= e(url('/events/' . $ev['slug'])) ?>" class="ev-cover d-block">
                        <img src="<?= e(asset('images/' . $ev['cover_image'])) ?>" alt="<?= e($ev['title']) ?>" loading="lazy">
                        <span class="badge position-absolute top-0 start-0 m-3 rounded-pill px-3 py-2 fw-bold" style="z-index:2;background:<?= $isWorkshop ? '#059669' : '#1d4ed8' ?>;color:#fff;">
                            <i class="bi <?= $isWorkshop ? 'bi-tools' : 'bi-mic-fill' ?> me-1"></i><?= strtoupper((string) $ev['event_type']) ?>
                        </span>
                        <span class="badge position-absolute top-0 end-0 m-3 rounded-pill px-3 py-2 fw-bold bg-warning text-dark" style="z-index:2;">
                            <?= (int) $ev['price'] === 0 ? 'GRATIS' : 'Rp ' . number_format((int) $ev['price'], 0, ',', '.') ?>
                        </span>
                        <div class="position-absolute bottom-0 start-0 end-0 p-3 text-white" style="z-index:2;">
                            <div class="small fw-semibold"><i class="bi bi-calendar-event text-warning me-1"></i><?= e(format_date_id($ev['event_date'])) ?> &bull; <?= e($ev['event_time']) ?></div>
                        </div>
                    </a>

                    <div class="p-4 d-flex flex-column flex-grow-1">
                        <h2 class="h5 fw-bold text-dark mb-2" style="font-family:'DM Sans',sans-serif;line-height:1.35;">
                            <a href="<?= e(url('/events/' . $ev['slug'])) ?>" class="text-dark"><?= e($ev['title']) ?></a>
                        </h2>
                        <p class="small text-muted mb-3 flex-grow-1"><?= e($ev['subtitle']) ?></p>

                        <div class="d-flex align-items-center gap-2 p-2 rounded-3 bg-light border mb-3">
                            <img src="<?= e(asset('images/' . $ev['speaker_photo'])) ?>" alt="<?= e($ev['speaker_name']) ?>" style="width:42px;height:42px;border-radius:50%;object-fit:cover;object-position:top;">
                            <div class="lh-sm">
                                <div class="fw-bold small text-dark"><?= e($ev['speaker_name']) ?></div>
                                <div class="text-muted" style="font-size:0.72rem;"><?= e($ev['speaker_role']) ?></div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between align-items-center small text-muted mb-3">
                            <span><i class="bi bi-envelope-paper-fill text-danger me-1"></i>E-Sertifikat ke Gmail</span>
                            <span class="fw-bold text-success">Sisa <?= $sisa ?> kursi</span>
                        </div>

                        <a href="<?= e(url('/events/' . $ev['slug'])) ?>" class="btn <?= $isWorkshop ? 'btn-success' : 'btn-primary' ?> fw-bold rounded-pill py-2 btn-shimmer">
                            <i class="bi bi-pencil-square me-1"></i>Lihat Detail &amp; Daftar Sekarang &rarr;
                        </a>
                    </div>
                </article>
            </div>
        <?php endforeach; ?>
    </div>
</main>

<footer class="py-4 text-center text-white-50 small" style="background:#070e33;">
    &copy; <?= date('Y') ?> <strong class="text-white">Ruang Belajar</strong> &mdash; <?= e($appConfig['author'] ?? 'Muhammad Ikhsan Habibie') ?>. All Rights Reserved.
</footer>

<script src="<?= e(asset('vendor/bootstrap/js/bootstrap.bundle.min.js')) ?>"></script>
<script src="<?= e(asset('js/animations.js')) ?>"></script>
<script src="<?= e(asset('js/christmas.js')) ?>"></script>
</body>
</html>
