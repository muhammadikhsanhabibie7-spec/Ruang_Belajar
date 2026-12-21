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
use App\Core\ExcelExporter;
use App\Core\Flash;
use App\Core\View;
use PDO;

class AttendanceController
{
    public function index(): string
    {
        $user = Auth::user();
        if ($user['role_name'] === 'mahasiswa') {
            return $this->studentView((int) $user['student_id']);
        }

        $pdo = Database::getConnection();
        $activeYearId = (int) $pdo->query('SELECT id FROM academic_years WHERE is_active = 1 LIMIT 1')->fetchColumn();
        $yearFilter = isset($_GET['academic_year_id']) ? (int) $_GET['academic_year_id'] : $activeYearId;

        $sql = "SELECT cs.*, ay.name AS ay_name, c.code AS course_code, c.name AS course_name, c.credits,
                       sp.code AS prodi_code, r.code AS room_code, u_lec.full_name AS lecturer_name,
                       (SELECT COUNT(*) FROM krs_details kd
                        INNER JOIN krs k ON k.id = kd.krs_id
                        WHERE kd.class_schedule_id = cs.id AND kd.status = 'active' AND k.status = 'approved') AS student_count,
                       (SELECT COALESCE(MAX(a.meeting_number), 0)
                        FROM attendance a
                        INNER JOIN krs_details kd ON kd.id = a.krs_detail_id
                        WHERE kd.class_schedule_id = cs.id) AS last_meeting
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

        $sql .= " ORDER BY FIELD(cs.day_of_week,'Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'), cs.start_time ASC";
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);

        $years = $pdo->query('SELECT id, code, name, is_active FROM academic_years ORDER BY start_date DESC')->fetchAll();

