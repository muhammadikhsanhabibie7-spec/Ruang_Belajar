<?php

declare(strict_types=1);

/**
 * SIAKAD Digital — Politeknik LP3I Jakarta (Kampus Pengembangan)
 *
 * @author    Muhammad Ikhsan Habibie
 * @copyright Copyright (c) 2026 Muhammad Ikhsan Habibie. All Rights Reserved.
 */
namespace App\Controllers;

use App\Core\Auth;
use App\Core\Database;
use App\Core\Flash;
use App\Core\View;
use App\Services\ElearningService;

class ElearningController
{
    private ElearningService $service;

    public function __construct()
    {
        $this->service = new ElearningService();
    }

    public function index(): string
    {
        $pdo = Database::getConnection();
        $user = Auth::user();
        $role = (string) $user['role_name'];
        $activeAyId = (int) $pdo->query('SELECT id FROM academic_years WHERE is_active = 1 LIMIT 1')->fetchColumn();

        $baseSelect = "SELECT cs.*,
                              c.code AS course_code, c.name AS course_name, c.credits,
                              sp.code AS prodi_code,
                              u_lec.full_name AS lecturer_name,
                              r.code AS room_code,
                              (SELECT COUNT(*) FROM elearning_materials em WHERE em.class_schedule_id = cs.id) AS material_count,
                              (SELECT COUNT(*) FROM elearning_assignments ea WHERE ea.class_schedule_id = cs.id) AS assignment_count,
                              (SELECT COUNT(*) FROM elearning_discussions ed WHERE ed.class_schedule_id = cs.id) AS discussion_count
                       FROM class_schedules cs
                       INNER JOIN courses c ON c.id = cs.course_id
                       INNER JOIN study_programs sp ON sp.id = c.study_program_id
                       INNER JOIN lecturers l ON l.id = cs.lecturer_id
                       INNER JOIN users u_lec ON u_lec.id = l.user_id
                       INNER JOIN rooms r ON r.id = cs.room_id";

        $params = [':ay' => $activeAyId];

        if ($role === 'mahasiswa') {
            $sql = $baseSelect . " INNER JOIN krs_details kd ON kd.class_schedule_id = cs.id AND kd.status = 'active'
                                   INNER JOIN krs k ON k.id = kd.krs_id AND k.student_id = :st_id AND k.status <> 'rejected'
                                   WHERE cs.academic_year_id = :ay
                                   ORDER BY FIELD(cs.day_of_week,'Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'), cs.start_time";
            $params[':st_id'] = (int) ($user['student_id'] ?? 0);
        } elseif ($role === 'dosen') {
            $sql = $baseSelect . " WHERE cs.academic_year_id = :ay AND cs.lecturer_id = :lec_id
                                   ORDER BY FIELD(cs.day_of_week,'Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'), cs.start_time";
            $params[':lec_id'] = (int) ($user['lecturer_id'] ?? 0);
        } elseif ($role === 'kaprodi' && !empty($user['head_study_program_id'])) {
            $sql = $baseSelect . " WHERE cs.academic_year_id = :ay AND c.study_program_id = :prodi_id
                                   ORDER BY FIELD(cs.day_of_week,'Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'), cs.start_time";
            $params[':prodi_id'] = (int) $user['head_study_program_id'];
        } else {
            $sql = $baseSelect . " WHERE cs.academic_year_id = :ay
                                   ORDER BY FIELD(cs.day_of_week,'Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'), cs.start_time";
        }

        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        $classes = $stmt->fetchAll();

        foreach ($classes as &$cls) {
            $cls['access'] = $this->service->checkScheduleAccess($cls, $user);
            $clsSid = (int) $cls['id'];
            $cls['task_avg_score'] = null;
            $cls['completed_tasks'] = 0;
            if ($role === 'mahasiswa' && !empty($user['student_id'])) {
                $stScore = $pdo->prepare(
                    "SELECT COUNT(*) AS sub_cnt, AVG(sub.score) AS avg_score
                     FROM elearning_submissions sub
                     INNER JOIN elearning_assignments ea ON ea.id = sub.assignment_id
                     WHERE ea.class_schedule_id = :csid AND sub.student_id = :stid"
                );
                $stScore->execute([':csid' => $clsSid, ':stid' => (int) $user['student_id']]);
                $sRow = $stScore->fetch();
                $cls['completed_tasks'] = (int) ($sRow['sub_cnt'] ?? 0);
                $cls['task_avg_score'] = $sRow && $sRow['avg_score'] !== null ? round((float) $sRow['avg_score'], 1) : null;
            }
        }
        unset($cls);

        return View::render('elearning/index', [
            'title' => 'Ruang Kelas Saya — UP SKILLING LMS',
            'classes' => $classes,
            'todayName' => $this->service->getIndonesianDay(),
            'nowTime' => date('H:i'),
        ]);
    }

