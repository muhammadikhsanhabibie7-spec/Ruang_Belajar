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
    <div class="header">
        <?php $logoUri = lp3i_logo_data_uri(true); if ($logoUri !== ''): ?>
            <img src="<?= $logoUri ?>" alt="Politeknik LP3I Jakarta" style="height:44px;margin-bottom:4px;">
        <?php endif; ?>
        <h2>POLITEKNIK LP3I JAKARTA</h2>
        <p><?= e($student['faculty']) ?> &bull; Jl. Kramat Raya No. 7–9, Jakarta Pusat</p>
    </div>
    <div class="title">TRANSKRIP NILAI AKADEMIK SEMENTARA</div>

    <table class="meta">
        <tr><td width="18%"><strong>NIM</strong></td><td width="32%">: <?= e($student['nim']) ?></td><td width="22%"><strong>Program Studi</strong></td><td width="28%">: <?= e($student['degree_level'] . ' ' . $student['prodi_name']) ?></td></tr>
        <tr><td><strong>Nama Mahasiswa</strong></td><td>: <?= e($student['full_name']) ?></td><td><strong>Tahun Masuk</strong></td><td>: <?= (int) $student['entry_year'] ?></td></tr>
    </table>

    <table class="data">
        <thead>
        <tr><th class="text-center" width="5%">No</th><th width="12%">Kode</th><th width="42%">Nama Mata Kuliah</th><th class="text-center" width="7%">Sem</th><th class="text-center" width="7%">SKS</th><th class="text-center" width="9%">Huruf</th><th class="text-center" width="9%">Bobot</th><th class="text-center" width="9%">Mutu</th></tr>
        </thead>
        <tbody>
        <?php $no = 1; foreach ($transcript['courses'] as $c): ?>
            <tr>
                <td class="text-center"><?= $no++ ?></td>
                <td><?= e($c['course_code']) ?></td>
                <td><?= e($c['course_name']) ?></td>
                <td class="text-center"><?= (int)$c['semester_recommended'] ?></td>
                <td class="text-center"><?= (int)$c['credits'] ?></td>
                <td class="text-center"><?= e($c['grade_letter']) ?></td>
                <td class="text-center"><?= number_format((float)$c['grade_point'], 2) ?></td>
                <td class="text-center"><?= number_format((float)$c['quality_points'], 2) ?></td>
            </tr>
        <?php endforeach; ?>
        <tr>
            <td colspan="4" class="text-right"><strong>TOTAL SKS / MUTU</strong></td>
            <td class="text-center"><strong><?= $transcript['total_credits'] ?></strong></td>
            <td colspan="2" class="text-right"><strong>IPK: <?= number_format($transcript['ipk'], 2) ?></strong></td>
            <td class="text-center"><strong><?= number_format($transcript['total_quality_points'], 2) ?></strong></td>
        </tr>
        </tbody>
    </table>

    <p><strong>SKS Lulus:</strong> <?= $transcript['passed_credits'] ?> SKS &bull; <strong>Predikat:</strong> <?= e($transcript['predicate']) ?></p>

    <table class="sign">
        <tr>
            <td>Mengetahui,<br>Ketua Program Studi<br><br><br><br><u><?= e($student['kaprodi_name'] ?: '....................') ?></u></td>
            <td>Jakarta, <?= e(format_date_id(date('Y-m-d'))) ?><br>Bagian Administrasi Akademik<br><br><br><br><u>Dra. Ratna Dewi, M.Si.</u></td>
        </tr>
    </table>
</body>
</html>
