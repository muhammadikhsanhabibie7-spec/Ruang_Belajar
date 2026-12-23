<?php

declare(strict_types=1);


/**
 * Ruang Belajar — Nonformal UP SKILLING Online Academy & LMS
 *
 * @author    Muhammad Ikhsan Habibie
 * @copyright Copyright (c) 2026 Muhammad Ikhsan Habibie. All Rights Reserved.
 */
namespace App\Controllers;

use App\Core\Auth;
use App\Core\Database;
use App\Core\ExcelExporter;
use App\Core\Flash;
use App\Core\PdfExporter;
use App\Core\View;
use App\Services\AcademicGradeService;

class ReportController
{
    public function khs(): string
    {
        [$student, $students, $years, $selectedYearId, $selectedYear] = $this->resolveStudentAndYear();
        $khs = ['items' => [], 'total_credits' => 0, 'graded_credits' => 0, 'total_quality_points' => 0, 'ips' => 0, 'max_next_credits' => 20];
        $transcript = ['ipk' => 0, 'total_credits' => 0];

        if ($student && $selectedYearId > 0) {
            $gradeService = new AcademicGradeService();
            $khs = $gradeService->getKhsData((int) $student['id'], $selectedYearId);
            $transcript = $gradeService->getTranscriptData((int) $student['id']);
        }

        return View::render('reports/khs', [
            'title' => 'Rekap Evaluasi Tugas Mandiri per Batch',
            'student' => $student,
            'students' => $students,
            'years' => $years,
            'selectedYearId' => $selectedYearId,
            'selectedYear' => $selectedYear,
            'khs' => $khs,
            'transcript' => $transcript,
        ]);
    }

    public function khsPdf(): void
    {
        [$student, , , $selectedYearId, $selectedYear] = $this->resolveStudentAndYear();
        if (!$student || !$selectedYear) {
            Flash::set('danger', 'Data peserta atau periode batch tidak valid.');
            redirect('/reports/khs');
        }

        $gradeService = new AcademicGradeService();
        $khs = $gradeService->getKhsData((int) $student['id'], $selectedYearId);
        $transcript = $gradeService->getTranscriptData((int) $student['id']);

        $html = View::render('reports/pdf_khs', [
            'student' => $student,
            'selectedYear' => $selectedYear,
            'khs' => $khs,
            'transcript' => $transcript,
        ], null);

        PdfExporter::download($html, 'Evaluasi_Batch_' . $student['nim'] . '_' . str_replace('/', '-', $selectedYear['code']) . '.pdf');
    }

    public function khsExcel(): void
    {
        [$student, , , $selectedYearId, $selectedYear] = $this->resolveStudentAndYear();
        if (!$student || !$selectedYear) {
            Flash::set('danger', 'Data peserta atau periode batch tidak valid.');
            redirect('/reports/khs');
        }

        $gradeService = new AcademicGradeService();
        $khs = $gradeService->getKhsData((int) $student['id'], $selectedYearId);
        $batchScore100 = min(100, round(((float) ($khs['ips'] ?? 0)) * 25, 1));

        $rows = [];
        $no = 1;
        foreach ($khs['items'] as $item) {
            $rows[] = [
                $no++,
                $item['course_code'],
                $item['course_name'],
                (int) $item['credits'],
                $item['final_numeric_score'] !== null ? (float) $item['final_numeric_score'] : '-',
                $item['grade_letter'] ?? 'Belum Dinilai',
                $item['grade_point'] !== null ? (float) $item['grade_point'] : 0,
                $item['quality_points'] !== null ? (float) $item['quality_points'] : 0,
            ];
        }
        $rows[] = ['', '', 'TOTAL UNIT / RATA-RATA SKOR BATCH', $khs['total_credits'], '', '', 'SKOR (/100):', $batchScore100];

        ExcelExporter::download(
            'Evaluasi_Batch_' . $student['nim'] . '_' . str_replace('/', '-', $selectedYear['code']) . '.xlsx',
            'Evaluasi Tugas Peserta',
            ['No', 'Kode Modul', 'Nama Modul Kursus', 'Unit', 'Skor Akhir', 'Predikat', 'Indeks', 'Poin'],
            $rows,
            [
                'REKAP EVALUASI TUGAS MANDIRI PER BATCH - RUANG BELAJAR UP SKILLING',
                "Peserta: {$student['nim']} - {$student['full_name']} | Jalur Skill: {$student['prodi_name']}",
                "Periode Batch: {$selectedYear['name']} | Rata-rata Skor: {$batchScore100}/100",
            ]
        );
    }

