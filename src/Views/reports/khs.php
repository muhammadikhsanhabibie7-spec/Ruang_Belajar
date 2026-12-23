<div class="card card-modern mb-4 no-print">
    <div class="card-body">
        <form method="GET" action="<?= e(url('/reports/khs')) ?>" class="row g-2 align-items-end">
            <?php if ($currentUser['role_name'] !== 'mahasiswa'): ?>
                <div class="col-md-5">
                    <label class="form-label small fw-semibold">Peserta Kursus</label>
                    <select name="student_id" class="form-select">
                        <?php foreach ($students as $st): ?>
                            <option value="<?= $st['id'] ?>" <?= ($student && (int)$student['id'] === (int)$st['id']) ? 'selected' : '' ?>>
                                <?= e($st['nim'] . ' - ' . $st['full_name'] . ' (' . $st['prodi_code'] . ')') ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            <?php endif; ?>
            <div class="col-md-4">
                <label class="form-label small fw-semibold">Periode Batch</label>
                <select name="academic_year_id" class="form-select">
                    <?php foreach ($years as $y): ?>
                        <option value="<?= $y['id'] ?>" <?= ((int)$selectedYearId === (int)$y['id']) ? 'selected' : '' ?>><?= e($y['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-primary flex-grow-1"><i class="bi bi-search me-1"></i>Tampilkan Evaluasi</button>
            </div>
        </form>
    </div>
</div>

<?php if ($student && $selectedYear): ?>
    <?php
        $batchScore100 = min(100, round(((float) ($khs['ips'] ?? 0)) * 25, 1));
        $cumScore100 = min(100, round(((float) ($transcript['ipk'] ?? 0)) * 25, 1));
    ?>
    <div class="card card-modern">
        <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div>
                <h5 class="mb-0 fw-bold">REKAP EVALUASI TUGAS MANDIRI PER BATCH</h5>
                <small class="text-muted"><?= e($selectedYear['name']) ?></small>
            </div>
            <div class="d-flex gap-2 no-print">
                <a href="<?= e(url('/certificates?student_id=' . $student['id'])) ?>" class="btn btn-sm btn-primary"><i class="bi bi-award-fill me-1"></i>Sertifikat Digital</a>
                <button type="button" class="btn btn-sm btn-outline-secondary" onclick="window.print()"><i class="bi bi-printer me-1"></i>Cetak</button>
                <a href="<?= e(url('/reports/khs/pdf?student_id=' . $student['id'] . '&academic_year_id=' . $selectedYear['id'])) ?>" class="btn btn-sm btn-danger"><i class="bi bi-file-earmark-pdf me-1"></i>Download PDF</a>
                <a href="<?= e(url('/reports/khs/excel?student_id=' . $student['id'] . '&academic_year_id=' . $selectedYear['id'])) ?>" class="btn btn-sm btn-success"><i class="bi bi-file-earmark-excel me-1"></i>Download Excel</a>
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
                    <div><strong>Mentor Pembimbing:</strong> <?= e($student['advisor_name'] ?: '-') ?></div>
                    <div><strong>Periode Batch:</strong> <?= e($selectedYear['name']) ?></div>
                    <div><strong>Skor Kompetensi Kumulatif:</strong> <span class="fw-bold text-primary"><?= number_format($cumScore100, 1) ?> / 100</span></div>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered align-middle">
                    <thead>
                    <tr><th>No</th><th>Kode Modul</th><th>Nama Modul Kursus</th><th class="text-center">Unit</th><th class="text-center">Skor Evaluasi</th><th class="text-center">Predikat</th><th class="text-center">Indeks</th><th class="text-center">Poin</th></tr>
                    </thead>
                    <tbody>
                    <?php if (empty($khs['items'])): ?>
                        <tr><td colspan="8" class="text-center text-muted py-4">Tidak ada modul kursus aktif pada periode batch ini.</td></tr>
                    <?php else: $no = 1; foreach ($khs['items'] as $it): ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><code><?= e($it['course_code']) ?></code></td>
                            <td class="fw-semibold"><?= e($it['course_name']) ?></td>
                            <td class="text-center"><?= (int)$it['credits'] ?></td>
                            <td class="text-center"><?= $it['final_numeric_score'] !== null ? number_format((float)$it['final_numeric_score'], 2) : '-' ?></td>
                            <td class="text-center fw-bold"><?= e($it['grade_letter'] ?? 'Belum Dinilai') ?></td>
                            <td class="text-center"><?= $it['grade_point'] !== null ? number_format((float)$it['grade_point'], 2) : '-' ?></td>
                            <td class="text-center"><?= $it['quality_points'] !== null ? number_format((float)$it['quality_points'], 2) : '-' ?></td>
                        </tr>
                    <?php endforeach; endif; ?>
                    </tbody>
                    <tfoot class="table-light fw-bold">
                    <tr>
                        <td colspan="3" class="text-end">Total Unit Modul / Total Poin</td>
                        <td class="text-center"><?= $khs['total_credits'] ?></td>
                        <td colspan="3" class="text-end">Rata-rata Skor Batch: <span class="text-primary"><?= number_format($batchScore100, 1) ?> / 100</span></td>
                        <td class="text-center text-primary"><?= number_format($khs['total_quality_points'], 2) ?></td>
                    </tr>
                    </tfoot>
                </table>
            </div>

            <div class="mt-3 small text-muted">
                <strong>Catatan Nonformal:</strong> Seluruh hasil evaluasi Tugas Mandiri &amp; Proyek Akhir dirangkum otomatis ke dalam <strong>Sertifikat Kompetensi Digital PDF</strong>.
            </div>
        </div>
    </div>
<?php else: ?>
    <div class="alert alert-warning">Data peserta belum tersedia untuk ditampilkan.</div>
<?php endif; ?>
