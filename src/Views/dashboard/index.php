<?php
$role = $currentUser['role_name'];
$activeYear = $data['activeYear'] ?? null;
?>

<?php if ($role === 'admin_akademik'): ?>
    <?php $c = $data['counts']; $krs = $data['krsBreakdown']; ?>
    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-xl-3">
            <div class="stat-card d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-muted small fw-semibold">Peserta UP SKILLING Aktif</div>
                    <div class="fs-3 fw-bold text-dark"><?= $c['students_active'] ?></div>
                </div>
                <span class="stat-icon bg-primary-subtle text-primary"><i class="bi bi-people-fill"></i></span>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="stat-card d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-muted small fw-semibold">Tim Tutor &amp; Mentor</div>
                    <div class="fs-3 fw-bold text-dark"><?= $c['lecturers_active'] ?></div>
                </div>
                <span class="stat-icon bg-success-subtle text-success"><i class="bi bi-person-badge-fill"></i></span>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="stat-card d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-muted small fw-semibold">Kelas Live Terjadwal</div>
                    <div class="fs-3 fw-bold text-dark"><?= $c['schedules_active'] ?></div>
                </div>
                <span class="stat-icon bg-info-subtle text-info-emphasis"><i class="bi bi-calendar3-week-fill"></i></span>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="stat-card d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-muted small fw-semibold">Katalog UP SKILLING</div>
                    <div class="fs-3 fw-bold text-primary">40 Kursus</div>
                </div>
                <span class="stat-icon bg-warning-subtle text-warning-emphasis"><i class="bi bi-rocket-takeoff-fill"></i></span>
            </div>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-lg-7">
            <div class="card card-modern h-100">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span><i class="bi bi-bar-chart-fill text-primary me-2"></i>Sebaran Peserta per Jalur Akademi</span>
                    <a href="<?= e(url('/up-skilling')) ?>" target="_blank" class="btn btn-sm btn-outline-primary text-nowrap">Lihat 40 Kursus</a>
                </div>
                <div class="card-body">
                    <canvas id="chartProdiStudents" height="140"></canvas>
                </div>
            </div>
        </div>
        <div class="col-lg-5">
            <div class="card card-modern h-100">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span><i class="bi bi-calendar2-check-fill text-success me-2"></i>Aksi Cepat Akademi Nonformal</span>
                </div>
                <div class="card-body d-flex flex-column gap-2">
                    <a href="<?= e(url('/admin/events')) ?>" class="btn btn-primary d-flex justify-content-between align-items-center rounded-3 py-2 px-3">
                        <span><i class="bi bi-envelope-paper-heart me-2"></i>Kelola Pendaftar Workshop &amp; Seminar (Gmail E-Sertifikat)</span>
                        <i class="bi bi-arrow-right"></i>
                    </a>
                    <a href="<?= e(url('/elearning')) ?>" class="btn btn-outline-primary d-flex justify-content-between align-items-center rounded-3 py-2 px-3">
                        <span><i class="bi bi-laptop me-2"></i>Masuk Ruang Kelas LMS &amp; Tugas Mandiri</span>
                        <i class="bi bi-arrow-right"></i>
                    </a>
                    <a href="<?= e(url('/certificates')) ?>" class="btn btn-outline-success d-flex justify-content-between align-items-center rounded-3 py-2 px-3">
                        <span><i class="bi bi-award-fill me-2"></i>Terbitkan &amp; Cek Sertifikat Digital Peserta</span>
                        <i class="bi bi-arrow-right"></i>
                    </a>
                    <a href="<?= e(url('/trials')) ?>" class="btn btn-outline-warning text-dark d-flex justify-content-between align-items-center rounded-3 py-2 px-3">
                        <span><i class="bi bi-gift me-2"></i>Antrean Booking Free Trial (<?= (int) ($c['trials_pending'] ?? 0) ?> Pending)</span>
                        <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <?php $admTierFilter = (string) ($data['tierFilter'] ?? ''); ?>
    <div class="card card-modern mb-4">
        <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div>
                <i class="bi bi-bag-check-fill text-success me-2"></i>Pendaftaran Kursus UP SKILLING Terbaru (<?= (int) ($c['subscriptions_active'] ?? 0) ?> Aktif)
            </div>
            <div class="d-flex flex-wrap align-items-center gap-1">
                <a href="<?= e(url('/dashboard')) ?>" class="btn btn-sm rounded-pill <?= $admTierFilter === '' ? 'btn-dark' : 'btn-outline-secondary' ?>">Semua Tier</a>
                <a href="<?= e(url('/dashboard?tier=T1-SP')) ?>" class="btn btn-sm rounded-pill <?= $admTierFilter === 'T1-SP' ? 'btn-info text-dark fw-bold' : 'btn-outline-secondary' ?>">T1 Self-Paced</a>
                <a href="<?= e(url('/dashboard?tier=T2-STD')) ?>" class="btn btn-sm rounded-pill <?= $admTierFilter === 'T2-STD' ? 'btn-warning text-dark fw-bold' : 'btn-outline-secondary' ?>">T2 Standard</a>
                <a href="<?= e(url('/dashboard?tier=T3-MNT')) ?>" class="btn btn-sm rounded-pill <?= $admTierFilter === 'T3-MNT' ? 'text-white fw-bold' : 'btn-outline-secondary' ?>" style="<?= $admTierFilter === 'T3-MNT' ? 'background:#7c3aed;border-color:#7c3aed;' : '' ?>">T3 Mentoring</a>
                <a href="<?= e(url('/admin/events')) ?>" class="btn btn-sm btn-primary ms-1">
                    <i class="bi bi-calendar2-check me-1"></i>Workshop &amp; Seminar
                </a>
            </div>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                <tr><th>Penanda &amp; Kode Pesanan</th><th>Peserta</th><th>Kursus UP SKILLING &amp; Tier</th><th>Mode &amp; Bayar</th><th>Kuota &amp; Nominal</th><th>Status</th></tr>
                </thead>
                <tbody>
                <?php if (empty($data['recentSubscriptions'])): ?>
                    <tr><td colspan="6" class="text-center text-muted py-4">Belum ada transaksi pendaftaran pada filter Tier ini.</td></tr>
                <?php else: foreach ($data['recentSubscriptions'] as $sub): ?>
                    <?php
                        $cDisp = !empty($sub['upskilling_title'])
                            ? '[' . $sub['upskilling_code'] . '] ' . $sub['upskilling_title']
                            : $sub['prodi_name'];
                    ?>
                    <tr>
                        <td>
                            <?php if (!empty($sub['order_marker'])): ?>
                                <div class="mb-1"><span class="badge bg-dark font-monospace" style="font-size:0.74rem;"><?= e($sub['order_marker']) ?></span></div>
                            <?php endif; ?>
                            <code style="font-size:0.78rem;"><?= e($sub['invoice_code']) ?></code>
                        </td>
                        <td>
                            <div class="fw-semibold"><?= e($sub['student_name']) ?></div>
                            <small class="text-muted"><?= e($sub['nim']) ?><?= !empty($sub['campus_origin']) ? ' • ' . e($sub['campus_origin']) : '' ?></small>
                        </td>
                        <td>
                            <div class="fw-semibold text-dark small mb-1"><?= e($cDisp) ?></div>
                            <?= rb_tier_badge($sub['tier_code'] ?? '', $sub['selected_tier'] ?? '') ?>
                        </td>
                        <td><small><?= e($sub['learning_mode']) ?><br><span class="text-muted"><?= e($sub['payment_method']) ?></span></small></td>
                        <td>
                            <div class="fw-bold text-success">Rp <?= number_format((int) $sub['amount_paid'], 0, ',', '.') ?></div>
                            <small class="text-muted"><?= (int) ($sub['remaining_sessions'] ?? 0) ?> / <?= (int) ($sub['total_sessions'] ?? 0) ?> sesi</small>
                        </td>
                        <td><span class="badge bg-success-subtle text-success-emphasis border border-success-subtle">Aktif s.d. <?= e(format_date_id(substr((string) $sub['expires_at'], 0, 10))) ?></span></td>
                    </tr>
                <?php endforeach; endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <script>
    document.addEventListener('DOMContentLoaded', () => {
        new Chart(document.getElementById('chartProdiStudents'), {
            type: 'bar',
            data: {
                labels: <?= json_encode(array_column($data['prodiStats'], 'name')) ?>,
                datasets: [{
                    label: 'Peserta Aktif',
                    data: <?= json_encode(array_map('intval', array_column($data['prodiStats'], 'student_count'))) ?>,
                    backgroundColor: ['#2563eb', '#0891b2', '#4f46e5', '#7c3aed', '#0d9488'],
                    borderRadius: 8
                }]
            },
            options: { plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } } }
        });
    });
    </script>

