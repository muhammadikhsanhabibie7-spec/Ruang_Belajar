<?php
$role = (string) ($currentUser['role_name'] ?? '');
$isMhs = $role === 'mahasiswa';
$sub = $subscription ?? null;
$rem = (int) ($sub['remaining_sessions'] ?? 0);
$tot = max(1, (int) ($sub['total_sessions'] ?? 1));
$pct = (int) min(100, round(($rem / $tot) * 100));
$statusBadge = static fn (string $st): string => match ($st) {
    'approved' => '<span class="badge bg-success-subtle text-success-emphasis border border-success-subtle">Disetujui</span>',
    'rejected' => '<span class="badge bg-danger-subtle text-danger-emphasis border border-danger-subtle">Ditolak</span>',
    default    => '<span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle">Menunggu Mentor</span>',
};
?>

<?php if ($isMhs && $sub): ?>
    <div class="card border-0 shadow-sm mb-4 text-white" style="background:linear-gradient(135deg,#070e33 0%,#0c1f5c 60%,#0f4c81 100%);border-radius:18px;">
        <div class="card-body p-4">
            <div class="row g-3 align-items-center">
                <div class="col-md-7">
                    <span class="badge bg-warning text-dark fw-bold rounded-pill px-3 mb-2">
                        <i class="bi bi-lightning-charge-fill me-1"></i>SALDO SESI LIVE &amp; MENTORING
                    </span>
                    <h4 class="fw-bold mb-1"><?= e($sub['package_name']) ?> &mdash; <?= e($sub['prodi_name']) ?></h4>
                    <div class="small text-white-50">
                        Invoice: <strong class="text-white"><?= e($sub['invoice_code']) ?></strong> &bull;
                        Aktif s.d. <strong class="text-warning"><?= e(format_date_id(substr((string) $sub['expires_at'], 0, 10))) ?></strong>
                    </div>
                </div>
                <div class="col-md-5">
                    <div class="p-3 rounded-4" style="background:rgba(255,255,255,0.12);border:1px solid rgba(255,255,255,0.18);">
                        <div class="d-flex justify-content-between align-items-baseline mb-1">
                            <span class="small text-white-50">Sisa Saldo Sesi</span>
                            <strong class="fs-4 <?= $rem <= 3 ? 'text-warning' : 'text-info' ?>"><?= $rem ?> <span class="fs-6 fw-normal text-white-50">/ <?= $tot ?> Sesi</span></strong>
                        </div>
                        <div class="progress mb-2" style="height:9px;background:rgba(255,255,255,0.2);">
                            <div class="progress-bar rb-xp-fill <?= $rem <= 3 ? 'bg-warning' : 'bg-info' ?>" style="width:<?= $pct ?>%;"></div>
                        </div>
                        <?php if ($rem <= 3): ?>
                            <div class="d-flex justify-content-between align-items-center small">
                                <span class="text-warning fw-bold"><i class="bi bi-exclamation-triangle-fill me-1"></i>Saldo hampir habis!</span>
                                <a href="<?= e(url('/beli-paket')) ?>" class="btn btn-warning btn-sm rounded-pill fw-bold text-dark py-0 px-2">Perpanjang</a>
                            </div>
                        <?php else: ?>
                            <div class="small text-white-50">Saldo berkurang otomatis (-1) saat kehadiran dicatat mentor.</div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>