    public function showClass(string $scheduleId): string
    {
        $sid = (int) $scheduleId;
        $user = Auth::user();
        $schedule = $this->service->getScheduleWithMeta($sid);

        if (!$schedule) {
            Flash::set('danger', 'Kelas pembelajaran tidak ditemukan.');
            redirect('/elearning');
        }

        if (!$this->service->canUserAccessClass($schedule, $user)) {
            Flash::set('danger', 'Anda tidak terdaftar sebagai peserta atau pengampu pada kelas ini.');
            redirect('/elearning');
        }

        $access = $this->service->checkScheduleAccess($schedule, $user);
        if (!$access['allowed']) {
            Flash::set('warning', $access['reason']);
            redirect('/elearning');
        }

        $meeting = max(1, min(16, (int) ($_GET['meeting'] ?? 1)));
        $canManage = $this->service->canManageClass($schedule, $user);
        $pdo = Database::getConnection();

        // Daftar pertemuan yang sudah memiliki konten
        $populatedStmt = $pdo->prepare(
            "SELECT meeting_number FROM elearning_sessions WHERE class_schedule_id = :s1
             UNION
             SELECT meeting_number FROM elearning_materials WHERE class_schedule_id = :s2
             UNION
             SELECT meeting_number FROM elearning_assignments WHERE class_schedule_id = :s3
             UNION
             SELECT meeting_number FROM elearning_discussions WHERE class_schedule_id = :s4"
        );
        $populatedStmt->execute([':s1' => $sid, ':s2' => $sid, ':s3' => $sid, ':s4' => $sid]);
        $populatedMeetings = array_map('intval', $populatedStmt->fetchAll(\PDO::FETCH_COLUMN));

        // Info sesi pertemuan aktif (termasuk Live Class URL & Rekaman Sesi!)
        $sessStmt = $pdo->prepare('SELECT * FROM elearning_sessions WHERE class_schedule_id = :s AND meeting_number = :m LIMIT 1');
        $sessStmt->execute([':s' => $sid, ':m' => $meeting]);
        $session = $sessStmt->fetch() ?: [
            'topic_title' => "Pertemuan {$meeting} - " . $schedule['course_name'],
            'description' => 'Pelajari materi, gabung sesi Live Class, tonton rekaman ulang, berikan tanggapan pada kolom diskusi pertemuan, dan selesaikan tugas/formatif sebelum batas waktu.',
            'live_meeting_url' => null,
            'recording_url' => null,
        ];
        $session['recording_parsed'] = !empty($session['recording_url'])
            ? $this->service->parseVideoUrl((string) $session['recording_url'])
            : null;

        // Materi (file PDF/Word/Excel & Video)
        $matStmt = $pdo->prepare(
            "SELECT em.*, u.full_name AS uploader_name
             FROM elearning_materials em
             LEFT JOIN users u ON u.id = em.uploaded_by
             WHERE em.class_schedule_id = :s AND em.meeting_number = :m
             ORDER BY em.material_type ASC, em.id ASC"
        );
        $matStmt->execute([':s' => $sid, ':m' => $meeting]);
        $materials = $matStmt->fetchAll();
        foreach ($materials as &$mat) {
            if ($mat['material_type'] === 'video') {
                $mat['video_parsed'] = $this->service->parseVideoUrl($mat['video_url']);
            }
        }
        unset($mat);

        // Diskusi / Tanggapan Mahasiswa per Pertemuan (konsep UT)
        $discStmt = $pdo->prepare(
            "SELECT ed.*, s.nim, u.full_name AS student_name, ug.full_name AS grader_name
             FROM elearning_discussions ed
             INNER JOIN students s ON s.id = ed.student_id
             INNER JOIN users u ON u.id = s.user_id
             LEFT JOIN users ug ON ug.id = ed.graded_by
             WHERE ed.class_schedule_id = :s AND ed.meeting_number = :m
             ORDER BY ed.updated_at DESC"
        );
        $discStmt->execute([':s' => $sid, ':m' => $meeting]);
        $discussions = $discStmt->fetchAll();

        $myDiscussion = null;
        if ($user['role_name'] === 'mahasiswa') {
            foreach ($discussions as $d) {
                if ((int) $d['student_id'] === (int) $user['student_id']) {
                    $myDiscussion = $d;
                    break;
                }
            }
        }

        // Tugas & Tes Formatif + Submissions
        $assignStmt = $pdo->prepare(
            "SELECT * FROM elearning_assignments
             WHERE class_schedule_id = :s AND meeting_number = :m
             ORDER BY FIELD(assignment_type, 'tugas', 'formatif'), id ASC"
        );
        $assignStmt->execute([':s' => $sid, ':m' => $meeting]);
        $assignments = $assignStmt->fetchAll();

        foreach ($assignments as &$asg) {
            $asg['time_status'] = $this->service->getAssignmentTimeStatus($asg);
            if ($canManage) {
                $subStmt = $pdo->prepare(
                    "SELECT sub.*, s.nim, u.full_name AS student_name, ug.full_name AS grader_name,
                            (SELECT ss.tier_code FROM student_subscriptions ss WHERE ss.student_id = s.id ORDER BY ss.id DESC LIMIT 1) AS tier_code,
                            (SELECT ss.selected_tier FROM student_subscriptions ss WHERE ss.student_id = s.id ORDER BY ss.id DESC LIMIT 1) AS selected_tier,
                            (SELECT ss.order_marker FROM student_subscriptions ss WHERE ss.student_id = s.id ORDER BY ss.id DESC LIMIT 1) AS order_marker
                     FROM elearning_submissions sub
                     INNER JOIN students s ON s.id = sub.student_id
                     INNER JOIN users u ON u.id = s.user_id
                     LEFT JOIN users ug ON ug.id = sub.graded_by
                     WHERE sub.assignment_id = :aid
                     ORDER BY sub.submitted_at DESC"
                );
                $subStmt->execute([':aid' => (int) $asg['id']]);
                $asg['submissions'] = $subStmt->fetchAll();
                $asg['my_submission'] = null;
            } else {
                $subStmt = $pdo->prepare(
                    "SELECT sub.*, ug.full_name AS grader_name
                     FROM elearning_submissions sub
                     LEFT JOIN users ug ON ug.id = sub.graded_by
                     WHERE sub.assignment_id = :aid AND sub.student_id = :stid
                     LIMIT 1"
                );
                $subStmt->execute([':aid' => (int) $asg['id'], ':stid' => (int) ($user['student_id'] ?? 0)]);
                $asg['my_submission'] = $subStmt->fetch() ?: null;
                $asg['submissions'] = [];
            }
        }
        unset($asg);

        // Ringkasan Modul / Pertemuan (1..12 atau 16) untuk strip gaya Kodland at-class
        $maxPop = !empty($populatedMeetings) ? max($populatedMeetings) : 8;
        $totalMeetings = max(12, min(16, max($maxPop, $meeting)));

        $allSessionsStmt = $pdo->prepare(
            'SELECT meeting_number, topic_title, live_meeting_url, recording_url FROM elearning_sessions WHERE class_schedule_id = :s'
        );
        $allSessionsStmt->execute([':s' => $sid]);
        $sessionsByM = [];
        foreach ($allSessionsStmt->fetchAll() as $sr) {
            $sessionsByM[(int) $sr['meeting_number']] = $sr;
        }

        $matCountStmt = $pdo->prepare(
            "SELECT meeting_number,
                    COUNT(*) AS total_cnt,
                    SUM(CASE WHEN material_type = 'video' THEN 1 ELSE 0 END) AS video_cnt
             FROM elearning_materials
             WHERE class_schedule_id = :s
             GROUP BY meeting_number"
        );
        $matCountStmt->execute([':s' => $sid]);
        $matByM = [];
        foreach ($matCountStmt->fetchAll() as $mr) {
            $matByM[(int) $mr['meeting_number']] = [
                'total' => (int) $mr['total_cnt'],
                'video' => (int) $mr['video_cnt'],
            ];
        }

        $asgCountStmt = $pdo->prepare(
            'SELECT meeting_number, COUNT(*) AS cnt FROM elearning_assignments WHERE class_schedule_id = :s GROUP BY meeting_number'
        );
        $asgCountStmt->execute([':s' => $sid]);
        $asgByM = [];
        foreach ($asgCountStmt->fetchAll() as $ar) {
            $asgByM[(int) $ar['meeting_number']] = (int) $ar['cnt'];
        }

        $mySubByM = [];
        $studentId = (int) ($user['student_id'] ?? 0);
        if ($studentId > 0) {
            $mySubStmt = $pdo->prepare(
                "SELECT ea.meeting_number, COUNT(sub.id) AS sub_cnt, AVG(sub.score) AS avg_score, SUM(COALESCE(sub.score, 0)) AS sum_score
                 FROM elearning_submissions sub
                 INNER JOIN elearning_assignments ea ON ea.id = sub.assignment_id
                 WHERE ea.class_schedule_id = :s AND sub.student_id = :stid
                 GROUP BY ea.meeting_number"
            );
            $mySubStmt->execute([':s' => $sid, ':stid' => $studentId]);
            foreach ($mySubStmt->fetchAll() as $msr) {
                $mySubByM[(int) $msr['meeting_number']] = [
                    'submitted' => (int) $msr['sub_cnt'],
                    'avg_score' => $msr['avg_score'] !== null ? round((float) $msr['avg_score'], 1) : null,
                    'sum_score' => round((float) $msr['sum_score'], 1),
                ];
            }
        }

        $meetingStats = [];
        $completedModules = 0;
        $earnedCrystals = 0.0;
        $totalGradedCount = 0;
        $sumGradedScores = 0.0;
        for ($mNum = 1; $mNum <= $totalMeetings; $mNum++) {
            $sInfo = $sessionsByM[$mNum] ?? null;
            $hasContent = in_array($mNum, $populatedMeetings, true);
            $asgTotal = $asgByM[$mNum] ?? 0;
            $mySubInfo = $mySubByM[$mNum] ?? ['submitted' => 0, 'avg_score' => null, 'sum_score' => 0.0];
            $recCount = ($matByM[$mNum]['video'] ?? 0) + (!empty($sInfo['recording_url']) ? 1 : 0);
            $isCompleted = false;
            if ($asgTotal > 0 && $mySubInfo['submitted'] >= $asgTotal) {
                $isCompleted = true;
            } elseif ($hasContent && $mNum < $meeting && $asgTotal === 0) {
                $isCompleted = true;
            }
            if ($isCompleted) {
                $completedModules++;
            }
            if ($mySubInfo['avg_score'] !== null) {
                $earnedCrystals += (float) $mySubInfo['avg_score'];
                $sumGradedScores += (float) $mySubInfo['avg_score'];
                $totalGradedCount++;
            } elseif ($mySubInfo['submitted'] > 0) {
                $earnedCrystals += 50.0;
            }
            $meetingStats[$mNum] = [
                'number' => $mNum,
                'title' => $sInfo['topic_title'] ?? ('Modul ' . $mNum),
                'has_content' => $hasContent,
                'has_live' => !empty($sInfo['live_meeting_url']),
                'recording_count' => $recCount,
                'material_count' => $matByM[$mNum]['total'] ?? 0,
                'assignment_count' => $asgTotal,
                'my_submitted' => $mySubInfo['submitted'],
                'my_avg_score' => $mySubInfo['avg_score'],
                'is_completed' => $isCompleted,
            ];
        }

        // Hitung Peringkat di Grup berdasarkan skor Tugas Mandiri kelas ini
        $groupRank = 1;
        $groupTotal = 1;
        if ($studentId > 0) {
            $rankStmt = $pdo->prepare(
                "SELECT k.student_id, COALESCE(SUM(sub.score), 0) AS total_pts
                 FROM krs_details kd
                 INNER JOIN krs k ON k.id = kd.krs_id
                 LEFT JOIN elearning_assignments ea ON ea.class_schedule_id = kd.class_schedule_id
                 LEFT JOIN elearning_submissions sub ON sub.assignment_id = ea.id AND sub.student_id = k.student_id
                 WHERE kd.class_schedule_id = :s AND kd.status = 'active' AND k.status <> 'rejected'
                 GROUP BY k.student_id
                 ORDER BY total_pts DESC, k.student_id ASC"
            );
            $rankStmt->execute([':s' => $sid]);
            $ranks = $rankStmt->fetchAll();
            $groupTotal = max(1, count($ranks));
            foreach ($ranks as $idx => $rRow) {
                if ((int) $rRow['student_id'] === $studentId) {
                    $groupRank = $idx + 1;
                    break;
                }
            }
        }

        $courseProgress = [
            'total_meetings' => $totalMeetings,
            'completed_meetings' => $completedModules,
            'earned_crystals' => (int) round($earnedCrystals),
            'max_crystals' => max(100, count($populatedMeetings) * 100),
            'avg_task_score' => $totalGradedCount > 0 ? round($sumGradedScores / $totalGradedCount, 1) : null,
            'group_rank' => $groupRank,
            'group_total' => $groupTotal,
        ];

        return View::render('elearning/class', [
            'title' => 'Ruang Kelas ' . $schedule['course_code'] . ' — Modul ' . $meeting,
            'schedule' => $schedule,
            'access' => $access,
            'meeting' => $meeting,
            'populatedMeetings' => $populatedMeetings,
            'meetingStats' => $meetingStats,
            'courseProgress' => $courseProgress,
            'session' => $session,
            'materials' => $materials,
            'discussions' => $discussions,
            'myDiscussion' => $myDiscussion,
            'assignments' => $assignments,
            'canManage' => $canManage,
        ]);
    }