<?php elseif ($role === 'kaprodi'): ?>
    <?php $c = $data['counts']; $prodi = $data['prodi']; ?>
    <div class="alert alert-primary bg-primary-subtle border-primary-subtle d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <span class="fw-bold"><i class="bi bi-building-check me-2"></i>Kepala Akademi: <?= e($prodi['name'] ?? 'UP SKILLING') ?></span>
            <span class="ms-2 badge bg-primary">Nonformal UP SKILLING</span>
        </div>
        <div class="d-flex gap-2">
            <a href="<?= e(url('/admin/events')) ?>" class="btn btn-sm btn-outline-primary">Workshop &amp; Seminar</a>
            <a href="<?= e(url('/certificates')) ?>" class="btn btn-sm btn-primary">Sertifikat Digital</a>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-xl-3">
            <div class="stat-card d-flex align-items-center justify-content-between">
                <div><div class="text-muted small fw-semibold">Peserta Akademi</div><div class="fs-3 fw-bold"><?= $c['students'] ?></div></div>
                <span class="stat-icon bg-primary-subtle text-primary"><i class="bi bi-people"></i></span>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="stat-card d-flex align-items-center justify-content-between">
                <div><div class="text-muted small fw-semibold">Tim Tutor</div><div class="fs-3 fw-bold"><?= $c['lecturers'] ?></div></div>
                <span class="stat-icon bg-success-subtle text-success"><i class="bi bi-person-badge"></i></span>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="stat-card d-flex align-items-center justify-content-between">
                <div><div class="text-muted small fw-semibold">Modul Kursus Aktif</div><div class="fs-3 fw-bold"><?= $c['courses'] ?></div></div>
                <span class="stat-icon bg-info-subtle text-info-emphasis"><i class="bi bi-journal-bookmark"></i></span>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="stat-card d-flex align-items-center justify-content-between">
                <div><div class="text-muted small fw-semibold">Evaluasi Sertifikat</div><div class="fs-5 fw-bold text-success">Aktif</div></div>
                <span class="stat-icon bg-warning-subtle text-warning-emphasis"><i class="bi bi-award-fill"></i></span>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-6">
            <div class="card card-modern h-100">
                <div class="card-header"><i class="bi bi-bar-chart me-2 text-primary"></i>Distribusi Predikat Evaluasi Peserta</div>
                <div class="card-body"><canvas id="chartKaprodiGrades" height="170"></canvas></div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="card card-modern h-100">
                <div class="card-header"><i class="bi bi-exclamation-diamond text-warning me-2"></i>Peringatan Kehadiran Sesi &lt; 75%</div>
                <div class="card-body p-0">
                    <?php if (empty($data['lowAttendance'])): ?>
                        <div class="p-4 text-center text-muted">Seluruh peserta akademi saat ini memenuhi batas minimal kehadiran (&ge; 75%).</div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-sm align-middle mb-0">
                                <thead><tr><th>ID Peserta</th><th>Nama</th><th>Kursus</th><th>Hadir</th></tr></thead>
                                <tbody>
                                <?php foreach ($data['lowAttendance'] as $la): ?>
                                    <?php $pct = round(((int)$la['attended_meetings'] / (int)$la['total_meetings']) * 100, 1); ?>
                                    <tr>
                                        <td><code><?= e($la['nim']) ?></code></td>
                                        <td><?= e($la['student_name']) ?></td>
                                        <td><?= e($la['course_code']) ?></td>
                                        <td><span class="badge bg-danger"><?= $pct ?>%</span></td>
                                    </tr>
                                <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <script>
    document.addEventListener('DOMContentLoaded', () => {
        new Chart(document.getElementById('chartKaprodiGrades'), {
            type: 'bar',
            data: {
                labels: <?= json_encode(array_column($data['gradeDist'], 'grade_letter')) ?>,
                datasets: [{
                    label: 'Jumlah Peserta',
                    data: <?= json_encode(array_map('intval', array_column($data['gradeDist'], 'total'))) ?>,
                    backgroundColor: '#4f46e5',
                    borderRadius: 6
                }]
            },
            options: { plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } } }
        });
    });
    </script>

