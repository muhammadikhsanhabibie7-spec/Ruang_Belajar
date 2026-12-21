<?php

declare(strict_types=1);

/**
 * SIAKAD Digital — Politeknik LP3I Jakarta (Kampus Pengembangan)
 *
 * @author    Muhammad Ikhsan Habibie
 * @copyright Copyright (c) 2026 Muhammad Ikhsan Habibie. All Rights Reserved.
 */
namespace App\Services;

use App\Core\Database;
use DateTimeImmutable;
use DateTimeInterface;

class ElearningService
{
    private const DAY_MAP = [
        1 => 'Senin',
        2 => 'Selasa',
        3 => 'Rabu',
        4 => 'Kamis',
        5 => 'Jumat',
        6 => 'Sabtu',
        7 => 'Minggu',
    ];

    public function getIndonesianDay(?DateTimeInterface $now = null): string
    {
        $dt = $now ?? new DateTimeImmutable('now');
        $iso = (int) $dt->format('N');
        return self::DAY_MAP[$iso] ?? 'Senin';
    }

    /**
     * Mengecek apakah hari & jam saat ini sesuai dengan jadwal perkuliahan kelas.
     * Dosen/Kaprodi/Admin selalu dapat masuk; Mahasiswa dapat masuk saat jadwal berlangsung
     * atau jika kelas dibuka fleksibel oleh dosen (elearning_open_anytime = 1).
     */
    public function checkScheduleAccess(array $schedule, array $user, ?DateTimeInterface $now = null): array
    {
        $dt = $now ?? new DateTimeImmutable('now');
        $todayName = $this->getIndonesianDay($dt);
        $nowTime = $dt->format('H:i:s');

        $startTime = (string) ($schedule['start_time'] ?? '00:00:00');
        $endTime = (string) ($schedule['end_time'] ?? '23:59:59');
        $dayOfWeek = (string) ($schedule['day_of_week'] ?? '');

        $isInSchedule = ($dayOfWeek === $todayName) && ($nowTime >= $startTime && $nowTime <= $endTime);
        $openAnytime = (int) ($schedule['elearning_open_anytime'] ?? 1) === 1;
        $role = (string) ($user['role_name'] ?? '');

        $scheduleLabel = $dayOfWeek . ', ' . substr($startTime, 0, 5) . ' - ' . substr($endTime, 0, 5) . ' WIB';

        if (in_array($role, ['admin_akademik', 'kaprodi', 'dosen'], true)) {
            return [
                'allowed' => true,
                'is_in_schedule' => $isInSchedule,
                'open_anytime' => $openAnytime,
                'badge_class' => $isInSchedule ? 'bg-success' : 'bg-primary',
                'badge_text' => $isInSchedule ? 'Sedang Berlangsung' : ($openAnytime ? 'Kelola E-Learning' : 'Kunci Jadwal Aktif'),
                'schedule_label' => $scheduleLabel,
                'reason' => '',
            ];
        }

        if ($isInSchedule) {
            return [
                'allowed' => true,
                'is_in_schedule' => true,
                'open_anytime' => $openAnytime,
                'badge_class' => 'bg-success',
                'badge_text' => 'Sedang Berlangsung',
                'schedule_label' => $scheduleLabel,
                'reason' => '',
            ];
        }

        if ($openAnytime) {
            return [
                'allowed' => true,
                'is_in_schedule' => false,
                'open_anytime' => true,
                'badge_class' => 'bg-primary',
                'badge_text' => 'Masuk E-Learning',
                'schedule_label' => $scheduleLabel,
                'reason' => '',
            ];
        }

        return [
            'allowed' => false,
            'is_in_schedule' => false,
            'open_anytime' => false,
            'badge_class' => 'bg-secondary',
            'badge_text' => 'Sesuai Jadwal (Terkunci)',
            'schedule_label' => $scheduleLabel,
            'reason' => "Portal pembelajaran online kelas ini hanya dapat dibuka pada hari {$scheduleLabel}. Saat ini ({$todayName}, " . $dt->format('H:i') . " WIB) di luar jadwal perkuliahan.",
        ];
    }

