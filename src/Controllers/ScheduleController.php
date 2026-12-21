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
use App\Core\Validator;
use App\Core\View;
use App\Services\ScheduleService;

class ScheduleController
{
    public function index(): string
    {
        $pdo = Database::getConnection();
        $user = Auth::user();

        $activeYearId = (int) $pdo->query('SELECT id FROM academic_years WHERE is_active = 1 LIMIT 1')->fetchColumn();
        $yearFilter = isset($_GET['academic_year_id']) ? (int) $_GET['academic_year_id'] : $activeYearId;
        $prodiFilter = (int) ($_GET['prodi_id'] ?? 0);
        $mineOnly = ($user['role_name'] === 'dosen' && !isset($_GET['all']));

        if ($user['role_name'] === 'kaprodi' && !empty($user['head_study_program_id']) && !isset($_GET['prodi_id'])) {
            $prodiFilter = (int) $user['head_study_program_id'];
        }

        $sql = "SELECT cs.*,
                       ay.code AS ay_code, ay.name AS ay_name,
                       c.code AS course_code, c.name AS course_name, c.credits, c.semester_recommended,
                       sp.code AS prodi_code, sp.name AS prodi_name,
                       u_lec.full_name AS lecturer_name,
                       r.code AS room_code, r.name AS room_name,
                       (SELECT COUNT(*) FROM krs_details kd
                        INNER JOIN krs k ON k.id = kd.krs_id
                        WHERE kd.class_schedule_id = cs.id AND kd.status = 'active' AND k.status <> 'rejected') AS enrolled_count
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
        if ($prodiFilter > 0) {
            $sql .= ' AND c.study_program_id = :prodi_id';
            $params[':prodi_id'] = $prodiFilter;
        }
        if ($mineOnly && !empty($user['lecturer_id'])) {
            $sql .= ' AND cs.lecturer_id = :lec_id';
            $params[':lec_id'] = (int) $user['lecturer_id'];
        }

        $sql .= " ORDER BY FIELD(cs.day_of_week,'Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'), cs.start_time ASC";
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);

        $years = $pdo->query('SELECT id, code, name, is_active FROM academic_years ORDER BY start_date DESC')->fetchAll();
        $prodis = $pdo->query('SELECT id, code, name FROM study_programs ORDER BY name')->fetchAll();

