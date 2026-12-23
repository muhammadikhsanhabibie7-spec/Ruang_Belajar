<div class="d-flex justify-content-between align-items-center mb-3">
    <p class="text-muted mb-0">Daftar Akademi, Jalur Skill UP SKILLING Nonformal, dan Kepala Akademi aktif.</p>
    <?php if ($currentUser['role_name'] === 'admin_akademik'): ?>
        <a href="<?= e(url('/study-programs/create')) ?>" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg me-1"></i>Tambah Jalur Skill</a>
    <?php endif; ?>
</div>

<div class="card card-modern">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
            <tr><th>Kode</th><th>Nama Akademi / Jalur Skill</th><th>Kategori</th><th>Divisi Akademi</th><th>Klasifikasi</th><th>Kepala Akademi</th><th>Statistik</th><?php if ($currentUser['role_name'] === 'admin_akademik'): ?><th class="text-end">Aksi</th><?php endif; ?></tr>
            </thead>
            <tbody>
            <?php foreach ($prodis as $p): ?>
                <?php $catLbl = match ((string) $p['degree_level']) { 'D3' => 'Foundation', 'D4' => 'Intermediate', 'S2' => 'Specialist', default => 'UP SKILLING' }; ?>
                <tr>
                    <td><span class="badge bg-primary-subtle text-primary-emphasis"><?= e($p['code']) ?></span></td>
                    <td class="fw-semibold"><?= e($p['name']) ?></td>
                    <td><span class="badge bg-info-subtle text-info-emphasis"><?= e($catLbl) ?></span></td>
                    <td><?= e($p['faculty']) ?></td>
                    <td><span class="badge bg-success-subtle text-success-emphasis"><?= e($p['accreditation']) ?></span></td>
                    <td><?= e($p['head_name'] ?: '-') ?></td>
                    <td><small class="text-muted"><?= (int) $p['student_count'] ?> Peserta &bull; <?= (int) $p['course_count'] ?> Modul</small></td>
                    <?php if ($currentUser['role_name'] === 'admin_akademik'): ?>
                        <td class="text-end text-nowrap">
                            <a href="<?= e(url('/study-programs/' . $p['id'] . '/edit')) ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                            <form method="POST" action="<?= e(url('/study-programs/' . $p['id'] . '/delete')) ?>" class="d-inline" onsubmit="return confirm('Hapus jalur skill ini?');">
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
