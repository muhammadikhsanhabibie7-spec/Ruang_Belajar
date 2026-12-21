<?php
$isEdit = $lecturer !== null;
$action = $isEdit ? url('/lecturers/' . $lecturer['id'] . '/update') : url('/lecturers');
$val = static fn (string $k, mixed $def = '') => old($k, $lecturer[$k] ?? $def);
?>
<div class="card card-modern mx-auto" style="max-width:900px;">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="bi bi-person-badge text-primary me-2"></i><?= e($title) ?></span>
        <a href="<?= e(url('/lecturers')) ?>" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Kembali</a>
    </div>
    <div class="card-body">
        <form method="POST" action="<?= e($action) ?>">
            <?= csrf_field() ?>
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label fw-semibold">NIDN <span class="text-danger">*</span></label>
                    <input type="text" name="nidn" class="form-control" value="<?= e($val('nidn')) ?>" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">NIP</label>
                    <input type="text" name="nip" class="form-control" value="<?= e($val('nip')) ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Username Login <span class="text-danger">*</span></label>
                    <input type="text" name="username" class="form-control" value="<?= e($val('username')) ?>" required>
                </div>
                <div class="col-md-8">
                    <label class="form-label fw-semibold">Nama Lengkap &amp; Gelar <span class="text-danger">*</span></label>
                    <input type="text" name="full_name" class="form-control" value="<?= e($val('full_name')) ?>" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Peran Akun <span class="text-danger">*</span></label>
                    <select name="role_name" class="form-select" required>
                        <option value="dosen" <?= ($val('role_name', 'dosen') === 'dosen') ? 'selected' : '' ?>>Dosen</option>
                        <option value="kaprodi" <?= ($val('role_name') === 'kaprodi') ? 'selected' : '' ?>>Ketua Program Studi (Kaprodi)</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Email Kampus <span class="text-danger">*</span></label>
                    <input type="email" name="email" class="form-control" value="<?= e($val('email')) ?>" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Kata Sandi <?= $isEdit ? '(Kosongkan jika tetap)' : '<span class="text-danger">*</span>' ?></label>
                    <input type="password" name="password" class="form-control" <?= $isEdit ? '' : 'required' ?> minlength="6">
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Program Studi Homebase <span class="text-danger">*</span></label>
                    <select name="study_program_id" class="form-select" required>
                        <?php foreach ($prodis as $p): ?>
                            <option value="<?= $p['id'] ?>" <?= ((int)$val('study_program_id') === (int)$p['id']) ? 'selected' : '' ?>><?= e($p['code'] . ' - ' . $p['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Jabatan Fungsional <span class="text-danger">*</span></label>
                    <select name="academic_rank" class="form-select" required>
                        <?php foreach (['Tenaga Pengajar', 'Asisten Ahli', 'Lektor', 'Lektor Kepala', 'Guru Besar'] as $rk): ?>
                            <option value="<?= $rk ?>" <?= ($val('academic_rank', 'Lektor') === $rk) ? 'selected' : '' ?>><?= $rk ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Status <span class="text-danger">*</span></label>
                    <select name="status" class="form-select" required>
                        <?php foreach (['aktif', 'tugas_belajar', 'nonaktif'] as $st): ?>
                            <option value="<?= $st ?>" <?= ($val('status', 'aktif') === $st) ? 'selected' : '' ?>><?= str_replace('_', ' ', ucfirst($st)) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Bidang Keahlian</label>
                    <input type="text" name="specialization" class="form-control" value="<?= e($val('specialization')) ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold">No. Telepon</label>
                    <input type="text" name="phone" class="form-control" value="<?= e($val('phone')) ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold">Ruang Dosen</label>
                    <input type="text" name="office_room" class="form-control" value="<?= e($val('office_room')) ?>">
                </div>
            </div>
            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i>Simpan Data Dosen</button>
                <a href="<?= e(url('/lecturers')) ?>" class="btn btn-light border">Batal</a>
            </div>
        </form>
    </div>
</div>
