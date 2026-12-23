<div class="row g-4">
    <div class="col-lg-5">
        <div class="card card-modern">
            <div class="card-header"><i class="bi bi-person-vcard me-2 text-primary"></i>Informasi Akun Pengguna</div>
            <div class="card-body">
                <table class="table table-borderless mb-0">
                    <tr><th class="text-muted" style="width:40%;">Nama Lengkap</th><td class="fw-semibold"><?= e($user['full_name']) ?></td></tr>
                    <tr><th class="text-muted">Username</th><td><code><?= e($user['username']) ?></code></td></tr>
                    <tr><th class="text-muted">Email</th><td><?= e($user['email']) ?></td></tr>
                    <tr><th class="text-muted">Level Akses</th><td><?= role_label_badge($user['role_name']) ?></td></tr>
                    <?php if (!empty($user['student_nim'])): ?>
                        <tr><th class="text-muted">ID Peserta</th><td><?= e($user['student_nim']) ?></td></tr>
                        <tr><th class="text-muted">Akademi / Jalur Skill</th><td><?= e($user['student_prodi_name']) ?> (Tahap <?= e($user['student_semester']) ?>)</td></tr>
                    <?php endif; ?>
                    <?php if (!empty($user['lecturer_nidn'])): ?>
                        <tr><th class="text-muted">ID Tutor / Mentor</th><td><?= e($user['lecturer_nidn']) ?></td></tr>
                    <?php endif; ?>
                    <tr><th class="text-muted">Login Terakhir</th><td><?= e($user['last_login_at'] ?: '-') ?></td></tr>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-7">
        <div class="card card-modern">
            <div class="card-header"><i class="bi bi-key me-2 text-primary"></i>Ubah Kata Sandi</div>
            <div class="card-body">
                <form method="POST" action="<?= e(url('/profile/password')) ?>">
                    <?= csrf_field() ?>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Kata Sandi Saat Ini</label>
                        <input type="password" name="current_password" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Kata Sandi Baru (Minimal 6 karakter)</label>
                        <input type="password" name="new_password" class="form-control" minlength="6" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Konfirmasi Kata Sandi Baru</label>
                        <input type="password" name="confirm_password" class="form-control" minlength="6" required>
                    </div>
                    <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i>Simpan Kata Sandi Baru</button>
                </form>
            </div>
        </div>
    </div>
</div>
