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

class AuthController
{
    private function portalConfig(string $portal): array
    {
        return match ($portal) {
            'dosen' => [
                'portal' => 'dosen',
                'title' => 'Portal Tutor & Mentor - Ruang Belajar',
                'badge' => 'PORTAL TUTOR & MENTOR • UP SKILLING',
                'headline' => 'Portal Pengajaran UP SKILLING, Tugas Mandiri & E-Sertifikat',
                'subtext' => 'Sistem khusus Tutor & Mentor Ruang Belajar untuk mengelola kelas UP SKILLING, unggah materi & rekaman pelajaran, menilai Tugas Mandiri per pertemuan, serta menerbitkan Sertifikat Kompetensi Digital.',
                'form_title' => 'Masuk Portal Tutor & Mentor',
                'form_sub' => 'Gunakan ID Tutor, Username, atau Email terdaftar Anda.',
                'id_label' => 'ID Tutor / Username / Email',
                'id_placeholder' => 'Contoh: dosen1 / mentor_ak / budi.santoso@ruangbelajar.id',
                'action' => '/login/dosen',
                'gradient' => 'linear-gradient(155deg,#064e3b 0%,#0f766e 58%,#0f172a 100%)',
                'accent_border' => '#0f766e',
                'btn_bg' => '#0f766e',
                'btn_border' => '#115e59',
                'btn_label' => 'Masuk Portal Tutor & Mentor',
                'highlights' => [
                    'Upload Modul Praktik (PDF, Word, Excel), Video & Rekaman Pelajaran',
                    'Penilaian Tugas Mandiri per Pertemuan yang Masuk ke Sertifikat Digital',
                    'Kelola Pendaftar 1. Seminar & 2. Workshop serta Pengiriman E-Sertifikat Gmail',
                ],
                'allow_register' => true,
                'register_url' => '/register?role=dosen',
                'register_label' => 'Registrasi Akun Tutor / Mentor Baru',
                'register_desc' => 'Tutor atau praktisi baru dapat mendaftar akun pengajaran secara mandiri.',
                'allowed_roles' => ['dosen', 'kaprodi'],
            ],
            'admin' => [
                'portal' => 'admin',
                'title' => 'Portal Administrator - Ruang Belajar',
                'badge' => 'RESTRICTED ACCESS • ADMIN UP SKILLING',
                'headline' => 'Sistem Administrasi Akademi Nonformal & Workshop Terpusat',
                'subtext' => 'Akses internal khusus Administrator Ruang Belajar untuk mengelola peserta 40 kursus UP SKILLING, tim tutor, pendaftar Seminar & Workshop (Gmail E-Sertifikat), dan penjadwalan kelas.',
                'form_title' => 'Masuk Portal Administrator',
                'form_sub' => 'Akses terbatas khusus pengelola / Administrator sistem Ruang Belajar.',
                'id_label' => 'Username / Email Administrator',
                'id_placeholder' => 'Masukkan Username atau Email Administrator',
                'action' => '/login/admin',
                'gradient' => 'linear-gradient(155deg,#0f172a 0%,#1e293b 58%,#450a0a 100%)',
                'accent_border' => '#b91c1c',
                'btn_bg' => '#1e293b',
                'btn_border' => '#0f172a',
                'btn_label' => 'Masuk Portal Administrator',
                'highlights' => [
                    'Monitoring Pendaftaran 40 Kursus UP SKILLING (IT, Bisnis, Akuntansi)',
                    'Kelola Pendaftar 1. Seminar & 2. Workshop + Status Kirim E-Sertifikat Gmail',
                    'Manajemen Peserta, Tutor, Jadwal Live Webinar & Sertifikat Digital PDF',
                ],
                'allow_register' => false,
                'register_url' => '',
                'register_label' => '',
                'register_desc' => '',
                'allowed_roles' => ['admin_akademik'],
            ],
            default => [
                'portal' => 'mahasiswa',
                'title' => 'Portal Peserta UP SKILLING & LMS - Ruang Belajar',
                'badge' => 'PORTAL PESERTA • UP SKILLING ACADEMY',
                'headline' => 'Ruang Belajar Nonformal & Kelas Interaktif UP SKILLING',
                'subtext' => 'Masuk ke ruang kelas interaktif Anda untuk mengikuti sesi Live Webinar, memutar Rekaman Pelajaran, menyelesaikan Tugas Mandiri per pertemuan, dan mengunduh Sertifikat Kompetensi Digital.',
                'form_title' => 'Masuk Portal Peserta',
                'form_sub' => 'Gunakan Username, ID Peserta, atau Email yang Anda daftarkan.',
                'id_label' => 'ID Peserta / Username / Email',
                'id_placeholder' => 'Contoh: 202401001 atau ahmad.rizky@peserta.ruangbelajar.id',
                'action' => '/login/mahasiswa',
                'gradient' => 'linear-gradient(155deg,#070e33 0%,#0c1f5c 58%,#0f4c81 100%)',
                'accent_border' => '#1d4ed8',
                'btn_bg' => '#16a34a',
                'btn_border' => '#15803d',
                'btn_label' => 'Masuk Portal Belajar',
                'highlights' => [
                    'Ruang Kelas Interaktif ala Kodland (Ramah Kids Coding & Profesional)',
                    'Modul Praktik, Rekaman Pelajaran 24/7 & Live Webinar Tutor',
                    'Nilai Tugas Mandiri per Pertemuan Otomatis Masuk Sertifikat Digital PDF',
                ],
                'allow_register' => true,
                'register_url' => '/beli-paket',
                'register_label' => 'Daftar Kursus UP SKILLING Sekarang',
                'register_desc' => 'Belum terdaftar? Pilih 1 dari 40 kursus UP SKILLING (IT, Bisnis, Akuntansi) untuk mengaktifkan akun portal belajar Anda.',
                'allowed_roles' => ['mahasiswa'],
            ],
        };
    }

