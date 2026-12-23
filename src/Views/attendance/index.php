<div class="card card-modern mb-4">
    <div class="card-body">
        <form method="GET" action="<?= e(url('/attendance')) ?>" class="row g-2 align-items-end">
            <div class="col-md-5">
                <label class="form-label small fw-semibold">Periode Batch</label>
                <select name="academic_year_id" class="form-select">
                    <?php foreach ($years as $y): ?>
                        <option value="<?= $y['id'] ?>" <?= ((int)$yearFilter === (int)$y['id']) ? 'selected' : '' ?>><?= e($y['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-primary"><i class="bi bi-funnel me-1"></i>Filter</button>
            </div>
        </form>
    </div>
</div>

<div class="card card-modern">
    <div class="card-header"><i class="bi bi-clipboard2-check text-primary me-2"></i>Daftar Kelas Kursus &mdash; Kehadiran Sesi Belajar</div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
            <tr><th>Modul Kursus</th><th>Kelas</th><th>Jadwal &amp; Ruang</th><th>Tutor / Mentor</th><th>Peserta Aktif</th><th>Sesi Tercatat</th><th class="text-end">Aksi</th></tr>
            </thead>
            <tbody>
            <?php foreach ($schedules as $s): ?>
                <tr>
                    <td><code><?= e($s['course_code']) ?></code> <span class="fw-semibold"><?= e($s['course_name']) ?></span></td>
                    <td><span class="badge bg-primary-subtle text-primary-emphasis">Kelas <?= e($s['class_name']) ?></span></td>
                    <td><?= e($s['day_of_week']) ?>, <?= e(substr($s['start_time'],0,5)) ?>-<?= e(substr($s['end_time'],0,5)) ?> (<?= e($s['room_code']) ?>)</td>
                    <td><?= e($s['lecturer_name']) ?></td>
                    <td><?= (int)$s['student_count'] ?> Peserta</td>
                    <td>Pertemuan ke-<?= (int)$s['last_meeting'] ?></td>
                    <td class="text-end text-nowrap">
                        <?php if (in_array($currentUser['role_name'], ['admin_akademik', 'dosen'], true)): ?>
                            <a href="<?= e(url('/attendance/class/' . $s['id'])) ?>" class="btn btn-sm btn-primary"><i class="bi bi-check2-square me-1"></i>Input Presensi</a>
                        <?php endif; ?>
                        <a href="<?= e(url('/attendance/class/' . $s['id'] . '/recap')) ?>" class="btn btn-sm btn-outline-secondary"><i class="bi bi-table me-1"></i>Rekap</a>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