        return View::render('attendance/index', [
            'title' => 'Input & Monitoring Kehadiran',
            'schedules' => $stmt->fetchAll(),
            'years' => $years,
            'yearFilter' => $yearFilter,
        ]);
    }

    public function manage(string $scheduleId): string
    {
        $schedule = $this->findAuthorizedSchedule((int) $scheduleId);
        if (!$schedule) {
            Flash::set('danger', 'Kelas perkuliahan tidak ditemukan atau tidak berada dalam pengampuan Anda.');
            redirect('/attendance');
        }

        $meeting = max(1, min(16, (int) ($_GET['meeting'] ?? 1)));
        $pdo = Database::getConnection();

        $stmtStudents = $pdo->prepare(
            "SELECT kd.id AS krs_detail_id, s.nim, u.full_name, sp.code AS prodi_code,
                    a.status AS att_status, a.notes AS att_notes, a.meeting_date, a.topic
             FROM krs_details kd
             INNER JOIN krs k ON k.id = kd.krs_id
             INNER JOIN students s ON s.id = k.student_id
             INNER JOIN users u ON u.id = s.user_id
             INNER JOIN study_programs sp ON sp.id = s.study_program_id
             LEFT JOIN attendance a ON a.krs_detail_id = kd.id AND a.meeting_number = :meeting
             WHERE kd.class_schedule_id = :sch_id
               AND kd.status = 'active'
               AND k.status = 'approved'
             ORDER BY s.nim ASC"
        );
        $stmtStudents->execute([':meeting' => $meeting, ':sch_id' => (int) $scheduleId]);
        $students = $stmtStudents->fetchAll();

        $meetingDate = date('Y-m-d');
        $topic = '';
        foreach ($students as $st) {
            if (!empty($st['meeting_date'])) {
                $meetingDate = $st['meeting_date'];
            }
            if (!empty($st['topic'])) {
                $topic = $st['topic'];
            }
        }

        $stmtRecorded = $pdo->prepare(
            "SELECT DISTINCT a.meeting_number, a.meeting_date, a.topic
             FROM attendance a
             INNER JOIN krs_details kd ON kd.id = a.krs_detail_id
             WHERE kd.class_schedule_id = :sch_id
             ORDER BY a.meeting_number ASC"
        );
        $stmtRecorded->execute([':sch_id' => (int) $scheduleId]);

        return View::render('attendance/form', [
            'title' => "Presensi Pertemuan $meeting - {$schedule['course_code']}",
            'schedule' => $schedule,
            'students' => $students,
            'meeting' => $meeting,
            'meetingDate' => $meetingDate,
            'topic' => $topic,
            'recordedMeetings' => $stmtRecorded->fetchAll(),
        ]);
    }

    public function store(string $scheduleId): void
    {
        $schedule = $this->findAuthorizedSchedule((int) $scheduleId);
        if (!$schedule) {
            Flash::set('danger', 'Anda tidak berwenang mencatat presensi kelas ini.');
            redirect('/attendance');
        }

        $meeting = max(1, min(16, (int) ($_POST['meeting_number'] ?? 1)));
        $meetingDate = trim((string) ($_POST['meeting_date'] ?? date('Y-m-d')));
        $topic = trim((string) ($_POST['topic'] ?? ''));
        $statuses = $_POST['status'] ?? [];
        $notes = $_POST['notes'] ?? [];
        $user = Auth::user();

        if (empty($statuses) || !is_array($statuses)) {
            Flash::set('warning', 'Tidak ada peserta kelas untuk disimpan presensinya.');
            redirect("/attendance/class/$scheduleId?meeting=$meeting");
        }

        $allowed = ['present', 'excused', 'sick', 'absent'];

        Database::transaction(function (PDO $pdo) use ($scheduleId, $meeting, $meetingDate, $topic, $statuses, $notes, $user, $allowed): void {
            $stmtCheck = $pdo->prepare(
                "SELECT kd.id, k.student_id FROM krs_details kd
                 INNER JOIN krs k ON k.id = kd.krs_id
                 WHERE kd.id = :id AND kd.class_schedule_id = :sch_id AND kd.status = 'active' AND k.status = 'approved'
                 LIMIT 1"
            );

            $stmtPrev = $pdo->prepare(
                'SELECT status FROM attendance WHERE krs_detail_id = :kd_id AND meeting_number = :meeting LIMIT 1'
            );

            $stmtDeductSession = $pdo->prepare(
                "UPDATE student_subscriptions
                 SET remaining_sessions = GREATEST(0, remaining_sessions - 1)
                 WHERE student_id = :sid AND status = 'active' AND remaining_sessions > 0
                 ORDER BY id DESC LIMIT 1"
            );

            $stmtUpsert = $pdo->prepare(
                'INSERT INTO attendance (krs_detail_id, meeting_number, meeting_date, topic, status, notes, recorded_by)
                 VALUES (:kd_id, :meeting, :mdate, :topic, :status, :notes, :uid)
                 ON DUPLICATE KEY UPDATE
                   meeting_date = VALUES(meeting_date),
                   topic = VALUES(topic),
                   status = VALUES(status),
                   notes = VALUES(notes),
                   recorded_by = VALUES(recorded_by)'
            );

            foreach ($statuses as $kdId => $status) {
                $detailId = (int) $kdId;
                $stmtCheck->execute([':id' => $detailId, ':sch_id' => (int) $scheduleId]);
                $kdRow = $stmtCheck->fetch();
                if (!$kdRow) {
                    continue;
                }
                $cleanStatus = in_array($status, $allowed, true) ? $status : 'present';
                $note = trim((string) ($notes[$kdId] ?? '')) ?: null;

                $stmtPrev->execute([':kd_id' => $detailId, ':meeting' => $meeting]);
                $prevStatus = $stmtPrev->fetchColumn();

                $stmtUpsert->execute([
                    ':kd_id' => $detailId,
                    ':meeting' => $meeting,
                    ':mdate' => $meetingDate,
                    ':topic' => $topic !== '' ? $topic : null,
                    ':status' => $cleanStatus,
                    ':notes' => $note,
                    ':uid' => (int) $user['id'],
                ]);

                // Potong saldo sesi langganan otomatis (-1) saat baru dicatat hadir (anti double-deduct!)
                if ($cleanStatus === 'present' && $prevStatus !== 'present') {
                    $stmtDeductSession->execute([':sid' => (int) $kdRow['student_id']]);
                }
            }
        });

        Flash::set('success', "Presensi Pertemuan ke-$meeting untuk {$schedule['course_code']} berhasil disimpan.");
        redirect("/attendance/class/$scheduleId?meeting=$meeting");
    }

    public function recap(string $scheduleId): string
    {
        $schedule = $this->findAuthorizedSchedule((int) $scheduleId, true);
        if (!$schedule) {
            Flash::set('danger', 'Kelas tidak ditemukan.');
            redirect('/attendance');
        }

        $recapData = $this->buildClassRecap((int) $scheduleId);

        return View::render('attendance/recap', [
            'title' => "Rekap Kehadiran - {$schedule['course_code']}",
            'schedule' => $schedule,
            'recap' => $recapData,
        ]);
    }

    public function exportExcel(string $scheduleId): void
    {
        $schedule = $this->findAuthorizedSchedule((int) $scheduleId, true);
        if (!$schedule) {
            Flash::set('danger', 'Kelas tidak ditemukan.');
            redirect('/attendance');
        }

        $recap = $this->buildClassRecap((int) $scheduleId);
        $rows = [];
        $no = 1;
        foreach ($recap['students'] as $st) {
            $rows[] = [
                $no++,
                $st['nim'],
                $st['full_name'],
                $st['counts']['present'],
                $st['counts']['excused'],
                $st['counts']['sick'],
                $st['counts']['absent'],
                $st['total_meetings'],
                $st['percentage'] . '%',
                $st['eligible_uas'] ? 'Memenuhi Syarat (>=75%)' : 'Peringatan (<75%)',
            ];
        }

        ExcelExporter::download(
            "Rekap_Kehadiran_{$schedule['course_code']}_{$schedule['class_name']}.xlsx",
            'Rekap Kehadiran',
            ['No', 'NIM', 'Nama Mahasiswa', 'Hadir', 'Izin', 'Sakit', 'Alpa', 'Total Pertemuan', 'Persentase', 'Status UAS'],
            $rows,
            [
                "REKAP KEHADIRAN MAHASISWA - {$schedule['course_code']} {$schedule['course_name']} (Kelas {$schedule['class_name']})",
                "Dosen Pengampu: {$schedule['lecturer_name']} | Tahun Akademik: {$schedule['ay_name']}",
            ]
        );
    }

    private function buildClassRecap(int $scheduleId): array
    {
        $pdo = Database::getConnection();
        $stmtStu = $pdo->prepare(
            "SELECT kd.id AS krs_detail_id, s.nim, u.full_name
             FROM krs_details kd
             INNER JOIN krs k ON k.id = kd.krs_id
             INNER JOIN students s ON s.id = k.student_id
             INNER JOIN users u ON u.id = s.user_id
             WHERE kd.class_schedule_id = :sch_id AND kd.status = 'active' AND k.status = 'approved'
             ORDER BY s.nim ASC"
        );
        $stmtStu->execute([':sch_id' => $scheduleId]);
        $students = $stmtStu->fetchAll();

        $stmtAtt = $pdo->prepare(
            "SELECT a.krs_detail_id, a.meeting_number, a.status
             FROM attendance a
             INNER JOIN krs_details kd ON kd.id = a.krs_detail_id
             WHERE kd.class_schedule_id = :sch_id
             ORDER BY a.meeting_number ASC"
        );
        $stmtAtt->execute([':sch_id' => $scheduleId]);
        $attRows = $stmtAtt->fetchAll();

        $meetings = [];
        $matrix = [];
        foreach ($attRows as $r) {
            $m = (int) $r['meeting_number'];
            $meetings[$m] = $m;
            $matrix[(int) $r['krs_detail_id']][$m] = $r['status'];
        }
        ksort($meetings);

        foreach ($students as &$st) {
            $kdId = (int) $st['krs_detail_id'];
            $counts = ['present' => 0, 'excused' => 0, 'sick' => 0, 'absent' => 0];
            $total = 0;
            foreach ($meetings as $m) {
                $status = $matrix[$kdId][$m] ?? null;
                if ($status !== null && isset($counts[$status])) {
                    $counts[$status]++;
                    $total++;
                }
            }
            $attended = $counts['present'] + $counts['excused'] + $counts['sick'];
            $pct = $total > 0 ? round(($attended / $total) * 100, 1) : 100.0;

            $st['meetings'] = $matrix[$kdId] ?? [];
            $st['counts'] = $counts;
            $st['total_meetings'] = $total;
            $st['percentage'] = $pct;
            $st['eligible_uas'] = $total === 0 || $pct >= 75.0;
        }
        unset($st);

        return ['meetings' => array_values($meetings), 'students' => $students];
    }

    private function studentView(int $studentId): string
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare(
            "SELECT kd.id AS krs_detail_id, ay.name AS ay_name, c.code AS course_code, c.name AS course_name,
                    cs.class_name, u_lec.full_name AS lecturer_name,
                    a.meeting_number, a.meeting_date, a.topic, a.status, a.notes
             FROM krs k
             INNER JOIN academic_years ay ON ay.id = k.academic_year_id
             INNER JOIN krs_details kd ON kd.krs_id = k.id AND kd.status = 'active'
             INNER JOIN class_schedules cs ON cs.id = kd.class_schedule_id
             INNER JOIN courses c ON c.id = cs.course_id
             INNER JOIN lecturers l ON l.id = cs.lecturer_id
             INNER JOIN users u_lec ON u_lec.id = l.user_id
             LEFT JOIN attendance a ON a.krs_detail_id = kd.id
             WHERE k.student_id = :sid AND ay.is_active = 1 AND k.status = 'approved'
             ORDER BY c.code ASC, a.meeting_number ASC"
        );
        $stmt->execute([':sid' => $studentId]);
        $rows = $stmt->fetchAll();

        $courses = [];
        foreach ($rows as $row) {
            $kdId = (int) $row['krs_detail_id'];
            if (!isset($courses[$kdId])) {
                $courses[$kdId] = [
                    'course_code' => $row['course_code'],
                    'course_name' => $row['course_name'],
                    'class_name' => $row['class_name'],
                    'lecturer_name' => $row['lecturer_name'],
                    'ay_name' => $row['ay_name'],
                    'records' => [],
                    'counts' => ['present' => 0, 'excused' => 0, 'sick' => 0, 'absent' => 0],
                ];
            }
            if ($row['meeting_number'] !== null) {
                $courses[$kdId]['records'][] = $row;
                $courses[$kdId]['counts'][$row['status']]++;
            }
        }

        foreach ($courses as &$course) {
            $tot = count($course['records']);
            $att = $course['counts']['present'] + $course['counts']['excused'] + $course['counts']['sick'];
            $course['total'] = $tot;
            $course['percentage'] = $tot > 0 ? round(($att / $tot) * 100, 1) : 100.0;
        }
        unset($course);

        return View::render('attendance/student', [
            'title' => 'Monitoring Kehadiran Saya',
            'courses' => array_values($courses),
        ]);
    }

    private function findAuthorizedSchedule(int $scheduleId, bool $allowKaprodiRead = false): ?array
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