    public function showLogin(): string
    {
        return $this->showMahasiswaLogin();
    }

    public function showMahasiswaLogin(): string
    {
        return $this->renderPortalLogin('mahasiswa');
    }

    public function showDosenLogin(): string
    {
        return $this->renderPortalLogin('dosen');
    }

    public function showAdminLogin(): string
    {
        return $this->renderPortalLogin('admin');
    }

    private function renderPortalLogin(string $portal): string
    {
        if (Auth::check()) {
            redirect('/dashboard');
        }
        $cfg = $this->portalConfig($portal);
        return View::render('auth/login', [
            'title' => $cfg['title'],
            'portalCfg' => $cfg,
        ], 'auth');
    }

    public function login(): void
    {
        $this->processPortalLogin('mahasiswa');
    }

    public function loginMahasiswa(): void
    {
        $this->processPortalLogin('mahasiswa');
    }

    public function loginDosen(): void
    {
        $this->processPortalLogin('dosen');
    }

    public function loginAdmin(): void
    {
        $this->processPortalLogin('admin');
    }

    private function processPortalLogin(string $portal): void
    {
        $cfg = $this->portalConfig($portal);
        $identifier = trim((string) ($_POST['identifier'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');

        $validator = new Validator();
        $errors = $validator->validate($_POST, [
            'identifier' => 'required',
            'password' => 'required',
        ], [
            'identifier' => $cfg['id_label'],
            'password' => 'Kata Sandi',
        ]);

        if (!empty($errors)) {
            Flash::setOld($_POST);
            Flash::setErrors($errors);
            redirect($cfg['action']);
        }

        // Auto-detect semua role aktif dari portal login mana pun agar akun valid tidak terblokir karena beda URL login
        $result = Auth::attempt($identifier, $password, null);
        if (!$result['ok']) {
            Flash::setOld($_POST);
            Flash::set('danger', $result['message']);
            redirect($cfg['action']);
        }

        $user = $result['user'];
        Flash::set('success', 'Selamat datang kembali, ' . $user['full_name'] . ' (' . $user['role_display_name'] . ').');
        redirect('/dashboard');
    }

    public function showRegister(): string
    {
        if (Auth::check()) {
            redirect('/dashboard');
        }
        $pdo = Database::getConnection();
        $studyPrograms = $pdo->query('SELECT id, code, name, degree_level FROM study_programs ORDER BY name ASC')->fetchAll();
        $reqRole = ($_GET['role'] ?? 'mahasiswa') === 'dosen' ? 'dosen' : 'mahasiswa';

        return View::render('auth/register', [
            'title' => 'Registrasi Akun Baru - Ruang Belajar UP SKILLING',
            'studyPrograms' => $studyPrograms,
            'defaultRole' => $reqRole,
        ], 'auth');
    }

    public function register(): void
    {
        if (Auth::check()) {
            redirect('/dashboard');
        }

        $roleType = trim((string) ($_POST['role_type'] ?? 'mahasiswa'));
        $fullName = trim((string) ($_POST['full_name'] ?? ''));
        $identityNumber = trim((string) ($_POST['identity_number'] ?? ''));
        $username = trim((string) ($_POST['username'] ?? ''));
        $email = trim((string) ($_POST['email'] ?? ''));
        $studyProgramId = (int) ($_POST['study_program_id'] ?? 0);
        $entryYear = (int) ($_POST['entry_year'] ?? date('Y'));
        $password = (string) ($_POST['password'] ?? '');
        $confirmPassword = (string) ($_POST['confirm_password'] ?? '');

        $validator = new Validator();
        $errors = $validator->validate($_POST, [
            'role_type' => 'required',
            'full_name' => 'required|min:3|max:150',
            'identity_number' => 'required|min:5|max:30',
            'username' => 'required|min:4|max:60',
            'email' => 'required|email|max:120',
            'study_program_id' => 'required',
            'password' => 'required|min:6|max:100',
            'confirm_password' => 'required',
        ], [
            'role_type' => 'Peran Akun',
            'full_name' => 'Nama Lengkap',
            'identity_number' => $roleType === 'dosen' ? 'ID Tutor' : 'ID Peserta',
            'username' => 'Username',
            'email' => 'Email Aktif',
            'study_program_id' => 'Akademi / Jalur Skill',
            'password' => 'Kata Sandi',
            'confirm_password' => 'Konfirmasi Kata Sandi',
        ]);

        if (!in_array($roleType, ['mahasiswa', 'dosen'], true)) {
            $errors['role_type'] = 'Peran pendaftaran hanya tersedia untuk Peserta atau Tutor.';
        }
        if ($password !== $confirmPassword) {
            $errors['confirm_password'] = 'Konfirmasi kata sandi tidak sama.';
        }
        if ($roleType === 'mahasiswa' && ($entryYear < 2015 || $entryYear > ((int) date('Y') + 1))) {
            $errors['entry_year'] = 'Tahun bergabung tidak valid.';
        }

        $pdo = Database::getConnection();

        if ($studyProgramId <= 0) {
            $errors['study_program_id'] = 'Akademi / Jalur Skill wajib dipilih.';
        } else {
            $spStmt = $pdo->prepare('SELECT id FROM study_programs WHERE id = :id LIMIT 1');
            $spStmt->execute([':id' => $studyProgramId]);
            if (!$spStmt->fetch()) {
                $errors['study_program_id'] = 'Akademi / Jalur Skill tidak ditemukan.';
            }
        }

        if ($username !== '') {
            $uStmt = $pdo->prepare('SELECT id FROM users WHERE username = :u LIMIT 1');
            $uStmt->execute([':u' => $username]);
            if ($uStmt->fetch()) {
                $errors['username'] = 'Username sudah terdaftar. Gunakan username lain.';
            }
        }

        if ($email !== '') {
            $eStmt = $pdo->prepare('SELECT id FROM users WHERE email = :e LIMIT 1');
            $eStmt->execute([':e' => $email]);
            if ($eStmt->fetch()) {
                $errors['email'] = 'Email sudah digunakan oleh akun lain.';
            }
        }

        if ($identityNumber !== '') {
            if ($roleType === 'mahasiswa') {
                $idStmt = $pdo->prepare('SELECT id FROM students WHERE nim = :nim LIMIT 1');
                $idStmt->execute([':nim' => $identityNumber]);
                if ($idStmt->fetch()) {
                    $errors['identity_number'] = 'ID Peserta sudah terdaftar pada sistem.';
                }
            } elseif ($roleType === 'dosen') {
                $idStmt = $pdo->prepare('SELECT id FROM lecturers WHERE nidn = :nidn LIMIT 1');
                $idStmt->execute([':nidn' => $identityNumber]);
                if ($idStmt->fetch()) {
                    $errors['identity_number'] = 'ID Tutor sudah terdaftar pada sistem.';
                }
            }
        }

        if (!empty($errors)) {
            Flash::setOld($_POST);
            Flash::setErrors($errors);
            redirect('/register?role=' . ($roleType === 'dosen' ? 'dosen' : 'mahasiswa'));
        }

        $roleStmt = $pdo->prepare('SELECT id FROM roles WHERE name = :name LIMIT 1');
        $roleStmt->execute([':name' => $roleType]);
        $roleId = (int) $roleStmt->fetchColumn();
        if ($roleId <= 0) {
            Flash::set('danger', 'Data peran pengguna belum tersedia.');
            redirect('/register');
        }

        try {
            $pdo->beginTransaction();

            $insUser = $pdo->prepare(
                'INSERT INTO users (role_id, username, email, password_hash, full_name, is_active)
                 VALUES (:role_id, :username, :email, :password_hash, :full_name, 1)'
            );
            $insUser->execute([
                ':role_id' => $roleId,
                ':username' => $username,
                ':email' => $email,
                ':password_hash' => password_hash($password, PASSWORD_BCRYPT),
                ':full_name' => $fullName,
            ]);
            $newUserId = (int) $pdo->lastInsertId();

            if ($roleType === 'mahasiswa') {
                $advStmt = $pdo->prepare(
                    'SELECT id FROM lecturers WHERE study_program_id = :sp AND status = "aktif" ORDER BY id ASC LIMIT 1'
                );
                $advStmt->execute([':sp' => $studyProgramId]);
                $advisorId = $advStmt->fetchColumn();

                $insStu = $pdo->prepare(
                    'INSERT INTO students (user_id, nim, study_program_id, advisor_lecturer_id, entry_year, current_semester, status)
                     VALUES (:user_id, :nim, :sp_id, :advisor_id, :entry_year, 1, "aktif")'
                );
                $insStu->execute([
                    ':user_id' => $newUserId,
                    ':nim' => $identityNumber,
                    ':sp_id' => $studyProgramId,
                    ':advisor_id' => $advisorId !== false ? (int) $advisorId : null,
                    ':entry_year' => $entryYear,
                ]);
            } else {
                $insLec = $pdo->prepare(
                    'INSERT INTO lecturers (user_id, nidn, study_program_id, academic_rank, status)
                     VALUES (:user_id, :nidn, :sp_id, :rank, "aktif")'
                );
                $insLec->execute([
                    ':user_id' => $newUserId,
                    ':nidn' => $identityNumber,
                    ':sp_id' => $studyProgramId,
                    ':rank' => 'Tutor Praktisi',
                ]);
            }

            $pdo->commit();
        } catch (\Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            Flash::setOld($_POST);
            Flash::set('danger', 'Gagal menyimpan registrasi: ' . $e->getMessage());
            redirect('/register?role=' . ($roleType === 'dosen' ? 'dosen' : 'mahasiswa'));
        }

        $targetLogin = $roleType === 'dosen' ? '/login/dosen' : '/login/mahasiswa';
        Flash::set('success', 'Registrasi akun berhasil! Silakan masuk melalui portal login Anda.');
        redirect($targetLogin);
    }

    public function logout(): void
    {
        $role = Auth::role();
        $target = match ($role) {
            'admin_akademik' => '/login/admin',
            'dosen', 'kaprodi' => '/login/dosen',
            default => '/login/mahasiswa',
        };
        Auth::logout();
        Flash::set('info', 'Anda telah keluar dari sistem.');
        redirect($target);
    }

    public function profile(): string
    {
        $user = Auth::user();
        return View::render('auth/profile', [
            'title' => 'Profil & Keamanan Akun',
            'user' => $user,
        ]);
    }

    public function updatePassword(): void
    {
        $user = Auth::user();
        $current = (string) ($_POST['current_password'] ?? '');
        $newPass = (string) ($_POST['new_password'] ?? '');
        $confirm = (string) ($_POST['confirm_password'] ?? '');

        $validator = new Validator();
        $errors = $validator->validate($_POST, [
            'current_password' => 'required',
            'new_password' => 'required|min:6|max:100',
            'confirm_password' => 'required',
        ], [
            'current_password' => 'Kata Sandi Saat Ini',
            'new_password' => 'Kata Sandi Baru',
            'confirm_password' => 'Konfirmasi Kata Sandi Baru',
        ]);

        if ($newPass !== $confirm) {
            $errors['confirm_password'] = 'Konfirmasi kata sandi baru tidak sama.';
        }

        if (!empty($errors)) {
            Flash::setErrors($errors);
            redirect('/profile');
        }

        $pdo = Database::getConnection();
        $stmt = $pdo->prepare('SELECT password_hash FROM users WHERE id = :id LIMIT 1');
        $stmt->execute([':id' => $user['id']]);
        $row = $stmt->fetch();

        if (!$row || !password_verify($current, $row['password_hash'])) {
            Flash::set('danger', 'Kata sandi saat ini tidak sesuai.');
            redirect('/profile');
        }

        $pdo->prepare('UPDATE users SET password_hash = :hash WHERE id = :id')->execute([
            ':hash' => password_hash($newPass, PASSWORD_BCRYPT),
            ':id' => $user['id'],
        ]);

        Flash::set('success', 'Kata sandi akun berhasil diperbarui.');
        redirect('/profile');
    }
}
