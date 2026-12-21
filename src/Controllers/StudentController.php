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
use App\Core\Validator;
use App\Core\View;
use App\Services\AcademicGradeService;
use PDO;

class StudentController
{
    public function index(): string
    {
        $pdo = Database::getConnection();
        $user = Auth::user();

        $search = trim((string) ($_GET['q'] ?? ''));
        $prodiFilter = (int) ($_GET['prodi_id'] ?? 0);
        $statusFilter = trim((string) ($_GET['status'] ?? ''));

        if ($user['role_name'] === 'kaprodi' && !empty($user['head_study_program_id'])) {
            $prodiFilter = (int) $user['head_study_program_id'];
        }

        $sql = "SELECT s.*, u.username, u.email, u.full_name, u.is_active,
                       sp.code AS prodi_code, sp.name AS prodi_name,
                       u_adv.full_name AS advisor_name
                FROM students s
                INNER JOIN users u ON u.id = s.user_id
                INNER JOIN study_programs sp ON sp.id = s.study_program_id
                LEFT JOIN lecturers l ON l.id = s.advisor_lecturer_id
                LEFT JOIN users u_adv ON u_adv.id = l.user_id
                WHERE 1=1";
        $params = [];

        if ($search !== '') {
            $sql .= ' AND (s.nim LIKE :q1 OR u.full_name LIKE :q2 OR u.email LIKE :q3)';
            $params[':q1'] = "%$search%";
            $params[':q2'] = "%$search%";
            $params[':q3'] = "%$search%";
        }
        if ($prodiFilter > 0) {
            $sql .= ' AND s.study_program_id = :prodi_id';
            $params[':prodi_id'] = $prodiFilter;
        }
        if ($statusFilter !== '') {
            $sql .= ' AND s.status = :status';
            $params[':status'] = $statusFilter;
        }

        $sql .= ' ORDER BY s.entry_year DESC, s.nim ASC';
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        $students = $stmt->fetchAll();

        $prodis = $pdo->query('SELECT id, code, name FROM study_programs ORDER BY name')->fetchAll();

        return View::render('students/index', [
            'title' => 'Manajemen Data Mahasiswa',
            'students' => $students,
            'prodis' => $prodis,
            'filters' => [
                'q' => $search,
                'prodi_id' => $prodiFilter,
                'status' => $statusFilter,
            ],
        ]);
    }

    public function exportExcel(): void
    {
        $pdo = Database::getConnection();
        $user = Auth::user();
        $sql = "SELECT s.nim, u.full_name, sp.code AS prodi_code, sp.name AS prodi_name,
                       s.entry_year, s.current_semester, s.status, u.email, s.phone,
                       u_adv.full_name AS advisor_name
                FROM students s
                INNER JOIN users u ON u.id = s.user_id
                INNER JOIN study_programs sp ON sp.id = s.study_program_id
                LEFT JOIN lecturers l ON l.id = s.advisor_lecturer_id
                LEFT JOIN users u_adv ON u_adv.id = l.user_id";
        $params = [];
        if ($user['role_name'] === 'kaprodi' && !empty($user['head_study_program_id'])) {
            $sql .= ' WHERE s.study_program_id = :prodi_id';
            $params[':prodi_id'] = (int) $user['head_study_program_id'];
        }
        $sql .= ' ORDER BY s.nim ASC';
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        $rows = [];
        $no = 1;
        foreach ($stmt->fetchAll() as $r) {
            $rows[] = [
                $no++,
                $r['nim'],
                $r['full_name'],
                $r['prodi_code'] . ' - ' . $r['prodi_name'],
                (int) $r['entry_year'],
                (int) $r['current_semester'],
                strtoupper($r['status']),
                $r['advisor_name'] ?? '-',
                $r['email'],
                $r['phone'] ?? '-',
            ];
        }

        ExcelExporter::download(
            'Data_Mahasiswa_' . date('Ymd') . '.xlsx',
            'Data Mahasiswa',
            ['No', 'NIM', 'Nama Lengkap', 'Program Studi', 'Angkatan', 'Semester', 'Status', 'Dosen Wali', 'Email', 'Telepon'],
            $rows,
            ['LAPORAN DATA MAHASISWA - SIAKAD DIGITAL', 'Tanggal Cetak: ' . format_date_id(date('Y-m-d'))]
        );
    }

    public function create(): string
    {
        return $this->renderForm(null);
    }

    public function edit(string $id): string
    {
        $student = $this->findStudent((int) $id);
        if (!$student) {
            Flash::set('danger', 'Data mahasiswa tidak ditemukan.');
            redirect('/students');
        }
        return $this->renderForm($student);
    }

