<div class="d-flex justify-content-between align-items-center mb-3">
    <p class="text-muted mb-0">Kelola ruang kelas virtual, studio live webinar, lab praktik, dan kapasitas ruang workshop.</p>
    <?php if ($currentUser['role_name'] === 'admin_akademik'): ?>
        <a href="<?= e(url('/rooms/create')) ?>" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg me-1"></i>Tambah Ruang Kelas</a>
    <?php endif; ?>
</div>

<div class="card card-modern">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
            <tr><th>Kode</th><th>Nama Ruang / Studio</th><th>Lokasi / Platform</th><th>Tipe</th><th>Kapasitas</th><th>Fasilitas</th><th>Status</th>
                <?php if ($currentUser['role_name'] === 'admin_akademik'): ?><th class="text-end">Aksi</th><?php endif; ?>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($rooms as $r): ?>
                <tr>
                    <td><code><?= e($r['code']) ?></code></td>
                    <td class="fw-semibold"><?= e($r['name']) ?></td>
                    <td><?= e($r['building']) ?> (Lt. <?= (int) $r['floor'] ?>)</td>
                    <td><span class="badge bg-info-subtle text-info-emphasis"><?= e($r['room_type']) ?></span></td>
                    <td><?= (int) $r['capacity'] ?> kursi</td>
                    <td><small class="text-muted"><?= e($r['facilities'] ?: '-') ?></small></td>
                    <td><?= (int)$r['is_active'] === 1 ? '<span class="badge bg-success-subtle text-success-emphasis">Aktif</span>' : '<span class="badge bg-secondary-subtle text-secondary-emphasis">Nonaktif</span>' ?></td>
                    <?php if ($currentUser['role_name'] === 'admin_akademik'): ?>
                        <td class="text-end text-nowrap">
                            <a href="<?= e(url('/rooms/' . $r['id'] . '/edit')) ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                            <form method="POST" action="<?= e(url('/rooms/' . $r['id'] . '/delete')) ?>" class="d-inline" onsubmit="return confirm('Hapus ruangan ini?');">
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
