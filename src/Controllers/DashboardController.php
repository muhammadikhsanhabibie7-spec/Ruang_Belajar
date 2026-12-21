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
use App\Core\View;
use App\Services\DashboardService;

class DashboardController
{
    public function index(): string
    {
        $user = Auth::user();
        $service = new DashboardService();
        $data = $service->getDashboardData($user);

        $role = (string) ($user['role_name'] ?? '');
        $title = match ($role) {
            'mahasiswa' => 'Beranda Belajar Peserta',
            'dosen' => 'Beranda Tutor & Mentor',
            'kaprodi' => 'Beranda Kepala Akademi',
            'admin_akademik' => 'Beranda Administrator',
            default => 'Beranda Belajar',
        };

        return View::render('dashboard/index', [
            'title' => $title,
            'data' => $data,
        ]);
    }
}