    public function transcript(): string
    {
        [$student, $students] = $this->resolveStudentAndYear();
        $transcript = ['courses' => [], 'semester_history' => [], 'total_credits' => 0, 'passed_credits' => 0, 'total_quality_points' => 0, 'ipk' => 0, 'predicate' => '-'];

        if ($student) {
            $gradeService = new AcademicGradeService();
            $transcript = $gradeService->getTranscriptData((int) $student['id']);
        }

        return View::render('reports/transcript', [
            'title' => 'Ringkasan Kompetensi & Evaluasi Sertifikat',
            'student' => $student,
            'students' => $students,
            'transcript' => $transcript,
        ]);
    }

    public function transcriptPdf(): void
    {
        [$student] = $this->resolveStudentAndYear();
        if (!$student) {
            Flash::set('danger', 'Data peserta tidak valid.');
            redirect('/reports/transcript');
        }

        $gradeService = new AcademicGradeService();
        $transcript = $gradeService->getTranscriptData((int) $student['id']);

        $html = View::render('reports/pdf_transcript', [
            'student' => $student,
            'transcript' => $transcript,
        ], null);

        PdfExporter::download($html, 'Ringkasan_Kompetensi_' . $student['nim'] . '.pdf');
    }

    public function transcriptExcel(): void
    {
        [$student] = $this->resolveStudentAndYear();
        if (!$student) {
            Flash::set('danger', 'Data peserta tidak valid.');
            redirect('/reports/transcript');
        }

        $gradeService = new AcademicGradeService();
        $transcript = $gradeService->getTranscriptData((int) $student['id']);
        $cumScore100 = min(100, round(((float) ($transcript['ipk'] ?? 0)) * 25, 1));

        $rows = [];
        $no = 1;
        foreach ($transcript['courses'] as $c) {
            $rows[] = [
                $no++,
                $c['course_code'],
                $c['course_name'],
                'L' . min(4, max(1, (int) ceil(((int) $c['semester_recommended']) / 2))),
                (int) $c['credits'],
                (float) $c['final_numeric_score'],
                $c['grade_letter'],
                (float) $c['grade_point'],
                (float) $c['quality_points'],
            ];
        }
        $rows[] = ['', '', 'TOTAL KUMULATIF', '', $transcript['total_credits'], '', 'SKOR (/100):', $cumScore100, $transcript['total_quality_points']];

        ExcelExporter::download(
            'Ringkasan_Kompetensi_' . $student['nim'] . '.xlsx',
            'Ringkasan Kompetensi',
            ['No', 'Kode Modul', 'Modul Kursus', 'Level', 'Unit', 'Skor Akhir', 'Predikat', 'Indeks', 'Poin'],
            $rows,
            [
                'RINGKASAN KOMPETENSI & EVALUASI SERTIFIKAT - RUANG BELAJAR UP SKILLING',
                "Peserta: {$student['nim']} - {$student['full_name']} | Jalur Skill: {$student['prodi_name']}",
                "Total Unit Modul: {$transcript['total_credits']} | Skor Kompetensi: {$cumScore100}/100 | Predikat: {$transcript['predicate']}",
            ]
        );
    }

    public function academicSummary(): string
    {
        $rows = $this->getAcademicSummaryRows();
        return View::render('reports/academic_summary', [
            'title' => 'Laporan Rekapitulasi Kompetensi Peserta',
            'rows' => $rows,
        ]);
    }

    public function academicSummaryExcel(): void
    {
        $summaryRows = $this->getAcademicSummaryRows();
        $rows = [];
        $no = 1;
        foreach ($summaryRows as $r) {
            $rows[] = [
                $no++,
                $r['nim'],
                $r['full_name'],
                $r['prodi_code'] . ' - ' . $r['prodi_name'],
                (int) $r['entry_year'],
                (int) $r['current_semester'],
                $r['total_credits'],
                min(100, round(((float) $r['ipk']) * 25, 1)),
                $r['predicate'],
                strtoupper($r['status']),
            ];
        }

        ExcelExporter::download(
            'Rekap_Kompetensi_Peserta_' . date('Ymd') . '.xlsx',
            'Rekap Kompetensi',
            ['No', 'ID Peserta', 'Nama Peserta', 'Akademi / Jalur Skill', 'Tahun Gabung', 'Tahap', 'Unit Lulus', 'Skor (/100)', 'Predikat Sertifikat', 'Status'],
            $rows,
            ['REKAPITULASI KOMPETENSI & SERTIFIKASI PESERTA - RUANG BELAJAR UP SKILLING', 'Tanggal Cetak: ' . format_date_id(date('Y-m-d'))]
        );
    }