    public function show(string $id): string
    {
        $student = $this->findStudent((int) $id);
        if (!$student) {
            Flash::set('danger', 'Data mahasiswa tidak ditemukan.');
            redirect('/students');
        }

        $gradeService = new AcademicGradeService();
        $transcript = $gradeService->getTranscriptData((int) $id);

        return View::render('students/show', [
            'title' => 'Detail Mahasiswa - ' . $student['nim'],
            'student' => $student,
            'transcript' => $transcript,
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
        $student = $this->findStudent((int) $id);
        if (!$student) {
            Flash::set('danger', 'Data mahasiswa tidak ditemukan.');
            redirect('/students');
        }

        try {
            $pdo = Database::getConnection();
            $pdo->prepare('DELETE FROM users WHERE id = :id')->execute([':id' => $student['user_id']]);
            Flash::set('success', "Data mahasiswa {$student['nim']} ({$student['full_name']}) berhasil dihapus.");
        } catch (\Throwable $e) {
            Flash::set('danger', 'Mahasiswa tidak dapat dihapus karena masih memiliki riwayat transaksi akademik. Ubah status ke nonaktif.');
        }
        redirect('/students');
    }

    private function save(?int $id): void
    {
        $pdo = Database::getConnection();
        $existing = $id ? $this->findStudent($id) : null;
        if ($id && !$existing) {
            Flash::set('danger', 'Data mahasiswa tidak ditemukan.');
            redirect('/students');
        }

        $rules = [
            'nim' => 'required|min:5|max:30',
            'full_name' => 'required|min:3|max:150',
            'email' => 'required|email|max:120',
            'study_program_id' => 'required|int',
            'entry_year' => 'required|int|between:2010,2035',
            'current_semester' => 'required|int|between:1,14',
            'status' => 'required|in:aktif,cuti,lulus,nonaktif',
            'gender' => 'required|in:L,P',
        ];
        if (!$id) {
            $rules['password'] = 'required|min:6|max:100';
        } elseif (!empty($_POST['password'])) {
            $rules['password'] = 'min:6|max:100';
        }

        $validator = new Validator();
        $errors = $validator->validate($_POST, $rules, [
            'nim' => 'NIM',
            'full_name' => 'Nama Lengkap',
            'email' => 'Email',
            'study_program_id' => 'Program Studi',
            'entry_year' => 'Tahun Masuk',
            'current_semester' => 'Semester Saat Ini',
            'status' => 'Status',
            'gender' => 'Jenis Kelamin',
            'password' => 'Kata Sandi',
        ]);

        $nim = trim((string) ($_POST['nim'] ?? ''));
        $email = trim((string) ($_POST['email'] ?? ''));

        // Cek keunikan NIM, Username (=NIM), dan Email
        $stmtDupNim = $pdo->prepare('SELECT id FROM students WHERE nim = :nim' . ($id ? ' AND id <> :id' : ''));
        $paramsNim = [':nim' => $nim];
        if ($id) {
            $paramsNim[':id'] = $id;
        }
        $stmtDupNim->execute($paramsNim);
        if ($stmtDupNim->fetch()) {
            $errors['nim'] = 'NIM sudah terdaftar pada mahasiswa lain.';
        }

        $userId = $existing ? (int) $existing['user_id'] : null;
        $stmtDupUser = $pdo->prepare('SELECT id FROM users WHERE (email = :email OR username = :username)' . ($userId ? ' AND id <> :uid' : ''));
        $paramsUser = [':email' => $email, ':username' => $nim];
        if ($userId) {
            $paramsUser[':uid'] = $userId;
        }
        $stmtDupUser->execute($paramsUser);
        if ($stmtDupUser->fetch()) {
            $errors['email'] = 'Email atau username NIM sudah digunakan oleh akun lain.';
        }

        if (!empty($errors)) {
            Flash::setOld($_POST);
            Flash::setErrors($errors);
            redirect($id ? "/students/$id/edit" : '/students/create');
        }

        Database::transaction(function (PDO $pdo) use ($id, $existing, $nim, $email): void {
            $fullName = trim((string) $_POST['full_name']);
            $isActive = ($_POST['status'] === 'nonaktif') ? 0 : 1;

            if ($id === null) {
                $roleId = (int) $pdo->query("SELECT id FROM roles WHERE name = 'mahasiswa' LIMIT 1")->fetchColumn();
                $pdo->prepare(
                    'INSERT INTO users (role_id, username, email, password_hash, full_name, is_active)
                     VALUES (:role_id, :username, :email, :password_hash, :full_name, :is_active)'
                )->execute([
                    ':role_id' => $roleId,
                    ':username' => $nim,
                    ':email' => $email,
                    ':password_hash' => password_hash((string) $_POST['password'], PASSWORD_BCRYPT),
                    ':full_name' => $fullName,
                    ':is_active' => $isActive,
                ]);
                $newUserId = (int) $pdo->lastInsertId();

                $pdo->prepare(
                    'INSERT INTO students
                        (user_id, nim, study_program_id, advisor_lecturer_id, entry_year, current_semester, status, phone, address, gender, birth_date)
                     VALUES
                        (:user_id, :nim, :prodi_id, :advisor_id, :entry_year, :sem, :status, :phone, :address, :gender, :birth_date)'
                )->execute([
                    ':user_id' => $newUserId,
                    ':nim' => $nim,
                    ':prodi_id' => (int) $_POST['study_program_id'],
                    ':advisor_id' => !empty($_POST['advisor_lecturer_id']) ? (int) $_POST['advisor_lecturer_id'] : null,
                    ':entry_year' => (int) $_POST['entry_year'],
                    ':sem' => (int) $_POST['current_semester'],
                    ':status' => $_POST['status'],
                    ':phone' => trim((string) ($_POST['phone'] ?? '')) ?: null,
                    ':address' => trim((string) ($_POST['address'] ?? '')) ?: null,
                    ':gender' => $_POST['gender'],
                    ':birth_date' => !empty($_POST['birth_date']) ? $_POST['birth_date'] : null,
                ]);
            } else {
                $sqlUser = 'UPDATE users SET username = :username, email = :email, full_name = :full_name, is_active = :is_active';
                $paramsUser = [
                    ':username' => $nim,
                    ':email' => $email,
                    ':full_name' => $fullName,
                    ':is_active' => $isActive,
                    ':uid' => $existing['user_id'],
                ];
                if (!empty($_POST['password'])) {
                    $sqlUser .= ', password_hash = :password_hash';
                    $paramsUser[':password_hash'] = password_hash((string) $_POST['password'], PASSWORD_BCRYPT);
                }
                $sqlUser .= ' WHERE id = :uid';
                $pdo->prepare($sqlUser)->execute($paramsUser);

                $pdo->prepare(
                    'UPDATE students
                     SET nim = :nim, study_program_id = :prodi_id, advisor_lecturer_id = :advisor_id,
                         entry_year = :entry_year, current_semester = :sem, status = :status,
                         phone = :phone, address = :address, gender = :gender, birth_date = :birth_date
                     WHERE id = :id'
                )->execute([
                    ':nim' => $nim,
                    ':prodi_id' => (int) $_POST['study_program_id'],
                    ':advisor_id' => !empty($_POST['advisor_lecturer_id']) ? (int) $_POST['advisor_lecturer_id'] : null,
                    ':entry_year' => (int) $_POST['entry_year'],
                    ':sem' => (int) $_POST['current_semester'],
                    ':status' => $_POST['status'],
                    ':phone' => trim((string) ($_POST['phone'] ?? '')) ?: null,
                    ':address' => trim((string) ($_POST['address'] ?? '')) ?: null,
                    ':gender' => $_POST['gender'],
                    ':birth_date' => !empty($_POST['birth_date']) ? $_POST['birth_date'] : null,
                    ':id' => $id,
                ]);
            }
        });

        Flash::set('success', $id ? 'Data mahasiswa berhasil diperbarui.' : 'Data mahasiswa dan akun berhasil ditambahkan.');
        redirect('/students');
    }

    private function findStudent(int $id): ?array
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare(
            "SELECT s.*, u.username, u.email, u.full_name, u.is_active,
                    sp.code AS prodi_code, sp.name AS prodi_name, sp.degree_level, sp.faculty,
                    u_adv.full_name AS advisor_name, l.nidn AS advisor_nidn
             FROM students s
             INNER JOIN users u ON u.id = s.user_id
             INNER JOIN study_programs sp ON sp.id = s.study_program_id
             LEFT JOIN lecturers l ON l.id = s.advisor_lecturer_id
             LEFT JOIN users u_adv ON u_adv.id = l.user_id
             WHERE s.id = :id LIMIT 1"
        );
        $stmt->execute([':id' => $id]);
        return $stmt->fetch() ?: null;
    }

    private function renderForm(?array $student): string
    {
        $pdo = Database::getConnection();
        $prodis = $pdo->query('SELECT id, code, name FROM study_programs ORDER BY name')->fetchAll();
        $lecturers = $pdo->query(
            "SELECT l.id, l.nidn, u.full_name, sp.code AS prodi_code
             FROM lecturers l
             INNER JOIN users u ON u.id = l.user_id
             INNER JOIN study_programs sp ON sp.id = l.study_program_id
             WHERE l.status = 'aktif'
             ORDER BY u.full_name"
        )->fetchAll();

        return View::render('students/form', [
            'title' => $student ? 'Edit Data Mahasiswa' : 'Tambah Mahasiswa Baru',
            'student' => $student,
            'prodis' => $prodis,
            'lecturers' => $lecturers,
        ]);
    }
}
