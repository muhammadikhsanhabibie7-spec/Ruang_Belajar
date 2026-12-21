<?php
$badgeSt = static fn (string $st): string => match ($st) {
    'confirmed' => '<span class="badge bg-info-subtle text-info-emphasis border border-info-subtle">Terkonfirmasi</span>',
    'completed' => '<span class="badge bg-success-subtle text-success-emphasis border border-success-subtle">Selesai Trial</span>',
    'cancelled' => '<span class="badge bg-danger-subtle text-danger-emphasis border border-danger-subtle">Dibatalkan</span>',
    default     => '<span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle">Pending</span>',
};
?>
<div class="card card-modern">
    <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
        <span class="fw-bold"><i class="bi bi-gift-fill text-primary me-2"></i>Daftar Booking Kelas Percobaan Gratis 1-on-1 (Free Trial)</span>
        <div class="d-flex gap-2">
            <a href="<?= e(url('/trial')) ?>" target="_blank" class="btn btn-sm btn-outline-primary"><i class="bi bi-box-arrow-up-right me-1"></i>Buka Halaman Booking Publik</a>
            <span class="badge bg-primary rounded-pill d-inline-flex align-items-center px-3"><?= count($bookings) ?> Booking</span>
        </div>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
            <tr>
                <th>Kode &amp; Calon Siswa</th>
                <th>Jurusan &amp; Materi Sulit</th>
                <th>Jadwal &amp; Mode</th>
                <th>Mentor Ditugaskan</th>
                <th>Status</th>
                <th class="text-end">Tindak Lanjut</th>
            </tr>
            </thead>
            <tbody>
            <?php if (empty($bookings)): ?>
                <tr><td colspan="6" class="text-center text-muted py-4">Belum ada booking kelas percobaan gratis.</td></tr>
            <?php else: foreach ($bookings as $b): ?>
                <tr>
                    <td>
                        <code><?= e($b['booking_code']) ?></code>
                        <div class="fw-semibold"><?= e($b['full_name']) ?></div>
                        <small class="text-muted"><?= e($b['campus_origin']) ?> &bull; <?= e($b['phone']) ?></small>
                    </td>
                    <td class="small">
                        <span class="badge bg-primary-subtle text-primary"><?= e($b['prodi_code']) ?></span>
                        <strong><?= e($b['degree_level'] . ' ' . $b['prodi_name']) ?></strong>
                        <div class="text-secondary mt-1"><?= e($b['difficult_topic']) ?> <span class="badge bg-light text-dark border"><?= e($b['skill_level']) ?></span></div>
                    </td>
                    <td class="small">
                        <div class="fw-semibold"><?= e(format_date_id($b['preferred_date'])) ?></div>
                        <div><?= e($b['preferred_time']) ?> &bull; <?= e($b['learning_mode']) ?></div>
                    </td>
                    <td class="small"><?= e($b['mentor_name'] ?? 'Belum ditentukan') ?></td>
                    <td>
                        <?= $badgeSt((string) $b['status']) ?>
                        <?php if (!empty($b['mentor_notes'])): ?>
                            <div class="small text-muted mt-1"><?= e($b['mentor_notes']) ?></div>
                        <?php endif; ?>
                    </td>
                    <td class="text-end">
                        <form method="POST" action="<?= e(url('/trials/' . (int) $b['id'] . '/status')) ?>" class="d-inline-flex gap-1 align-items-center">
                            <?= csrf_field() ?>
                            <select name="status" class="form-select form-select-sm" style="width:125px;">
                                <?php foreach (['pending' => 'Pending', 'confirmed' => 'Konfirmasi', 'completed' => 'Selesai', 'cancelled' => 'Batal'] as $k => $lbl): ?>
                                    <option value="<?= e($k) ?>" <?= $b['status'] === $k ? 'selected' : '' ?>><?= e($lbl) ?></option>
                                <?php endforeach; ?>
                            </select>
                            <input type="text" name="mentor_notes" class="form-control form-control-sm" style="width:130px;" value="<?= e($b['mentor_notes'] ?? '') ?>" placeholder="Catatan/Link...">
                            <button type="submit" class="btn btn-sm btn-primary"><i class="bi bi-save"></i></button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; endif; ?>
            </tbody>
        </table>
    </div>
</div>
