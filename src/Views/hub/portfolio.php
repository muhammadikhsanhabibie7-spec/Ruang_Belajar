<?php
$role = (string) ($currentUser['role_name'] ?? '');
$isMhs = $role === 'mahasiswa';
$myStudentId = (int) ($currentUser['student_id'] ?? 0);
$canEndorse = in_array($role, ['dosen', 'kaprodi', 'admin_akademik'], true);
?>

<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
    <div>
        <h2 class="h5 fw-bold mb-1">Etalase Portofolio Proyek Akhir Peserta (Project-Based Learning)</h2>
        <p class="small text-muted mb-0">Publikasikan karya aplikasi, game Kids Coding, analisis bisnis, laporan keuangan &amp; pajak, maupun desain UI/UX untuk mendapatkan <strong>+150 XP</strong> &amp; lencana <strong>Tutor Endorsed ★</strong>.</p>
    </div>
    <?php if ($isMhs): ?>
        <button type="button" class="btn btn-primary fw-semibold rounded-pill px-4" data-bs-toggle="collapse" data-bs-target="#addPortfolioBox">
            <i class="bi bi-plus-circle-fill me-1"></i>Tambah Proyek Portofolio
        </button>
    <?php endif; ?>
</div>

<?php if ($isMhs): ?>
    <div class="collapse mb-4" id="addPortfolioBox">
        <div class="card card-modern border-primary">
            <div class="card-header bg-primary-subtle text-primary fw-bold">
                <i class="bi bi-kanban-fill me-2"></i>Publikasikan Karya Proyek Baru (+150 XP)
            </div>
            <div class="card-body">
                <form method="POST" action="<?= e(url('/portfolio')) ?>" class="row g-3">
                    <?= csrf_field() ?>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Judul Proyek / Karya *</label>
                        <input type="text" name="title" class="form-control" placeholder="Contoh: Aplikasi E-Commerce PHP MVC / Laporan Audit PSAK" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small fw-semibold">Kategori *</label>
                        <select name="category" class="form-select">
                            <?php foreach (['Kids Coding & Game', 'Aplikasi Web & Mobile', 'Data Science & AI', 'Bisnis & Digital Marketing', 'Laporan Keuangan & Pajak', 'Desain UI/UX & Kreatif', 'Proyek Akhir UP SKILLING'] as $cat): ?>
                                <option value="<?= e($cat) ?>"><?= e($cat) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small fw-semibold">Terkait Modul Kursus</label>
                        <select name="course_id" class="form-select">
                            <option value="0">-- Umum / Mandiri --</option>
                            <?php foreach ($courses as $c): ?>
                                <option value="<?= (int) $c['id'] ?>"><?= e($c['code'] . ' - ' . $c['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Tools / Teknologi Digunakan</label>
                        <input type="text" name="tech_stack" class="form-control" placeholder="Contoh: Scratch, Roblox Studio, Python, Laravel, Figma, Excel, Power BI">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Tautan Demo / GitHub / Figma / Drive</label>
                        <input type="url" name="project_url" class="form-control" placeholder="https://github.com/... atau https://figma.com/...">
                    </div>
                    <div class="col-12">
                        <label class="form-label small fw-semibold">Deskripsi &amp; Hasil Proyek *</label>
                        <textarea name="description" rows="3" class="form-control" placeholder="Jelaskan masalah yang diselesaikan, fitur/metode utama, dan capaian hasil karya Anda..." required></textarea>
                    </div>
                    <div class="col-12">
                        <button type="submit" class="btn btn-success fw-bold px-4"><i class="bi bi-rocket-takeoff-fill me-1"></i>Publikasikan Portofolio</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
<?php endif; ?>

<div class="row g-4">
    <?php if (empty($portfolios)): ?>
        <div class="col-12">
            <div class="card card-modern p-5 text-center text-muted">Belum ada karya portofolio yang dipublikasikan.</div>
        </div>
    <?php else: foreach ($portfolios as $p): ?>
        <?php $isMine = ($isMhs && (int) $p['student_id'] === $myStudentId); ?>
        <div class="col-md-6">
            <div class="card card-modern h-100 rb-card-pop <?= (int) $p['mentor_endorsed'] === 1 ? 'border-warning' : '' ?>">
                <div class="card-body d-flex flex-column">
                    <div class="d-flex justify-content-between align-items-start gap-2 mb-2 flex-wrap">
                        <div class="d-flex flex-wrap gap-1">
                            <span class="badge bg-primary-subtle text-primary border border-primary-subtle"><?= e($p['category']) ?></span>
                            <span class="badge bg-light text-dark border"><?= e($p['prodi_code']) ?></span>
                            <?php if (!empty($p['course_code'])): ?>
                                <span class="badge bg-info-subtle text-info-emphasis"><?= e($p['course_code']) ?></span>
                            <?php endif; ?>
                        </div>
                        <?php if ((int) $p['mentor_endorsed'] === 1): ?>
                            <span class="badge bg-warning text-dark fw-bold rounded-pill px-2 py-1">
                                <i class="bi bi-patch-check-fill me-1"></i>Mentor Endorsed ★
                            </span>
                        <?php endif; ?>
                    </div>

                    <h3 class="h5 fw-bold text-dark mb-1"><?= e($p['title']) ?></h3>
                    <div class="small text-muted mb-3">
                        <i class="bi bi-person-circle me-1"></i><strong><?= e($p['student_name']) ?></strong> (<?= e($p['nim']) ?>) &bull; <?= e($p['prodi_name']) ?>
                    </div>

                    <p class="small text-secondary flex-grow-1 mb-3"><?= nl2br(e($p['description'])) ?></p>

                    <?php if (!empty($p['tech_stack'])): ?>
                        <div class="mb-3">
                            <?php foreach (array_filter(array_map('trim', explode(',', (string) $p['tech_stack']))) as $tag): ?>
                                <span class="badge bg-light text-secondary border me-1 mb-1"><?= e($tag) ?></span>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>

                    <?php if ((int) $p['mentor_endorsed'] === 1 && !empty($p['mentor_comment'])): ?>
                        <div class="p-2 px-3 rounded-3 bg-warning-subtle border border-warning-subtle small text-dark mb-3">
                            <i class="bi bi-quote text-warning-emphasis me-1"></i><em><?= e($p['mentor_comment']) ?></em>
                            <div class="text-muted mt-1" style="font-size:0.74rem;">&mdash; <?= e($p['endorser_name'] ?? 'Mentor Ruang Belajar') ?></div>
                        </div>
                    <?php endif; ?>

                    <div class="pt-2 border-top d-flex justify-content-between align-items-center flex-wrap gap-2">
                        <div>
                            <?php if (!empty($p['project_url'])): ?>
                                <a href="<?= e($p['project_url']) ?>" target="_blank" rel="noopener" class="btn btn-sm btn-outline-primary rounded-pill">
                                    <i class="bi bi-box-arrow-up-right me-1"></i>Lihat Demo / Sumber
                                </a>
                            <?php endif; ?>
                        </div>
                        <div class="d-flex gap-2 align-items-center">
                            <?php if ($canEndorse && (int) $p['mentor_endorsed'] === 0): ?>
                                <form method="POST" action="<?= e(url('/portfolio/' . (int) $p['id'] . '/endorse')) ?>" class="d-inline-flex gap-1">
                                    <?= csrf_field() ?>
                                    <input type="text" name="mentor_comment" class="form-control form-control-sm" style="width:160px;" placeholder="Apresiasi mentor...">
                                    <button type="submit" class="btn btn-sm btn-warning fw-bold text-dark"><i class="bi bi-star-fill me-1"></i>Endorse</button>
                                </form>
                            <?php endif; ?>
                            <?php if ($isMine || $role === 'admin_akademik'): ?>
                                <form method="POST" action="<?= e(url('/portfolio/' . (int) $p['id'] . '/delete')) ?>" onsubmit="return confirm('Hapus proyek portofolio ini?');">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                </form>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    <?php endforeach; endif; ?>
</div>
