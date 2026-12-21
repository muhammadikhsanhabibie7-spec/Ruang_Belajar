<div class="mb-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
    <a href="<?= e(url('/students')) ?>" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left me-1"></i>Daftar Mahasiswa</a>
    <div class="d-flex gap-2">
        <a href="<?= e(url('/reports/khs?student_id=' . $student['id'])) ?>" class="btn btn-outline-primary btn-sm"><i class="bi bi-file-earmark-bar-graph me-1"></i>Lihat KHS</a>
        <a href="<?= e(url('/reports/transcript?student_id=' . $student['id'])) ?>" class="btn btn-primary btn-sm"><i class="bi bi-file-earmark-text me-1"></i>Lihat Transkrip</a>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-5">
        <div class="card card-modern">
            <div class="card-header"><i class="bi bi-person-lines-fill text-primary me-2"></i>Biodata Akademik Mahasiswa</div>
            <div class="card-body">
                <table class="table table-sm table-borderless mb-0">
                    <tr><th class="text-muted" style="width:40%;">NIM</th><td><code><?= e($student['nim']) ?></code></td></tr>
                    <tr><th class="text-muted">Nama Lengkap</th><td class="fw-bold"><?= e($student['full_name']) ?></td></tr>
                    <tr><th class="text-muted">Program Studi</th><td><?= e($student['degree_level'] . ' ' . $student['prodi_name']) ?></td></tr>
                    <tr><th class="text-muted">Angkatan / Semester</th><td><?= (int) $student['entry_year'] ?> / Semester <?= (int) $student['current_semester'] ?></td></tr>
                    <tr><th class="text-muted">Dosen Wali</th><td><?= e($student['advisor_name'] ?: '-') ?></td></tr>
                    <tr><th class="text-muted">Email</th><td><?= e($student['email']) ?></td></tr>
                    <tr><th class="text-muted">Telepon</th><td><?= e($student['phone'] ?: '-') ?></td></tr>
                    <tr><th class="text-muted">Alamat</th><td><?= e($student['address'] ?: '-') ?></td></tr>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-7">
        <div class="card card-modern">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-award text-primary me-2"></i>Ringkasan Capaian Akademik</span>
                <span class="badge bg-primary fs-6">IPK: <?= number_format($transcript['ipk'], 2) ?></span>
            </div>
            <div class="card-body">
                <div class="row g-3 mb-3 text-center">
                    <div class="col-4"><div class="p-3 bg-light rounded-3"><div class="small text-muted">SKS Tempuh</div><div class="fs-5 fw-bold"><?= $transcript['total_credits'] ?></div></div></div>
                    <div class="col-4"><div class="p-3 bg-light rounded-3"><div class="small text-muted">SKS Lulus</div><div class="fs-5 fw-bold text-success"><?= $transcript['passed_credits'] ?></div></div></div>
                    <div class="col-4"><div class="p-3 bg-light rounded-3"><div class="small text-muted">Predikat</div><div class="fw-bold text-primary small mt-1"><?= e($transcript['predicate']) ?></div></div></div>
                </div>

                <h6 class="fw-bold mb-2">Riwayat IPS per Semester</h6>
                <div class="table-responsive">
                    <table class="table table-sm align-middle mb-0">
                        <thead><tr><th>Tahun Akademik</th><th>SKS</th><th>Total Mutu</th><th>IPS</th></tr></thead>
                        <tbody>
                        <?php if (empty($transcript['semester_history'])): ?>
                            <tr><td colspan="4" class="text-muted text-center py-3">Belum ada riwayat nilai semester.</td></tr>
                        <?php else: foreach ($transcript['semester_history'] as $sem): ?>
                            <tr>
                                <td><?= e($sem['name']) ?></td>
                                <td><?= (int) $sem['credits'] ?> SKS</td>
                                <td><?= number_format($sem['quality_points'], 2) ?></td>
                                <td class="fw-bold text-primary"><?= number_format($sem['ips'], 2) ?></td>
                            </tr>
                        <?php endforeach; endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
