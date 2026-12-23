<div class="auth-card bg-white row g-0 shadow-lg" style="max-width: 1020px;">
    <div class="col-lg-5 p-4 p-lg-5 text-white d-flex flex-column justify-content-between position-relative overflow-hidden" style="background:linear-gradient(155deg,#070a5c 0%,#14286e 50%,#134e4a 85%,#7f1d1d 100%);">
        <?php include dirname(__DIR__) . '/partials/xmas_hero_decor.php'; ?>
        <div class="position-relative" style="z-index:3;">
            <div class="mb-4 pt-2">
                <a href="<?= e(url('/')) ?>" class="text-decoration-none d-inline-block">
                    <?= rb_brand_logo(true, lang_t('brand_sub') . ' & LMS', 42) ?>
                </a>
            </div>
            <span class="badge mb-2" style="background:rgba(22,163,74,0.25);border:1px solid rgba(74,222,128,0.45);color:#bbf7d0;">REGISTRASI AKUN UP SKILLING</span>
            <h2 class="h3 fw-bold mb-3">Pendaftaran Pengguna Ruang Belajar</h2>
            <p class="text-white-50 small mb-4">
                Daftarkan akun Peserta UP SKILLING atau Tutor Ruang Belajar untuk langsung mengakses ruang kelas interaktif, rekaman pelajaran, Tugas Mandiri per pertemuan, dan Sertifikat Kompetensi Digital.
            </p>
        </div>

        <div class="border-top border-white border-opacity-10 pt-3 small text-white-50 position-relative" style="z-index:3;">
            <div class="mb-1"><i class="bi bi-shield-check text-success me-2"></i>Kata sandi terenkripsi Bcrypt &amp; proteksi CSRF</div>
            <div class="mb-1"><i class="bi bi-database-check text-success me-2"></i>Terintegrasi otomatis dengan Portal Belajar &amp; Sertifikat Digital</div>
            <div><i class="bi bi-person-check text-success me-2"></i>Langsung dapat digunakan untuk login portal</div>
        </div>
    </div>

    <div class="col-lg-7 p-4 p-lg-5" style="border-top:4px solid #dc2626;">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
            <div>
                <h3 class="h4 fw-bold text-dark mb-1">Buat Akun Baru</h3>
                <p class="text-muted small mb-0">Lengkapi data akun peserta atau tutor UP SKILLING di bawah ini.</p>
            </div>
            <div class="d-flex align-items-center gap-2">
                <?= rb_lang_switcher(false) ?>
                <a href="<?= e(url(($defaultRole ?? 'mahasiswa') === 'dosen' ? '/login/dosen' : '/login/mahasiswa')) ?>" class="btn btn-outline-secondary btn-sm rounded-pill px-3">
                    <i class="bi bi-arrow-left me-1"></i>Kembali ke Login
                </a>
            </div>
        </div>

        <?php foreach ($flashMessages as $flash): ?>
            <div class="alert alert-<?= e($flash['type']) ?> py-2 small"><?= e($flash['message']) ?></div>
        <?php endforeach; ?>

        <?php if (!empty($validationErrors)): ?>
            <div class="alert alert-danger py-2 small">
                <?php foreach ($validationErrors as $err): ?>
                    <div><?= e($err) ?></div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <?php $selectedRole = old('role_type', $defaultRole ?? 'mahasiswa'); ?>
        <form method="POST" action="<?= e(url('/register')) ?>" class="row g-3">
            <?= csrf_field() ?>

            <div class="col-md-6">
                <label for="regRoleType" class="form-label fw-semibold">Daftar Sebagai <span class="text-danger">*</span></label>
                <select class="form-select" id="regRoleType" name="role_type" required>
                    <option value="mahasiswa" <?= $selectedRole === 'mahasiswa' ? 'selected' : '' ?>>Peserta Kursus UP SKILLING</option>
                    <option value="dosen" <?= $selectedRole === 'dosen' ? 'selected' : '' ?>>Tutor / Mentor</option>
                </select>
            </div>

            <div class="col-md-6">
                <label for="regProdi" class="form-label fw-semibold">Akademi / Jalur Skill <span class="text-danger">*</span></label>
                <select class="form-select" id="regProdi" name="study_program_id" required>
                    <option value="">-- Pilih Akademi / Jalur UP SKILLING --</option>
                    <?php foreach ($studyPrograms as $sp): ?>
                        <option value="<?= (int) $sp['id'] ?>" <?= (string) old('study_program_id') === (string) $sp['id'] ? 'selected' : '' ?>>
                            <?= e($sp['name'] . ' (' . $sp['code'] . ')') ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-md-6">
                <label for="regIdentity" id="regIdentityLabel" class="form-label fw-semibold">
                    <?= $selectedRole === 'dosen' ? 'ID Tutor' : 'ID Peserta' ?> <span class="text-danger">*</span>
                </label>
                <input type="text" class="form-control" id="regIdentity" name="identity_number"
                       value="<?= e(old('identity_number')) ?>"
                       placeholder="<?= $selectedRole === 'dosen' ? 'Contoh: TUTOR-202601' : 'Contoh: RB202601099' ?>" required>
            </div>

            <div class="col-md-6">
                <label for="regUsername" class="form-label fw-semibold">Username Login <span class="text-danger">*</span></label>
                <input type="text" class="form-control" id="regUsername" name="username"
                       value="<?= e(old('username')) ?>" placeholder="Contoh: nama.peserta (tanpa spasi)" required>
            </div>

            <div class="col-12">
                <label for="regFullName" class="form-label fw-semibold">Nama Lengkap <span class="text-danger">*</span></label>
                <input type="text" class="form-control" id="regFullName" name="full_name"
                       value="<?= e(old('full_name')) ?>" placeholder="Nama lengkap (akan dicetak resmi pada Sertifikat Digital)" required>
            </div>

            <div class="col-md-8">
                <label for="regEmail" class="form-label fw-semibold">Email Aktif (Disarankan Gmail) <span class="text-danger">*</span></label>
                <input type="email" class="form-control" id="regEmail" name="email"
                       value="<?= e(old('email')) ?>" placeholder="namaanda@gmail.com" required>
            </div>

            <div class="col-md-4" id="regEntryYearGroup" <?= $selectedRole === 'dosen' ? 'style="display:none;"' : '' ?>>
                <label for="regEntryYear" class="form-label fw-semibold">Tahun Bergabung</label>
                <input type="number" class="form-control" id="regEntryYear" name="entry_year"
                       min="2015" max="<?= (int) date('Y') + 1 ?>"
                       value="<?= e(old('entry_year', date('Y'))) ?>">
            </div>

            <div class="col-md-6">
                <label for="regPassword" class="form-label fw-semibold">Kata Sandi (Min. 6 Karakter) <span class="text-danger">*</span></label>
                <input type="password" class="form-control" id="regPassword" name="password" placeholder="Minimal 6 karakter" required>
            </div>

            <div class="col-md-6">
                <label for="regConfirmPassword" class="form-label fw-semibold">Konfirmasi Kata Sandi <span class="text-danger">*</span></label>
                <input type="password" class="form-control" id="regConfirmPassword" name="confirm_password" placeholder="Ulangi kata sandi" required>
            </div>

            <div class="col-12 pt-1">
                <button type="submit" class="btn btn-success w-100 py-2 fw-semibold" style="background:#16a34a;border-color:#15803d;">
                    <i class="bi bi-person-plus-fill me-2"></i>Daftar Akun Baru
                </button>
            </div>
        </form>

        <div class="text-center small text-muted mt-3 pt-3 border-top">
            Sudah memiliki akun terdaftar? <a href="<?= e(url('/login')) ?>" class="fw-semibold text-decoration-none">Masuk ke Portal di sini</a>
            <div class="mt-2" style="font-size:0.75rem;">&copy; <?= date('Y') ?> <strong><?= e($appConfig['author'] ?? 'Muhammad Ikhsan Habibie') ?></strong> &bull; <?= e($appConfig['institution']) ?>. All Rights Reserved.</div>
        </div>
    </div>
</div>
