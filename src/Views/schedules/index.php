<div class="card card-modern mb-4">
    <div class="card-body">
        <form method="GET" action="<?= e(url('/schedules')) ?>" class="row g-2 align-items-end">
            <div class="col-md-4">
                <label class="form-label small fw-semibold">Periode Batch</label>
                <select name="academic_year_id" class="form-select">
                    <?php foreach ($years as $y): ?>
                        <option value="<?= $y['id'] ?>" <?= ((int)$filters['academic_year_id'] === (int)$y['id']) ? 'selected' : '' ?>>
                            <?= e($y['name']) ?> <?= (int)$y['is_active'] === 1 ? '(Aktif)' : '' ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label small fw-semibold">Akademi / Jalur Skill</label>
                <select name="prodi_id" class="form-select">
                    <option value="">Semua Akademi / Jalur</option>
                    <?php foreach ($prodis as $p): ?>
                        <option value="<?= $p['id'] ?>" <?= ((int)$filters['prodi_id'] === (int)$p['id']) ? 'selected' : '' ?>><?= e($p['code'] . ' - ' . $p['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <?php if ($currentUser['role_name'] === 'dosen'): ?>
                <input type="hidden" name="all" value="1">
            <?php endif; ?>
            <div class="col-md-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary text-nowrap flex-grow-1"><i class="bi bi-funnel me-1"></i>Tampilkan</button>
                <?php if (in_array($currentUser['role_name'], ['admin_akademik', 'kaprodi'], true)): ?>
                    <a href="<?= e(url('/schedules/create')) ?>" class="btn btn-success text-nowrap"><i class="bi bi-plus-lg"></i> Tambah</a>
                <?php endif; ?>
            </div>
        </form>
    </div>
</div>

<div class="card card-modern">
    <div class="card-header"><i class="bi bi-calendar3-week text-primary me-2"></i>Jadwal Live Webinar &amp; Mentoring (<?= count($schedules) ?> kelas)</div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
            <tr><th>Hari &amp; Jam</th><th>Modul Kursus</th><th>Kelas</th><th>Tutor / Mentor</th><th>Ruang / Studio</th><th>Kuota</th>
                <?php if (in_array($currentUser['role_name'], ['admin_akademik', 'kaprodi'], true)): ?><th class="text-end">Aksi</th><?php endif; ?>
            </tr>
            </thead>
            <tbody>
            <?php $elService = new \App\Services\ElearningService(); ?>
            <?php if (empty($schedules)): ?>
                <tr><td colspan="7" class="text-center text-muted py-4">Belum ada jadwal live webinar untuk filter ini.</td></tr>
            <?php else: foreach ($schedules as $s): ?>
                <?php $elAccess = $elService->checkScheduleAccess($s, $currentUser); ?>
                <tr>
                    <td>
                        <a href="<?= e(url('/elearning/class/' . $s['id'])) ?>" class="text-decoration-none d-inline-block p-1 rounded border <?= $elAccess['allowed'] ? 'border-primary-subtle bg-primary-subtle' : 'border-secondary-subtle bg-light' ?>" title="<?= e($elAccess['allowed'] ? 'Klik untuk masuk Ruang Kelas Interaktif (LMS)' : $elAccess['reason']) ?>">
                            <div class="fw-semibold text-dark d-flex align-items-center gap-1">
                                <i class="bi bi-<?= $elAccess['allowed'] ? 'laptop text-primary' : 'lock-fill text-secondary' ?>"></i>
                                <span><?= e($s['day_of_week']) ?></span>
                            </div>
                            <small class="text-muted d-block"><?= e(substr($s['start_time'],0,5)) ?> - <?= e(substr($s['end_time'],0,5)) ?> WIB</small>
                            <span class="badge <?= e($elAccess['badge_class']) ?> mt-1" style="font-size:0.68rem;"><?= e($elAccess['badge_text']) ?></span>
                        </a>
                    </td>
                    <td>
                        <div class="fw-semibold"><code><?= e($s['course_code']) ?></code> <?= e($s['course_name']) ?></div>
                        <small class="text-muted"><?= e($s['prodi_code']) ?> &bull; Level <?= min(4, max(1, (int) ceil(((int)$s['semester_recommended']) / 2))) ?> &bull; <?= max(8, (int)$s['credits'] * 4) ?> Jam</small>
                    </td>
                    <td><span class="badge bg-primary-subtle text-primary-emphasis">Kelas <?= e($s['class_name']) ?></span></td>
                    <td><?= e($s['lecturer_name']) ?></td>
                    <td><span class="badge bg-light text-dark border"><?= e($s['room_code']) ?></span></td>
                    <td><?= (int)$s['enrolled_count'] ?> / <?= (int)$s['quota'] ?></td>
                    <?php if (in_array($currentUser['role_name'], ['admin_akademik', 'kaprodi'], true)): ?>
                        <td class="text-end text-nowrap">
                            <a href="<?= e(url('/schedules/' . $s['id'] . '/edit')) ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                            <form method="POST" action="<?= e(url('/schedules/' . $s['id'] . '/delete')) ?>" class="d-inline" onsubmit="return confirm('Hapus jadwal kelas ini?');">
                                <?= csrf_field() ?>
                                <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    <?php endif; ?>
                </tr>
            <?php endforeach; endif; ?>
            </tbody>
        </table>
    </div>
</div>
