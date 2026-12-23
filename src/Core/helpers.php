<?php

declare(strict_types=1);


/**
 * SIAKAD Digital — Politeknik LP3I Jakarta (Kampus Pengembangan)
 *
 * @author    Muhammad Ikhsan Habibie
 * @copyright Copyright (c) 2026 Muhammad Ikhsan Habibie. All Rights Reserved.
 * @license   Proprietary — Hak Cipta Dilindungi Undang-Undang.
 */
use App\Core\Auth;
use App\Core\Csrf;
use App\Core\Flash;

if (!function_exists('e')) {
    function e(mixed $value): string
    {
        return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
    }
}

if (!function_exists('base_url')) {
    function base_url(): string
    {
        $scriptName = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '');
        $dir = str_replace('\\', '/', dirname($scriptName));
        $dir = rtrim($dir, '/');
        return ($dir === '' || $dir === '.' || $dir === '/') ? '' : $dir;
    }
}

if (!function_exists('url')) {
    function url(string $path = '/'): string
    {
        $normalized = '/' . ltrim($path, '/');
        return base_url() . $normalized;
    }
}

if (!function_exists('asset')) {
    function asset(string $path): string
    {
        return base_url() . '/assets/' . ltrim($path, '/');
    }
}

if (!function_exists('lp3i_logo_data_uri')) {
    function lp3i_logo_data_uri(bool $wide = true): string
    {
        $file = dirname(__DIR__, 2) . '/public/assets/images/' . ($wide ? 'logo-lp3i-wide.png' : 'logo-lp3i.png');
        if (!is_file($file)) {
            return '';
        }
        $bytes = file_get_contents($file);
        return $bytes !== false ? 'data:image/png;base64,' . base64_encode($bytes) : '';
    }
}

if (!function_exists('current_path')) {
    function current_path(): string
    {
        $uri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
        $base = base_url();
        if ($base !== '' && strncasecmp($uri, $base, strlen($base)) === 0) {
            $uri = substr($uri, strlen($base)) ?: '/';
        }
        $uri = '/' . ltrim($uri, '/');
        if ($uri === '/index.php') {
            return '/';
        }
        if (str_starts_with($uri, '/index.php/')) {
            return '/' . ltrim(substr($uri, strlen('/index.php')), '/');
        }
        return $uri;
    }
}

if (!function_exists('is_active_route')) {
    function is_active_route(string $prefix): string
    {
        $path = current_path();
        if ($prefix === '/dashboard' && ($path === '/' || $path === '/dashboard')) {
            return 'active';
        }
        return ($path === $prefix || str_starts_with($path, rtrim($prefix, '/') . '/')) ? 'active' : '';
    }
}

if (!function_exists('redirect')) {
    function redirect(string $path): never
    {
        $target = str_starts_with($path, 'http') ? $path : url($path);
        header('Location: ' . $target);
        exit;
    }
}

if (!function_exists('csrf_field')) {
    function csrf_field(): string
    {
        return Csrf::field();
    }
}

if (!function_exists('old')) {
    function old(string $key, mixed $default = ''): mixed
    {
        return Flash::old($key, $default);
    }
}

if (!function_exists('auth_user')) {
    function auth_user(): ?array
    {
        return Auth::user();
    }
}

if (!function_exists('format_date_id')) {
    function format_date_id(?string $date): string
    {
        if (!$date) {
            return '-';
        }
        $ts = strtotime($date);
        if ($ts === false) {
            return $date;
        }
        $months = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
        ];
        $m = (int) date('n', $ts);
        return date('d', $ts) . ' ' . ($months[$m] ?? '') . ' ' . date('Y', $ts);
    }
}

