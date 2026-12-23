<?php
$selMode = (string) old('learning_mode', 'Online Interaktif');
$selLevel = (string) old('skill_level', 'Pemula');
$selTime = (string) old('preferred_time', '19:00 WIB');
$defaultDate = (string) old('preferred_date', date('Y-m-d', strtotime('+2 days')));
?>
<!DOCTYPE html>
<html lang="<?= e(\App\Core\Lang::current()) ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($title ?? 'Coba Kelas Gratis 1-on-1 — Ruang Belajar') ?></title>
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
            background: linear-gradient(180deg, #eff6ff 0%, #f8fafc 45%, #ffffff 100%);
            color: #0f172a;
            min-height: 100vh;
        }
        h1, h2, .serif { font-family: "Playfair Display", Georgia, serif; }
        .topbar-trial {
            background: linear-gradient(135deg, #070e33 0%, #0c1f5c 60%, #16368a 100%);
            padding: 14px 0;
            position: sticky;
            top: 0;
            z-index: 1030;
            box-shadow: 0 10px 26px rgba(7, 14, 51, 0.18);
        }
        .trial-card {
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 24px;
            box-shadow: 0 18px 46px rgba(12, 31, 92, 0.09);
        }
        .trial-hero-side {
            background: linear-gradient(155deg, #070e33 0%, #0c1f5c 52%, #0f766e 100%);
            border-radius: 24px;
            padding: 34px 28px;
            color: #fff;
            position: relative;
            overflow: hidden;
        }
        .trial-perk {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.16);
            border-radius: 14px;
            padding: 12px 14px;
            margin-bottom: 12px;
        }
        .trial-perk-icon {
            width: 38px; height: 38px;
            border-radius: 11px;
            background: rgba(251, 191, 36, 0.22);
            color: #fcd34d;
            display: grid; place-items: center;
            flex-shrink: 0;
            font-size: 1.1rem;
        }
        .ticket-confirmed {
            background: linear-gradient(135deg, #ecfdf5 0%, #f0f9ff 100%);
            border: 2px solid #16a34a;
            border-radius: 22px;
            padding: 28px;
        }
        .btn-trial-go {
            background: linear-gradient(135deg, #f97316 0%, #ea580c 100%);
            border: 0;
            color: #fff;
            border-radius: 14px;
            padding: 14px 22px;
            font-weight: 800;
            box-shadow: 0 12px 26px rgba(249, 115, 22, 0.3);
            transition: 0.2s;
        }
        .btn-trial-go:hover {
            background: linear-gradient(135deg, #ea580c 0%, #c2410c 100%);
            color: #fff;
            transform: translateY(-2px);
        }
    </style>
</head>
<body>

<header class="topbar-trial">
    <div class="container d-flex justify-content-between align-items-center flex-wrap gap-2">
        <a href="<?= e(url('/')) ?>" class="text-decoration-none rb-scroll-brand">
            <?= rb_brand_logo(true, 'FREE TRIAL 1-ON-1') ?>
        </a>
        <div class="d-flex align-items-center gap-2 flex-wrap">
            <a href="<?= e(url('/articles')) ?>" class="btn btn-outline-light btn-sm rounded-pill px-3"><?= e(lang_t('nav_articles')) ?></a>
            <a href="<?= e(url('/faq')) ?>" class="btn btn-outline-light btn-sm rounded-pill px-3"><i class="bi bi-question-circle me-1"></i><?= e(lang_t('nav_faq')) ?></a>
            <a href="<?= e(url('/beli-paket')) ?>" class="btn btn-warning btn-sm rounded-pill px-3 fw-bold text-dark"><i class="bi bi-bag-check-fill me-1"></i><?= e(lang_t('btn_buy_pkg')) ?></a>
            <?= rb_lang_switcher(true) ?>
        </div>
    </div>
</header>

<main class="container py-4 py-lg-5">
    <?php foreach ($flashMessages as $flash): ?>
        <div class="alert alert-<?= e($flash['type']) ?> rounded-4 shadow-sm mb-4"><?= e($flash['message']) ?></div>
    <?php endforeach; ?>

    <?php if (!empty($confirmedBooking)): ?>
        <div class="ticket-confirmed shadow-sm mb-5" data-reveal="zoom">
            <div class="row g-4 align-items-center">
                <div class="col-lg-8">
                    <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                        <span class="badge bg-success rounded-pill px-3 py-2 fw-bold"><i class="bi bi-check-circle-fill me-1"></i>BOOKING FREE TRIAL BERHASIL!</span>
                        <span class="badge bg-white text-dark border fw-bold px-3 py-2">Kode: <?= e($confirmedBooking['booking_code']) ?></span>
                    </div>
                    <h2 class="h4 fw-bold text-dark mb-2">Halo <?= e($confirmedBooking['full_name']) ?>, Jadwal Kelas Gratis Kamu Sudah Terdaftar!</h2>
                    <div class="row g-2 small text-secondary mt-2">
                        <div class="col-sm-6"><i class="bi bi-rocket-takeoff-fill text-primary me-1"></i>Bidang UP SKILLING: <strong><?= e($confirmedBooking['prodi_name']) ?></strong></div>
                        <div class="col-sm-6"><i class="bi bi-person-badge-fill text-success me-1"></i>Tutor: <strong><?= e($confirmedBooking['mentor_name']) ?></strong></div>
                        <div class="col-sm-6"><i class="bi bi-calendar-event-fill text-warning me-1"></i>Jadwal: <strong><?= e(format_date_id($confirmedBooking['preferred_date'])) ?>, <?= e($confirmedBooking['preferred_time']) ?></strong></div>
                        <div class="col-sm-6"><i class="bi bi-laptop-fill text-info me-1"></i>Mode: <strong><?= e($confirmedBooking['learning_mode']) ?> (Level: <?= e($confirmedBooking['skill_level']) ?>)</strong></div>
                        <div class="col-12"><i class="bi bi-book-half text-danger me-1"></i>Topik Skill Dibahas: <strong><?= e($confirmedBooking['difficult_topic']) ?></strong></div>
                    </div>
                </div>
                <div class="col-lg-4 d-grid gap-2">
                    <a href="https://wa.me/<?= e($appConfig['whatsapp'] ?? '6281234567890') ?>?text=Halo%20Ruang%20Belajar%2C%20saya%20konfirmasi%20booking%20Free%20Trial%20kode%20<?= urlencode($confirmedBooking['booking_code']) ?>" target="_blank" rel="noopener" class="btn btn-success fw-bold rounded-pill py-2">
                        <i class="bi bi-whatsapp me-1"></i>Konfirmasi Link Zoom via WA
                    </a>
                    <a href="<?= e(url('/beli-paket?prodi=' . (int) $confirmedBooking['prodi_id'])) ?>" class="btn btn-primary fw-bold rounded-pill py-2">
                        <i class="bi bi-bag-check-fill me-1"></i>Daftar Kursus UP SKILLING
                    </a>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <div class="row g-4 align-items-stretch">
        <!-- LEFT: FREE TRIAL VALUE PROPOSITION -->
        <div class="col-lg-5" data-reveal="left">
            <div class="trial-hero-side h-100 d-flex flex-column justify-content-between">
                <div>
                    <span class="badge bg-warning text-dark fw-bold rounded-pill px-3 py-2 mb-3 rb-gold-pulse">
                        <i class="bi bi-gift-fill me-1"></i>100% GRATIS &bull; TANPA KARTU KREDIT
                    </span>
                    <h1 class="h2 fw-bold text-white mb-3">Coba Kelas Kursus Nonformal Gratis 60 Menit Sebelum Mendaftar!</h1>
                    <p class="small text-white-50 mb-4">
                        Masih ragu program mana yang paling cocok? Ikuti sesi percobaan gratis bersama tutor spesialis UP SKILLING &mdash; langsung praktik 1 topik pilihanmu (IT, Kids Coding, Bisnis, atau Akuntansi) dan rasakan cara belajar interaktif Ruang Belajar.
                    </p>

                    <div class="trial-perk rb-card-pop">
                        <div class="trial-perk-icon rb-icon-bounce"><i class="bi bi-person-video3"></i></div>
                        <div>
                            <div class="fw-bold small">Sesi Praktik 1-on-1 (60 Menit)</div>
                            <div class="text-white-50" style="font-size:0.78rem;">Langsung bedah &amp; praktik 1 topik skill pilihanmu (Coding, Desain, Excel, Bisnis, atau Keuangan) bersama tutor.</div>
                        </div>
                    </div>

                    <div class="trial-perk rb-card-pop">
                        <div class="trial-perk-icon rb-icon-bounce"><i class="bi bi-clipboard2-data-fill"></i></div>
                        <div>
                            <div class="fw-bold small">Asesmen Level Kompetensi (L1–L4)</div>
                            <div class="text-white-50" style="font-size:0.78rem;">Tutor petakan kemampuan awalmu (Foundation hingga Specialist) &amp; susun rekomendasi jalur kursus.</div>
                        </div>
                    </div>

                    <div class="trial-perk rb-card-pop">
                        <div class="trial-perk-icon rb-icon-bounce"><i class="bi bi-laptop-fill"></i></div>
                        <div>
                            <div class="fw-bold small">Tour Langsung Portal LMS &amp; Portofolio</div>
                            <div class="text-white-50" style="font-size:0.78rem;">Lihat contoh modul 8–12 pertemuan, rekaman sesi, Tugas Mandiri, Proyek Akhir &amp; Sertifikat Digital.</div>
                        </div>
                    </div>
                </div>

                <div class="pt-3 border-top border-white border-opacity-15 small text-white-50">
                    <i class="bi bi-star-fill text-warning me-1"></i><strong>4.9 / 5.0</strong> rating kepuasan dari 1.200+ peserta kursus yang memulai lewat sesi Free Trial.
                </div>
            </div>
        </div>

        <!-- RIGHT: BOOKING FORM -->
        <div class="col-lg-7" data-reveal="right">
            <div class="trial-card p-4 p-lg-5 h-100">
                <h2 class="h4 fw-bold text-dark mb-1" style="font-family:'DM Sans',sans-serif;">
                    <i class="bi bi-calendar-heart-fill text-primary me-2"></i>Formulir Booking Kelas Percobaan Gratis
                </h2>
                <p class="text-muted small mb-4">Isi data singkat di bawah ini agar kami mencocokkan tutor terbaik sesuai bidang UP SKILLING &amp; target skill-mu.</p>

                <?php if (!empty($validationErrors)): ?>
                    <div class="alert alert-danger rounded-4 small">
                        <ul class="mb-0 ps-3">
                            <?php foreach ($validationErrors as $err): ?>
                                <li><?= e($err) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <form method="POST" action="<?= e(url('/trial')) ?>" class="row g-3">
                    <?= csrf_field() ?>

                    <div class="col-12">
                        <label for="trialProdi" class="form-label fw-semibold">Pilih Bidang / Akademi UP SKILLING <span class="text-danger">*</span></label>
                        <select id="trialProdi" name="study_program_id" class="form-select" required>
                            <?php foreach ($majors as $m): ?>
                                <option value="<?= (int) $m['id'] ?>" <?= (int) $selectedProdiId === (int) $m['id'] ? 'selected' : '' ?>>
                                    <?= e($m['name'] . ' (' . $m['code'] . ') — ' . $m['faculty']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label for="trialName" class="form-label fw-semibold">Nama Lengkap <span class="text-danger">*</span></label>
                        <input type="text" id="trialName" name="full_name" class="form-control" value="<?= e(old('full_name')) ?>" placeholder="Contoh: Nadia Putri" required>
                    </div>

                    <div class="col-md-6">
                        <label for="trialCampus" class="form-label fw-semibold">Instansi / Sekolah / Profesi / Umum <span class="text-danger">*</span></label>
                        <input type="text" id="trialCampus" name="campus_origin" class="form-control" value="<?= e(old('campus_origin')) ?>" placeholder="Contoh: Pelajar / Karyawan / UMKM / Umum" required>
                    </div>

                    <div class="col-md-6">
                        <label for="trialEmail" class="form-label fw-semibold">Email Aktif <span class="text-danger">*</span></label>
                        <input type="email" id="trialEmail" name="email" class="form-control" value="<?= e(old('email')) ?>" placeholder="nama@email.com" required>
                    </div>

                    <div class="col-md-6">
                        <label for="trialPhone" class="form-label fw-semibold">Nomor WhatsApp (untuk Link Zoom) <span class="text-danger">*</span></label>
                        <input type="text" id="trialPhone" name="phone" class="form-control" value="<?= e(old('phone')) ?>" placeholder="081234567890" required>
                    </div>

                    <div class="col-12">
                        <label for="trialTopic" class="form-label fw-semibold">Topik Skill / Materi Kursus yang Ingin Dicoba di Sesi Gratis <span class="text-danger">*</span></label>
                        <input type="text" id="trialTopic" name="difficult_topic" class="form-control" value="<?= e(old('difficult_topic')) ?>"
                               placeholder="Contoh: Coding Scratch untuk Anak / Python Dasar / Laporan Keuangan Excel / Digital Marketing" required>
                    </div>

                    <div class="col-md-4">
                        <label for="trialLevel" class="form-label fw-semibold">Level Pemahaman Saat Ini</label>
                        <select id="trialLevel" name="skill_level" class="form-select">
                            <?php foreach (['Pemula', 'Menengah', 'Lanjutan'] as $lv): ?>
                                <option value="<?= e($lv) ?>" <?= $selLevel === $lv ? 'selected' : '' ?>><?= e($lv) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label for="trialDate" class="form-label fw-semibold">Tanggal Preferensi <span class="text-danger">*</span></label>
                        <input type="date" id="trialDate" name="preferred_date" class="form-control" min="<?= date('Y-m-d') ?>" value="<?= e($defaultDate) ?>" required>
                    </div>

                    <div class="col-md-4">
                        <label for="trialTime" class="form-label fw-semibold">Jam Pilihan</label>
                        <select id="trialTime" name="preferred_time" class="form-select">
                            <?php foreach (['10:00 WIB', '13:30 WIB', '16:00 WIB', '19:00 WIB', '20:30 WIB'] as $tm): ?>
                                <option value="<?= e($tm) ?>" <?= $selTime === $tm ? 'selected' : '' ?>><?= e($tm) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-12">
                        <label for="trialMode" class="form-label fw-semibold">Mode Sesi Trial</label>
                        <select id="trialMode" name="learning_mode" class="form-select">
                            <?php foreach (['Online Interaktif', 'Tatap Muka', 'Hybrid'] as $md): ?>
                                <option value="<?= e($md) ?>" <?= $selMode === $md ? 'selected' : '' ?>><?= e($md) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-12 pt-2">
                        <button type="submit" class="btn btn-trial-go btn-shimmer w-100">
                            <i class="bi bi-calendar-check-fill me-2"></i>Jadwalkan Kelas Percobaan Gratis Sekarang &rarr;
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</main>

<script src="<?= e(asset('vendor/bootstrap/js/bootstrap.bundle.min.js')) ?>"></script>
<script src="<?= e(asset('js/animations.js')) ?>"></script>
<script src="<?= e(asset('js/christmas.js')) ?>"></script>
</body>
</html>
