<?php if (!$student || !$activeYear): ?>
    <div class="alert alert-warning">Data mahasiswa atau tahun akademik aktif tidak tersedia. Hubungi Bagian Akademik.</div>
<?php else: ?>
    <?php $editable = in_array($krs['status'], ['draft', 'revision'], true) && $windowOpen; ?>
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card card-modern h-100 p-3">
                <div class="small text-muted">Identitas Mahasiswa</div>
                <div class="fw-bold fs-6"><?= e($student['full_name']) ?></div>
                <div class="small">NIM: <code><?= e($student['nim']) ?></code> &bull; <?= e($student['prodi_code']) ?> (Sem. <?= (int)$student['current_semester'] ?>)</div>
                <div class="small text-muted mt-1">Dosen Wali: <?= e($student['advisor_name'] ?: '-') ?></div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card card-modern h-100 p-3">
                <div class="small text-muted">Tahun Akademik &amp; Periode KRS</div>
                <div class="fw-bold"><?= e($activeYear['name']) ?></div>
                <div class="small text-muted"><?= e(format_date_id($activeYear['krs_start_date'])) ?> s.d. <?= e(format_date_id($activeYear['krs_end_date'])) ?></div>
                <div class="mt-1"><?= $windowOpen ? '<span class="badge bg-success-subtle text-success-emphasis">Periode KRS Dibuka</span>' : '<span class="badge bg-danger-subtle text-danger-emphasis">Periode KRS Ditutup</span>' ?></div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card card-modern h-100 p-3">
                <div class="small text-muted">Status &amp; Beban SKS</div>
                <div class="d-flex justify-content-between align-items-center mt-1">
                    <span class="fs-4 fw-bold text-primary"><?= (int) $krs['total_credits'] ?> / <?= $maxCredits ?> SKS</span>
                    <?= krs_status_badge($krs['status']) ?>
                </div>
                <div class="small text-muted mt-1">
                    IPS Sebelumnya: <?= $prevIps !== null ? number_format($prevIps, 2) : 'Belum ada (Default 20 SKS)' ?>
                </div>
            </div>
        </div>
    </div>

    <?php if (!empty($krs['validation_notes'])): ?>
        <div class="alert alert-info shadow-sm">
            <strong><i class="bi bi-chat-square-text me-2"></i>Catatan Validasi Dosen Wali / Akademik:</strong> <?= e($krs['validation_notes']) ?>
        </div>
    <?php endif; ?>

    <!-- Mata Kuliah Terpilih di KRS -->
    <div class="card card-modern mb-4">
        <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
            <span><i class="bi bi-card-checklist text-primary me-2"></i>Daftar Mata Kuliah Dipilih (<?= count($details) ?> MK &bull; <?= (int)$krs['total_credits'] ?> SKS)</span>
            <div class="d-flex gap-2">
                <a href="<?= e(url('/krs/pdf')) ?>" class="btn btn-sm btn-outline-danger"><i class="bi bi-file-earmark-pdf me-1"></i>Cetak PDF KRS</a>
                <?php if ($editable && !empty($details)): ?>
                    <form method="POST" action="<?= e(url('/krs/submit')) ?>" onsubmit="return confirm('Ajukan KRS ini ke Dosen Wali untuk divalidasi?');">
                        <?= csrf_field() ?>
                        <input type="hidden" name="krs_id" value="<?= (int)$krs['id'] ?>">
                        <button type="submit" class="btn btn-sm btn-success"><i class="bi bi-send-check me-1"></i>Ajukan KRS ke Dosen Wali</button>
                    </form>
                <?php endif; ?>
            </div>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                <tr><th>Kode</th><th>Mata Kuliah</th><th>Kelas</th><th>SKS</th><th>Jadwal</th><th>Ruang</th><th>Dosen Pengampu</th><?php if ($editable): ?><th class="text-end">Hapus</th><?php endif; ?></tr>
                </thead>
                <tbody>
                <?php if (empty($details)): ?>
                    <tr><td colspan="8" class="text-center text-muted py-4">Belum ada mata kuliah yang dipilih. Silakan pilih dari daftar kelas di bawah.</td></tr>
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
            <div class="card-header"><i class="bi bi-plus-circle text-success me-2"></i>Penawaran Kelas Perkuliahan Semester Aktif</div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                    <tr><th>Kode / Mata Kuliah</th><th>Prodi &amp; Sem</th><th>SKS</th><th>Jadwal &amp; Ruang</th><th>Dosen</th><th>Kuota</th><th>Keterangan</th><th class="text-end">Pilih</th></tr>
                    </thead>
                    <tbody>
                    <?php foreach ($availableSchedules as $sch): ?>
                        <tr>
                            <td>
                                <div class="fw-semibold"><code><?= e($sch['course_code']) ?></code> <?= e($sch['course_name']) ?></div>
                                <small class="text-muted">Kelas <?= e($sch['class_name']) ?> &bull; <?= e($sch['course_type']) ?></small>
                            </td>
                            <td><span class="badge bg-light text-dark border"><?= e($sch['prodi_code']) ?></span> Sem. <?= (int)$sch['semester_recommended'] ?></td>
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
                                    <span class="badge bg-secondary-subtle text-secondary-emphasis">MK Sudah di KRS</span>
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
