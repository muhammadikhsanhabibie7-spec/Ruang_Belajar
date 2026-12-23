<?php

declare(strict_types=1);

/**
 * Ruang Belajar — Student Hub Controller:
 * - Reschedule Jadwal Privat & Saldo Sesi (/reschedule)
 * - Etalase Portofolio Proyek Mahasiswa (/portfolio)
 * - Sertifikat Penyelesaian PDF Otomatis (/certificates)
 * - Manajemen Booking Free Trial 1-on-1 (/trials)
 *
 * @author    Muhammad Ikhsan Habibie
 * @copyright Copyright (c) 2026 Muhammad Ikhsan Habibie. All Rights Reserved.
 */
namespace App\Controllers;

use App\Core\Auth;
use App\Core\Database;
use App\Core\Flash;
use App\Core\PdfExporter;
use App\Core\View;

class StudentHubController
{
    // =========================================================================
    // 1. RESCHEDULE JADWAL PRIVAT & SALDO SESI
    // =========================================================================
    public function rescheduleIndex(): string
    {
        $pdo = Database::getConnection();
        $user = Auth::user();
        $role = (string) $user['role_name'];
        $subscription = null;
        $enrolledClasses = [];

        if ($role === 'mahasiswa') {
            $sid = (int) ($user['student_id'] ?? 0);
            $stSub = $pdo->prepare(
                "SELECT ss.*, lp.name AS package_name, sp.degree_level, sp.name AS prodi_name
                 FROM student_subscriptions ss
                 INNER JOIN learning_packages lp ON lp.id = ss.package_id
                 INNER JOIN study_programs sp ON sp.id = ss.study_program_id
                 WHERE ss.student_id = :sid
                 ORDER BY ss.id DESC LIMIT 1"
            );
            $stSub->execute([':sid' => $sid]);
            $subscription = $stSub->fetch() ?: null;

            $stCls = $pdo->prepare(
                "SELECT cs.id, cs.day_of_week, cs.start_time, cs.end_time, cs.class_name,
                        c.code AS course_code, c.name AS course_name, u.full_name AS lecturer_name
                 FROM krs_details kd
                 INNER JOIN krs k ON k.id = kd.krs_id
                 INNER JOIN class_schedules cs ON cs.id = kd.class_schedule_id
                 INNER JOIN academic_years ay ON ay.id = cs.academic_year_id AND ay.is_active = 1
                 INNER JOIN courses c ON c.id = cs.course_id
                 INNER JOIN lecturers l ON l.id = cs.lecturer_id
                 INNER JOIN users u ON u.id = l.user_id
                 WHERE k.student_id = :sid AND kd.status = 'active' AND k.status <> 'rejected'
                 ORDER BY FIELD(cs.day_of_week,'Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'), cs.start_time"
            );
            $stCls->execute([':sid' => $sid]);
            $enrolledClasses = $stCls->fetchAll();

            $stReq = $pdo->prepare(
                "SELECT sr.*, c.code AS course_code, c.name AS course_name, cs.day_of_week, cs.start_time,
                        u_rev.full_name AS reviewer_name
                 FROM session_reschedules sr
                 INNER JOIN class_schedules cs ON cs.id = sr.class_schedule_id
                 INNER JOIN courses c ON c.id = cs.course_id
                 LEFT JOIN users u_rev ON u_rev.id = sr.reviewed_by
                 WHERE sr.student_id = :sid
                 ORDER BY sr.created_at DESC"
            );
            $stReq->execute([':sid' => $sid]);
            $requests = $stReq->fetchAll();
        } else {
            $sql = "SELECT sr.*, s.nim, u_stu.full_name AS student_name, sp.code AS prodi_code,
                           c.code AS course_code, c.name AS course_name, cs.day_of_week, cs.start_time,
                           u_rev.full_name AS reviewer_name
                    FROM session_reschedules sr
                    INNER JOIN students s ON s.id = sr.student_id
                    INNER JOIN users u_stu ON u_stu.id = s.user_id
                    INNER JOIN study_programs sp ON sp.id = s.study_program_id
                    INNER JOIN class_schedules cs ON cs.id = sr.class_schedule_id
                    INNER JOIN courses c ON c.id = cs.course_id
                    LEFT JOIN users u_rev ON u_rev.id = sr.reviewed_by
                    WHERE 1=1";
            $params = [];
            if ($role === 'dosen' && !empty($user['lecturer_id'])) {
                $sql .= ' AND cs.lecturer_id = :lid';
                $params[':lid'] = (int) $user['lecturer_id'];
            } elseif ($role === 'kaprodi' && !empty($user['head_study_program_id'])) {
                $sql .= ' AND s.study_program_id = :pid';
                $params[':pid'] = (int) $user['head_study_program_id'];
            }
            $sql .= " ORDER BY FIELD(sr.status,'pending','approved','rejected'), sr.created_at DESC";
            $stReq = $pdo->prepare($sql);
            $stReq->execute($params);
            $requests = $stReq->fetchAll();
        }

        return View::render('hub/reschedule', [
            'title' => 'Reschedule Jadwal Privat & Saldo Sesi',
            'subscription' => $subscription,
            'enrolledClasses' => $enrolledClasses,
            'requests' => $requests,
            'prefillScheduleId' => (int) ($_GET['schedule_id'] ?? 0),
            'prefillMeeting' => max(1, min(16, (int) ($_GET['meeting'] ?? 1))),
        ]);
    }