    /**
     * Menghitung batas efektif tugas/formatif (deadline utama + waktu tambahan dari dosen).
     */
    public function getAssignmentTimeStatus(array $assignment, ?DateTimeInterface $now = null): array
    {
        $dt = $now ?? new DateTimeImmutable('now');
        $nowTs = $dt->getTimestamp();

        $baseDeadline = (string) $assignment['deadline_at'];
        $extDeadline = !empty($assignment['extended_deadline_at']) ? (string) $assignment['extended_deadline_at'] : null;

        $baseTs = strtotime($baseDeadline) ?: $nowTs;
        $extTs = $extDeadline ? (strtotime($extDeadline) ?: null) : null;

        $hasExtension = ($extTs !== null && $extTs > $baseTs);
        $effectiveDeadline = $hasExtension ? $extDeadline : $baseDeadline;
        $effectiveTs = $hasExtension ? $extTs : $baseTs;

        $isOpen = $nowTs <= $effectiveTs;
        $inExtensionWindow = $hasExtension && ($nowTs > $baseTs) && ($nowTs <= $extTs);

        if (!$isOpen) {
            $remaining = 'Batas waktu pengumpulan telah berakhir';
            $statusLabel = 'Ditutup (Waktu Habis)';
            $badgeClass = 'bg-danger';
        } else {
            $diff = max(0, $effectiveTs - $nowTs);
            $days = intdiv($diff, 86400);
            $hours = intdiv($diff % 86400, 3600);
            $mins = intdiv($diff % 3600, 60);
            if ($days > 0) {
                $remaining = "{$days} hari {$hours} jam lagi";
            } elseif ($hours > 0) {
                $remaining = "{$hours} jam {$mins} menit lagi";
            } else {
                $remaining = max(1, $mins) . ' menit lagi';
            }

            if ($inExtensionWindow) {
                $statusLabel = 'Waktu Tambahan Aktif';
                $badgeClass = 'bg-warning text-dark';
            } elseif ($hasExtension) {
                $statusLabel = 'Terbuka (+ Waktu Tambahan)';
                $badgeClass = 'bg-info text-dark';
            } else {
                $statusLabel = 'Terbuka';
                $badgeClass = 'bg-success';
            }
        }

        return [
            'is_open' => $isOpen,
            'has_extension' => $hasExtension,
            'in_extension_window' => $inExtensionWindow,
            'base_deadline' => $baseDeadline,
            'extended_deadline' => $extDeadline,
            'effective_deadline' => $effectiveDeadline,
            'remaining_text' => $remaining,
            'status_label' => $statusLabel,
            'badge_class' => $badgeClass,
        ];
    }

    public function parseVideoUrl(?string $url): array
    {
        $url = trim((string) $url);
        if ($url === '') {
            return ['type' => 'none', 'embed' => null, 'raw' => ''];
        }
        // Adopsi pola config/youtube.php (watch?v=, embed/, shorts/, live/, youtu.be/)
        $pattern = '~(?:youtube\.com/(?:watch\?(?:[^#]*&)?v=|embed/|shorts/|live/)|youtu\.be/)([A-Za-z0-9_-]{11})~';
        if (preg_match($pattern, $url, $m)) {
            return ['type' => 'youtube', 'id' => $m[1], 'embed' => 'https://www.youtube.com/embed/' . $m[1], 'raw' => $url];
        }
        if (preg_match('~\.(mp4|webm|ogg)(\?.*)?$~i', $url)) {
            return ['type' => 'html5', 'embed' => $url, 'raw' => $url];
        }
        return ['type' => 'link', 'embed' => null, 'raw' => $url];
    }

    public function getScheduleWithMeta(int $scheduleId): ?array
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare(
            "SELECT cs.*,
                    ay.code AS ay_code, ay.name AS ay_name,
                    c.code AS course_code, c.name AS course_name, c.credits, c.semester_recommended,
                    sp.id AS study_program_id, sp.code AS prodi_code, sp.name AS prodi_name,
                    l.nidn AS lecturer_nidn, u_lec.full_name AS lecturer_name, u_lec.id AS lecturer_user_id,
                    r.code AS room_code, r.name AS room_name
             FROM class_schedules cs
             INNER JOIN academic_years ay ON ay.id = cs.academic_year_id
             INNER JOIN courses c ON c.id = cs.course_id
             INNER JOIN study_programs sp ON sp.id = c.study_program_id
             INNER JOIN lecturers l ON l.id = cs.lecturer_id
             INNER JOIN users u_lec ON u_lec.id = l.user_id
             INNER JOIN rooms r ON r.id = cs.room_id
             WHERE cs.id = :id
             LIMIT 1"
        );
        $stmt->execute([':id' => $scheduleId]);
        return $stmt->fetch() ?: null;
    }

    public function canUserAccessClass(array $schedule, array $user): bool
    {
        $role = (string) ($user['role_name'] ?? '');
        if ($role === 'admin_akademik') {
            return true;
        }
        if ($role === 'kaprodi') {
            return empty($user['head_study_program_id'])
                || (int) $schedule['study_program_id'] === (int) $user['head_study_program_id'];
        }
        if ($role === 'dosen') {
            return (int) $schedule['lecturer_id'] === (int) ($user['lecturer_id'] ?? 0);
        }
        if ($role === 'mahasiswa') {
            $pdo = Database::getConnection();
            $stmt = $pdo->prepare(
                "SELECT 1
                 FROM krs_details kd
                 INNER JOIN krs k ON k.id = kd.krs_id
                 WHERE kd.class_schedule_id = :sid
                   AND k.student_id = :st_id
                   AND kd.status = 'active'
                   AND k.status <> 'rejected'
                 LIMIT 1"
            );
            $stmt->execute([
                ':sid' => (int) $schedule['id'],
                ':st_id' => (int) ($user['student_id'] ?? 0),
            ]);
            return (bool) $stmt->fetchColumn();
        }
        return false;
    }

    public function canManageClass(array $schedule, array $user): bool
    {
        $role = (string) ($user['role_name'] ?? '');
        if ($role === 'admin_akademik') {
            return true;
        }
        if ($role === 'kaprodi') {
            return empty($user['head_study_program_id'])
                || (int) $schedule['study_program_id'] === (int) $user['head_study_program_id'];
        }
        if ($role === 'dosen') {
            return (int) $schedule['lecturer_id'] === (int) ($user['lecturer_id'] ?? 0);
        }
        return false;
    }
}