        return View::render('schedules/index', [
            'title' => $mineOnly ? 'Jadwal Mengajar Saya' : 'Jadwal Perkuliahan',
            'schedules' => $stmt->fetchAll(),
            'years' => $years,
            'prodis' => $prodis,
            'filters' => [
                'academic_year_id' => $yearFilter,
                'prodi_id' => $prodiFilter,
                'mine_only' => $mineOnly,
            ],
        ]);
    }

    public function create(): string
    {
        return $this->renderForm(null);
    }

    public function edit(string $id): string
    {
        $schedule = $this->find((int) $id);
        if (!$schedule) {
            Flash::set('danger', 'Jadwal perkuliahan tidak ditemukan.');
            redirect('/schedules');
        }
        return $this->renderForm($schedule);
    }

    public function store(): void
    {
        $this->save(null);
    }

    public function update(string $id): void
    {
        $this->save((int) $id);
    }

    public function delete(string $id): void
    {
        try {
            $pdo = Database::getConnection();
            $pdo->prepare('DELETE FROM class_schedules WHERE id = :id')->execute([':id' => (int) $id]);
            Flash::set('success', 'Jadwal perkuliahan berhasil dihapus.');
        } catch (\Throwable $e) {
            Flash::set('danger', 'Jadwal tidak dapat dihapus karena sudah diambil oleh mahasiswa pada KRS.');
        }
        redirect('/schedules');
    }

    private function save(?int $id): void
    {
        $pdo = Database::getConnection();
        $validator = new Validator();
        $errors = $validator->validate($_POST, [
            'academic_year_id' => 'required|int',
            'course_id' => 'required|int',
            'lecturer_id' => 'required|int',
            'room_id' => 'required|int',
            'class_name' => 'required|min:1|max:20',
            'day_of_week' => 'required|in:Senin,Selasa,Rabu,Kamis,Jumat,Sabtu',
            'start_time' => 'required',
            'end_time' => 'required',
            'quota' => 'required|int|between:5,300',
        ], [
            'academic_year_id' => 'Tahun Akademik',
            'course_id' => 'Mata Kuliah',
            'lecturer_id' => 'Dosen Pengampu',
            'room_id' => 'Ruang Perkuliahan',
            'class_name' => 'Nama Kelas',
            'day_of_week' => 'Hari',
            'start_time' => 'Jam Mulai',
            'end_time' => 'Jam Selesai',
            'quota' => 'Kuota Mahasiswa',
        ]);

        if (!empty($errors)) {
            Flash::setOld($_POST);
            Flash::setErrors($errors);
            redirect($id ? "/schedules/$id/edit" : '/schedules/create');
        }

        $service = new ScheduleService();
        $check = $service->validateSchedule(
            (int) $_POST['academic_year_id'],
            (int) $_POST['course_id'],
            (int) $_POST['lecturer_id'],
            (int) $_POST['room_id'],
            strtoupper(trim((string) $_POST['class_name'])),
            (string) $_POST['day_of_week'],
            (string) $_POST['start_time'],
            (string) $_POST['end_time'],
            (int) $_POST['quota'],
            $id
        );

        if (!$check['ok']) {
            Flash::setOld($_POST);
            foreach ($check['errors'] as $msg) {
                Flash::set('danger', $msg);
            }
            redirect($id ? "/schedules/$id/edit" : '/schedules/create');
        }

        $params = [
            ':ay_id' => (int) $_POST['academic_year_id'],
            ':course_id' => (int) $_POST['course_id'],
            ':lecturer_id' => (int) $_POST['lecturer_id'],
            ':room_id' => (int) $_POST['room_id'],
            ':class_name' => strtoupper(trim((string) $_POST['class_name'])),
            ':day_of_week' => $_POST['day_of_week'],
            ':start_time' => $check['start_time'],
            ':end_time' => $check['end_time'],
            ':quota' => (int) $_POST['quota'],
        ];

        if ($id === null) {
            $pdo->prepare(
                'INSERT INTO class_schedules
                    (academic_year_id, course_id, lecturer_id, room_id, class_name, day_of_week, start_time, end_time, quota)
                 VALUES
                    (:ay_id, :course_id, :lecturer_id, :room_id, :class_name, :day_of_week, :start_time, :end_time, :quota)'
            )->execute($params);
        } else {
            $params[':id'] = $id;
            $pdo->prepare(
                'UPDATE class_schedules
                 SET academic_year_id = :ay_id, course_id = :course_id, lecturer_id = :lecturer_id,
                     room_id = :room_id, class_name = :class_name, day_of_week = :day_of_week,
                     start_time = :start_time, end_time = :end_time, quota = :quota
                 WHERE id = :id'
            )->execute($params);
        }

        Flash::set('success', $id ? 'Jadwal perkuliahan berhasil diperbarui.' : 'Jadwal perkuliahan baru berhasil disimpan tanpa bentrok.');
        redirect('/schedules');
    }

    private function find(int $id): ?array
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare('SELECT * FROM class_schedules WHERE id = :id LIMIT 1');
        $stmt->execute([':id' => $id]);
        return $stmt->fetch() ?: null;
    }

    private function renderForm(?array $schedule): string
    {
        $pdo = Database::getConnection();
        $user = Auth::user();

        $years = $pdo->query('SELECT id, code, name, is_active FROM academic_years ORDER BY start_date DESC')->fetchAll();
        $sqlCourses = 'SELECT c.id, c.code, c.name, c.credits, sp.code AS prodi_code FROM courses c INNER JOIN study_programs sp ON sp.id = c.study_program_id WHERE c.is_active = 1';
        $params = [];
        if ($user['role_name'] === 'kaprodi' && !empty($user['head_study_program_id'])) {
            $sqlCourses .= ' AND c.study_program_id = :prodi_id';
            $params[':prodi_id'] = (int) $user['head_study_program_id'];
        }
        $sqlCourses .= ' ORDER BY sp.code, c.code';
        $stmtCourses = $pdo->prepare($sqlCourses);
        $stmtCourses->execute($params);

        $lecturers = $pdo->query(
            "SELECT l.id, l.nidn, u.full_name, sp.code AS prodi_code
             FROM lecturers l
             INNER JOIN users u ON u.id = l.user_id
             INNER JOIN study_programs sp ON sp.id = l.study_program_id
             WHERE l.status = 'aktif'
             ORDER BY u.full_name"
        )->fetchAll();

        $rooms = $pdo->query('SELECT id, code, name, capacity, room_type FROM rooms WHERE is_active = 1 ORDER BY code')->fetchAll();

        return View::render('schedules/form', [
            'title' => $schedule ? 'Edit Jadwal Perkuliahan' : 'Tambah Jadwal Perkuliahan',
            'schedule' => $schedule,
            'years' => $years,
            'courses' => $stmtCourses->fetchAll(),
            'lecturers' => $lecturers,
            'rooms' => $rooms,
        ]);
    }
}
