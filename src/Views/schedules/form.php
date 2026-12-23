<?php
$isEdit = $schedule !== null;
$action = $isEdit ? url('/schedules/' . $schedule['id'] . '/update') : url('/schedules');
$val = static fn (string $k, mixed $def = '') => old($k, $schedule[$k] ?? $def);
$activeAyId = 0;
foreach ($years as $y) {
    if ((int)$y['is_active'] === 1) { $activeAyId = (int)$y['id']; break; }
}
?>
<div class="card card-modern mx-auto" style="max-width:860px;">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="bi bi-calendar-plus text-primary me-2"></i><?= e($title) ?></span>
        <a href="<?= e(url('/schedules')) ?>" class="btn btn-sm btn-outline-secondary">Kembali</a>
    </div>
    <div class="card-body">
        <div class="alert alert-info small py-2 mb-3">
            <i class="bi bi-shield-check me-1"></i>Sistem otomatis mendeteksi dan menolak <strong>bentrok jadwal ruang/studio</strong>, <strong>bentrok tutor pengajar</strong>, serta kuota melebihi kapasitas kelas.
        </div>
        <form method="POST" action="<?= e($action) ?>">
            <?= csrf_field() ?>
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Periode Batch <span class="text-danger">*</span></label>
                    <select name="academic_year_id" class="form-select" required>
                        <?php foreach ($years as $y): ?>
                            <option value="<?= $y['id'] ?>" <?= ((int)$val('academic_year_id', $activeAyId) === (int)$y['id']) ? 'selected' : '' ?>><?= e($y['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Modul Kursus <span class="text-danger">*</span></label>
                    <select name="course_id" class="form-select" required>
                        <option value="">-- Pilih Modul Kursus --</option>
                        <?php foreach ($courses as $c): ?>
                            <option value="<?= $c['id'] ?>" <?= ((int)$val('course_id') === (int)$c['id']) ? 'selected' : '' ?>>
                                [<?= e($c['prodi_code']) ?>] <?= e($c['code'] . ' - ' . $c['name'] . ' (' . max(8, (int)$c['credits'] * 4) . ' Jam)') ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Tutor / Mentor Pengajar <span class="text-danger">*</span></label>
                    <select name="lecturer_id" class="form-select" required>
                        <option value="">-- Pilih Tutor / Mentor --</option>
                        <?php foreach ($lecturers as $l): ?>
                            <option value="<?= $l['id'] ?>" <?= ((int)$val('lecturer_id') === (int)$l['id']) ? 'selected' : '' ?>>
                                <?= e($l['full_name'] . ' (' . $l['prodi_code'] . ')') ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Ruang Kelas / Studio <span class="text-danger">*</span></label>
                    <select name="room_id" class="form-select" required>
                        <option value="">-- Pilih Ruangan --</option>
                        <?php foreach ($rooms as $r): ?>
                            <option value="<?= $r['id'] ?>" <?= ((int)$val('room_id') === (int)$r['id']) ? 'selected' : '' ?>>
                                <?= e($r['code'] . ' - ' . $r['name'] . ' (Kap. ' . $r['capacity'] . ')') ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label fw-semibold">Kelas <span class="text-danger">*</span></label>
                    <input type="text" name="class_name" class="form-control" value="<?= e($val('class_name', 'A')) ?>" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Hari <span class="text-danger">*</span></label>
                    <select name="day_of_week" class="form-select" required>
                        <?php foreach (['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'] as $d): ?>
                            <option value="<?= $d ?>" <?= ($val('day_of_week', 'Senin') === $d) ? 'selected' : '' ?>><?= $d ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold">Jam Mulai <span class="text-danger">*</span></label>
                    <input type="time" name="start_time" class="form-control" value="<?= e(substr((string)$val('start_time', '08:00'), 0, 5)) ?>" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold">Jam Selesai <span class="text-danger">*</span></label>
                    <input type="time" name="end_time" class="form-control" value="<?= e(substr((string)$val('end_time', '10:30'), 0, 5)) ?>" required>
                </div>
                <div class="col-md-2">
                    <label class="form-label fw-semibold">Kuota <span class="text-danger">*</span></label>
                    <input type="number" name="quota" class="form-control" min="5" max="300" value="<?= e($val('quota', 40)) ?>" required>
                </div>
            </div>
            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i>Simpan Jadwal</button>
                <a href="<?= e(url('/schedules')) ?>" class="btn btn-light border">Batal</a>
            </div>
        </form>
    </div>
</div>
