<?php

declare(strict_types=1);


/**
 * SIAKAD Digital — Politeknik LP3I Jakarta (Kampus Pengembangan)
 *
 * @author    Muhammad Ikhsan Habibie
 * @copyright Copyright (c) 2026 Muhammad Ikhsan Habibie. All Rights Reserved.
 * @license   Proprietary — Hak Cipta Dilindungi Undang-Undang.
 */
namespace App\Controllers;

use App\Core\Auth;
use App\Core\Database;
use App\Core\Flash;
use App\Core\PdfExporter;
use App\Core\View;
use App\Services\AcademicGradeService;
use App\Services\DashboardService;
use App\Services\KrsService;

class KrsController
{
    public function index(): string
    {
        $user = Auth::user();
        $studentId = (int) ($user['student_id'] ?? 0);
        $pdo = Database::getConnection();

        $stmtStu = $pdo->prepare(
            "SELECT s.*, u.full_name, sp.code AS prodi_code, sp.name AS prodi_name,
                    u_adv.full_name AS advisor_name
             FROM students s
             INNER JOIN users u ON u.id = s.user_id
             INNER JOIN study_programs sp ON sp.id = s.study_program_id
             LEFT JOIN lecturers l ON l.id = s.advisor_lecturer_id
             LEFT JOIN users u_adv ON u_adv.id = l.user_id
             WHERE s.id = :sid LIMIT 1"
        );
        $stmtStu->execute([':sid' => $studentId]);
        $student = $stmtStu->fetch();

        $dashService = new DashboardService();
        $activeYear = $dashService->getActiveAcademicYear();

        if (!$student || !$activeYear) {
            return View::render('krs/index', [
                'title' => 'Kartu Rencana Studi (KRS)',
                'student' => $student,
                'activeYear' => $activeYear,
                'krs' => null,
                'details' => [],
                'availableSchedules' => [],
                'maxCredits' => 20,
                'prevIps' => null,
                'windowOpen' => false,
            ]);
        }

        $gradeService = new AcademicGradeService();
        $krsService = new KrsService($gradeService);
        $ayId = (int) $activeYear['id'];

        $krs = $krsService->getOrCreateKrs($studentId, $ayId);
        $details = $krsService->getKrsDetails((int) $krs['id']);
        $available = $krsService->getAvailableSchedules($studentId, $ayId, (int) $student['study_program_id']);
        $prevIps = $gradeService->getPreviousIps($studentId, $ayId);
        $maxCredits = $gradeService->maxCreditsFromIps($prevIps);

        return View::render('krs/index', [
            'title' => 'Pengisian KRS Mahasiswa',
            'student' => $student,
            'activeYear' => $activeYear,
            'krs' => $krs,
            'details' => $details,
            'availableSchedules' => $available,
            'maxCredits' => $maxCredits,
            'prevIps' => $prevIps,
            'windowOpen' => $krsService->isKrsWindowOpen($activeYear),
        ]);
    }

    public function addCourse(): void
    {
        $user = Auth::user();
        $studentId = (int) ($user['student_id'] ?? 0);
        $scheduleId = (int) ($_POST['class_schedule_id'] ?? 0);

        $dashService = new DashboardService();
        $activeYear = $dashService->getActiveAcademicYear();
        if (!$activeYear || $scheduleId <= 0) {
            Flash::set('danger', 'Permintaan penambahan mata kuliah tidak valid.');
            redirect('/krs');
        }

        $krsService = new KrsService();
        $result = $krsService->addCourseToKrs($studentId, (int) $activeYear['id'], $scheduleId);
        Flash::set($result['ok'] ? 'success' : 'danger', $result['message']);
        redirect('/krs');
    }

    public function removeCourse(string $detailId): void
    {
        $user = Auth::user();
        $studentId = (int) ($user['student_id'] ?? 0);

        $krsService = new KrsService();
        $result = $krsService->removeCourseFromKrs($studentId, (int) $detailId);
        Flash::set($result['ok'] ? 'success' : 'danger', $result['message']);
        redirect('/krs');
    }

    public function submit(): void
    {
        $user = Auth::user();
        $studentId = (int) ($user['student_id'] ?? 0);
        $krsId = (int) ($_POST['krs_id'] ?? 0);

        $krsService = new KrsService();
        $result = $krsService->submitKrs($studentId, $krsId);
        Flash::set($result['ok'] ? 'success' : 'danger', $result['message']);
        redirect('/krs');
    }

    public function downloadPdf(): void
    {
        $user = Auth::user();
        $studentId = (int) ($user['student_id'] ?? 0);
        $pdo = Database::getConnection();

        $dashService = new DashboardService();
        $activeYear = $dashService->getActiveAcademicYear();
        if (!$activeYear) {
            Flash::set('danger', 'Belum ada tahun akademik aktif.');
            redirect('/krs');
        }

        $stmtStu = $pdo->prepare(
            "SELECT s.*, u.full_name, sp.code AS prodi_code, sp.name AS prodi_name, sp.degree_level, sp.faculty,
                    u_adv.full_name AS advisor_name, l.nidn AS advisor_nidn
             FROM students s
             INNER JOIN users u ON u.id = s.user_id
             INNER JOIN study_programs sp ON sp.id = s.study_program_id
             LEFT JOIN lecturers l ON l.id = s.advisor_lecturer_id
             LEFT JOIN users u_adv ON u_adv.id = l.user_id
             WHERE s.id = :sid LIMIT 1"
        );
        $stmtStu->execute([':sid' => $studentId]);
        $student = $stmtStu->fetch();

        $krsService = new KrsService();
        $krs = $krsService->getOrCreateKrs($studentId, (int) $activeYear['id']);
        $details = $krsService->getKrsDetails((int) $krs['id']);

        $html = View::render('krs/pdf', [
            'student' => $student,
            'activeYear' => $activeYear,
            'krs' => $krs,
            'details' => $details,
        ], null);

        PdfExporter::download($html, 'KRS_' . $student['nim'] . '_' . str_replace('/', '-', $activeYear['code']) . '.pdf');
    }
}