    public function toggleScheduleLock(string $scheduleId): void
    {
        $sid = (int) $scheduleId;
        $meeting = max(1, min(16, (int) ($_POST['meeting_number'] ?? 1)));
        $user = Auth::user();
        $schedule = $this->service->getScheduleWithMeta($sid);

        if (!$schedule || !$this->service->canManageClass($schedule, $user)) {
            Flash::set('danger', 'Anda tidak memiliki izin mengubah pengaturan akses kelas ini.');
            redirect('/elearning');
        }

        $newVal = (int) $schedule['elearning_open_anytime'] === 1 ? 0 : 1;
        $pdo = Database::getConnection();
        $pdo->prepare('UPDATE class_schedules SET elearning_open_anytime = :v WHERE id = :id')
            ->execute([':v' => $newVal, ':id' => $sid]);

        $msg = $newVal === 0
            ? 'Mode Kunci Jadwal diaktifkan: peserta hanya bisa masuk sesuai Hari & Jam sesi live.'
            : 'Mode Akses Fleksibel diaktifkan: peserta dapat mengakses materi & rekaman kapan saja.';
        Flash::set('success', $msg);
        redirect("/elearning/class/{$sid}?meeting={$meeting}");
    }

    public function saveSession(string $scheduleId): void
    {
        $sid = (int) $scheduleId;
        $meeting = max(1, min(16, (int) ($_POST['meeting_number'] ?? 1)));
        $topic = trim((string) ($_POST['topic_title'] ?? ''));
        $desc = trim((string) ($_POST['description'] ?? ''));
        $liveUrl = trim((string) ($_POST['live_meeting_url'] ?? ''));
        $recUrl = trim((string) ($_POST['recording_url'] ?? ''));
        $user = Auth::user();
        $schedule = $this->service->getScheduleWithMeta($sid);

        if (!$schedule || !$this->service->canManageClass($schedule, $user)) {
            Flash::set('danger', 'Akses ditolak.');
            redirect('/elearning');
        }
        if ($topic === '') {
            Flash::set('danger', 'Judul topik pertemuan wajib diisi.');
            redirect("/elearning/class/{$sid}?meeting={$meeting}");
        }

        $pdo = Database::getConnection();
        $pdo->prepare(
            'INSERT INTO elearning_sessions (class_schedule_id, meeting_number, topic_title, description, live_meeting_url, recording_url, updated_by)
             VALUES (:sid, :m, :t, :d, :live, :rec, :u)
             ON DUPLICATE KEY UPDATE
               topic_title = VALUES(topic_title),
               description = VALUES(description),
               live_meeting_url = VALUES(live_meeting_url),
               recording_url = VALUES(recording_url),
               updated_by = VALUES(updated_by)'
        )->execute([
            ':sid' => $sid,
            ':m' => $meeting,
            ':t' => $topic,
            ':d' => $desc !== '' ? $desc : null,
            ':live' => $liveUrl !== '' ? $liveUrl : null,
            ':rec' => $recUrl !== '' ? $recUrl : null,
            ':u' => (int) $user['id'],
        ]);

        Flash::set('success', "Topik, Link Live Class & Rekaman Pertemuan {$meeting} berhasil disimpan.");
        redirect("/elearning/class/{$sid}?meeting={$meeting}");
    }

