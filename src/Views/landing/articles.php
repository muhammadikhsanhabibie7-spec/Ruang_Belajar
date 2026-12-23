<?php
$isIntl = \App\Core\Lang::isInternational();
?>
<!DOCTYPE html>
<html lang="<?= e(\App\Core\Lang::current()) ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($title ?? 'Articles — Ruang Belajar') ?></title>
    <link rel="icon" type="image/png" href="<?= e(asset('images/logo-lp3i.png')) ?>">
    <link rel="stylesheet" href="<?= e(asset('vendor/bootstrap/css/bootstrap.min.css')) ?>">
    <link rel="stylesheet" href="<?= e(asset('vendor/bootstrap-icons/font/bootstrap-icons.min.css')) ?>">
    <link rel="stylesheet" href="<?= e(asset('css/animations.css')) ?>">
    <link rel="stylesheet" href="<?= e(asset('css/christmas.css')) ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Playfair+Display:wght@700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: "DM Sans", system-ui, sans-serif; background: #f8fafc; color: #0f172a; }
        h1, h2, .serif { font-family: "Playfair Display", Georgia, serif; }
        a { text-decoration: none; }
        .journal-nav {
            background: rgba(255, 255, 255, 0.96);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid #e2e8f0;
            position: sticky; top: 0; z-index: 1030;
        }
        .journal-hero {
            background: linear-gradient(135deg, #070e33 0%, #0c1f5c 52%, #0f4c81 100%);
            color: #fff;
            padding: 56px 0 64px;
        }
        .major-filter-pill {
            display: inline-flex; align-items: center; gap: 6px;
            border: 1px solid #cbd5e1; background: #fff; color: #0f172a;
            border-radius: 999px; padding: 8px 16px;
            font-size: 0.84rem; font-weight: 700; transition: 0.2s;
        }
        .major-filter-pill:hover, .major-filter-pill.active {
            background: #0c1f5c; color: #fff; border-color: #0c1f5c;
            box-shadow: 0 8px 18px rgba(12, 31, 92, 0.18);
        }
        .article-card {
            background: #fff; border: 1px solid #e2e8f0;
            border-radius: 20px; overflow: hidden; height: 100%;
            display: flex; flex-direction: column;
            box-shadow: 0 12px 28px rgba(12, 31, 92, 0.06);
        }
        .article-cover {
            position: relative; height: 185px; overflow: hidden;
        }
        .article-cover img {
            width: 100%; height: 100%; object-fit: cover;
            transition: transform 0.55s cubic-bezier(0.22, 1, 0.36, 1);
        }
        .article-card:hover .article-cover img { transform: scale(1.08); }
        .article-cover-grad {
            position: absolute; inset: 0;
            background: linear-gradient(180deg, rgba(15,23,42,0.12) 0%, rgba(15,23,42,0.72) 100%);
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg journal-nav">
    <div class="container py-1">
        <a class="navbar-brand rb-scroll-brand" href="<?= e(url('/')) ?>">
            <?= rb_brand_logo(false, lang_t('brand_sub'), 36) ?>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#artNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="artNav">
            <ul class="navbar-nav mx-auto gap-lg-2">
                <li class="nav-item"><a class="nav-link fw-semibold" href="<?= e(url('/')) ?>#upskilling"><?= e(lang_t('nav_majors')) ?></a></li>
                <li class="nav-item"><a class="nav-link fw-bold text-primary" href="<?= e(url('/articles')) ?>"><?= e(lang_t('nav_articles')) ?></a></li>
                <li class="nav-item"><a class="nav-link fw-semibold" href="<?= e(url('/trial')) ?>"><?= e(lang_t('nav_trial')) ?></a></li>
                <li class="nav-item"><a class="nav-link fw-semibold" href="<?= e(url('/faq')) ?>"><?= e(lang_t('nav_faq')) ?></a></li>
            </ul>
            <div class="d-flex align-items-center gap-2 mt-2 mt-lg-0">
                <?= rb_lang_switcher(false) ?>
                <a href="<?= e(url('/login/mahasiswa')) ?>" class="btn btn-outline-primary btn-sm rounded-pill px-3 fw-bold"><?= e(lang_t('btn_login')) ?></a>
                <a href="<?= e(url('/beli-paket')) ?>" class="btn btn-warning btn-sm rounded-pill px-3 fw-bold text-dark btn-shimmer"><?= e(lang_t('btn_buy_pkg')) ?></a>
            </div>
        </div>
    </div>
</nav>

<section class="journal-hero text-center">
    <div class="container">
        <span class="badge bg-warning text-dark fw-bold rounded-pill px-3 py-2 mb-3">
            <i class="bi bi-journal-richtext me-1"></i>RUANG BELAJAR JOURNAL
        </span>
        <h1 class="display-6 fw-bold mb-2"><?= e(lang_t('articles_hero_title')) ?></h1>
        <p class="text-white-50 mx-auto mb-4" style="max-width:650px;"><?= e(lang_t('articles_hero_sub')) ?></p>

        <form method="GET" action="<?= e(url('/articles')) ?>" class="mx-auto bg-white rounded-pill p-1 ps-3 d-flex align-items-center gap-2 shadow-lg" style="max-width:560px;">
            <?php if ($activeProdi !== ''): ?><input type="hidden" name="jurusan" value="<?= e($activeProdi) ?>"><?php endif; ?>
            <i class="bi bi-search text-primary"></i>
            <input type="search" name="q" value="<?= e($searchQuery) ?>" class="form-control border-0 shadow-none" placeholder="Cari topik: Kids Coding, Python, Digital Marketing, Excel, Pajak...">
            <button type="submit" class="btn btn-primary rounded-pill px-4 fw-bold" style="background:#0c1f5c;border-color:#0c1f5c;">Cari</button>
        </form>
    </div>
</section>

<main class="container py-5">
    <!-- Filter Pills per Jalur UP SKILLING -->
    <div class="d-flex flex-wrap justify-content-center gap-2 mb-5">
        <a href="<?= e(url('/articles')) ?>" class="major-filter-pill <?= $activeProdi === '' ? 'active' : '' ?>">
            <i class="bi bi-grid-fill"></i><?= e(lang_t('filter_all_majors')) ?> (16)
        </a>
        <?php foreach ($majors as $m): ?>
            <?php $lc = strtolower((string) $m['code']); ?>
            <a href="<?= e(url('/articles?jurusan=' . $lc)) ?>" class="major-filter-pill <?= $activeProdi === $lc ? 'active' : '' ?>">
                <i class="bi <?= e($m['meta']['icon']) ?>"></i><?= e($m['code'] . ' • ' . $m['name']) ?>
            </a>
        <?php endforeach; ?>
    </div>

    <?php if (empty($articles)): ?>
        <div class="alert alert-warning rounded-4 text-center py-4">
            Belum ditemukan artikel yang cocok. <a href="<?= e(url('/articles')) ?>" class="fw-bold">Tampilkan semua artikel</a>
        </div>
    <?php else: ?>
        <div class="row g-4">
            <?php foreach ($articles as $art): ?>
                <?php
                    $aTitle = $isIntl ? (string) $art['title_en'] : (string) $art['title'];
                    $aExcerpt = $isIntl ? (string) $art['excerpt_en'] : (string) $art['excerpt'];
                ?>
                <div class="col-md-6 col-lg-4" data-reveal="up">
                    <article class="article-card rb-card-pop">
                        <a href="<?= e(url('/articles/' . $art['slug'])) ?>" class="article-cover d-block">
                            <img src="<?= e(asset('images/majors/' . $art['cover_image'])) ?>" alt="<?= e($aTitle) ?>" loading="lazy">
                            <div class="article-cover-grad"></div>
                            <span class="badge position-absolute top-0 start-0 m-3 rounded-pill px-3 py-2 fw-bold" style="background:rgba(7,14,51,0.78);color:#fcd34d;border:1px solid rgba(255,255,255,0.22);">
                                <?= e($art['prodi_code']) ?> &bull; <?= e($art['prodi_name']) ?>
                            </span>
                            <span class="badge position-absolute bottom-0 end-0 m-3 rounded-pill px-2 py-1" style="background:rgba(15,23,42,0.72);color:#fff;font-size:0.72rem;">
                                <i class="bi bi-clock me-1"></i><?= (int) $art['read_minutes'] ?> <?= e(lang_t('read_min')) ?>
                            </span>
                        </a>
                        <div class="p-4 d-flex flex-column flex-grow-1">
                            <div class="small text-muted mb-2 d-flex justify-content-between">
                                <span><i class="bi bi-person-circle me-1 text-primary"></i><?= e($art['author_name']) ?></span>
                                <span><i class="bi bi-eye me-1"></i><?= number_format((int) $art['views_count']) ?></span>
                            </div>
                            <h2 class="h5 fw-bold mb-2" style="font-family:'DM Sans',sans-serif;line-height:1.35;">
                                <a href="<?= e(url('/articles/' . $art['slug'])) ?>" class="text-dark"><?= e($aTitle) ?></a>
                            </h2>
                            <p class="small text-muted flex-grow-1 mb-3"><?= e($aExcerpt) ?></p>
                            <div class="pt-3 border-top d-flex justify-content-between align-items-center">
                                <a href="<?= e(url('/jurusan/' . strtolower((string) $art['prodi_code']))) ?>" class="small fw-semibold text-secondary">
                                    Jalur <?= e($art['prodi_code']) ?>
                                </a>
                                <a href="<?= e(url('/articles/' . $art['slug'])) ?>" class="btn btn-sm btn-primary rounded-pill px-3 fw-bold" style="background:#0c1f5c;border-color:#0c1f5c;">
                                    <?= e(lang_t('btn_read_article')) ?> &rarr;
                                </a>
                            </div>
                        </div>
                    </article>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</main>

<footer class="py-4 text-center text-white-50 small" style="background:#070e33;">
    &copy; <?= date('Y') ?> <strong class="text-white">Ruang Belajar</strong> &mdash; <?= e($appConfig['author'] ?? 'Muhammad Ikhsan Habibie') ?>. All Rights Reserved.
</footer>

<script src="<?= e(asset('vendor/bootstrap/js/bootstrap.bundle.min.js')) ?>"></script>
<script src="<?= e(asset('js/animations.js')) ?>"></script>
<script src="<?= e(asset('js/christmas.js')) ?>"></script>
</body>
</html>
