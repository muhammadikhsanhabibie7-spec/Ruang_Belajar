<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
    <p class="text-muted mb-0">Rekapitulasi unit modul lulus, skor evaluasi tugas mandiri, dan predikat sertifikat seluruh peserta kursus nonformal.</p>
    <a href="<?= e(url('/reports/academic-summary/excel')) ?>" class="btn btn-success btn-sm"><i class="bi bi-file-earmark-excel me-1"></i>Download Rekap Excel (.xlsx)</a>
</div>

<div class="card card-modern">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
            <tr><th>ID Peserta</th><th>Nama Peserta</th><th>Jalur Skill</th><th>Gabung / Tahap</th><th>Unit Lulus</th><th>Skor (/100)</th><th>Predikat Sertifikat</th><th>Status</th><th class="text-end">Dokumen</th></tr>
            </thead>
            <tbody>
            <?php foreach ($rows as $r): ?>
                <tr>
                    <td><code><?= e($r['nim']) ?></code></td>
                    <td class="fw-semibold"><?= e($r['full_name']) ?></td>
                    <td><span class="badge bg-light text-dark border"><?= e($r['prodi_code']) ?></span></td>
                    <td><?= (int)$r['entry_year'] ?> / T.<?= (int)$r['current_semester'] ?></td>
                    <td><?= (int)$r['total_credits'] ?> Unit</td>
                    <td class="fw-bold text-primary"><?= number_format(min(100, round(((float)$r['ipk']) * 25, 1)), 1) ?></td>
                    <td><small><?= e($r['predicate']) ?></small></td>
                    <td><span class="badge bg-<?= $r['status'] === 'aktif' ? 'success' : 'secondary' ?>-subtle text-<?= $r['status'] === 'aktif' ? 'success' : 'secondary' ?>-emphasis"><?= strtoupper(e($r['status'])) ?></span></td>
                    <td class="text-end text-nowrap">
                        <a href="<?= e(url('/certificates?student_id=' . $r['id'])) ?>" class="btn btn-sm btn-outline-primary">Sertifikat</a>
                        <a href="<?= e(url('/reports/transcript?student_id=' . $r['id'])) ?>" class="btn btn-sm btn-outline-dark">Evaluasi</a>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
