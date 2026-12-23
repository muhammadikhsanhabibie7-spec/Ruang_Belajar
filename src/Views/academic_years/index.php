<div class="d-flex justify-content-between align-items-center mb-3">
    <p class="text-muted mb-0">Pengaturan periode batch kursus nonformal UP SKILLING dan jadwal pendaftaran kelas peserta.</p>
    <?php if ($currentUser['role_name'] === 'admin_akademik'): ?>
        <a href="<?= e(url('/academic-years/create')) ?>" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg me-1"></i>Tambah Periode Batch</a>
    <?php endif; ?>
</div>

<div class="card card-modern">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
            <tr><th>Kode</th><th>Nama Periode Batch</th><th>Gelombang</th><th>Periode Belajar</th><th>Periode Pendaftaran</th><th>Status</th>
                <?php if ($currentUser['role_name'] === 'admin_akademik'): ?><th class="text-end">Aksi</th><?php endif; ?>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($years as $y): ?>
                <?php $batchLbl = match ((string) $y['semester_type']) { 'Ganjil' => 'Batch Reguler 1', 'Genap' => 'Batch Reguler 2', 'Pendek' => 'Batch Akselerasi', default => (string) $y['semester_type'] }; ?>
                <tr class="<?= (int)$y['is_active'] === 1 ? 'table-primary bg-opacity-25' : '' ?>">
                    <td><code><?= e($y['code']) ?></code></td>
                    <td class="fw-semibold"><?= e($y['name']) ?></td>
                    <td><?= e($batchLbl) ?></td>
                    <td><small><?= e(format_date_id($y['start_date'])) ?> &ndash; <?= e(format_date_id($y['end_date'])) ?></small></td>
                    <td><small><?= e(format_date_id($y['krs_start_date'])) ?> &ndash; <?= e(format_date_id($y['krs_end_date'])) ?></small></td>
                    <td>
                        <?php if ((int)$y['is_active'] === 1): ?>
                            <span class="badge bg-success"><i class="bi bi-check-circle me-1"></i>AKTIF</span>
                        <?php else: ?>
                            <span class="badge bg-secondary-subtle text-secondary-emphasis">Arsip</span>
                        <?php endif; ?>
                    </td>
                    <?php if ($currentUser['role_name'] === 'admin_akademik'): ?>
                        <td class="text-end text-nowrap">
                            <?php if ((int)$y['is_active'] !== 1): ?>
                                <form method="POST" action="<?= e(url('/academic-years/' . $y['id'] . '/activate')) ?>" class="d-inline">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="btn btn-sm btn-success" title="Jadikan Aktif"><i class="bi bi-check2-circle me-1"></i>Aktifkan</button>
                                </form>
                            <?php endif; ?>
                            <a href="<?= e(url('/academic-years/' . $y['id'] . '/edit')) ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                            <?php if ((int)$y['is_active'] !== 1): ?>
                                <form method="POST" action="<?= e(url('/academic-years/' . $y['id'] . '/delete')) ?>" class="d-inline" onsubmit="return confirm('Hapus periode batch ini?');">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                </form>
                            <?php endif; ?>
                        </td>
                    <?php endif; ?>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
