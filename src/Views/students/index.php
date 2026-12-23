<div class="card card-modern mb-4">
    <div class="card-body">
        <form method="GET" action="<?= e(url('/students')) ?>" class="row g-2 align-items-end">
            <div class="col-md-3">
                <label class="form-label small fw-semibold">Cari Peserta</label>
                <input type="text" name="q" class="form-control" placeholder="ID Peserta, Nama, atau Email..." value="<?= e($filters['q']) ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-semibold">Akademi / Jalur Skill</label>
                <select name="prodi_id" class="form-select" <?= ($currentUser['role_name'] === 'kaprodi') ? 'disabled' : '' ?>>
                    <option value="">Semua Akademi / Jalur</option>
                    <?php foreach ($prodis as $p): ?>
                        <option value="<?= $p['id'] ?>" <?= ((int)$filters['prodi_id'] === (int)$p['id']) ? 'selected' : '' ?>>
                            <?= e($p['code'] . ' - ' . $p['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-semibold">Status</label>
                <select name="status" class="form-select">
                    <option value="">Semua Status</option>
                    <?php foreach (['aktif' => 'Aktif', 'cuti' => 'Jeda', 'lulus' => 'Tersertifikasi', 'nonaktif' => 'Nonaktif'] as $st => $stLbl): ?>
                        <option value="<?= $st ?>" <?= ($filters['status'] === $st) ? 'selected' : '' ?>><?= e($stLbl) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary text-nowrap"><i class="bi bi-search me-1"></i>Filter</button>
                <a href="<?= e(url('/students/export-excel')) ?>" class="btn btn-outline-success text-nowrap" title="Export Excel"><i class="bi bi-file-earmark-excel"></i></a>
                <?php if ($currentUser['role_name'] === 'admin_akademik'): ?>
                    <a href="<?= e(url('/students/create')) ?>" class="btn btn-success text-nowrap"><i class="bi bi-plus-lg"></i> Tambah</a>
                <?php endif; ?>
            </div>
        </form>
    </div>
</div>

<div class="card card-modern">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="bi bi-people text-primary me-2"></i>Daftar Peserta Kursus Nonformal (<?= count($students) ?> peserta)</span>
    </div>
    <div class="table-responsive">
        <table class="table table-hover table-sm align-middle mb-0">
            <thead>
            <tr>
                <th>ID Peserta</th>
                <th>Nama Peserta</th>
                <th>Jalur Skill</th>
                <th>Gabung / Tahap</th>
                <th>Mentor Pembimbing</th>
                <th>Status</th>
                <th class="text-end">Aksi</th>
            </tr>
            </thead>
            <tbody>
            <?php if (empty($students)): ?>
                <tr><td colspan="7" class="text-center text-muted py-4">Tidak ada data peserta yang sesuai filter.</td></tr>
            <?php else: foreach ($students as $s): ?>
                <tr>
                    <td><code><?= e($s['nim']) ?></code></td>
                    <td>
                        <div class="fw-semibold"><?= e($s['full_name']) ?></div>
                        <small class="text-muted"><?= e($s['email']) ?></small>
                    </td>
                    <td><span class="badge bg-light text-dark border" title="<?= e($s['prodi_name']) ?>"><?= e($s['prodi_code']) ?></span></td>
                    <td class="text-nowrap"><?= (int) $s['entry_year'] ?> / T.<?= (int) $s['current_semester'] ?></td>
                    <td><small><?= e($s['advisor_name'] ?: '-') ?></small></td>
                    <td>
                        <?php
                        $badge = match($s['status']) { 'aktif' => 'success', 'cuti' => 'warning', 'lulus' => 'info', default => 'secondary' };
                        $stText = match($s['status']) { 'aktif' => 'AKTIF', 'cuti' => 'JEDA', 'lulus' => 'TERSERTIFIKASI', default => strtoupper((string) $s['status']) };
                        ?>
                        <span class="badge bg-<?= $badge ?>-subtle text-<?= $badge ?>-emphasis"><?= e($stText) ?></span>
                    </td>
                    <td class="text-end text-nowrap">
                        <a href="<?= e(url('/students/' . $s['id'])) ?>" class="btn btn-sm btn-outline-secondary" title="Detail"><i class="bi bi-eye"></i></a>
                        <?php if ($currentUser['role_name'] === 'admin_akademik'): ?>
                            <a href="<?= e(url('/students/' . $s['id'] . '/edit')) ?>" class="btn btn-sm btn-outline-primary" title="Edit"><i class="bi bi-pencil"></i></a>
                            <form method="POST" action="<?= e(url('/students/' . $s['id'] . '/delete')) ?>" class="d-inline" onsubmit="return confirm('Hapus data peserta ini beserta akunnya?');">
                                <?= csrf_field() ?>
                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus"><i class="bi bi-trash"></i></button>
                            </form>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; endif; ?>
            </tbody>
        </table>
    </div>
</div>
