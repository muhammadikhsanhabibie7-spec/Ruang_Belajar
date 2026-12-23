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
use App\Core\View;
use App\Services\AcademicGradeService;

class GradeController
{
    public function index(): string
    {
        $pdo = Database::getConnection();
        $user = Auth::user();

        $activeYearId = (int) $pdo->query('SELECT id FROM academic_years WHERE is_active = 1 LIMIT 1')->fetchColumn();
        $yearFilter = isset($_GET['academic_year_id']) ? (int) $_GET['academic_year_id'] : $activeYearId;

        $sql = "SELECT cs.*, ay.name AS ay_name, c.code AS course_code, c.name AS course_name, c.credits,
                       sp.code AS prodi_code, r.code AS room_code, u_lec.full_name AS lecturer_name,
                       (SELECT COUNT(*) FROM krs_details kd
                        INNER JOIN krs k ON k.id = kd.krs_id
                        WHERE kd.class_schedule_id = cs.id AND kd.status = 'active' AND k.status = 'approved') AS student_count,
                       (SELECT COUNT(*) FROM grades g
                        INNER JOIN krs_details kd ON kd.id = g.krs_detail_id
                        WHERE kd.class_schedule_id = cs.id) AS graded_count,
                       (SELECT COUNT(*) FROM grades g
                        INNER JOIN krs_details kd ON kd.id = g.krs_detail_id
                        WHERE kd.class_schedule_id = cs.id AND g.is_finalized = 1) AS finalized_count
                FROM class_schedules cs
                INNER JOIN academic_years ay ON ay.id = cs.academic_year_id
                INNER JOIN courses c ON c.id = cs.course_id
                INNER JOIN study_programs sp ON sp.id = c.study_program_id
                INNER JOIN lecturers l ON l.id = cs.lecturer_id
                INNER JOIN users u_lec ON u_lec.id = l.user_id
                INNER JOIN rooms r ON r.id = cs.room_id
                WHERE 1=1";
        $params = [];

        if ($yearFilter > 0) {
            $sql .= ' AND cs.academic_year_id = :ay_id';
            $params[':ay_id'] = $yearFilter;
        }
        if ($user['role_name'] === 'dosen' && !empty($user['lecturer_id'])) {
            $sql .= ' AND cs.lecturer_id = :lec_id';
            $params[':lec_id'] = (int) $user['lecturer_id'];
        } elseif ($user['role_name'] === 'kaprodi' && !empty($user['head_study_program_id'])) {
            $sql .= ' AND c.study_program_id = :prodi_id';
            $params[':prodi_id'] = (int) $user['head_study_program_id'];
        }

        $sql .= ' ORDER BY ay.start_date DESC, c.code ASC, cs.class_name ASC';
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);

        $years = $pdo->query('SELECT id, code, name, is_active FROM academic_years ORDER BY start_date DESC')->fetchAll();

