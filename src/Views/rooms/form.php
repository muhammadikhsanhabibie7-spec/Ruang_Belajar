<?php
$isEdit = $room !== null;
$action = $isEdit ? url('/rooms/' . $room['id'] . '/update') : url('/rooms');
$val = static fn (string $k, mixed $def = '') => old($k, $room[$k] ?? $def);
?>
<div class="card card-modern mx-auto" style="max-width:720px;">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="bi bi-building text-primary me-2"></i><?= e($title) ?></span>
        <a href="<?= e(url('/rooms')) ?>" class="btn btn-sm btn-outline-secondary">Kembali</a>
    </div>
    <div class="card-body">
        <form method="POST" action="<?= e($action) ?>">
            <?= csrf_field() ?>
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Kode Ruang / Studio <span class="text-danger">*</span></label>
                    <input type="text" name="code" class="form-control" value="<?= e($val('code')) ?>" required>
                </div>
                <div class="col-md-8">
                    <label class="form-label fw-semibold">Nama Ruang / Studio Live <span class="text-danger">*</span></label>
                    <input type="text" name="name" class="form-control" value="<?= e($val('name')) ?>" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Lokasi / Platform <span class="text-danger">*</span></label>
                    <input type="text" name="building" class="form-control" value="<?= e($val('building', 'Learning Center Ruang Belajar')) ?>" required>
                </div>
                <div class="col-md-2">
                    <label class="form-label fw-semibold">Lantai / Zona <span class="text-danger">*</span></label>
                    <input type="number" name="floor" class="form-control" min="1" max="20" value="<?= e($val('floor', 1)) ?>" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Kapasitas Peserta <span class="text-danger">*</span></label>
                    <input type="number" name="capacity" class="form-control" min="5" max="500" value="<?= e($val('capacity', 40)) ?>" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Tipe Ruang <span class="text-danger">*</span></label>
                    <select name="room_type" class="form-select" required>
                        <?php foreach (['Teori' => 'Kelas Virtual / Teori', 'Laboratorium' => 'Lab Praktik', 'Aula' => 'Studio Webinar', 'Seminar' => 'Ruang Seminar & Workshop'] as $rt => $rtLbl): ?>
                            <option value="<?= $rt ?>" <?= ($val('room_type', 'Teori') === $rt) ? 'selected' : '' ?>><?= e($rtLbl) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-8">
                    <label class="form-label fw-semibold">Fasilitas</label>
                    <input type="text" name="facilities" class="form-control" value="<?= e($val('facilities')) ?>" placeholder="Zoom Pro, Screen-Share HD, Lab Komputer, Proyektor...">
                </div>
                <div class="col-12">
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" name="is_active" id="room_active" <?= ((int)$val('is_active', 1) === 1) ? 'checked' : '' ?>>
                        <label class="form-check-label" for="room_active">Ruangan aktif dapat dijadwalkan</label>
                    </div>
                </div>
            </div>
            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i>Simpan Ruang</button>
                <a href="<?= e(url('/rooms')) ?>" class="btn btn-light border">Batal</a>
            </div>
        </form>
    </div>
</div>