    public function rescheduleStore(): void
    {
        $user = Auth::user();
        $sid = (int) ($user['student_id'] ?? 0);
        $scheduleId = (int) ($_POST['class_schedule_id'] ?? 0);
        $meeting = max(1, min(16, (int) ($_POST['meeting_number'] ?? 1)));
        $origDate = trim((string) ($_POST['original_date'] ?? ''));
        $reqDate = trim((string) ($_POST['requested_date'] ?? ''));
        $reqTime = trim((string) ($_POST['requested_time'] ?? '19:00 WIB'));
        $reason = trim((string) ($_POST['reason'] ?? ''));

        if ($sid <= 0 || $scheduleId <= 0 || $origDate === '' || $reqDate === '' || strlen($reason) < 8) {
            Flash::set('danger', 'Mohon lengkapi kelas, tanggal awal, tanggal pengganti, dan alasan reschedule minimal 8 karakter.');
            redirect('/reschedule');
        }

        $pdo = Database::getConnection();
        $pdo->prepare(
            'INSERT INTO session_reschedules (student_id, class_schedule_id, meeting_number, original_date, requested_date, requested_time, reason, status)
             VALUES (:sid, :csid, :m, :odate, :rdate, :rtime, :reason, "pending")'
        )->execute([
            ':sid' => $sid,
            ':csid' => $scheduleId,
            ':m' => $meeting,
            ':odate' => $origDate,
            ':rdate' => $reqDate,
            ':rtime' => $reqTime,
            ':reason' => $reason,
        ]);

        Flash::set('success', 'Pengajuan reschedule jadwal berhasil dikirim! Mentor Anda akan segera meninjau dan mengonfirmasi jadwal pengganti.');
        redirect('/reschedule');
    }

    public function rescheduleProcess(string $id): void
    {
        $user = Auth::user();
        $reqId = (int) $id;
        $decision = ($_POST['decision'] ?? '') === 'approved' ? 'approved' : 'rejected';
        $notes = trim((string) ($_POST['review_notes'] ?? ''));

        $pdo = Database::getConnection();
        $pdo->prepare(
            'UPDATE session_reschedules
             SET status = :st, reviewed_by = :uid, review_notes = :notes, reviewed_at = NOW()
             WHERE id = :id'
        )->execute([
            ':st' => $decision,
            ':uid' => (int) $user['id'],
            ':notes' => $notes !== '' ? $notes : ($decision === 'approved' ? 'Jadwal pengganti disetujui oleh mentor.' : 'Mohon pilih alternatif jam lain.'),
            ':id' => $reqId,
        ]);

        Flash::set('success', 'Status pengajuan reschedule berhasil diperbarui menjadi ' . ($decision === 'approved' ? 'Disetujui' : 'Ditolak') . '.');
        redirect('/reschedule');
    }

