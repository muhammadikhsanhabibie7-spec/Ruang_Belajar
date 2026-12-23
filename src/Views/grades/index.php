<div class="card card-modern mb-4">
    <div class="card-body">
        <form method="GET" action="<?= e(url('/grades')) ?>" class="row g-2 align-items-end">
            <div class="col-md-5">
                <label class="form-label small fw-semibold">Periode Batch</label>
                <select name="academic_year_id" class="form-select">
                    <?php foreach ($years as $y): ?>
                        <option value="<?= $y['id'] ?>" <?= ((int)$yearFilter === (int)$y['id']) ? 'selected' : '' ?>><?= e($y['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-primary"><i class="bi bi-funnel me-1"></i>Tampilkan</button>
            </div>
        </form>
    </div>
</div>

<div class="card card-modern">
    <div class="card-header"><i class="bi bi-award text-primary me-2"></i>Daftar Kelas &mdash; Penilaian Tugas Mandiri &amp; Sertifikat</div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
            <tr><th>Modul Kursus</th><th>Kelas</th><th>Tutor / Mentor</th><th>Peserta</th><th>Progress Penilaian</th><th>Finalisasi</th><th class="text-end">Aksi</th></tr>
            </thead>
            <tbody>
            <?php foreach ($schedules as $s): ?>
                <tr>
                    <td>
                        <div class="fw-semibold"><code><?= e($s['course_code']) ?></code> <?= e($s['course_name']) ?></div>
                        <small class="text-muted"><?= e($s['prodi_code']) ?> &bull; <?= max(8, (int)$s['credits'] * 4) ?> Jam</small>
                    </td>
                    <td><span class="badge bg-primary-subtle text-primary-emphasis">Kelas <?= e($s['class_name']) ?></span></td>
                    <td><?= e($s['lecturer_name']) ?></td>
                    <td><?= (int)$s['student_count'] ?> Peserta</td>
                    <td><?= (int)$s['graded_count'] ?> / <?= (int)$s['student_count'] ?></td>
                    <td>
                        <?php if ((int)$s['student_count'] > 0 && (int)$s['finalized_count'] === (int)$s['student_count']): ?>
                            <span class="badge bg-success">Sudah Final</span>
                        <?php elseif ((int)$s['graded_count'] > 0): ?>
                            <span class="badge bg-warning-subtle text-warning-emphasis">Draft / Berjalan</span>
                        <?php else: ?>
                            <span class="badge bg-secondary-subtle text-secondary-emphasis">Belum Diinput</span>
                        <?php endif; ?>
                    </td>
                    <td class="text-end text-nowrap">
                        <a href="<?= e(url('/grades/class/' . $s['id'])) ?>" class="btn btn-sm btn-primary"><i class="bi bi-pencil-square me-1"></i>Kelola Nilai</a>
                        <a href="<?= e(url('/grades/class/' . $s['id'] . '/excel')) ?>" class="btn btn-sm btn-outline-success" title="Export Excel"><i class="bi bi-file-earmark-excel"></i></a>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