if (!function_exists('krs_status_badge')) {
    function krs_status_badge(string $status): string
    {
        return match ($status) {
            'draft' => '<span class="badge bg-secondary-subtle text-secondary-emphasis border border-secondary-subtle">Draft</span>',
            'submitted' => '<span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle">Menunggu Validasi</span>',
            'approved' => '<span class="badge bg-success-subtle text-success-emphasis border border-success-subtle">Disetujui</span>',
            'revision' => '<span class="badge bg-info-subtle text-info-emphasis border border-info-subtle">Perlu Revisi</span>',
            'rejected' => '<span class="badge bg-danger-subtle text-danger-emphasis border border-danger-subtle">Ditolak</span>',
            default => '<span class="badge bg-secondary">' . e($status) . '</span>',
        };
    }
}

if (!function_exists('attendance_status_badge')) {
    function attendance_status_badge(string $status): string
    {
        return match ($status) {
            'present' => '<span class="badge bg-success-subtle text-success-emphasis">Hadir</span>',
            'excused' => '<span class="badge bg-info-subtle text-info-emphasis">Izin</span>',
            'sick' => '<span class="badge bg-warning-subtle text-warning-emphasis">Sakit</span>',
            'absent' => '<span class="badge bg-danger-subtle text-danger-emphasis">Alpa</span>',
            default => '<span class="badge bg-secondary">' . e($status) . '</span>',
        };
    }
}

if (!function_exists('lang_t')) {
    function lang_t(string $key, ?string $fallback = null): string
    {
        return \App\Core\Lang::t($key, $fallback);
    }
}

if (!function_exists('rb_lang_switcher')) {
    function rb_lang_switcher(bool $onDark = true): string
    {
        $curr = \App\Core\Lang::current();
        $langs = \App\Core\Lang::languages();
        $curMeta = $langs[$curr] ?? $langs['id'];
        $btnStyle = $onDark
            ? 'background:rgba(255,255,255,0.12);border:1px solid rgba(255,255,255,0.28);color:#fff;'
            : 'background:#f8fafc;border:1px solid #cbd5e1;color:#0f172a;';

        $currPath = current_path();
        $qs = (string) ($_SERVER['QUERY_STRING'] ?? '');
        $nextTarget = $currPath . ($qs !== '' ? '?' . $qs : '');

        $items = '';
        foreach ($langs as $code => $meta) {
            $active = $code === $curr ? ' active fw-bold' : '';
            $switchUrl = url('/lang/' . $code) . '?next=' . rawurlencode($nextTarget);
            $items .= '<li><a class="dropdown-item d-flex justify-content-between align-items-center gap-3' . $active . '" href="' . e($switchUrl) . '">'
                . '<span>' . e($meta['name']) . '</span>'
                . '<span class="badge bg-light text-dark border">' . e($meta['short']) . '</span>'
                . '</a></li>';
        }

        return '<div class="dropdown d-inline-block">'
            . '<button class="btn btn-sm dropdown-toggle rounded-pill px-2 px-md-3 fw-bold d-inline-flex align-items-center gap-1" type="button" data-bs-toggle="dropdown" aria-expanded="false" style="' . $btnStyle . 'font-size:0.8rem;">'
            . '<i class="bi bi-globe2"></i><span>' . e($curMeta['short']) . '</span>'
            . '</button>'
            . '<ul class="dropdown-menu dropdown-menu-end shadow-lg border-0 rounded-4 p-2" style="min-width:190px;">'
            . $items
            . '</ul></div>';
    }
}

