<?php
$formatRupiah = static fn (int $n): string => 'Rp ' . number_format($n, 0, ',', '.');
$isKids = (int) $course['is_kids'] === 1;
$heroGrad = $isKids
    ? 'linear-gradient(135deg, #0f172a 0%, #1d4ed8 55%, #059669 100%)'
    : (string) $course['gradient_css'];
$codeParam = urlencode((string) $course['code']);
?>
<!DOCTYPE html>
<html lang="<?= e(\App\Core\Lang::current()) ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($title ?? $course['title'] . ' — Ruang Belajar') ?></title>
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
        .top-nav { background: rgba(255,255,255,0.96); backdrop-filter: blur(12px); border-bottom: 1px solid #e2e8f0; position: sticky; top: 0; z-index: 1030; }
        .course-hero { position: relative; overflow: hidden; background: <?= e($heroGrad) ?>; color: #fff; padding: 56px 0 68px; }
        .course-hero-bg { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; opacity: 0.22; z-index: 0; }
        .tier-box { background: #fff; border: 1.5px solid #e2e8f0; border-radius: 18px; padding: 18px; transition: 0.22s; }
        .tier-box:hover { border-color: #2563eb; box-shadow: 0 12px 26px rgba(37,99,235,0.12); transform: translateY(-2px); }
        .tier-box.popular { border-color: #2563eb; background: linear-gradient(180deg,#ffffff 0%,#eff6ff 100%); box-shadow: 0 14px 32px rgba(37,99,235,0.14); }
        .syl-row { background: #fff; border: 1px solid #e2e8f0; border-radius: 14px; padding: 14px 18px; display: flex; align-items: center; gap: 14px; transition: 0.2s; }
        .syl-row:hover { border-color: #93c5fd; background: #f8fbff; }
        .syl-num { width: 38px; height: 38px; border-radius: 11px; display: grid; place-items: center; font-weight: 800; color: #fff; flex-shrink: 0; }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg top-nav">
    <div class="container py-1">
        <a class="navbar-brand rb-scroll-brand" href="<?= e(url('/')) ?>">
            <?= rb_brand_logo(false, lang_t('brand_sub'), 36) ?>
        </a>
        <div class="d-flex align-items-center gap-2 ms-auto flex-wrap">
            <a href="<?= e(url('/up-skilling')) ?>" class="btn btn-outline-secondary btn-sm rounded-pill px-3 fw-semibold">
                <i class="bi bi-arrow-left me-1"></i>Katalog UP SKILLING
            </a>
            <a href="<?= e(url('/workshop')) ?>" class="btn btn-outline-primary btn-sm rounded-pill px-3 fw-semibold">Workshop</a>
            <?= rb_lang_switcher(false) ?>
            <a href="<?= e(url('/beli-paket?kursus=' . $codeParam . '&tier=standard')) ?>" class="btn btn-warning btn-sm rounded-pill px-3 fw-bold text-dark btn-shimmer">
                Daftar Sekarang
            </a>
        </div>
    </div>
</nav>

<section class="course-hero">
    <img src="<?= e(asset('images/majors/' . $course['cover_image'])) ?>" alt="<?= e($course['title']) ?>" class="course-hero-bg">
    <?php include dirname(__DIR__) . '/partials/xmas_hero_decor.php'; ?>
    <div class="container position-relative" style="z-index:3;">
        <div class="row g-4 align-items-center">
            <div class="col-lg-8">
                <div class="d-flex flex-wrap gap-2 mb-3">
                    <span class="badge bg-warning text-dark fw-bold rounded-pill px-3 py-2">
                        <?= e($course['code']) ?> &bull; <?= e($course['academy_name']) ?>
                    </span>
                    <span class="badge rounded-pill px-3 py-2 fw-semibold" style="background:rgba(255,255,255,0.16);border:1px solid rgba(255,255,255,0.34);color:#fff;">
                        <?= e($course['level']) ?>
                    </span>
                    <?php if ($isKids && !empty($course['age_badge'])): ?>
                        <span class="badge rounded-pill px-3 py-2 fw-bold" style="background:#c5f536;color:#0f172a;">
                            <i class="bi bi-controller me-1"></i>Kelas Anak &bull; <?= e($course['age_badge']) ?>
                        </span>
                    <?php endif; ?>
                </div>
                <div class="small fw-semibold text-warning mb-1"><?= e($course['department']) ?></div>
                <h1 class="display-6 fw-bold mb-3"><?= e($course['title']) ?></h1>
                <p class="text-white-50 mb-4" style="max-width:660px;font-size:1.02rem;"><?= e($course['competency_target']) ?></p>

                <div class="d-flex flex-wrap gap-3 small">
                    <div class="px-3 py-2 rounded-3" style="background:rgba(255,255,255,0.12);border:1px solid rgba(255,255,255,0.2);">
                        <i class="bi bi-calendar3 text-warning me-1"></i><strong><?= (int) $course['duration_sessions'] ?> Pertemuan</strong> (<?= e($course['total_hours']) ?>)
                    </div>
                    <div class="px-3 py-2 rounded-3" style="background:rgba(255,255,255,0.12);border:1px solid rgba(255,255,255,0.2);">
                        <i class="bi bi-people-fill text-info me-1"></i>Target: <strong><?= e($course['target_audience']) ?></strong>
                    </div>
                    <div class="px-3 py-2 rounded-3" style="background:rgba(255,255,255,0.12);border:1px solid rgba(255,255,255,0.2);">
                        <i class="bi bi-unlock-fill text-success me-1"></i>Akses Materi: <strong><?= e($course['access_days']) ?></strong>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<main class="container py-5">
    <div class="row g-4 align-items-start">
        <!-- LEFT 70%: SILABUS, TOOLS, FINAL PROJECT & SERTIFIKAT -->
        <div class="col-lg-8">
            <!-- Prasyarat & Tools -->
            <div class="bg-white border rounded-4 p-4 shadow-sm mb-4">
                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="small fw-bold text-primary text-uppercase mb-1" style="font-size:0.72rem;letter-spacing:0.8px;">
                            <i class="bi bi-tools me-1"></i>Tools &amp; Software Praktik
                        </div>
                        <div class="d-flex flex-wrap gap-2 mt-2">
                            <?php foreach ($course['tools_list'] as $tl): ?>
                                <span class="badge bg-primary-subtle text-primary border border-primary-subtle rounded-pill px-3 py-2 fw-semibold"><?= e($tl) ?></span>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="small fw-bold text-success text-uppercase mb-1" style="font-size:0.72rem;letter-spacing:0.8px;">
                            <i class="bi bi-check2-circle me-1"></i>Prasyarat Peserta
                        </div>
                        <p class="small text-muted mb-0 mt-2"><?= e($course['prerequisites']) ?></p>
                    </div>
                </div>
            </div>

            <!-- Silabus Pertemuan 1..N -->
            <div class="bg-white border rounded-4 p-4 p-lg-5 shadow-sm mb-4">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
                    <div>
                        <h2 class="h4 fw-bold text-dark mb-1" style="font-family:'DM Sans',sans-serif;">
                            <i class="bi bi-journal-bookmark-fill text-primary me-2"></i>Silabus Lengkap (<?= count($course['syllabus']) ?> Pertemuan)
                        </h2>
                        <p class="small text-muted mb-0">Setiap pertemuan disertai video materi, praktik, serta <strong>Tugas Mandiri</strong> yang nilainya masuk langsung ke Sertifikat Digital.</p>
                    </div>
                    <span class="badge bg-primary rounded-pill px-3 py-2"><?= count($course['syllabus']) ?> Sesi</span>
                </div>

                <div class="d-grid gap-2">
                    <?php foreach ($course['syllabus'] as $idx => $topic): ?>
                        <div class="syl-row">
                            <div class="syl-num" style="background:<?= e($isKids ? '#16a34a' : $course['accent_color']) ?>;">
                                <?= str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT) ?>
                            </div>
                            <div class="flex-grow-1">
                                <div class="small fw-bold text-primary" style="font-size:0.72rem;">Pertemuan <?= $idx + 1 ?> &bull; Materi &amp; Tugas Mandiri</div>
                                <div class="fw-semibold text-dark"><?= e($topic) ?></div>
                            </div>
                            <span class="badge bg-light text-secondary border d-none d-sm-inline">Video + Tugas</span>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Final Project & Digital Certificate Guarantee -->
            <div class="row g-4 mb-4">
                <div class="col-md-6">
                    <div class="p-4 rounded-4 h-100 border" style="background:linear-gradient(135deg,#eff6ff 0%,#ffffff 100%);border-color:#bfdbfe !important;">
                        <span class="badge bg-primary rounded-pill mb-2"><i class="bi bi-kanban-fill me-1"></i>FINAL PROJECT &amp; PORTOFOLIO</span>
                        <h3 class="h5 fw-bold text-dark mb-2" style="font-family:'DM Sans',sans-serif;">Proyek Akhir Peserta</h3>
                        <p class="small text-secondary mb-0"><?= e($course['final_project']) ?></p>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="p-4 rounded-4 h-100 border" style="background:linear-gradient(135deg,#ecfdf5 0%,#ffffff 100%);border-color:#bbf7d0 !important;">
                        <span class="badge bg-success rounded-pill mb-2"><i class="bi bi-award-fill me-1"></i>SERTIFIKAT DIGITAL BERNILAI</span>
                        <h3 class="h5 fw-bold text-dark mb-2" style="font-family:'DM Sans',sans-serif;">Evaluasi Masuk ke Sertifikat</h3>
                        <p class="small text-secondary mb-0">
                            Skor tugas mandiri per pertemuan &amp; nilai Final Project Anda dirangkum resmi di dalam <strong>Sertifikat Digital PDF</strong> bernomor unik terverifikasi!
                        </p>
                    </div>
                </div>
            </div>

            <!-- Related Courses -->
            <?php if (!empty($relatedCourses)): ?>
                <div class="bg-white border rounded-4 p-4 shadow-sm">
                    <h3 class="h5 fw-bold text-dark mb-3" style="font-family:'DM Sans',sans-serif;">Kursus Lainnya di <?= e($course['academy_short']) ?></h3>
                    <div class="row g-3">
                        <?php foreach ($relatedCourses as $rc): ?>
                            <div class="col-md-4">
                                <a href="<?= e(url('/up-skilling/' . strtolower((string) $rc['code']))) ?>" class="d-block p-3 rounded-3 border bg-light h-100 text-dark">
                                    <span class="badge bg-primary-subtle text-primary mb-1"><?= e($rc['code']) ?></span>
                                    <div class="fw-bold small mb-1"><?= e($rc['title']) ?></div>
                                    <div class="text-primary fw-bold" style="font-size:0.82rem;">Mulai <?= e($formatRupiah((int) $rc['price_self_paced'])) ?></div>
                                </a>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>
        </div>

        <!-- RIGHT 30%: STICKY 3-TIER PRICING CARD (SELF-PACED / STANDARD / MENTORING) -->
        <div class="col-lg-4">
            <div class="position-sticky" style="top:86px;">
                <div class="bg-white border rounded-4 p-4 shadow-lg">
                    <div class="text-uppercase fw-bold text-primary mb-1" style="font-size:0.72rem;letter-spacing:0.9px;">Pilih Model Belajar</div>
                    <h2 class="h5 fw-bold text-dark mb-3" style="font-family:'DM Sans',sans-serif;">3 Pilihan Paket Kursus <?= e($course['code']) ?></h2>

                    <!-- Tier 1: Self-Paced -->
                    <div class="tier-box mb-3">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <span class="fw-bold text-dark">1. Self-Paced</span>
                            <span class="badge bg-light text-secondary border">Mandiri</span>
                        </div>
                        <div class="fs-4 fw-bold text-primary mb-2"><?= e($formatRupiah((int) $course['price_self_paced'])) ?></div>
                        <ul class="list-unstyled small text-muted mb-3">
                            <li><i class="bi bi-check-circle-fill text-success me-1"></i>Video pembelajaran &amp; modul PDF (90–180 hari)</li>
                            <li><i class="bi bi-check-circle-fill text-success me-1"></i>Latihan, kuis &amp; tugas mandiri tiap sesi</li>
                            <li><i class="bi bi-check-circle-fill text-success me-1"></i>Sertifikat Digital bernomor unik</li>
                        </ul>
                        <a href="<?= e(url('/beli-paket?kursus=' . $codeParam . '&tier=self_paced')) ?>" class="btn btn-outline-primary btn-sm w-100 rounded-pill fw-bold py-2">
                            Pilih Self-Paced &rarr;
                        </a>
                    </div>

                    <!-- Tier 2: Standard + Live Webinar -->
                    <div class="tier-box popular mb-3">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <span class="fw-bold text-dark">2. Standard + Live Webinar</span>
                            <span class="badge bg-warning text-dark fw-bold">★ Terpopuler</span>
                        </div>
                        <div class="fs-4 fw-bold text-primary mb-2"><?= e($formatRupiah((int) $course['price_standard'])) ?></div>
                        <ul class="list-unstyled small text-muted mb-3">
                            <li><i class="bi bi-check-circle-fill text-success me-1"></i>Semua fasilitas Self-Paced</li>
                            <li><i class="bi bi-check-circle-fill text-success me-1"></i><strong>Live Webinar interaktif</strong> &amp; Q&amp;A instruktur</li>
                            <li><i class="bi bi-check-circle-fill text-success me-1"></i>Penilaian tugas mandiri + review Final Project</li>
                        </ul>
                        <a href="<?= e(url('/beli-paket?kursus=' . $codeParam . '&tier=standard')) ?>" class="btn btn-primary btn-sm w-100 rounded-pill fw-bold py-2 btn-shimmer" style="background:#1d4ed8;border-color:#1d4ed8;">
                            Daftar Standard + Webinar &rarr;
                        </a>
                    </div>

                    <!-- Tier 3: Mentoring Kelas Kecil -->
                    <div class="tier-box mb-3">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <span class="fw-bold text-dark">3. Mentoring (Kelas Kecil)</span>
                            <span class="badge bg-dark text-warning">Intensif</span>
                        </div>
                        <div class="fs-4 fw-bold text-dark mb-2"><?= e($formatRupiah((int) $course['price_mentoring'])) ?></div>
                        <ul class="list-unstyled small text-muted mb-3">
                            <li><i class="bi bi-check-circle-fill text-success me-1"></i>Semua fasilitas Standard + Live Webinar</li>
                            <li><i class="bi bi-check-circle-fill text-success me-1"></i><strong>Mentoring kelas kecil / 1-on-1</strong> intensif</li>
                            <li><i class="bi bi-check-circle-fill text-success me-1"></i>Konsultasi proyek &amp; portofolio prioritas</li>
                        </ul>
                        <a href="<?= e(url('/beli-paket?kursus=' . $codeParam . '&tier=mentoring')) ?>" class="btn btn-dark btn-sm w-100 rounded-pill fw-bold py-2">
                            Pilih Mentoring Intensif &rarr;
                        </a>
                    </div>

                    <div class="text-center pt-2 border-top">
                        <a href="<?= e(url('/trial')) ?>" class="small fw-bold text-primary">
                            <i class="bi bi-gift-fill text-warning me-1"></i>Belum yakin? Coba Gratis 1 Sesi dulu &rarr;
                        </a>
                    </div>
                </div>
            </div>
        </div>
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
