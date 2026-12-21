<?php
$sum = $summary ?? ['total_reg' => 0, 'workshop_reg' => 0, 'seminar_reg' => 0, 'cert_sent' => 0];
$tFilter = (string) ($typeFilter ?? '');
$sFilter = (string) ($statusFilter ?? '');
?>

<div class="alert border-0 shadow-sm mb-4 text-white" style="background:linear-gradient(125deg,#070e33 0%,#0c1f5c 58%,#1d4ed8 100%);border-radius:20px;">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 p-1">
        <div>
            <span class="badge bg-warning text-dark fw-bold rounded-pill px-3 mb-2">
                <i class="bi bi-envelope-paper-heart-fill me-1"></i>WORKSHOP &amp; SEMINAR &bull; E-SERTIFIKAT GMAIL
            </span>
            <h2 class="h5 fw-bold mb-1">Manajemen Pendaftar 1. Seminar &amp; 2. Workshop</h2>
            <p class="small text-white-50 mb-0">
                Seluruh peserta telah melalui validasi alamat <strong>@gmail.com</strong> aktif untuk pengiriman E-Sertifikat resmi pasca kegiatan.
            </p>
        </div>
        <div class="d-flex gap-2 flex-wrap">
            <a href="<?= e(url('/seminar')) ?>" target="_blank" class="btn btn-sm btn-outline-light rounded-pill px-3">
                <i class="bi bi-box-arrow-up-right me-1"></i>Halaman 1. Seminar
            </a>
            <a href="<?= e(url('/workshop')) ?>" target="_blank" class="btn btn-sm btn-warning text-dark fw-bold rounded-pill px-3">
                <i class="bi bi-box-arrow-up-right me-1"></i>Halaman 2. Workshop
            </a>
        </div>
    </div>
</div>

<!-- 4 KPI CARDS -->
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card d-flex align-items-center justify-content-between">
            <div>
                <div class="text-muted small fw-semibold">Total Pendaftar</div>
                <div class="fs-3 fw-bold text-dark"><?= (int) $sum['total_reg'] ?></div>
            </div>
            <span class="stat-icon bg-primary-subtle text-primary"><i class="bi bi-people-fill"></i></span>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card d-flex align-items-center justify-content-between">
            <div>
                <div class="text-muted small fw-semibold">Pendaftar 2. Workshop</div>
                <div class="fs-3 fw-bold text-primary"><?= (int) $sum['workshop_reg'] ?></div>
            </div>
            <span class="stat-icon bg-info-subtle text-info-emphasis"><i class="bi bi-tools"></i></span>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card d-flex align-items-center justify-content-between">
            <div>
                <div class="text-muted small fw-semibold">Pendaftar 1. Seminar</div>
                <div class="fs-3 fw-bold text-warning-emphasis"><?= (int) $sum['seminar_reg'] ?></div>
            </div>
            <span class="stat-icon bg-warning-subtle text-warning-emphasis"><i class="bi bi-megaphone-fill"></i></span>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card d-flex align-items-center justify-content-between">
            <div>
                <div class="text-muted small fw-semibold">E-Sertifikat Terkirim</div>
                <div class="fs-3 fw-bold text-success"><?= (int) $sum['cert_sent'] ?></div>
            </div>
            <span class="stat-icon bg-success-subtle text-success"><i class="bi bi-patch-check-fill"></i></span>
        </div>
    </div>
</div>

<!-- RINGKASAN JADWAL EVENT AKTIF -->
<?php if (!empty($events)): ?>
    <div class="row g-3 mb-4">
        <?php foreach ($events as $ev): ?>
            <div class="col-md-6 col-xl-4">
                <div class="card card-modern h-100 rounded-4">
                    <div class="card-body p-3 d-flex flex-column justify-content-between">
                        <div>
                            <div class="d-flex justify-content-between align-items-center gap-2 mb-1">
                                <span class="badge <?= $ev['event_type'] === 'workshop' ? 'bg-primary' : 'bg-warning text-dark' ?> rounded-pill text-uppercase">
                                    <?= $ev['event_type'] === 'workshop' ? '2. Workshop Praktik' : '1. Seminar' ?>
                                </span>
                                <span class="small fw-bold text-primary"><?= (int) $ev['reg_count'] ?> / <?= (int) $ev['quota'] ?> Peserta</span>
                            </div>
                            <div class="fw-bold text-dark small mb-1"><?= e($ev['title']) ?></div>
                            <div class="text-muted" style="font-size:0.76rem;">
                                <i class="bi bi-calendar-event me-1"></i><?= e(format_date_id((string) $ev['event_date'])) ?> &bull; <?= e($ev['event_time']) ?>
                            </div>
                        </div>
                        <div class="mt-2 pt-2 border-top d-flex justify-content-between align-items-center small">
                            <span class="text-muted">Pembicara: <strong><?= e($ev['speaker_name']) ?></strong></span>
                            <a href="<?= e(url('/events/' . $ev['slug'])) ?>" target="_blank" class="text-decoration-none fw-semibold">Detail &rarr;</a>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<!-- TABEL PENDAFTAR & PENGIRIMAN E-SERTIFIKAT GMAIL -->
