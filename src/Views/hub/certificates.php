<?php
$role = (string) ($currentUser['role_name'] ?? '');
$isMhs = $role === 'mahasiswa';
?>

<div class="alert border-0 shadow-sm mb-4 text-white" style="background:linear-gradient(125deg,#070e33 0%,#0c1f5c 58%,#1d4ed8 100%);border-radius:20px;">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 p-1">
        <div>
            <span class="badge bg-warning text-dark fw-bold rounded-pill px-3 mb-2">
                <i class="bi bi-award-fill me-1"></i>EVALUASI NONFORMAL UP SKILLING
            </span>
            <h2 class="h5 fw-bold mb-1">Nilai Tugas Mandiri &amp; Sertifikat Kompetensi Digital (PDF)</h2>
            <p class="small text-white-50 mb-0">
                Sesuai standar pendidikan nonformal Ruang Belajar, seluruh penilaian diambil dari <strong>Tugas Mandiri per pertemuan</strong> dan dicetak langsung ke dalam <strong>Sertifikat Digital resmi</strong>.
            </p>
        </div>
        <?php if (!$isMhs && !empty($studentsList)): ?>
            <form method="GET" action="<?= e(url('/certificates')) ?>" class="d-flex gap-2 align-items-center">
                <select name="student_id" class="form-select form-select-sm bg-white text-dark fw-semibold rounded-pill px-3" onchange="this.form.submit()">
                    <?php foreach ($studentsList as $st): ?>
                        <option value="<?= (int) $st['id'] ?>" <?= (int) $selectedStudentId === (int) $st['id'] ? 'selected' : '' ?>>
                            <?= e($st['nim'] . ' — ' . $st['full_name'] . ' (' . $st['prodi_code'] . ')') ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </form>
        <?php endif; ?>
    </div>
</div>

<?php if (!$student): ?>
    <div class="alert alert-info rounded-4">Data profil peserta belum tersedia.</div>
<?php elseif (empty($certificates)): ?>
    <div class="card card-modern p-5 text-center text-muted rounded-4">
        <i class="bi bi-award fs-1 text-warning d-block mb-2"></i>
        <div class="fw-bold text-dark mb-1">Belum ada program kelas aktif untuk diterbitkan sertifikatnya.</div>
        <p class="small mb-3">Ikuti kursus UP SKILLING dan selesaikan Tugas Mandiri per pertemuan untuk mendapatkan Sertifikat Kompetensi Digital.</p>
        <a href="<?= e(url('/up-skilling')) ?>" class="btn btn-primary btn-sm rounded-pill px-4 fw-bold">Jelajahi 40 Kursus UP SKILLING</a>
    </div>
