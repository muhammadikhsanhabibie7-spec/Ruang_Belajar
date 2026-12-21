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

use App\Core\Database;
use App\Core\Flash;
use App\Core\Validator;
use App\Core\View;
use PDO;

class LecturerController
{
    public function index(): string
    {
        $pdo = Database::getConnection();
        $search = trim((string) ($_GET['q'] ?? ''));
        $prodiId = (int) ($_GET['prodi_id'] ?? 0);

        $sql = "SELECT l.*, u.username, u.email, u.full_name, u.is_active,
                       r.name AS role_name, r.display_name AS role_display_name,
                       sp.code AS prodi_code, sp.name AS prodi_name,
                       (SELECT COUNT(*) FROM students s WHERE s.advisor_lecturer_id = l.id AND s.status = 'aktif') AS advisee_count
                FROM lecturers l
                INNER JOIN users u ON u.id = l.user_id
                INNER JOIN roles r ON r.id = u.role_id
                INNER JOIN study_programs sp ON sp.id = l.study_program_id
                WHERE 1=1";
        $params = [];

        if ($search !== '') {
            $sql .= ' AND (l.nidn LIKE :q1 OR u.full_name LIKE :q2 OR l.specialization LIKE :q3)';
            $params[':q1'] = "%$search%";
            $params[':q2'] = "%$search%";
            $params[':q3'] = "%$search%";
        }
        if ($prodiId > 0) {
            $sql .= ' AND l.study_program_id = :prodi_id';
            $params[':prodi_id'] = $prodiId;
        }

        $sql .= ' ORDER BY u.full_name ASC';
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        $lecturers = $stmt->fetchAll();

        $prodis = $pdo->query('SELECT id, code, name FROM study_programs ORDER BY name')->fetchAll();

        return View::render('lecturers/index', [
            'title' => 'Manajemen Data Dosen',
            'lecturers' => $lecturers,
            'prodis' => $prodis,
            'filters' => ['q' => $search, 'prodi_id' => $prodiId],
        ]);
    }

    public function create(): string
    {
        return $this->renderForm(null);
    }

    public function edit(string $id): string
    {
        $lecturer = $this->findLecturer((int) $id);
        if (!$lecturer) {
            Flash::set('danger', 'Data dosen tidak ditemukan.');
            redirect('/lecturers');
        }
        return $this->renderForm($lecturer);
    }

    public function show(string $id): string
    {
        $lecturer = $this->findLecturer((int) $id);
        if (!$lecturer) {
            Flash::set('danger', 'Data dosen tidak ditemukan.');
            redirect('/lecturers');
        }

        $pdo = Database::getConnection();
        $stmtAdvisees = $pdo->prepare(
            "SELECT s.id, s.nim, u.full_name, s.entry_year, s.current_semester, s.status, sp.code AS prodi_code
             FROM students s
             INNER JOIN users u ON u.id = s.user_id
             INNER JOIN study_programs sp ON sp.id = s.study_program_id
             WHERE s.advisor_lecturer_id = :lid
             ORDER BY s.nim ASC"
        );
        $stmtAdvisees->execute([':lid' => $id]);

        $stmtClasses = $pdo->prepare(
            "SELECT cs.*, ay.name AS academic_year_name, c.code AS course_code, c.name AS course_name, c.credits, r.code AS room_code
             FROM class_schedules cs
             INNER JOIN academic_years ay ON ay.id = cs.academic_year_id
             INNER JOIN courses c ON c.id = cs.course_id
             INNER JOIN rooms r ON r.id = cs.room_id
             WHERE cs.lecturer_id = :lid
             ORDER BY ay.is_active DESC, ay.start_date DESC, cs.day_of_week"
        );
        $stmtClasses->execute([':lid' => $id]);

        return View::render('lecturers/show', [
            'title' => 'Detail Dosen - ' . $lecturer['full_name'],
            'lecturer' => $lecturer,
            'advisees' => $stmtAdvisees->fetchAll(),
            'classes' => $stmtClasses->fetchAll(),
        ]);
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
        $lecturer = $this->findLecturer((int) $id);
        if (!$lecturer) {
            Flash::set('danger', 'Data dosen tidak ditemukan.');
            redirect('/lecturers');
        }

        try {
            $pdo = Database::getConnection();
            $pdo->prepare('DELETE FROM users WHERE id = :id')->execute([':id' => $lecturer['user_id']]);
            Flash::set('success', "Data dosen {$lecturer['full_name']} berhasil dihapus.");
        } catch (\Throwable $e) {
            Flash::set('danger', 'Dosen tidak dapat dihapus karena masih mengampu jadwal perkuliahan. Ubah status menjadi nonaktif.');
        }
        redirect('/lecturers');
    }

