<div class="card card-modern mb-4">
    <div class="card-body">
        <form method="GET" action="<?= e(url('/krs-validation')) ?>" class="row g-2 align-items-end">
            <div class="col-md-5">
                <label class="form-label small fw-semibold">Periode Batch</label>
                <select name="academic_year_id" class="form-select">
                    <?php foreach ($years as $y): ?>
                        <option value="<?= $y['id'] ?>" <?= ((int)$filters['academic_year_id'] === (int)$y['id']) ? 'selected' : '' ?>><?= e($y['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label small fw-semibold">Status Pendaftaran Kelas</label>
                <select name="status" class="form-select">
                    <option value="">Semua Status</option>
                    <?php foreach (['submitted' => 'Menunggu Verifikasi', 'approved' => 'Disetujui', 'revision' => 'Perlu Revisi', 'draft' => 'Draft', 'rejected' => 'Ditolak'] as $k => $v): ?>
                        <option value="<?= $k ?>" <?= ($filters['status'] === $k) ? 'selected' : '' ?>><?= $v ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-primary w-100"><i class="bi bi-funnel me-1"></i>Tampilkan</button>
            </div>
        </form>
    </div>
</div>

<div class="card card-modern">
    <div class="card-header"><i class="bi bi-patch-check text-primary me-2"></i>Daftar Verifikasi Pendaftaran Kelas Peserta (<?= count($krsList) ?>)</div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
            <tr><th>ID Peserta</th><th>Nama Peserta</th><th>Jalur / Tahap</th><th>Mentor Pembimbing</th><th>Unit Modul</th><th>Status</th><th>Tgl Pengajuan</th><th class="text-end">Aksi</th></tr>
            </thead>
            <tbody>
            <?php if (empty($krsList)): ?>
                <tr><td colspan="8" class="text-center text-muted py-4">Tidak ada data pendaftaran kelas untuk filter yang dipilih.</td></tr>
            <?php else: foreach ($krsList as $k): ?>
                <tr>
                    <td><code><?= e($k['nim']) ?></code></td>
                    <td class="fw-semibold"><?= e($k['student_name']) ?></td>
                    <td><span class="badge bg-light text-dark border"><?= e($k['prodi_code']) ?></span> T.<?= (int)$k['current_semester'] ?></td>
                    <td><?= e($k['advisor_name'] ?: '-') ?></td>
                    <td><?= (int)$k['total_credits'] ?> Unit</td>
                    <td><?= krs_status_badge($k['status']) ?></td>
                    <td><small class="text-muted"><?= e($k['submitted_at'] ?: '-') ?></small></td>
                    <td class="text-end">
                        <a href="<?= e(url('/krs-validation/' . $k['id'])) ?>" class="btn btn-sm btn-primary">
                            <?= $k['status'] === 'submitted' ? 'Periksa &amp; Verifikasi' : 'Detail' ?>
                        </a>
                    </td>
                </tr>
            <?php endforeach; endif; ?>
            </tbody>
        </table>
    </div>
</div>
