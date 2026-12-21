<div class="card card-modern mb-4">
    <div class="card-body">
        <form method="GET" action="<?= e(url('/courses')) ?>" class="row g-2 align-items-end">
            <div class="col-md-5">
                <label class="form-label small fw-semibold">Cari Mata Kuliah</label>
                <input type="text" name="q" class="form-control" placeholder="Kode atau Nama Mata Kuliah..." value="<?= e($filters['q']) ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label small fw-semibold">Program Studi</label>
                <select name="prodi_id" class="form-select" <?= ($currentUser['role_name'] === 'kaprodi') ? 'disabled' : '' ?>>
                    <option value="">Semua Program Studi</option>
                    <?php foreach ($prodis as $p): ?>
                        <option value="<?= $p['id'] ?>" <?= ((int)$filters['prodi_id'] === (int)$p['id']) ? 'selected' : '' ?>><?= e($p['code'] . ' - ' . $p['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-primary flex-grow-1"><i class="bi bi-search me-1"></i>Filter</button>
                <?php if (in_array($currentUser['role_name'], ['admin_akademik', 'kaprodi'], true)): ?>
                    <a href="<?= e(url('/courses/create')) ?>" class="btn btn-success"><i class="bi bi-plus-lg"></i> Tambah</a>
                <?php endif; ?>
            </div>
        </form>
    </div>
</div>

<div class="card card-modern">
    <div class="card-header"><i class="bi bi-book text-primary me-2"></i>Kurikulum &amp; Mata Kuliah (<?= count($courses) ?> MK)</div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
            <tr><th>Kode</th><th>Nama Mata Kuliah</th><th>Prodi</th><th>SKS</th><th>Sem</th><th>Jenis</th><th>Prasyarat</th><th>Status</th>
                <?php if (in_array($currentUser['role_name'], ['admin_akademik', 'kaprodi'], true)): ?><th class="text-end">Aksi</th><?php endif; ?>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($courses as $c): ?>
                <tr>
                    <td><code><?= e($c['code']) ?></code></td>
                    <td class="fw-semibold"><?= e($c['name']) ?></td>
                    <td><span class="badge bg-light text-dark border"><?= e($c['prodi_code']) ?></span></td>
                    <td><?= (int) $c['credits'] ?></td>
                    <td><?= (int) $c['semester_recommended'] ?></td>
                    <td><span class="badge bg-<?= $c['course_type'] === 'Wajib' ? 'primary' : 'info' ?>-subtle text-<?= $c['course_type'] === 'Wajib' ? 'primary' : 'info' ?>-emphasis"><?= e($c['course_type']) ?></span></td>
                    <td><?= $c['prereq_code'] ? '<code>' . e($c['prereq_code']) . '</code> ' . e($c['prereq_name']) : '<span class="text-muted">-</span>' ?></td>
                    <td><?= (int)$c['is_active'] === 1 ? '<span class="badge bg-success-subtle text-success-emphasis">Aktif</span>' : '<span class="badge bg-secondary-subtle text-secondary-emphasis">Nonaktif</span>' ?></td>
                    <?php if (in_array($currentUser['role_name'], ['admin_akademik', 'kaprodi'], true)): ?>
                        <td class="text-end text-nowrap">
                            <a href="<?= e(url('/courses/' . $c['id'] . '/edit')) ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                            <form method="POST" action="<?= e(url('/courses/' . $c['id'] . '/delete')) ?>" class="d-inline" onsubmit="return confirm('Hapus mata kuliah ini?');">
                                <?= csrf_field() ?>
                                <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    <?php endif; ?>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
