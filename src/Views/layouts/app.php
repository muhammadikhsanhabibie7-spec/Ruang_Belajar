<?php
$role = $currentUser['role_name'] ?? '';
$activeAy = (new \App\Services\DashboardService())->getActiveAcademicYear();

$renderNavLinks = static function () use ($role): string {
    ob_start();
    ?>
    <div class="sidebar-section-title">Pembelajaran Nonformal</div>
    <ul class="nav flex-column sidebar-nav">
        <li class="nav-item">
            <a class="nav-link <?= is_active_route('/dashboard') ?>" href="<?= e(url('/dashboard')) ?>">
                <i class="bi bi-speedometer2"></i><span>Beranda Belajar</span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?= is_active_route('/elearning') ?>" href="<?= e(url('/elearning')) ?>">
                <i class="bi bi-laptop"></i><span>Ruang Kelas Saya</span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?= is_active_route('/schedules') ?>" href="<?= e(url('/schedules')) ?>">
                <i class="bi bi-calendar3-week"></i><span>Jadwal Live Webinar</span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?= is_active_route('/courses') ?>" href="<?= e(url('/courses')) ?>">
                <i class="bi bi-book"></i><span>Katalog Modul Kursus</span>
            </a>
        </li>
    </ul>

    <div class="sidebar-section-title">Evaluasi &amp; Sertifikasi</div>
    <ul class="nav flex-column sidebar-nav">
        <li class="nav-item">
            <a class="nav-link <?= is_active_route('/certificates') ?>" href="<?= e(url('/certificates')) ?>">
                <i class="bi bi-award-fill"></i><span>Nilai &amp; Sertifikat Digital</span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?= is_active_route('/portfolio') ?>" href="<?= e(url('/portfolio')) ?>">
                <i class="bi bi-kanban"></i><span>Portofolio Proyek Akhir</span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?= is_active_route('/reschedule') ?>" href="<?= e(url('/reschedule')) ?>">
                <i class="bi bi-calendar2-event"></i><span>Reschedule Sesi</span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?= is_active_route('/attendance') ?>" href="<?= e(url('/attendance')) ?>">
                <i class="bi bi-clipboard2-check"></i><span><?= $role === 'mahasiswa' ? 'Rekap Kehadiran Sesi' : 'Presensi Peserta' ?></span>
            </a>
        </li>
    </ul>

    <?php if (in_array($role, ['admin_akademik', 'kaprodi', 'dosen'], true)): ?>
        <div class="sidebar-section-title">Workshop, Seminar &amp; Mentor</div>
        <ul class="nav flex-column sidebar-nav">
            <li class="nav-item">
                <a class="nav-link <?= is_active_route('/admin/events') ?>" href="<?= e(url('/admin/events')) ?>">
                    <i class="bi bi-calendar2-check-fill"></i><span>Pendaftar Workshop &amp; Seminar</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= is_active_route('/trials') ?>" href="<?= e(url('/trials')) ?>">
                    <i class="bi bi-gift"></i><span>Booking Free Trial</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= is_active_route('/grades') ?>" href="<?= e(url('/grades')) ?>">
                    <i class="bi bi-patch-check-fill"></i><span>Penilaian Tugas &amp; Sertifikat</span>
                </a>
            </li>
        </ul>
    <?php endif; ?>

    <?php if (in_array($role, ['admin_akademik', 'kaprodi'], true)): ?>
        <div class="sidebar-section-title">Master Data Akademi</div>
        <ul class="nav flex-column sidebar-nav">
            <li class="nav-item">
                <a class="nav-link <?= is_active_route('/students') ?>" href="<?= e(url('/students')) ?>">
                    <i class="bi bi-people"></i><span>Peserta Kursus</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= is_active_route('/lecturers') ?>" href="<?= e(url('/lecturers')) ?>">
                    <i class="bi bi-person-badge"></i><span>Tim Tutor &amp; Mentor</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= is_active_route('/study-programs') ?>" href="<?= e(url('/study-programs')) ?>">
                    <i class="bi bi-diagram-3"></i><span>Akademi &amp; Jalur Skill</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= is_active_route('/rooms') ?>" href="<?= e(url('/rooms')) ?>">
                    <i class="bi bi-building"></i><span>Ruang Kelas Virtual</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= is_active_route('/academic-years') ?>" href="<?= e(url('/academic-years')) ?>">
                    <i class="bi bi-calendar-range"></i><span>Periode Batch</span>
                </a>
            </li>
        </ul>
    <?php endif; ?>

    <div class="sidebar-section-title">Akun &amp; Portal Publik</div>
    <ul class="nav flex-column sidebar-nav">
        <li class="nav-item">
            <a class="nav-link <?= is_active_route('/profile') ?>" href="<?= e(url('/profile')) ?>">
                <i class="bi bi-shield-lock"></i><span>Profil &amp; Keamanan</span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="<?= e(url('/up-skilling')) ?>" target="_blank">
                <i class="bi bi-rocket-takeoff"></i><span>Katalog 40 UP SKILLING</span>
            </a>
        </li>
    </ul>
    <?php
    return (string) ob_get_clean();
};
?>
<!DOCTYPE html>
<html lang="<?= e(\App\Core\Lang::current()) ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($title ?? $appConfig['short_name']) ?> - <?= e($appConfig['short_name']) ?></title>
    <link rel="icon" type="image/png" href="<?= e(asset('images/logo-lp3i.png')) ?>">
    <link rel="stylesheet" href="<?= e(asset('vendor/bootstrap/css/bootstrap.min.css')) ?>">
    <link rel="stylesheet" href="<?= e(asset('vendor/bootstrap-icons/font/bootstrap-icons.min.css')) ?>">
    <link rel="stylesheet" href="<?= e(asset('css/app.css')) ?>">
    <link rel="stylesheet" href="<?= e(asset('css/animations.css')) ?>">
    <link rel="stylesheet" href="<?= e(asset('css/christmas.css')) ?>">
    <style>
        .app-wrapper { position: relative; z-index: 2; }
        .app-main { background: transparent; }
    </style>
