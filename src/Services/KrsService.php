<?php

declare(strict_types=1);


/**
 * SIAKAD Digital — Politeknik LP3I Jakarta (Kampus Pengembangan)
 *
 * @author    Muhammad Ikhsan Habibie
 * @copyright Copyright (c) 2026 Muhammad Ikhsan Habibie. All Rights Reserved.
 * @license   Proprietary — Hak Cipta Dilindungi Undang-Undang.
 */
namespace App\Services;

use App\Core\Database;
use PDO;

class KrsService
{
    private AcademicGradeService $gradeService;

    public function __construct(?AcademicGradeService $gradeService = null)
    {
        $this->gradeService = $gradeService ?? new AcademicGradeService();
    }

    public function getOrCreateKrs(int $studentId, int $academicYearId): array
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare(
            'SELECT k.*, u.full_name AS validator_name
             FROM krs k
             LEFT JOIN users u ON u.id = k.validated_by
             WHERE k.student_id = :student_id AND k.academic_year_id = :academic_year_id
             LIMIT 1'
        );
        $stmt->execute([
            ':student_id' => $studentId,
            ':academic_year_id' => $academicYearId,
        ]);
        $krs = $stmt->fetch();

        if (!$krs) {
            $pdo->prepare(
                "INSERT INTO krs (student_id, academic_year_id, total_credits, status)
                 VALUES (:student_id, :academic_year_id, 0, 'draft')"
            )->execute([
                ':student_id' => $studentId,
                ':academic_year_id' => $academicYearId,
            ]);
            $stmt->execute([
                ':student_id' => $studentId,
                ':academic_year_id' => $academicYearId,
            ]);
            $krs = $stmt->fetch();
        }