<?php elseif ($role === 'dosen'): ?>
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="stat-card d-flex align-items-center justify-content-between">
                <div><div class="text-muted small fw-semibold">Kelas UP SKILLING Diampu</div><div class="fs-3 fw-bold"><?= count($data['classes']) ?></div></div>
                <span class="stat-icon bg-primary-subtle text-primary"><i class="bi bi-easel2"></i></span>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card d-flex align-items-center justify-content-between">
                <div><div class="text-muted small fw-semibold">Peserta Bimbingan</div><div class="fs-3 fw-bold"><?= $data['adviseeCount'] ?></div></div>
                <span class="stat-icon bg-success-subtle text-success"><i class="bi bi-person-hearts"></i></span>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card d-flex align-items-center justify-content-between">
                <div><div class="text-muted small fw-semibold">Workshop &amp; Seminar</div><div class="fs-6 fw-bold text-primary"><a href="<?= e(url('/admin/events')) ?>" class="text-decoration-none">Kelola E-Sertifikat &rarr;</a></div></div>
                <span class="stat-icon bg-warning-subtle text-warning-emphasis"><i class="bi bi-calendar2-check-fill"></i></span>
            </div>
        </div>
    </div>

    <div class="card card-modern">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span><i class="bi bi-calendar2-week text-primary me-2"></i>Jadwal Mengajar &amp; Penilaian Tugas Mandiri</span>
            <a href="<?= e(url('/certificates')) ?>" class="btn btn-sm btn-outline-success"><i class="bi bi-award me-1"></i>Sertifikat Peserta</a>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead><tr><th>Kursus / Kelas</th><th>Jadwal Live</th><th>Ruang</th><th>Peserta</th><th class="text-end">Aksi</th></tr></thead>
                <tbody>
                <?php $elSvc = new \App\Services\ElearningService(); ?>
                <?php if (empty($data['classes'])): ?>
                    <tr><td colspan="5" class="text-center text-muted py-4">Belum ada jadwal mengajar aktif.</td></tr>
                <?php else: foreach ($data['classes'] as $cls): ?>
                    <?php $elAcc = $elSvc->checkScheduleAccess($cls, $currentUser); ?>
                    <tr>
                        <td><div class="fw-semibold"><?= e($cls['course_code']) ?> - <?= e($cls['course_name']) ?></div><small class="text-muted">Batch <?= e($cls['class_name']) ?></small></td>
                        <td>
                            <a href="<?= e(url('/elearning/class/' . $cls['id'])) ?>" class="text-decoration-none d-inline-block">
                                <div class="fw-semibold text-primary"><i class="bi bi-laptop me-1"></i><?= e($cls['day_of_week']) ?>, <?= e(substr($cls['start_time'], 0, 5)) ?>-<?= e(substr($cls['end_time'], 0, 5)) ?></div>
                                <span class="badge <?= e($elAcc['badge_class']) ?>" style="font-size:0.68rem;"><?= e($elAcc['badge_text']) ?></span>
                            </a>
                        </td>
                        <td><span class="badge bg-light text-dark border"><?= e($cls['room_code']) ?></span></td>
                        <td><?= (int) $cls['approved_students'] ?> peserta</td>
                        <td class="text-end text-nowrap">
                            <a href="<?= e(url('/elearning/class/' . $cls['id'])) ?>" class="btn btn-sm btn-primary">Ruang Kelas</a>
                            <a href="<?= e(url('/attendance/class/' . $cls['id'])) ?>" class="btn btn-sm btn-outline-success">Presensi</a>
                            <a href="<?= e(url('/grades/class/' . $cls['id'])) ?>" class="btn btn-sm btn-outline-primary">Nilai</a>
                        </td>
                    </tr>
                <?php endforeach; endif; ?>
                </tbody>
            </table>
        </div>
    </div>

