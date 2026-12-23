<?php if (!$student || !$activeYear): ?>
    <div class="alert alert-warning">Data peserta atau periode batch aktif tidak tersedia. Hubungi Administrator Akademi Ruang Belajar.</div>
<?php else: ?>
    <?php $editable = in_array($krs['status'], ['draft', 'revision'], true) && $windowOpen; ?>
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card card-modern h-100 p-3">
                <div class="small text-muted">Identitas Peserta Kursus</div>
                <div class="fw-bold fs-6"><?= e($student['full_name']) ?></div>
                <div class="small">ID Peserta: <code><?= e($student['nim']) ?></code> &bull; <?= e($student['prodi_code']) ?> (Tahap <?= (int)$student['current_semester'] ?>)</div>
                <div class="small text-muted mt-1">Mentor Pembimbing: <?= e($student['advisor_name'] ?: '-') ?></div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card card-modern h-100 p-3">
                <div class="small text-muted">Periode Batch &amp; Pendaftaran Kelas</div>
                <div class="fw-bold"><?= e($activeYear['name']) ?></div>
                <div class="small text-muted"><?= e(format_date_id($activeYear['krs_start_date'])) ?> s.d. <?= e(format_date_id($activeYear['krs_end_date'])) ?></div>
                <div class="mt-1"><?= $windowOpen ? '<span class="badge bg-success-subtle text-success-emphasis">Pendaftaran Batch Dibuka</span>' : '<span class="badge bg-danger-subtle text-danger-emphasis">Pendaftaran Batch Ditutup</span>' ?></div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card card-modern h-100 p-3">
                <div class="small text-muted">Status &amp; Kuota Unit Modul</div>
                <div class="d-flex justify-content-between align-items-center mt-1">
                    <span class="fs-4 fw-bold text-primary"><?= (int) $krs['total_credits'] ?> / <?= $maxCredits ?> Unit</span>
                    <?= krs_status_badge($krs['status']) ?>
                </div>
                <div class="small text-muted mt-1">
                    Skor Evaluasi Batch Lalu: <?= $prevIps !== null ? number_format(min(100, round($prevIps * 25, 1)), 1) . ' / 100' : 'Peserta Baru (Kuota 20 Unit)' ?>
                </div>
            </div>
        </div>
    </div>

    <?php if (!empty($krs['validation_notes'])): ?>
        <div class="alert alert-info shadow-sm">
            <strong><i class="bi bi-chat-square-text me-2"></i>Catatan Verifikasi Mentor / Akademi:</strong> <?= e($krs['validation_notes']) ?>
        </div>
    <?php endif; ?>

    <!-- Modul Kursus Terpilih -->
    <div class="card card-modern mb-4">
        <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
            <span><i class="bi bi-card-checklist text-primary me-2"></i>Daftar Modul Kursus Dipilih (<?= count($details) ?> Modul &bull; <?= (int)$krs['total_credits'] ?> Unit)</span>
            <div class="d-flex gap-2">
                <a href="<?= e(url('/krs/pdf')) ?>" class="btn btn-sm btn-outline-danger"><i class="bi bi-file-earmark-pdf me-1"></i>Cetak Kartu Kelas PDF</a>
                <?php if ($editable && !empty($details)): ?>
                    <form method="POST" action="<?= e(url('/krs/submit')) ?>" onsubmit="return confirm('Ajukan rencana belajar kelas kursus ini untuk diverifikasi mentor?');">
                        <?= csrf_field() ?>
                        <input type="hidden" name="krs_id" value="<?= (int)$krs['id'] ?>">
                        <button type="submit" class="btn btn-sm btn-success"><i class="bi bi-send-check me-1"></i>Ajukan Pendaftaran Kelas</button>
                    </form>
                <?php endif; ?>
            </div>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                <tr><th>Kode</th><th>Modul Kursus</th><th>Kelas</th><th>Unit</th><th>Jadwal</th><th>Ruang / Studio</th><th>Tutor / Mentor</th><?php if ($editable): ?><th class="text-end">Hapus</th><?php endif; ?></tr>
                </thead>
                <tbody>
                <?php if (empty($details)): ?>
                    <tr><td colspan="8" class="text-center text-muted py-4">Belum ada modul kursus yang dipilih. Silakan pilih dari daftar kelas UP SKILLING di bawah.</td></tr>
                <?php else: foreach ($details as $d): ?>
                    <tr>
                        <td><code><?= e($d['course_code']) ?></code></td>
                        <td class="fw-semibold"><?= e($d['course_name']) ?></td>
                        <td><span class="badge bg-primary-subtle text-primary-emphasis">Kelas <?= e($d['class_name']) ?></span></td>
                        <td><?= (int)$d['credits'] ?></td>
                        <td><?= e($d['day_of_week']) ?>, <?= e(substr($d['start_time'],0,5)) ?>-<?= e(substr($d['end_time'],0,5)) ?></td>
                        <td><?= e($d['room_code']) ?></td>
                        <td><?= e($d['lecturer_name']) ?></td>
                        <?php if ($editable): ?>
                            <td class="text-end">
                                <form method="POST" action="<?= e(url('/krs/remove/' . $d['krs_detail_id'])) ?>" class="d-inline">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-x-lg"></i> Hapus</button>
                                </form>
                            </td>
                        <?php endif; ?>
                    </tr>
                <?php endforeach; endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <?php if ($editable): ?>
        <div class="card card-modern">
            <div class="card-header"><i class="bi bi-plus-circle text-success me-2"></i>Penawaran Kelas Kursus Nonformal Batch Aktif</div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                    <tr><th>Kode / Modul Kursus</th><th>Jalur &amp; Level</th><th>Unit</th><th>Jadwal &amp; Ruang</th><th>Tutor</th><th>Kuota</th><th>Keterangan</th><th class="text-end">Pilih</th></tr>
                    </thead>
                    <tbody>
                    <?php foreach ($availableSchedules as $sch): ?>
                        <tr>
                            <td>
                                <div class="fw-semibold"><code><?= e($sch['course_code']) ?></code> <?= e($sch['course_name']) ?></div>
                                <small class="text-muted">Kelas <?= e($sch['class_name']) ?> &bull; <?= $sch['course_type'] === 'Wajib' ? 'Inti' : 'Pilihan' ?></small>
                            </td>
                            <td><span class="badge bg-light text-dark border"><?= e($sch['prodi_code']) ?></span> L<?= min(4, max(1, (int) ceil(((int)$sch['semester_recommended']) / 2))) ?></td>
                            <td><?= (int)$sch['credits'] ?></td>
                            <td>
                                <div><?= e($sch['day_of_week']) ?>, <?= e(substr($sch['start_time'],0,5)) ?>-<?= e(substr($sch['end_time'],0,5)) ?></div>
                                <small class="text-muted"><?= e($sch['room_code']) ?></small>
                            </td>
                            <td><small><?= e($sch['lecturer_name']) ?></small></td>
                            <td><?= (int)$sch['enrolled_count'] ?> / <?= (int)$sch['quota'] ?></td>
                            <td>
                                <?php if ($sch['in_krs']): ?>
                                    <span class="badge bg-success-subtle text-success-emphasis">Sudah Diambil</span>
                                <?php elseif ($sch['course_taken']): ?>
                                    <span class="badge bg-secondary-subtle text-secondary-emphasis">Modul Sudah Dipilih</span>
                                <?php elseif (!$sch['prereq_met']): ?>
                                    <span class="badge bg-danger-subtle text-danger-emphasis">Prasyarat: <?= e($sch['prereq_code']) ?></span>
                                <?php elseif ($sch['conflict_with']): ?>
                                    <span class="badge bg-warning-subtle text-warning-emphasis">Bentrok: <?= e($sch['conflict_with']) ?></span>
                                <?php elseif ($sch['is_full']): ?>
                                    <span class="badge bg-danger-subtle text-danger-emphasis">Kuota Penuh</span>
                                <?php else: ?>
                                    <span class="badge bg-info-subtle text-info-emphasis">Tersedia</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-end">
                                <?php if (!$sch['in_krs'] && !$sch['course_taken'] && $sch['prereq_met'] && !$sch['conflict_with'] && !$sch['is_full']): ?>
                                    <form method="POST" action="<?= e(url('/krs/add')) ?>" class="d-inline">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="class_schedule_id" value="<?= (int)$sch['id'] ?>">
                                        <button type="submit" class="btn btn-sm btn-primary"><i class="bi bi-plus-lg me-1"></i>Ambil</button>
                                    </form>
                                <?php else: ?>
                                    <button type="button" class="btn btn-sm btn-light border" disabled>-</button>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php endif; ?>
<?php endif; ?>
