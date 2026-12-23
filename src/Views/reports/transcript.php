<?php if ($currentUser['role_name'] !== 'mahasiswa'): ?>
<div class="card card-modern mb-4 no-print">
    <div class="card-body">
        <form method="GET" action="<?= e(url('/reports/transcript')) ?>" class="row g-2 align-items-end">
            <div class="col-md-6">
                <label class="form-label small fw-semibold">Pilih Peserta Kursus</label>
                <select name="student_id" class="form-select">
                    <?php foreach ($students as $st): ?>
                        <option value="<?= $st['id'] ?>" <?= ($student && (int)$student['id'] === (int)$st['id']) ? 'selected' : '' ?>>
                            <?= e($st['nim'] . ' - ' . $st['full_name'] . ' (' . $st['prodi_code'] . ')') ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-primary"><i class="bi bi-search me-1"></i>Tampilkan Ringkasan</button>
            </div>
        </form>
    </div>
</div>
<?php endif; ?>

<?php if ($student): ?>
<?php $cumScore100 = min(100, round(((float) ($transcript['ipk'] ?? 0)) * 25, 1)); ?>
<div class="card card-modern">
    <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <h5 class="mb-0 fw-bold">RINGKASAN KOMPETENSI &amp; EVALUASI SERTIFIKAT NONFORMAL</h5>
            <small class="text-muted"><?= e($student['prodi_name']) ?> &bull; <?= e($student['faculty']) ?></small>
        </div>
        <div class="d-flex gap-2 no-print">
            <a href="<?= e(url('/certificates?student_id=' . $student['id'])) ?>" class="btn btn-sm btn-primary"><i class="bi bi-award-fill me-1"></i>Sertifikat Digital PDF</a>
            <button type="button" class="btn btn-sm btn-outline-secondary" onclick="window.print()"><i class="bi bi-printer me-1"></i>Cetak</button>
            <a href="<?= e(url('/reports/transcript/pdf?student_id=' . $student['id'])) ?>" class="btn btn-sm btn-danger"><i class="bi bi-file-earmark-pdf me-1"></i>Download PDF</a>
            <a href="<?= e(url('/reports/transcript/excel?student_id=' . $student['id'])) ?>" class="btn btn-sm btn-success"><i class="bi bi-file-earmark-excel me-1"></i>Download Excel</a>
        </div>
    </div>
    <div class="card-body">
        <div class="row g-2 mb-4 small bg-light p-3 rounded-3 border">
            <div class="col-md-6">
                <div><strong>ID Peserta:</strong> <code><?= e($student['nim']) ?></code></div>
                <div><strong>Nama Peserta:</strong> <?= e($student['full_name']) ?></div>
                <div><strong>Akademi / Jalur Skill:</strong> <?= e($student['prodi_name']) ?></div>
            </div>
            <div class="col-md-6">
                <div><strong>Total Unit Modul Lulus:</strong> <?= $transcript['passed_credits'] ?> / <?= $transcript['total_credits'] ?> Unit</div>
                <div><strong>Skor Kompetensi Kumulatif:</strong> <span class="fw-bold text-primary fs-6"><?= number_format($cumScore100, 1) ?> / 100</span></div>
                <div><strong>Predikat Sertifikat:</strong> <span class="badge bg-primary-subtle text-primary-emphasis"><?= e($transcript['predicate']) ?></span></div>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered align-middle">
                <thead>
                <tr><th>No</th><th>Kode Modul</th><th>Nama Modul Kursus</th><th class="text-center">Level</th><th class="text-center">Unit</th><th class="text-center">Skor</th><th class="text-center">Predikat</th><th class="text-center">Indeks</th><th class="text-center">Poin</th></tr>
                </thead>
                <tbody>
                <?php if (empty($transcript['courses'])): ?>
                    <tr><td colspan="9" class="text-center text-muted py-4">Belum ada modul kursus yang memiliki skor evaluasi.</td></tr>
                <?php else: $no = 1; foreach ($transcript['courses'] as $c): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><code><?= e($c['course_code']) ?></code></td>
                        <td class="fw-semibold"><?= e($c['course_name']) ?></td>
                        <td class="text-center">L<?= min(4, max(1, (int) ceil(((int)$c['semester_recommended']) / 2))) ?></td>
                        <td class="text-center"><?= (int)$c['credits'] ?></td>
                        <td class="text-center"><?= number_format((float)$c['final_numeric_score'], 2) ?></td>
                        <td class="text-center fw-bold"><?= e($c['grade_letter']) ?></td>
                        <td class="text-center"><?= number_format((float)$c['grade_point'], 2) ?></td>
                        <td class="text-center"><?= number_format((float)$c['quality_points'], 2) ?></td>
                    </tr>
                <?php endforeach; endif; ?>
                </tbody>
                <tfoot class="table-light fw-bold">
                <tr>
                    <td colspan="4" class="text-end">Total Unit Modul / Total Poin</td>
                    <td class="text-center"><?= $transcript['total_credits'] ?></td>
                    <td colspan="3" class="text-end">Skor Kompetensi Rata-rata: <span class="text-primary"><?= number_format($cumScore100, 1) ?> / 100</span></td>
                    <td class="text-center text-primary"><?= number_format($transcript['total_quality_points'], 2) ?></td>
                </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>
<?php endif; ?>
