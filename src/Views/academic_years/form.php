<?php
$isEdit = $year !== null;
$action = $isEdit ? url('/academic-years/' . $year['id'] . '/update') : url('/academic-years');
$val = static fn (string $k, mixed $def = '') => old($k, $year[$k] ?? $def);
?>
<div class="card card-modern mx-auto" style="max-width:740px;">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="bi bi-calendar-range text-primary me-2"></i><?= e($title) ?></span>
        <a href="<?= e(url('/academic-years')) ?>" class="btn btn-sm btn-outline-secondary">Kembali</a>
    </div>
    <div class="card-body">
        <form method="POST" action="<?= e($action) ?>">
            <?= csrf_field() ?>
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Kode <span class="text-danger">*</span></label>
                    <input type="text" name="code" class="form-control" placeholder="2026/2027-2" value="<?= e($val('code')) ?>" required>
                </div>
                <div class="col-md-5">
                    <label class="form-label fw-semibold">Nama Tahun Akademik <span class="text-danger">*</span></label>
                    <input type="text" name="name" class="form-control" placeholder="Tahun Akademik 2026/2027 Genap" value="<?= e($val('name')) ?>" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold">Semester <span class="text-danger">*</span></label>
                    <select name="semester_type" class="form-select" required>
                        <?php foreach (['Ganjil', 'Genap', 'Pendek'] as $st): ?>
                            <option value="<?= $st ?>" <?= ($val('semester_type', 'Ganjil') === $st) ? 'selected' : '' ?>><?= $st ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Tanggal Mulai Perkuliahan <span class="text-danger">*</span></label>
                    <input type="date" name="start_date" class="form-control" value="<?= e($val('start_date')) ?>" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Tanggal Selesai Perkuliahan <span class="text-danger">*</span></label>
                    <input type="date" name="end_date" class="form-control" value="<?= e($val('end_date')) ?>" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Mulai Pengisian KRS <span class="text-danger">*</span></label>
                    <input type="date" name="krs_start_date" class="form-control" value="<?= e($val('krs_start_date')) ?>" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Batas Akhir Pengisian KRS <span class="text-danger">*</span></label>
                    <input type="date" name="krs_end_date" class="form-control" value="<?= e($val('krs_end_date')) ?>" required>
                </div>
                <div class="col-12">
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" name="is_active" id="ay_active" <?= ((int)$val('is_active', 0) === 1) ? 'checked' : '' ?>>
                        <label class="form-check-label" for="ay_active">Tetapkan langsung sebagai Tahun Akademik Aktif</label>
                    </div>
                </div>
            </div>
            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i>Simpan Tahun Akademik</button>
                <a href="<?= e(url('/academic-years')) ?>" class="btn btn-light border">Batal</a>
            </div>
        </form>
    </div>
</div>
