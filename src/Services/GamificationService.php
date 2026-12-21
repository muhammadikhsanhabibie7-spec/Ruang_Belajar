<?php

declare(strict_types=1);

/**
 * Ruang Belajar — Gamification Engine (XP, Level, Progress & Lencana Mahasiswa)
 *
 * @author    Muhammad Ikhsan Habibie
 * @copyright Copyright (c) 2026 Muhammad Ikhsan Habibie. All Rights Reserved.
 */
namespace App\Services;

use App\Core\Database;

class GamificationService
{
    public function getStudentGamification(int $studentId, float $ipk = 0.0): array
    {
        $pdo = Database::getConnection();

        $stPres = $pdo->prepare(
            "SELECT COUNT(a.id)
             FROM attendance a
             INNER JOIN krs_details kd ON kd.id = a.krs_detail_id
             INNER JOIN krs k ON k.id = kd.krs_id
             WHERE k.student_id = :sid AND a.status = 'present'"
        );
        $stPres->execute([':sid' => $studentId]);
        $presentCount = (int) $stPres->fetchColumn();

        $stDisc = $pdo->prepare('SELECT COUNT(*) FROM elearning_discussions WHERE student_id = :sid');
        $stDisc->execute([':sid' => $studentId]);
        $discussionCount = (int) $stDisc->fetchColumn();

        $stSub = $pdo->prepare('SELECT COUNT(*) FROM elearning_submissions WHERE student_id = :sid');
        $stSub->execute([':sid' => $studentId]);
        $submissionCount = (int) $stSub->fetchColumn();

        $stPort = $pdo->prepare('SELECT COUNT(*) FROM student_portfolios WHERE student_id = :sid');
        $stPort->execute([':sid' => $studentId]);
        $portfolioCount = (int) $stPort->fetchColumn();

        $stTop = $pdo->prepare(
            "SELECT COUNT(g.id)
             FROM grades g
             INNER JOIN krs_details kd ON kd.id = g.krs_detail_id
             INNER JOIN krs k ON k.id = kd.krs_id
             WHERE k.student_id = :sid AND g.grade_letter IN ('A', 'A-')"
        );
        $stTop->execute([':sid' => $studentId]);
        $topGradeCount = (int) $stTop->fetchColumn();

        $xp = ($presentCount * 50)
            + ($discussionCount * 75)
            + ($submissionCount * 120)
            + ($portfolioCount * 150)
            + ($topGradeCount * 200);

        $levels = [
            ['level' => 1, 'title' => 'Skill Explorer',  'min' => 0,    'next' => 300,  'color' => '#3b82f6'],
            ['level' => 2, 'title' => 'Fast Learner',    'min' => 300,  'next' => 700,  'color' => '#0f766e'],
            ['level' => 3, 'title' => 'Active Builder',  'min' => 700,  'next' => 1200, 'color' => '#7c3aed'],
            ['level' => 4, 'title' => 'Pro Achiever',    'min' => 1200, 'next' => 1800, 'color' => '#d97706'],
            ['level' => 5, 'title' => 'Master Creator',  'min' => 1800, 'next' => 2500, 'color' => '#dc2626'],
        ];

        $curr = $levels[0];
        foreach ($levels as $lv) {
            if ($xp >= $lv['min']) {
                $curr = $lv;
            }
        }

        $span = max(1, $curr['next'] - $curr['min']);
        $progressPct = (int) min(100, max(6, round((($xp - $curr['min']) / $span) * 100)));
        $xpToNext = max(0, $curr['next'] - $xp);

        // Progress penyelesaian pertemuan (basis 12 pertemuan target)
        $meetingPct = (int) min(100, round((($presentCount + $discussionCount + $submissionCount) / 12) * 100));

        $badges = [
            [
                'name' => 'Rajin Hadir',
                'desc' => 'Hadir ≥ 3 sesi kelas UP SKILLING',
                'icon' => 'bi-calendar2-check-fill',
                'color' => 'success',
                'unlocked' => $presentCount >= 3,
            ],
            [
                'name' => 'Aktif Berdiskusi',
                'desc' => 'Berpartisipasi di Forum Diskusi LMS',
                'icon' => 'bi-chat-heart-fill',
                'color' => 'primary',
                'unlocked' => $discussionCount >= 1,
            ],
            [
                'name' => 'Pejuang Tugas',
                'desc' => 'Mengumpulkan Tugas Mandiri di Ruang Kelas',
                'icon' => 'bi-file-earmark-check-fill',
                'color' => 'info',
                'unlocked' => $submissionCount >= 1,
            ],
            [
                'name' => 'Creator Portofolio',
                'desc' => 'Memublikasikan karya proyek akhir peserta',
                'icon' => 'bi-kanban-fill',
                'color' => 'warning',
                'unlocked' => $portfolioCount >= 1,
            ],
            [
                'name' => 'Master Kompetensi',
                'desc' => 'Raih skor kompetensi ≥ 88 atau predikat Sangat Kompeten',
                'icon' => 'bi-trophy-fill',
                'color' => 'danger',
                'unlocked' => ($ipk >= 3.50 || $topGradeCount >= 2),
            ],
        ];

        return [
            'xp' => $xp,
            'level' => $curr['level'],
            'level_title' => $curr['title'],
            'level_color' => $curr['color'],
            'next_xp' => $curr['next'],
            'xp_to_next' => $xpToNext,
            'progress_pct' => $progressPct,
            'meeting_progress_pct' => $meetingPct,
            'counts' => [
                'present' => $presentCount,
                'discussions' => $discussionCount,
                'submissions' => $submissionCount,
                'portfolios' => $portfolioCount,
                'top_grades' => $topGradeCount,
            ],
            'badges' => $badges,
        ];
    }
}