<div class="row g-4">
    <?php if ($isMhs): ?>
        <div class="col-lg-5">
            <div class="card card-modern h-100">
                <div class="card-header fw-bold">
                    <i class="bi bi-calendar2-plus text-primary me-2"></i>Ajukan Reschedule Sesi Belajar
                </div>
                <div class="card-body">
                    <div class="alert alert-info small py-2 mb-3">
                        <i class="bi bi-info-circle-fill me-1"></i>
                        <strong>Aturan Reschedule:</strong> Pengajuan pindah jadwal sesi Live Webinar / Mentoring dapat diajukan minimal <strong>H-2 jam</strong> sebelum kelas dimulai. Jika terlewat mendadak, Anda tetap dapat menonton <strong>Rekaman Pelajaran</strong> 24/7 di LMS.
                    </div>
                    <form method="POST" action="<?= e(url('/reschedule')) ?>" class="row g-3">
                        <?= csrf_field() ?>
                        <div class="col-12">
                            <label class="form-label fw-semibold small">Pilih Kelas / Modul Kursus *</label>
                            <select name="class_schedule_id" class="form-select" required>
                                <option value="">-- Pilih Kelas Aktif --</option>
                                <?php foreach ($enrolledClasses as $cls): ?>
                                    <option value="<?= (int) $cls['id'] ?>" <?= $prefillScheduleId === (int) $cls['id'] ? 'selected' : '' ?>>
                                        <?= e($cls['course_code'] . ' - ' . $cls['course_name'] . ' (' . $cls['day_of_week'] . ', ' . substr((string)$cls['start_time'], 0, 5) . ')') ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold small">Pertemuan Ke- *</label>
                            <input type="number" name="meeting_number" min="1" max="16" class="form-control" value="<?= (int) $prefillMeeting ?>" required>
                        </div>
                        <div class="col-md-8">
                            <label class="form-label fw-semibold small">Tanggal Jadwal Semula *</label>
                            <input type="date" name="original_date" class="form-control" value="<?= date('Y-m-d', strtotime('+1 day')) ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small">Tanggal Pengganti *</label>
                            <input type="date" name="requested_date" class="form-control" min="<?= date('Y-m-d') ?>" value="<?= date('Y-m-d', strtotime('+3 days')) ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small">Jam Pengganti *</label>
                            <select name="requested_time" class="form-select" required>
                                <?php foreach (['09:00 WIB', '13:30 WIB', '16:00 WIB', '19:00 WIB', '20:30 WIB'] as $tm): ?>
                                    <option value="<?= e($tm) ?>"><?= e($tm) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold small">Alasan Reschedule *</label>
                            <textarea name="reason" rows="3" class="form-control" placeholder="Contoh: Bentrok dengan jam kerja / kegiatan sekolah / keperluan keluarga..." required></textarea>
                        </div>
                        <div class="col-12">
                            <button type="submit" class="btn btn-primary w-100 fw-semibold">
                                <i class="bi bi-send-check me-1"></i>Kirim Pengajuan Reschedule
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <div class="<?= $isMhs ? 'col-lg-7' : 'col-12' ?>">
        <div class="card card-modern">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span class="fw-bold"><i class="bi bi-clock-history text-primary me-2"></i><?= $isMhs ? 'Riwayat Pengajuan Reschedule Saya' : 'Antrean Persetujuan Reschedule Peserta' ?></span>
                <span class="badge bg-primary-subtle text-primary rounded-pill"><?= count($requests) ?> Pengajuan</span>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                    <tr>
                        <?php if (!$isMhs): ?><th>Peserta</th><?php endif; ?>
                        <th>Kelas &amp; Sesi</th>
                        <th>Perubahan Jadwal</th>
                        <th>Alasan &amp; Catatan</th>
                        <th>Status</th>
                        <?php if (!$isMhs): ?><th class="text-end">Tindakan</th><?php endif; ?>
                    </tr>
                    </thead>
                    <tbody>
                    <?php if (empty($requests)): ?>
                        <tr><td colspan="<?= $isMhs ? 4 : 6 ?>" class="text-center text-muted py-4">Belum ada pengajuan reschedule jadwal.</td></tr>
                    <?php else: foreach ($requests as $r): ?>
                        <tr>
                            <?php if (!$isMhs): ?>
                                <td>
                                    <div class="fw-semibold"><?= e($r['student_name']) ?></div>
                                    <small class="text-muted"><code><?= e($r['nim']) ?></code> &bull; <?= e($r['prodi_code']) ?></small>
                                </td>
                            <?php endif; ?>
                            <td>
                                <div class="fw-semibold"><?= e($r['course_code']) ?> - <?= e($r['course_name']) ?></div>
                                <small class="text-muted">Pertemuan ke-<?= (int) $r['meeting_number'] ?></small>
                            </td>
                            <td class="small">
                                <div class="text-muted"><del><?= e(format_date_id($r['original_date'])) ?></del></div>
                                <div class="fw-bold text-primary"><i class="bi bi-arrow-right me-1"></i><?= e(format_date_id($r['requested_date'])) ?>, <?= e($r['requested_time']) ?></div>
                            </td>
                            <td class="small">
                                <div><?= e($r['reason']) ?></div>
                                <?php if (!empty($r['review_notes'])): ?>
                                    <div class="text-success mt-1"><i class="bi bi-chat-quote me-1"></i><?= e($r['review_notes']) ?></div>
                                <?php endif; ?>
                            </td>
                            <td><?= $statusBadge((string) $r['status']) ?></td>
                            <?php if (!$isMhs): ?>
                                <td class="text-end">
                                    <?php if ($r['status'] === 'pending'): ?>
                                        <form method="POST" action="<?= e(url('/reschedule/' . (int) $r['id'] . '/process')) ?>" class="d-inline-flex gap-1 align-items-center">
                                            <?= csrf_field() ?>
                                            <input type="text" name="review_notes" class="form-control form-control-sm" style="width:150px;" placeholder="Catatan mentor...">
                                            <button type="submit" name="decision" value="approved" class="btn btn-sm btn-success" title="Setujui"><i class="bi bi-check-lg"></i></button>
                                            <button type="submit" name="decision" value="rejected" class="btn btn-sm btn-outline-danger" title="Tolak"><i class="bi bi-x-lg"></i></button>
                                        </form>
                                    <?php else: ?>
                                        <small class="text-muted">Ditinjau <?= e($r['reviewer_name'] ?? 'Mentor') ?></small>
                                    <?php endif; ?>
                                </td>
                            <?php endif; ?>
                        </tr>
                    <?php endforeach; endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
