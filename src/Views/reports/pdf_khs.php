<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<style>
    body { font-family: "DejaVu Sans", sans-serif; font-size: 11px; color: #1e293b; }
    .header { text-align: center; border-bottom: 2px solid #0f172a; padding-bottom: 8px; margin-bottom: 14px; }
    .header h2 { margin: 0; font-size: 15px; }
    .header p { margin: 2px 0; font-size: 10px; color: #475569; }
    .title { text-align: center; font-size: 13px; font-weight: bold; margin: 8px 0 12px; }
    table.meta { width: 100%; margin-bottom: 12px; border-collapse: collapse; }
    table.meta td { padding: 2px 4px; }
    table.data { width: 100%; border-collapse: collapse; margin-bottom: 14px; }
    table.data th, table.data td { border: 1px solid #94a3b8; padding: 6px; }
    table.data th { background: #1e3a5f; color: #fff; text-align: left; }
    .text-center { text-align: center; }
    .text-right { text-align: right; }
    .sign { width: 100%; margin-top: 24px; }
    .sign td { width: 50%; text-align: center; }
</style>
</head>
<body>
    <?php
        $batchScore100 = min(100, round(((float) ($khs['ips'] ?? 0)) * 25, 1));
        $cumScore100 = min(100, round(((float) ($transcript['ipk'] ?? 0)) * 25, 1));
    ?>
    <div class="header">
        <?php $logoUri = lp3i_logo_data_uri(true); if ($logoUri !== ''): ?>
            <img src="<?= $logoUri ?>" alt="Ruang Belajar Academy" style="height:44px;margin-bottom:4px;">
        <?php endif; ?>
        <h2>RUANG BELAJAR &mdash; NONFORMAL UP SKILLING ACADEMY</h2>
        <p><?= e($student['faculty']) ?> &bull; Jl. Kramat Raya No. 7–9, Jakarta Pusat &bull; halo@ruangbelajar.id</p>
    </div>
    <div class="title">REKAP EVALUASI TUGAS MANDIRI PER BATCH</div>

    <table class="meta">
        <tr><td width="18%"><strong>ID Peserta</strong></td><td width="32%">: <?= e($student['nim']) ?></td><td width="22%"><strong>Periode Batch</strong></td><td width="28%">: <?= e($selectedYear['name']) ?></td></tr>
        <tr><td><strong>Nama Peserta</strong></td><td>: <?= e($student['full_name']) ?></td><td><strong>Mentor Pembimbing</strong></td><td>: <?= e($student['advisor_name'] ?: '-') ?></td></tr>
        <tr><td><strong>Akademi / Jalur</strong></td><td>: <?= e($student['prodi_name']) ?></td><td><strong>Skor Kompetensi</strong></td><td>: <?= number_format($cumScore100, 1) ?> / 100</td></tr>
    </table>

    <table class="data">
        <thead>
        <tr><th class="text-center" width="5%">No</th><th width="13%">Kode Modul</th><th width="38%">Modul Kursus</th><th class="text-center" width="7%">Unit</th><th class="text-center" width="11%">Skor</th><th class="text-center" width="8%">Predikat</th><th class="text-center" width="8%">Indeks</th><th class="text-center" width="10%">Poin</th></tr>
        </thead>
        <tbody>
        <?php $no = 1; foreach ($khs['items'] as $it): ?>
            <tr>
                <td class="text-center"><?= $no++ ?></td>
                <td><?= e($it['course_code']) ?></td>
                <td><?= e($it['course_name']) ?></td>
                <td class="text-center"><?= (int)$it['credits'] ?></td>
                <td class="text-center"><?= $it['final_numeric_score'] !== null ? number_format((float)$it['final_numeric_score'], 2) : '-' ?></td>
                <td class="text-center"><?= e($it['grade_letter'] ?? '-') ?></td>
                <td class="text-center"><?= $it['grade_point'] !== null ? number_format((float)$it['grade_point'], 2) : '-' ?></td>
                <td class="text-center"><?= $it['quality_points'] !== null ? number_format((float)$it['quality_points'], 2) : '-' ?></td>
            </tr>
        <?php endforeach; ?>
        <tr>
            <td colspan="3" class="text-right"><strong>Total Unit Modul / Total Poin</strong></td>
            <td class="text-center"><strong><?= $khs['total_credits'] ?></strong></td>
            <td colspan="3" class="text-right"><strong>Rata-rata Skor Batch: <?= number_format($batchScore100, 1) ?> / 100</strong></td>
            <td class="text-center"><strong><?= number_format($khs['total_quality_points'], 2) ?></strong></td>
        </tr>
        </tbody>
    </table>

    <p><strong>Keterangan:</strong> Nilai evaluasi Tugas Mandiri &amp; Proyek Akhir ini merupakan dasar penerbitan Sertifikat Kompetensi Digital Ruang Belajar.</p>

    <table class="sign">
        <tr>
            <td>Mengetahui,<br>Kepala Akademi<br><br><br><br><u><?= e($student['kaprodi_name'] ?: '....................') ?></u></td>
            <td>Jakarta, <?= e(format_date_id(date('Y-m-d'))) ?><br>Mentor Pembimbing<br><br><br><br><u><?= e($student['advisor_name'] ?: '....................') ?></u><br>ID Tutor: <?= e($student['advisor_nidn'] ?: '-') ?></td>
        </tr>
    </table>
</body>
</html>