    // =========================================================================
    // 2. ETALASE PORTOFOLIO PROYEK MAHASISWA
    // =========================================================================
    public function portfolioIndex(): string
    {
        $pdo = Database::getConnection();
        $user = Auth::user();
        $role = (string) $user['role_name'];

        $courses = [];
        if ($role === 'mahasiswa') {
            $stProdi = $pdo->prepare('SELECT study_program_id FROM students WHERE id = :sid LIMIT 1');
            $stProdi->execute([':sid' => (int) ($user['student_id'] ?? 0)]);
            $prodiId = (int) $stProdi->fetchColumn();
            $stC = $pdo->prepare('SELECT id, code, name FROM courses WHERE study_program_id = :pid AND is_active = 1 ORDER BY code ASC');
            $stC->execute([':pid' => $prodiId]);
            $courses = $stC->fetchAll();
        }

        $portfolios = $pdo->query(
            "SELECT p.*, s.nim, u.full_name AS student_name, sp.code AS prodi_code, sp.name AS prodi_name,
                    c.code AS course_code, c.name AS course_name, ue.full_name AS endorser_name
             FROM student_portfolios p
             INNER JOIN students s ON s.id = p.student_id
             INNER JOIN users u ON u.id = s.user_id
             INNER JOIN study_programs sp ON sp.id = s.study_program_id
             LEFT JOIN courses c ON c.id = p.course_id
             LEFT JOIN users ue ON ue.id = p.endorsed_by
             ORDER BY p.mentor_endorsed DESC, p.created_at DESC"
        )->fetchAll();

        return View::render('hub/portfolio', [
            'title' => 'Portofolio Proyek Akhir Peserta',
            'courses' => $courses,
            'portfolios' => $portfolios,
        ]);
    }

    public function portfolioStore(): void
    {
        $user = Auth::user();
        $sid = (int) ($user['student_id'] ?? 0);
        $title = trim((string) ($_POST['title'] ?? ''));
        $category = trim((string) ($_POST['category'] ?? 'Proyek Akhir UP SKILLING'));
        $courseId = (int) ($_POST['course_id'] ?? 0);
        $tech = trim((string) ($_POST['tech_stack'] ?? ''));
        $desc = trim((string) ($_POST['description'] ?? ''));
        $url = trim((string) ($_POST['project_url'] ?? ''));

        if ($sid <= 0 || strlen($title) < 4 || strlen($desc) < 10) {
            Flash::set('danger', 'Judul proyek (min. 4 karakter) dan deskripsi (min. 10 karakter) wajib diisi.');
            redirect('/portfolio');
        }

        $pdo = Database::getConnection();
        $pdo->prepare(
            'INSERT INTO student_portfolios (student_id, course_id, title, category, tech_stack, description, project_url)
             VALUES (:sid, :cid, :title, :cat, :tech, :desc, :url)'
        )->execute([
            ':sid' => $sid,
            ':cid' => $courseId > 0 ? $courseId : null,
            ':title' => $title,
            ':cat' => $category,
            ':tech' => $tech !== '' ? $tech : null,
            ':desc' => $desc,
            ':url' => $url !== '' ? $url : null,
        ]);

        Flash::set('success', 'Proyek portofolio berhasil dipublikasikan! Kamu mendapatkan +150 XP Belajar.');
        redirect('/portfolio');
    }

    public function portfolioDelete(string $id): void
    {
        $user = Auth::user();
        $pdo = Database::getConnection();
        if ($user['role_name'] === 'mahasiswa') {
            $pdo->prepare('DELETE FROM student_portfolios WHERE id = :id AND student_id = :sid')
                ->execute([':id' => (int) $id, ':sid' => (int) ($user['student_id'] ?? 0)]);
        } else {
            $pdo->prepare('DELETE FROM student_portfolios WHERE id = :id')->execute([':id' => (int) $id]);
        }
        Flash::set('info', 'Proyek portofolio telah dihapus.');
        redirect('/portfolio');
    }

    public function portfolioEndorse(string $id): void
    {
        $user = Auth::user();
        $comment = trim((string) ($_POST['mentor_comment'] ?? ''));
        $pdo = Database::getConnection();
        $pdo->prepare(
            'UPDATE student_portfolios
             SET mentor_endorsed = 1, endorsed_by = :uid, mentor_comment = :cmt
             WHERE id = :id'
        )->execute([
            ':uid' => (int) $user['id'],
            ':cmt' => $comment !== '' ? $comment : 'Karya berkualitas tinggi dan direkomendasikan oleh Mentor Ruang Belajar.',
            ':id' => (int) $id,
        ]);
        Flash::set('success', 'Lencana "Tutor Endorsed ★" berhasil diberikan pada proyek peserta!');
        redirect('/portfolio');
    }