        return $krs;
    }

    public function getKrsDetails(int $krsId): array
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare(
            "SELECT kd.id AS krs_detail_id, kd.krs_id, kd.class_schedule_id, kd.status,
                    cs.class_name, cs.day_of_week, cs.start_time, cs.end_time, cs.quota, cs.elearning_open_anytime,
                    c.id AS course_id, c.code AS course_code, c.name AS course_name, c.credits, c.semester_recommended, c.course_type,
                    u_lec.full_name AS lecturer_name,
                    r.code AS room_code, r.name AS room_name
             FROM krs_details kd
             INNER JOIN class_schedules cs ON cs.id = kd.class_schedule_id
             INNER JOIN courses c ON c.id = cs.course_id
             INNER JOIN lecturers l ON l.id = cs.lecturer_id
             INNER JOIN users u_lec ON u_lec.id = l.user_id
             INNER JOIN rooms r ON r.id = cs.room_id
             WHERE kd.krs_id = :krs_id AND kd.status = 'active'
             ORDER BY FIELD(cs.day_of_week,'Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'), cs.start_time ASC"
        );
        $stmt->execute([':krs_id' => $krsId]);
        return $stmt->fetchAll();
    }

    public function getPassedCourseIds(int $studentId): array
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare(
            "SELECT DISTINCT cs.course_id
             FROM krs k
             INNER JOIN krs_details kd ON kd.krs_id = k.id AND kd.status = 'active'
             INNER JOIN class_schedules cs ON cs.id = kd.class_schedule_id
             INNER JOIN grades g ON g.krs_detail_id = kd.id
             WHERE k.student_id = :student_id
               AND k.status = 'approved'
               AND g.grade_point >= 1.00"
        );
        $stmt->execute([':student_id' => $studentId]);
        return array_map('intval', $stmt->fetchAll(PDO::FETCH_COLUMN));
    }

    public function isKrsWindowOpen(array $academicYear): bool
    {
        $today = date('Y-m-d');
        return $today >= $academicYear['krs_start_date'] && $today <= $academicYear['krs_end_date'];
    }

    public function getAvailableSchedules(int $studentId, int $academicYearId, int $studentProdiId): array
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare(
            "SELECT cs.*,
                    c.code AS course_code, c.name AS course_name, c.credits, c.semester_recommended,
                    c.course_type, c.study_program_id, c.prerequisite_course_id,
                    prereq.code AS prereq_code, prereq.name AS prereq_name,
                    sp.code AS prodi_code, sp.name AS prodi_name,
                    u_lec.full_name AS lecturer_name,
                    r.code AS room_code, r.name AS room_name,
                    (SELECT COUNT(*)
                     FROM krs_details kd2
                     INNER JOIN krs k2 ON k2.id = kd2.krs_id
                     WHERE kd2.class_schedule_id = cs.id
                       AND kd2.status = 'active'
                       AND k2.status <> 'rejected') AS enrolled_count
             FROM class_schedules cs
             INNER JOIN courses c ON c.id = cs.course_id
             INNER JOIN study_programs sp ON sp.id = c.study_program_id
             INNER JOIN lecturers l ON l.id = cs.lecturer_id
             INNER JOIN users u_lec ON u_lec.id = l.user_id
             INNER JOIN rooms r ON r.id = cs.room_id
             LEFT JOIN courses prereq ON prereq.id = c.prerequisite_course_id
             WHERE cs.academic_year_id = :academic_year_id
               AND c.is_active = 1
             ORDER BY (c.study_program_id = :student_prodi) DESC, c.semester_recommended ASC, c.code ASC, cs.class_name ASC"
        );
        $stmt->execute([
            ':academic_year_id' => $academicYearId,
            ':student_prodi' => $studentProdiId,
        ]);
        $schedules = $stmt->fetchAll();

        $passedCourseIds = $this->getPassedCourseIds($studentId);
        $krs = $this->getOrCreateKrs($studentId, $academicYearId);
        $currentDetails = $this->getKrsDetails((int) $krs['id']);

        $selectedScheduleIds = array_column($currentDetails, 'class_schedule_id');
        $selectedCourseIds = array_column($currentDetails, 'course_id');

        foreach ($schedules as &$sch) {
            $sch['in_krs'] = in_array((int) $sch['id'], array_map('intval', $selectedScheduleIds), true);
            $sch['course_taken'] = in_array((int) $sch['course_id'], array_map('intval', $selectedCourseIds), true);
            $prereqId = $sch['prerequisite_course_id'] ? (int) $sch['prerequisite_course_id'] : null;
            $sch['prereq_met'] = $prereqId === null || in_array($prereqId, $passedCourseIds, true);
            $sch['is_full'] = (int) $sch['enrolled_count'] >= (int) $sch['quota'];

            $conflictWith = null;
            foreach ($currentDetails as $cd) {
                if (
                    $cd['day_of_week'] === $sch['day_of_week']
                    && $cd['start_time'] < $sch['end_time']
                    && $cd['end_time'] > $sch['start_time']
                ) {
                    $conflictWith = $cd['course_code'] . ' (' . $cd['course_name'] . ')';
                    break;
                }
            }
            $sch['conflict_with'] = $conflictWith;
        }
        unset($sch);

        return $schedules;
    }

    public function addCourseToKrs(int $studentId, int $academicYearId, int $scheduleId, bool $bypassWindow = false): array
    {
        return Database::transaction(function (PDO $pdo) use ($studentId, $academicYearId, $scheduleId, $bypassWindow): array {
            $stmtAy = $pdo->prepare('SELECT * FROM academic_years WHERE id = :id LIMIT 1');
            $stmtAy->execute([':id' => $academicYearId]);
            $ay = $stmtAy->fetch();
            if (!$ay || (int) $ay['is_active'] !== 1) {
                return ['ok' => false, 'message' => 'Pendaftaran kelas hanya dapat dilakukan pada periode batch yang sedang aktif.'];
            }
            if (!$bypassWindow && !$this->isKrsWindowOpen($ay)) {
                return ['ok' => false, 'message' => 'Periode pendaftaran kelas untuk batch ini sudah ditutup.'];
            }

            $krs = $this->getOrCreateKrs($studentId, $academicYearId);
            $stmtKrsLock = $pdo->prepare('SELECT * FROM krs WHERE id = :id FOR UPDATE');
            $stmtKrsLock->execute([':id' => $krs['id']]);
            $krsLocked = $stmtKrsLock->fetch();

            if (!in_array($krsLocked['status'], ['draft', 'revision'], true)) {
                return ['ok' => false, 'message' => 'Pendaftaran kelas berstatus "' . $krsLocked['status'] . '" tidak dapat diubah.'];
            }

            $stmtSch = $pdo->prepare(
                "SELECT cs.*, c.code AS course_code, c.name AS course_name, c.credits, c.prerequisite_course_id,
                        prereq.code AS prereq_code, prereq.name AS prereq_name
                 FROM class_schedules cs
                 INNER JOIN courses c ON c.id = cs.course_id
                 LEFT JOIN courses prereq ON prereq.id = c.prerequisite_course_id
                 WHERE cs.id = :id AND cs.academic_year_id = :ay_id
                 FOR UPDATE"
            );
            $stmtSch->execute([':id' => $scheduleId, ':ay_id' => $academicYearId]);
            $schedule = $stmtSch->fetch();
            if (!$schedule) {
                return ['ok' => false, 'message' => 'Jadwal kelas tidak ditemukan pada periode batch aktif.'];
            }

            // Cek prasyarat modul kursus
            if (!empty($schedule['prerequisite_course_id'])) {
                $passedIds = $this->getPassedCourseIds($studentId);
                if (!in_array((int) $schedule['prerequisite_course_id'], $passedIds, true)) {
                    return [
                        'ok' => false,
                        'message' => "Prasyarat modul kursus belum terpenuhi: {$schedule['prereq_code']} - {$schedule['prereq_name']}.",
                    ];
                }
            }

            // Cek kuota kelas
            $stmtCount = $pdo->prepare(
                "SELECT COUNT(*) FROM krs_details kd
                 INNER JOIN krs k ON k.id = kd.krs_id
                 WHERE kd.class_schedule_id = :sch_id
                   AND kd.status = 'active'
                   AND k.status <> 'rejected'"
            );
            $stmtCount->execute([':sch_id' => $scheduleId]);
            $enrolled = (int) $stmtCount->fetchColumn();
            if ($enrolled >= (int) $schedule['quota']) {
                return ['ok' => false, 'message' => "Kuota kelas {$schedule['course_code']} ({$schedule['class_name']}) sudah penuh."];
            }

            // Cek duplikasi modul kursus dan bentrok jadwal dengan kelas saat ini
            $existingDetails = $this->getKrsDetails((int) $krsLocked['id']);
            foreach ($existingDetails as $detail) {
                if ((int) $detail['course_id'] === (int) $schedule['course_id']) {
                    return ['ok' => false, 'message' => "Modul kursus {$schedule['course_code']} sudah ada di rencana belajar Anda."];
                }
                if (
                    $detail['day_of_week'] === $schedule['day_of_week']
                    && $detail['start_time'] < $schedule['end_time']
                    && $detail['end_time'] > $schedule['start_time']
                ) {
                    return [
                        'ok' => false,
                        'message' => sprintf(
                            'Jadwal bentrok pada hari %s dengan %s (%s).',
                            $schedule['day_of_week'],
                            $detail['course_code'],
                            $detail['course_name']
                        ),
                    ];
                }
            }

            // Cek batas maksimal unit modul pada batch berjalan
            $prevIps = $this->gradeService->getPreviousIps($studentId, $academicYearId);
            $maxCredits = $this->gradeService->maxCreditsFromIps($prevIps);
            $newTotalCredits = (int) $krsLocked['total_credits'] + (int) $schedule['credits'];
            if ($newTotalCredits > $maxCredits) {
                return [
                    'ok' => false,
                    'message' => "Total unit modul ($newTotalCredits) melebihi batas maksimal ($maxCredits Unit) pada batch ini.",
                ];
            }

            $pdo->prepare(
                "INSERT INTO krs_details (krs_id, class_schedule_id, status)
                 VALUES (:krs_id, :schedule_id, 'active')
                 ON DUPLICATE KEY UPDATE status = 'active'"
            )->execute([
                ':krs_id' => $krsLocked['id'],
                ':schedule_id' => $scheduleId,
            ]);

            $this->recalculateTotalCredits($pdo, (int) $krsLocked['id']);

            return [
                'ok' => true,
                'message' => "{$schedule['course_code']} - {$schedule['course_name']} ({$schedule['credits']} Unit) berhasil ditambahkan ke rencana belajar.",
            ];
        });
    }

    public function removeCourseFromKrs(int $studentId, int $krsDetailId): array
    {
        return Database::transaction(function (PDO $pdo) use ($studentId, $krsDetailId): array {
            $stmt = $pdo->prepare(
                "SELECT kd.id, kd.krs_id, k.status, k.student_id, c.code AS course_code, c.name AS course_name
                 FROM krs_details kd
                 INNER JOIN krs k ON k.id = kd.krs_id
                 INNER JOIN class_schedules cs ON cs.id = kd.class_schedule_id
                 INNER JOIN courses c ON c.id = cs.course_id
                 WHERE kd.id = :id AND k.student_id = :student_id
                 LIMIT 1"
            );
            $stmt->execute([':id' => $krsDetailId, ':student_id' => $studentId]);
            $row = $stmt->fetch();

            if (!$row) {
                return ['ok' => false, 'message' => 'Item rencana belajar tidak ditemukan.'];
            }
            if (!in_array($row['status'], ['draft', 'revision'], true)) {
                return ['ok' => false, 'message' => 'Pendaftaran kelas yang sudah diajukan/disetujui tidak dapat diubah.'];
            }

            $pdo->prepare('DELETE FROM krs_details WHERE id = :id')->execute([':id' => $krsDetailId]);
            $this->recalculateTotalCredits($pdo, (int) $row['krs_id']);

            return ['ok' => true, 'message' => "Modul kursus {$row['course_code']} dihapus dari rencana belajar."];
        });
    }

    public function submitKrs(int $studentId, int $krsId): array
    {
        return Database::transaction(function (PDO $pdo) use ($studentId, $krsId): array {
            $stmt = $pdo->prepare('SELECT * FROM krs WHERE id = :id AND student_id = :student_id FOR UPDATE');
            $stmt->execute([':id' => $krsId, ':student_id' => $studentId]);
            $krs = $stmt->fetch();

            if (!$krs) {
                return ['ok' => false, 'message' => 'Data pendaftaran kelas tidak ditemukan.'];
            }
            if (!in_array($krs['status'], ['draft', 'revision'], true)) {
                return ['ok' => false, 'message' => 'Hanya rencana belajar berstatus Draft atau Revisi yang dapat diajukan.'];
            }

            $total = $this->recalculateTotalCredits($pdo, $krsId);
            if ($total <= 0) {
                return ['ok' => false, 'message' => 'Pilih minimal 1 modul kursus sebelum mengajukan pendaftaran kelas.'];
            }

            $pdo->prepare(
                "UPDATE krs SET status = 'submitted', submitted_at = NOW() WHERE id = :id"
            )->execute([':id' => $krsId]);

            return ['ok' => true, 'message' => 'Rencana belajar berhasil diajukan untuk diverifikasi oleh Mentor / Pengelola Akademi.'];
        });
    }

    public function validateKrs(int $krsId, string $decision, string $notes, int $validatorUserId): array
    {
        if (!in_array($decision, ['approved', 'revision', 'rejected'], true)) {
            return ['ok' => false, 'message' => 'Keputusan verifikasi tidak valid.'];
        }

        return Database::transaction(function (PDO $pdo) use ($krsId, $decision, $notes, $validatorUserId): array {
            $stmt = $pdo->prepare('SELECT * FROM krs WHERE id = :id FOR UPDATE');
            $stmt->execute([':id' => $krsId]);
            $krs = $stmt->fetch();

            if (!$krs) {
                return ['ok' => false, 'message' => 'Dokumen pendaftaran kelas tidak ditemukan.'];
            }
            if (!in_array($krs['status'], ['submitted', 'revision', 'approved', 'rejected'], true)) {
                return ['ok' => false, 'message' => 'Pendaftaran kelas masih berstatus draft dan belum diajukan peserta.'];
            }

            $pdo->prepare(
                'UPDATE krs
                 SET status = :status,
                     validated_by = :validated_by,
                     validated_at = NOW(),
                     validation_notes = :notes
                 WHERE id = :id'
            )->execute([
                ':status' => $decision,
                ':validated_by' => $validatorUserId,
                ':notes' => trim($notes) !== '' ? trim($notes) : null,
                ':id' => $krsId,
            ]);

            $label = match ($decision) {
                'approved' => 'disetujui',
                'revision' => 'dikembalikan untuk revisi',
                'rejected' => 'ditolak',
            };

            return ['ok' => true, 'message' => "Pendaftaran kelas peserta berhasil $label."];
        });
    }

    private function recalculateTotalCredits(PDO $pdo, int $krsId): int
    {
        $stmt = $pdo->prepare(
            "SELECT COALESCE(SUM(c.credits), 0)
             FROM krs_details kd
             INNER JOIN class_schedules cs ON cs.id = kd.class_schedule_id
             INNER JOIN courses c ON c.id = cs.course_id
             WHERE kd.krs_id = :krs_id AND kd.status = 'active'"
        );
        $stmt->execute([':krs_id' => $krsId]);
        $total = (int) $stmt->fetchColumn();

        $pdo->prepare('UPDATE krs SET total_credits = :total WHERE id = :id')
            ->execute([':total' => $total, ':id' => $krsId]);

        return $total;
    }
}
