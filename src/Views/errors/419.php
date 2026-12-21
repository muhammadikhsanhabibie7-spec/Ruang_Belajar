<div class="card card-modern p-5 text-center mx-auto bg-white rounded-4 shadow-sm" style="max-width:560px;">
    <div class="text-danger mb-3"><i class="bi bi-shield-lock" style="font-size:3.2rem;"></i></div>
    <h2 class="h4 fw-bold">Sesi Formulir Kedaluwarsa / CSRF Tidak Valid (419)</h2>
    <p class="text-muted">Permintaan POST ditolak karena token keamanan CSRF tidak cocok atau sesi telah berakhir. Silakan muat ulang halaman dan ulangi.</p>
    <div class="d-flex justify-content-center flex-wrap gap-2">
        <a href="<?= e(url('/')) ?>" class="btn btn-primary rounded-pill px-4 fw-semibold">
            <i class="bi bi-house-door me-1"></i>Kembali ke Halaman Utama
        </a>
        <?php if (\App\Core\Auth::check()): ?>
            <a href="<?= e(url('/dashboard')) ?>" class="btn btn-outline-primary rounded-pill px-4 fw-semibold">
                <i class="bi bi-speedometer2 me-1"></i>Portal Belajar Saya
            </a>
        <?php endif; ?>
    </div>
</div>
