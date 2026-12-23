<div class="mb-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
    <a href="<?= e(url('/grades')) ?>" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left me-1"></i>Daftar Kelas</a>
    <a href="<?= e(url('/grades/class/' . $schedule['id'] . '/excel')) ?>" class="btn btn-success btn-sm"><i class="bi bi-file-earmark-excel me-1"></i>Download Nilai Excel (.xlsx)</a>
</div>

<div class="card card-modern">
    <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
        <span><i class="bi bi-calculator text-primary me-2"></i><?= e($schedule['course_code'] . ' - ' . $schedule['course_name']) ?> (Kelas <?= e($schedule['class_name']) ?>)</span>
        <span class="small text-muted">Bobot Evaluasi Sertifikat: Tugas Mandiri 20% &bull; Kuis 15% &bull; Praktik 30% &bull; Proyek Akhir 35%</span>
    </div>
    <div class="card-body">
        <?php if (empty($students)): ?>
            <div class="alert alert-warning mb-0">Belum ada peserta kursus aktif pada kelas ini.</div>
        <?php else: ?>
            <form method="POST" action="<?= e(url('/grades/class/' . $schedule['id'])) ?>">
                <?= csrf_field() ?>
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead>
                        <tr>
                            <th>ID Peserta</th>
                            <th>Nama Peserta</th>
                            <th style="width:115px;">Tugas Mandiri (20%)</th>
                            <th style="width:105px;">Kuis (15%)</th>
                            <th style="width:110px;">Praktik (30%)</th>
                            <th style="width:120px;">Proyek Akhir (35%)</th>
                            <th class="text-center">Skor</th>
                            <th class="text-center">Predikat</th>
                            <th class="text-center">Indeks</th>
                            <th class="text-center">Status</th>
                        </tr>
                        </thead>
                        <tbody>
                        <?php foreach ($students as $st): ?>
                            <?php
                            $locked = ((int)($st['is_finalized'] ?? 0) === 1) && $currentUser['role_name'] !== 'admin_akademik';
                            $disabledAttr = (!$canEdit || $locked) ? 'disabled' : '';
                            ?>
                            <tr>
                                <td><code><?= e($st['nim']) ?></code></td>
                                <td class="fw-semibold"><?= e($st['full_name']) ?></td>
                                <td><input type="number" step="0.01" min="0" max="100" class="form-control form-control-sm grade-comp-input" data-comp="assignment" name="grades[<?= (int)$st['krs_detail_id'] ?>][assignment_score]" value="<?= e($st['assignment_score'] ?? 0) ?>" <?= $disabledAttr ?>></td>
                                <td><input type="number" step="0.01" min="0" max="100" class="form-control form-control-sm grade-comp-input" data-comp="quiz" name="grades[<?= (int)$st['krs_detail_id'] ?>][quiz_score]" value="<?= e($st['quiz_score'] ?? 0) ?>" <?= $disabledAttr ?>></td>
                                <td><input type="number" step="0.01" min="0" max="100" class="form-control form-control-sm grade-comp-input" data-comp="midterm" name="grades[<?= (int)$st['krs_detail_id'] ?>][midterm_score]" value="<?= e($st['midterm_score'] ?? 0) ?>" <?= $disabledAttr ?>></td>
                                <td><input type="number" step="0.01" min="0" max="100" class="form-control form-control-sm grade-comp-input" data-comp="final" name="grades[<?= (int)$st['krs_detail_id'] ?>][final_score]" value="<?= e($st['final_score'] ?? 0) ?>" <?= $disabledAttr ?>></td>
                                <td class="text-center fw-bold grade-numeric-preview"><?= $st['final_numeric_score'] !== null ? number_format((float)$st['final_numeric_score'], 2) : '0.00' ?></td>
                                <td class="text-center"><span class="badge bg-primary grade-letter-preview"><?= e($st['grade_letter'] ?? 'E') ?></span></td>
                                <td class="text-center grade-point-preview"><?= $st['grade_point'] !== null ? number_format((float)$st['grade_point'], 2) : '0.00' ?></td>
                                <td class="text-center">
                                    <?= ((int)($st['is_finalized'] ?? 0) === 1) ? '<span class="badge bg-success">Final</span>' : '<span class="badge bg-secondary-subtle text-secondary-emphasis">Draft</span>' ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <?php if ($canEdit): ?>
                    <div class="mt-3 d-flex gap-2 flex-wrap">
                        <button type="submit" name="action_type" value="draft" class="btn btn-primary"><i class="bi bi-save me-1"></i>Simpan sebagai Draft</button>
                        <button type="submit" name="action_type" value="finalize" class="btn btn-success" onclick="return confirm('Finalisasi skor kelas ini? Skor yang sudah final akan terkunci untuk tutor dan siap dicetak ke Sertifikat Digital.');">
                            <i class="bi bi-lock-fill me-1"></i>Simpan &amp; Finalisasi Skor Sertifikat
                        </button>
                    </div>
                <?php endif; ?>
            </form>
        <?php endif; ?>
    </div>
</div>
