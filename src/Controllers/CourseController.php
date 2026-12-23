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
use App\Core\Flash;
use App\Core\Validator;
use App\Core\View;

class CourseController
{
    public function index(): string
    {
        $pdo = Database::getConnection();
        $user = Auth::user();
        $prodiId = (int) ($_GET['prodi_id'] ?? 0);
        $search = trim((string) ($_GET['q'] ?? ''));

        if ($user['role_name'] === 'kaprodi' && !empty($user['head_study_program_id'])) {
            $prodiId = (int) $user['head_study_program_id'];
        }

        $sql = "SELECT c.*, sp.code AS prodi_code, sp.name AS prodi_name,
                       prereq.code AS prereq_code, prereq.name AS prereq_name
                FROM courses c
                INNER JOIN study_programs sp ON sp.id = c.study_program_id
                LEFT JOIN courses prereq ON prereq.id = c.prerequisite_course_id
                WHERE 1=1";
        $params = [];

        if ($prodiId > 0) {
            $sql .= ' AND c.study_program_id = :prodi_id';
            $params[':prodi_id'] = $prodiId;
        }
        if ($search !== '') {
            $sql .= ' AND (c.code LIKE :q1 OR c.name LIKE :q2)';
            $params[':q1'] = "%$search%";
            $params[':q2'] = "%$search%";
        }

        $sql .= ' ORDER BY sp.code ASC, c.semester_recommended ASC, c.code ASC';
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);

        $prodis = $pdo->query('SELECT id, code, name FROM study_programs ORDER BY name')->fetchAll();

