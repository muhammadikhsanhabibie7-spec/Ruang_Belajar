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

class DashboardService
{
    private AcademicGradeService $gradeService;

    public function __construct(?AcademicGradeService $gradeService = null)
    {
        $this->gradeService = $gradeService ?? new AcademicGradeService();
    }

    public function getActiveAcademicYear(): ?array
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->query('SELECT * FROM academic_years WHERE is_active = 1 ORDER BY id DESC LIMIT 1');
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function getDashboardData(array $user): array
    {
        $role = $user['role_name'];
        $activeYear = $this->getActiveAcademicYear();
        $activeYearId = $activeYear ? (int) $activeYear['id'] : 0;

        return match ($role) {
            'admin_akademik' => $this->adminDashboard($activeYear, $activeYearId),
            'kaprodi' => $this->kaprodiDashboard($user, $activeYear, $activeYearId),
            'dosen' => $this->dosenDashboard($user, $activeYear, $activeYearId),
            'mahasiswa' => $this->mahasiswaDashboard($user, $activeYear, $activeYearId),
            default => ['activeYear' => $activeYear],
        };
    }

    private function adminDashboard(?array $activeYear, int $activeYearId): array
    {
        $pdo = Database::getConnection();

        $counts = [
            'students_active' => (int) $pdo->query("SELECT COUNT(*) FROM students WHERE status = 'aktif'")->fetchColumn(),
            'lecturers_active' => (int) $pdo->query("SELECT COUNT(*) FROM lecturers WHERE status = 'aktif'")->fetchColumn(),
            'study_programs' => (int) $pdo->query('SELECT COUNT(*) FROM study_programs')->fetchColumn(),
            'courses_active' => (int) $pdo->query('SELECT COUNT(*) FROM courses WHERE is_active = 1')->fetchColumn(),
            'rooms_active' => (int) $pdo->query('SELECT COUNT(*) FROM rooms WHERE is_active = 1')->fetchColumn(),
            'schedules_active' => $activeYearId
                ? (int) $pdo->query("SELECT COUNT(*) FROM class_schedules WHERE academic_year_id = $activeYearId")->fetchColumn()
                : 0,
            'subscriptions_active' => (int) $pdo->query("SELECT COUNT(*) FROM student_subscriptions WHERE status = 'active'")->fetchColumn(),
            'trials_pending' => (int) $pdo->query("SELECT COUNT(*) FROM trial_bookings WHERE status = 'pending'")->fetchColumn(),
            'reschedules_pending' => (int) $pdo->query("SELECT COUNT(*) FROM session_reschedules WHERE status = 'pending'")->fetchColumn(),
        ];

        $krsBreakdown = ['draft' => 0, 'submitted' => 0, 'approved' => 0, 'revision' => 0, 'rejected' => 0];
        if ($activeYearId) {
            $stmtKrs = $pdo->prepare('SELECT status, COUNT(*) AS total FROM krs WHERE academic_year_id = :ay GROUP BY status');
            $stmtKrs->execute([':ay' => $activeYearId]);
            foreach ($stmtKrs->fetchAll() as $row) {
                $krsBreakdown[$row['status']] = (int) $row['total'];
            }
        }

        $prodiStats = $pdo->query(
            "SELECT sp.code, sp.name, COUNT(s.id) AS student_count
             FROM study_programs sp
             LEFT JOIN students s ON s.study_program_id = sp.id AND s.status = 'aktif'
             GROUP BY sp.id, sp.code, sp.name
             ORDER BY student_count DESC"
        )->fetchAll();

        $gradeDist = $pdo->query(
            "SELECT grade_letter, COUNT(*) AS total
             FROM grades
             GROUP BY grade_letter
             ORDER BY FIELD(grade_letter,'A','A-','B+','B','B-','C+','C','D','E')"
        )->fetchAll();

        $recentKrs = [];
        if ($activeYearId) {
            $stmtRecent = $pdo->prepare(
                "SELECT k.id, k.status, k.total_credits, k.submitted_at, k.validated_at,
                        s.nim, u.full_name AS student_name, sp.code AS prodi_code
                 FROM krs k
                 INNER JOIN students s ON s.id = k.student_id
                 INNER JOIN users u ON u.id = s.user_id
                 INNER JOIN study_programs sp ON sp.id = s.study_program_id
                 WHERE k.academic_year_id = :ay
                 ORDER BY k.updated_at DESC
                 LIMIT 6"
            );
            $stmtRecent->execute([':ay' => $activeYearId]);
            $recentKrs = $stmtRecent->fetchAll();
        }

        $tierFilter = strtoupper(trim((string) ($_GET['tier'] ?? '')));
        $subSql = "SELECT ss.id, ss.invoice_code, ss.selected_tier, ss.tier_code, ss.order_marker,
                          ss.learning_mode, ss.payment_method, ss.amount_paid,
                          ss.total_sessions, ss.remaining_sessions, ss.status, ss.started_at, ss.expires_at, ss.campus_origin,
                          u.full_name AS student_name, s.nim,
                          lp.name AS package_name, sp.code AS prodi_code, sp.name AS prodi_name,
                          uc.code AS upskilling_code, uc.title AS upskilling_title,
                          ua.short_name AS academy_short
                   FROM student_subscriptions ss
                   INNER JOIN students s ON s.id = ss.student_id
                   INNER JOIN users u ON u.id = ss.user_id
                   INNER JOIN learning_packages lp ON lp.id = ss.package_id
                   INNER JOIN study_programs sp ON sp.id = ss.study_program_id
                   LEFT JOIN upskilling_courses uc ON uc.id = ss.upskilling_course_id
                   LEFT JOIN upskilling_academies ua ON ua.id = uc.academy_id
                   WHERE 1=1";
        $subParams = [];
        if (in_array($tierFilter, ['T1-SP', 'T2-STD', 'T3-MNT'], true)) {
            $subSql .= ' AND ss.tier_code = :tc';
            $subParams[':tc'] = $tierFilter;
        }
        $subSql .= ' ORDER BY ss.created_at DESC, ss.id DESC LIMIT 25';
        $stSubAdm = $pdo->prepare($subSql);
        $stSubAdm->execute($subParams);
        $recentSubscriptions = $stSubAdm->fetchAll();

        return [
            'activeYear' => $activeYear,
            'counts' => $counts,
            'krsBreakdown' => $krsBreakdown,
            'prodiStats' => $prodiStats,
            'gradeDist' => $gradeDist,
            'recentKrs' => $recentKrs,
            'recentSubscriptions' => $recentSubscriptions,
            'tierFilter' => $tierFilter,
        ];
    }

