<?php
$cfg = $portalCfg ?? [
    'portal' => 'mahasiswa',
    'badge' => 'PORTAL PESERTA • UP SKILLING ACADEMY',
    'headline' => 'Portal Belajar Nonformal & Kelas Interaktif UP SKILLING',
    'subtext' => 'Layanan kursus nonformal UP SKILLING, Live Webinar, Tugas Mandiri & Sertifikat Digital Ruang Belajar.',
    'form_title' => 'Masuk Portal Peserta',
    'form_sub' => 'Gunakan ID Peserta, Username, atau Email Anda.',
    'id_label' => 'ID Peserta / Username / Email',
    'id_placeholder' => 'Masukkan ID Peserta / Username / Email',
    'action' => '/login/mahasiswa',
    'gradient' => 'linear-gradient(155deg,#070a5c 0%,#14286e 60%,#0f172a 100%)',
    'accent_border' => '#1d4ed8',
    'btn_bg' => '#16a34a',
    'btn_border' => '#15803d',
    'btn_label' => 'Masuk Portal Belajar',
    'highlights' => [],
    'allow_register' => true,
    'register_url' => '/beli-paket',
    'register_label' => 'Daftar Kursus UP SKILLING',
    'register_desc' => 'Buat akun peserta untuk mengakses ruang kelas nonformal & sertifikat digital.',
];
$isAdminPortal = ($cfg['portal'] ?? '') === 'admin';
?>
<div class="auth-card bg-white row g-0 shadow-lg">
    <div class="col-lg-5 p-4 p-lg-5 text-white d-flex flex-column justify-content-between position-relative overflow-hidden" style="background:<?= e($cfg['gradient']) ?>;">
        <?php include dirname(__DIR__) . '/partials/xmas_hero_decor.php'; ?>
        <div class="position-relative" style="z-index:3;">
            <div class="mb-4 pt-2">
                <a href="<?= e(url('/')) ?>" class="text-decoration-none d-inline-block">
                    <?= rb_brand_logo(true, lang_t('brand_sub'), 42) ?>
                </a>
            </div>
            <span class="badge mb-2" style="background:<?= $isAdminPortal ? 'rgba(220,38,38,0.28)' : 'rgba(22,163,74,0.25)' ?>;border:1px solid <?= $isAdminPortal ? 'rgba(248,113,113,0.45)' : 'rgba(74,222,128,0.4)' ?>;color:<?= $isAdminPortal ? '#fecaca' : '#bbf7d0' ?>;">
                <?= e($cfg['badge']) ?>
            </span>
            <h2 class="h3 fw-bold mb-3"><?= e($cfg['headline']) ?></h2>
            <p class="text-white-50 small mb-4"><?= e($cfg['subtext']) ?></p>
        </div>

        <div class="border-top border-white border-opacity-10 pt-3 small text-white-50 position-relative" style="z-index:3;">
            <?php foreach ($cfg['highlights'] as $idx => $item): ?>
                <div class="<?= $idx < count($cfg['highlights']) - 1 ? 'mb-1' : '' ?>">
                    <i class="bi bi-<?= $isAdminPortal ? 'shield-lock-fill text-danger' : 'check-circle-fill text-success' ?> me-2"></i><?= e($item) ?>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <div class="col-lg-7 p-4 p-lg-5" style="border-top:4px solid <?= e($cfg['accent_border']) ?>;">
        <div class="d-flex justify-content-between align-items-start gap-2 mb-3">
            <div>
                <h3 class="h4 fw-bold text-dark mb-1"><?= e($cfg['form_title']) ?></h3>
                <p class="text-muted small mb-0"><?= e($cfg['form_sub']) ?></p>
            </div>
            <?= rb_lang_switcher(false) ?>
        </div>

        <?php $curPortal = (string) ($cfg['portal'] ?? 'mahasiswa'); ?>
        <div class="d-flex flex-wrap gap-1 mb-3 p-1 bg-light rounded-3 border">
            <a href="<?= e(url('/login/mahasiswa')) ?>" class="btn btn-sm flex-fill fw-semibold <?= $curPortal === 'mahasiswa' ? 'btn-primary shadow-sm' : 'btn-light text-muted border-0' ?>">
                <i class="bi bi-person-badge-fill me-1"></i>Peserta
            </a>
            <a href="<?= e(url('/login/dosen')) ?>" class="btn btn-sm flex-fill fw-semibold <?= $curPortal === 'dosen' ? 'btn-success shadow-sm' : 'btn-light text-muted border-0' ?>" style="<?= $curPortal === 'dosen' ? 'background:#0f766e;border-color:#0f766e;' : '' ?>">
                <i class="bi bi-person-video3 me-1"></i>Tutor / Kepala
            </a>
            <a href="<?= e(url('/login/admin')) ?>" class="btn btn-sm flex-fill fw-semibold <?= $curPortal === 'admin' ? 'btn-dark shadow-sm' : 'btn-light text-muted border-0' ?>">
                <i class="bi bi-shield-lock-fill me-1"></i>Admin
            </a>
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

        <form method="POST" action="<?= e(url($cfg['action'])) ?>" class="mb-4">
            <?= csrf_field() ?>
            <div class="mb-3">
                <label for="identifier" class="form-label fw-semibold"><?= e($cfg['id_label']) ?></label>
                <div class="input-group">
                    <span class="input-group-text bg-light"><i class="bi bi-<?= $isAdminPortal ? 'shield-lock' : 'person' ?>"></i></span>
                    <input type="text" class="form-control" id="identifier" name="identifier" value="<?= e(old('identifier')) ?>" placeholder="<?= e($cfg['id_placeholder']) ?>" required autofocus>
                </div>
            </div>

            <div class="mb-4">
                <label for="password" class="form-label fw-semibold">Kata Sandi</label>
                <div class="input-group">
                    <span class="input-group-text bg-light"><i class="bi bi-lock"></i></span>
                    <input type="password" class="form-control" id="password" name="password" placeholder="Masukkan kata sandi" required>
                    <button type="button" class="btn btn-outline-secondary" id="toggleLoginPass" aria-label="Tampilkan kata sandi"><i class="bi bi-eye"></i></button>
                </div>
            </div>

            <button type="submit" class="btn btn-success w-100 py-2 fw-semibold" style="background:<?= e($cfg['btn_bg']) ?>;border-color:<?= e($cfg['btn_border']) ?>;">
                <i class="bi bi-box-arrow-in-right me-2"></i><?= e($cfg['btn_label']) ?>
            </button>
        </form>

        <div class="border-top pt-3 mt-2">
            <?php if (!empty($cfg['allow_register'])): ?>
                <div class="mb-2">
                    <div class="fw-bold text-dark small">Belum memiliki akun?</div>
                    <div class="text-muted" style="font-size:0.8rem;"><?= e($cfg['register_desc']) ?></div>
                </div>
                <a href="<?= e(url($cfg['register_url'])) ?>" class="btn btn-outline-primary w-100 py-2 fw-semibold">
                    <i class="bi bi-<?= ($cfg['portal'] ?? '') === 'mahasiswa' ? 'bag-check-fill' : 'person-plus-fill' ?> me-2"></i><?= e($cfg['register_label']) ?>
                </a>
            <?php else: ?>
                <div class="alert alert-light border small text-muted mb-0">
                    <i class="bi bi-lock-fill text-danger me-1"></i>
                    Portal ini khusus untuk Administrator Akademi Ruang Belajar terdaftar. Seluruh aktivitas login dicatat oleh sistem keamanan.
                </div>
            <?php endif; ?>
            <div class="text-center text-muted mt-3" style="font-size:0.75rem;">
                &copy; <?= date('Y') ?> <strong><?= e($appConfig['author'] ?? 'Muhammad Ikhsan Habibie') ?></strong> &bull; <?= e($appConfig['institution']) ?>. All Rights Reserved.
            </div>
        </div>
    </div>
</div>
<script>
document.getElementById('toggleLoginPass')?.addEventListener('click', function () {
    const inp = document.getElementById('password');
    const isHidden = inp.type === 'password';
    inp.type = isHidden ? 'text' : 'password';
    this.innerHTML = '<i class="bi bi-eye' + (isHidden ? '-slash' : '') + '"></i>';
});
</script>