        return View::render('courses/index', [
            'title' => 'Katalog Modul Kursus Nonformal',
            'courses' => $stmt->fetchAll(),
            'prodis' => $prodis,
            'filters' => ['prodi_id' => $prodiId, 'q' => $search],
        ]);
    }

    public function create(): string
    {
        return $this->renderForm(null);
    }

    public function edit(string $id): string
    {
        $course = $this->find((int) $id);
        if (!$course) {
            Flash::set('danger', 'Modul kursus tidak ditemukan.');
            redirect('/courses');
        }
        $this->guardKaprodiScope($course);
        return $this->renderForm($course);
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
        $course = $this->find((int) $id);
        if (!$course) {
            Flash::set('danger', 'Modul kursus tidak ditemukan.');
            redirect('/courses');
        }
        $this->guardKaprodiScope($course);

        try {
            $pdo = Database::getConnection();
            $pdo->prepare('DELETE FROM courses WHERE id = :id')->execute([':id' => (int) $id]);
            Flash::set('success', "Modul kursus {$course['code']} berhasil dihapus.");
        } catch (\Throwable $e) {
            Flash::set('danger', 'Modul kursus tidak dapat dihapus karena sudah terjadwal atau menjadi prasyarat modul lain.');
        }
        redirect('/courses');
    }

    private function guardKaprodiScope(?array $course): void
    {
        $user = Auth::user();
        if ($user['role_name'] === 'kaprodi' && $course && !empty($user['head_study_program_id'])) {
            if ((int) $course['study_program_id'] !== (int) $user['head_study_program_id']) {
                Flash::set('danger', 'Anda hanya dapat mengelola modul kursus pada akademi yang Anda pimpin.');
                redirect('/courses');
            }
        }
    }

    private function save(?int $id): void
    {
        $pdo = Database::getConnection();
        $user = Auth::user();
        $existing = $id ? $this->find($id) : null;
        if ($id && !$existing) {
            Flash::set('danger', 'Modul kursus tidak ditemukan.');
            redirect('/courses');
        }
        $this->guardKaprodiScope($existing);

        if ($user['role_name'] === 'kaprodi' && !empty($user['head_study_program_id'])) {
            $_POST['study_program_id'] = (string) $user['head_study_program_id'];
        }

        $validator = new Validator();
        $errors = $validator->validate($_POST, [
            'study_program_id' => 'required|int',
            'code' => 'required|min:3|max:25',
            'name' => 'required|min:3|max:150',
            'credits' => 'required|int|between:1,6',
            'semester_recommended' => 'required|int|between:1,8',
            'course_type' => 'required|in:Wajib,Pilihan',
        ], [
            'study_program_id' => 'Akademi / Jalur Skill',
            'code' => 'Kode Modul Kursus',
            'name' => 'Nama Modul Kursus',
            'credits' => 'Bobot Unit Praktik',
            'semester_recommended' => 'Urutan Level',
            'course_type' => 'Jenis Modul',
        ]);

        $code = strtoupper(trim((string) ($_POST['code'] ?? '')));
        $stmtDup = $pdo->prepare('SELECT id FROM courses WHERE code = :code' . ($id ? ' AND id <> :id' : ''));
        $paramsDup = [':code' => $code];
        if ($id) {
            $paramsDup[':id'] = $id;
        }
        $stmtDup->execute($paramsDup);
        if ($stmtDup->fetch()) {
            $errors['code'] = 'Kode modul kursus sudah terdaftar.';
        }

        $prereqId = !empty($_POST['prerequisite_course_id']) ? (int) $_POST['prerequisite_course_id'] : null;
        if ($id && $prereqId === $id) {
            $errors['prerequisite_course_id'] = 'Modul kursus tidak boleh menjadi prasyarat bagi dirinya sendiri.';
        }

        if (!empty($errors)) {
            Flash::setOld($_POST);
            Flash::setErrors($errors);
            redirect($id ? "/courses/$id/edit" : '/courses/create');
        }

        $data = [
            ':prodi_id' => (int) $_POST['study_program_id'],
            ':code' => $code,
            ':name' => trim((string) $_POST['name']),
            ':credits' => (int) $_POST['credits'],
            ':sem' => (int) $_POST['semester_recommended'],
            ':type' => $_POST['course_type'],
            ':prereq' => $prereqId,
            ':desc' => trim((string) ($_POST['description'] ?? '')) ?: null,
            ':active' => isset($_POST['is_active']) ? 1 : 0,
        ];

        if ($id === null) {
            $pdo->prepare(
                'INSERT INTO courses
                    (study_program_id, code, name, credits, semester_recommended, course_type, prerequisite_course_id, description, is_active)
                 VALUES
                    (:prodi_id, :code, :name, :credits, :sem, :type, :prereq, :desc, :active)'
            )->execute($data);
        } else {
            $data[':id'] = $id;
            $pdo->prepare(
                'UPDATE courses
                 SET study_program_id = :prodi_id, code = :code, name = :name, credits = :credits,
                     semester_recommended = :sem, course_type = :type, prerequisite_course_id = :prereq,
                     description = :desc, is_active = :active
                 WHERE id = :id'
            )->execute($data);
        }

        Flash::set('success', $id ? 'Data modul kursus berhasil diperbarui.' : 'Modul kursus baru berhasil ditambahkan.');
        redirect('/courses');
    }

    private function find(int $id): ?array
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare('SELECT * FROM courses WHERE id = :id LIMIT 1');
        $stmt->execute([':id' => $id]);
        return $stmt->fetch() ?: null;
    }

    private function renderForm(?array $course): string
    {
        $pdo = Database::getConnection();
        $user = Auth::user();
        $prodis = $pdo->query('SELECT id, code, name FROM study_programs ORDER BY name')->fetchAll();
        $allCourses = $pdo->query('SELECT id, code, name, study_program_id FROM courses ORDER BY code ASC')->fetchAll();

        return View::render('courses/form', [
            'title' => $course ? 'Edit Modul Kursus' : 'Tambah Modul Kursus',
            'course' => $course,
            'prodis' => $prodis,
            'allCourses' => $allCourses,
            'lockedProdiId' => ($user['role_name'] === 'kaprodi' && !empty($user['head_study_program_id']))
                ? (int) $user['head_study_program_id']
                : null,
        ]);
    }
}