    private function getAcademicSummaryRows(): array
    {
        $pdo = Database::getConnection();
        $user = Auth::user();
        $sql = "SELECT s.id, s.nim, u.full_name, sp.code AS prodi_code, sp.name AS prodi_name,
                       s.entry_year, s.current_semester, s.status
                FROM students s
                INNER JOIN users u ON u.id = s.user_id
                INNER JOIN study_programs sp ON sp.id = s.study_program_id
                WHERE 1=1";
        $params = [];
        if ($user['role_name'] === 'kaprodi' && !empty($user['head_study_program_id'])) {
            $sql .= ' AND s.study_program_id = :prodi_id';
            $params[':prodi_id'] = (int) $user['head_study_program_id'];
        }
        $sql .= ' ORDER BY sp.code ASC, s.nim ASC';
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        $students = $stmt->fetchAll();

        $gradeService = new AcademicGradeService();
        foreach ($students as &$st) {
            $tr = $gradeService->getTranscriptData((int) $st['id']);
            $st['total_credits'] = $tr['passed_credits'];
            $st['ipk'] = $tr['ipk'];
            $st['predicate'] = $tr['predicate'];
        }
        unset($st);

        return $students;
    }

    private function resolveStudentAndYear(): array
    {
        $pdo = Database::getConnection();
        $user = Auth::user();

        $sqlStudents = "SELECT s.*, u.full_name, u.email, sp.code AS prodi_code, sp.name AS prodi_name,
                               sp.degree_level, sp.faculty, u_adv.full_name AS advisor_name, l.nidn AS advisor_nidn,
                               u_head.full_name AS kaprodi_name
                        FROM students s
                        INNER JOIN users u ON u.id = s.user_id
                        INNER JOIN study_programs sp ON sp.id = s.study_program_id
                        LEFT JOIN lecturers l ON l.id = s.advisor_lecturer_id
                        LEFT JOIN users u_adv ON u_adv.id = l.user_id
                        LEFT JOIN lecturers l_head ON l_head.id = sp.head_lecturer_id
                        LEFT JOIN users u_head ON u_head.id = l_head.user_id
                        WHERE 1=1";
        $params = [];

        if ($user['role_name'] === 'mahasiswa') {
            $sqlStudents .= ' AND s.id = :sid';
            $params[':sid'] = (int) $user['student_id'];
        } elseif ($user['role_name'] === 'dosen' && !empty($user['lecturer_id'])) {
            $sqlStudents .= ' AND s.advisor_lecturer_id = :lid';
            $params[':lid'] = (int) $user['lecturer_id'];
        } elseif ($user['role_name'] === 'kaprodi' && !empty($user['head_study_program_id'])) {
            $sqlStudents .= ' AND s.study_program_id = :pid';
            $params[':pid'] = (int) $user['head_study_program_id'];
        }
        $sqlStudents .= ' ORDER BY s.nim ASC';
        $stmt = $pdo->prepare($sqlStudents);
        $stmt->execute($params);
        $students = $stmt->fetchAll();

        $requestedStudentId = (int) ($_GET['student_id'] ?? 0);
        $student = null;
        if ($user['role_name'] === 'mahasiswa') {
            $student = $students[0] ?? null;
        } elseif ($requestedStudentId > 0) {
            foreach ($students as $st) {
                if ((int) $st['id'] === $requestedStudentId) {
                    $student = $st;
                    break;
                }
            }
        } else {
            $student = $students[0] ?? null;
        }

        $years = $pdo->query('SELECT * FROM academic_years ORDER BY start_date DESC')->fetchAll();
        $selectedYearId = (int) ($_GET['academic_year_id'] ?? 0);
        $selectedYear = null;

        if ($selectedYearId === 0 && !empty($years)) {
            foreach ($years as $y) {
                if ((int) $y['is_active'] === 1) {
                    $selectedYearId = (int) $y['id'];
                    $selectedYear = $y;
                    break;
                }
            }
            if (!$selectedYear) {
                $selectedYear = $years[0];
                $selectedYearId = (int) $years[0]['id'];
            }
        } else {
            foreach ($years as $y) {
                if ((int) $y['id'] === $selectedYearId) {
                    $selectedYear = $y;
                    break;
                }
            }
        }

        return [$student, $students, $years, $selectedYearId, $selectedYear];
    }
}
