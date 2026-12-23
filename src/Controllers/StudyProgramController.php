<?php

declare(strict_types=1);


/**
 * Ruang Belajar — Nonformal UP SKILLING Online Academy & LMS
 *
 * @author    Muhammad Ikhsan Habibie
 * @copyright Copyright (c) 2026 Muhammad Ikhsan Habibie. All Rights Reserved.
 */
namespace App\Controllers;

use App\Core\Database;
use App\Core\Flash;
use App\Core\Validator;
use App\Core\View;

class StudyProgramController
{
    public function index(): string
    {
        $pdo = Database::getConnection();
        $prodis = $pdo->query(
            "SELECT sp.*, u.full_name AS head_name, l.nidn AS head_nidn,
                    (SELECT COUNT(*) FROM students s WHERE s.study_program_id = sp.id AND s.status = 'aktif') AS student_count,
                    (SELECT COUNT(*) FROM courses c WHERE c.study_program_id = sp.id AND c.is_active = 1) AS course_count
             FROM study_programs sp
             LEFT JOIN lecturers l ON l.id = sp.head_lecturer_id
             LEFT JOIN users u ON u.id = l.user_id
             ORDER BY sp.code ASC"
        )->fetchAll();

        return View::render('study_programs/index', [
            'title' => 'Manajemen Akademi & Jalur Skill',
            'prodis' => $prodis,
        ]);
    }

    public function create(): string
    {
        return $this->renderForm(null);
    }

    public function edit(string $id): string
    {
        $prodi = $this->find((int) $id);
        if (!$prodi) {
            Flash::set('danger', 'Akademi / jalur skill tidak ditemukan.');
            redirect('/study-programs');
        }
        return $this->renderForm($prodi);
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
            $pdo->prepare('DELETE FROM study_programs WHERE id = :id')->execute([':id' => (int) $id]);
            Flash::set('success', 'Akademi / jalur skill berhasil dihapus.');
        } catch (\Throwable $e) {
            Flash::set('danger', 'Jalur skill tidak dapat dihapus karena masih memiliki data peserta, tutor, atau modul kursus.');
        }
        redirect('/study-programs');
    }

    private function save(?int $id): void
    {
        $pdo = Database::getConnection();
        $validator = new Validator();
        $errors = $validator->validate($_POST, [
            'code' => 'required|min:2|max:20',
            'name' => 'required|min:3|max:150',
            'degree_level' => 'required|in:D3,D4,S1,S2',
            'faculty' => 'required|min:3|max:150',
            'accreditation' => 'required|in:Unggul,Baik Sekali,Baik,A,B,C',
        ], [
            'code' => 'Kode Jalur',
            'name' => 'Nama Akademi / Jalur Skill',
            'degree_level' => 'Kategori Level',
            'faculty' => 'Divisi Akademi',
            'accreditation' => 'Klasifikasi Mutu',
        ]);

        $code = strtoupper(trim((string) ($_POST['code'] ?? '')));
        $stmtDup = $pdo->prepare('SELECT id FROM study_programs WHERE code = :code' . ($id ? ' AND id <> :id' : ''));
        $params = [':code' => $code];
        if ($id) {
            $params[':id'] = $id;
        }
        $stmtDup->execute($params);
        if ($stmtDup->fetch()) {
            $errors['code'] = 'Kode jalur skill sudah digunakan.';
        }

        if (!empty($errors)) {
            Flash::setOld($_POST);
            Flash::setErrors($errors);
            redirect($id ? "/study-programs/$id/edit" : '/study-programs/create');
        }

        $data = [
            ':code' => $code,
            ':name' => trim((string) $_POST['name']),
            ':degree_level' => $_POST['degree_level'],
            ':faculty' => trim((string) $_POST['faculty']),
            ':accreditation' => $_POST['accreditation'],
            ':head_lecturer_id' => !empty($_POST['head_lecturer_id']) ? (int) $_POST['head_lecturer_id'] : null,
        ];

        if ($id === null) {
            $pdo->prepare(
                'INSERT INTO study_programs (code, name, degree_level, faculty, accreditation, head_lecturer_id)
                 VALUES (:code, :name, :degree_level, :faculty, :accreditation, :head_lecturer_id)'
            )->execute($data);
        } else {
            $data[':id'] = $id;
            $pdo->prepare(
                'UPDATE study_programs
                 SET code = :code, name = :name, degree_level = :degree_level,
                     faculty = :faculty, accreditation = :accreditation, head_lecturer_id = :head_lecturer_id
                 WHERE id = :id'
            )->execute($data);
        }

        Flash::set('success', $id ? 'Akademi / jalur skill berhasil diperbarui.' : 'Akademi / jalur skill baru berhasil ditambahkan.');
        redirect('/study-programs');
    }

    private function find(int $id): ?array
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare('SELECT * FROM study_programs WHERE id = :id LIMIT 1');
        $stmt->execute([':id' => $id]);
        return $stmt->fetch() ?: null;
    }

    private function renderForm(?array $prodi): string
    {
        $pdo = Database::getConnection();
        $lecturers = $pdo->query(
            "SELECT l.id, l.nidn, u.full_name
             FROM lecturers l
             INNER JOIN users u ON u.id = l.user_id
             WHERE l.status = 'aktif'
             ORDER BY u.full_name"
        )->fetchAll();

        return View::render('study_programs/form', [
            'title' => $prodi ? 'Edit Akademi / Jalur Skill' : 'Tambah Akademi / Jalur Skill',
            'prodi' => $prodi,
            'lecturers' => $lecturers,
        ]);
    }
}
