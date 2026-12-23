<div class="mb-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
    <a href="<?= e(url('/attendance')) ?>" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left me-1"></i>Kembali</a>
    <a href="<?= e(url('/attendance/class/' . $schedule['id'] . '/excel')) ?>" class="btn btn-success btn-sm"><i class="bi bi-file-earmark-excel me-1"></i>Download Rekap Excel (.xlsx)</a>
</div>

<div class="card card-modern">
    <div class="card-header">
        <i class="bi bi-table text-primary me-2"></i>Rekap Kehadiran: <?= e($schedule['course_code'] . ' - ' . $schedule['course_name']) ?> (Kelas <?= e($schedule['class_name']) ?>)
    </div>
    <div class="table-responsive">
        <table class="table table-bordered table-sm align-middle mb-0">
            <thead>
            <tr>
                <th>ID Peserta</th>
                <th>Nama Peserta</th>
                <?php foreach ($recap['meetings'] as $m): ?>
                    <th class="text-center">P<?= $m ?></th>
                <?php endforeach; ?>
                <th class="text-center">H</th>
                <th class="text-center">I</th>
                <th class="text-center">S</th>
                <th class="text-center">A</th>
                <th class="text-center">% Hadir</th>
                <th>Syarat Sertifikat</th>
            </tr>
            </thead>
            <tbody>
            <?php if (empty($recap['students'])): ?>
                <tr><td colspan="10" class="text-center text-muted py-4">Belum ada peserta di kelas ini.</td></tr>
            <?php else: foreach ($recap['students'] as $st): ?>
                <tr>
                    <td><code><?= e($st['nim']) ?></code></td>
                    <td class="fw-semibold"><?= e($st['full_name']) ?></td>
                    <?php foreach ($recap['meetings'] as $m): ?>
                        <?php
                        $code = match ($st['meetings'][$m] ?? null) {
                            'present' => '<span class="text-success fw-bold">H</span>',
                            'excused' => '<span class="text-info fw-bold">I</span>',
                            'sick' => '<span class="text-warning fw-bold">S</span>',
                            'absent' => '<span class="text-danger fw-bold">A</span>',
                            default => '-',
                        };
                        ?>
                        <td class="text-center"><?= $code ?></td>
                    <?php endforeach; ?>
                    <td class="text-center"><?= $st['counts']['present'] ?></td>
                    <td class="text-center"><?= $st['counts']['excused'] ?></td>
                    <td class="text-center"><?= $st['counts']['sick'] ?></td>
                    <td class="text-center"><?= $st['counts']['absent'] ?></td>
                    <td class="text-center fw-bold"><?= $st['percentage'] ?>%</td>
                    <td>
                        <?= $st['eligible_uas'] ? '<span class="badge bg-success-subtle text-success-emphasis">Memenuhi Syarat</span>' : '<span class="badge bg-danger">Peringatan (&lt;75%)</span>' ?>
                    </td>
                </tr>
            <?php endforeach; endif; ?>
            </tbody>
        </table>
    </div>
</div>
