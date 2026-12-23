<?php
$isEdit = $course !== null;
$action = $isEdit ? url('/courses/' . $course['id'] . '/update') : url('/courses');
$val = static fn (string $k, mixed $def = '') => old($k, $course[$k] ?? $def);
?>
<div class="card card-modern mx-auto" style="max-width:820px;">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="bi bi-book text-primary me-2"></i><?= e($title) ?></span>
        <a href="<?= e(url('/courses')) ?>" class="btn btn-sm btn-outline-secondary">Kembali</a>
    </div>
    <div class="card-body">
        <form method="POST" action="<?= e($action) ?>">
            <?= csrf_field() ?>
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Kode Modul <span class="text-danger">*</span></label>
                    <input type="text" name="code" class="form-control" value="<?= e($val('code')) ?>" required>
                </div>
                <div class="col-md-8">
                    <label class="form-label fw-semibold">Nama Modul Kursus <span class="text-danger">*</span></label>
                    <input type="text" name="name" class="form-control" value="<?= e($val('name')) ?>" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Akademi / Jalur Skill <span class="text-danger">*</span></label>
                    <select name="study_program_id" class="form-select" <?= $lockedProdiId ? 'disabled' : '' ?> required>
                        <?php foreach ($prodis as $p): ?>
                            <?php $selectedId = $lockedProdiId ?? (int)$val('study_program_id'); ?>
                            <option value="<?= $p['id'] ?>" <?= ($selectedId === (int)$p['id']) ? 'selected' : '' ?>><?= e($p['code'] . ' - ' . $p['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Modul Prasyarat</label>
                    <select name="prerequisite_course_id" class="form-select">
                        <option value="">-- Tidak Ada Prasyarat --</option>
                        <?php foreach ($allCourses as $ac): ?>
                            <?php if ($isEdit && (int)$ac['id'] === (int)$course['id']) continue; ?>
                            <option value="<?= $ac['id'] ?>" <?= ((int)$val('prerequisite_course_id') === (int)$ac['id']) ? 'selected' : '' ?>><?= e($ac['code'] . ' - ' . $ac['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Bobot Unit Praktik (1–6) <span class="text-danger">*</span></label>
                    <input type="number" name="credits" class="form-control" min="1" max="6" value="<?= e($val('credits', 3)) ?>" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Urutan Tahap / Level (1–8) <span class="text-danger">*</span></label>
                    <input type="number" name="semester_recommended" class="form-control" min="1" max="8" value="<?= e($val('semester_recommended', 1)) ?>" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Jenis Modul <span class="text-danger">*</span></label>
                    <select name="course_type" class="form-select" required>
                        <option value="Wajib" <?= ($val('course_type', 'Wajib') === 'Wajib') ? 'selected' : '' ?>>Inti (Wajib)</option>
                        <option value="Pilihan" <?= ($val('course_type') === 'Pilihan') ? 'selected' : '' ?>>Spesialisasi (Pilihan)</option>
                    </select>
                </div>
                <div class="col-12">
                    <label class="form-label fw-semibold">Deskripsi Modul Kursus</label>
                    <textarea name="description" class="form-control" rows="3"><?= e($val('description')) ?></textarea>
                </div>
                <div class="col-12">
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" name="is_active" id="is_active" <?= ((int)$val('is_active', 1) === 1) ? 'checked' : '' ?>>
                        <label class="form-check-label" for="is_active">Modul kursus aktif ditawarkan pada program UP SKILLING</label>
                    </div>
                </div>
            </div>
            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i>Simpan Modul Kursus</button>
                <a href="<?= e(url('/courses')) ?>" class="btn btn-light border">Batal</a>
            </div>
        </form>
    </div>
</div>
