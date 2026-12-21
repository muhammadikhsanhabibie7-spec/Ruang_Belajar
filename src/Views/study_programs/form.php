<?php
$isEdit = $prodi !== null;
$action = $isEdit ? url('/study-programs/' . $prodi['id'] . '/update') : url('/study-programs');
$val = static fn (string $k, mixed $def = '') => old($k, $prodi[$k] ?? $def);
?>
<div class="card card-modern mx-auto" style="max-width:720px;">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="bi bi-diagram-3 text-primary me-2"></i><?= e($title) ?></span>
        <a href="<?= e(url('/study-programs')) ?>" class="btn btn-sm btn-outline-secondary">Kembali</a>
    </div>
    <div class="card-body">
        <form method="POST" action="<?= e($action) ?>">
            <?= csrf_field() ?>
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Kode Prodi <span class="text-danger">*</span></label>
                    <input type="text" name="code" class="form-control" value="<?= e($val('code')) ?>" required>
                </div>
                <div class="col-md-8">
                    <label class="form-label fw-semibold">Nama Program Studi <span class="text-danger">*</span></label>
                    <input type="text" name="name" class="form-control" value="<?= e($val('name')) ?>" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Jenjang <span class="text-danger">*</span></label>
                    <select name="degree_level" class="form-select" required>
                        <?php foreach (['D3', 'D4', 'S1', 'S2'] as $dl): ?>
                            <option value="<?= $dl ?>" <?= ($val('degree_level', 'S1') === $dl) ? 'selected' : '' ?>><?= $dl ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-8">
                    <label class="form-label fw-semibold">Fakultas <span class="text-danger">*</span></label>
                    <input type="text" name="faculty" class="form-control" value="<?= e($val('faculty', 'Fakultas Ilmu Komputer')) ?>" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Akreditasi <span class="text-danger">*</span></label>
                    <select name="accreditation" class="form-select" required>
                        <?php foreach (['Unggul', 'Baik Sekali', 'Baik', 'A', 'B', 'C'] as $acc): ?>
                            <option value="<?= $acc ?>" <?= ($val('accreditation', 'Baik Sekali') === $acc) ? 'selected' : '' ?>><?= $acc ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-8">
                    <label class="form-label fw-semibold">Ketua Program Studi (Kaprodi)</label>
                    <select name="head_lecturer_id" class="form-select">
                        <option value="">-- Pilih Kaprodi --</option>
                        <?php foreach ($lecturers as $l): ?>
                            <option value="<?= $l['id'] ?>" <?= ((int)$val('head_lecturer_id') === (int)$l['id']) ? 'selected' : '' ?>><?= e($l['full_name'] . ' (' . $l['nidn'] . ')') ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i>Simpan</button>
                <a href="<?= e(url('/study-programs')) ?>" class="btn btn-light border">Batal</a>
            </div>
        </form>
    </div>
</div>