    public function storeMaterial(string $scheduleId): void
    {
        $sid = (int) $scheduleId;
        $meeting = max(1, min(16, (int) ($_POST['meeting_number'] ?? 1)));
        $type = ($_POST['material_type'] ?? 'file') === 'video' ? 'video' : 'file';
        $title = trim((string) ($_POST['title'] ?? ''));
        $desc = trim((string) ($_POST['description'] ?? ''));
        $videoUrl = trim((string) ($_POST['video_url'] ?? ''));
        $user = Auth::user();
        $schedule = $this->service->getScheduleWithMeta($sid);

        if (!$schedule || !$this->service->canManageClass($schedule, $user)) {
            Flash::set('danger', 'Akses ditolak.');
            redirect('/elearning');
        }
        if ($title === '') {
            Flash::set('danger', 'Judul materi wajib diisi.');
            redirect("/elearning/class/{$sid}?meeting={$meeting}");
        }

        $filePath = null;
        $fileName = null;
        $fileExt = null;
        $fileSize = null;

        if ($type === 'video') {
            if ($videoUrl === '' || !filter_var($videoUrl, FILTER_VALIDATE_URL)) {
                Flash::set('danger', 'URL video pembelajaran (YouTube / MP4) tidak valid.');
                redirect("/elearning/class/{$sid}?meeting={$meeting}");
            }
        } else {
            if (empty($_FILES['material_file']['name']) || ($_FILES['material_file']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
                Flash::set('danger', 'Silakan pilih file materi (PDF, Word, Excel, atau PowerPoint) untuk diunggah.');
                redirect("/elearning/class/{$sid}?meeting={$meeting}");
            }
            $origName = basename((string) $_FILES['material_file']['name']);
            $ext = strtolower(pathinfo($origName, PATHINFO_EXTENSION));
            $allowed = ['pdf', 'doc', 'docx', 'xls', 'xlsx', 'ppt', 'pptx', 'zip'];
            if (!in_array($ext, $allowed, true)) {
                Flash::set('danger', 'Format file tidak didukung. Gunakan PDF, DOC/DOCX, XLS/XLSX, PPT/PPTX, atau ZIP.');
                redirect("/elearning/class/{$sid}?meeting={$meeting}");
            }
            $size = (int) ($_FILES['material_file']['size'] ?? 0);
            if ($size > 15 * 1024 * 1024) {
                Flash::set('danger', 'Ukuran file melebihi batas maksimal 15 MB.');
                redirect("/elearning/class/{$sid}?meeting={$meeting}");
            }

            $uploadDir = dirname(__DIR__, 2) . '/public/uploads/elearning/materials';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0775, true);
            }
            $safeName = 'mat_' . $sid . '_p' . $meeting . '_' . time() . '_' . bin2hex(random_bytes(3)) . '.' . $ext;
            $dest = $uploadDir . '/' . $safeName;
            if (!move_uploaded_file($_FILES['material_file']['tmp_name'], $dest)) {
                Flash::set('danger', 'Gagal menyimpan file materi ke server.');
                redirect("/elearning/class/{$sid}?meeting={$meeting}");
            }

            $filePath = 'uploads/elearning/materials/' . $safeName;
            $fileName = $origName;
            $fileExt = $ext;
            $fileSize = $size;
            $videoUrl = null;
        }

