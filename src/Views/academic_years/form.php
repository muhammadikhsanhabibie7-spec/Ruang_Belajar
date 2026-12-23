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
                    <label class="form-label fw-semibold">Kode Batch <span class="text-danger">*</span></label>
                    <input type="text" name="code" class="form-control" placeholder="BATCH-2026-Q4" value="<?= e($val('code')) ?>" required>
                </div>
                <div class="col-md-5">
                    <label class="form-label fw-semibold">Nama Periode Batch <span class="text-danger">*</span></label>
                    <input type="text" name="name" class="form-control" placeholder="Batch Q4 2026 — Program UP SKILLING" value="<?= e($val('name')) ?>" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold">Gelombang <span class="text-danger">*</span></label>
                    <select name="semester_type" class="form-select" required>
                        <?php foreach (['Ganjil' => 'Batch Reguler 1', 'Genap' => 'Batch Reguler 2', 'Pendek' => 'Batch Akselerasi'] as $st => $stLbl): ?>
                            <option value="<?= $st ?>" <?= ($val('semester_type', 'Ganjil') === $st) ? 'selected' : '' ?>><?= e($stLbl) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Tanggal Mulai Program <span class="text-danger">*</span></label>
                    <input type="date" name="start_date" class="form-control" value="<?= e($val('start_date')) ?>" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Tanggal Selesai Program <span class="text-danger">*</span></label>
                    <input type="date" name="end_date" class="form-control" value="<?= e($val('end_date')) ?>" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Mulai Pendaftaran Batch <span class="text-danger">*</span></label>
                    <input type="date" name="krs_start_date" class="form-control" value="<?= e($val('krs_start_date')) ?>" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Batas Akhir Pendaftaran Batch <span class="text-danger">*</span></label>
                    <input type="date" name="krs_end_date" class="form-control" value="<?= e($val('krs_end_date')) ?>" required>
                </div>
                <div class="col-12">
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" name="is_active" id="ay_active" <?= ((int)$val('is_active', 0) === 1) ? 'checked' : '' ?>>
                        <label class="form-check-label" for="ay_active">Tetapkan langsung sebagai Periode Batch Aktif</label>
                    </div>
                </div>
            </div>
            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i>Simpan Periode Batch</button>
                <a href="<?= e(url('/academic-years')) ?>" class="btn btn-light border">Batal</a>
            </div>
        </form>
    </div>
</div>
