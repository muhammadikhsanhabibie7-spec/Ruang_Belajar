<?php
$avgScore100 = min(100, round(((float) ($transcript['ipk'] ?? 0)) * 25, 1));
?>
<div class="mb-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
    <a href="<?= e(url('/students')) ?>" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left me-1"></i>Daftar Peserta Kursus</a>
    <div class="d-flex gap-2">
        <a href="<?= e(url('/certificates?student_id=' . $student['id'])) ?>" class="btn btn-primary btn-sm"><i class="bi bi-award-fill me-1"></i>Nilai &amp; Sertifikat Digital</a>
        <a href="<?= e(url('/reports/khs?student_id=' . $student['id'])) ?>" class="btn btn-outline-primary btn-sm"><i class="bi bi-file-earmark-bar-graph me-1"></i>Rekap Evaluasi Batch</a>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-5">
        <div class="card card-modern">
            <div class="card-header"><i class="bi bi-person-lines-fill text-primary me-2"></i>Profil Peserta UP SKILLING</div>
            <div class="card-body">
                <table class="table table-sm table-borderless mb-0">
                    <tr><th class="text-muted" style="width:40%;">ID Peserta</th><td><code><?= e($student['nim']) ?></code></td></tr>
                    <tr><th class="text-muted">Nama Lengkap</th><td class="fw-bold"><?= e($student['full_name']) ?></td></tr>
                    <tr><th class="text-muted">Akademi / Jalur</th><td><?= e($student['prodi_name']) ?></td></tr>
                    <tr><th class="text-muted">Tahun Gabung / Tahap</th><td><?= (int) $student['entry_year'] ?> / Tahap <?= (int) $student['current_semester'] ?></td></tr>
                    <tr><th class="text-muted">Mentor Pembimbing</th><td><?= e($student['advisor_name'] ?: '-') ?></td></tr>
                    <tr><th class="text-muted">Email</th><td><?= e($student['email']) ?></td></tr>
                    <tr><th class="text-muted">WhatsApp / HP</th><td><?= e($student['phone'] ?: '-') ?></td></tr>
                    <tr><th class="text-muted">Domisili</th><td><?= e($student['address'] ?: '-') ?></td></tr>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-7">
        <div class="card card-modern">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-award text-primary me-2"></i>Ringkasan Evaluasi Kompetensi Nonformal</span>
                <span class="badge bg-primary fs-6">Skor: <?= number_format($avgScore100, 1) ?> / 100</span>
            </div>
            <div class="card-body">
                <div class="row g-3 mb-3 text-center">
                    <div class="col-4"><div class="p-3 bg-light rounded-3"><div class="small text-muted">Unit Modul Diikuti</div><div class="fs-5 fw-bold"><?= (int) $transcript['total_credits'] ?> Unit</div></div></div>
                    <div class="col-4"><div class="p-3 bg-light rounded-3"><div class="small text-muted">Unit Lulus</div><div class="fs-5 fw-bold text-success"><?= (int) $transcript['passed_credits'] ?> Unit</div></div></div>
                    <div class="col-4"><div class="p-3 bg-light rounded-3"><div class="small text-muted">Predikat Sertifikat</div><div class="fw-bold text-primary small mt-1"><?= e($transcript['predicate']) ?></div></div></div>
                </div>

                <h6 class="fw-bold mb-2">Riwayat Evaluasi Tugas per Batch</h6>
                <div class="table-responsive">
                    <table class="table table-sm align-middle mb-0">
                        <thead><tr><th>Periode Batch</th><th>Unit Modul</th><th>Poin Evaluasi</th><th>Skor Rata-rata</th></tr></thead>
                        <tbody>
                        <?php if (empty($transcript['semester_history'])): ?>
                            <tr><td colspan="4" class="text-muted text-center py-3">Belum ada riwayat evaluasi tugas mandiri.</td></tr>
                        <?php else: foreach ($transcript['semester_history'] as $sem): ?>
                            <tr>
                                <td><?= e($sem['name']) ?></td>
                                <td><?= (int) $sem['credits'] ?> Unit</td>
                                <td><?= number_format($sem['quality_points'], 2) ?></td>
                                <td class="fw-bold text-primary"><?= number_format(min(100, round(((float) $sem['ips']) * 25, 1)), 1) ?> / 100</td>
                            </tr>
                        <?php endforeach; endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
