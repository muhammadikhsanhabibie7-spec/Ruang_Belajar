<?php
$cardGradients = [
    'linear-gradient(125deg, #84cc16 0%, #22c55e 42%, #0ea5e9 100%)',
    'linear-gradient(125deg, #3b82f6 0%, #6366f1 52%, #a855f7 100%)',
    'linear-gradient(125deg, #06b6d4 0%, #0284c7 52%, #1d4ed8 100%)',
    'linear-gradient(125deg, #f59e0b 0%, #ea580c 52%, #e11d48 100%)',
];
?>
<style>
    .kd-index-hero {
        background: linear-gradient(120deg, #0c1f5c 0%, #1d4ed8 55%, #0ea5e9 100%);
        color: #fff;
        border-radius: 22px;
        padding: 24px 28px;
        position: relative;
        overflow: hidden;
        box-shadow: 0 14px 34px rgba(12, 31, 92, 0.16);
    }
    .kd-index-hero::after {
        content: "";
        position: absolute;
        right: -40px;
        top: -50px;
        width: 240px;
        height: 240px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(163, 230, 53, 0.35), transparent 68%);
        pointer-events: none;
    }
    .kd-course-card {
        border: 1px solid #e2e8f0;
        border-radius: 22px;
        background: #fff;
        overflow: hidden;
        box-shadow: 0 10px 28px rgba(15, 23, 42, 0.06);
        transition: transform 0.22s ease, box-shadow 0.22s ease;
    }
    .kd-course-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 18px 36px rgba(37, 99, 235, 0.14);
    }
    .kd-course-banner {
        padding: 20px 22px;
        color: #fff;
        position: relative;
        overflow: hidden;
    }
    .kd-course-banner::before {
        content: "";
        position: absolute;
        right: -24px;
        bottom: -24px;
        width: 130px;
        height: 130px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.18);
    }
    .kd-pill-live {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 4px 12px;
        border-radius: 999px;
        background: rgba(255, 255, 255, 0.92);
        color: #0f172a;
        font-size: 0.74rem;
        font-weight: 800;
    }
    .kd-pill-live .dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: #22c55e;
        box-shadow: 0 0 0 3px rgba(34, 197, 94, 0.28);
    }
    .kd-crystal-chip {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 5px 12px;
        border-radius: 999px;
        background: #eef2ff;
        color: #4338ca;
        font-weight: 800;
        font-size: 0.78rem;
        border: 1px solid #c7d2fe;
    }
</style>

<div class="kd-index-hero mb-4 d-flex justify-content-between align-items-center flex-wrap gap-3">
    <div style="position:relative;z-index:2;">
        <span class="badge bg-warning text-dark rounded-pill px-3 mb-2 fw-bold">
            <i class="bi bi-stars me-1"></i>RUANG KELAS INTERAKTIF ALA KODLAND
        </span>
        <h2 class="h4 fw-bold mb-1">Ruang Kelas UP SKILLING Saya</h2>
        <p class="small text-white-50 mb-0">
            Pilih kelas di bawah ini untuk membuka Modul Interaktif, Rekaman Pelajaran, Materi Praktik, serta <strong>Tugas Mandiri</strong> yang skornya langsung masuk ke <strong>Sertifikat Digital</strong> Anda.
        </p>
    </div>
    <div class="d-flex align-items-center gap-2 flex-wrap" style="position:relative;z-index:2;">
        <span class="badge bg-white text-dark py-2 px-3 rounded-pill shadow-sm">
            <i class="bi bi-clock-fill text-primary me-1"></i><?= e($todayName) ?>, <?= e($nowTime) ?> WIB
        </span>
        <a href="<?= e(url('/certificates')) ?>" class="btn btn-warning btn-sm rounded-pill fw-bold text-dark px-3">
            <i class="bi bi-award-fill me-1"></i>Nilai &amp; Sertifikat Digital
        </a>
    </div>
</div>

<?php if (empty($classes)): ?>
    <div class="card card-modern rounded-4">
        <div class="card-body text-center py-5 text-muted">
            <i class="bi bi-journal-x fs-1 d-block mb-2 text-primary"></i>
            <div class="fw-bold text-dark mb-1">Belum ada kelas aktif saat ini</div>
            <p class="small mb-3">Jelajahi 40 program kursus UP SKILLING untuk mulai belajar &amp; meraih Sertifikat Digital.</p>
            <a href="<?= e(url('/up-skilling')) ?>" class="btn btn-primary rounded-pill px-4 fw-bold">
                <i class="bi bi-rocket-takeoff me-1"></i>Lihat Katalog UP SKILLING
            </a>
        </div>
    </div>
