<div class="mb-3"><a href="<?= e(url('/lecturers')) ?>" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left me-1"></i>Kembali</a></div>

<div class="row g-4">
    <div class="col-lg-4">
        <div class="card card-modern">
            <div class="card-header"><i class="bi bi-person-badge text-primary me-2"></i>Profil Tutor &amp; Mentor</div>
            <div class="card-body">
                <table class="table table-sm table-borderless mb-0">
                    <tr><th class="text-muted">ID Tutor</th><td><code><?= e($lecturer['nidn']) ?></code></td></tr>
                    <tr><th class="text-muted">Kode Sertifikasi</th><td><?= e($lecturer['nip'] ?: '-') ?></td></tr>
                    <tr><th class="text-muted">Nama</th><td class="fw-bold"><?= e($lecturer['full_name']) ?></td></tr>
                    <tr><th class="text-muted">Bidang Akademi</th><td><?= e($lecturer['prodi_name']) ?></td></tr>
                    <tr><th class="text-muted">Peran Pengajar</th><td><?= e($lecturer['academic_rank']) ?></td></tr>
                    <tr><th class="text-muted">Keahlian</th><td><?= e($lecturer['specialization'] ?: '-') ?></td></tr>
                    <tr><th class="text-muted">Studio / Ruang</th><td><?= e($lecturer['office_room'] ?: '-') ?></td></tr>
                </table>
            </div>
        </div>
    </div>
    <div class="col-lg-8">
        <div class="card card-modern mb-4">
            <div class="card-header"><i class="bi bi-easel text-primary me-2"></i>Riwayat Kelas UP SKILLING Diampu (<?= count($classes) ?>)</div>
            <div class="table-responsive">
                <table class="table table-sm align-middle mb-0">
                    <thead><tr><th>Periode Batch</th><th>Modul Kursus</th><th>Kelas</th><th>Jadwal</th><th>Ruang / Studio</th></tr></thead>
                    <tbody>
                    <?php foreach ($classes as $c): ?>
                        <tr>
                            <td><?= e($c['academic_year_name']) ?></td>
                            <td><code><?= e($c['course_code']) ?></code> <?= e($c['course_name']) ?></td>
                            <td><?= e($c['class_name']) ?></td>
                            <td><?= e($c['day_of_week']) ?>, <?= e(substr($c['start_time'],0,5)) ?>-<?= e(substr($c['end_time'],0,5)) ?></td>
                            <td><?= e($c['room_code']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card card-modern">
            <div class="card-header"><i class="bi bi-people text-success me-2"></i>Peserta Kursus Bimbingan (<?= count($advisees) ?>)</div>
            <div class="table-responsive">
                <table class="table table-sm align-middle mb-0">
                    <thead><tr><th>ID Peserta</th><th>Nama Peserta</th><th>Jalur</th><th>Tahun Gabung</th><th>Tahap</th></tr></thead>
                    <tbody>
                    <?php foreach ($advisees as $a): ?>
                        <tr>
                            <td><code><?= e($a['nim']) ?></code></td>
                            <td><?= e($a['full_name']) ?></td>
                            <td><?= e($a['prodi_code']) ?></td>
                            <td><?= (int) $a['entry_year'] ?></td>
                            <td>Tahap <?= (int) $a['current_semester'] ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
