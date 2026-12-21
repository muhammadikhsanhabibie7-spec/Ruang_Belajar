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
        @page { margin: 16px; }
        body {
            font-family: DejaVu Sans, sans-serif;
            margin: 0;
            padding: 0;
            color: #0f172a;
            background: #ffffff;
        }
        .outer-frame {
            border: 8px solid #0c1f5c;
            padding: 9px;
            height: 695px;
            box-sizing: border-box;
        }
        .inner-frame {
            border: 3px solid #d97706;
            padding: 24px 44px;
            height: 100%;
            box-sizing: border-box;
            text-align: center;
            position: relative;
        }
        .top-brand {
            font-size: 13px;
            font-weight: bold;
            letter-spacing: 3px;
            color: #1d4ed8;
            text-transform: uppercase;
        }
        .brand-sub {
            font-size: 9.5px;
            color: #64748b;
            letter-spacing: 1.4px;
            margin-top: 3px;
        }
        .cert-title {
            font-size: 30px;
            font-weight: bold;
            color: #0c1f5c;
            letter-spacing: 3px;
            margin: 12px 0 3px;
        }
        .cert-subtitle {
            font-size: 11px;
            letter-spacing: 2px;
            color: #b45309;
            font-weight: bold;
            text-transform: uppercase;
            margin-bottom: 14px;
        }
        .given-to {
            font-size: 11.5px;
            color: #475569;
            margin-bottom: 5px;
        }
        .student-name {
            font-size: 26px;
            font-weight: bold;
            color: #0f172a;
            border-bottom: 2px solid #d97706;
            display: inline-block;
            padding: 0 28px 5px;
            margin-bottom: 7px;
        }
        .student-meta {
            font-size: 10.5px;
            color: #475569;
            margin-bottom: 12px;
        }
        .body-copy {
            font-size: 11.5px;
            color: #334155;
            line-height: 1.5;
            max-width: 740px;
            margin: 0 auto 10px;
        }
        .course-box {
            display: inline-block;
            background: #eff6ff;
            border: 1.5px solid #bfdbfe;
            border-radius: 8px;
            padding: 10px 26px;
            margin: 2px 0 12px;
            min-width: 540px;
        }
        .course-name {
            font-size: 16px;
            font-weight: bold;
            color: #0c1f5c;
        }
        .course-meta {
            font-size: 10.5px;
            color: #334155;
            margin-top: 4px;
        }
        .score-strip {
            width: 82%;
            margin: 0 auto 14px;
            border-collapse: collapse;
            background: #f8fafc;
            border: 1px solid #cbd5e1;
        }
        .score-strip td {
            padding: 7px 10px;
            border-right: 1px solid #e2e8f0;
            text-align: center;
            font-size: 10px;
            color: #334155;
        }
        .score-strip td:last-child { border-right: none; }
        .score-val {
            font-size: 13px;
            font-weight: bold;
            color: #0c1f5c;
            margin-top: 2px;
        }
        .task-pills {
            font-size: 9.5px;
            color: #475569;
            margin-top: 4px;
        }
        .sig-table {
            width: 100%;
            margin-top: 16px;
            border-collapse: collapse;
        }
        .sig-table td {
            width: 33.33%;
            text-align: center;
            vertical-align: bottom;
            font-size: 10.5px;
            color: #334155;
        }
        .sig-line {
            border-top: 1px solid #334155;
            width: 185px;
            margin: 34px auto 5px;
        }
        .cert-badge {
            display: inline-block;
            background: #0c1f5c;
            color: #fcd34d;
            font-weight: bold;
            font-size: 9.5px;
            padding: 6px 14px;
            border-radius: 20px;
            letter-spacing: 1px;
        }
        .cert-no {
            position: absolute;
            bottom: 10px;
            left: 0;
            right: 0;
            text-align: center;
            font-size: 9px;
            color: #94a3b8;
        }
    </style>
</head>
<body>
<div class="outer-frame">
    <div class="inner-frame">
        <div class="top-brand">RUANG BELAJAR &mdash; UP SKILLING ONLINE ACADEMY</div>
        <div class="brand-sub">PENDIDIKAN NONFORMAL &bull; SELF-PACED, LIVE WEBINAR, TUGAS MANDIRI &amp; PROYEK AKHIR</div>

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

        <!-- REKAP NILAI TUGAS MANDIRI PER PERTEMUAN (PENGGANTI KRS/KHS) -->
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
                <td>
                    <div class="cert-badge">VERIFIED DIGITAL CERTIFICATE</div>
                    <div style="font-size:9px;color:#64748b;margin-top:7px;">Ruang Belajar Nonformal Academy<br>Penilaian Tugas Mandiri &amp; Proyek Akhir</div>
                </td>
                <td>
                    <div>Mengetahui,</div>
                    <div>Direktur Program Ruang Belajar</div>
                    <div class="sig-line"></div>
                    <strong>Muhammad Ikhsan Habibie</strong>
                </td>
            </tr>
        </table>

        <div class="cert-no">Nomor Verifikasi Sertifikat: <?= e($certNo) ?> &bull; Diterbitkan resmi oleh Sistem UP SKILLING Ruang Belajar</div>
    </div>
</div>
</body>
</html>
