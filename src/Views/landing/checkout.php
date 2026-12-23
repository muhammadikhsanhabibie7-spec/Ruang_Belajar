<?php
$formatRupiah = static fn (int $amount): string => 'Rp ' . number_format($amount, 0, ',', '.');

$coursesByAcademy = [
    'IT' => ['label' => 'IT & Digital Technology Academy (16 Kursus — termasuk Kids Coding)', 'items' => []],
    'BM' => ['label' => 'Business & Management Academy (12 Kursus)', 'items' => []],
    'AF' => ['label' => 'Accounting & Finance Academy (12 Kursus)', 'items' => []],
];
foreach (($upskillingCourses ?? []) as $uc) {
    $acCode = (string) ($uc['academy_code'] ?? 'IT');
    if (isset($coursesByAcademy[$acCode])) {
        $coursesByAcademy[$acCode]['items'][] = $uc;
    }
}

$activeCourse = $selectedCourse ?? ($upskillingCourses[0] ?? null);
$activeTier = in_array(($selectedTier ?? 'standard'), ['self_paced', 'standard', 'mentoring'], true)
    ? (string) $selectedTier
    : 'standard';

$tierMeta = [
    'self_paced' => [
        'name' => 'Self-Paced Learning',
        'badge' => 'Hemat & Fleksibel',
        'badge_cls' => 'bg-light text-primary border',
        'desc' => 'Video HD 24/7, modul praktik, Tugas Mandiri per pertemuan, Proyek Akhir & Sertifikat Digital.',
    ],
    'standard' => [
        'name' => 'Standard + Live Webinar',
        'badge' => 'Paling Populer',
        'badge_cls' => 'bg-warning text-dark',
        'desc' => 'Semua fitur Self-Paced + Sesi Live Webinar rutin bersama tutor, Rekaman Sesi & Review Tugas Mandiri.',
    ],
    'mentoring' => [
        'name' => 'Mentoring Kelas Kecil',
        'badge' => 'Intensif Maks. 8 Peserta',
        'badge_cls' => 'bg-info-subtle text-info-emphasis border border-info-subtle',
        'desc' => 'Semua fitur Standard + Pendampingan intensif kelas kecil, bedah Proyek Akhir 1-on-1 & konsultasi karier.',
    ],
];

