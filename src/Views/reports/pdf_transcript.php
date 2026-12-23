<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<style>
    body { font-family: "DejaVu Sans", sans-serif; font-size: 10.5px; color: #1e293b; }
    .header { text-align: center; border-bottom: 2px solid #0f172a; padding-bottom: 8px; margin-bottom: 12px; }
    .header h2 { margin: 0; font-size: 15px; }
    .header p { margin: 2px 0; font-size: 10px; color: #475569; }
    .title { text-align: center; font-size: 13px; font-weight: bold; margin: 8px 0 12px; }
    table.meta { width: 100%; margin-bottom: 10px; border-collapse: collapse; }
    table.meta td { padding: 2px 4px; }
    table.data { width: 100%; border-collapse: collapse; margin-bottom: 12px; }
    table.data th, table.data td { border: 1px solid #94a3b8; padding: 5px; }
    table.data th { background: #1e3a5f; color: #fff; text-align: left; }
    .text-center { text-align: center; }
    .text-right { text-align: right; }
    .sign { width: 100%; margin-top: 22px; }
    .sign td { width: 50%; text-align: center; }
</style>
</head>
<body>
    <?php $cumScore100 = min(100, round(((float) ($transcript['ipk'] ?? 0)) * 25, 1)); ?>
    <div class="header">
        <?php $logoUri = lp3i_logo_data_uri(true); if ($logoUri !== ''): ?>
            <img src="<?= $logoUri ?>" alt="Ruang Belajar Academy" style="height:44px;margin-bottom:4px;">
        <?php endif; ?>
        <h2>RUANG BELAJAR &mdash; NONFORMAL UP SKILLING ACADEMY</h2>
        <p><?= e($student['faculty']) ?> &bull; Jl. Kramat Raya No. 7–9, Jakarta Pusat &bull; halo@ruangbelajar.id</p>
    </div>
    <div class="title">RINGKASAN KOMPETENSI &amp; EVALUASI SERTIFIKAT NONFORMAL</div>

    <table class="meta">
        <tr><td width="18%"><strong>ID Peserta</strong></td><td width="32%">: <?= e($student['nim']) ?></td><td width="22%"><strong>Akademi / Jalur</strong></td><td width="28%">: <?= e($student['prodi_name']) ?></td></tr>
        <tr><td><strong>Nama Peserta</strong></td><td>: <?= e($student['full_name']) ?></td><td><strong>Tahun Bergabung</strong></td><td>: <?= (int) $student['entry_year'] ?></td></tr>
    </table>

    <table class="data">
        <thead>
        <tr><th class="text-center" width="5%">No</th><th width="12%">Kode</th><th width="42%">Nama Modul Kursus</th><th class="text-center" width="7%">Level</th><th class="text-center" width="7%">Unit</th><th class="text-center" width="9%">Predikat</th><th class="text-center" width="9%">Indeks</th><th class="text-center" width="9%">Poin</th></tr>
        </thead>
        <tbody>
        <?php $no = 1; foreach ($transcript['courses'] as $c): ?>
            <tr>
                <td class="text-center"><?= $no++ ?></td>
                <td><?= e($c['course_code']) ?></td>
                <td><?= e($c['course_name']) ?></td>
                <td class="text-center">L<?= min(4, max(1, (int) ceil(((int)$c['semester_recommended']) / 2))) ?></td>
                <td class="text-center"><?= (int)$c['credits'] ?></td>
                <td class="text-center"><?= e($c['grade_letter']) ?></td>
                <td class="text-center"><?= number_format((float)$c['grade_point'], 2) ?></td>
                <td class="text-center"><?= number_format((float)$c['quality_points'], 2) ?></td>
            </tr>
        <?php endforeach; ?>
        <tr>
            <td colspan="4" class="text-right"><strong>TOTAL UNIT MODUL / POIN</strong></td>
            <td class="text-center"><strong><?= $transcript['total_credits'] ?></strong></td>
            <td colspan="2" class="text-right"><strong>SKOR: <?= number_format($cumScore100, 1) ?> / 100</strong></td>
            <td class="text-center"><strong><?= number_format($transcript['total_quality_points'], 2) ?></strong></td>
        </tr>
        </tbody>
    </table>

    <p><strong>Unit Modul Lulus:</strong> <?= $transcript['passed_credits'] ?> Unit &bull; <strong>Predikat Sertifikat:</strong> <?= e($transcript['predicate']) ?></p>

    <table class="sign">
        <tr>
            <td>Mengetahui,<br>Kepala Akademi<br><br><br><br><u><?= e($student['kaprodi_name'] ?: '....................') ?></u></td>
            <td>Jakarta, <?= e(format_date_id(date('Y-m-d'))) ?><br>Pengelola Akademi Ruang Belajar<br><br><br><br><u>Muhammad Ikhsan Habibie</u></td>
        </tr>
    </table>
</body>
</html>
