<div class="mb-3"><a href="<?= e(url('/krs-validation')) ?>" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left me-1"></i>Kembali ke Antrean KRS</a></div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card card-modern mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-person-lines-fill text-primary me-2"></i><?= e($krs['student_name']) ?> (NIM <?= e($krs['nim']) ?>)</span>
                <?= krs_status_badge($krs['status']) ?>
            </div>
            <div class="card-body">
                <div class="row g-2 small mb-3">
                    <div class="col-md-4"><strong>Program Studi:</strong> <?= e($krs['prodi_name']) ?></div>
                    <div class="col-md-4"><strong>Semester:</strong> <?= (int)$krs['current_semester'] ?> (Angk. <?= (int)$krs['entry_year'] ?>)</div>
                    <div class="col-md-4"><strong>Tahun Akademik:</strong> <?= e($krs['ay_code']) ?></div>
                    <div class="col-md-4"><strong>IPS Sebelumnya:</strong> <?= $prevIps !== null ? number_format($prevIps, 2) : '-' ?></div>
                    <div class="col-md-4"><strong>Batas Maks SKS:</strong> <?= $maxCredits ?> SKS</div>
                    <div class="col-md-4"><strong>Total SKS Diajukan:</strong> <span class="fw-bold text-primary"><?= (int)$krs['total_credits'] ?> SKS</span></div>
                </div>

                <div class="table-responsive">
                    <table class="table table-sm table-bordered align-middle mb-0">
                        <thead><tr><th>Kode</th><th>Nama Mata Kuliah</th><th>Kelas</th><th>SKS</th><th>Jadwal</th><th>Ruang</th><th>Dosen</th></tr></thead>
                        <tbody>
                        <?php foreach ($details as $d): ?>
                            <tr>
                                <td><code><?= e($d['course_code']) ?></code></td>
                                <td class="fw-semibold"><?= e($d['course_name']) ?></td>
                                <td><?= e($d['class_name']) ?></td>
                                <td><?= (int)$d['credits'] ?></td>
                                <td><?= e($d['day_of_week']) ?>, <?= e(substr($d['start_time'],0,5)) ?>-<?= e(substr($d['end_time'],0,5)) ?></td>
                                <td><?= e($d['room_code']) ?></td>
                                <td><?= e($d['lecturer_name']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card card-modern">
            <div class="card-header"><i class="bi bi-shield-check text-primary me-2"></i>Keputusan Validasi KRS</div>
            <div class="card-body">
                <?php if ($krs['status'] === 'draft'): ?>
                    <div class="alert alert-secondary small mb-0">KRS ini masih berstatus <strong>Draft</strong> dan belum diajukan oleh mahasiswa.</div>
                <?php else: ?>
                    <form method="POST" action="<?= e(url('/krs-validation/' . $krs['id'] . '/process')) ?>">
                        <?= csrf_field() ?>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Keputusan Validasi <span class="text-danger">*</span></label>
                            <select name="decision" class="form-select" required>
                                <option value="approved" <?= ($krs['status'] === 'approved') ? 'selected' : '' ?>>Setujui KRS (Approved)</option>
                                <option value="revision" <?= ($krs['status'] === 'revision') ? 'selected' : '' ?>>Kembalikan untuk Revisi</option>
                                <option value="rejected" <?= ($krs['status'] === 'rejected') ? 'selected' : '' ?>>Tolak KRS (Rejected)</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Catatan Dosen Wali / Akademik</label>
                            <textarea name="validation_notes" class="form-control" rows="4" placeholder="Tuliskan catatan arahan akademik..."><?= e($krs['validation_notes'] ?? '') ?></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary w-100"><i class="bi bi-check2-circle me-1"></i>Simpan Keputusan Validasi</button>
                    </form>
                <?php endif; ?>

                <?php if (!empty($krs['validated_at'])): ?>
                    <hr>
                    <div class="small text-muted">
                        <div><strong>Terakhir divalidasi oleh:</strong> <?= e($krs['validator_name'] ?: '-') ?></div>
                        <div><strong>Waktu:</strong> <?= e($krs['validated_at']) ?></div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
