<?php
$isIntl = \App\Core\Lang::isInternational();
$aTitle   = $isIntl ? (string) $article['title_en'] : (string) $article['title'];
$aExcerpt = $isIntl ? (string) $article['excerpt_en'] : (string) $article['excerpt'];
$aBody    = $isIntl ? (string) $article['content_en'] : (string) $article['content'];
$paragraphs = array_filter(array_map('trim', explode("\n\n", $aBody)));
$pCodeLow = strtolower((string) $article['prodi_code']);
?>
<!DOCTYPE html>
<html lang="<?= e(\App\Core\Lang::current()) ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($title ?? $aTitle) ?></title>
    <link rel="icon" type="image/png" href="<?= e(asset('images/logo-lp3i.png')) ?>">
    <link rel="stylesheet" href="<?= e(asset('vendor/bootstrap/css/bootstrap.min.css')) ?>">
    <link rel="stylesheet" href="<?= e(asset('vendor/bootstrap-icons/font/bootstrap-icons.min.css')) ?>">
    <link rel="stylesheet" href="<?= e(asset('css/animations.css')) ?>">
    <link rel="stylesheet" href="<?= e(asset('css/christmas.css')) ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Playfair+Display:wght@700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: "DM Sans", system-ui, sans-serif; background: #f8fafc; color: #0f172a; line-height: 1.75; }
        h1, h2, .serif { font-family: "Playfair Display", Georgia, serif; }
        a { text-decoration: none; }
        .journal-nav {
            background: rgba(255, 255, 255, 0.96);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid #e2e8f0;
            position: sticky; top: 0; z-index: 1030;
        }
        .reader-card {
            background: #fff; border: 1px solid #e2e8f0;
            border-radius: 24px; overflow: hidden;
            box-shadow: 0 16px 40px rgba(12, 31, 92, 0.08);
        }
        .reader-cover {
            width: 100%; height: 340px; object-fit: cover; display: block;
        }
        .reader-body p { font-size: 1.04rem; color: #334155; margin-bottom: 1.25rem; }
        .reader-body h3 { font-family: "DM Sans", sans-serif; font-weight: 800; color: #0c1f5c; font-size: 1.18rem; margin: 1.5rem 0 0.5rem; }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg journal-nav">
    <div class="container py-1">
        <a class="navbar-brand rb-scroll-brand" href="<?= e(url('/')) ?>">
            <?= rb_brand_logo(false, lang_t('brand_sub'), 36) ?>
        </a>
        <div class="d-flex align-items-center gap-2 ms-auto flex-wrap">
            <a href="<?= e(url('/articles')) ?>" class="btn btn-outline-secondary btn-sm rounded-pill px-3 fw-semibold">
                <i class="bi bi-arrow-left me-1"></i><?= e(lang_t('nav_articles')) ?>
            </a>
            <?= rb_lang_switcher(false) ?>
            <a href="<?= e(url('/beli-paket?prodi=' . (int) $article['study_program_id'])) ?>" class="btn btn-warning btn-sm rounded-pill px-3 fw-bold text-dark btn-shimmer">
                <?= e(lang_t('btn_buy_pkg')) ?>
            </a>
        </div>
    </div>
</nav>

<main class="container py-5">
    <div class="row g-4">
        <div class="col-lg-8">
            <article class="reader-card">
                <img src="<?= e(asset('images/majors/' . $article['cover_image'])) ?>" alt="<?= e($aTitle) ?>" class="reader-cover">
                <div class="p-4 p-lg-5">
                    <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
                        <a href="<?= e(url('/jurusan/' . $pCodeLow)) ?>" class="badge bg-primary rounded-pill px-3 py-2 fw-bold">
                            UP SKILLING &bull; <?= e($article['prodi_name']) ?>
                        </a>
                        <span class="badge bg-light text-dark border rounded-pill px-3 py-2">
                            <i class="bi bi-clock me-1"></i><?= (int) $article['read_minutes'] ?> <?= e(lang_t('read_min')) ?>
                        </span>
                        <span class="badge bg-light text-muted border rounded-pill px-3 py-2">
                            <i class="bi bi-eye me-1"></i><?= number_format((int) $article['views_count']) ?> views
                        </span>
                    </div>

                    <h1 class="h2 fw-bold text-dark mb-3"><?= e($aTitle) ?></h1>
                    <p class="lead fs-6 text-secondary pb-3 border-bottom mb-4"><?= e($aExcerpt) ?></p>

                    <div class="d-flex align-items-center gap-2 small text-muted mb-4">
                        <i class="bi bi-person-badge-fill text-primary fs-5"></i>
                        <span>Ditulis oleh <strong class="text-dark"><?= e($article['author_name']) ?></strong> &bull; <?= e(format_date_id($article['published_at'])) ?></span>
                    </div>

                    <div class="reader-body">
                        <?php foreach ($paragraphs as $para): ?>
                            <?php $lines = explode("\n", $para); ?>
                            <?php if (count($lines) > 1 && preg_match('/^\d+\./', $lines[0])): ?>
                                <h3><?= e(array_shift($lines)) ?></h3>
                                <p><?= nl2br(e(implode("\n", $lines))) ?></p>
                            <?php else: ?>
                                <p><?= nl2br(e($para)) ?></p>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </div>

                    <?php if (!empty($article['tags'])): ?>
                        <div class="pt-3 border-top mt-4">
                            <?php foreach (array_filter(array_map('trim', explode(',', (string) $article['tags']))) as $tg): ?>
                                <span class="badge bg-primary-subtle text-primary rounded-pill px-3 py-2 me-1 mb-1">#<?= e($tg) ?></span>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </article>
        </div>

        <div class="col-lg-4">
            <!-- Conversion Card for This Major -->
            <div class="p-4 rounded-4 text-white shadow-lg mb-4" style="background:linear-gradient(155deg,#070e33 0%,#0c1f5c 62%,#0f4c81 100%);">
                <span class="badge bg-warning text-dark fw-bold rounded-pill px-3 mb-2">TUTOR UP SKILLING <?= e($article['prodi_code']) ?></span>
                <h2 class="h4 fw-bold text-white mb-2">Ingin Dibimbing Langsung Materi <?= e($article['prodi_name']) ?>?</h2>
                <p class="small text-white-50 mb-4">
                    Ikuti sesi Free Trial 1-on-1 gratis 60 menit bersama tutor spesialis <?= e($article['prodi_name']) ?> atau langsung daftar kursus nonformal untuk membuka Portal Belajar, Tugas Mandiri &amp; Sertifikat Digital.
                </p>
                <div class="d-grid gap-2">
                    <a href="<?= e(url('/trial?prodi=' . (int) $article['study_program_id'])) ?>" class="btn btn-info fw-bold text-dark rounded-pill py-2 btn-shimmer">
                        <i class="bi bi-gift-fill me-1"></i><?= e(lang_t('btn_free_trial')) ?>
                    </a>
                    <a href="<?= e(url('/beli-paket?prodi=' . (int) $article['study_program_id'])) ?>" class="btn btn-warning fw-bold text-dark rounded-pill py-2">
                        <i class="bi bi-bag-check-fill me-1"></i><?= e(lang_t('btn_buy_major')) ?>
                    </a>
                    <a href="<?= e(url('/jurusan/' . $pCodeLow)) ?>" class="btn btn-outline-light btn-sm rounded-pill py-2">
                        <?= e(lang_t('btn_detail_major')) ?> &rarr;
                    </a>
                </div>
            </div>

            <!-- Related Articles -->
            <div class="bg-white border rounded-4 p-4 shadow-sm">
                <h3 class="h6 fw-bold text-dark mb-3"><i class="bi bi-bookmarks-fill text-primary me-2"></i>Artikel Terkait Lainnya</h3>
                <div class="d-grid gap-3">
                    <?php foreach ($related as $rel): ?>
                        <?php $rt = $isIntl ? (string) $rel['title_en'] : (string) $rel['title']; ?>
                        <a href="<?= e(url('/articles/' . $rel['slug'])) ?>" class="d-flex gap-3 align-items-center text-dark p-2 rounded-3 border bg-light-subtle">
                            <img src="<?= e(asset('images/majors/' . $rel['cover_image'])) ?>" alt="<?= e($rt) ?>" style="width:74px;height:62px;object-fit:cover;border-radius:10px;flex-shrink:0;">
                            <div>
                                <span class="badge bg-primary-subtle text-primary" style="font-size:0.65rem;"><?= e($rel['prodi_code']) ?></span>
                                <div class="fw-bold small lh-sm mt-1"><?= e($rt) ?></div>
                            </div>
                        </a>
                    <?php endforeach; ?>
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