    private function kaprodiDashboard(array $user, ?array $activeYear, int $activeYearId): array
    {
        $pdo = Database::getConnection();
        $prodiId = (int) ($user['head_study_program_id'] ?? $user['lecturer_prodi_id'] ?? 1);

        $stmtProdi = $pdo->prepare('SELECT * FROM study_programs WHERE id = :id LIMIT 1');
        $stmtProdi->execute([':id' => $prodiId]);
        $prodi = $stmtProdi->fetch();

        $stmtStudents = $pdo->prepare("SELECT COUNT(*) FROM students WHERE study_program_id = :p AND status = 'aktif'");
        $stmtStudents->execute([':p' => $prodiId]);
        $studentCount = (int) $stmtStudents->fetchColumn();

        $stmtCourses = $pdo->prepare('SELECT COUNT(*) FROM courses WHERE study_program_id = :p AND is_active = 1');
        $stmtCourses->execute([':p' => $prodiId]);
        $courseCount = (int) $stmtCourses->fetchColumn();

        $stmtLecturers = $pdo->prepare("SELECT COUNT(*) FROM lecturers WHERE study_program_id = :p AND status = 'aktif'");
        $stmtLecturers->execute([':p' => $prodiId]);
        $lecturerCount = (int) $stmtLecturers->fetchColumn();

        $krsStats = ['draft' => 0, 'submitted' => 0, 'approved' => 0, 'revision' => 0, 'rejected' => 0];
        if ($activeYearId) {
            $stmtKrs = $pdo->prepare(
                "SELECT k.status, COUNT(*) AS total
                 FROM krs k
                 INNER JOIN students s ON s.id = k.student_id
                 WHERE k.academic_year_id = :ay AND s.study_program_id = :p
                 GROUP BY k.status"
            );
            $stmtKrs->execute([':ay' => $activeYearId, ':p' => $prodiId]);
            foreach ($stmtKrs->fetchAll() as $row) {
                $krsStats[$row['status']] = (int) $row['total'];
            }
        }

        $stmtGradeDist = $pdo->prepare(
            "SELECT g.grade_letter, COUNT(*) AS total
             FROM grades g
             INNER JOIN krs_details kd ON kd.id = g.krs_detail_id
             INNER JOIN class_schedules cs ON cs.id = kd.class_schedule_id
             INNER JOIN courses c ON c.id = cs.course_id
             WHERE c.study_program_id = :p
             GROUP BY g.grade_letter
             ORDER BY FIELD(g.grade_letter,'A','A-','B+','B','B-','C+','C','D','E')"
        );
        $stmtGradeDist->execute([':p' => $prodiId]);
        $gradeDist = $stmtGradeDist->fetchAll();

        $stmtLowAttendance = $pdo->prepare(
            "SELECT s.nim, u.full_name AS student_name, c.code AS course_code, c.name AS course_name,
                    COUNT(a.id) AS total_meetings,
                    SUM(CASE WHEN a.status IN ('present','excused','sick') THEN 1 ELSE 0 END) AS attended_meetings
             FROM attendance a
             INNER JOIN krs_details kd ON kd.id = a.krs_detail_id
             INNER JOIN krs k ON k.id = kd.krs_id
             INNER JOIN students s ON s.id = k.student_id
             INNER JOIN users u ON u.id = s.user_id
             INNER JOIN class_schedules cs ON cs.id = kd.class_schedule_id
             INNER JOIN courses c ON c.id = cs.course_id
             WHERE s.study_program_id = :p AND k.academic_year_id = :ay
             GROUP BY s.nim, u.full_name, c.code, c.name
             HAVING total_meetings > 0 AND (attended_meetings / total_meetings) * 100 < 75"
        );
        $stmtLowAttendance->execute([':p' => $prodiId, ':ay' => $activeYearId]);
        $lowAttendance = $stmtLowAttendance->fetchAll();

        return [
            'activeYear' => $activeYear,
            'prodi' => $prodi,
            'counts' => [
                'students' => $studentCount,
                'courses' => $courseCount,
                'lecturers' => $lecturerCount,
                'krs_pending' => $krsStats['submitted'],
            ],
            'krsBreakdown' => $krsStats,
            'gradeDist' => $gradeDist,
            'lowAttendance' => $lowAttendance,
        ];
    }

