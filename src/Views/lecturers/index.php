<div class="card card-modern mb-4">
    <div class="card-body">
        <form method="GET" action="<?= e(url('/lecturers')) ?>" class="row g-2 align-items-end">
            <div class="col-md-5">
                <label class="form-label small fw-semibold">Cari Tutor / Mentor</label>
                <input type="text" name="q" class="form-control" placeholder="ID Tutor, Nama, atau Keahlian..." value="<?= e($filters['q']) ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label small fw-semibold">Bidang Akademi</label>
                <select name="prodi_id" class="form-select">
                    <option value="">Semua Akademi / Jalur</option>
                    <?php foreach ($prodis as $p): ?>
                        <option value="<?= $p['id'] ?>" <?= ((int)$filters['prodi_id'] === (int)$p['id']) ? 'selected' : '' ?>><?= e($p['code'] . ' - ' . $p['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-primary flex-grow-1"><i class="bi bi-search me-1"></i>Filter</button>
                <?php if ($currentUser['role_name'] === 'admin_akademik'): ?>
                    <a href="<?= e(url('/lecturers/create')) ?>" class="btn btn-success"><i class="bi bi-plus-lg"></i> Tambah</a>
                <?php endif; ?>
            </div>
        </form>
    </div>
</div>

<div class="card card-modern">
    <div class="card-header"><i class="bi bi-person-badge text-primary me-2"></i>Daftar Tim Tutor &amp; Mentor (<?= count($lecturers) ?> tutor)</div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
            <tr><th>ID Tutor</th><th>Nama &amp; Keahlian</th><th>Bidang</th><th>Peran Pengajar</th><th>Peserta Bimbingan</th><th>Status</th><th class="text-end">Aksi</th></tr>
            </thead>
            <tbody>
            <?php foreach ($lecturers as $l): ?>
                <tr>
                    <td><code><?= e($l['nidn']) ?></code></td>
                    <td>
                        <div class="fw-semibold"><?= e($l['full_name']) ?></div>
                        <small class="text-muted"><?= e($l['specialization'] ?: $l['email']) ?></small>
                    </td>
                    <td><span class="badge bg-light text-dark border"><?= e($l['prodi_code']) ?></span></td>
                    <td>
                        <div><?= e($l['academic_rank']) ?></div>
                        <?= role_label_badge($l['role_name']) ?>
                    </td>
                    <td><?= (int) $l['advisee_count'] ?> Peserta</td>
                    <td><span class="badge bg-<?= $l['status'] === 'aktif' ? 'success' : 'secondary' ?>-subtle text-<?= $l['status'] === 'aktif' ? 'success' : 'secondary' ?>-emphasis"><?= strtoupper(e($l['status'])) ?></span></td>
                    <td class="text-end text-nowrap">
                        <a href="<?= e(url('/lecturers/' . $l['id'])) ?>" class="btn btn-sm btn-outline-secondary"><i class="bi bi-eye"></i></a>
                        <?php if ($currentUser['role_name'] === 'admin_akademik'): ?>
                            <a href="<?= e(url('/lecturers/' . $l['id'] . '/edit')) ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                            <form method="POST" action="<?= e(url('/lecturers/' . $l['id'] . '/delete')) ?>" class="d-inline" onsubmit="return confirm('Hapus data tutor ini?');">
                                <?= csrf_field() ?>
                                <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                            </form>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
