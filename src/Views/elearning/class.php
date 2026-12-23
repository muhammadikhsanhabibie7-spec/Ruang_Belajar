<?php
$sid = (int) $schedule['id'];
$role = (string) ($currentUser['role_name'] ?? '');
$openAnytime = (int) ($schedule['elearning_open_anytime'] ?? 1) === 1;
$extIcon = static function (?string $ext): array {
    return match (strtolower((string) $ext)) {
        'pdf' => ['bi-file-earmark-pdf-fill text-danger', 'PDF'],
        'doc', 'docx' => ['bi-file-earmark-word-fill text-primary', 'WORD'],
        'xls', 'xlsx' => ['bi-file-earmark-excel-fill text-success', 'EXCEL'],
        'ppt', 'pptx' => ['bi-file-earmark-ppt-fill text-warning', 'PPT'],
        default => ['bi-file-earmark-zip-fill text-secondary', strtoupper((string) $ext ?: 'FILE')],
    };
};

$mStats = $meetingStats ?? [];
$prog = $courseProgress ?? [
    'total_meetings' => 12,
    'completed_meetings' => 0,
    'earned_crystals' => 0,
    'max_crystals' => 100,
    'avg_task_score' => null,
    'group_rank' => 1,
    'group_total' => 1,
];
$curStat = $mStats[$meeting] ?? [
    'recording_count' => 0,
    'material_count' => count($materials),
    'assignment_count' => count($assignments),
    'my_submitted' => 0,
    'my_avg_score' => null,
];
?>
<style>
    /* =====================================================================
       KODLAND AT-CLASS INSPIRED CLASSROOM UI (Kids Coding & UP SKILLING)
       ===================================================================== */
    .kd-hero {
        position: relative;
        border-radius: 26px;
        padding: 26px 28px;
        background: linear-gradient(120deg, #a3e635 0%, #4ade80 28%, #38bdf8 70%, #2563eb 100%);
        color: #0f172a;
        overflow: hidden;
        box-shadow: 0 18px 40px rgba(37, 99, 235, 0.18);
    }
    .kd-hero::before {
        content: "";
        position: absolute;
        right: -60px;
        top: -70px;
        width: 300px;
        height: 300px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(255, 255, 255, 0.42), transparent 70%);
        pointer-events: none;
    }
    .kd-hero::after {
        content: "";
        position: absolute;
        left: 34%;
        bottom: -95px;
        width: 340px;
        height: 180px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.22);
        pointer-events: none;
    }
    .kd-hero-inner { position: relative; z-index: 2; }
    .kd-status-pill {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 6px 14px;
        border-radius: 999px;
        background: rgba(255, 255, 255, 0.94);
        color: #0f172a;
        font-size: 0.78rem;
        font-weight: 800;
        box-shadow: 0 4px 12px rgba(15, 23, 42, 0.08);
    }
    .kd-status-pill .live-dot {
        width: 9px;
        height: 9px;
        border-radius: 50%;
        background: #22c55e;
        box-shadow: 0 0 0 3px rgba(34, 197, 94, 0.3);
    }
    .kd-rank-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 14px;
        border-radius: 999px;
        background: #fef08a;
        color: #713f12;
        font-size: 0.78rem;
        font-weight: 800;
        box-shadow: 0 4px 12px rgba(15, 23, 42, 0.08);
    }
    .kd-crystal-banner-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 14px;
        border-radius: 999px;
        background: rgba(15, 23, 42, 0.86);
        color: #fff;
        font-size: 0.78rem;
        font-weight: 800;
    }
    .kd-crystal-banner-pill i { color: #38bdf8; }

    /* Horizontal Scrollable Module Strip (Kodland Signature) */
    .kd-module-strip-wrap {
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 22px;
        padding: 16px 18px;
        box-shadow: 0 10px 26px rgba(15, 23, 42, 0.05);
    }
    .kd-module-strip {
        display: flex;
        gap: 10px;
        overflow-x: auto;
        padding: 4px 2px 8px;
        scrollbar-width: thin;
        scrollbar-color: #cbd5e1 transparent;
    }
    .kd-mod-pill {
        flex: 0 0 auto;
        min-width: 122px;
        padding: 11px 14px;
        border-radius: 16px;
        text-decoration: none;
        display: flex;
        flex-direction: column;
        gap: 4px;
        border: 1.5px solid #e2e8f0;
        background: #ffffff;
        color: #334155;
        transition: all 0.18s ease;
    }
    .kd-mod-pill:hover {
        transform: translateY(-2px);
        border-color: #93c5fd;
        color: #1d4ed8;
    }
    .kd-mod-pill.is-active {
        background: linear-gradient(135deg, #2563eb 0%, #3b82f6 100%);
        border-color: #2563eb;
        color: #ffffff;
        box-shadow: 0 10px 22px rgba(37, 99, 235, 0.3);
    }
    .kd-mod-pill.is-completed {
        background: #ebf3ff;
        border-color: #bfdbfe;
        color: #1e40af;
    }
    .kd-mod-pill.is-locked {
        background: #f1f5f9;
        border-color: #e2e8f0;
        color: #64748b;
    }
    .kd-mod-check {
        width: 20px;
        height: 20px;
        border-radius: 50%;
        display: inline-grid;
        place-items: center;
        font-size: 0.7rem;
    }
    .kd-mod-check.done { background: #84cc16; color: #fff; }
    .kd-mod-check.active { background: rgba(255,255,255,0.22); color: #fff; }
    .kd-mod-check.open { background: #dbeafe; color: #2563eb; }
    .kd-mod-check.lock { background: #e2e8f0; color: #64748b; }

    /* Kodland Lesson Accordion Card */
    .kd-lesson-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 24px;
        box-shadow: 0 14px 36px rgba(15, 23, 42, 0.06);
        overflow: hidden;
    }
    .kd-lesson-header {
        padding: 20px 24px;
        background: #ffffff;
        border-bottom: 1px solid #f1f5f9;
    }
    .kd-num-circle {
        width: 44px;
        height: 44px;
        border-radius: 14px;
        background: linear-gradient(135deg, #2563eb, #38bdf8);
        color: #fff;
        font-weight: 800;
        display: inline-grid;
        place-items: center;
        flex-shrink: 0;
        font-size: 1rem;
        box-shadow: 0 6px 14px rgba(37, 99, 235, 0.24);
    }
    .kd-meta-chip {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 5px 12px;
        border-radius: 999px;
        font-size: 0.78rem;
        font-weight: 700;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        color: #334155;
    }
    .kd-crystal-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 14px;
        border-radius: 999px;
        background: linear-gradient(135deg, #eef2ff, #e0e7ff);
        border: 1.5px solid #a5b4fc;
        color: #3730a3;
        font-size: 0.82rem;
        font-weight: 800;
    }

    /* Kodland Pink Homework Container (#FFF0F6) */
    .kd-homework-box {
        background: #fff0f6;
        border: 1.5px solid #fbcfe8;
        border-radius: 20px;
        padding: 20px 22px;
    }
    .kd-homework-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 5px 13px;
        border-radius: 999px;
        background: #ec4899;
        color: #fff;
        font-size: 0.74rem;
        font-weight: 800;
        letter-spacing: 0.3px;
    }

    /* Kodland Soft-Gray In-Class Materials Container (#F6F7F9) */
    .kd-inclass-box {
        background: #f6f7f9;
        border: 1.5px solid #e5e7eb;
        border-radius: 20px;
        padding: 20px 22px;
    }
    .kd-inclass-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 5px 13px;
        border-radius: 999px;
        background: #2563eb;
        color: #fff;
        font-size: 0.74rem;
        font-weight: 800;
        letter-spacing: 0.3px;
    }

    /* Compact other lessons accordion list */
    .kd-other-lesson {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 14px 18px;
        border-radius: 16px;
        background: #fff;
        border: 1px solid #e2e8f0;
        text-decoration: none;
        color: #0f172a;
        transition: all 0.18s ease;
    }
    .kd-other-lesson:hover {
        border-color: #93c5fd;
        background: #f8fbff;
        transform: translateX(3px);
    }
</style>

<!-- TOP ACTION BAR -->
<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
    <div class="d-flex gap-2 align-items-center flex-wrap">
        <a href="<?= e(url('/elearning')) ?>" class="btn btn-sm btn-light border rounded-pill px-3 fw-semibold">
            <i class="bi bi-arrow-left me-1"></i>Semua Ruang Kelas
        </a>
        <a href="<?= e(url('/certificates')) ?>" class="btn btn-sm btn-outline-success rounded-pill px-3 fw-semibold">
            <i class="bi bi-award-fill me-1"></i>Lihat Sertifikat Digital
        </a>
    </div>
    <?php if ($canManage): ?>
        <form method="POST" action="<?= e(url("/elearning/class/{$sid}/toggle-access")) ?>" class="d-inline">
            <?= csrf_field() ?>
            <input type="hidden" name="meeting_number" value="<?= $meeting ?>">
            <button type="submit" class="btn btn-sm rounded-pill px-3 <?= $openAnytime ? 'btn-outline-warning text-dark' : 'btn-success' ?>">
                <i class="bi bi-<?= $openAnytime ? 'lock' : 'unlock' ?> me-1"></i>
                <?= $openAnytime ? 'Aktifkan Kunci Sesuai Jam Jadwal' : 'Buka Akses Fleksibel Peserta' ?>
            </button>
        </form>
    <?php endif; ?>
</div>

<!-- 1. KODLAND-STYLE COURSE HERO BANNER (Lime-Green to Sky-Blue Wave) -->
<div class="kd-hero mb-4">
    <div class="kd-hero-inner">
        <div class="d-flex justify-content-between align-items-start flex-wrap gap-3">
            <div>
                <div class="d-flex align-items-center flex-wrap gap-2 mb-2">
                    <span class="kd-status-pill">
                        <span class="live-dot"></span>Sedang berlangsung
                    </span>
                    <span class="kd-rank-pill">
                        <i class="bi bi-trophy-fill"></i>Peringkat <?= (int) $prog['group_rank'] ?> di grup
                    </span>
                    <span class="kd-crystal-banner-pill">
                        <i class="bi bi-gem"></i><?= (int) $prog['earned_crystals'] ?> Poin Tugas Mandiri
                    </span>
                    <span class="badge rounded-pill px-3 py-2" style="background:rgba(15,23,42,0.16);color:#0f172a;font-weight:800;">
                        <?= e($schedule['course_code']) ?> &bull; Batch <?= e($schedule['class_name']) ?>
                    </span>
                </div>

                <h2 class="h3 fw-bold mb-1" style="color:#071333;"><?= e($schedule['course_name']) ?></h2>
                <div class="small fw-semibold" style="color:#0f294a;">
                    <i class="bi bi-person-badge-fill me-1"></i>Tutor: <?= e($schedule['lecturer_name']) ?>
                    &nbsp;&bull;&nbsp;
                    <i class="bi bi-calendar-event-fill me-1"></i><?= e($access['schedule_label']) ?>
                    &nbsp;&bull;&nbsp;
                    <i class="bi bi-door-open-fill me-1"></i><?= e($schedule['room_code']) ?>
                </div>
            </div>

            <div class="d-flex flex-column align-items-md-end gap-2">
                <div class="d-flex flex-wrap gap-2">
                    <a href="#tugas" class="btn btn-sm btn-dark rounded-pill px-3 fw-bold">
                        <i class="bi bi-heart-fill text-danger me-1"></i>Tugas Mandiri (<?= count($assignments) ?>)
                    </a>
                    <a href="#materi" class="btn btn-sm btn-light rounded-pill px-3 fw-bold">
                        <i class="bi bi-folder2-open text-primary me-1"></i>Materi Kelas (<?= count($materials) ?>)
                    </a>
                    <a href="#diskusi" class="btn btn-sm btn-light rounded-pill px-3 fw-bold">
                        <i class="bi bi-chat-dots-fill text-success me-1"></i>Diskusi (<?= count($discussions) ?>)
                    </a>
                </div>
                <?php if ($prog['avg_task_score'] !== null): ?>
                    <div class="small fw-bold px-3 py-1 rounded-pill" style="background:rgba(255,255,255,0.82);color:#0f172a;">
                        <i class="bi bi-award-fill text-warning me-1"></i>Skor Masuk Sertifikat: <span class="text-primary"><?= number_format((float) $prog['avg_task_score'], 1) ?> / 100</span>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- 2. HORIZONTAL SCROLLABLE MODULE STRIP (Kodland Modul 1..N) -->
<div class="kd-module-strip-wrap mb-4">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-2">
        <div class="fw-bold text-dark small">
            <i class="bi bi-collection-play-fill text-primary me-1"></i>Pilih Modul Pembelajaran (1 &ndash; <?= (int) $prog['total_meetings'] ?>)
        </div>
        <div class="d-flex align-items-center gap-3 small text-muted">
            <span><span class="badge rounded-pill" style="background:#2563eb;">&nbsp;</span> Aktif</span>
            <span><span class="badge rounded-pill" style="background:#84cc16;">&nbsp;</span> Selesai</span>
            <span><span class="badge rounded-pill bg-secondary-subtle text-secondary"><i class="bi bi-lock-fill"></i></span> Mendatang</span>
        </div>
    </div>
    <div class="kd-module-strip">
        <?php for ($p = 1; $p <= (int) $prog['total_meetings']; $p++): ?>
            <?php
                $st = $mStats[$p] ?? ['has_content' => false, 'is_completed' => false, 'my_avg_score' => null, 'assignment_count' => 0];
                $isActive = ($p === $meeting);
                $isDone = !$isActive && !empty($st['is_completed']);
                $isLocked = !$isActive && !$isDone && empty($st['has_content']);
                $pillCls = $isActive ? 'is-active' : ($isDone ? 'is-completed' : ($isLocked ? 'is-locked' : ''));
            ?>
            <a href="<?= e(url("/elearning/class/{$sid}?meeting={$p}")) ?>" class="kd-mod-pill <?= $pillCls ?>">
                <div class="d-flex justify-content-between align-items-center">
                    <span class="fw-bold" style="font-size:0.86rem;">Modul <?= $p ?></span>
                    <?php if ($isActive): ?>
                        <span class="kd-mod-check active"><i class="bi bi-play-fill"></i></span>
                    <?php elseif ($isDone): ?>
                        <span class="kd-mod-check done"><i class="bi bi-check-lg"></i></span>
                    <?php elseif ($isLocked): ?>
                        <span class="kd-mod-check lock"><i class="bi bi-lock-fill"></i></span>
                    <?php else: ?>
                        <span class="kd-mod-check open"><i class="bi bi-circle-fill" style="font-size:0.45rem;"></i></span>
                    <?php endif; ?>
                </div>
                <div style="font-size:0.72rem;opacity:<?= $isActive ? '0.9' : '0.78' ?>;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;max-width:115px;">
                    <?php if ($st['my_avg_score'] !== null): ?>
                        &#9670; <?= number_format((float) $st['my_avg_score'], 0) ?>/100
                    <?php elseif (!empty($st['has_content'])): ?>
                        <?= (int) ($st['assignment_count'] ?? 0) ?> Tugas Mandiri
                    <?php else: ?>
                        Belum rilis
                    <?php endif; ?>
                </div>
            </a>
        <?php endfor; ?>
    </div>
</div>

<!-- 3. ACTIVE LESSON ACCORDION CARD (Kodland At-Class Layout) -->
<div class="kd-lesson-card mb-4">
    <!-- Accordion Card Header -->
    <div class="kd-lesson-header">
        <div class="d-flex justify-content-between align-items-start flex-wrap gap-3">
            <div class="d-flex align-items-start gap-3">
                <div class="kd-num-circle">M<?= $meeting ?></div>
                <div>
                    <div class="small fw-bold text-primary text-uppercase" style="letter-spacing:0.6px;">
                        Modul <?= $meeting ?> &bull; Pertemuan Pembelajaran
                    </div>
                    <h3 class="h5 fw-bold text-dark mb-2"><?= e($session['topic_title']) ?></h3>
                    <div class="d-flex flex-wrap gap-2">
                        <span class="kd-meta-chip">
                            <i class="bi bi-camera-reels-fill text-primary"></i>
                            <?= (int) ($curStat['recording_count'] ?? 0) ?> Rekaman / Video
                        </span>
                        <span class="kd-meta-chip">
                            <i class="bi bi-journal-check text-danger"></i>
                            Tugas Mandiri: <?= (int) ($curStat['my_submitted'] ?? 0) ?> / <?= count($assignments) ?> Selesai
                        </span>
                        <span class="kd-crystal-pill" title="Skor Tugas Mandiri pertemuan ini otomatis masuk ke Sertifikat Digital">
                            <i class="bi bi-gem text-primary"></i>
                            <?= $curStat['my_avg_score'] !== null ? number_format((float) $curStat['my_avg_score'], 0) . ' / 100' : 'Skor: 0 / 100' ?>
                        </span>
                    </div>
                </div>
            </div>

            <div class="d-flex flex-wrap gap-2">
                <?php if ($role === 'mahasiswa'): ?>
                    <a href="<?= e(url('/reschedule?schedule_id=' . $sid . '&meeting=' . $meeting)) ?>" class="btn btn-sm btn-outline-warning text-dark rounded-pill px-3 fw-semibold">
                        <i class="bi bi-calendar2-event me-1"></i>Reschedule Sesi
                    </a>
                <?php endif; ?>
                <?php if ($canManage): ?>
                    <button class="btn btn-sm btn-outline-primary rounded-pill px-3 fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#editTopicBox">
                        <i class="bi bi-pencil-square me-1"></i>Edit Topik, Live &amp; Rekaman
                    </button>
                <?php endif; ?>
            </div>
        </div>

        <p class="mt-3 mb-0 text-secondary small"><?= nl2br(e($session['description'] ?? '')) ?></p>

        <?php if ($canManage): ?>
            <div class="collapse mt-3 pt-3 border-top" id="editTopicBox">
                <form method="POST" action="<?= e(url("/elearning/class/{$sid}/session")) ?>" class="row g-2">
                    <?= csrf_field() ?>
                    <input type="hidden" name="meeting_number" value="<?= $meeting ?>">
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Judul Topik Modul <?= $meeting ?></label>
                        <input type="text" name="topic_title" class="form-control form-control-sm" value="<?= e($session['topic_title']) ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Deskripsi / Instruksi Pertemuan</label>
                        <input type="text" name="description" class="form-control form-control-sm" value="<?= e($session['description'] ?? '') ?>">
                    </div>
                    <div class="col-md-5">
                        <label class="form-label small fw-semibold"><i class="bi bi-camera-video text-primary me-1"></i>Link Live Webinar (Zoom / Google Meet)</label>
                        <input type="url" name="live_meeting_url" class="form-control form-control-sm" value="<?= e($session['live_meeting_url'] ?? '') ?>" placeholder="https://meet.google.com/... atau https://zoom.us/j/...">
                    </div>
                    <div class="col-md-5">
                        <label class="form-label small fw-semibold"><i class="bi bi-play-circle text-success me-1"></i>Link Rekaman Pelajaran (YouTube / Video Replay)</label>
                        <input type="url" name="recording_url" class="form-control form-control-sm" value="<?= e($session['recording_url'] ?? '') ?>" placeholder="https://youtu.be/... atau link rekaman video">
                    </div>
                    <div class="col-md-2 d-flex align-items-end">
                        <button type="submit" class="btn btn-sm btn-primary w-100"><i class="bi bi-save me-1"></i>Simpan</button>
                    </div>
                </form>
            </div>
        <?php endif; ?>
    </div>

    <!-- Accordion Card Body -->
    <div class="p-4 d-flex flex-column gap-4">

        <!-- A. LIVE WEBINAR & REKAMAN PELAJARAN -->
        <div class="row g-3">
            <div class="col-md-6">
                <div class="p-3 rounded-4 border h-100 d-flex flex-column justify-content-between" style="background:linear-gradient(135deg,#eff6ff 0%,#eef2ff 100%);border-color:#bfdbfe !important;">
                    <div>
                        <div class="d-flex align-items-center gap-2 mb-1">
                            <span class="rb-live-dot"></span>
                            <span class="badge bg-primary rounded-pill">LIVE WEBINAR &amp; KELAS INTERAKTIF</span>
                        </div>
                        <div class="small text-muted mb-2">
                            Gabung sesi live bersama tutor praktisi pada jadwal <?= e($access['schedule_label']) ?>.
                        </div>
                    </div>
                    <?php if (!empty($session['live_meeting_url'])): ?>
                        <a href="<?= e($session['live_meeting_url']) ?>" target="_blank" rel="noopener" class="btn btn-primary btn-sm fw-bold rounded-pill px-3 btn-shimmer align-self-start">
                            <i class="bi bi-camera-video-fill me-1"></i>Gabung Kelas Live Sekarang &rarr;
                        </a>
                    <?php else: ?>
                        <span class="small text-muted fst-italic"><i class="bi bi-info-circle me-1"></i>Link Live Webinar modul ini belum diatur oleh tutor.</span>
                    <?php endif; ?>
                </div>
            </div>

            <div class="col-md-6">
                <div class="p-3 rounded-4 border h-100 d-flex flex-column justify-content-between" style="background:linear-gradient(135deg,#f0fdf4 0%,#ecfeff 100%);border-color:#bbf7d0 !important;">
                    <div>
                        <div class="d-flex align-items-center gap-2 mb-1">
                            <span class="badge bg-success rounded-pill"><i class="bi bi-play-btn-fill me-1"></i>REKAMAN PELAJARAN</span>
                        </div>
                        <div class="small text-muted mb-2">
                            Putar ulang penjelasan &amp; praktik tutor kapan saja tanpa batas selama masa akses aktif.
                        </div>
                    </div>
                    <?php if (!empty($session['recording_url'])): ?>
                        <div class="d-flex flex-wrap gap-2">
                            <button type="button" class="btn btn-success btn-sm fw-bold rounded-pill px-3" data-bs-toggle="collapse" data-bs-target="#sessionReplayPlayer">
                                <i class="bi bi-play-circle-fill me-1"></i>Putar Rekaman Pelajaran
                            </button>
                            <a href="<?= e($session['recording_url']) ?>" target="_blank" rel="noopener" class="btn btn-outline-success btn-sm rounded-pill px-3">
                                <i class="bi bi-box-arrow-up-right me-1"></i>Buka Link
                            </a>
                        </div>
                    <?php else: ?>
                        <span class="small text-muted fst-italic"><i class="bi bi-clock-history me-1"></i>Rekaman pelajaran tersedia otomatis setelah sesi live selesai.</span>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <?php if (!empty($session['recording_parsed']['embed_url'])): ?>
            <div class="collapse" id="sessionReplayPlayer">
                <div class="p-3 rounded-4 bg-dark text-white">
                    <div class="d-flex justify-content-between align-items-center mb-2 small">
                        <span><i class="bi bi-camera-reels text-warning me-1"></i>Rekaman Pelajaran Modul <?= $meeting ?> &mdash; <?= e($schedule['course_name']) ?></span>
                        <button type="button" class="btn-close btn-close-white btn-sm" data-bs-toggle="collapse" data-bs-target="#sessionReplayPlayer"></button>
                    </div>
                    <div class="ratio ratio-16x9 rounded-3 overflow-hidden">
                        <iframe src="<?= e($session['recording_parsed']['embed_url']) ?>" allowfullscreen allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"></iframe>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <!-- B. TUGAS MANDIRI (PEKERJAAN RUMAH) — SOFT PINK #FFF0F6 CONTAINER (Kodland Signature!) -->
        <div class="kd-homework-box" id="tugas">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
                <div>
                    <div class="d-flex align-items-center gap-2 flex-wrap mb-1">
                        <span class="kd-homework-badge"><i class="bi bi-clipboard2-heart-fill"></i>TUGAS MANDIRI (PEKERJAAN RUMAH)</span>
                        <span class="badge bg-white text-dark border rounded-pill" style="font-size:0.72rem;">
                            <i class="bi bi-award-fill text-warning me-1"></i>Skor Masuk ke Sertifikat Digital
                        </span>
                    </div>
                    <div class="small text-muted">
                        Setiap pertemuan memiliki Tugas Mandiri praktik. Nilai per pertemuan dirangkum otomatis ke dalam <strong>Sertifikat Kompetensi Digital</strong>.
                    </div>
                </div>
                <?php if ($canManage): ?>
                    <button class="btn btn-sm btn-danger rounded-pill fw-semibold px-3" type="button" data-bs-toggle="collapse" data-bs-target="#createAssignmentForm">
                        <i class="bi bi-plus-circle me-1"></i>Buat Tugas Mandiri Baru
                    </button>
                <?php endif; ?>
            </div>

            <?php if ($canManage): ?>
                <div class="collapse mb-3" id="createAssignmentForm">
                    <div class="p-3 rounded-4 bg-white border shadow-sm">
                        <div class="fw-bold small mb-2"><i class="bi bi-journal-plus text-danger me-1"></i>Terbitkan Tugas Mandiri / Evaluasi Praktik Modul <?= $meeting ?></div>
                        <form method="POST" action="<?= e(url("/elearning/class/{$sid}/assignments")) ?>" class="row g-2">
                            <?= csrf_field() ?>
                            <input type="hidden" name="meeting_number" value="<?= $meeting ?>">
                            <div class="col-md-3">
                                <label class="form-label small fw-semibold">Jenis *</label>
                                <select name="assignment_type" class="form-select form-select-sm" required>
                                    <option value="tugas">Tugas Mandiri</option>
                                    <option value="formatif">Kuis / Tes Praktik</option>
                                </select>
                            </div>
                            <div class="col-md-9">
                                <label class="form-label small fw-semibold">Judul Tugas Mandiri *</label>
                                <input type="text" name="title" class="form-control form-control-sm" placeholder="Contoh: Tugas Mandiri Modul <?= $meeting ?> — Mini Project" required>
                            </div>
                            <div class="col-12">
                                <label class="form-label small fw-semibold">Instruksi / Soal Praktik *</label>
                                <textarea name="question_text" class="form-control form-control-sm" rows="3" placeholder="Tuliskan langkah-langkah atau soal Tugas Mandiri di sini..." required></textarea>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold">Batas Waktu Utama *</label>
                                <input type="datetime-local" name="deadline_at" class="form-control form-control-sm" value="<?= e(date('Y-m-d\T23:59', strtotime('+5 days'))) ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold">Perpanjangan Waktu (Opsional)</label>
                                <input type="datetime-local" name="extended_deadline_at" class="form-control form-control-sm">
                            </div>
                            <div class="col-12 mt-2">
                                <button type="submit" class="btn btn-sm btn-danger rounded-pill px-4 fw-bold"><i class="bi bi-save me-1"></i>Terbitkan Tugas Mandiri</button>
                            </div>
                        </form>
                    </div>
                </div>
            <?php endif; ?>

            <?php if (empty($assignments)): ?>
                <div class="p-4 rounded-4 bg-white text-center text-muted small border">
                    <i class="bi bi-stars fs-4 text-warning d-block mb-1"></i>
                    Belum ada Tugas Mandiri pada Modul <?= $meeting ?>.
                </div>
            <?php else: ?>
                <div class="d-flex flex-column gap-3">
                    <?php foreach ($assignments as $a): ?>
                        <?php $ts = $a['time_status']; ?>
                        <div class="p-3 p-md-4 rounded-4 bg-white border shadow-sm">
                            <div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-2">
                                <div>
                                    <span class="badge <?= $a['assignment_type'] === 'formatif' ? 'bg-info text-dark' : 'bg-danger' ?> rounded-pill me-1 text-uppercase">
                                        <?= $a['assignment_type'] === 'formatif' ? 'Kuis Praktik' : 'Tugas Mandiri' ?>
                                    </span>
                                    <strong class="fs-6 text-dark"><?= e($a['title']) ?></strong>
                                </div>
                                <div class="d-flex align-items-center gap-2">
                                    <span class="badge <?= e($ts['badge_class']) ?> rounded-pill py-2 px-3"><?= e($ts['status_label']) ?></span>
                                    <?php if ($canManage): ?>
                                        <form method="POST" action="<?= e(url('/elearning/assignments/' . $a['id'] . '/delete')) ?>" onsubmit="return confirm('Hapus tugas mandiri ini?');">
                                            <?= csrf_field() ?>
                                            <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill"><i class="bi bi-trash"></i></button>
                                        </form>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <div class="p-2 px-3 rounded-3 bg-light border small mb-3 d-flex justify-content-between flex-wrap gap-2">
                                <div>
                                    <i class="bi bi-clock text-danger me-1"></i>
                                    <strong>Batas Pengumpulan:</strong> <?= e(date('d M Y, H:i', strtotime($ts['base_deadline']))) ?> WIB
                                    <?php if ($ts['has_extension']): ?>
                                        &nbsp;&bull;&nbsp;
                                        <span class="text-success fw-bold">
                                            <i class="bi bi-alarm me-1"></i>Perpanjangan: <?= e(date('d M Y, H:i', strtotime((string) $ts['extended_deadline']))) ?> WIB
                                        </span>
                                    <?php endif; ?>
                                </div>
                                <div class="fw-bold <?= $ts['is_open'] ? 'text-primary' : 'text-danger' ?>">
                                    <i class="bi bi-hourglass-split me-1"></i><?= e($ts['remaining_text']) ?>
                                </div>
                            </div>

                            <div class="p-3 rounded-3 border-start border-4 border-danger bg-danger-subtle bg-opacity-10 mb-3">
                                <div class="small fw-bold text-danger mb-1"><i class="bi bi-list-task me-1"></i>INSTRUKSI TUGAS MANDIRI:</div>
                                <div class="text-dark small"><?= nl2br(e($a['question_text'])) ?></div>
                            </div>

                            <?php if ($role === 'mahasiswa'): ?>
                                <?php $mySub = $a['my_submission']; ?>
                                <div class="p-3 rounded-3 bg-light border">
                                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-2">
                                        <div class="fw-bold small text-dark"><i class="bi bi-cloud-arrow-up-fill text-success me-1"></i>Kumpulkan Hasil Karya / Jawaban</div>
                                        <?php if ($mySub): ?>
                                            <div class="d-flex align-items-center gap-2 flex-wrap">
                                                <span class="badge bg-success rounded-pill"><i class="bi bi-check-circle-fill me-1"></i>Terkumpul <?= e(date('d M H:i', strtotime($mySub['submitted_at']))) ?></span>
                                                <?php if ($mySub['score'] !== null): ?>
                                                    <span class="kd-crystal-pill">
                                                        <i class="bi bi-gem"></i><?= number_format((float) $mySub['score'], 1) ?> / 100
                                                    </span>
                                                <?php else: ?>
                                                    <span class="badge bg-warning text-dark rounded-pill">Menunggu Review Tutor</span>
                                                <?php endif; ?>
                                            </div>
                                        <?php endif; ?>
                                    </div>

                                    <?php if ($mySub): ?>
                                        <div class="mb-2 small">
                                            File terkirim: <a href="<?= e(url('/elearning/submissions/' . $mySub['id'] . '/download')) ?>" class="fw-semibold"><i class="bi bi-paperclip me-1"></i><?= e($mySub['file_name']) ?></a>
                                            <?php if (!empty($mySub['lecturer_feedback'])): ?>
                                                <div class="alert alert-success py-2 small mt-2 mb-0 rounded-3">
                                                    <strong>Feedback Tutor:</strong> <?= e($mySub['lecturer_feedback']) ?>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                    <?php endif; ?>

                                    <?php if ($ts['is_open']): ?>
                                        <form method="POST" action="<?= e(url('/elearning/assignments/' . $a['id'] . '/submit')) ?>" enctype="multipart/form-data" class="row g-2 mt-1">
                                            <?= csrf_field() ?>
                                            <div class="col-md-5">
                                                <label class="form-label small fw-semibold mb-1">Upload File Karya / Jawaban (PDF / Word / Excel / ZIP / Gambar) *</label>
                                                <input type="file" name="answer_file" class="form-control form-control-sm" accept=".pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.zip,.rar,.jpg,.jpeg,.png" required>
                                            </div>
                                            <div class="col-md-5">
                                                <label class="form-label small fw-semibold mb-1">Catatan untuk Tutor (Opsional)</label>
                                                <input type="text" name="answer_notes" class="form-control form-control-sm" value="<?= e($mySub['answer_notes'] ?? '') ?>" placeholder="Tulis link project atau catatan singkat...">
                                            </div>
                                            <div class="col-md-2 d-flex align-items-end">
                                                <button type="submit" class="btn btn-sm btn-success w-100 rounded-pill fw-bold">
                                                    <i class="bi bi-send-fill me-1"></i><?= $mySub ? 'Update' : 'Kirim' ?>
                                                </button>
                                            </div>
                                        </form>
                                    <?php else: ?>
                                        <div class="alert alert-danger py-2 small mb-0 rounded-3">
                                            <i class="bi bi-lock-fill me-1"></i>Batas pengumpulan telah berakhir.
                                        </div>
                                    <?php endif; ?>
                                </div>
                            <?php endif; ?>

                            <?php if ($canManage): ?>
                                <div class="p-3 rounded-3 bg-warning-subtle bg-opacity-50 border border-warning-subtle mb-3">
                                    <form method="POST" action="<?= e(url('/elearning/assignments/' . $a['id'] . '/extend')) ?>" class="row g-2 align-items-end">
                                        <?= csrf_field() ?>
                                        <div class="col-md-6">
                                            <label class="form-label small fw-bold mb-1"><i class="bi bi-alarm text-warning-emphasis me-1"></i>Perpanjang Batas Waktu Pengumpulan</label>
                                            <input type="datetime-local" name="extended_deadline_at" class="form-control form-control-sm"
                                                   value="<?= !empty($a['extended_deadline_at']) ? e(date('Y-m-d\TH:i', strtotime($a['extended_deadline_at']))) : '' ?>">
                                        </div>
                                        <div class="col-md-3">
                                            <button type="submit" class="btn btn-sm btn-warning fw-semibold w-100 rounded-pill"><i class="bi bi-clock-history me-1"></i>Simpan</button>
                                        </div>
                                        <div class="col-md-3 small text-muted">Kosongkan untuk reset ke batas utama.</div>
                                    </form>
                                </div>

                                <div class="fw-bold small text-dark mb-2"><i class="bi bi-people-fill text-primary me-1"></i>Karya Peserta Terkumpul (<?= count($a['submissions']) ?>) &mdash; Skor Otomatis Masuk Sertifikat</div>
                                <?php if (empty($a['submissions'])): ?>
                                    <div class="small text-muted fst-italic">Belum ada peserta yang mengunggah Tugas Mandiri.</div>
                                <?php else: ?>
                                    <div class="table-responsive">
                                        <table class="table table-sm table-bordered align-middle mb-0">
                                            <thead class="table-light">
                                            <tr><th>Peserta</th><th>File Karya &amp; Waktu</th><th style="width:45%;">Penilaian Tutor (0&ndash;100 &rarr; Sertifikat Digital)</th></tr>
                                            </thead>
                                            <tbody>
                                            <?php foreach ($a['submissions'] as $sub): ?>
                                                <tr>
                                                    <td>
                                                        <div class="fw-semibold"><?= e($sub['student_name']) ?></div>
                                                        <code><?= e($sub['nim']) ?></code>
                                                        <?php if (!empty($sub['tier_code']) || !empty($sub['selected_tier'])): ?>
                                                            <div class="mt-1"><?= rb_tier_badge($sub['tier_code'] ?? '', $sub['selected_tier'] ?? '') ?></div>
                                                        <?php endif; ?>
                                                        <?php if (!empty($sub['order_marker'])): ?>
                                                            <div class="mt-1"><span class="badge bg-dark font-monospace" style="font-size:0.68rem;"><?= e($sub['order_marker']) ?></span></div>
                                                        <?php endif; ?>
                                                    </td>
                                                    <td class="small">
                                                        <a href="<?= e(url('/elearning/submissions/' . $sub['id'] . '/download')) ?>" class="btn btn-sm btn-outline-primary mb-1">
                                                            <i class="bi bi-download me-1"></i><?= e($sub['file_name']) ?>
                                                        </a>
                                                        <div class="text-muted"><?= e(date('d M Y, H:i', strtotime($sub['submitted_at']))) ?> WIB</div>
                                                        <?php if (!empty($sub['answer_notes'])): ?>
                                                            <div class="text-secondary mt-1">"<?= e($sub['answer_notes']) ?>"</div>
                                                        <?php endif; ?>
                                                    </td>
                                                    <td>
                                                        <form method="POST" action="<?= e(url('/elearning/submissions/' . $sub['id'] . '/grade')) ?>" class="row g-1 align-items-center">
                                                            <?= csrf_field() ?>
                                                            <div class="col-4">
                                                                <input type="number" step="0.01" min="0" max="100" name="score" class="form-control form-control-sm" value="<?= e($sub['score'] ?? '') ?>" placeholder="0-100" required>
                                                            </div>
                                                            <div class="col-5">
                                                                <input type="text" name="lecturer_feedback" class="form-control form-control-sm" value="<?= e($sub['lecturer_feedback'] ?? '') ?>" placeholder="Feedback tutor...">
                                                            </div>
                                                            <div class="col-3">
                                                                <button type="submit" class="btn btn-sm btn-success w-100 fw-bold">Simpan</button>
                                                            </div>
                                                        </form>
                                                    </td>
                                                </tr>
                                            <?php endforeach; ?>
                                            </tbody>
                                        </table>
                                    </div>
                                <?php endif; ?>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

        <!-- C. MATERI & PRAKTIK DI KELAS — SOFT GRAY #F6F7F9 CONTAINER (Kodland Signature!) -->
        <div class="kd-inclass-box" id="materi">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
                <div>
                    <span class="kd-inclass-badge mb-1"><i class="bi bi-laptop"></i>MATERI &amp; PRAKTIK DI KELAS</span>
                    <div class="small text-muted">Slide modul (PDF/Word/Excel), video panduan praktik, dan ruang diskusi interaktif Modul <?= $meeting ?>.</div>
                </div>
                <?php if ($canManage): ?>
                    <div class="d-flex gap-2">
                        <button class="btn btn-sm btn-primary rounded-pill px-3" type="button" data-bs-toggle="collapse" data-bs-target="#uploadFileForm">
                            <i class="bi bi-upload me-1"></i>Upload File
                        </button>
                        <button class="btn btn-sm btn-outline-danger rounded-pill px-3" type="button" data-bs-toggle="collapse" data-bs-target="#addVideoForm">
                            <i class="bi bi-play-btn me-1"></i>Tambah Video
                        </button>
                    </div>
                <?php endif; ?>
            </div>

            <?php if ($canManage): ?>
                <div class="collapse mb-3" id="uploadFileForm">
                    <div class="p-3 rounded-4 bg-white border shadow-sm">
                        <div class="fw-bold small mb-2"><i class="bi bi-cloud-arrow-up text-primary me-1"></i>Unggah Modul / File Praktik (PDF, Word, Excel, PPT, ZIP)</div>
                        <form method="POST" action="<?= e(url("/elearning/class/{$sid}/materials")) ?>" enctype="multipart/form-data" class="row g-2">
                            <?= csrf_field() ?>
                            <input type="hidden" name="meeting_number" value="<?= $meeting ?>">
                            <input type="hidden" name="material_type" value="file">
                            <div class="col-md-4">
                                <label class="form-label small fw-semibold">Judul Materi *</label>
                                <input type="text" name="title" class="form-control form-control-sm" placeholder="Contoh: Modul <?= $meeting ?> — Panduan Praktik" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small fw-semibold">Keterangan</label>
                                <input type="text" name="description" class="form-control form-control-sm" placeholder="Ringkasan isi file...">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small fw-semibold">Pilih File (Maks 15 MB) *</label>
                                <input type="file" name="material_file" class="form-control form-control-sm" accept=".pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.zip" required>
                            </div>
                            <div class="col-12 mt-2">
                                <button type="submit" class="btn btn-sm btn-primary rounded-pill px-4"><i class="bi bi-upload me-1"></i>Unggah Materi</button>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="collapse mb-3" id="addVideoForm">
                    <div class="p-3 rounded-4 bg-white border shadow-sm">
                        <div class="fw-bold small mb-2"><i class="bi bi-youtube text-danger me-1"></i>Tambah Video Panduan Praktik (YouTube / MP4 dengan Live Preview)</div>
                        <form method="POST" action="<?= e(url("/elearning/class/{$sid}/materials")) ?>" class="row g-3">
                            <?= csrf_field() ?>
                            <input type="hidden" name="meeting_number" value="<?= $meeting ?>">
                            <input type="hidden" name="material_type" value="video">
                            <div class="col-md-7">
                                <div class="mb-2">
                                    <label class="form-label small fw-semibold">Judul Video *</label>
                                    <input type="text" name="title" class="form-control form-control-sm" placeholder="Contoh: Demo Praktik Modul <?= $meeting ?>" required>
                                </div>
                                <div class="mb-2">
                                    <label class="form-label small fw-semibold">Link Video YouTube / MP4 *</label>
                                    <input type="url" name="video_url" id="elVideoUrlInput" class="form-control form-control-sm" placeholder="https://www.youtube.com/watch?v=... atau https://youtu.be/..." required>
                                </div>
                                <div class="mb-2">
                                    <label class="form-label small fw-semibold">Deskripsi Video</label>
                                    <input type="text" name="description" class="form-control form-control-sm" placeholder="Ringkasan topik video...">
                                </div>
                                <button type="submit" class="btn btn-sm btn-danger rounded-pill px-4"><i class="bi bi-save me-1"></i>Simpan Video</button>
                            </div>
                            <div class="col-md-5">
                                <label class="form-label small fw-semibold">Preview Video Real-Time</label>
                                <div id="elVideoPreviewBox" class="ratio ratio-16x9 rounded-3 overflow-hidden bg-dark text-white-50 d-flex align-items-center justify-content-center border">
                                    <div class="d-flex flex-column align-items-center justify-content-center text-center p-3">
                                        <i class="bi bi-play-circle fs-1 mb-1"></i>
                                        <span class="small">Tempel link YouTube untuk melihat preview</span>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            <?php endif; ?>

            <?php if (empty($materials)): ?>
                <div class="p-4 rounded-4 bg-white border text-center text-muted small mb-4">
                    Belum ada file modul atau video praktik pada Modul <?= $meeting ?>.
                </div>
            <?php else: ?>
                <div class="row g-3 mb-4">
                    <?php foreach ($materials as $m): ?>
                        <?php if ($m['material_type'] === 'file'): ?>
                            <?php [$iconCls, $extLabel] = $extIcon($m['file_ext']); ?>
                            <div class="col-md-6">
                                <div class="p-3 rounded-4 border bg-white h-100 d-flex flex-column justify-content-between gap-2 shadow-sm">
                                    <div class="d-flex align-items-start gap-3">
                                        <i class="bi <?= e($iconCls) ?> fs-2 lh-1 mt-1"></i>
                                        <div class="flex-grow-1">
                                            <div class="d-flex align-items-center gap-2 flex-wrap">
                                                <span class="fw-bold text-dark"><?= e($m['title']) ?></span>
                                                <span class="badge bg-light text-dark border rounded-pill"><?= e($extLabel) ?></span>
                                            </div>
                                            <?php if (!empty($m['description'])): ?>
                                                <div class="small text-muted mt-1"><?= e($m['description']) ?></div>
                                            <?php endif; ?>
                                            <div class="small text-muted mt-1"><code><?= e($m['file_name']) ?></code></div>
                                        </div>
                                    </div>
                                    <div class="d-flex justify-content-between align-items-center pt-2 border-top">
                                        <a href="<?= e(url('/elearning/materials/' . $m['id'] . '/download')) ?>" class="btn btn-sm btn-primary rounded-pill px-3">
                                            <i class="bi bi-download me-1"></i>Unduh (<?= e($extLabel) ?>)
                                        </a>
                                        <?php if ($canManage): ?>
                                            <form method="POST" action="<?= e(url('/elearning/materials/' . $m['id'] . '/delete')) ?>" onsubmit="return confirm('Hapus materi ini?');">
                                                <?= csrf_field() ?>
                                                <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill"><i class="bi bi-trash"></i></button>
                                            </form>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        <?php else: ?>
                            <?php $vp = $m['video_parsed'] ?? ['type' => 'link', 'embed' => null, 'raw' => $m['video_url']]; ?>
                            <div class="col-12">
                                <div class="p-3 rounded-4 border bg-white shadow-sm">
                                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-2">
                                        <div>
                                            <span class="badge bg-danger rounded-pill me-1"><i class="bi bi-play-fill"></i> VIDEO PRAKTIK</span>
                                            <strong class="text-dark"><?= e($m['title']) ?></strong>
                                        </div>
                                        <?php if ($canManage): ?>
                                            <form method="POST" action="<?= e(url('/elearning/materials/' . $m['id'] . '/delete')) ?>" onsubmit="return confirm('Hapus video ini?');">
                                                <?= csrf_field() ?>
                                                <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill"><i class="bi bi-trash"></i> Hapus</button>
                                            </form>
                                        <?php endif; ?>
                                    </div>
                                    <?php if (!empty($m['description'])): ?>
                                        <p class="small text-muted mb-2"><?= e($m['description']) ?></p>
                                    <?php endif; ?>
                                    <?php if ($vp['type'] === 'youtube' && !empty($vp['embed'])): ?>
                                        <div class="ratio ratio-16x9 rounded-4 overflow-hidden border shadow-sm" style="max-width:720px;">
                                            <iframe src="<?= e($vp['embed']) ?>" title="<?= e($m['title']) ?>" allowfullscreen></iframe>
                                        </div>
                                    <?php elseif ($vp['type'] === 'html5' && !empty($vp['embed'])): ?>
                                        <video controls class="w-100 rounded-4 border" style="max-width:720px;" src="<?= e($vp['embed']) ?>"></video>
                                    <?php else: ?>
                                        <a href="<?= e($vp['raw']) ?>" target="_blank" rel="noopener" class="btn btn-sm btn-outline-danger rounded-pill">
                                            <i class="bi bi-box-arrow-up-right me-1"></i>Buka Video Praktik
                                        </a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <!-- FORUM DISKUSI & TANYA JAWAB KELAS -->
            <div class="pt-3 border-top" id="diskusi">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
                    <div class="fw-bold text-dark"><i class="bi bi-chat-square-heart-fill text-success me-2"></i>Diskusi &amp; Tanggapan Kelas &mdash; Modul <?= $meeting ?></div>
                    <span class="badge bg-success-subtle text-success-emphasis rounded-pill px-3"><?= count($discussions) ?> Tanggapan</span>
                </div>

                <?php if ($role === 'mahasiswa'): ?>
                    <div class="p-3 rounded-4 bg-white border mb-3 shadow-sm">
                        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-2">
                            <div class="fw-bold small text-dark"><i class="bi bi-pencil-square text-primary me-1"></i>Tanggapan Saya pada Modul <?= $meeting ?></div>
                            <?php if ($myDiscussion && $myDiscussion['score'] !== null): ?>
                                <span class="kd-crystal-pill"><i class="bi bi-gem"></i>Nilai Diskusi: <?= number_format((float) $myDiscussion['score'], 1) ?></span>
                            <?php elseif ($myDiscussion): ?>
                                <span class="badge bg-warning text-dark rounded-pill">Menunggu Review Tutor</span>
                            <?php endif; ?>
                        </div>
                        <?php if ($myDiscussion && !empty($myDiscussion['lecturer_feedback'])): ?>
                            <div class="alert alert-success py-2 small mb-2 rounded-3">
                                <strong>Catatan Tutor:</strong> <?= e($myDiscussion['lecturer_feedback']) ?>
                            </div>
                        <?php endif; ?>
                        <form method="POST" action="<?= e(url("/elearning/class/{$sid}/discussion")) ?>">
                            <?= csrf_field() ?>
                            <input type="hidden" name="meeting_number" value="<?= $meeting ?>">
                            <textarea name="response_text" class="form-control mb-2 rounded-3" rows="2" placeholder="Bagikan hasil praktik, pertanyaan, atau pemahaman Anda pada Modul <?= $meeting ?>..." required><?= e($myDiscussion['response_text'] ?? '') ?></textarea>
                            <button type="submit" class="btn btn-sm btn-success rounded-pill px-3 fw-bold">
                                <i class="bi bi-send-fill me-1"></i><?= $myDiscussion ? 'Perbarui Tanggapan' : 'Kirim Tanggapan Modul ' . $meeting ?>
                            </button>
                        </form>
                    </div>
                <?php endif; ?>

                <?php if (empty($discussions)): ?>
                    <div class="text-center text-muted py-2 small">Belum ada tanggapan diskusi pada Modul <?= $meeting ?>.</div>
                <?php else: ?>
                    <div class="d-flex flex-column gap-2">
                        <?php foreach ($discussions as $d): ?>
                            <div class="p-3 rounded-4 border bg-white">
                                <div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-1">
                                    <div>
                                        <span class="fw-bold text-dark"><?= e($d['student_name']) ?></span>
                                        <code class="ms-1"><?= e($d['nim']) ?></code>
                                        <span class="small text-muted ms-2"><?= e(date('d M Y, H:i', strtotime($d['updated_at']))) ?> WIB</span>
                                    </div>
                                    <?php if ($d['score'] !== null): ?>
                                        <span class="badge bg-success rounded-pill py-1 px-3">&#9670; <?= number_format((float) $d['score'], 1) ?></span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary-subtle text-secondary-emphasis rounded-pill py-1 px-3">Belum Dinilai</span>
                                    <?php endif; ?>
                                </div>
                                <p class="mb-2 text-dark small"><?= nl2br(e($d['response_text'])) ?></p>

                                <?php if (!empty($d['lecturer_feedback'])): ?>
                                    <div class="small text-success bg-success-subtle rounded-3 p-2 mb-2">
                                        <i class="bi bi-chat-left-quote me-1"></i><strong>Feedback Tutor:</strong> <?= e($d['lecturer_feedback']) ?>
                                    </div>
                                <?php endif; ?>

                                <?php if ($canManage): ?>
                                    <form method="POST" action="<?= e(url('/elearning/discussions/' . $d['id'] . '/grade')) ?>" class="row g-2 align-items-end pt-2 border-top mt-2">
                                        <?= csrf_field() ?>
                                        <div class="col-md-2">
                                            <input type="number" step="0.01" min="0" max="100" name="score" class="form-control form-control-sm" value="<?= e($d['score'] ?? '') ?>" placeholder="Skor 0-100" required>
                                        </div>
                                        <div class="col-md-8">
                                            <input type="text" name="lecturer_feedback" class="form-control form-control-sm" value="<?= e($d['lecturer_feedback'] ?? '') ?>" placeholder="Tulis feedback untuk peserta...">
                                        </div>
                                        <div class="col-md-2">
                                            <button type="submit" class="btn btn-sm btn-primary w-100 rounded-pill">Beri Nilai</button>
                                        </div>
                                    </form>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- 4. STACKED QUICK LIST OF OTHER MODULES (Kodland Accordion Feel) -->
<div class="card card-modern rounded-4">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span class="fw-bold"><i class="bi bi-list-ol text-primary me-2"></i>Daftar Semua Modul pada Kelas Ini</span>
        <span class="small text-muted">Klik modul untuk berpindah cepat</span>
    </div>
    <div class="card-body d-flex flex-column gap-2">
        <?php foreach ($mStats as $mNum => $ms): ?>
            <?php if ($mNum === $meeting) continue; ?>
            <a href="<?= e(url("/elearning/class/{$sid}?meeting={$mNum}")) ?>" class="kd-other-lesson">
                <div class="d-flex align-items-center gap-3">
                    <span class="badge rounded-3 py-2 px-2 <?= !empty($ms['is_completed']) ? 'bg-success' : (!empty($ms['has_content']) ? 'bg-primary-subtle text-primary' : 'bg-light text-muted border') ?>" style="min-width:44px;">
                        M<?= $mNum ?>
                    </span>
                    <div>
                        <div class="fw-bold small"><?= e($ms['title']) ?></div>
                        <div class="text-muted" style="font-size:0.75rem;">
                            <i class="bi bi-camera-video me-1"></i><?= (int) $ms['recording_count'] ?> Video
                            &bull;
                            <i class="bi bi-journal-check ms-1 me-1"></i><?= (int) $ms['assignment_count'] ?> Tugas Mandiri
                        </div>
                    </div>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <?php if ($ms['my_avg_score'] !== null): ?>
                        <span class="kd-crystal-pill" style="font-size:0.74rem;padding:4px 10px;">
                            <i class="bi bi-gem"></i><?= number_format((float) $ms['my_avg_score'], 0) ?> / 100
                        </span>
                    <?php elseif (!empty($ms['is_completed'])): ?>
                        <span class="badge bg-success-subtle text-success rounded-pill"><i class="bi bi-check-lg me-1"></i>Selesai</span>
                    <?php elseif (!empty($ms['has_content'])): ?>
                        <span class="badge bg-primary-subtle text-primary rounded-pill">Buka &rarr;</span>
                    <?php else: ?>
                        <span class="badge bg-light text-muted border rounded-pill"><i class="bi bi-lock-fill me-1"></i>Mendatang</span>
                    <?php endif; ?>
                </div>
            </a>
        <?php endforeach; ?>
    </div>
</div>

<?php if ($canManage): ?>
<script>
(function () {
    const inp = document.getElementById('elVideoUrlInput');
    const box = document.getElementById('elVideoPreviewBox');
    if (!inp || !box) return;
    const ytRegex = /(?:youtube\.com\/(?:watch\?(?:[^#]*&)?v=|embed\/|shorts\/|live\/)|youtu\.be\/)([A-Za-z0-9_-]{11})/;
    const emptyHtml = '<div class="d-flex flex-column align-items-center justify-content-center text-center p-3"><i class="bi bi-play-circle fs-1 mb-1"></i><span class="small">Tempel link YouTube untuk melihat preview video</span></div>';
    function renderPreview() {
        const val = inp.value.trim();
        const m = val.match(ytRegex);
        if (m) {
            box.innerHTML = '<iframe src="https://www.youtube.com/embed/' + m[1] + '" allowfullscreen></iframe>';
        } else if (/\.(mp4|webm|ogg)(\?.*)?$/i.test(val)) {
            box.innerHTML = '<video controls src="' + val.replace(/"/g, '') + '"></video>';
        } else {
            box.innerHTML = emptyHtml;
        }
    }
    inp.addEventListener('input', renderPreview);
})();
</script>
<?php endif; ?>