<?php else: ?>
    <div class="row g-4">
        <?php foreach ($classes as $idx => $cls): ?>
            <?php
                $acc = $cls['access'];
                $grad = $cardGradients[$idx % count($cardGradients)];
                $asgTotal = max(1, (int) $cls['assignment_count']);
                $doneTasks = (int) ($cls['completed_tasks'] ?? 0);
                $pct = min(100, (int) round(($doneTasks / $asgTotal) * 100));
            ?>
            <div class="col-lg-6">
                <div class="kd-course-card h-100 d-flex flex-column">
                    <div class="kd-course-banner" style="background:<?= $grad ?>;">
                        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-2 position-relative">
                            <span class="kd-pill-live">
                                <span class="dot"></span>Sedang berlangsung
                            </span>
                            <span class="badge rounded-pill px-3 py-1" style="background:rgba(15,23,42,0.28);backdrop-filter:blur(4px);color:#fff;">
                                <?= e($cls['course_code']) ?> &bull; Batch <?= e($cls['class_name']) ?>
                            </span>
                        </div>
                        <h3 class="h5 fw-bold mb-1 position-relative"><?= e($cls['course_name']) ?></h3>
                        <div class="small position-relative" style="color:rgba(255,255,255,0.9);">
                            <i class="bi bi-person-badge-fill me-1"></i>Tutor: <strong><?= e($cls['lecturer_name']) ?></strong>
                            &nbsp;&bull;&nbsp;
                            <i class="bi bi-door-open-fill me-1"></i><?= e($cls['room_code']) ?>
                        </div>
                    </div>

                    <div class="p-4 d-flex flex-column justify-content-between gap-3 flex-grow-1">
                        <div>
                            <a href="<?= e(url('/elearning/class/' . $cls['id'])) ?>"
                               class="text-decoration-none d-flex align-items-center justify-content-between p-3 rounded-4 border <?= $acc['allowed'] ? 'border-primary-subtle bg-primary-subtle bg-opacity-50' : 'border-secondary-subtle bg-light' ?>">
                                <div>
                                    <div class="fw-bold text-dark">
                                        <i class="bi bi-<?= $acc['allowed'] ? 'camera-video-fill text-primary' : 'lock-fill text-secondary' ?> me-2"></i><?= e($acc['schedule_label']) ?>
                                    </div>
                                    <div class="small text-muted">
                                        <?= $acc['allowed'] ? 'Klik untuk masuk Ruang Kelas Interaktif &amp; Modul' : 'Terbuka otomatis saat sesi kelas berlangsung' ?>
                                    </div>
                                </div>
                                <span class="badge <?= e($acc['badge_class']) ?> rounded-pill py-2 px-3"><?= e($acc['badge_text']) ?></span>
                            </a>

                            <div class="mt-3">
                                <div class="d-flex justify-content-between align-items-center small mb-1">
                                    <span class="text-muted fw-semibold">Progres Tugas Mandiri</span>
                                    <span class="fw-bold text-primary"><?= $doneTasks ?> / <?= (int) $cls['assignment_count'] ?> Tugas</span>
                                </div>
                                <div class="progress rounded-pill" style="height:8px;background:#eef2ff;">
                                    <div class="progress-bar rounded-pill" style="width:<?= $pct ?>%;background:linear-gradient(90deg,#84cc16,#2563eb);"></div>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 pt-3 border-top">
                            <div class="d-flex align-items-center flex-wrap gap-2 small">
                                <span class="badge bg-light text-dark border rounded-pill px-2 py-1">
                                    <i class="bi bi-play-circle-fill text-primary me-1"></i><?= (int) $cls['material_count'] ?> Materi/Video
                                </span>
                                <span class="badge bg-light text-dark border rounded-pill px-2 py-1">
                                    <i class="bi bi-journal-check text-danger me-1"></i><?= (int) $cls['assignment_count'] ?> Tugas Mandiri
                                </span>
                                <?php if ($cls['task_avg_score'] !== null): ?>
                                    <span class="kd-crystal-chip">
                                        <i class="bi bi-gem"></i><?= number_format((float) $cls['task_avg_score'], 1) ?> / 100
                                    </span>
                                <?php endif; ?>
                            </div>
                            <a href="<?= e(url('/elearning/class/' . $cls['id'])) ?>" class="btn btn-primary btn-sm rounded-pill fw-bold px-3">
                                <?= $acc['allowed'] ? 'Masuk Kelas' : 'Cek Jadwal' ?> <i class="bi bi-arrow-right ms-1"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
