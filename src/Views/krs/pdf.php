<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<style>
    body { font-family: "DejaVu Sans", sans-serif; font-size: 11px; color: #1e293b; }
    .header { text-align: center; border-bottom: 2px solid #0f172a; padding-bottom: 8px; margin-bottom: 14px; }
    .header h2 { margin: 0; font-size: 15px; }
    .header p { margin: 2px 0; font-size: 10px; color: #475569; }
    .title { text-align: center; font-size: 13px; font-weight: bold; margin: 10px 0 12px; text-transform: uppercase; }
    table.meta { width: 100%; margin-bottom: 12px; border-collapse: collapse; }
    table.meta td { padding: 2px 4px; vertical-align: top; }
    table.data { width: 100%; border-collapse: collapse; margin-bottom: 16px; }
    table.data th, table.data td { border: 1px solid #94a3b8; padding: 6px; }
    table.data th { background: #1e3a5f; color: #fff; text-align: left; }
    .text-center { text-align: center; }
    .sign { width: 100%; margin-top: 24px; }
    .sign td { width: 50%; text-align: center; vertical-align: top; }
</style>
</head>
<body>
    <div class="header">
        <?php $logoUri = lp3i_logo_data_uri(true); if ($logoUri !== ''): ?>
            <img src="<?= $logoUri ?>" alt="Ruang Belajar Academy" style="height:44px;margin-bottom:4px;">
        <?php endif; ?>
        <h2>RUANG BELAJAR &mdash; NONFORMAL UP SKILLING ACADEMY</h2>
        <p><?= e($student['faculty']) ?> &bull; Jl. Kramat Raya No. 7–9, Jakarta Pusat &bull; halo@ruangbelajar.id</p>
    </div>
    <div class="title">KARTU PENDAFTARAN KELAS KURSUS NONFORMAL</div>

    <table class="meta">
        <tr>
            <td width="18%"><strong>ID Peserta</strong></td><td width="32%">: <?= e($student['nim']) ?></td>
            <td width="20%"><strong>Periode Batch</strong></td><td width="30%">: <?= e($activeYear['name']) ?></td>
        </tr>
        <tr>
            <td><strong>Nama Peserta</strong></td><td>: <?= e($student['full_name']) ?></td>
            <td><strong>Tahap Belajar</strong></td><td>: Tahap <?= (int) $student['current_semester'] ?></td>
        </tr>
        <tr>
            <td><strong>Akademi / Jalur</strong></td><td>: <?= e($student['prodi_name']) ?></td>
            <td><strong>Status Kelas</strong></td><td>: <?= strtoupper(e($krs['status'])) ?></td>
        </tr>
    </table>

    <table class="data">
        <thead>
        <tr>
            <th width="5%" class="text-center">No</th>
            <th width="13%">Kode Modul</th>
            <th width="34%">Nama Modul Kursus</th>
            <th width="7%" class="text-center">Kls</th>
            <th width="6%" class="text-center">Unit</th>
            <th width="17%">Jadwal</th>
            <th width="18%">Tutor / Mentor</th>
        </tr>
        </thead>
        <tbody>
        <?php $no = 1; foreach ($details as $d): ?>
            <tr>
                <td class="text-center"><?= $no++ ?></td>
                <td><?= e($d['course_code']) ?></td>
                <td><?= e($d['course_name']) ?></td>
                <td class="text-center"><?= e($d['class_name']) ?></td>
                <td class="text-center"><?= (int) $d['credits'] ?></td>
                <td><?= e($d['day_of_week']) ?>, <?= e(substr($d['start_time'],0,5)) ?>-<?= e(substr($d['end_time'],0,5)) ?> (<?= e($d['room_code']) ?>)</td>
                <td><?= e($d['lecturer_name']) ?></td>
            </tr>
        <?php endforeach; ?>
        <tr>
            <td colspan="4" style="text-align:right;"><strong>TOTAL UNIT MODUL DIAMBIL</strong></td>
            <td class="text-center"><strong><?= (int) $krs['total_credits'] ?></strong></td>
            <td colspan="2"></td>
        </tr>
        </tbody>
    </table>

    <table class="sign">
        <tr>
            <td>Mengetahui,<br>Mentor Pembimbing<br><br><br><br><u><?= e($student['advisor_name'] ?: '....................') ?></u><br>ID Tutor: <?= e($student['advisor_nidn'] ?: '-') ?></td>
            <td>Jakarta, <?= e(format_date_id(date('Y-m-d'))) ?><br>Peserta Kursus<br><br><br><br><u><?= e($student['full_name']) ?></u><br>ID Peserta: <?= e($student['nim']) ?></td>
        </tr>
    </table>
</body>
</html>