<?php else: ?>
    <div class="row g-4">
        <?php foreach ($certificates as $c): ?>
            <?php
                $certNo = 'CERT-RB-' . date('Y') . '-' . strtoupper(preg_replace('/[^A-Za-z0-9]/', '', (string) $student['nim'])) . '-' . strtoupper((string) $c['course_code']);
                $dlUrl = url('/certificates/pdf/' . (int) $c['class_schedule_id']) . (!$isMhs ? '?student_id=' . (int) $student['id'] : '');
                $tasks = $c['tasks'] ?? [];
                $avgScore = $c['task_avg_score'];
                $predicate = (string) ($c['competency_predicate'] ?? 'Sedang Berlangsung');
            ?>
            <div class="col-lg-6">
                <div class="card card-modern h-100 rb-card-pop overflow-hidden rounded-4 border-0 shadow-sm">
                    <div class="p-4 text-white" style="background:linear-gradient(135deg,#070e33 0%,#0c1f5c 58%,#b45309 100%);">
                        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-2">
                            <span class="badge bg-warning text-dark fw-bold rounded-pill px-3"><i class="bi bi-award-fill me-1"></i>SERTIFIKAT KOMPETENSI DIGITAL</span>
                            <span class="badge rounded-pill px-3" style="background:rgba(255,255,255,0.18);border:1px solid rgba(255,255,255,0.3);color:#ffffff;">
                                <?= e($c['course_code']) ?>
                            </span>
                        </div>
                        <h3 class="h5 fw-bold mb-1"><?= e($c['course_name']) ?></h3>
                        <div class="small text-white-50">Tutor: <strong class="text-white"><?= e($c['lecturer_name']) ?></strong> &bull; Kode: <code class="text-warning"><?= e($certNo) ?></code></div>
                    </div>

                    <div class="card-body p-4 d-flex flex-column">
                        <!-- Ringkasan Skor Tugas Mandiri yang Masuk ke Sertifikat -->
                        <div class="row g-2 mb-3">
                            <div class="col-4">
                                <div class="p-2 px-3 rounded-3 bg-primary-subtle border border-primary-subtle text-center">
                                    <div class="text-muted" style="font-size:0.7rem;font-weight:700;">SKOR TUGAS</div>
                                    <div class="fs-5 fw-bold text-primary">
                                        <?= $avgScore !== null ? number_format((float) $avgScore, 1) : '—' ?><span class="fs-6 text-muted">/100</span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="p-2 px-3 rounded-3 bg-success-subtle border border-success-subtle text-center">
                                    <div class="text-muted" style="font-size:0.7rem;font-weight:700;">TUGAS SELESAI</div>
                                    <div class="fs-5 fw-bold text-success">
                                        <?= (int) ($c['tasks_submitted'] ?? 0) ?> / <?= (int) ($c['tasks_total'] ?? 0) ?>
                                    </div>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="p-2 px-3 rounded-3 bg-warning-subtle border border-warning-subtle text-center">
                                    <div class="text-muted" style="font-size:0.7rem;font-weight:700;">KEHADIRAN</div>
                                    <div class="fs-5 fw-bold text-dark"><?= (int) $c['attended_sessions'] ?> Sesi</div>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between align-items-center p-2 px-3 rounded-3 bg-light border small mb-3">
                            <span class="text-muted">Predikat Sertifikat:</span>
                            <strong class="text-primary"><?= e($predicate) ?></strong>
                        </div>

                        <!-- Rincian Nilai Tugas Mandiri per Pertemuan -->
                        <div class="mb-3 flex-grow-1">
                            <div class="small fw-bold text-dark mb-2">
                                <i class="bi bi-list-check text-primary me-1"></i>Rincian Nilai Tugas Mandiri per Pertemuan:
                            </div>
                            <?php if (empty($tasks)): ?>
                                <div class="small text-muted fst-italic p-2 rounded-3 bg-light border">
                                    Tugas Mandiri sedang berjalan. Nilai tiap pertemuan otomatis terakumulasi di sini.
                                </div>
                            <?php else: ?>
                                <div class="d-flex flex-wrap gap-2">
                                    <?php foreach ($tasks as $tk): ?>
                                        <div class="px-2 py-1 rounded-3 border small <?= $tk['score'] !== null ? 'bg-success-subtle border-success-subtle text-success-emphasis' : (!empty($tk['submitted_at']) ? 'bg-warning-subtle border-warning-subtle text-warning-emphasis' : 'bg-light text-muted') ?>" title="<?= e($tk['task_title']) ?>">
                                            <strong>M<?= (int) $tk['meeting_number'] ?>:</strong>
                                            <?php if ($tk['score'] !== null): ?>
                                                <strong><?= number_format((float) $tk['score'], 0) ?></strong>
                                            <?php elseif (!empty($tk['submitted_at'])): ?>
                                                <span>Review</span>
                                            <?php else: ?>
                                                <span>Belum</span>
                                            <?php endif; ?>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>
                        </div>

                        <div class="d-flex gap-2 mt-auto pt-2 border-top">
                            <a href="<?= e($dlUrl) ?>" class="btn btn-primary btn-sm fw-bold rounded-pill py-2 px-3 flex-grow-1 btn-shimmer">
                                <i class="bi bi-file-earmark-pdf-fill me-1"></i>Unduh Sertifikat Digital PDF (A4)
                            </a>
                            <a href="<?= e(url('/elearning/class/' . (int) $c['class_schedule_id'])) ?>" class="btn btn-outline-secondary btn-sm rounded-pill py-2 px-3" title="Buka Ruang Kelas & Tugas Mandiri">
                                <i class="bi bi-laptop"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