if (!function_exists('rb_brand_logo')) {
    /**
     * Render clean modern vector logo Ruang Belajar (NO "RB" box!).
     */
    function rb_brand_logo(bool $onDark = true, string $subtitle = 'UP SKILLING & LMS', int $iconSize = 36): string
    {
        $titleColor = $onDark ? '#ffffff' : '#0c1f5c';
        $subColor   = $onDark ? '#93c5fd' : '#64748b';
        $uid        = 'rbg' . substr(md5($subtitle . ($onDark ? 'd' : 'l') . $iconSize), 0, 6);
        $svg = '<svg width="' . $iconSize . '" height="' . $iconSize . '" viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg" class="rb-logo-svg flex-shrink-0" aria-hidden="true">'
            . '<defs>'
            . '<linearGradient id="' . $uid . 'a" x1="2" y1="2" x2="38" y2="38" gradientUnits="userSpaceOnUse"><stop stop-color="#38BDF8"/><stop offset="0.55" stop-color="#3B82F6"/><stop offset="1" stop-color="#6366F1"/></linearGradient>'
            . '<linearGradient id="' . $uid . 'b" x1="24" y1="4" x2="36" y2="16" gradientUnits="userSpaceOnUse"><stop stop-color="#FDE047"/><stop offset="1" stop-color="#F59E0B"/></linearGradient>'
            . '</defs>'
            . '<rect x="2" y="2" width="36" height="36" rx="11" fill="url(#' . $uid . 'a)"/>'
            . '<path d="M9.5 14.5C13.2 13.4 17 14.2 19.3 16.5V28.5C16.8 26.5 13.1 25.9 9.5 26.8V14.5Z" fill="#FFFFFF" fill-opacity="0.95"/>'
            . '<path d="M30.5 14.5C26.8 13.4 23 14.2 20.7 16.5V28.5C23.2 26.5 26.9 25.9 30.5 26.8V14.5Z" fill="#E0F2FE"/>'
            . '<path d="M29.5 6.5L30.8 9.7L34 11L30.8 12.3L29.5 15.5L28.2 12.3L25 11L28.2 9.7L29.5 6.5Z" fill="url(#' . $uid . 'b)"/>'
            . '</svg>';

        $subHtml = $subtitle !== ''
            ? '<span style="display:block;font-family:\'DM Sans\',sans-serif;font-size:0.63rem;font-weight:700;letter-spacing:1.3px;text-transform:uppercase;color:' . $subColor . ';line-height:1.1;margin-top:2px;">' . e($subtitle) . '</span>'
            : '';

        return '<span class="d-inline-flex align-items-center gap-2 rb-brand-wrap">'
            . $svg
            . '<span class="lh-1">'
            . '<span style="display:block;font-family:\'Playfair Display\',Georgia,serif;font-size:1.26rem;font-weight:800;color:' . $titleColor . ';letter-spacing:0.2px;">Ruang Belajar</span>'
            . $subHtml
            . '</span></span>';
    }
}

if (!function_exists('role_label_badge')) {
    function role_label_badge(string $roleName): string
    {
        return match ($roleName) {
            'admin_akademik' => '<span class="badge rounded-pill text-bg-primary">Administrator</span>',
            'kaprodi' => '<span class="badge rounded-pill text-bg-indigo" style="background:#5b21b6;color:#fff;">Kepala Akademi</span>',
            'dosen' => '<span class="badge rounded-pill text-bg-success">Tutor / Mentor</span>',
            'mahasiswa' => '<span class="badge rounded-pill text-bg-info text-dark">Peserta</span>',
            default => '<span class="badge rounded-pill text-bg-secondary">' . e($roleName) . '</span>',
        };
    }
}

if (!function_exists('rb_tier_badge')) {
    function rb_tier_badge(?string $tierCode, ?string $tierLabel = null): string
    {
        $tc = strtoupper(trim((string) $tierCode));
        $tl = strtolower(trim((string) $tierLabel));
        if ($tc === 'T1-SP' || $tc === 'T1' || str_contains($tl, 'self')) {
            return '<span class="badge rounded-pill fw-bold" style="background:#e0f2fe;color:#0369a1;border:1px solid #7dd3fc;"><i class="bi bi-play-circle-fill me-1"></i>T1 &bull; Self-Paced</span>';
        }
        if ($tc === 'T3-MNT' || $tc === 'T3' || str_contains($tl, 'mentor')) {
            return '<span class="badge rounded-pill fw-bold text-white" style="background:linear-gradient(135deg,#7c3aed,#6d28d9);border:1px solid #5b21b6;"><i class="bi bi-gem me-1"></i>T3 &bull; Mentoring Kelas Kecil</span>';
        }
        return '<span class="badge rounded-pill fw-bold" style="background:#fef3c7;color:#92400e;border:1px solid #fcd34d;"><i class="bi bi-camera-video-fill me-1"></i>T2 &bull; Standard + Live</span>';
    }
}
