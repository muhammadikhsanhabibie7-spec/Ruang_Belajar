<?php
$isWorkshop = ($event['event_type'] ?? 'workshop') === 'workshop';
$heroGrad = $isWorkshop
    ? 'linear-gradient(135deg, #064e3b 0%, #0f766e 58%, #0284c7 100%)'
    : 'linear-gradient(135deg, #070e33 0%, #0c1f5c 58%, #1d4ed8 100%)';
$sisa = max(0, (int) $event['quota'] - (int) $event['registered_count']);
?>
<!DOCTYPE html>
<html lang="<?= e(\App\Core\Lang::current()) ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($title ?? $event['title']) ?></title>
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
        .ev-detail-hero { background: <?= e($heroGrad) ?>; color: #fff; padding: 52px 0 60px; position: relative; overflow: hidden; }
        .gmail-alert-box { background: linear-gradient(135deg,#fef2f2 0%,#fff7ed 100%); border: 1.5px solid #fdba74; border-radius: 14px; padding: 12px 14px; }
    </style>
</head>
<body>

<nav class="top-bar">
    <div class="container d-flex justify-content-between align-items-center flex-wrap gap-2">
        <a href="<?= e(url('/')) ?>" class="text-decoration-none rb-scroll-brand">
            <?= rb_brand_logo(true, lang_t('brand_sub'), 36) ?>
        </a>
        <div class="d-flex align-items-center gap-2 flex-wrap">
            <a href="<?= e(url($isWorkshop ? '/workshop' : '/seminar')) ?>" class="btn btn-outline-light btn-sm rounded-pill px-3">
                <i class="bi bi-arrow-left me-1"></i>Daftar <?= $isWorkshop ? 'Workshop' : 'Seminar' ?>
            </a>
            <a href="<?= e(url('/up-skilling')) ?>" class="btn btn-outline-light btn-sm rounded-pill px-3">UP SKILLING</a>
            <?= rb_lang_switcher(true) ?>
        </div>
    </div>
</nav>

<section class="ev-detail-hero">
    <?php include dirname(__DIR__) . '/partials/xmas_hero_decor.php'; ?>
    <div class="container position-relative" style="z-index:3;">
        <div class="d-flex flex-wrap gap-2 mb-3">
            <span class="badge bg-warning text-dark fw-bold rounded-pill px-3 py-2">
                <i class="bi <?= $isWorkshop ? 'bi-tools' : 'bi-mic-fill' ?> me-1"></i>
                TEMPLATE <?= strtoupper((string) $event['event_type']) ?> RUANG BELAJAR
            </span>
            <span class="badge rounded-pill px-3 py-2 fw-semibold" style="background:rgba(255,255,255,0.16);border:1px solid rgba(255,255,255,0.34);color:#fff;">
                <?= (int) $event['price'] === 0 ? 'GRATIS + E-Sertifikat via Gmail' : 'Rp ' . number_format((int) $event['price'], 0, ',', '.') ?>
            </span>
        </div>
        <h1 class="display-6 fw-bold mb-2"><?= e($event['title']) ?></h1>
        <p class="text-white-50 mb-4" style="max-width:740px;font-size:1.02rem;"><?= e($event['subtitle']) ?></p>

        <div class="d-flex flex-wrap gap-3 small">
            <div class="px-3 py-2 rounded-3" style="background:rgba(255,255,255,0.14);border:1px solid rgba(255,255,255,0.22);">
                <i class="bi bi-calendar-event text-warning me-1"></i><strong><?= e(format_date_id($event['event_date'])) ?></strong>
            </div>
            <div class="px-3 py-2 rounded-3" style="background:rgba(255,255,255,0.14);border:1px solid rgba(255,255,255,0.22);">
                <i class="bi bi-clock text-info me-1"></i><strong><?= e($event['event_time']) ?></strong>
            </div>
            <div class="px-3 py-2 rounded-3" style="background:rgba(255,255,255,0.14);border:1px solid rgba(255,255,255,0.22);">
                <i class="bi bi-laptop text-success me-1"></i><strong><?= e($event['format_label']) ?></strong>
            </div>
            <div class="px-3 py-2 rounded-3" style="background:rgba(255,255,255,0.14);border:1px solid rgba(255,255,255,0.22);">
                <i class="bi bi-people-fill text-warning me-1"></i>Sisa Kuota: <strong><?= $sisa ?> / <?= (int) $event['quota'] ?></strong>
            </div>
        </div>
    </div>
</section>

<main class="container py-5">
    <?php foreach ($flashMessages as $flash): ?>
        <div class="alert alert-<?= e($flash['type']) ?> rounded-4 shadow-sm mb-4"><?= e($flash['message']) ?></div>
    <?php endforeach; ?>

    <?php if (!empty($confirmedTicket)): ?>
        <div class="p-4 rounded-4 border border-2 border-success bg-white shadow-lg mb-5" data-reveal="zoom">
            <div class="row g-4 align-items-center">
                <div class="col-lg-8">
                    <div class="d-flex flex-wrap gap-2 mb-2">
                        <span class="badge bg-success rounded-pill px-3 py-2 fw-bold"><i class="bi bi-patch-check-fill me-1"></i>TIKET PESERTA TERKONFIRMASI</span>
                        <span class="badge bg-light text-dark border fw-bold px-3 py-2">Kode Tiket: <?= e($confirmedTicket['ticket_code']) ?></span>
                    </div>
                    <h2 class="h4 fw-bold text-dark mb-2">Selamat <?= e($confirmedTicket['full_name']) ?>, Anda Resmi Terdaftar!</h2>
                    <div class="small text-secondary">
                        <div><i class="bi bi-envelope-check-fill text-danger me-1"></i>Tujuan Pengiriman E-Sertifikat Gmail: <strong class="text-dark"><?= e($confirmedTicket['gmail']) ?></strong></div>
                        <div><i class="bi bi-calendar-check text-primary me-1"></i>Jadwal: <strong><?= e(format_date_id($confirmedTicket['event_date'])) ?>, <?= e($confirmedTicket['event_time']) ?></strong> (<?= e($confirmedTicket['format_label']) ?>)</div>
                    </div>
                </div>
                <div class="col-lg-4 d-grid gap-2">
                    <?php if ($relatedCourse): ?>
                        <a href="<?= e(url('/up-skilling/' . strtolower((string) $relatedCourse['code']))) ?>" class="btn btn-primary fw-bold rounded-pill py-2">
                            <i class="bi bi-rocket-takeoff-fill me-1"></i>Intip Program Penuh <?= e($relatedCourse['code']) ?> &rarr;
                        </a>
                    <?php endif; ?>
                    <a href="https://wa.me/<?= e($appConfig['whatsapp'] ?? '6281234567890') ?>?text=Halo%20Ruang%20Belajar%2C%20konfirmasi%20tiket%20<?= urlencode($confirmedTicket['ticket_code']) ?>" target="_blank" rel="noopener" class="btn btn-success fw-bold rounded-pill py-2">
                        <i class="bi bi-whatsapp me-1"></i>Dapatkan Link Zoom via WA
                    </a>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <div class="row g-4 align-items-start">
        <!-- LEFT: EVENT DESCRIPTION, AGENDA, SPEAKER & RELATED FULL COURSE -->
        <div class="col-lg-7">
            <div class="bg-white border rounded-4 p-4 p-lg-5 shadow-sm mb-4">
                <h2 class="h4 fw-bold text-dark mb-3" style="font-family:'DM Sans',sans-serif;">Tentang <?= $isWorkshop ? 'Workshop Praktik' : 'Seminar' ?> Ini</h2>
                <p class="text-secondary mb-4"><?= e($event['description']) ?></p>

                <?php if (!empty($event['tools_needed'])): ?>
                    <div class="p-3 rounded-3 bg-light border mb-4 small">
                        <strong class="text-dark"><i class="bi bi-laptop text-primary me-1"></i>Persiapan / Tools:</strong> <?= e($event['tools_needed']) ?>
                    </div>
                <?php endif; ?>

                <h3 class="h5 fw-bold text-dark mb-3" style="font-family:'DM Sans',sans-serif;"><i class="bi bi-list-check text-primary me-2"></i>Susunan Agenda &amp; Materi</h3>
                <div class="d-grid gap-2 mb-4">
                    <?php foreach ($event['agenda'] as $ag): ?>
                        <div class="p-3 rounded-3 border bg-light-subtle small fw-semibold text-dark">
                            <i class="bi bi-check-circle-fill text-success me-2"></i><?= e($ag) ?>
                        </div>
                    <?php endforeach; ?>
                </div>

                <h3 class="h5 fw-bold text-dark mb-3" style="font-family:'DM Sans',sans-serif;"><i class="bi bi-gift-fill text-warning me-2"></i>Benefit yang Didapatkan Peserta</h3>
                <ul class="list-unstyled d-grid gap-2 small text-secondary mb-4">
                    <?php foreach ($event['benefits'] as $bf): ?>
                        <li><i class="bi bi-star-fill text-warning me-2"></i><?= e($bf) ?></li>
                    <?php endforeach; ?>
                </ul>

                <!-- Speaker Card -->
                <div class="p-3 rounded-4 border d-flex align-items-center gap-3" style="background:#f8fafc;">
                    <img src="<?= e(asset('images/' . $event['speaker_photo'])) ?>" alt="<?= e($event['speaker_name']) ?>" style="width:74px;height:74px;border-radius:16px;object-fit:cover;object-position:top;">
                    <div>
                        <span class="badge bg-primary-subtle text-primary mb-1">Narasumber / Instruktur</span>
                        <div class="fw-bold text-dark"><?= e($event['speaker_name']) ?></div>
                        <div class="small text-muted"><?= e($event['speaker_role']) ?></div>
                    </div>
                </div>
            </div>

            <!-- Related Full UP SKILLING Course Upsell (per Pak Nasril's Unity Workshop -> Full Course funnel!) -->
            <?php if ($relatedCourse): ?>
                <div class="p-4 rounded-4 text-white shadow-lg" style="background:linear-gradient(135deg,#070e33 0%,#0c1f5c 62%,#1d4ed8 100%);">
                    <span class="badge bg-warning text-dark fw-bold rounded-pill mb-2">LANJUTKAN KE PROGRAM PENUH</span>
                    <h3 class="h5 fw-bold text-white mb-1" style="font-family:'DM Sans',sans-serif;"><?= e($relatedCourse['code']) ?>: <?= e($relatedCourse['title']) ?></h3>
                    <p class="small text-white-50 mb-3">
                        Cocok setelah mengikuti <?= e($event['event_type']) ?> ini! Dalami secara menyeluruh dalam <?= (int) $relatedCourse['duration_sessions'] ?> pertemuan lengkap dengan Final Project &amp; Sertifikat Digital.
                    </p>
                    <a href="<?= e(url('/up-skilling/' . strtolower((string) $relatedCourse['code']))) ?>" class="btn btn-warning btn-sm fw-bold text-dark rounded-pill px-4">
                        Lihat Silabus Program Penuh &rarr;
                    </a>
                </div>
            <?php endif; ?>
        </div>

        <!-- RIGHT: STRICT GMAIL REGISTRATION FORM (PER PAK NASRIL!) -->
        <div class="col-lg-5">
            <div class="bg-white border rounded-4 p-4 p-lg-5 shadow-lg position-sticky" style="top:86px;border-top:4px solid <?= $isWorkshop ? '#059669' : '#1d4ed8' ?> !important;">
                <span class="badge <?= $isWorkshop ? 'bg-success-subtle text-success' : 'bg-primary-subtle text-primary' ?> rounded-pill px-3 py-2 fw-bold mb-2">
                    FORMULIR REGISTRASI PESERTA
                </span>
                <h2 class="h4 fw-bold text-dark mb-2" style="font-family:'DM Sans',sans-serif;">Daftar <?= $isWorkshop ? 'Workshop' : 'Seminar' ?> Sekarang</h2>

                <div class="gmail-alert-box mb-4 small">
                    <div class="fw-bold text-danger mb-1"><i class="bi bi-envelope-exclamation-fill me-1"></i>Penting: Alamat Gmail Harus Benar!</div>
                    <div class="text-dark" style="font-size:0.8rem;">
                        Pastikan Anda mengisi <strong>alamat Gmail aktif (@gmail.com)</strong> dengan benar &amp; tanpa salah ketik, karena <strong>E-Sertifikat resmi</strong> akan dikirim langsung ke alamat Gmail masing-masing peserta.
                    </div>
                </div>

                <?php if (!empty($validationErrors)): ?>
                    <div class="alert alert-danger rounded-3 small">
                        <ul class="mb-0 ps-3">
                            <?php foreach ($validationErrors as $err): ?>
                                <li><?= e($err) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <form method="POST" action="<?= e(url('/events/register')) ?>" class="d-grid gap-3">
                    <?= csrf_field() ?>
                    <input type="hidden" name="event_id" value="<?= (int) $event['id'] ?>">
                    <input type="hidden" name="return_to" value="/events/<?= e($event['slug']) ?>">

                    <div>
                        <label for="evName" class="form-label fw-semibold small">Nama Lengkap (untuk dicetak di E-Sertifikat) <span class="text-danger">*</span></label>
                        <input type="text" id="evName" name="full_name" class="form-control" value="<?= e(old('full_name')) ?>" placeholder="Contoh: Raka Pratama Wijaya" required>
                    </div>

                    <div>
                        <label for="evGmail" class="form-label fw-semibold small">Alamat Gmail Aktif (@gmail.com) <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text bg-light"><i class="bi bi-google text-danger"></i></span>
                            <input type="email" id="evGmail" name="gmail" class="form-control" value="<?= e(old('gmail')) ?>"
                                   pattern="^[a-zA-Z0-9._%+\-]+@gmail\.com$"
                                   title="Wajib menggunakan alamat Gmail yang berakhiran @gmail.com"
                                   placeholder="nama.anda@gmail.com" required>
                        </div>
                        <div class="form-text text-danger fw-semibold" style="font-size:0.74rem;">Wajib berakhiran @gmail.com untuk pengiriman E-Sertifikat otomatis.</div>
                    </div>

                    <div>
                        <label for="evPhone" class="form-label fw-semibold small">Nomor WhatsApp Aktif (untuk Link Zoom) <span class="text-danger">*</span></label>
                        <input type="text" id="evPhone" name="phone" class="form-control" value="<?= e(old('phone')) ?>" placeholder="081234567890" required>
                    </div>

                    <div>
                        <label for="evRole" class="form-label fw-semibold small">Status Peserta</label>
                        <select id="evRole" name="participant_role" class="form-select">
                            <?php foreach (['Pelajar / Anak & Remaja', 'Orang Tua Peserta Kids', 'Fresh Graduate / Pencari Kerja', 'Karyawan / Profesional', 'Pelaku UMKM / Wirausaha', 'Umum'] as $pr): ?>
                                <option value="<?= e($pr) ?>" <?= old('participant_role') === $pr ? 'selected' : '' ?>><?= e($pr) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div>
                        <label for="evInst" class="form-label fw-semibold small">Instansi / Sekolah / Usaha / Umum</label>
                        <input type="text" id="evInst" name="institution" class="form-control" value="<?= e(old('institution')) ?>" placeholder="Contoh: Pelajar / Perusahaan / Nama Usaha / Umum">
                    </div>

                    <button type="submit" class="btn <?= $isWorkshop ? 'btn-success' : 'btn-primary' ?> fw-bold rounded-pill py-3 btn-shimmer mt-1">
                        <i class="bi bi-check2-circle me-2"></i>Konfirmasi Pendaftaran &amp; Klaim E-Sertifikat Gmail
                    </button>
                </form>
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
