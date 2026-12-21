<div class="mb-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
    <div>
        <a href="<?= e(url('/attendance')) ?>" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left me-1"></i>Daftar Kelas</a>
        <a href="<?= e(url('/attendance/class/' . $schedule['id'] . '/recap')) ?>" class="btn btn-outline-primary btn-sm ms-1"><i class="bi bi-table me-1"></i>Rekap 16 Pertemuan</a>
    </div>
    <div class="d-flex gap-1 flex-wrap">
        <?php for ($m = 1; $m <= 16; $m++): ?>
            <a href="<?= e(url('/attendance/class/' . $schedule['id'] . '?meeting=' . $m)) ?>"
               class="btn btn-sm <?= ($meeting === $m) ? 'btn-primary' : 'btn-outline-secondary' ?>">
                P<?= $m ?>
            </a>
        <?php endfor; ?>
    </div>
</div>

<div class="card card-modern">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="bi bi-clipboard-check text-primary me-2"></i><?= e($schedule['course_code'] . ' - ' . $schedule['course_name']) ?> (Kelas <?= e($schedule['class_name']) ?>) &bull; Pertemuan <?= $meeting ?></span>
        <button type="button" id="btn-mark-all-present" class="btn btn-sm btn-outline-success"><i class="bi bi-check-all me-1"></i>Tandai Semua Hadir</button>
    </div>
    <div class="card-body">
        <?php if (empty($students)): ?>
            <div class="alert alert-warning mb-0">Belum ada mahasiswa dengan KRS berstatus <strong>Disetujui (Approved)</strong> pada kelas ini.</div>
        <?php else: ?>
            <form method="POST" action="<?= e(url('/attendance/class/' . $schedule['id'])) ?>">
                <?= csrf_field() ?>
                <input type="hidden" name="meeting_number" value="<?= $meeting ?>">
                <div class="row g-3 mb-4">
                    <div class="col-md-3">
                        <label class="form-label fw-semibold">Tanggal Pertemuan</label>
                        <input type="date" name="meeting_date" class="form-control" value="<?= e($meetingDate) ?>" required>
                    </div>
                    <div class="col-md-9">
                        <label class="form-label fw-semibold">Materi / Topik Perkuliahan</label>
                        <input type="text" name="topic" class="form-control" value="<?= e($topic) ?>" placeholder="Contoh: Pengenalan Desain Basis Data & Normalisasi">
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead><tr><th width="5%">No</th><th width="14%">NIM</th><th width="30%">Nama Mahasiswa</th><th width="20%">Status Kehadiran</th><th>Keterangan</th></tr></thead>
                        <tbody>
                        <?php $no = 1; foreach ($students as $st): ?>
                            <?php $curStatus = $st['att_status'] ?? 'present'; ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td><code><?= e($st['nim']) ?></code></td>
                                <td class="fw-semibold"><?= e($st['full_name']) ?></td>
                                <td>
                                    <select name="status[<?= (int)$st['krs_detail_id'] ?>]" class="form-select form-select-sm att-status-select">
                                        <option value="present" <?= ($curStatus === 'present') ? 'selected' : '' ?>>Hadir (H)</option>
                                        <option value="excused" <?= ($curStatus === 'excused') ? 'selected' : '' ?>>Izin (I)</option>
                                        <option value="sick" <?= ($curStatus === 'sick') ? 'selected' : '' ?>>Sakit (S)</option>
                                        <option value="absent" <?= ($curStatus === 'absent') ? 'selected' : '' ?>>Alpa (A)</option>
                                    </select>
                                </td>
                                <td>
                                    <input type="text" name="notes[<?= (int)$st['krs_detail_id'] ?>]" class="form-control form-control-sm" value="<?= e($st['att_notes'] ?? '') ?>" placeholder="Catatan opsional...">
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <button type="submit" class="btn btn-primary mt-2"><i class="bi bi-save me-1"></i>Simpan Presensi Pertemuan <?= $meeting ?></button>
            </form>
        <?php endif; ?>
    </div>
</div>
