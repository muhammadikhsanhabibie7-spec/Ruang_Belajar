<?php
$isEdit = $student !== null;
$action = $isEdit ? url('/students/' . $student['id'] . '/update') : url('/students');
$val = static fn (string $k, mixed $def = '') => old($k, $student[$k] ?? $def);
?>
<div class="card card-modern mx-auto" style="max-width:900px;">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="bi bi-person-plus text-primary me-2"></i><?= e($title) ?></span>
        <a href="<?= e(url('/students')) ?>" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Kembali</a>
    </div>
    <div class="card-body">
        <form method="POST" action="<?= e($action) ?>">
            <?= csrf_field() ?>
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label fw-semibold">ID Peserta <span class="text-danger">*</span></label>
                    <input type="text" name="nim" class="form-control" value="<?= e($val('nim')) ?>" required>
                    <div class="form-text">Digunakan juga sebagai username login portal belajar.</div>
                </div>
                <div class="col-md-8">
                    <label class="form-label fw-semibold">Nama Lengkap <span class="text-danger">*</span></label>
                    <input type="text" name="full_name" class="form-control" value="<?= e($val('full_name')) ?>" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Email Aktif (Gmail) <span class="text-danger">*</span></label>
                    <input type="email" name="email" class="form-control" value="<?= e($val('email')) ?>" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Kata Sandi <?= $isEdit ? '(Kosongkan jika tidak diubah)' : '<span class="text-danger">*</span>' ?></label>
                    <input type="password" name="password" class="form-control" <?= $isEdit ? '' : 'required' ?> minlength="6">
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Akademi / Jalur Skill <span class="text-danger">*</span></label>
                    <select name="study_program_id" class="form-select" required>
                        <option value="">-- Pilih Akademi / Jalur Skill --</option>
                        <?php foreach ($prodis as $p): ?>
                            <option value="<?= $p['id'] ?>" <?= ((int)$val('study_program_id') === (int)$p['id']) ? 'selected' : '' ?>>
                                <?= e($p['code'] . ' - ' . $p['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Mentor / Tutor Pembimbing</label>
                    <select name="advisor_lecturer_id" class="form-select">
                        <option value="">-- Pilih Mentor Pembimbing --</option>
                        <?php foreach ($lecturers as $l): ?>
                            <option value="<?= $l['id'] ?>" <?= ((int)$val('advisor_lecturer_id') === (int)$l['id']) ? 'selected' : '' ?>>
                                <?= e($l['full_name'] . ' (' . $l['prodi_code'] . ')') ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold">Tahun Gabung <span class="text-danger">*</span></label>
                    <input type="number" name="entry_year" class="form-control" min="2010" max="2035" value="<?= e($val('entry_year', date('Y'))) ?>" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold">Tahap / Level <span class="text-danger">*</span></label>
                    <input type="number" name="current_semester" class="form-control" min="1" max="14" value="<?= e($val('current_semester', 1)) ?>" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold">Status <span class="text-danger">*</span></label>
                    <select name="status" class="form-select" required>
                        <?php foreach (['aktif' => 'Aktif', 'cuti' => 'Jeda', 'lulus' => 'Tersertifikasi', 'nonaktif' => 'Nonaktif'] as $st => $stLbl): ?>
                            <option value="<?= $st ?>" <?= ($val('status', 'aktif') === $st) ? 'selected' : '' ?>><?= e($stLbl) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold">Jenis Kelamin <span class="text-danger">*</span></label>
                    <select name="gender" class="form-select" required>
                        <option value="L" <?= ($val('gender', 'L') === 'L') ? 'selected' : '' ?>>Laki-laki</option>
                        <option value="P" <?= ($val('gender') === 'P') ? 'selected' : '' ?>>Perempuan</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Tanggal Lahir</label>
                    <input type="date" name="birth_date" class="form-control" value="<?= e($val('birth_date')) ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">No. Telepon / WhatsApp</label>
                    <input type="text" name="phone" class="form-control" value="<?= e($val('phone')) ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Alamat Domisili</label>
                    <input type="text" name="address" class="form-control" value="<?= e($val('address')) ?>">
                </div>
            </div>
            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i>Simpan Data Peserta</button>
                <a href="<?= e(url('/students')) ?>" class="btn btn-light border">Batal</a>
            </div>
        </form>
    </div>
</div>