        $pdo = Database::getConnection();
        $pdo->prepare(
            'INSERT INTO elearning_materials (class_schedule_id, meeting_number, title, description, material_type, file_path, file_name, file_ext, file_size, video_url, uploaded_by)
             VALUES (:sid, :m, :title, :desc, :type, :fp, :fn, :fe, :fs, :vu, :ub)'
        )->execute([
            ':sid' => $sid,
            ':m' => $meeting,
            ':title' => $title,
            ':desc' => $desc !== '' ? $desc : null,
            ':type' => $type,
            ':fp' => $filePath,
            ':fn' => $fileName,
            ':fe' => $fileExt,
            ':fs' => $fileSize,
            ':vu' => $videoUrl,
            ':ub' => (int) $user['id'],
        ]);

        Flash::set('success', $type === 'video' ? 'Video pembelajaran berhasil ditambahkan.' : 'File materi berhasil diunggah.');
        redirect("/elearning/class/{$sid}?meeting={$meeting}");
    }

    public function deleteMaterial(string $id): void
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare('SELECT * FROM elearning_materials WHERE id = :id LIMIT 1');
        $stmt->execute([':id' => (int) $id]);
        $mat = $stmt->fetch();
        if (!$mat) {
            redirect('/elearning');
        }
        $schedule = $this->service->getScheduleWithMeta((int) $mat['class_schedule_id']);
        if (!$schedule || !$this->service->canManageClass($schedule, Auth::user())) {
            Flash::set('danger', 'Akses ditolak.');
            redirect('/elearning');
        }

        $pdo->prepare('DELETE FROM elearning_materials WHERE id = :id')->execute([':id' => (int) $id]);
        Flash::set('success', 'Materi berhasil dihapus.');
        redirect('/elearning/class/' . (int) $mat['class_schedule_id'] . '?meeting=' . (int) $mat['meeting_number']);
    }

    public function downloadMaterial(string $id): void
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare('SELECT * FROM elearning_materials WHERE id = :id LIMIT 1');
        $stmt->execute([':id' => (int) $id]);
        $mat = $stmt->fetch();
        if (!$mat || empty($mat['file_path'])) {
            http_response_code(404);
            echo 'File materi tidak ditemukan.';
            return;
        }
        $schedule = $this->service->getScheduleWithMeta((int) $mat['class_schedule_id']);
        if (!$schedule || !$this->service->canUserAccessClass($schedule, Auth::user())) {
            http_response_code(403);
            echo 'Akses ditolak.';
            return;
        }

        $fullPath = dirname(__DIR__, 2) . '/public/' . ltrim((string) $mat['file_path'], '/');
        if (!is_file($fullPath)) {
            Flash::set('danger', 'Berkas fisik materi belum tersedia di server.');
            redirect('/elearning/class/' . (int) $mat['class_schedule_id'] . '?meeting=' . (int) $mat['meeting_number']);
        }

        $downloadName = $mat['file_name'] ?: basename($fullPath);
        header('Content-Type: application/octet-stream');
        header('Content-Disposition: attachment; filename="' . str_replace('"', '', $downloadName) . '"');
        header('Content-Length: ' . filesize($fullPath));
        readfile($fullPath);
        exit;
    }

    public function storeDiscussion(string $scheduleId): void
    {
        $sid = (int) $scheduleId;
        $meeting = max(1, min(16, (int) ($_POST['meeting_number'] ?? 1)));
        $responseText = trim((string) ($_POST['response_text'] ?? ''));
        $user = Auth::user();
        $schedule = $this->service->getScheduleWithMeta($sid);

        if (!$schedule || $user['role_name'] !== 'mahasiswa' || !$this->service->canUserAccessClass($schedule, $user)) {
            Flash::set('danger', 'Hanya peserta aktif kelas ini yang dapat mengirim tanggapan diskusi.');
            redirect('/elearning');
        }
        if (mb_strlen($responseText) < 10) {
            Flash::set('danger', 'Tanggapan minimal 10 karakter agar diskusi bermakna.');
            redirect("/elearning/class/{$sid}?meeting={$meeting}#diskusi");
        }

        $pdo = Database::getConnection();
        $pdo->prepare(
            'INSERT INTO elearning_discussions (class_schedule_id, meeting_number, student_id, response_text)
             VALUES (:sid, :m, :stid, :txt)
             ON DUPLICATE KEY UPDATE response_text = VALUES(response_text)'
        )->execute([
            ':sid' => $sid,
            ':m' => $meeting,
            ':stid' => (int) $user['student_id'],
            ':txt' => $responseText,
        ]);

        Flash::set('success', "Tanggapan Anda pada Pertemuan {$meeting} berhasil disimpan.");
        redirect("/elearning/class/{$sid}?meeting={$meeting}#diskusi");
    }

    public function gradeDiscussion(string $id): void
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare('SELECT * FROM elearning_discussions WHERE id = :id LIMIT 1');
        $stmt->execute([':id' => (int) $id]);
        $disc = $stmt->fetch();
        if (!$disc) {
            redirect('/elearning');
        }
        $user = Auth::user();
        $schedule = $this->service->getScheduleWithMeta((int) $disc['class_schedule_id']);
        if (!$schedule || !$this->service->canManageClass($schedule, $user)) {
            Flash::set('danger', 'Akses ditolak.');
            redirect('/elearning');
        }

        $scoreRaw = $_POST['score'] ?? '';
        if ($scoreRaw === '' || !is_numeric($scoreRaw) || (float) $scoreRaw < 0 || (float) $scoreRaw > 100) {
            Flash::set('danger', 'Nilai tanggapan harus berupa angka antara 0 sampai 100.');
            redirect('/elearning/class/' . (int) $disc['class_schedule_id'] . '?meeting=' . (int) $disc['meeting_number'] . '#diskusi');
        }

        $feedback = trim((string) ($_POST['lecturer_feedback'] ?? ''));
        $pdo->prepare(
            'UPDATE elearning_discussions
             SET score = :score, lecturer_feedback = :fb, graded_by = :gb, graded_at = NOW()
             WHERE id = :id'
        )->execute([
            ':score' => round((float) $scoreRaw, 2),
            ':fb' => $feedback !== '' ? $feedback : null,
            ':gb' => (int) $user['id'],
            ':id' => (int) $id,
        ]);

        Flash::set('success', 'Skor & catatan tanggapan peserta berhasil disimpan.');
        redirect('/elearning/class/' . (int) $disc['class_schedule_id'] . '?meeting=' . (int) $disc['meeting_number'] . '#diskusi');
    }

    public function storeAssignment(string $scheduleId): void
    {
        $sid = (int) $scheduleId;
        $meeting = max(1, min(16, (int) ($_POST['meeting_number'] ?? 1)));
        $type = ($_POST['assignment_type'] ?? 'tugas') === 'formatif' ? 'formatif' : 'tugas';
        $title = trim((string) ($_POST['title'] ?? ''));
        $question = trim((string) ($_POST['question_text'] ?? ''));
        $deadlineRaw = trim((string) ($_POST['deadline_at'] ?? ''));
        $extRaw = trim((string) ($_POST['extended_deadline_at'] ?? ''));

        $user = Auth::user();
        $schedule = $this->service->getScheduleWithMeta($sid);
        if (!$schedule || !$this->service->canManageClass($schedule, $user)) {
            Flash::set('danger', 'Akses ditolak.');
            redirect('/elearning');
        }

        if ($title === '' || $question === '' || $deadlineRaw === '') {
            Flash::set('danger', 'Judul, soal langsung, dan batas waktu pengumpulan wajib diisi.');
            redirect("/elearning/class/{$sid}?meeting={$meeting}#tugas");
        }

        $deadlineSql = date('Y-m-d H:i:s', strtotime($deadlineRaw));
        $extSql = $extRaw !== '' ? date('Y-m-d H:i:s', strtotime($extRaw)) : null;
        if ($extSql !== null && strtotime($extSql) <= strtotime($deadlineSql)) {
            Flash::set('danger', 'Waktu tambahan harus lebih lama dari batas waktu utama.');
            redirect("/elearning/class/{$sid}?meeting={$meeting}#tugas");
        }

        $pdo = Database::getConnection();
        $pdo->prepare(
            'INSERT INTO elearning_assignments (class_schedule_id, meeting_number, assignment_type, title, question_text, deadline_at, extended_deadline_at, created_by)
             VALUES (:sid, :m, :type, :title, :q, :dl, :edl, :cb)'
        )->execute([
            ':sid' => $sid,
            ':m' => $meeting,
            ':type' => $type,
            ':title' => $title,
            ':q' => $question,
            ':dl' => $deadlineSql,
            ':edl' => $extSql,
            ':cb' => (int) $user['id'],
        ]);

        Flash::set('success', ($type === 'formatif' ? 'Tes Formatif' : 'Tugas') . ' baru berhasil diterbitkan beserta rujukan batas waktunya.');
        redirect("/elearning/class/{$sid}?meeting={$meeting}#tugas");
    }

    public function extendAssignment(string $id): void
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare('SELECT * FROM elearning_assignments WHERE id = :id LIMIT 1');
        $stmt->execute([':id' => (int) $id]);
        $asg = $stmt->fetch();
        if (!$asg) {
            redirect('/elearning');
        }
        $user = Auth::user();
        $schedule = $this->service->getScheduleWithMeta((int) $asg['class_schedule_id']);
        if (!$schedule || !$this->service->canManageClass($schedule, $user)) {
            Flash::set('danger', 'Akses ditolak.');
            redirect('/elearning');
        }

        $extRaw = trim((string) ($_POST['extended_deadline_at'] ?? ''));
        $extSql = $extRaw !== '' ? date('Y-m-d H:i:s', strtotime($extRaw)) : null;
        if ($extSql !== null && strtotime($extSql) <= strtotime((string) $asg['deadline_at'])) {
            Flash::set('danger', 'Waktu tambahan harus lebih lambat dari batas waktu utama (' . $asg['deadline_at'] . ').');
            redirect('/elearning/class/' . (int) $asg['class_schedule_id'] . '?meeting=' . (int) $asg['meeting_number'] . '#tugas');
        }

        $pdo->prepare('UPDATE elearning_assignments SET extended_deadline_at = :edl WHERE id = :id')
            ->execute([':edl' => $extSql, ':id' => (int) $id]);

        Flash::set('success', $extSql ? 'Waktu tambahan (perpanjangan) batas pengumpulan berhasil diperbarui.' : 'Waktu tambahan dihapus; kembali ke batas waktu utama.');
        redirect('/elearning/class/' . (int) $asg['class_schedule_id'] . '?meeting=' . (int) $asg['meeting_number'] . '#tugas');
    }

    public function deleteAssignment(string $id): void
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare('SELECT * FROM elearning_assignments WHERE id = :id LIMIT 1');
        $stmt->execute([':id' => (int) $id]);
        $asg = $stmt->fetch();
        if (!$asg) {
            redirect('/elearning');
        }
        $schedule = $this->service->getScheduleWithMeta((int) $asg['class_schedule_id']);
        if (!$schedule || !$this->service->canManageClass($schedule, Auth::user())) {
            Flash::set('danger', 'Akses ditolak.');
            redirect('/elearning');
        }

        $pdo->prepare('DELETE FROM elearning_assignments WHERE id = :id')->execute([':id' => (int) $id]);
        Flash::set('success', 'Tugas / Formatif berhasil dihapus.');
        redirect('/elearning/class/' . (int) $asg['class_schedule_id'] . '?meeting=' . (int) $asg['meeting_number'] . '#tugas');
    }

    public function submitAssignment(string $id): void
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare('SELECT * FROM elearning_assignments WHERE id = :id LIMIT 1');
        $stmt->execute([':id' => (int) $id]);
        $asg = $stmt->fetch();
        if (!$asg) {
            redirect('/elearning');
        }

        $user = Auth::user();
        $sid = (int) $asg['class_schedule_id'];
        $meeting = (int) $asg['meeting_number'];
        $schedule = $this->service->getScheduleWithMeta($sid);

        if (!$schedule || $user['role_name'] !== 'mahasiswa' || !$this->service->canUserAccessClass($schedule, $user)) {
            Flash::set('danger', 'Akses ditolak.');
            redirect('/elearning');
        }

        $timeStatus = $this->service->getAssignmentTimeStatus($asg);
        if (!$timeStatus['is_open']) {
            Flash::set('danger', 'Maaf, batas waktu pengumpulan (termasuk waktu tambahan) sudah berakhir.');
            redirect("/elearning/class/{$sid}?meeting={$meeting}#tugas");
        }

        if (empty($_FILES['answer_file']['name']) || ($_FILES['answer_file']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
            Flash::set('danger', 'Silakan unggah file jawaban (PDF, Word, Excel, atau ZIP).');
            redirect("/elearning/class/{$sid}?meeting={$meeting}#tugas");
        }

        $origName = basename((string) $_FILES['answer_file']['name']);
        $ext = strtolower(pathinfo($origName, PATHINFO_EXTENSION));
        $allowed = ['pdf', 'doc', 'docx', 'xls', 'xlsx', 'ppt', 'pptx', 'zip', 'rar', 'jpg', 'jpeg', 'png'];
        if (!in_array($ext, $allowed, true)) {
            Flash::set('danger', 'Format file jawaban tidak diizinkan. Gunakan PDF, Word, Excel, ZIP, atau gambar.');
            redirect("/elearning/class/{$sid}?meeting={$meeting}#tugas");
        }
        $size = (int) ($_FILES['answer_file']['size'] ?? 0);
        if ($size > 15 * 1024 * 1024) {
            Flash::set('danger', 'Ukuran file jawaban maksimal 15 MB.');
            redirect("/elearning/class/{$sid}?meeting={$meeting}#tugas");
        }

        $uploadDir = dirname(__DIR__, 2) . '/public/uploads/elearning/submissions';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0775, true);
        }
        $safeName = 'sub_a' . (int) $id . '_st' . (int) $user['student_id'] . '_' . time() . '.' . $ext;
        $dest = $uploadDir . '/' . $safeName;
        if (!move_uploaded_file($_FILES['answer_file']['tmp_name'], $dest)) {
            Flash::set('danger', 'Gagal menyimpan file jawaban ke server.');
            redirect("/elearning/class/{$sid}?meeting={$meeting}#tugas");
        }

        $notes = trim((string) ($_POST['answer_notes'] ?? ''));
        $pdo->prepare(
            'INSERT INTO elearning_submissions (assignment_id, student_id, answer_notes, file_path, file_name, file_ext, file_size, submitted_at, is_extended_window)
             VALUES (:aid, :stid, :notes, :fp, :fn, :fe, :fs, NOW(), :extw)
             ON DUPLICATE KEY UPDATE
               answer_notes = VALUES(answer_notes),
               file_path = VALUES(file_path),
               file_name = VALUES(file_name),
               file_ext = VALUES(file_ext),
               file_size = VALUES(file_size),
               submitted_at = NOW(),
               is_extended_window = VALUES(is_extended_window)'
        )->execute([
            ':aid' => (int) $id,
            ':stid' => (int) $user['student_id'],
            ':notes' => $notes !== '' ? $notes : null,
            ':fp' => 'uploads/elearning/submissions/' . $safeName,
            ':fn' => $origName,
            ':fe' => $ext,
            ':fs' => $size,
            ':extw' => $timeStatus['in_extension_window'] ? 1 : 0,
        ]);

        Flash::set('success', 'Jawaban Anda berhasil diunggah dan tercatat di sistem.');
        redirect("/elearning/class/{$sid}?meeting={$meeting}#tugas");
    }

    public function downloadSubmission(string $id): void
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare(
            'SELECT sub.*, a.class_schedule_id, a.meeting_number
             FROM elearning_submissions sub
             INNER JOIN elearning_assignments a ON a.id = sub.assignment_id
             WHERE sub.id = :id LIMIT 1'
        );
        $stmt->execute([':id' => (int) $id]);
        $sub = $stmt->fetch();
        if (!$sub) {
            http_response_code(404);
            echo 'File jawaban tidak ditemukan.';
            return;
        }

        $user = Auth::user();
        $schedule = $this->service->getScheduleWithMeta((int) $sub['class_schedule_id']);
        $isOwner = ($user['role_name'] === 'mahasiswa' && (int) $user['student_id'] === (int) $sub['student_id']);
        if (!$schedule || (!$isOwner && !$this->service->canManageClass($schedule, $user))) {
            http_response_code(403);
            echo 'Akses ditolak.';
            return;
        }

        $fullPath = dirname(__DIR__, 2) . '/public/' . ltrim((string) $sub['file_path'], '/');
        if (!is_file($fullPath)) {
            Flash::set('danger', 'File fisik jawaban belum tersedia di server.');
            redirect('/elearning/class/' . (int) $sub['class_schedule_id'] . '?meeting=' . (int) $sub['meeting_number'] . '#tugas');
        }

        $downloadName = $sub['file_name'] ?: basename($fullPath);
        header('Content-Type: application/octet-stream');
        header('Content-Disposition: attachment; filename="' . str_replace('"', '', $downloadName) . '"');
        header('Content-Length: ' . filesize($fullPath));
        readfile($fullPath);
        exit;
    }

    public function gradeSubmission(string $id): void
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare(
            'SELECT sub.*, a.class_schedule_id, a.meeting_number
             FROM elearning_submissions sub
             INNER JOIN elearning_assignments a ON a.id = sub.assignment_id
             WHERE sub.id = :id LIMIT 1'
        );
        $stmt->execute([':id' => (int) $id]);
        $sub = $stmt->fetch();
        if (!$sub) {
            redirect('/elearning');
        }

        $user = Auth::user();
        $schedule = $this->service->getScheduleWithMeta((int) $sub['class_schedule_id']);
        if (!$schedule || !$this->service->canManageClass($schedule, $user)) {
            Flash::set('danger', 'Akses ditolak.');
            redirect('/elearning');
        }

        $scoreRaw = $_POST['score'] ?? '';
        if ($scoreRaw === '' || !is_numeric($scoreRaw) || (float) $scoreRaw < 0 || (float) $scoreRaw > 100) {
            Flash::set('danger', 'Nilai tugas/formatif harus angka 0 sampai 100.');
            redirect('/elearning/class/' . (int) $sub['class_schedule_id'] . '?meeting=' . (int) $sub['meeting_number'] . '#tugas');
        }

        $feedback = trim((string) ($_POST['lecturer_feedback'] ?? ''));
        $pdo->prepare(
            'UPDATE elearning_submissions
             SET score = :score, lecturer_feedback = :fb, graded_by = :gb, graded_at = NOW()
             WHERE id = :id'
        )->execute([
            ':score' => round((float) $scoreRaw, 2),
            ':fb' => $feedback !== '' ? $feedback : null,
            ':gb' => (int) $user['id'],
            ':id' => (int) $id,
        ]);

        Flash::set('success', 'Skor Tugas Mandiri peserta berhasil disimpan (otomatis masuk ke Sertifikat Digital).');
        redirect('/elearning/class/' . (int) $sub['class_schedule_id'] . '?meeting=' . (int) $sub['meeting_number'] . '#tugas');
    }
}
