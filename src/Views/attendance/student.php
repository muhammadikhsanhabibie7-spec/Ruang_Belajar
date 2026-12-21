<?php if (empty($courses)): ?>
    <div class="alert alert-info">Belum ada data kehadiran pada semester aktif (pastikan KRS semester aktif Anda sudah disetujui).</div>
<?php else: ?>
    <div class="row g-4">
        <?php foreach ($courses as $c): ?>
            <div class="col-12">
                <div class="card card-modern">
                    <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
                        <div>
                            <span class="fw-bold"><code><?= e($c['course_code']) ?></code> <?= e($c['course_name']) ?></span>
                            <small class="text-muted ms-2">Kelas <?= e($c['class_name']) ?> &bull; <?= e($c['lecturer_name']) ?></small>
                        </div>
                        <span class="badge bg-<?= $c['percentage'] >= 75 ? 'success' : 'danger' ?> fs-6">
                            Kehadiran: <?= $c['percentage'] ?>%
                        </span>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-sm align-middle mb-0">
                            <thead><tr><th>Pertemuan</th><th>Tanggal</th><th>Materi / Topik</th><th>Status</th><th>Catatan</th></tr></thead>
                            <tbody>
                            <?php if (empty($c['records'])): ?>
                                <tr><td colspan="5" class="text-muted text-center py-3">Belum ada pertemuan tercatat.</td></tr>
                            <?php else: foreach ($c['records'] as $rec): ?>
                                <tr>
                                    <td>Pertemuan <?= (int) $rec['meeting_number'] ?></td>
                                    <td><?= e(format_date_id($rec['meeting_date'])) ?></td>
                                    <td><?= e($rec['topic'] ?: '-') ?></td>
                                    <td><?= attendance_status_badge($rec['status']) ?></td>
                                    <td><small class="text-muted"><?= e($rec['notes'] ?: '-') ?></small></td>
                                </tr>
                            <?php endforeach; endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