<?php elseif ($role === 'mahasiswa'): ?>
    <?php
        $tr = $data['transcript'];
        $sub = $data['subscription'] ?? null;
        $allSubs = $data['subscriptions'] ?? ($sub ? [$sub] : []);
        $gam = $data['gamification'] ?? null;
        $evalScore = min(100, round(((float) ($tr['ipk'] ?? 0)) * 25, 1));
        $activeClassesCount = count($data['currentSchedules'] ?? []);
    ?>
    <?php if ($sub): ?>
        <?php
            $remSes = (int) ($sub['remaining_sessions'] ?? 0);
            $totSes = max(1, (int) ($sub['total_sessions'] ?? 1));
            $sesPct = (int) min(100, round(($remSes / $totSes) * 100));
        ?>
        <div class="card border-0 shadow-sm mb-4 text-white overflow-hidden" style="background:linear-gradient(135deg,#070e33 0%,#0c1f5c 58%,#0f4c81 100%);border-radius:18px;">
            <div class="card-body p-4">
                <div class="row g-3 align-items-center">
                    <div class="col-lg-7">
                        <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                            <?= rb_tier_badge($sub['tier_code'] ?? '', $sub['selected_tier'] ?: $sub['package_tier']) ?>
                            <?php if (!empty($sub['order_marker'])): ?>
                                <span class="badge bg-dark border border-warning text-warning font-monospace rounded-pill px-3">
                                    <i class="bi bi-tag-fill me-1"></i><?= e($sub['order_marker']) ?>
                                </span>
                            <?php endif; ?>
                            <span class="badge rounded-pill px-3" style="background:rgba(255,255,255,0.16);border:1px solid rgba(255,255,255,0.32);color:#ffffff;">
                                Invoice: <?= e($sub['invoice_code']) ?>
                            </span>
                        </div>
                        <?php
                            $heroProgTitle = !empty($sub['upskilling_title'])
                                ? '[' . $sub['upskilling_code'] . '] ' . $sub['upskilling_title'] . (!empty($sub['academy_name']) ? ' — ' . $sub['academy_name'] : '')
                                : 'Program UP SKILLING — ' . $sub['prodi_name'];
                        ?>
                        <h4 class="fw-bold mb-1"><?= e($heroProgTitle) ?></h4>
                        <div class="small text-white-50 mb-3">
                            <i class="bi bi-laptop me-1"></i>Mode: <strong class="text-white"><?= e($sub['learning_mode']) ?></strong>
                            &nbsp;&bull;&nbsp;
                            <i class="bi bi-award-fill text-warning me-1"></i>Nilai Tugas Mandiri &rarr; Sertifikat Digital
                            &nbsp;&bull;&nbsp;
                            <i class="bi bi-calendar-check me-1"></i>Aktif hingga <strong class="text-warning"><?= e(format_date_id(substr((string) $sub['expires_at'], 0, 10))) ?></strong>
                        </div>
                        <div class="d-flex flex-wrap gap-2">
                            <a href="<?= e(url('/elearning')) ?>" class="btn btn-warning fw-bold text-dark rounded-pill px-4 btn-shimmer">
                                <i class="bi bi-play-circle-fill me-1"></i>Masuk Ruang Kelas Saya
                            </a>
                            <a href="<?= e(url('/beli-paket')) ?>" class="btn btn-outline-warning btn-sm rounded-pill px-3 d-inline-flex align-items-center fw-semibold">
                                <i class="bi bi-bag-plus-fill me-1"></i>Tambah Kursus / Upgrade Tier
                            </a>
                            <a href="<?= e(url('/certificates')) ?>" class="btn btn-outline-light btn-sm rounded-pill px-3 d-inline-flex align-items-center">
                                <i class="bi bi-award me-1"></i>Nilai &amp; Sertifikat Digital
                            </a>
                            <a href="<?= e(url('/reschedule')) ?>" class="btn btn-outline-light btn-sm rounded-pill px-3 d-inline-flex align-items-center">
                                <i class="bi bi-calendar2-event me-1"></i>Reschedule Sesi
                            </a>
                        </div>
                    </div>
                    <div class="col-lg-5">
                        <div class="p-3 rounded-4" style="background:rgba(255,255,255,0.12);border:1px solid rgba(255,255,255,0.2);">
                            <div class="d-flex justify-content-between align-items-baseline mb-1">
                                <span class="small fw-semibold text-white-50"><i class="bi bi-lightning-charge-fill text-warning me-1"></i>Saldo Sesi Live &amp; Mentoring</span>
                                <strong class="fs-4 <?= $remSes <= 3 ? 'text-warning' : 'text-info' ?>"><?= $remSes ?> <span class="fs-6 fw-normal text-white-50">/ <?= $totSes ?> Sesi</span></strong>
                            </div>
                            <div class="progress mb-2" style="height:9px;background:rgba(255,255,255,0.2);">
                                <div class="progress-bar rb-xp-fill <?= $remSes <= 3 ? 'bg-warning' : 'bg-info' ?>" style="width:<?= $sesPct ?>%;"></div>
                            </div>
                            <?php if ($remSes <= 3): ?>
                                <div class="d-flex justify-content-between align-items-center small">
                                    <span class="text-warning fw-bold"><i class="bi bi-exclamation-triangle-fill me-1"></i>Sisa sesi hampir habis!</span>
                                    <a href="<?= e(url('/up-skilling')) ?>" class="btn btn-warning btn-sm rounded-pill fw-bold text-dark py-0 px-2">Daftar Kursus Baru</a>
                                </div>
                            <?php else: ?>
                                <div class="small text-white-50">Selesaikan Tugas Mandiri per pertemuan untuk mencetak skor pada Sertifikat Digital Anda.</div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <?php if (!empty($allSubs)): ?>
        <!-- DAFTAR PESANAN & PENANDA PAKET AKTIF (ANTI-TERTUKAR MESKI KURSUS SAMA) -->
        <div class="card card-modern mb-4">
            <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
                <span><i class="bi bi-tags-fill text-primary me-2"></i>Daftar Pesanan &amp; Penanda Paket Saya (<?= count($allSubs) ?> Pesanan)</span>
                <a href="<?= e(url('/beli-paket')) ?>" class="btn btn-sm btn-primary rounded-pill px-3 fw-semibold">
                    <i class="bi bi-plus-circle me-1"></i>Beli Kursus / Tier Baru
                </a>
            </div>
            <div class="table-responsive">
                <table class="table table-sm table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr><th>Penanda Pesanan</th><th>Kode Invoice</th><th>Kursus UP SKILLING</th><th>Tier Layanan</th><th>Sisa Sesi</th><th>Nominal</th></tr>
                    </thead>
                    <tbody>
                    <?php foreach ($allSubs as $idxOrder => $os): ?>
                        <?php
                            $osTitle = !empty($os['upskilling_title'])
                                ? '[' . $os['upskilling_code'] . '] ' . $os['upskilling_title']
                                : 'Program UP SKILLING — ' . $os['prodi_name'];
                        ?>
                        <tr>
                            <td>
                                <span class="badge bg-dark font-monospace" style="font-size:0.74rem;"><?= e($os['order_marker'] ?: ('#ORDER-' . (int) $os['id'])) ?></span>
                                <?php if ($idxOrder === 0): ?>
                                    <span class="badge bg-success-subtle text-success ms-1" style="font-size:0.66rem;">Terbaru</span>
                                <?php endif; ?>
                            </td>
                            <td><code style="font-size:0.78rem;"><?= e($os['invoice_code']) ?></code></td>
                            <td class="fw-semibold small text-dark"><?= e($osTitle) ?></td>
                            <td><?= rb_tier_badge($os['tier_code'] ?? '', $os['selected_tier'] ?? '') ?></td>
                            <td class="small fw-semibold"><?= (int) $os['remaining_sessions'] ?> / <?= (int) $os['total_sessions'] ?> sesi</td>
                            <td class="fw-bold text-success small">Rp <?= number_format((int) $os['amount_paid'], 0, ',', '.') ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php endif; ?>

    <?php if ($gam): ?>
        <!-- GAMIFIKASI & PROGRES BELAJAR (XP, LEVEL, LENCANA ALA KODLAND!) -->
        <div class="card card-modern mb-4 border-0 shadow-sm" style="background:linear-gradient(135deg,#ffffff 0%,#f5f3ff 100%);">
            <div class="card-body p-4">
                <div class="row g-4 align-items-center">
                    <div class="col-lg-5">
                        <div class="d-flex align-items-center gap-3 mb-2">
                            <span class="d-inline-grid rounded-4 text-white fw-bold shadow-sm" style="place-items:center;width:54px;height:54px;background:<?= e($gam['level_color']) ?>;font-size:1.25rem;">
                                Lv.<?= (int) $gam['level'] ?>
                            </span>
                            <div>
                                <div class="small text-muted fw-semibold text-uppercase" style="letter-spacing:0.8px;">Pencapaian Belajar (XP)</div>
                                <div class="h5 fw-bold text-dark mb-0"><?= e($gam['level_title']) ?> &bull; <span class="text-primary"><?= number_format((int) $gam['xp']) ?> XP</span></div>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between small text-muted mb-1">
                            <span>Progres ke Level <?= (int) $gam['level'] + 1 ?></span>
                            <strong><?= (int) $gam['progress_pct'] ?>% (kurang <?= (int) $gam['xp_to_next'] ?> XP)</strong>
                        </div>
                        <div class="progress mb-2" style="height:10px;">
                            <div class="progress-bar rb-xp-fill" style="width:<?= (int) $gam['progress_pct'] ?>%;background:<?= e($gam['level_color']) ?>;"></div>
                        </div>
                        <div class="small text-muted">
                            Hadir (+50 XP) &bull; Diskusi (+75 XP) &bull; Tugas Mandiri (+120 XP) &bull; Proyek Akhir (+150 XP)
                        </div>
                    </div>
                    <div class="col-lg-7">
                        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-2">
                            <span class="small fw-bold text-dark"><i class="bi bi-stars text-warning me-1"></i>Lencana Prestasi Peserta</span>
                            <div class="d-flex gap-2">
                                <a href="<?= e(url('/portfolio')) ?>" class="btn btn-sm btn-outline-primary rounded-pill py-0 px-3">Portofolio (<?= (int) $gam['counts']['portfolios'] ?>)</a>
                                <a href="<?= e(url('/certificates')) ?>" class="btn btn-sm btn-outline-success rounded-pill py-0 px-3">Sertifikat Digital</a>
                            </div>
                        </div>
                        <div class="d-flex flex-wrap gap-2">
                            <?php foreach ($gam['badges'] as $bd): ?>
                                <?php $unlocked = !empty($bd['unlocked']); ?>
                                <div class="rb-badge-chip px-3 py-2 rounded-3 border d-inline-flex align-items-center gap-2 <?= $unlocked ? 'bg-white border-' . e($bd['color']) : 'bg-light text-muted opacity-50' ?>" title="<?= e($bd['desc']) ?>">
                                    <i class="bi <?= e($bd['icon']) ?> <?= $unlocked ? 'text-' . ($bd['color'] === 'warning' ? 'warning-emphasis' : $bd['color']) : 'text-secondary' ?>"></i>
                                    <span class="small fw-bold"><?= e($bd['name']) ?></span>
                                    <?php if ($unlocked): ?><i class="bi bi-check-circle-fill text-success" style="font-size:0.75rem;"></i><?php endif; ?>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <!-- KPI NONFORMAL UP SKILLING (TANPA KRS / KHS / IPK FORMAL) -->
    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-xl-3">
            <div class="stat-card d-flex align-items-center justify-content-between">
                <div><div class="text-muted small fw-semibold">Rata-rata Skor Kompetensi</div><div class="fs-3 fw-bold text-primary"><?= number_format($evalScore, 1) ?><span class="fs-6 text-muted">/100</span></div></div>
                <span class="stat-icon bg-primary-subtle text-primary"><i class="bi bi-trophy-fill"></i></span>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="stat-card d-flex align-items-center justify-content-between">
                <div><div class="text-muted small fw-semibold">Kelas UP SKILLING Aktif</div><div class="fs-3 fw-bold"><?= $activeClassesCount ?> Kelas</div></div>
                <span class="stat-icon bg-success-subtle text-success"><i class="bi bi-laptop"></i></span>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="stat-card d-flex align-items-center justify-content-between">
                <div><div class="text-muted small fw-semibold">Kehadiran Sesi Belajar</div><div class="fs-3 fw-bold"><?= $data['attendancePercent'] ?>%</div></div>
                <span class="stat-icon bg-info-subtle text-info-emphasis"><i class="bi bi-clipboard2-pulse"></i></span>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="stat-card d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-muted small fw-semibold">Sertifikat Digital PDF</div>
                    <div class="fs-5 fw-bold text-success"><?= $activeClassesCount ?> Program</div>
                    <a href="<?= e(url('/certificates')) ?>" class="small fw-semibold text-decoration-none">Lihat &amp; Unduh &rarr;</a>
                </div>
                <span class="stat-icon bg-warning-subtle text-warning-emphasis"><i class="bi bi-award-fill"></i></span>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-5">
            <div class="card card-modern h-100">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span><i class="bi bi-graph-up-arrow text-primary me-2"></i>Progres Evaluasi Tugas Mandiri</span>
                    <a href="<?= e(url('/certificates')) ?>" class="btn btn-sm btn-outline-success">Sertifikat Digital</a>
                </div>
                <div class="card-body">
                    <p class="small text-muted mb-3">
                        Sistem penilaian Ruang Belajar berbasis <strong>Tugas Mandiri per pertemuan</strong>. Setelah program selesai, seluruh skor dirangkum otomatis ke dalam <strong>Sertifikat Kompetensi Digital</strong>.
                    </p>
                    <canvas id="chartStudentScore" height="160"></canvas>
                </div>
            </div>
        </div>
        <div class="col-lg-7">
            <div class="card card-modern h-100">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span><i class="bi bi-calendar-week text-primary me-2"></i>Ruang Kelas Saya (Mentor: <?= e($data['advisor']['advisor_name'] ?? 'Tim Tutor') ?>)</span>
                    <a href="<?= e(url('/elearning')) ?>" class="btn btn-sm btn-primary">Buka Semua Kelas</a>
                </div>
                <div class="table-responsive">
                    <table class="table table-sm align-middle mb-0">
                        <thead><tr><th>Program / Modul</th><th>Jadwal Live &amp; Akses Kelas</th><th>Ruang</th></tr></thead>
                        <tbody>
                        <?php $elSvcMhs = new \App\Services\ElearningService(); ?>
                        <?php if (empty($data['currentSchedules'])): ?>
                            <tr><td colspan="3" class="text-center text-muted py-4">Belum ada kelas aktif. <a href="<?= e(url('/up-skilling')) ?>">Jelajahi 40 Kursus UP SKILLING</a>.</td></tr>
                        <?php else: foreach ($data['currentSchedules'] as $cs): ?>
                            <?php $csAcc = $elSvcMhs->checkScheduleAccess($cs, $currentUser); ?>
                            <tr>
                                <td><div class="fw-semibold"><?= e($cs['course_code']) ?> - <?= e($cs['course_name']) ?></div><small class="text-muted"><?= e($cs['lecturer_name']) ?></small></td>
                                <td>
                                    <a href="<?= e(url('/elearning/class/' . $cs['class_schedule_id'])) ?>" class="text-decoration-none d-inline-block p-1 px-2 rounded border <?= $csAcc['allowed'] ? 'border-primary-subtle bg-primary-subtle' : 'border-secondary-subtle bg-light' ?>">
                                        <div class="fw-semibold text-dark small"><i class="bi bi-<?= $csAcc['allowed'] ? 'play-circle-fill text-primary' : 'lock-fill text-secondary' ?> me-1"></i><?= e($cs['day_of_week']) ?>, <?= e(substr($cs['start_time'], 0, 5)) ?>-<?= e(substr($cs['end_time'], 0, 5)) ?></div>
                                        <span class="badge <?= e($csAcc['badge_class']) ?>" style="font-size:0.66rem;"><?= e($csAcc['badge_text']) ?></span>
                                    </a>
                                </td>
                                <td><span class="badge bg-light text-dark border"><?= e($cs['room_code']) ?></span></td>
                            </tr>
                        <?php endforeach; endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script>
    document.addEventListener('DOMContentLoaded', () => {
        const labels = <?= json_encode(array_column($tr['semester_history'], 'code')) ?>;
        const scores = <?= json_encode(array_map(static fn ($row) => round(((float) ($row['ips'] ?? 0)) * 25, 1), $tr['semester_history'])) ?>;
        new Chart(document.getElementById('chartStudentScore'), {
            type: 'line',
            data: {
                labels: labels.length ? labels : ['Batch 1'],
                datasets: [{
                    label: 'Skor Evaluasi (0-100)',
                    data: scores.length ? scores : [<?= $evalScore ?: 85 ?>],
                    borderColor: '#2563eb',
                    backgroundColor: 'rgba(37, 99, 235, 0.14)',
                    fill: true,
                    tension: 0.35,
                    pointRadius: 5
                }]
            },
            options: { scales: { y: { min: 0, max: 100 } } }
        });
    });
    </script>
<?php endif; ?>