    private function dosenDashboard(array $user, ?array $activeYear, int $activeYearId): array
    {
        $pdo = Database::getConnection();
        $lecturerId = (int) ($user['lecturer_id'] ?? 0);

        $stmtClasses = $pdo->prepare(
            "SELECT cs.*, c.code AS course_code, c.name AS course_name, c.credits, r.code AS room_code,
                    (SELECT COUNT(*) FROM krs_details kd
                     INNER JOIN krs k ON k.id = kd.krs_id
                     WHERE kd.class_schedule_id = cs.id AND kd.status = 'active' AND k.status = 'approved') AS approved_students
             FROM class_schedules cs
             INNER JOIN courses c ON c.id = cs.course_id
             INNER JOIN rooms r ON r.id = cs.room_id
             WHERE cs.lecturer_id = :lec_id AND cs.academic_year_id = :ay
             ORDER BY FIELD(cs.day_of_week,'Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'), cs.start_time"
        );
        $stmtClasses->execute([':lec_id' => $lecturerId, ':ay' => $activeYearId]);
        $classes = $stmtClasses->fetchAll();

        $stmtAdvisees = $pdo->prepare("SELECT COUNT(*) FROM students WHERE advisor_lecturer_id = :lec_id AND status = 'aktif'");
        $stmtAdvisees->execute([':lec_id' => $lecturerId]);
        $adviseeCount = (int) $stmtAdvisees->fetchColumn();

        $stmtPendingKrs = $pdo->prepare(
            "SELECT k.id, k.total_credits, k.submitted_at, s.nim, u.full_name AS student_name, sp.code AS prodi_code
             FROM krs k
             INNER JOIN students s ON s.id = k.student_id
             INNER JOIN users u ON u.id = s.user_id
             INNER JOIN study_programs sp ON sp.id = s.study_program_id
             WHERE s.advisor_lecturer_id = :lec_id
               AND k.academic_year_id = :ay
               AND k.status = 'submitted'
             ORDER BY k.submitted_at ASC"
        );
        $stmtPendingKrs->execute([':lec_id' => $lecturerId, ':ay' => $activeYearId]);
        $pendingKrs = $stmtPendingKrs->fetchAll();

        return [
            'activeYear' => $activeYear,
            'classes' => $classes,
            'adviseeCount' => $adviseeCount,
            'pendingKrs' => $pendingKrs,
        ];
    }

