<?php
$formatRupiah = static fn (int $n): string => 'Rp ' . number_format($n, 0, ',', '.');
$activeAcademy = $activeAcademy ?? '';
?>
<!DOCTYPE html>
<html lang="<?= e(\App\Core\Lang::current()) ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($title ?? 'Master Katalog UP SKILLING — Ruang Belajar') ?></title>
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
        .cat-hero { background: linear-gradient(135deg,#070e33 0%,#0c1f5c 52%,#0f4c81 100%); color: #fff; padding: 54px 0 60px; position: relative; overflow: hidden; }
        .ac-pill { display: inline-flex; align-items: center; gap: 6px; padding: 9px 18px; border-radius: 999px; border: 1px solid #cbd5e1; background: #fff; color: #0f172a; font-weight: 700; font-size: 0.85rem; transition: 0.2s; }
        .ac-pill:hover, .ac-pill.active { background: #0c1f5c; color: #fff; border-color: #0c1f5c; box-shadow: 0 8px 18px rgba(12,31,92,0.18); }
        .c-card { background: #fff; border: 1px solid #e2e8f0; border-radius: 20px; overflow: hidden; height: 100%; display: flex; flex-direction: column; box-shadow: 0 12px 28px rgba(12,31,92,0.06); }
        .c-head { position: relative; padding: 16px 18px; min-height: 128px; color: #fff; overflow: hidden; display: flex; flex-direction: column; justify-content: space-between; }
        .c-head img { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; opacity: 0.34; }
    </style>
</head>
<body>

<nav class="top-bar">
    <div class="container d-flex justify-content-between align-items-center flex-wrap gap-2">
        <a href="<?= e(url('/')) ?>" class="text-decoration-none rb-scroll-brand">
            <?= rb_brand_logo(true, lang_t('brand_sub'), 36) ?>
        </a>
        <div class="d-flex align-items-center gap-2 flex-wrap">
            <a href="<?= e(url('/seminar')) ?>" class="btn btn-outline-light btn-sm rounded-pill px-3">1. Seminar</a>
            <a href="<?= e(url('/workshop')) ?>" class="btn btn-outline-light btn-sm rounded-pill px-3">2. Workshop</a>
            <a href="<?= e(url('/trial')) ?>" class="btn btn-info btn-sm rounded-pill px-3 fw-bold text-dark">Coba Gratis</a>
            <a href="<?= e(url('/login/mahasiswa')) ?>" class="btn btn-warning btn-sm rounded-pill px-3 fw-bold text-dark">Login</a>
            <?= rb_lang_switcher(true) ?>
        </div>
    </div>
</nav>

<section class="cat-hero text-center">
    <?php include dirname(__DIR__) . '/partials/xmas_hero_decor.php'; ?>
    <div class="container position-relative" style="z-index:3;">
        <span class="badge bg-warning text-dark fw-bold rounded-pill px-3 py-2 mb-3">
            <i class="bi bi-rocket-takeoff-fill me-1"></i>MASTER KATALOG UP SKILLING
        </span>
        <h1 class="display-6 fw-bold mb-2">3 Academy &bull; 18 Departemen &bull; 40 Program Kursus Online</h1>
        <p class="text-white-50 mx-auto mb-4" style="max-width:680px;">
            Pendidikan nonformal terstruktur untuk Anak (Kids Coding), Pelajar, Fresh Graduate, Karyawan, Profesional hingga UMKM — lengkap dengan Self-Paced, Live Webinar, Tugas Mandiri, Final Project &amp; Sertifikat Digital.
        </p>
        <div class="mx-auto bg-white rounded-pill p-1 ps-3 d-flex align-items-center gap-2 shadow-lg" style="max-width:540px;">
            <i class="bi bi-search text-primary"></i>
            <input type="search" id="masterSearch" class="form-control border-0 shadow-none" placeholder="Cari kursus: Scratch, Roblox, Laravel, Power BI, Coretax, Scrum...">
        </div>
    </div>
</section>

<main class="container py-5">
    <div class="d-flex flex-wrap justify-content-center gap-2 mb-5">
        <a href="<?= e(url('/up-skilling')) ?>" class="ac-pill <?= $activeAcademy === '' ? 'active' : '' ?>">
            <i class="bi bi-grid-fill"></i>Semua Academy (40)
        </a>
        <?php foreach ($academies as $ac): ?>
            <?php $lc = strtolower((string) $ac['code']); ?>
            <a href="<?= e(url('/up-skilling?academy=' . $lc)) ?>" class="ac-pill <?= $activeAcademy === $lc ? 'active' : '' ?>">
                <i class="bi <?= e($ac['icon_class']) ?>"></i><?= e($ac['name']) ?> (<?= (int) $ac['course_count'] ?>)
            </a>
        <?php endforeach; ?>
    </div>

    <div class="row g-4" id="masterCatalogGrid">
        <?php foreach ($courses as $uc): ?>
            <?php
                $isKids = (int) $uc['is_kids'] === 1;
                $detailUrl = url('/up-skilling/' . strtolower((string) $uc['code']));
                $blob = mb_strtolower($uc['code'] . ' ' . $uc['title'] . ' ' . $uc['department'] . ' ' . $uc['tools'] . ' ' . $uc['target_audience'], 'UTF-8');
                $grad = $isKids ? 'linear-gradient(135deg,#1d4ed8 0%,#059669 100%)' : (string) $uc['gradient_css'];
            ?>
            <div class="col-md-6 col-xl-4 master-item" data-search="<?= e($blob) ?>">
                <article class="c-card rb-card-pop">
                    <a href="<?= e($detailUrl) ?>" class="c-head" style="background:<?= e($grad) ?>;">
                        <img src="<?= e(asset('images/majors/' . $uc['cover_image'])) ?>" alt="<?= e($uc['title']) ?>" loading="lazy">
                        <div class="position-relative d-flex justify-content-between align-items-start gap-1" style="z-index:2;">
                            <span class="badge rounded-pill px-2 py-1 fw-bold" style="background:rgba(7,14,51,0.75);color:#fcd34d;font-size:0.72rem;">
                                <?= e($uc['code']) ?> &bull; <?= e($uc['academy_short']) ?>
                            </span>
                            <?php if ($isKids && !empty($uc['age_badge'])): ?>
                                <span class="badge rounded-pill px-2 py-1 fw-bold" style="background:#c5f536;color:#0f172a;font-size:0.7rem;"><?= e($uc['age_badge']) ?></span>
                            <?php elseif ((int) $uc['launch_phase'] === 1): ?>
                                <span class="badge bg-warning text-dark rounded-pill fw-bold" style="font-size:0.68rem;">★ Tahap 1</span>
                            <?php endif; ?>
                        </div>
                        <div class="position-relative mt-2" style="z-index:2;">
                            <div style="font-size:0.72rem;color:rgba(255,255,255,0.84);"><?= e($uc['department']) ?></div>
                            <h2 class="h6 fw-bold text-white mb-0 mt-1" style="font-family:'DM Sans',sans-serif;"><?= e($uc['title']) ?></h2>
                        </div>
                    </a>
                    <div class="p-3 p-lg-4 d-flex flex-column flex-grow-1">
                        <div class="d-flex flex-wrap gap-1 mb-2" style="font-size:0.74rem;">
                            <span class="badge bg-primary-subtle text-primary rounded-pill"><?= e($uc['level']) ?></span>
                            <span class="badge bg-light text-dark border rounded-pill"><?= (int) $uc['duration_sessions'] ?> Pertemuan</span>
                            <span class="badge bg-light text-muted border rounded-pill"><?= e($uc['total_hours']) ?></span>
                        </div>
                        <p class="small text-muted mb-3 flex-grow-1" style="font-size:0.81rem;"><?= e($uc['competency_target']) ?></p>
                        <div class="d-flex justify-content-between align-items-baseline border-top pt-3 mb-3">
                            <span class="small text-muted">Mulai dari</span>
                            <strong class="text-primary"><?= e($formatRupiah((int) $uc['price_self_paced'])) ?> <span class="small fw-normal text-muted">– <?= e($formatRupiah((int) $uc['price_mentoring'])) ?></span></strong>
                        </div>
                        <a href="<?= e($detailUrl) ?>" class="btn btn-primary btn-sm fw-bold rounded-3 py-2" style="background:<?= e($uc['accent_color']) ?>;border-color:<?= e($uc['accent_color']) ?>;">
                            Lihat Silabus Lengkap &amp; Daftar &rarr;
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
<script>
document.getElementById('masterSearch')?.addEventListener('input', function () {
    const q = this.value.trim().toLowerCase();
    document.querySelectorAll('.master-item').forEach((el) => {
        el.style.display = (q === '' || (el.dataset.search || '').includes(q)) ? '' : 'none';
    });
});
</script>
</body>
</html>