    private function save(?int $id): void
    {
        $pdo = Database::getConnection();
        $existing = $id ? $this->findLecturer($id) : null;
        if ($id && !$existing) {
            Flash::set('danger', 'Data dosen tidak ditemukan.');
            redirect('/lecturers');
        }

        $rules = [
            'nidn' => 'required|min:5|max:30',
            'username' => 'required|min:3|max:60',
            'full_name' => 'required|min:3|max:150',
            'email' => 'required|email|max:120',
            'study_program_id' => 'required|int',
            'role_name' => 'required|in:dosen,kaprodi',
            'academic_rank' => 'required|max:80',
            'status' => 'required|in:aktif,tugas_belajar,nonaktif',
        ];
        if (!$id) {
            $rules['password'] = 'required|min:6|max:100';
        } elseif (!empty($_POST['password'])) {
            $rules['password'] = 'min:6|max:100';
        }

        $validator = new Validator();
        $errors = $validator->validate($_POST, $rules, [
            'nidn' => 'NIDN',
            'username' => 'Username',
            'full_name' => 'Nama & Gelar Dosen',
            'email' => 'Email',
            'study_program_id' => 'Program Studi Homebase',
            'role_name' => 'Peran Akun',
            'academic_rank' => 'Jabatan Fungsional',
            'status' => 'Status',
            'password' => 'Kata Sandi',
        ]);

        $nidn = trim((string) ($_POST['nidn'] ?? ''));
        $username = trim((string) ($_POST['username'] ?? ''));
        $email = trim((string) ($_POST['email'] ?? ''));

        $stmtDupNidn = $pdo->prepare('SELECT id FROM lecturers WHERE nidn = :nidn' . ($id ? ' AND id <> :id' : ''));
        $paramsNidn = [':nidn' => $nidn];
        if ($id) {
            $paramsNidn[':id'] = $id;
        }
        $stmtDupNidn->execute($paramsNidn);
        if ($stmtDupNidn->fetch()) {
            $errors['nidn'] = 'NIDN sudah terdaftar pada dosen lain.';
        }

        $uid = $existing ? (int) $existing['user_id'] : null;
        $stmtDupUser = $pdo->prepare('SELECT id FROM users WHERE (username = :username OR email = :email)' . ($uid ? ' AND id <> :uid' : ''));
        $paramsUser = [':username' => $username, ':email' => $email];
        if ($uid) {
            $paramsUser[':uid'] = $uid;
        }
        $stmtDupUser->execute($paramsUser);
        if ($stmtDupUser->fetch()) {
            $errors['username'] = 'Username atau email sudah dipakai oleh pengguna lain.';
        }

        if (!empty($errors)) {
            Flash::setOld($_POST);
            Flash::setErrors($errors);
            redirect($id ? "/lecturers/$id/edit" : '/lecturers/create');
        }

        Database::transaction(function (PDO $pdo) use ($id, $existing, $nidn, $username, $email): void {
            $stmtRole = $pdo->prepare('SELECT id FROM roles WHERE name = :name LIMIT 1');
            $stmtRole->execute([':name' => $_POST['role_name']]);
            $roleId = (int) $stmtRole->fetchColumn();
            $isActive = ($_POST['status'] === 'nonaktif') ? 0 : 1;
            $fullName = trim((string) $_POST['full_name']);

            if ($id === null) {
                $pdo->prepare(
                    'INSERT INTO users (role_id, username, email, password_hash, full_name, is_active)
                     VALUES (:role_id, :username, :email, :password_hash, :full_name, :is_active)'
                )->execute([
                    ':role_id' => $roleId,
                    ':username' => $username,
                    ':email' => $email,
                    ':password_hash' => password_hash((string) $_POST['password'], PASSWORD_BCRYPT),
                    ':full_name' => $fullName,
                    ':is_active' => $isActive,
                ]);
                $newUid = (int) $pdo->lastInsertId();

                $pdo->prepare(
                    'INSERT INTO lecturers
                        (user_id, nidn, nip, study_program_id, academic_rank, specialization, phone, office_room, status)
                     VALUES
                        (:uid, :nidn, :nip, :prodi_id, :rank, :spec, :phone, :office, :status)'
                )->execute([
                    ':uid' => $newUid,
                    ':nidn' => $nidn,
                    ':nip' => trim((string) ($_POST['nip'] ?? '')) ?: null,
                    ':prodi_id' => (int) $_POST['study_program_id'],
                    ':rank' => trim((string) $_POST['academic_rank']),
                    ':spec' => trim((string) ($_POST['specialization'] ?? '')) ?: null,
                    ':phone' => trim((string) ($_POST['phone'] ?? '')) ?: null,
                    ':office' => trim((string) ($_POST['office_room'] ?? '')) ?: null,
                    ':status' => $_POST['status'],
                ]);
            } else {
                $sqlU = 'UPDATE users SET role_id = :role_id, username = :username, email = :email, full_name = :full_name, is_active = :is_active';
                $pU = [
                    ':role_id' => $roleId,
                    ':username' => $username,
                    ':email' => $email,
                    ':full_name' => $fullName,
                    ':is_active' => $isActive,
                    ':uid' => $existing['user_id'],
                ];
                if (!empty($_POST['password'])) {
                    $sqlU .= ', password_hash = :password_hash';
                    $pU[':password_hash'] = password_hash((string) $_POST['password'], PASSWORD_BCRYPT);
                }
                $sqlU .= ' WHERE id = :uid';
                $pdo->prepare($sqlU)->execute($pU);

                $pdo->prepare(
                    'UPDATE lecturers
                     SET nidn = :nidn, nip = :nip, study_program_id = :prodi_id,
                         academic_rank = :rank, specialization = :spec,
                         phone = :phone, office_room = :office, status = :status
                     WHERE id = :id'
                )->execute([
                    ':nidn' => $nidn,
                    ':nip' => trim((string) ($_POST['nip'] ?? '')) ?: null,
                    ':prodi_id' => (int) $_POST['study_program_id'],
                    ':rank' => trim((string) $_POST['academic_rank']),
                    ':spec' => trim((string) ($_POST['specialization'] ?? '')) ?: null,
                    ':phone' => trim((string) ($_POST['phone'] ?? '')) ?: null,
                    ':office' => trim((string) ($_POST['office_room'] ?? '')) ?: null,
                    ':status' => $_POST['status'],
                    ':id' => $id,
                ]);
            }
        });

        Flash::set('success', $id ? 'Data dosen berhasil diperbarui.' : 'Data dosen dan akun berhasil ditambahkan.');
        redirect('/lecturers');
    }

    private function findLecturer(int $id): ?array
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare(
            "SELECT l.*, u.username, u.email, u.full_name, u.is_active,
                    r.name AS role_name, r.display_name AS role_display_name,
                    sp.code AS prodi_code, sp.name AS prodi_name
             FROM lecturers l
             INNER JOIN users u ON u.id = l.user_id
             INNER JOIN roles r ON r.id = u.role_id
             INNER JOIN study_programs sp ON sp.id = l.study_program_id
             WHERE l.id = :id LIMIT 1"
        );
        $stmt->execute([':id' => $id]);
        return $stmt->fetch() ?: null;
    }

    private function renderForm(?array $lecturer): string
    {
        $pdo = Database::getConnection();
        $prodis = $pdo->query('SELECT id, code, name FROM study_programs ORDER BY name')->fetchAll();
        return View::render('lecturers/form', [
            'title' => $lecturer ? 'Edit Data Dosen' : 'Tambah Dosen Baru',
            'lecturer' => $lecturer,
            'prodis' => $prodis,
        ]);
    }
}