    private function mahasiswaDashboard(array $user, ?array $activeYear, int $activeYearId): array
    {
        $pdo = Database::getConnection();
        $studentId = (int) ($user['student_id'] ?? 0);

        $transcript = $this->gradeService->getTranscriptData($studentId);
        $krsService = new KrsService($this->gradeService);
        $currentKrs = $activeYearId ? $krsService->getOrCreateKrs($studentId, $activeYearId) : null;
        $currentSchedules = $currentKrs ? $krsService->getKrsDetails((int) $currentKrs['id']) : [];

        $stmtAtt = $pdo->prepare(
            "SELECT COUNT(a.id) AS total_meetings,
                    SUM(CASE WHEN a.status IN ('present','excused','sick') THEN 1 ELSE 0 END) AS attended_meetings
             FROM attendance a
             INNER JOIN krs_details kd ON kd.id = a.krs_detail_id
             INNER JOIN krs k ON k.id = kd.krs_id
             WHERE k.student_id = :sid AND k.academic_year_id = :ay AND k.status = 'approved'"
        );
        $stmtAtt->execute([':sid' => $studentId, ':ay' => $activeYearId]);
        $att = $stmtAtt->fetch() ?: ['total_meetings' => 0, 'attended_meetings' => 0];
        $attPct = (int) $att['total_meetings'] > 0
            ? round(((int) $att['attended_meetings'] / (int) $att['total_meetings']) * 100, 1)
            : 100.0;

        $stmtAdvisor = $pdo->prepare(
            "SELECT u.full_name AS advisor_name, l.nidn AS advisor_nidn
             FROM students s
             LEFT JOIN lecturers l ON l.id = s.advisor_lecturer_id
             LEFT JOIN users u ON u.id = l.user_id
             WHERE s.id = :sid LIMIT 1"
        );
        $stmtAdvisor->execute([':sid' => $studentId]);
        $advisor = $stmtAdvisor->fetch();

        $stmtSub = $pdo->prepare(
            "SELECT ss.*, lp.name AS package_name, lp.tier AS package_tier, lp.sessions_per_week, lp.duration_months,
                    sp.degree_level, sp.name AS prodi_name, sp.code AS prodi_code,
                    uc.code AS upskilling_code, uc.title AS upskilling_title,
                    ua.name AS academy_name
             FROM student_subscriptions ss
             INNER JOIN learning_packages lp ON lp.id = ss.package_id
             INNER JOIN study_programs sp ON sp.id = ss.study_program_id
             LEFT JOIN upskilling_courses uc ON uc.id = ss.upskilling_course_id
             LEFT JOIN upskilling_academies ua ON ua.id = uc.academy_id
             WHERE ss.student_id = :sid
             ORDER BY ss.id DESC"
        );
        $stmtSub->execute([':sid' => $studentId]);
        $allSubscriptions = $stmtSub->fetchAll();
        $subscription = $allSubscriptions[0] ?? null;

        $gamification = (new GamificationService())->getStudentGamification($studentId, (float) ($transcript['ipk'] ?? 0));

        return [
            'activeYear' => $activeYear,
            'transcript' => $transcript,
            'currentKrs' => $currentKrs,
            'currentSchedules' => $currentSchedules,
            'attendancePercent' => $attPct,
            'totalMeetings' => (int) $att['total_meetings'],
            'advisor' => $advisor,
            'subscription' => $subscription,
            'subscriptions' => $allSubscriptions,
            'gamification' => $gamification,
        ];
    }
}
