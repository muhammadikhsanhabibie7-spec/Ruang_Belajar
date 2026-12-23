<?php

declare(strict_types=1);


/**
 * SIAKAD Digital — Politeknik LP3I Jakarta (Kampus Pengembangan)
 *
 * @author    Muhammad Ikhsan Habibie
 * @copyright Copyright (c) 2026 Muhammad Ikhsan Habibie. All Rights Reserved.
 * @license   Proprietary — Hak Cipta Dilindungi Undang-Undang.
 */
namespace App\Core;

use PDO;

class Auth
{
    public static function startSession(): void
    {
        if (session_status() === PHP_SESSION_ACTIVE) {
            return;
        }
        if (PHP_SAPI === 'cli' || headers_sent()) {
            if (!isset($_SESSION) || !is_array($_SESSION)) {
                $_SESSION = [];
            }
            return;
        }

        $config = require dirname(__DIR__, 2) . '/config/app.php';
        session_name($config['session_name']);
        session_set_cookie_params([
            'lifetime' => 0,
            'path' => '/',
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
        session_start();
    }

    public static function attempt(string $identifier, string $password, ?array $allowedRoles = null): array
    {
        self::startSession();
        $pdo = Database::getConnection();
        $cleanIdentifier = trim($identifier);

        $stmt = $pdo->prepare(
            'SELECT u.*, r.name AS role_name, r.display_name AS role_display_name
             FROM users u
             INNER JOIN roles r ON r.id = u.role_id
             LEFT JOIN students s ON s.user_id = u.id
             LEFT JOIN lecturers l ON l.user_id = u.id
             WHERE LOWER(u.username) = LOWER(:username)
                OR LOWER(u.email) = LOWER(:email)
                OR s.nim = :nim
                OR l.nidn = :nidn
             LIMIT 1'
        );
        $stmt->execute([
            ':username' => $cleanIdentifier,
            ':email' => $cleanIdentifier,
            ':nim' => $cleanIdentifier,
            ':nidn' => $cleanIdentifier,
        ]);
        $user = $stmt->fetch();

        if (!$user || !password_verify($password, $user['password_hash'])) {
            return ['ok' => false, 'message' => 'Identitas akun atau kata sandi tidak sesuai.'];
        }

        if ($allowedRoles !== null && !in_array($user['role_name'], $allowedRoles, true)) {
            return ['ok' => false, 'message' => 'Akses ditolak: akun ini tidak terdaftar pada portal login ini.'];
        }

        if ((int) $user['is_active'] !== 1) {
            return ['ok' => false, 'message' => 'Akun Anda sedang dinonaktifkan. Hubungi Administrator Ruang Belajar.'];
        }

        if (session_status() === PHP_SESSION_ACTIVE && !headers_sent()) {
            session_regenerate_id(true);
        }

        $pdo->prepare('UPDATE users SET last_login_at = NOW() WHERE id = :id')
            ->execute([':id' => $user['id']]);

        $_SESSION['auth_user_id'] = (int) $user['id'];
        unset($_SESSION['auth_user_cache']);
        self::refreshSessionProfile();

        return ['ok' => true, 'user' => self::user()];
    }

    public static function refreshSessionProfile(): ?array
    {
        self::startSession();
        $userId = $_SESSION['auth_user_id'] ?? null;
        if (!$userId) {
            return null;
        }

        $pdo = Database::getConnection();
        $stmt = $pdo->prepare(
            'SELECT u.id, u.role_id, u.username, u.email, u.full_name, u.is_active, u.last_login_at,
                    r.name AS role_name, r.display_name AS role_display_name,
                    l.id AS lecturer_id, l.nidn AS lecturer_nidn, l.study_program_id AS lecturer_prodi_id,
                    sp_head.id AS head_study_program_id, sp_head.name AS head_study_program_name,
                    s.id AS student_id, s.nim AS student_nim, s.study_program_id AS student_prodi_id,
                    s.current_semester AS student_semester, sp_mhs.name AS student_prodi_name
             FROM users u
             INNER JOIN roles r ON r.id = u.role_id
             LEFT JOIN lecturers l ON l.user_id = u.id
             LEFT JOIN study_programs sp_head ON sp_head.head_lecturer_id = l.id
             LEFT JOIN students s ON s.user_id = u.id
             LEFT JOIN study_programs sp_mhs ON sp_mhs.id = s.study_program_id
             WHERE u.id = :id AND u.is_active = 1
             LIMIT 1'
        );
        $stmt->execute([':id' => $userId]);
        $profile = $stmt->fetch();

        if (!$profile) {
            unset($_SESSION['auth_user_id'], $_SESSION['auth_user_cache']);
            return null;
        }

        $_SESSION['auth_user_cache'] = $profile;
        return $profile;
    }

    public static function user(): ?array
    {
        self::startSession();
        if (empty($_SESSION['auth_user_id'])) {
            return null;
        }
        return $_SESSION['auth_user_cache'] ?? self::refreshSessionProfile();
    }

    public static function check(): bool
    {
        return self::user() !== null;
    }

    public static function id(): ?int
    {
        $user = self::user();
        return $user ? (int) $user['id'] : null;
    }

    public static function role(): ?string
    {
        $user = self::user();
        return $user ? (string) $user['role_name'] : null;
    }

    public static function hasRole(string ...$roles): bool
    {
        $current = self::role();
        return $current !== null && in_array($current, $roles, true);
    }

    public static function logout(): void
    {
        self::startSession();
        $_SESSION = [];
        if (ini_get('session.use_cookies') && !headers_sent()) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params['path'],
                $params['domain'] ?? '',
                $params['secure'],
                $params['httponly']
            );
        }
        if (session_status() === PHP_SESSION_ACTIVE) {
            session_destroy();
        }
    }
}