        return View::render('grades/index', [
            'title' => 'Penilaian Tugas Mandiri & Sertifikat',
            'schedules' => $stmt->fetchAll(),
            'years' => $years,
            'yearFilter' => $yearFilter,
        ]);
    }

    public function manage(string $scheduleId): string
    {
        $schedule = $this->findAuthorizedSchedule((int) $scheduleId, true);
        if (!$schedule) {
            Flash::set('danger', 'Kelas tidak ditemukan atau berada di luar akses Anda.');
            redirect('/grades');
        }

        $students = $this->getClassStudentsWithGrades((int) $scheduleId);
        $user = Auth::user();
        $canEdit = in_array($user['role_name'], ['admin_akademik', 'dosen'], true);

        return View::render('grades/manage', [
            'title' => "Evaluasi Tugas & Sertifikat - {$schedule['course_code']}",
            'schedule' => $schedule,
            'students' => $students,
            'canEdit' => $canEdit,
        ]);
    }

    public function store(string $scheduleId): void
    {
        $schedule = $this->findAuthorizedSchedule((int) $scheduleId, false);
        if (!$schedule) {
            Flash::set('danger', 'Anda tidak memiliki hak menginput evaluasi pada kelas ini.');
            redirect('/grades');
        }

        $rows = $_POST['grades'] ?? [];
        if (empty($rows) || !is_array($rows)) {
            Flash::set('warning', 'Tidak ada data skor untuk disimpan.');
            redirect("/grades/class/$scheduleId");
        }

        $finalize = ($_POST['action_type'] ?? 'draft') === 'finalize';
        $user = Auth::user();
        $allowUnlock = $user['role_name'] === 'admin_akademik';

        $service = new AcademicGradeService();
        $result = $service->saveClassGrades((int) $scheduleId, $rows, (int) $user['id'], $finalize, $allowUnlock);

        $msg = "Skor evaluasi untuk {$result['updated']} peserta berhasil disimpan" . ($finalize ? ' dan difinalisasi ke Sertifikat.' : ' sebagai draft.');
        if ($result['skipped_locked'] > 0) {
            $msg .= " ({$result['skipped_locked']} skor sudah difinalisasi dan terkunci).";
        }
        Flash::set('success', $msg);
        redirect("/grades/class/$scheduleId");
    }

    public function exportExcel(string $scheduleId): void
    {
        $schedule = $this->findAuthorizedSchedule((int) $scheduleId, true);
        if (!$schedule) {
            Flash::set('danger', 'Kelas tidak ditemukan.');
            redirect('/grades');
        }

        $students = $this->getClassStudentsWithGrades((int) $scheduleId);
        $rows = [];
        $no = 1;
        foreach ($students as $st) {
            $rows[] = [
                $no++,
                $st['nim'],
                $st['full_name'],
                $st['assignment_score'] !== null ? (float) $st['assignment_score'] : 0,
                $st['quiz_score'] !== null ? (float) $st['quiz_score'] : 0,
                $st['midterm_score'] !== null ? (float) $st['midterm_score'] : 0,
                $st['final_score'] !== null ? (float) $st['final_score'] : 0,
                $st['final_numeric_score'] !== null ? (float) $st['final_numeric_score'] : 0,
                $st['grade_letter'] ?? '-',
                $st['grade_point'] !== null ? (float) $st['grade_point'] : 0,
                ((int) ($st['is_finalized'] ?? 0) === 1) ? 'Final' : 'Draft',
            ];
        }

        ExcelExporter::download(
            "Evaluasi_Peserta_{$schedule['course_code']}_{$schedule['class_name']}.xlsx",
            'Evaluasi Tugas Peserta',
            ['No', 'ID Peserta', 'Nama Peserta', 'Tugas Mandiri (20%)', 'Kuis (15%)', 'Praktik (30%)', 'Proyek Akhir (35%)', 'Skor Akhir', 'Predikat', 'Indeks', 'Status'],
            $rows,
            [
                "REKAP EVALUASI TUGAS & SERTIFIKAT PESERTA - {$schedule['course_code']} {$schedule['course_name']} (Kelas {$schedule['class_name']})",
                "Tutor / Mentor: {$schedule['lecturer_name']} | Periode Batch: {$schedule['ay_name']}",
            ]
        );
    }

    private function getClassStudentsWithGrades(int $scheduleId): array
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare(
            "SELECT kd.id AS krs_detail_id, s.nim, u.full_name, sp.code AS prodi_code,
                    g.assignment_score, g.quiz_score, g.midterm_score, g.final_score,
                    g.final_numeric_score, g.grade_letter, g.grade_point, g.is_finalized
             FROM krs_details kd
             INNER JOIN krs k ON k.id = kd.krs_id
             INNER JOIN students s ON s.id = k.student_id
             INNER JOIN users u ON u.id = s.user_id
             INNER JOIN study_programs sp ON sp.id = s.study_program_id
             LEFT JOIN grades g ON g.krs_detail_id = kd.id
             WHERE kd.class_schedule_id = :sch_id
               AND kd.status = 'active'
               AND k.status = 'approved'
             ORDER BY s.nim ASC"
        );
        $stmt->execute([':sch_id' => $scheduleId]);
        return $stmt->fetchAll();
    }

    private function findAuthorizedSchedule(int $scheduleId, bool $allowKaprodiRead): ?array
    {
        $pdo = Database::getConnection();
        $user = Auth::user();

        $stmt = $pdo->prepare(
            "SELECT cs.*, ay.name AS ay_name, c.code AS course_code, c.name AS course_name,
                    c.credits, c.study_program_id, sp.code AS prodi_code,
                    r.code AS room_code, u_lec.full_name AS lecturer_name
             FROM class_schedules cs
             INNER JOIN academic_years ay ON ay.id = cs.academic_year_id
             INNER JOIN courses c ON c.id = cs.course_id
             INNER JOIN study_programs sp ON sp.id = c.study_program_id
             INNER JOIN lecturers l ON l.id = cs.lecturer_id
             INNER JOIN users u_lec ON u_lec.id = l.user_id
             INNER JOIN rooms r ON r.id = cs.room_id
             WHERE cs.id = :id LIMIT 1"
        );
        $stmt->execute([':id' => $scheduleId]);
        $sch = $stmt->fetch();
        if (!$sch) {
            return null;
        }

        if ($user['role_name'] === 'dosen' && (int) $sch['lecturer_id'] !== (int) ($user['lecturer_id'] ?? 0)) {
            return null;
        }
        if ($user['role_name'] === 'kaprodi' && !$allowKaprodiRead) {
            return null;
        }
        if ($user['role_name'] === 'kaprodi' && !empty($user['head_study_program_id']) && (int) $sch['study_program_id'] !== (int) $user['head_study_program_id']) {
            return null;
        }

        return $sch;
    }
}