$activePrice = 0;
if ($activeCourse) {
    $activePrice = match ($activeTier) {
        'self_paced' => (int) $activeCourse['price_self_paced'],
        'mentoring'  => (int) $activeCourse['price_mentoring'],
        default      => (int) $activeCourse['price_standard'],
    };
}
$selectedMode = (string) old('learning_mode', 'Online Interaktif');
$selectedPay  = (string) old('payment_method', 'QRIS Instant');
$defaultPkgId = (int) ($selectedPackageId ?? ($packages[0]['id'] ?? 1));
?>
<!DOCTYPE html>
<html lang="<?= e(\App\Core\Lang::current()) ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($title ?? 'Pendaftaran Kursus UP SKILLING — Ruang Belajar') ?></title>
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
            --brand: #0c1f5c;
            --brand-dark: #070e33;
            --brand-mid: #1d4ed8;
            --gold: #f59e0b;
            --ink: #0f172a;
            --muted: #64748b;
            --line: #e2e8f0;
        }
        body {
            font-family: "DM Sans", system-ui, sans-serif;
            background: linear-gradient(180deg, #eef4ff 0%, #f8fafc 45%, #ffffff 100%);
            color: var(--ink);
            min-height: 100vh;
        }
        h1, h2, .serif { font-family: "Playfair Display", Georgia, serif; }
        .topbar-checkout {
            background: linear-gradient(135deg, #070e33 0%, #0c1f5c 60%, #16368a 100%);
            color: #fff;
            padding: 14px 0;
            position: sticky;
            top: 0;
            z-index: 1030;
            box-shadow: 0 10px 26px rgba(7, 14, 51, 0.16);
        }
        .checkout-card {
            background: #fff;
            border: 1px solid var(--line);
            border-radius: 22px;
            box-shadow: 0 16px 40px rgba(12, 31, 92, 0.08);
        }
        .pkg-option {
            display: block;
            border: 1.5px solid var(--line);
            border-radius: 16px;
            padding: 14px 16px;
            cursor: pointer;
            transition: 0.2s;
            background: #fff;
        }
        .pkg-option:hover { border-color: #93c5fd; background: #f8fbff; }
        .pkg-option.selected {
            border-color: var(--brand-mid);
            background: #eff6ff;
            box-shadow: 0 0 0 3px rgba(29, 78, 216, 0.12);
        }
        .pkg-option input[type="radio"] { accent-color: var(--brand-mid); }
        .summary-dark {
            background: linear-gradient(155deg, #070e33 0%, #0c1f5c 62%, #0f4c81 100%);
            color: #fff;
            border-radius: 20px;
            padding: 24px;
        }
        .course-meta-pill {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 5px 11px;
            border-radius: 999px;
            background: #eff6ff;
            border: 1px solid #bfdbfe;
            color: #1e3a8a;
            font-size: 0.76rem;
            font-weight: 700;
        }
        .btn-activate {
            background: linear-gradient(135deg, #16a34a 0%, #15803d 100%);
            border: 0;
            color: #fff;
            border-radius: 14px;
            padding: 14px 20px;
            font-weight: 800;
            font-size: 1rem;
            box-shadow: 0 12px 24px rgba(22, 163, 74, 0.25);
            transition: 0.2s;
        }
        .btn-activate:hover {
            background: linear-gradient(135deg, #15803d 0%, #166534 100%);
            color: #fff;
            transform: translateY(-1px);
        }
        .step-badge-bar {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: #fff;
            border: 1px solid var(--line);
            border-radius: 999px;
            padding: 6px 16px;
            font-size: 0.82rem;
            font-weight: 700;
            flex-wrap: wrap;
            justify-content: center;
        }
    </style>
</head>
<body>

<header class="topbar-checkout">
    <div class="container d-flex justify-content-between align-items-center flex-wrap gap-2">
        <a href="<?= e(url('/')) ?>" class="text-decoration-none rb-scroll-brand">
            <?= rb_brand_logo(true, lang_t('brand_sub'), 36) ?>
        </a>
        <div class="d-flex align-items-center gap-2 flex-wrap">
            <a href="<?= e(url('/up-skilling')) ?>" class="btn btn-outline-light btn-sm rounded-pill px-3">
                <i class="bi bi-grid-fill me-1"></i>Katalog UP SKILLING
            </a>
            <a href="<?= e(url('/seminar')) ?>" class="btn btn-outline-light btn-sm rounded-pill px-3">
                1. Seminar
            </a>
            <a href="<?= e(url('/workshop')) ?>" class="btn btn-outline-light btn-sm rounded-pill px-3">
                2. Workshop
            </a>
            <a href="<?= e(url('/login/mahasiswa')) ?>" class="btn btn-warning btn-sm rounded-pill px-3 fw-bold text-dark">
                <i class="bi bi-box-arrow-in-right me-1"></i><?= e(lang_t('btn_login_student')) ?>
            </a>
            <?= rb_lang_switcher(true) ?>
        </div>
    </div>
</header>

<main class="container py-4 py-lg-5">
    <div class="text-center mb-4">
        <div class="step-badge-bar mb-3">
            <span class="text-success"><i class="bi bi-check-circle-fill me-1"></i>1. Pilih Program UP SKILLING &amp; Tier</span>
            <span class="text-muted">&rarr;</span>
            <span class="text-primary"><i class="bi bi-2-circle-fill me-1"></i>2. Registrasi Akun Peserta</span>
            <span class="text-muted">&rarr;</span>
            <span class="text-muted"><i class="bi bi-3-circle me-1"></i>3. Masuk Ruang Kelas &amp; Sertifikat Digital</span>
        </div>
        <h1 class="h2 fw-bold text-dark mb-1">Pendaftaran Kursus UP SKILLING Nonformal</h1>
        <p class="text-muted small mb-0">
            Pilih satu dari <strong>40 kursus UP SKILLING</strong> (IT &amp; Kids Coding, Bisnis &amp; Manajemen, Akuntansi &amp; Keuangan) dan pilih tier belajar sesuai target Anda. Akun LMS langsung aktif otomatis!
        </p>
    </div>

    <?php foreach ($flashMessages as $flash): ?>
        <div class="alert alert-<?= e($flash['type']) ?> rounded-4 shadow-sm mb-4"><?= e($flash['message']) ?></div>
    <?php endforeach; ?>

    <?php if (!empty($validationErrors)): ?>
        <div class="alert alert-danger rounded-4 shadow-sm mb-4">
            <div class="fw-bold mb-1"><i class="bi bi-exclamation-triangle-fill me-1"></i>Mohon periksa kembali data pendaftaran Anda:</div>
            <ul class="mb-0 ps-3 small">
                <?php foreach ($validationErrors as $err): ?>
                    <li><?= e($err) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="POST" action="<?= e(url('/beli-paket')) ?>" id="subscriptionForm">
        <?= csrf_field() ?>
        <input type="hidden" name="package_id" value="<?= $defaultPkgId ?>">

        <div class="row g-4 align-items-start">
            <!-- KOLOM KIRI: PILIH KURSUS UP SKILLING, TIER HARGA & RINGKASAN -->
            <div class="col-lg-5">
                <div class="checkout-card p-4 mb-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h2 class="h5 fw-bold mb-0" style="font-family:'DM Sans',sans-serif;">
                            <i class="bi bi-rocket-takeoff-fill text-primary me-2"></i>1. Pilih Kursus &amp; Tier Belajar
                        </h2>
                        <span class="badge bg-primary-subtle text-primary rounded-pill">40 Kursus</span>
                    </div>

                    <div class="mb-3">
                        <label for="upskillingCourseSelect" class="form-label fw-semibold small">Program Kursus UP SKILLING <span class="text-danger">*</span></label>
                        <select class="form-select fw-semibold" id="upskillingCourseSelect" name="upskilling_course_id" required>
                            <?php foreach ($coursesByAcademy as $acCode => $group): ?>
                                <?php if (empty($group['items'])) continue; ?>
                                <optgroup label="<?= e($group['label']) ?>">
                                    <?php foreach ($group['items'] as $uc): ?>
                                        <?php
                                            $isSel = $activeCourse && (int) $activeCourse['id'] === (int) $uc['id'];
                                            $lvText = trim((string) ($uc['level'] ?? 'Level ' . (int) ($uc['level_num'] ?? 1)));
                                            $lvShort = 'L' . max(1, (int) ($uc['level_num'] ?? 1));
                                            $hoursText = trim((string) ($uc['total_hours'] ?? '24 jam'));
                                            $accessText = trim((string) ($uc['access_days'] ?? '90–180 hari'));
                                        ?>
                                        <option value="<?= (int) $uc['id'] ?>"
                                                <?= $isSel ? 'selected' : '' ?>
                                                data-code="<?= e((string) $uc['code']) ?>"
                                                data-title="<?= e((string) $uc['title']) ?>"
                                                data-academy="<?= e((string) ($uc['academy_short'] ?? $acCode)) ?>"
                                                data-dept="<?= e((string) ($uc['department'] ?? '')) ?>"
                                                data-level="<?= e($lvText) ?>"
                                                data-hours="<?= e($hoursText) ?>"
                                                data-sessions="<?= (int) ($uc['duration_sessions'] ?? 8) ?>"
                                                data-access="<?= e($accessText) ?>"
                                                data-kids="<?= (int) ($uc['is_kids'] ?? 0) ?>"
                                                data-p-self="<?= (int) ($uc['price_self_paced'] ?? 0) ?>"
                                                data-p-std="<?= (int) ($uc['price_standard'] ?? 0) ?>"
                                                data-p-ment="<?= (int) ($uc['price_mentoring'] ?? 0) ?>">
                                            [<?= e((string) $uc['code']) ?>] <?= e((string) $uc['title']) ?> (<?= e($lvShort) ?> &bull; <?= (int) ($uc['duration_sessions'] ?? 8) ?> Sesi)
                                        </option>
                                    <?php endforeach; ?>
                                </optgroup>
                            <?php endforeach; ?>
                        </select>
                        <?php if ($activeCourse): ?>
                            <div class="d-flex flex-wrap gap-1 mt-2" id="courseMetaPills">
                                <span class="course-meta-pill"><i class="bi bi-layers"></i><span id="metaLevel"><?= e((string) ($activeCourse['level'] ?? 'Level ' . (int) ($activeCourse['level_num'] ?? 1))) ?></span></span>
                                <span class="course-meta-pill"><i class="bi bi-clock"></i><span id="metaDur"><?= e((string) ($activeCourse['total_hours'] ?? '24 jam')) ?> &bull; <?= (int) ($activeCourse['duration_sessions'] ?? 8) ?> Sesi</span></span>
                                <span class="course-meta-pill"><i class="bi bi-calendar-range"></i><span id="metaAccess">Akses <?= e((string) ($activeCourse['access_days'] ?? '90–180 hari')) ?></span></span>
                            </div>
                        <?php endif; ?>
                    </div>

                    <label class="form-label fw-semibold small mb-2">Pilih Tier Pembelajaran (3 Pilihan) <span class="text-danger">*</span></label>
                    <div class="d-grid gap-2" id="tierRadioGroup">
                        <?php foreach ($tierMeta as $tKey => $tm): ?>
                            <?php
                                $checked = ($activeTier === $tKey);
                                $tPrice = 0;
                                if ($activeCourse) {
                                    $tPrice = match ($tKey) {
                                        'self_paced' => (int) $activeCourse['price_self_paced'],
                                        'mentoring'  => (int) $activeCourse['price_mentoring'],
                                        default      => (int) $activeCourse['price_standard'],
                                    };
                                }
                            ?>
                            <label class="pkg-option <?= $checked ? 'selected' : '' ?>" data-tier="<?= e($tKey) ?>" data-tier-name="<?= e($tm['name']) ?>">
                                <div class="d-flex align-items-start gap-2">
                                    <input type="radio" name="selected_tier" value="<?= e($tKey) ?>" class="mt-1" <?= $checked ? 'checked' : '' ?> required>
                                    <div class="flex-grow-1">
                                        <div class="d-flex justify-content-between align-items-center gap-2 flex-wrap">
                                            <strong class="text-dark"><?= e($tm['name']) ?></strong>
                                            <span class="badge <?= e($tm['badge_cls']) ?>" style="font-size:0.68rem;"><?= e($tm['badge']) ?></span>
                                        </div>
                                        <div class="small text-muted mt-1" style="line-height:1.4;"><?= e($tm['desc']) ?></div>
                                        <div class="text-end mt-1">
                                            <strong class="text-primary fs-6" id="tierPrice_<?= e($tKey) ?>"><?= e($formatRupiah($tPrice)) ?></strong>
                                        </div>
                                    </div>
                                </div>
                            </label>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- RINGKASAN TRANSAKSI -->
                <div class="summary-dark shadow-lg">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="badge bg-warning text-dark fw-bold rounded-pill px-3">RINGKASAN UP SKILLING</span>
                        <span class="small text-white-50"><i class="bi bi-shield-lock-fill text-success me-1"></i>Aktivasi Instan</span>
                    </div>

                    <div class="mb-3 pb-3 border-bottom border-white border-opacity-15">
                        <div class="small text-white-50">Kursus Dipilih</div>
                        <div class="fs-5 fw-bold text-white" id="sumCourseTitle">
                            <?= $activeCourse ? e($activeCourse['code'] . ' — ' . $activeCourse['title']) : '-' ?>
                        </div>
                        <div class="small text-info mt-1" id="sumTierMeta">
                            <?= e($tierMeta[$activeTier]['name'] ?? 'Standard + Live Webinar') ?>
                            <?php if ($activeCourse): ?>
                                &bull; <?= (int) ($activeCourse['duration_sessions'] ?? 8) ?> Sesi (<?= e((string) ($activeCourse['total_hours'] ?? '24 jam')) ?>)
                            <?php endif; ?>
                        </div>

                        <!-- PENANDA PESANAN ANTI-TERTUKAR (COURSE + TIER + URUTAN) -->
                        <div class="mt-3 p-3 rounded-4" style="background:rgba(255,255,255,0.10);border:1px dashed rgba(251,191,36,0.65);">
                            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-1">
                                <span class="small fw-bold text-warning"><i class="bi bi-tag-fill me-1"></i>PENANDA PESANAN ANTI-TERTUKAR</span>
                                <span id="sumTierPill" class="badge rounded-pill fw-bold" style="background:#fef3c7;color:#92400e;">T2 &bull; Standard + Live</span>
                            </div>
                            <div class="font-monospace fw-bold text-white" style="font-size:0.9rem;" id="sumOrderMarker">
                                [<?= e($activeCourse['code'] ?? 'IT-01') ?> | T2-STANDARD #auto]
                            </div>
                            <div class="small text-white-50 mt-1" style="font-size:0.74rem;">
                                Kode Invoice: <code class="text-info" id="sumInvoicePreview">RB-<?= e(preg_replace('/[^A-Z0-9]/', '', strtoupper((string) ($activeCourse['code'] ?? 'IT01')))) ?>-T2-<?= date('Ymd') ?>-XXXXX</code><br>
                                Meski membeli kursus yang sama berkali-kali, setiap pesanan diberi <strong>kode Tier + nomor urut (#01, #02, ...)</strong> agar tidak pernah tertukar di sistem.
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between small mb-2">
                        <span class="text-white-50">Masa Akses Portal &amp; Rekaman</span>
                        <span class="text-white fw-semibold" id="sumAccessDays"><?= e((string) ($activeCourse['access_days'] ?? '90–180 hari')) ?></span>
                    </div>
                    <div class="d-flex justify-content-between small mb-2">
                        <span class="text-white-50">Evaluasi &amp; Sertifikasi</span>
                        <span class="text-warning fw-semibold">Tugas Mandiri &rarr; Sertifikat Digital PDF</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center pt-3 mt-2 border-top border-white border-opacity-20">
                        <span class="fw-bold">Total Pembayaran</span>
                        <span class="fs-3 fw-bold text-warning" id="sumTotal"><?= e($formatRupiah($activePrice)) ?></span>
                    </div>

                    <div class="mt-3 pt-3 border-top border-white border-opacity-15 small text-white-50">
                        <div class="mb-1"><i class="bi bi-check-circle-fill text-success me-2"></i>Pendidikan Nonformal berbasis praktik &amp; proyek nyata</div>
                        <div class="mb-1"><i class="bi bi-check-circle-fill text-success me-2"></i>Ruang kelas interaktif &amp; ramah Kids Coding ala Kodland</div>
                        <div><i class="bi bi-check-circle-fill text-success me-2"></i>Rekap nilai Tugas Mandiri per pertemuan langsung masuk ke <strong>Sertifikat Digital</strong></div>
                    </div>
                </div>
            </div>

            <!-- KOLOM KANAN: FORM REGISTRASI PESERTA & METODE PEMBAYARAN -->
            <div class="col-lg-7">
                <div class="checkout-card p-4 p-lg-5" style="border-top:4px solid var(--brand-mid);">
                    <?php if (!empty($loggedInStudent)): ?>
                        <input type="hidden" name="existing_account" value="1">
                        <h2 class="h5 fw-bold mb-1" style="font-family:'DM Sans',sans-serif;">
                            <i class="bi bi-bag-plus-fill text-primary me-2"></i>2. Tambah Pesanan Kursus ke Akun Anda
                        </h2>
                        <p class="text-muted small mb-3">
                            Pesanan baru ini akan dicatat terpisah dengan <strong>Penanda Pesanan &amp; Kode Tier unik</strong> pada akun aktif Anda, sehingga pesanan kursus lama dan baru tidak akan tertukar.
                        </p>

                        <div class="alert alert-primary border-primary-subtle rounded-4 d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
                            <div>
                                <div class="small text-primary fw-bold"><i class="bi bi-person-check-fill me-1"></i>AKUN PESERTA AKTIF</div>
                                <div class="fw-bold text-dark"><?= e($loggedInStudent['full_name']) ?> <span class="text-muted fw-normal">(@<?= e($loggedInStudent['username']) ?>)</span></div>
                                <div class="small text-muted"><?= e($loggedInStudent['email'] ?? '') ?></div>
                            </div>
                            <a href="<?= e(url('/dashboard')) ?>" class="btn btn-sm btn-outline-primary rounded-pill px-3 fw-semibold">
                                <i class="bi bi-speedometer2 me-1"></i>Lihat Pesanan Saya
                            </a>
                        </div>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="learningMode" class="form-label fw-semibold">Mode Pembelajaran <span class="text-danger">*</span></label>
                                <select class="form-select" id="learningMode" name="learning_mode" required>
                                    <?php foreach (['Online Interaktif', 'Tatap Muka', 'Hybrid'] as $mode): ?>
                                        <option value="<?= e($mode) ?>" <?= $selectedMode === $mode ? 'selected' : '' ?>><?= e($mode) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Metode Pembayaran <span class="text-danger">*</span></label>
                                <select class="form-select" id="paymentMethod" name="payment_method" required>
                                    <?php foreach (['QRIS Instant', 'Transfer Virtual Account BCA', 'Transfer Virtual Account Mandiri', 'E-Wallet GoPay / OVO / DANA'] as $pm): ?>
                                        <option value="<?= e($pm) ?>" <?= $selectedPay === $pm ? 'selected' : '' ?>><?= e($pm) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="col-12 pt-2">
                                <div class="alert alert-success bg-success-subtle border-success-subtle small mb-3">
                                    <i class="bi bi-tag-fill me-1"></i>
                                    Pesanan baru akan langsung diterbitkan dengan <strong>Penanda Pesanan unik (Kursus + Tier + Nomor Urut)</strong> dan langsung muncul di <strong>Daftar Pesanan Aktif</strong> pada Beranda Belajar Anda.
                                </div>
                                <button type="submit" class="btn btn-activate w-100">
                                    <i class="bi bi-shield-check me-2"></i>Konfirmasi &amp; Tambahkan Pesanan Bertanda ke Akun Saya <i class="bi bi-arrow-right ms-1"></i>
                                </button>
                            </div>
                        </div>
                    <?php else: ?>
                    <h2 class="h5 fw-bold mb-1" style="font-family:'DM Sans',sans-serif;">
                        <i class="bi bi-person-vcard-fill text-primary me-2"></i>2. Registrasi Akun Peserta UP SKILLING
                    </h2>
                    <p class="text-muted small mb-4">Data ini digunakan untuk akses <strong>Portal Belajar Ruang Belajar</strong> dan pencetakan nama pada <strong>Sertifikat Digital Resmi</strong>.</p>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="fullName" class="form-label fw-semibold">Nama Lengkap Peserta <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="fullName" name="full_name"
                                   value="<?= e(old('full_name')) ?>" placeholder="Contoh: Raka Pratama Wijaya" required>
                            <div class="form-text">Nama akan dicetak resmi di Sertifikat Digital.</div>
                        </div>

                        <div class="col-md-6">
                            <label for="campusOrigin" class="form-label fw-semibold">Asal Sekolah / Instansi / Profesi <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="campusOrigin" name="campus_origin"
                                   value="<?= e(old('campus_origin')) ?>" placeholder="Contoh: Pelajar SMP/SMA / Fresh Graduate / Karyawan / UMKM" required>
                        </div>

                        <div class="col-md-6">
                            <label for="phone" class="form-label fw-semibold">Nomor WhatsApp Aktif <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="phone" name="phone"
                                   value="<?= e(old('phone')) ?>" placeholder="Contoh: 081234567890" required>
                        </div>

                        <div class="col-md-6">
                            <label for="nimInput" class="form-label fw-semibold">ID Peserta <span class="text-muted fw-normal">(Opsional)</span></label>
                            <input type="text" class="form-control" id="nimInput" name="nim"
                                   value="<?= e(old('nim')) ?>" placeholder="Kosongkan untuk dibuat otomatis">
                        </div>

                        <div class="col-md-6">
                            <label for="username" class="form-label fw-semibold">Username Login Portal <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="username" name="username"
                                   value="<?= e(old('username')) ?>" placeholder="Contoh: raka.pratama (tanpa spasi)" required>
                        </div>

                        <div class="col-md-6">
                            <label for="email" class="form-label fw-semibold">Alamat Gmail / Email Aktif <span class="text-danger">*</span></label>
                            <input type="email" class="form-control" id="email" name="email"
                                   value="<?= e(old('email')) ?>" placeholder="namaanda@gmail.com" required>
                            <div class="form-text">Disarankan Gmail aktif untuk pengiriman Sertifikat Digital.</div>
                        </div>

                        <div class="col-md-6">
                            <label for="password" class="form-label fw-semibold">Buat Kata Sandi <span class="text-danger">*</span></label>
                            <input type="password" class="form-control" id="password" name="password" placeholder="Minimal 6 karakter" required>
                        </div>

                        <div class="col-md-6">
                            <label for="confirmPassword" class="form-label fw-semibold">Konfirmasi Kata Sandi <span class="text-danger">*</span></label>
                            <input type="password" class="form-control" id="confirmPassword" name="confirm_password" placeholder="Ulangi kata sandi" required>
                        </div>

                        <div class="col-12 pt-2">
                            <hr class="my-1">
                        </div>

                        <div class="col-md-6">
                            <label for="learningMode" class="form-label fw-semibold">Mode Pembelajaran <span class="text-danger">*</span></label>
                            <select class="form-select" id="learningMode" name="learning_mode" required>
                                <?php foreach (['Online Interaktif', 'Tatap Muka', 'Hybrid'] as $mode): ?>
                                    <option value="<?= e($mode) ?>" <?= $selectedMode === $mode ? 'selected' : '' ?>><?= e($mode) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Metode Pembayaran <span class="text-danger">*</span></label>
                            <select class="form-select" id="paymentMethod" name="payment_method" required>
                                <?php foreach (['QRIS Instant', 'Transfer Virtual Account BCA', 'Transfer Virtual Account Mandiri', 'E-Wallet GoPay / OVO / DANA'] as $pm): ?>
                                    <option value="<?= e($pm) ?>" <?= $selectedPay === $pm ? 'selected' : '' ?>><?= e($pm) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="col-12 pt-2">
                            <div class="alert alert-success bg-success-subtle border-success-subtle small mb-3">
                                <i class="bi bi-info-circle-fill me-1"></i>
                                Begitu pendaftaran dikonfirmasi, akun peserta UP SKILLING langsung diaktifkan dengan <strong>Penanda Pesanan &amp; Kode Tier unik</strong> lalu diarahkan ke Halaman Login.
                            </div>
                            <button type="submit" class="btn btn-activate w-100">
                                <i class="bi bi-shield-check me-2"></i>Konfirmasi Pembayaran &amp; Daftar UP SKILLING <i class="bi bi-arrow-right ms-1"></i>
                            </button>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </form>
</main>

<script src="<?= e(asset('vendor/bootstrap/js/bootstrap.bundle.min.js')) ?>"></script>
<script src="<?= e(asset('js/animations.js')) ?>"></script>
<script src="<?= e(asset('js/christmas.js')) ?>"></script>
<script>
(function () {
    const fmtRp = (n) => 'Rp ' + Number(n || 0).toLocaleString('id-ID');
    const courseSel = document.getElementById('upskillingCourseSelect');
    const tierLabels = document.querySelectorAll('#tierRadioGroup .pkg-option');

    function syncCheckout() {
        const opt = courseSel.options[courseSel.selectedIndex];
        if (!opt) return;

        const pSelf = Number(opt.dataset.pSelf || 0);
        const pStd  = Number(opt.dataset.pStd  || 0);
        const pMent = Number(opt.dataset.pMent || 0);

        const elSelf = document.getElementById('tierPrice_self_paced');
        const elStd  = document.getElementById('tierPrice_standard');
        const elMent = document.getElementById('tierPrice_mentoring');
        if (elSelf) elSelf.textContent = fmtRp(pSelf);
        if (elStd)  elStd.textContent  = fmtRp(pStd);
        if (elMent) elMent.textContent = fmtRp(pMent);

        const elLv = document.getElementById('metaLevel');
        const elDu = document.getElementById('metaDur');
        const elAc = document.getElementById('metaAccess');
        const hoursStr = opt.dataset.hours || '24 jam';
        const accessStr = opt.dataset.access || '90–180 hari';
        if (elLv) elLv.textContent = opt.dataset.level || '';
        if (elDu) elDu.textContent = hoursStr + ' • ' + (opt.dataset.sessions || '8') + ' Sesi';
        if (elAc) elAc.textContent = 'Akses ' + accessStr;

        let activeTier = 'standard';
        let activeTierName = 'Standard + Live Webinar';
        tierLabels.forEach((lbl) => {
            const radio = lbl.querySelector('input[type="radio"]');
            if (radio && radio.checked) {
                lbl.classList.add('selected');
                activeTier = lbl.dataset.tier;
                activeTierName = lbl.dataset.tierName;
            } else {
                lbl.classList.remove('selected');
            }
        });

        const total = activeTier === 'self_paced' ? pSelf : (activeTier === 'mentoring' ? pMent : pStd);
        const cCode = (opt.dataset.code || 'IT-01').toUpperCase();
        const cClean = cCode.replace(/[^A-Z0-9]/g, '');
        const todayYmd = '<?= date('Ymd') ?>';
        const tierVisual = {
            self_paced: { short: 'T1', marker: 'T1-SELF-PACED', label: 'T1 • Self-Paced', bg: '#e0f2fe', fg: '#0369a1' },
            standard:   { short: 'T2', marker: 'T2-STANDARD',   label: 'T2 • Standard + Live', bg: '#fef3c7', fg: '#92400e' },
            mentoring:  { short: 'T3', marker: 'T3-MENTORING',  label: 'T3 • Mentoring Kelas Kecil', bg: '#7c3aed', fg: '#ffffff' }
        }[activeTier] || { short: 'T2', marker: 'T2-STANDARD', label: 'T2 • Standard + Live', bg: '#fef3c7', fg: '#92400e' };

        document.getElementById('sumCourseTitle').textContent = cCode + ' — ' + (opt.dataset.title || '');
        document.getElementById('sumTierMeta').textContent = activeTierName + ' • ' + (opt.dataset.sessions || '8') + ' Sesi (' + hoursStr + ')';
        document.getElementById('sumAccessDays').textContent = accessStr;
        document.getElementById('sumTotal').textContent = fmtRp(total);

        const pillEl = document.getElementById('sumTierPill');
        if (pillEl) {
            pillEl.textContent = tierVisual.label;
            pillEl.style.background = tierVisual.bg;
            pillEl.style.color = tierVisual.fg;
        }
        const markerEl = document.getElementById('sumOrderMarker');
        if (markerEl) markerEl.textContent = '[' + cCode + ' | ' + tierVisual.marker + ' #auto]';
        const invEl = document.getElementById('sumInvoicePreview');
        if (invEl) invEl.textContent = 'RB-' + cClean + '-' + tierVisual.short + '-' + todayYmd + '-XXXXX';
    }

    if (courseSel) courseSel.addEventListener('change', syncCheckout);
    tierLabels.forEach((lbl) => {
        const radio = lbl.querySelector('input[type="radio"]');
        if (radio) radio.addEventListener('change', syncCheckout);
    });
    syncCheckout();
})();
</script>
</body>
</html>
