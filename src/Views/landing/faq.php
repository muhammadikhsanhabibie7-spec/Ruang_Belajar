<!DOCTYPE html>
<html lang="<?= e(\App\Core\Lang::current()) ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($title ?? 'Pusat Bantuan & FAQ — Ruang Belajar') ?></title>
    <link rel="icon" type="image/png" href="<?= e(asset('images/logo-lp3i.png')) ?>">
    <link rel="stylesheet" href="<?= e(asset('vendor/bootstrap/css/bootstrap.min.css')) ?>">
    <link rel="stylesheet" href="<?= e(asset('vendor/bootstrap-icons/font/bootstrap-icons.min.css')) ?>">
    <link rel="stylesheet" href="<?= e(asset('css/animations.css')) ?>">
    <link rel="stylesheet" href="<?= e(asset('css/christmas.css')) ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Playfair+Display:wght@700;800&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: "DM Sans", system-ui, sans-serif;
            background: #f8fafc;
            color: #0f172a;
        }
        h1, h2, .serif { font-family: "Playfair Display", Georgia, serif; }
        .faq-nav {
            background: linear-gradient(135deg, #070e33 0%, #0c1f5c 62%, #16368a 100%);
            padding: 14px 0;
            position: sticky;
            top: 0;
            z-index: 1030;
            box-shadow: 0 10px 26px rgba(7, 14, 51, 0.18);
        }
        .faq-hero {
            background: linear-gradient(135deg, #070e33 0%, #0c1f5c 52%, #0f4c81 100%);
            color: #fff;
            padding: 54px 0 70px;
            position: relative;
            overflow: hidden;
        }
        .faq-search-box {
            max-width: 640px;
            margin: 24px auto 0;
            background: #fff;
            border-radius: 999px;
            padding: 6px 6px 6px 20px;
            display: flex;
            align-items: center;
            gap: 10px;
            box-shadow: 0 16px 36px rgba(7, 14, 51, 0.25);
        }
        .faq-search-box input {
            border: 0;
            outline: 0;
            box-shadow: none !important;
            font-size: 0.95rem;
        }
        .faq-cat-pill {
            border: 1px solid #cbd5e1;
            background: #fff;
            color: #0f172a;
            border-radius: 999px;
            padding: 9px 18px;
            font-size: 0.86rem;
            font-weight: 700;
            cursor: pointer;
            transition: 0.2s;
        }
        .faq-cat-pill:hover, .faq-cat-pill.active {
            background: #0c1f5c;
            color: #fff;
            border-color: #0c1f5c;
            box-shadow: 0 8px 18px rgba(12, 31, 92, 0.2);
        }
        .faq-card-group {
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 20px;
            padding: 24px;
            margin-bottom: 24px;
            box-shadow: 0 10px 28px rgba(12, 31, 92, 0.05);
        }
        .faq-acc .accordion-item {
            border: 1px solid #e2e8f0;
            border-radius: 14px !important;
            overflow: hidden;
            margin-bottom: 10px;
        }
        .faq-acc .accordion-button {
            font-weight: 700;
            color: #0f172a;
            background: #fff;
            padding: 15px 18px;
        }
        .faq-acc .accordion-button:not(.collapsed) {
            background: #eff6ff;
            color: #1d4ed8;
            box-shadow: none;
        }
        .policy-card {
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 18px;
            padding: 20px;
            height: 100%;
            box-shadow: 0 8px 22px rgba(12, 31, 92, 0.05);
        }
    </style>
</head>
<body>

<nav class="faq-nav">
    <div class="container d-flex justify-content-between align-items-center flex-wrap gap-2">
        <a href="<?= e(url('/')) ?>" class="text-decoration-none rb-scroll-brand">
            <?= rb_brand_logo(true, lang_t('brand_sub')) ?>
        </a>
        <div class="d-flex align-items-center gap-2 flex-wrap">
            <a href="<?= e(url('/articles')) ?>" class="btn btn-outline-light btn-sm rounded-pill px-3"><?= e(lang_t('nav_articles')) ?></a>
            <a href="<?= e(url('/trial')) ?>" class="btn btn-info btn-sm rounded-pill px-3 fw-bold text-dark"><i class="bi bi-gift-fill me-1"></i><?= e(lang_t('nav_trial')) ?></a>
            <a href="<?= e(url('/beli-paket')) ?>" class="btn btn-warning btn-sm rounded-pill px-3 fw-bold text-dark"><i class="bi bi-bag-check-fill me-1"></i><?= e(lang_t('btn_buy_pkg')) ?></a>
            <a href="<?= e(url('/login/mahasiswa')) ?>" class="btn btn-outline-light btn-sm rounded-pill px-3"><?= e(lang_t('btn_login')) ?></a>
            <?= rb_lang_switcher(true) ?>
        </div>
    </div>
</nav>

<section class="faq-hero text-center">
    <div class="container position-relative" style="z-index:2;">
        <span class="badge bg-warning text-dark fw-bold rounded-pill px-3 py-2 mb-3">
            <i class="bi bi-patch-question-fill me-1"></i>TRANSPARAN &amp; LENGKAP
        </span>
        <h1 class="display-6 fw-bold mb-2">Pertanyaan yang Sering Ditanyakan (FAQ)</h1>
        <p class="text-white-50 mx-auto mb-0" style="max-width:620px;">
            Semua jawaban jelas mengenai Kelas Trial Gratis, Saldo Sesi, Reschedule, Live Class &amp; Rekaman Sesi, Sertifikat PDF, hingga Jaminan Kepuasan 14 Hari.
        </p>

        <div class="faq-search-box">
            <i class="bi bi-search text-primary fs-5"></i>
            <input type="search" id="faqSearchInput" class="form-control" placeholder="Ketik kata kunci: trial, refund, reschedule, rekaman, sertifikat, saldo...">
            <button type="button" id="faqSearchClear" class="btn btn-light btn-sm rounded-pill px-3 d-none">Reset</button>
        </div>
    </div>
</section>

<main class="container py-5" style="margin-top:-36px;position:relative;z-index:3;">
    <!-- 3 Policy Guarantee Strip -->
    <div class="row g-3 mb-4">
        <div class="col-md-4" data-reveal="up">
            <div class="policy-card rb-card-pop d-flex align-items-start gap-3">
                <span class="badge bg-primary-subtle text-primary p-3 rounded-4 fs-5 rb-icon-bounce"><i class="bi bi-gift-fill"></i></span>
                <div>
                    <div class="fw-bold">Free Trial 60 Menit 1-on-1</div>
                    <div class="small text-muted">Coba dulu 1 sesi gratis bersama tutor spesialis UP SKILLING sebelum mendaftar kursus.</div>
                </div>
            </div>
        </div>
        <div class="col-md-4" data-reveal="up" data-delay="80">
            <div class="policy-card rb-card-pop d-flex align-items-start gap-3">
                <span class="badge bg-success-subtle text-success p-3 rounded-4 fs-5 rb-icon-bounce"><i class="bi bi-arrow-repeat"></i></span>
                <div>
                    <div class="fw-bold">Reschedule H-2 Jam &amp; Rekaman</div>
                    <div class="small text-muted">Berhalangan ikut sesi live? Ajukan reschedule di portal atau putar rekaman pelajaran 24/7.</div>
                </div>
            </div>
        </div>
        <div class="col-md-4" data-reveal="up" data-delay="160">
            <div class="policy-card rb-card-pop d-flex align-items-start gap-3">
                <span class="badge bg-warning-subtle text-warning-emphasis p-3 rounded-4 fs-5 rb-icon-bounce"><i class="bi bi-shield-check"></i></span>
                <div>
                    <div class="fw-bold">Jaminan Kepuasan 14 Hari</div>
                    <div class="small text-muted">Bebas ganti mentor gratis kapan saja atau refund proporsional sesuai sisa sesi.</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Category Pills -->
    <div class="d-flex flex-wrap justify-content-center gap-2 mb-4" id="faqCatBar">
        <button type="button" class="faq-cat-pill active" data-cat="all">Semua Topik</button>
        <?php foreach ($faqGroups as $grp): ?>
            <button type="button" class="faq-cat-pill" data-cat="<?= e($grp['key']) ?>">
                <i class="bi <?= e($grp['icon']) ?> me-1"></i><?= e($grp['label']) ?>
            </button>
        <?php endforeach; ?>
    </div>

    <div id="faqEmptyAlert" class="alert alert-warning rounded-4 text-center d-none">
        Tidak ditemukan pertanyaan yang cocok dengan kata kunci pencarian Anda.
    </div>

    <!-- FAQ Groups -->
    <?php foreach ($faqGroups as $gIdx => $grp): ?>
        <div class="faq-card-group" data-group-cat="<?= e($grp['key']) ?>" data-reveal="up">
            <div class="d-flex align-items-center gap-2 mb-3">
                <span class="badge bg-<?= e($grp['color']) ?>-subtle text-<?= e($grp['color']) === 'warning' ? 'warning-emphasis' : e($grp['color']) ?> p-2 rounded-3 fs-6">
                    <i class="bi <?= e($grp['icon']) ?>"></i>
                </span>
                <h2 class="h5 fw-bold mb-0" style="font-family:'DM Sans',sans-serif;"><?= e($grp['label']) ?></h2>
            </div>

            <div class="accordion faq-acc" id="accGroup<?= $gIdx ?>">
                <?php foreach ($grp['items'] as $iIdx => $item): ?>
                    <?php $accId = "faq_{$gIdx}_{$iIdx}"; ?>
                    <div class="accordion-item faq-item-row" data-search="<?= e(mb_strtolower($item['q'] . ' ' . $item['a'], 'UTF-8')) ?>">
                        <h3 class="accordion-header">
                            <button class="accordion-button <?= !($gIdx === 0 && $iIdx === 0) ? 'collapsed' : '' ?>" type="button" data-bs-toggle="collapse" data-bs-target="#<?= $accId ?>">
                                <?= e($item['q']) ?>
                            </button>
                        </h3>
                        <div id="<?= $accId ?>" class="accordion-collapse collapse <?= ($gIdx === 0 && $iIdx === 0) ? 'show' : '' ?>" data-bs-parent="#accGroup<?= $gIdx ?>">
                            <div class="accordion-body small text-secondary">
                                <?= e($item['a']) ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endforeach; ?>

    <!-- Bottom CTA Box -->
    <div class="p-4 p-lg-5 rounded-4 text-white text-center shadow-lg mt-4" style="background:linear-gradient(135deg,#070e33 0%,#0c1f5c 58%,#0f4c81 100%);" data-reveal="zoom">
        <h2 class="h3 fw-bold mb-2">Masih Ada Pertanyaan atau Ingin Langsung Mencoba?</h2>
        <p class="text-white-50 small mx-auto mb-4" style="max-width:540px;">
            Jadwalkan kelas percobaan gratis 60 menit bersama tutor bidang UP SKILLING pilihanmu, atau langsung pilih 1 dari 40 kursus nonformal untuk mengaktifkan Portal Belajar &amp; LMS.
        </p>
        <div class="d-flex flex-wrap justify-content-center gap-3">
            <a href="<?= e(url('/trial')) ?>" class="btn btn-info fw-bold text-dark rounded-pill px-4 py-2 btn-shimmer">
                <i class="bi bi-gift-fill me-2"></i>Coba Kelas Gratis 1 Sesi
            </a>
            <a href="<?= e(url('/beli-paket')) ?>" class="btn btn-warning fw-bold text-dark rounded-pill px-4 py-2">
                <i class="bi bi-bag-check-fill me-2"></i>Daftar Kursus UP SKILLING
            </a>
            <a href="https://wa.me/<?= e($appConfig['whatsapp'] ?? '6281234567890') ?>" target="_blank" rel="noopener" class="btn btn-success fw-bold rounded-pill px-4 py-2">
                <i class="bi bi-whatsapp me-2"></i>Chat Konsultan WA
            </a>
        </div>
    </div>
</main>

<footer class="py-4 text-center text-white-50 small" style="background:#070e33;">
    &copy; <?= date('Y') ?> <strong class="text-white">Ruang Belajar</strong> &mdash; <?= e($appConfig['author'] ?? 'Muhammad Ikhsan Habibie') ?>. All Rights Reserved.
</footer>

<script src="<?= e(asset('vendor/bootstrap/js/bootstrap.bundle.min.js')) ?>"></script>
<script src="<?= e(asset('js/animations.js')) ?>"></script>
<script src="<?= e(asset('js/christmas.js')) ?>"></script>
<script>
const pills = document.querySelectorAll('#faqCatBar .faq-cat-pill');
const groups = document.querySelectorAll('.faq-card-group');
const searchInput = document.getElementById('faqSearchInput');
const clearBtn = document.getElementById('faqSearchClear');
const emptyAlert = document.getElementById('faqEmptyAlert');
let activeCat = 'all';

function applyFaqFilter() {
    const q = (searchInput.value || '').trim().toLowerCase();
    clearBtn.classList.toggle('d-none', q === '');
    let totalVisible = 0;

    groups.forEach((grp) => {
        const catMatch = (activeCat === 'all' || grp.dataset.groupCat === activeCat);
        if (!catMatch) {
            grp.style.display = 'none';
            return;
        }
        let groupVisible = 0;
        grp.querySelectorAll('.faq-item-row').forEach((row) => {
            const match = q === '' || (row.dataset.search || '').includes(q);
            row.style.display = match ? '' : 'none';
            if (match) groupVisible++;
        });
        grp.style.display = groupVisible > 0 ? '' : 'none';
        totalVisible += groupVisible;
    });

    emptyAlert.classList.toggle('d-none', totalVisible > 0);
}

pills.forEach((p) => {
    p.addEventListener('click', () => {
        pills.forEach((x) => x.classList.remove('active'));
        p.classList.add('active');
        activeCat = p.dataset.cat;
        applyFaqFilter();
    });
});
searchInput.addEventListener('input', applyFaqFilter);
clearBtn.addEventListener('click', () => { searchInput.value = ''; applyFaqFilter(); });
</script>
</body>
</html>