<div class="card card-modern rounded-4">
    <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
        <span class="fw-bold"><i class="bi bi-envelope-at-fill text-primary me-2"></i>Daftar Peserta &amp; Alamat Gmail Penerima E-Sertifikat</span>
        <div class="d-flex flex-wrap gap-1">
            <a href="<?= e(url('/admin/events')) ?>" class="btn btn-sm rounded-pill <?= ($tFilter === '' && $sFilter === '') ? 'btn-primary' : 'btn-outline-secondary' ?>">Semua</a>
            <a href="<?= e(url('/admin/events?type=seminar')) ?>" class="btn btn-sm rounded-pill <?= $tFilter === 'seminar' ? 'btn-warning text-dark fw-bold' : 'btn-outline-secondary' ?>">1. Seminar</a>
            <a href="<?= e(url('/admin/events?type=workshop')) ?>" class="btn btn-sm rounded-pill <?= $tFilter === 'workshop' ? 'btn-primary' : 'btn-outline-secondary' ?>">2. Workshop</a>
            <a href="<?= e(url('/admin/events?status=scheduled')) ?>" class="btn btn-sm rounded-pill <?= $sFilter === 'scheduled' ? 'btn-info text-dark fw-bold' : 'btn-outline-secondary' ?>">Menunggu Kirim</a>
            <a href="<?= e(url('/admin/events?status=sent')) ?>" class="btn btn-sm rounded-pill <?= $sFilter === 'sent' ? 'btn-success' : 'btn-outline-secondary' ?>">Terkirim</a>
        </div>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
            <tr>
                <th>Kode Tiket</th>
                <th>Kegiatan</th>
                <th>Nama Peserta (Cetak Sertifikat)</th>
                <th>Alamat Gmail E-Sertifikat</th>
                <th>WhatsApp &amp; Instansi</th>
                <th>Status E-Sertifikat</th>
                <th class="text-end">Aksi</th>
            </tr>
            </thead>
            <tbody>
            <?php if (empty($registrations)): ?>
                <tr>
                    <td colspan="7" class="text-center text-muted py-5">
                        <i class="bi bi-inbox fs-2 d-block mb-2"></i>
                        Belum ada peserta yang mendaftar pada filter ini. Bagikan tautan halaman <strong>Seminar</strong> atau <strong>Workshop</strong> agar audiens mendaftar dengan alamat Gmail aktif.
                    </td>
                </tr>
            <?php else: foreach ($registrations as $r): ?>
                <?php $isSent = ($r['certificate_status'] ?? 'scheduled') === 'sent'; ?>
                <tr>
                    <td><code><?= e($r['ticket_code']) ?></code></td>
                    <td>
                        <span class="badge <?= $r['event_type'] === 'workshop' ? 'bg-primary-subtle text-primary' : 'bg-warning-subtle text-warning-emphasis' ?> rounded-pill mb-1 text-uppercase" style="font-size:0.68rem;">
                            <?= e($r['event_type']) ?>
                        </span>
                        <div class="fw-semibold small"><?= e($r['event_title']) ?></div>
                        <div class="text-muted" style="font-size:0.74rem;"><?= e(format_date_id((string) $r['event_date'])) ?></div>
                    </td>
                    <td>
                        <div class="fw-bold text-dark"><?= e($r['full_name']) ?></div>
                        <span class="badge bg-light text-secondary border" style="font-size:0.7rem;"><?= e($r['participant_role']) ?></span>
                    </td>
                    <td>
                        <a href="mailto:<?= e($r['gmail']) ?>?subject=<?= rawurlencode('E-Sertifikat Resmi Ruang Belajar — ' . $r['event_title']) ?>" class="fw-bold text-decoration-none">
                            <i class="bi bi-google text-danger me-1"></i><?= e($r['gmail']) ?>
                        </a>
                        <div class="text-muted" style="font-size:0.72rem;">Terverifikasi @gmail.com</div>
                    </td>
                    <td class="small">
                        <div><i class="bi bi-whatsapp text-success me-1"></i><?= e($r['phone']) ?></div>
                        <div class="text-muted"><?= e($r['institution']) ?></div>
                    </td>
                    <td>
                        <?php if ($isSent): ?>
                            <span class="badge bg-success rounded-pill px-3 py-2"><i class="bi bi-check-circle-fill me-1"></i>Terkirim ke Gmail</span>
                        <?php else: ?>
                            <span class="badge bg-warning text-dark rounded-pill px-3 py-2"><i class="bi bi-clock-history me-1"></i>Terjadwal Kirim</span>
                        <?php endif; ?>
                    </td>
                    <td class="text-end text-nowrap">
                        <form method="POST" action="<?= e(url('/admin/events/' . $r['id'] . '/certificate')) ?>" class="d-inline">
                            <?= csrf_field() ?>
                            <button type="submit" class="btn btn-sm rounded-pill <?= $isSent ? 'btn-outline-secondary' : 'btn-success fw-semibold' ?>">
                                <i class="bi bi-<?= $isSent ? 'arrow-counterclockwise' : 'send-check-fill' ?> me-1"></i>
                                <?= $isSent ? 'Set Terjadwal' : 'Tandai Terkirim' ?>
                            </button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; endif; ?>
            </tbody>
        </table>
    </div>
</div>
