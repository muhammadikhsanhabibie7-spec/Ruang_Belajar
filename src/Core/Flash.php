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

class Flash
{
    public static function set(string $type, string $message): void
    {
        Auth::startSession();
        $_SESSION['_flash'][] = ['type' => $type, 'message' => $message];
    }

    public static function pullAll(): array
    {
        Auth::startSession();
        $messages = $_SESSION['_flash'] ?? [];
        unset($_SESSION['_flash']);
        return $messages;
    }

    public static function setOld(array $input): void
    {
        Auth::startSession();
        unset($input['password'], $input['confirm_password'], $input['password_confirmation'], $input['_csrf_token']);
        $_SESSION['_old'] = $input;
    }

    public static function old(string $key, mixed $default = ''): mixed
    {
        Auth::startSession();
        return $_SESSION['_old'][$key] ?? $default;
    }

    public static function clearOld(): void
    {
        Auth::startSession();
        unset($_SESSION['_old']);
    }

    public static function setErrors(array $errors): void
    {
        Auth::startSession();
        $_SESSION['_errors'] = $errors;
    }

    public static function pullErrors(): array
    {
        Auth::startSession();
        $errors = $_SESSION['_errors'] ?? [];
        unset($_SESSION['_errors']);
        return $errors;
    }
}