    // =========================================================================
    // 3. SERTIFIKAT PENYELESAIAN OTOMATIS (PDF A4 LANDSCAPE)
    // =========================================================================
    public function certificatesIndex(): string
    {
        $pdo = Database::getConnection();
        $user = Auth::user();
        $role = (string) $user['role_name'];

        $student = null;
        $certificates = [];

        if ($role === 'mahasiswa') {
            $sid = (int) ($user['student_id'] ?? 0);
            $student = $this->fetchStudentProfile($sid);
            $certificates = $this->fetchStudentCertificates($sid);
        } else {
            $stList = $pdo->query(
                "SELECT s.id, s.nim, u.full_name, sp.code AS prodi_code
                 FROM students s
                 INNER JOIN users u ON u.id = s.user_id
                 INNER JOIN study_programs sp ON sp.id = s.study_program_id
                 WHERE s.status = 'aktif'
                 ORDER BY s.id ASC"
            )->fetchAll();
            $selectedSid = (int) ($_GET['student_id'] ?? ($stList[0]['id'] ?? 0));
            if ($selectedSid > 0) {
                $student = $this->fetchStudentProfile($selectedSid);
                $certificates = $this->fetchStudentCertificates($selectedSid);
            }
            return View::render('hub/certificates', [
                'title' => 'Nilai Tugas Mandiri & Sertifikat Digital (PDF)',
                'student' => $student,
                'studentsList' => $stList,
                'selectedStudentId' => $selectedSid,
                'certificates' => $certificates,
            ]);
        }

        return View::render('hub/certificates', [
            'title' => 'Nilai Tugas Mandiri & Sertifikat Digital (PDF)',
            'student' => $student,
            'studentsList' => [],
            'selectedStudentId' => (int) ($user['student_id'] ?? 0),
            'certificates' => $certificates,
        ]);
    }

    public function certificateDownload(string $scheduleId): void
    {
        $user = Auth::user();
        $sid = $user['role_name'] === 'mahasiswa'
            ? (int) ($user['student_id'] ?? 0)
            : (int) ($_GET['student_id'] ?? 0);

        $student = $this->fetchStudentProfile($sid);
        $certs = $this->fetchStudentCertificates($sid);
        $target = null;
        foreach ($certs as $c) {
            if ((int) $c['class_schedule_id'] === (int) $scheduleId) {
                $target = $c;
                break;
            }
        }

        if (!$student || !$target) {
            Flash::set('danger', 'Data sertifikat tidak ditemukan untuk program tersebut.');
            redirect('/certificates');
        }

        $certNo = 'CERT-RB-' . date('Y') . '-' . strtoupper(preg_replace('/[^A-Za-z0-9]/', '', (string) $student['nim'])) . '-' . strtoupper((string) $target['course_code']);
        $html = View::render('hub/pdf_certificate', [
            'student' => $student,
            'cert' => $target,
            'certNo' => $certNo,
            'issuedDate' => format_date_id(date('Y-m-d')),
        ], null);

        PdfExporter::download($html, 'Sertifikat_' . $student['nim'] . '_' . $target['course_code'] . '.pdf', 'A4', 'landscape');
    }

    private function fetchStudentProfile(int $studentId): ?array
    {
        if ($studentId <= 0) {
            return null;
        }
        $pdo = Database::getConnection();
        $st = $pdo->prepare(
            "SELECT s.*, u.full_name, u.email, sp.code AS prodi_code, sp.name AS prodi_name, sp.degree_level, sp.faculty
             FROM students s
             INNER JOIN users u ON u.id = s.user_id
             INNER JOIN study_programs sp ON sp.id = s.study_program_id
             WHERE s.id = :sid LIMIT 1"
        );
        $st->execute([':sid' => $studentId]);
        $row = $st->fetch();
        return $row ?: null;
    }

