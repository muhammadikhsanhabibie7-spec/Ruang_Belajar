<?php
$avgScore = $cert['task_avg_score'] ?? $cert['final_numeric_score'] ?? null;
$predicate = (string) ($cert['competency_predicate'] ?? 'Kompeten');
$tasks = $cert['tasks'] ?? [];
$submittedCount = (int) ($cert['tasks_submitted'] ?? 0);
$totalTasks = (int) ($cert['tasks_total'] ?? 0);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Sertifikat Kompetensi UP SKILLING - <?= e($cert['course_name']) ?></title>
    <style>
        @page {
            size: A4 landscape;
            margin: 0;
        }
        html, body {
            margin: 0;
            padding: 0;
            width: 297mm;
            height: 210mm;
            font-family: DejaVu Sans, sans-serif;
            color: #0f172a;
            background: #fffdf8;
        }
        /* Bingkai Sertifikat Anchored Fixed — Dijamin 100% Presisi 1 Halaman Penuh */
        .frame-bg {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: #fffdf8;
            z-index: -3;
        }
        .frame-outer {
            position: fixed;
            top: 9mm;
            left: 9mm;
            right: 9mm;
            bottom: 9mm;
            border: 5pt solid #0c1f5c;
            z-index: -2;
        }
        .frame-inner {
            position: fixed;
            top: 12.5mm;
            left: 12.5mm;
            right: 12.5mm;
            bottom: 12.5mm;
            border: 1.8pt solid #d97706;
            z-index: -1;
        }
        .corner-tl, .corner-tr, .corner-bl, .corner-br {
            position: fixed;
            width: 14mm;
            height: 14mm;
            z-index: 0;
        }
        .corner-tl { top: 12.5mm; left: 12.5mm; border-top: 4pt solid #0c1f5c; border-left: 4pt solid #0c1f5c; }
        .corner-tr { top: 12.5mm; right: 12.5mm; border-top: 4pt solid #0c1f5c; border-right: 4pt solid #0c1f5c; }
        .corner-bl { bottom: 12.5mm; left: 12.5mm; border-bottom: 4pt solid #0c1f5c; border-left: 4pt solid #0c1f5c; }
        .corner-br { bottom: 12.5mm; right: 12.5mm; border-bottom: 4pt solid #0c1f5c; border-right: 4pt solid #0c1f5c; }

        .cert-body {
            padding: 18mm 22mm 0 22mm;
            text-align: center;
        }
        .top-brand {
            font-size: 11.5pt;
            font-weight: bold;
            letter-spacing: 2.5pt;
            color: #1d4ed8;
            text-transform: uppercase;
        }
        .brand-sub {
            font-size: 7.8pt;
            color: #64748b;
            letter-spacing: 1.2pt;
            margin-top: 2pt;
        }
        .gold-divider {
            width: 72mm;
            height: 1.5pt;
            background: #d97706;
            margin: 7pt auto 6pt;
        }
        .cert-title {
            font-family: DejaVu Serif, Georgia, serif;
            font-size: 27pt;
            font-weight: bold;
            color: #0c1f5c;
            letter-spacing: 2.5pt;
            margin: 4pt 0 2pt;
        }
        .cert-subtitle {
            font-size: 9pt;
            letter-spacing: 2pt;
            color: #b45309;
            font-weight: bold;
            text-transform: uppercase;
            margin-bottom: 11pt;
        }
        .given-to {
            font-size: 10pt;
            color: #475569;
            margin-bottom: 4pt;
        }
        .student-name {
            font-family: DejaVu Serif, Georgia, serif;
            font-size: 23pt;
            font-weight: bold;
            color: #0f172a;
            border-bottom: 1.8pt solid #d97706;
            display: inline-block;
            padding: 0 24pt 4pt;
            margin-bottom: 6pt;
        }
        .student-meta {
            font-size: 9pt;
            color: #475569;
            margin-bottom: 10pt;
        }
        .body-copy {
            font-size: 9.8pt;
            color: #334155;
            line-height: 1.45;
            width: 215mm;
            margin: 0 auto 9pt;
        }
        .course-box {
            width: 195mm;
            margin: 0 auto 10pt;
            background: #eff6ff;
            border: 1.2pt solid #bfdbfe;
            border-radius: 6pt;
            padding: 8pt 16pt;
        }
        .course-name {
            font-size: 14pt;
            font-weight: bold;
            color: #0c1f5c;
        }
        .course-meta {
            font-size: 9pt;
            color: #334155;
            margin-top: 3pt;
        }
        .score-strip {
            width: 215mm;
            margin: 0 auto 13pt;
            border-collapse: collapse;
            background: #ffffff;
            border: 1pt solid #cbd5e1;
        }
        .score-strip td {
            padding: 6pt 9pt;
            border-right: 1pt solid #e2e8f0;
            text-align: center;
            vertical-align: middle;
            font-size: 8pt;
            color: #64748b;
        }
        .score-strip td:last-child { border-right: none; }
        .score-val {
            font-size: 11.5pt;
            font-weight: bold;
            color: #0c1f5c;
            margin-top: 2pt;
        }
        .task-pills {
            font-size: 8pt;
            color: #334155;
            margin-top: 3pt;
        }
        .sig-table {
            width: 225mm;
            margin: 6pt auto 0;
            border-collapse: collapse;
        }
        .sig-table td {
            width: 33.33%;
            text-align: center;
            vertical-align: bottom;
            font-size: 9pt;
            color: #334155;
        }
        .sig-line {
            border-top: 1pt solid #334155;
            width: 52mm;
            margin: 26pt auto 4pt;
        }
        .cert-badge {
            display: inline-block;
            background: #0c1f5c;
            color: #fcd34d;
            border: 1.5pt solid #d97706;
            font-weight: bold;
            font-size: 8pt;
            padding: 5pt 12pt;
            border-radius: 14pt;
            letter-spacing: 0.8pt;
        }
        .cert-footer {
            position: fixed;
            bottom: 15.5mm;
            left: 16mm;
            right: 16mm;
            text-align: center;
            font-size: 7.8pt;
            color: #64748b;
        }
    </style>
</head>
<body>
<div class="frame-bg"></div>
<div class="frame-outer"></div>
<div class="frame-inner"></div>
<div class="corner-tl"></div>
<div class="corner-tr"></div>
<div class="corner-bl"></div>
<div class="corner-br"></div>

<div class="cert-body">
    <div class="top-brand">RUANG BELAJAR &mdash; UP SKILLING ONLINE ACADEMY</div>
    <div class="brand-sub">PENDIDIKAN NONFORMAL &bull; SELF-PACED, LIVE WEBINAR, TUGAS MANDIRI &amp; PROYEK AKHIR</div>
    <div class="gold-divider"></div>

    <div class="cert-title">SERTIFIKAT KOMPETENSI</div>
    <div class="cert-subtitle">CERTIFICATE OF COMPETENCY &amp; COMPLETION</div>

    <div class="given-to">Dengan bangga diberikan kepada:</div>
    <div class="student-name"><?= e($student['full_name']) ?></div>
    <div class="student-meta">
        ID Peserta: <strong><?= e($student['nim']) ?></strong> &nbsp;&bull;&nbsp;
        Email: <strong><?= e($student['email']) ?></strong> &nbsp;&bull;&nbsp;
        Jalur Akademi: <strong><?= e($student['prodi_name']) ?></strong>
    </div>

    <div class="body-copy">
        Atas penyelesaian pembelajaran, partisipasi aktif, serta capaian evaluasi <strong>Tugas Mandiri per pertemuan</strong> pada program kursus UP SKILLING:
    </div>

    <div class="course-box">
        <div class="course-name"><?= e($cert['course_code']) ?> &mdash; <?= e($cert['course_name']) ?></div>
        <div class="course-meta">
            Tutor Pengampu: <strong><?= e($cert['lecturer_name']) ?></strong> &nbsp;&bull;&nbsp;
            Kehadiran: <strong><?= (int) $cert['attended_sessions'] ?> Sesi</strong>
        </div>
    </div>

    <table class="score-strip">
        <tr>
            <td style="width:26%;">
                <div>RATA-RATA TUGAS MANDIRI</div>
                <div class="score-val"><?= $avgScore !== null ? number_format((float) $avgScore, 1) . ' / 100' : 'Aktif' ?></div>
            </td>
            <td style="width:34%;">
                <div>PREDIKAT KOMPETENSI</div>
                <div class="score-val" style="color:#b45309;"><?= e($predicate) ?></div>
            </td>
            <td style="width:40%;">
                <div>EVALUASI PER PERTEMUAN (<?= $submittedCount ?>/<?= $totalTasks ?> Tugas)</div>
                <div class="task-pills">
                    <?php if (empty($tasks)): ?>
                        Evaluasi berkelanjutan berbasis Tugas Mandiri &amp; Proyek Akhir
                    <?php else: ?>
                        <?php
                            $parts = [];
                            foreach (array_slice($tasks, 0, 8) as $tk) {
                                $sc = $tk['score'] !== null ? number_format((float) $tk['score'], 0) : (!empty($tk['submitted_at']) ? 'OK' : '-');
                                $parts[] = 'M' . (int) $tk['meeting_number'] . ': ' . $sc;
                            }
                            echo e(implode('  |  ', $parts));
                        ?>
                    <?php endif; ?>
                </div>
            </td>
        </tr>
    </table>

    <table class="sig-table">
        <tr>
            <td>
                <div>Jakarta, <?= e($issuedDate) ?></div>
                <div>Tutor / Mentor Pengampu</div>
                <div class="sig-line"></div>
                <strong><?= e($cert['lecturer_name']) ?></strong>
            </td>
            <td style="vertical-align:middle;">
                <div class="cert-badge">VERIFIED DIGITAL CERTIFICATE</div>
                <div style="font-size:8pt;color:#64748b;margin-top:6pt;">Ruang Belajar Nonformal Academy<br>Penilaian Tugas Mandiri &amp; Proyek Akhir</div>
            </td>
            <td>
                <div>Mengetahui,</div>
                <div>Direktur Program Ruang Belajar</div>
                <div class="sig-line"></div>
                <strong>Muhammad Ikhsan Habibie</strong>
            </td>
        </tr>
    </table>
</div>

<div class="cert-footer">
    Nomor Verifikasi Sertifikat: <strong><?= e($certNo) ?></strong> &nbsp;&bull;&nbsp; Diterbitkan resmi oleh Sistem UP SKILLING Ruang Belajar
</div>
</body>
</html>
