<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
    <p class="text-muted mb-0">Rekapitulasi SKS lulus, IPK kumulatif, dan predikat akademik seluruh mahasiswa.</p>
    <a href="<?= e(url('/reports/academic-summary/excel')) ?>" class="btn btn-success btn-sm"><i class="bi bi-file-earmark-excel me-1"></i>Download Rekap Excel (.xlsx)</a>
</div>

<div class="card card-modern">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
            <tr><th>NIM</th><th>Nama Mahasiswa</th><th>Prodi</th><th>Angkatan / Sem</th><th>SKS Lulus</th><th>IPK</th><th>Predikat</th><th>Status</th><th class="text-end">Dokumen</th></tr>
            </thead>
            <tbody>
            <?php foreach ($rows as $r): ?>
                <tr>
                    <td><code><?= e($r['nim']) ?></code></td>
                    <td class="fw-semibold"><?= e($r['full_name']) ?></td>
                    <td><span class="badge bg-light text-dark border"><?= e($r['prodi_code']) ?></span></td>
                    <td><?= (int)$r['entry_year'] ?> / Sem. <?= (int)$r['current_semester'] ?></td>
                    <td><?= (int)$r['total_credits'] ?> SKS</td>
                    <td class="fw-bold text-primary"><?= number_format((float)$r['ipk'], 2) ?></td>
                    <td><small><?= e($r['predicate']) ?></small></td>
                    <td><span class="badge bg-<?= $r['status'] === 'aktif' ? 'success' : 'secondary' ?>-subtle text-<?= $r['status'] === 'aktif' ? 'success' : 'secondary' ?>-emphasis"><?= strtoupper(e($r['status'])) ?></span></td>
                    <td class="text-end text-nowrap">
                        <a href="<?= e(url('/reports/khs?student_id=' . $r['id'])) ?>" class="btn btn-sm btn-outline-primary">KHS</a>
                        <a href="<?= e(url('/reports/transcript?student_id=' . $r['id'])) ?>" class="btn btn-sm btn-outline-dark">Transkrip</a>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