    private function fetchStudentCertificates(int $studentId): array
    {
        if ($studentId <= 0) {
            return [];
        }
        $pdo = Database::getConnection();
        $st = $pdo->prepare(
            "SELECT kd.id AS krs_detail_id, cs.id AS class_schedule_id,
                    c.code AS course_code, c.name AS course_name, c.credits,
                    ay.name AS ay_name, u_lec.full_name AS lecturer_name,
                    g.final_numeric_score, g.grade_letter,
                    (SELECT COUNT(*) FROM attendance a WHERE a.krs_detail_id = kd.id AND a.status IN ('present','excused','sick')) AS attended_sessions
             FROM krs_details kd
             INNER JOIN krs k ON k.id = kd.krs_id
             INNER JOIN class_schedules cs ON cs.id = kd.class_schedule_id
             INNER JOIN academic_years ay ON ay.id = cs.academic_year_id
             INNER JOIN courses c ON c.id = cs.course_id
             INNER JOIN lecturers l ON l.id = cs.lecturer_id
             INNER JOIN users u_lec ON u_lec.id = l.user_id
             LEFT JOIN grades g ON g.krs_detail_id = kd.id
             WHERE k.student_id = :sid AND kd.status = 'active' AND k.status <> 'rejected'
             ORDER BY ay.start_date DESC, c.code ASC"
        );
        $st->execute([':sid' => $studentId]);
        $rows = $st->fetchAll();

        $taskStmt = $pdo->prepare(
            "SELECT ea.id, ea.meeting_number, ea.title AS task_title, ea.assignment_type,
                    sub.score, sub.submitted_at
             FROM elearning_assignments ea
             LEFT JOIN elearning_submissions sub ON sub.assignment_id = ea.id AND sub.student_id = :stid
             WHERE ea.class_schedule_id = :csid
             ORDER BY ea.meeting_number ASC, ea.id ASC"
        );

        foreach ($rows as &$row) {
            $taskStmt->execute([':stid' => $studentId, ':csid' => (int) $row['class_schedule_id']]);
            $tasks = $taskStmt->fetchAll();

            $submitted = 0;
            $gradedScores = [];
            foreach ($tasks as $t) {
                if (!empty($t['submitted_at'])) {
                    $submitted++;
                }
                if ($t['score'] !== null) {
                    $gradedScores[] = (float) $t['score'];
                }
            }

            $avgScore = !empty($gradedScores)
                ? round(array_sum($gradedScores) / count($gradedScores), 1)
                : ($row['final_numeric_score'] !== null ? round((float) $row['final_numeric_score'], 1) : null);

            $predicate = 'Sedang Berlangsung';
            if ($avgScore !== null) {
                if ($avgScore >= 88) {
                    $predicate = 'Sangat Kompeten (Distinction)';
                } elseif ($avgScore >= 78) {
                    $predicate = 'Kompeten (Merit)';
                } elseif ($avgScore >= 65) {
                    $predicate = 'Baik (Pass)';
                } else {
                    $predicate = 'Perlu Penguatan';
                }
            }

            $row['tasks'] = $tasks;
            $row['tasks_total'] = count($tasks);
            $row['tasks_submitted'] = $submitted;
            $row['tasks_graded'] = count($gradedScores);
            $row['task_avg_score'] = $avgScore;
            $row['competency_predicate'] = $predicate;
        }
        unset($row);

        return $rows;
    }

    // =========================================================================
    // 5. MANAJEMEN PENDAFTAR WORKSHOP & SEMINAR (PENGIRIMAN E-SERTIFIKAT GMAIL)
    // =========================================================================
    public function eventsIndex(): string
    {
        $pdo = Database::getConnection();
        $typeFilter = strtolower(trim((string) ($_GET['type'] ?? '')));
        $statusFilter = strtolower(trim((string) ($_GET['status'] ?? '')));

        $sql = "SELECT er.*, e.event_type, e.title AS event_title, e.slug AS event_slug,
                       e.event_date, e.event_time, e.speaker_name, e.related_course_code
                FROM event_registrations er
                INNER JOIN events e ON e.id = er.event_id
                WHERE 1=1";
        $params = [];
        if (in_array($typeFilter, ['seminar', 'workshop'], true)) {
            $sql .= ' AND e.event_type = :etype';
            $params[':etype'] = $typeFilter;
        }
        if (in_array($statusFilter, ['scheduled', 'sent'], true)) {
            $sql .= ' AND er.certificate_status = :cstat';
            $params[':cstat'] = $statusFilter;
        }
        $sql .= ' ORDER BY er.created_at DESC, er.id DESC';

        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        $registrations = $stmt->fetchAll();

        $summaryRow = $pdo->query(
            "SELECT
                COUNT(*) AS total_reg,
                SUM(CASE WHEN e.event_type = 'workshop' THEN 1 ELSE 0 END) AS workshop_reg,
                SUM(CASE WHEN e.event_type = 'seminar' THEN 1 ELSE 0 END) AS seminar_reg,
                SUM(CASE WHEN er.certificate_status = 'sent' THEN 1 ELSE 0 END) AS cert_sent
             FROM event_registrations er
             INNER JOIN events e ON e.id = er.event_id"
        )->fetch() ?: ['total_reg' => 0, 'workshop_reg' => 0, 'seminar_reg' => 0, 'cert_sent' => 0];

        $events = $pdo->query(
            "SELECT e.*, (SELECT COUNT(*) FROM event_registrations er WHERE er.event_id = e.id) AS reg_count
             FROM events e
             WHERE e.is_active = 1
             ORDER BY e.event_date ASC, e.id ASC"
        )->fetchAll();

        return View::render('hub/events_admin', [
            'title' => 'Pendaftar Workshop & Seminar — Pengiriman E-Sertifikat Gmail',
            'registrations' => $registrations,
            'events' => $events,
            'summary' => $summaryRow,
            'typeFilter' => $typeFilter,
            'statusFilter' => $statusFilter,
        ]);
    }

