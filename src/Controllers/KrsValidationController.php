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
use App\Core\View;
use App\Services\AcademicGradeService;
use App\Services\KrsService;

class KrsValidationController
{
    public function index(): string
    {
        $pdo = Database::getConnection();
        $user = Auth::user();

        $activeYearId = (int) $pdo->query('SELECT id FROM academic_years WHERE is_active = 1 LIMIT 1')->fetchColumn();
        $yearFilter = isset($_GET['academic_year_id']) ? (int) $_GET['academic_year_id'] : $activeYearId;
        $statusFilter = trim((string) ($_GET['status'] ?? ''));

        $sql = "SELECT k.*, ay.code AS ay_code, ay.name AS ay_name,
                       s.nim, s.current_semester, u.full_name AS student_name,
                       sp.code AS prodi_code, sp.name AS prodi_name,
                       u_adv.full_name AS advisor_name,
                       u_val.full_name AS validator_name
                FROM krs k
                INNER JOIN academic_years ay ON ay.id = k.academic_year_id
                INNER JOIN students s ON s.id = k.student_id
                INNER JOIN users u ON u.id = s.user_id
                INNER JOIN study_programs sp ON sp.id = s.study_program_id
                LEFT JOIN lecturers l ON l.id = s.advisor_lecturer_id
                LEFT JOIN users u_adv ON u_adv.id = l.user_id
                LEFT JOIN users u_val ON u_val.id = k.validated_by
                WHERE 1=1";
        $params = [];

        if ($user['role_name'] === 'dosen' && !empty($user['lecturer_id'])) {
            $sql .= ' AND s.advisor_lecturer_id = :lec_id';
            $params[':lec_id'] = (int) $user['lecturer_id'];
        } elseif ($user['role_name'] === 'kaprodi' && !empty($user['head_study_program_id'])) {
            $sql .= ' AND s.study_program_id = :prodi_id';
            $params[':prodi_id'] = (int) $user['head_study_program_id'];
        }

        if ($yearFilter > 0) {
            $sql .= ' AND k.academic_year_id = :ay_id';
            $params[':ay_id'] = $yearFilter;
        }
        if ($statusFilter !== '') {
            $sql .= ' AND k.status = :status';
            $params[':status'] = $statusFilter;
        }

        $sql .= " ORDER BY FIELD(k.status,'submitted','revision','draft','approved','rejected'), k.updated_at DESC";
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);

        $years = $pdo->query('SELECT id, code, name, is_active FROM academic_years ORDER BY start_date DESC')->fetchAll();

        return View::render('krs_validation/index', [
            'title' => 'Validasi KRS Mahasiswa',
            'krsList' => $stmt->fetchAll(),
            'years' => $years,
            'filters' => ['academic_year_id' => $yearFilter, 'status' => $statusFilter],
        ]);
    }

    public function show(string $id): string
    {
        $krs = $this->findAuthorizedKrs((int) $id);
        if (!$krs) {
            Flash::set('danger', 'Data KRS tidak ditemukan atau berada di luar wewenang bimbingan Anda.');
            redirect('/krs-validation');
        }

        $gradeService = new AcademicGradeService();
        $krsService = new KrsService($gradeService);
        $details = $krsService->getKrsDetails((int) $krs['id']);
        $prevIps = $gradeService->getPreviousIps((int) $krs['student_id'], (int) $krs['academic_year_id']);
        $maxCredits = $gradeService->maxCreditsFromIps($prevIps);

        return View::render('krs_validation/show', [
            'title' => 'Detail Validasi KRS - ' . $krs['nim'],
            'krs' => $krs,
            'details' => $details,
            'prevIps' => $prevIps,
            'maxCredits' => $maxCredits,
        ]);
    }

    public function process(string $id): void
    {
        $krs = $this->findAuthorizedKrs((int) $id);
        if (!$krs) {
            Flash::set('danger', 'Data KRS tidak ditemukan atau di luar wewenang Anda.');
            redirect('/krs-validation');
        }

        $decision = (string) ($_POST['decision'] ?? '');
        $notes = (string) ($_POST['validation_notes'] ?? '');
        $user = Auth::user();

        $service = new KrsService();
        $result = $service->validateKrs((int) $id, $decision, $notes, (int) $user['id']);
        Flash::set($result['ok'] ? 'success' : 'danger', $result['message']);
        redirect('/krs-validation/' . $id);
    }

    private function findAuthorizedKrs(int $krsId): ?array
    {
        $pdo = Database::getConnection();
        $user = Auth::user();

        $stmt = $pdo->prepare(
            "SELECT k.*, ay.code AS ay_code, ay.name AS ay_name,
                    s.nim, s.study_program_id, s.advisor_lecturer_id, s.current_semester, s.entry_year,
                    u.full_name AS student_name, u.email AS student_email,
                    sp.code AS prodi_code, sp.name AS prodi_name,
                    u_adv.full_name AS advisor_name,
                    u_val.full_name AS validator_name
             FROM krs k
             INNER JOIN academic_years ay ON ay.id = k.academic_year_id
             INNER JOIN students s ON s.id = k.student_id
             INNER JOIN users u ON u.id = s.user_id
             INNER JOIN study_programs sp ON sp.id = s.study_program_id
             LEFT JOIN lecturers l ON l.id = s.advisor_lecturer_id
             LEFT JOIN users u_adv ON u_adv.id = l.user_id
             LEFT JOIN users u_val ON u_val.id = k.validated_by
             WHERE k.id = :id LIMIT 1"
        );
        $stmt->execute([':id' => $krsId]);
        $krs = $stmt->fetch();
        if (!$krs) {
            return null;
        }

        if ($user['role_name'] === 'dosen' && (int) $krs['advisor_lecturer_id'] !== (int) ($user['lecturer_id'] ?? 0)) {
            return null;
        }
        if ($user['role_name'] === 'kaprodi' && !empty($user['head_study_program_id']) && (int) $krs['study_program_id'] !== (int) $user['head_study_program_id']) {
            return null;
        }

        return $krs;
    }
}