</head>
<body>
<div class="app-wrapper">
    <!-- Sidebar Desktop -->
    <aside class="app-sidebar">
        <div class="sidebar-brand">
            <a href="<?= e(url('/dashboard')) ?>" class="d-block text-decoration-none">
                <?= rb_brand_logo(true, 'UP SKILLING & LMS', 36) ?>
            </a>
        </div>
        <div class="pb-4 flex-grow-1">
            <?= $renderNavLinks() ?>
        </div>
    </aside>

    <!-- Mobile Offcanvas Sidebar -->
    <div class="offcanvas offcanvas-start text-bg-dark" tabindex="-1" id="mobileSidebar" style="background:#070a5c;width:270px;">
        <div class="offcanvas-header border-bottom border-secondary py-2">
            <?= rb_brand_logo(true, '', 30) ?>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas"></button>
        </div>
        <div class="offcanvas-body p-0">
            <?= $renderNavLinks() ?>
        </div>
    </div>

    <div class="app-main">
        <!-- Topbar -->
        <header class="app-topbar d-flex align-items-center justify-content-between gap-2 flex-wrap">
            <div class="d-flex align-items-center gap-2">
                <button class="btn btn-outline-secondary btn-sm d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileSidebar">
                    <i class="bi bi-list fs-5"></i>
                </button>
                <div>
                    <h1 class="h5 mb-0 fw-bold text-dark"><?= e($title ?? 'Beranda Belajar') ?></h1>
                </div>
            </div>

            <div class="d-flex align-items-center gap-2 gap-md-3">
                <?= rb_lang_switcher(false) ?>
                <?php if ($activeAy): ?>
                    <span class="badge bg-primary-subtle text-primary-emphasis border border-primary-subtle py-2 px-3 d-none d-md-inline-flex align-items-center gap-1">
                        <i class="bi bi-mortarboard-fill"></i>
                        <span>Batch Aktif &bull; Nonformal UP SKILLING</span>
                    </span>
                <?php endif; ?>

                <div class="dropdown">
                    <button class="btn btn-light border btn-sm dropdown-toggle d-flex align-items-center gap-2" type="button" data-bs-toggle="dropdown">
                        <i class="bi bi-person-circle text-primary"></i>
                        <span class="fw-semibold d-none sm-inline d-sm-inline"><?= e($currentUser['full_name'] ?? '') ?></span>
                        <?= role_label_badge($currentUser['role_name'] ?? '') ?>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                        <li class="px-3 py-2 small text-muted border-bottom">
                            <div class="fw-semibold text-dark"><?= e($currentUser['full_name'] ?? '') ?></div>
                            <div>@<?= e($currentUser['username'] ?? '') ?></div>
                        </li>
                        <li><a class="dropdown-item" href="<?= e(url('/')) ?>"><i class="bi bi-globe2 me-2"></i>Halaman Publik Ruang Belajar</a></li>
                        <li><a class="dropdown-item" href="<?= e(url('/profile')) ?>"><i class="bi bi-shield-lock me-2"></i>Profil &amp; Ubah Password</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form method="POST" action="<?= e(url('/logout')) ?>">
                                <?= csrf_field() ?>
                                <button type="submit" class="dropdown-item text-danger"><i class="bi bi-box-arrow-right me-2"></i>Keluar</button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </header>

        <!-- Content -->
        <main class="app-content">
            <?php foreach ($flashMessages as $flash): ?>
                <div class="alert alert-<?= e($flash['type']) ?> alert-dismissible fade show shadow-sm" role="alert">
                    <?= e($flash['message']) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endforeach; ?>

            <?php if (!empty($validationErrors)): ?>
                <div class="alert alert-danger shadow-sm">
                    <div class="fw-semibold mb-1"><i class="bi bi-exclamation-triangle-fill me-1"></i>Terdapat kesalahan input:</div>
                    <ul class="mb-0 ps-3">
                        <?php foreach ($validationErrors as $err): ?>
                            <li><?= e($err) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <?= $content ?>
        </main>

        <footer class="px-4 py-3 border-top bg-white text-muted small d-flex justify-content-between flex-wrap gap-2 no-print">
            <span>&copy; <?= date('Y') ?> <strong><?= e($appConfig['author'] ?? 'Muhammad Ikhsan Habibie') ?></strong> &mdash; <?= e($appConfig['short_name']) ?> (Nonformal UP SKILLING Online Academy &amp; LMS)</span>
            <span>All Rights Reserved &bull; 3 Akademi &bull; 40 Kursus UP SKILLING &bull; Seminar &amp; Workshop &bull; Evaluasi Tugas Mandiri &rarr; Sertifikat Digital</span>
        </footer>
    </div>
</div>

<script src="<?= e(asset('vendor/bootstrap/js/bootstrap.bundle.min.js')) ?>"></script>
<script src="<?= e(asset('vendor/chartjs/chart.umd.min.js')) ?>"></script>
<script src="<?= e(asset('js/app.js')) ?>"></script>
<script src="<?= e(asset('js/animations.js')) ?>"></script>
<script src="<?= e(asset('js/christmas.js')) ?>"></script>
</body>
</html>