    public function eventMarkSent(string $id): void
    {
        $regId = (int) $id;
        $pdo = Database::getConnection();
        $st = $pdo->prepare('SELECT * FROM event_registrations WHERE id = :id LIMIT 1');
        $st->execute([':id' => $regId]);
        $reg = $st->fetch();
        if (!$reg) {
            Flash::set('danger', 'Data pendaftar kegiatan tidak ditemukan.');
            redirect('/admin/events');
        }

        $nextStatus = (($reg['certificate_status'] ?? 'scheduled') === 'sent') ? 'scheduled' : 'sent';
        $pdo->prepare('UPDATE event_registrations SET certificate_status = :st WHERE id = :id')
            ->execute([':st' => $nextStatus, ':id' => $regId]);

        if ($nextStatus === 'sent') {
            Flash::set('success', 'E-Sertifikat resmi untuk ' . $reg['full_name'] . ' telah ditandai TERKIRIM ke Gmail: ' . $reg['gmail']);
        } else {
            Flash::set('info', 'Status E-Sertifikat untuk ' . $reg['full_name'] . ' dikembalikan ke Terjadwal.');
        }
        redirect('/admin/events');
    }

    // =========================================================================
    // 4. MANAJEMEN BOOKING FREE TRIAL 1-ON-1 (ADMIN / MENTOR / KAPRODI)
    // =========================================================================
    public function trialsIndex(): string
    {
        $pdo = Database::getConnection();
        $user = Auth::user();
        $role = (string) $user['role_name'];

        $sql = "SELECT tb.*, sp.code AS prodi_code, sp.degree_level, sp.name AS prodi_name,
                       u_m.full_name AS mentor_name
                FROM trial_bookings tb
                INNER JOIN study_programs sp ON sp.id = tb.study_program_id
                LEFT JOIN lecturers l ON l.id = tb.assigned_mentor_id
                LEFT JOIN users u_m ON u_m.id = l.user_id
                WHERE 1=1";
        $params = [];
        if ($role === 'dosen' && !empty($user['lecturer_id'])) {
            $sql .= ' AND tb.assigned_mentor_id = :lid';
            $params[':lid'] = (int) $user['lecturer_id'];
        } elseif ($role === 'kaprodi' && !empty($user['head_study_program_id'])) {
            $sql .= ' AND tb.study_program_id = :pid';
            $params[':pid'] = (int) $user['head_study_program_id'];
        }
        $sql .= " ORDER BY FIELD(tb.status,'pending','confirmed','completed','cancelled'), tb.created_at DESC";

        $st = $pdo->prepare($sql);
        $st->execute($params);

        return View::render('hub/trials', [
            'title' => 'Manajemen Booking Kelas Free Trial 1-on-1',
            'bookings' => $st->fetchAll(),
        ]);
    }

    public function trialUpdateStatus(string $id): void
    {
        $status = (string) ($_POST['status'] ?? 'confirmed');
        $notes = trim((string) ($_POST['mentor_notes'] ?? ''));
        if (!in_array($status, ['pending', 'confirmed', 'completed', 'cancelled'], true)) {
            $status = 'confirmed';
        }
        $pdo = Database::getConnection();
        $pdo->prepare('UPDATE trial_bookings SET status = :st, mentor_notes = :notes WHERE id = :id')
            ->execute([':st' => $status, ':notes' => $notes !== '' ? $notes : null, ':id' => (int) $id]);

        Flash::set('success', 'Status booking Free Trial berhasil diperbarui.');
        redirect('/trials');
    }
}
