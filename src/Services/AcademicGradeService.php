<?php

declare(strict_types=1);


/**
 * SIAKAD Digital — Politeknik LP3I Jakarta (Kampus Pengembangan)
 *
 * @author    Muhammad Ikhsan Habibie
 * @copyright Copyright (c) 2026 Muhammad Ikhsan Habibie. All Rights Reserved.
 * @license   Proprietary — Hak Cipta Dilindungi Undang-Undang.
 */
namespace App\Services;

use App\Core\Database;
use PDO;

class AcademicGradeService
{
    public function convertNumericToGrade(float $score): array
    {
        if ($score >= 85.0) {
            return ['letter' => 'A', 'point' => 4.00];
        }
        if ($score >= 80.0) {
            return ['letter' => 'A-', 'point' => 3.70];
        }
        if ($score >= 75.0) {
            return ['letter' => 'B+', 'point' => 3.30];
        }
        if ($score >= 70.0) {
            return ['letter' => 'B', 'point' => 3.00];
        }
        if ($score >= 65.0) {
            return ['letter' => 'B-', 'point' => 2.70];
        }
        if ($score >= 60.0) {
            return ['letter' => 'C+', 'point' => 2.30];
        }
        if ($score >= 55.0) {
            return ['letter' => 'C', 'point' => 2.00];
        }
        if ($score >= 45.0) {
            return ['letter' => 'D', 'point' => 1.00];
        }
        return ['letter' => 'E', 'point' => 0.00];
    }

    public function calculateFinalScore(
        float $assignment,
        float $quiz,
        float $midterm,
        float $final
    ): array {
        $numeric = round((0.20 * $assignment) + (0.15 * $quiz) + (0.30 * $midterm) + (0.35 * $final), 2);
        $converted = $this->convertNumericToGrade($numeric);
        return [
            'numeric' => $numeric,
            'letter' => $converted['letter'],
            'point' => $converted['point'],
        ];
    }

    public function maxCreditsFromIps(?float $previousIps): int
    {
        if ($previousIps === null) {
            return 20;
        }
        if ($previousIps >= 3.00) {
            return 24;
        }
        if ($previousIps >= 2.50) {
            return 22;
        }
        if ($previousIps >= 2.00) {
            return 20;
        }
        return 16;
    }

    public function getPreviousIps(int $studentId, int $currentAcademicYearId): ?float
    {
        $pdo = Database::getConnection();
        $stmtYear = $pdo->prepare('SELECT start_date FROM academic_years WHERE id = :id LIMIT 1');
        $stmtYear->execute([':id' => $currentAcademicYearId]);
        $currentYear = $stmtYear->fetch();
        if (!$currentYear) {
            return null;
        }

        $stmtPrev = $pdo->prepare(
            "SELECT k.id, k.academic_year_id
             FROM krs k
             INNER JOIN academic_years ay ON ay.id = k.academic_year_id
             WHERE k.student_id = :student_id
               AND k.status = 'approved'
               AND ay.start_date < :start_date
             ORDER BY ay.start_date DESC
             LIMIT 1"
        );
        $stmtPrev->execute([
            ':student_id' => $studentId,
            ':start_date' => $currentYear['start_date'],
        ]);
        $prevKrs = $stmtPrev->fetch();
        if (!$prevKrs) {
            return null;
        }

        $khs = $this->getKhsData($studentId, (int) $prevKrs['academic_year_id']);
        return $khs['graded_credits'] > 0 ? $khs['ips'] : null;
    }

    public function getKhsData(int $studentId, int $academicYearId): array
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare(
            "SELECT kd.id AS krs_detail_id,
                    c.id AS course_id, c.code AS course_code, c.name AS course_name, c.credits, c.course_type,
                    cs.class_name,
                    u_lec.full_name AS lecturer_name,
                    g.assignment_score, g.quiz_score, g.midterm_score, g.final_score,
                    g.final_numeric_score, g.grade_letter, g.grade_point, g.is_finalized
             FROM krs k
             INNER JOIN krs_details kd ON kd.krs_id = k.id AND kd.status = 'active'
             INNER JOIN class_schedules cs ON cs.id = kd.class_schedule_id
             INNER JOIN courses c ON c.id = cs.course_id
             INNER JOIN lecturers l ON l.id = cs.lecturer_id
             INNER JOIN users u_lec ON u_lec.id = l.user_id
             LEFT JOIN grades g ON g.krs_detail_id = kd.id
             WHERE k.student_id = :student_id
               AND k.academic_year_id = :academic_year_id
               AND k.status = 'approved'
             ORDER BY c.code ASC"
        );
        $stmt->execute([
            ':student_id' => $studentId,
            ':academic_year_id' => $academicYearId,
        ]);
        $items = $stmt->fetchAll();

        $totalCredits = 0;
        $gradedCredits = 0;
        $totalQualityPoints = 0.0;

        foreach ($items as &$item) {
            $credits = (int) $item['credits'];
            $totalCredits += $credits;
            if ($item['grade_letter'] !== null) {
                $point = (float) $item['grade_point'];
                $mutu = round($credits * $point, 2);
                $item['quality_points'] = $mutu;
                $gradedCredits += $credits;
                $totalQualityPoints += $mutu;
            } else {
                $item['quality_points'] = null;
            }
        }
        unset($item);

        $ips = $gradedCredits > 0 ? round($totalQualityPoints / $gradedCredits, 2) : 0.00;

        return [
            'items' => $items,
            'total_credits' => $totalCredits,
            'graded_credits' => $gradedCredits,
            'total_quality_points' => round($totalQualityPoints, 2),
            'ips' => $ips,
            'max_next_credits' => $this->maxCreditsFromIps($gradedCredits > 0 ? $ips : null),
        ];
    }

    public function getTranscriptData(int $studentId): array
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare(
            "SELECT ay.id AS academic_year_id, ay.code AS academic_year_code, ay.name AS academic_year_name,
                    ay.start_date,
                    c.id AS course_id, c.code AS course_code, c.name AS course_name,
                    c.credits, c.semester_recommended, c.course_type,
                    g.final_numeric_score, g.grade_letter, g.grade_point, g.is_finalized
             FROM krs k
             INNER JOIN academic_years ay ON ay.id = k.academic_year_id
             INNER JOIN krs_details kd ON kd.krs_id = k.id AND kd.status = 'active'
             INNER JOIN class_schedules cs ON cs.id = kd.class_schedule_id
             INNER JOIN courses c ON c.id = cs.course_id
             INNER JOIN grades g ON g.krs_detail_id = kd.id
             WHERE k.student_id = :student_id
               AND k.status = 'approved'
             ORDER BY ay.start_date ASC, c.semester_recommended ASC, c.code ASC"
        );
        $stmt->execute([':student_id' => $studentId]);
        $rawRows = $stmt->fetchAll();

        // Hitung IPS per semester berdasarkan seluruh nilai pada semester tersebut
        $semesterMap = [];
        foreach ($rawRows as $row) {
            $ayId = (int) $row['academic_year_id'];
            if (!isset($semesterMap[$ayId])) {
                $semesterMap[$ayId] = [
                    'academic_year_id' => $ayId,
                    'code' => $row['academic_year_code'],
                    'name' => $row['academic_year_name'],
                    'credits' => 0,
                    'quality_points' => 0.0,
                    'ips' => 0.0,
                ];
            }
            $sks = (int) $row['credits'];
            $pt = (float) $row['grade_point'];
            $semesterMap[$ayId]['credits'] += $sks;
            $semesterMap[$ayId]['quality_points'] += $sks * $pt;
        }
        foreach ($semesterMap as &$sem) {
            $sem['ips'] = $sem['credits'] > 0 ? round($sem['quality_points'] / $sem['credits'], 2) : 0.00;
            $sem['quality_points'] = round($sem['quality_points'], 2);
        }
        unset($sem);

        // Untuk Transkrip Kumulatif, ambil nilai terbaik jika mata kuliah diulang
        $bestCourses = [];
        foreach ($rawRows as $row) {
            $courseId = (int) $row['course_id'];
            $point = (float) $row['grade_point'];
            $numeric = (float) $row['final_numeric_score'];
            if (
                !isset($bestCourses[$courseId])
                || $point > (float) $bestCourses[$courseId]['grade_point']
                || ($point === (float) $bestCourses[$courseId]['grade_point'] && $numeric > (float) $bestCourses[$courseId]['final_numeric_score'])
            ) {
                $row['quality_points'] = round((int) $row['credits'] * $point, 2);
                $bestCourses[$courseId] = $row;
            }
        }

        usort($bestCourses, static function (array $a, array $b): int {
            return [$a['semester_recommended'], $a['course_code']] <=> [$b['semester_recommended'], $b['course_code']];
        });

        $totalCredits = 0;
        $passedCredits = 0;
        $totalQualityPoints = 0.0;
        foreach ($bestCourses as $course) {
            $sks = (int) $course['credits'];
            $pt = (float) $course['grade_point'];
            $totalCredits += $sks;
            if ($pt >= 1.00) {
                $passedCredits += $sks;
            }
            $totalQualityPoints += $sks * $pt;
        }

        $ipk = $totalCredits > 0 ? round($totalQualityPoints / $totalCredits, 2) : 0.00;
        $predicate = match (true) {
            $totalCredits === 0 => 'Sedang Berlangsung',
            $ipk >= 3.51 => 'Sangat Kompeten (Unggul)',
            $ipk >= 3.01 => 'Kompeten Sangat Baik',
            $ipk >= 2.76 => 'Kompeten Baik',
            $ipk >= 2.00 => 'Kompeten',
            default => 'Perlu Pendampingan Belajar',
        };

        return [
            'courses' => array_values($bestCourses),
            'semester_history' => array_values($semesterMap),
            'total_credits' => $totalCredits,
            'passed_credits' => $passedCredits,
            'total_quality_points' => round($totalQualityPoints, 2),
            'ipk' => $ipk,
            'predicate' => $predicate,
        ];
    }

    public function saveClassGrades(
        int $scheduleId,
        array $rows,
        int $gradedByUserId,
        bool $finalize = false,
        bool $allowUnlock = false
    ): array {
        return Database::transaction(function (PDO $pdo) use ($scheduleId, $rows, $gradedByUserId, $finalize, $allowUnlock): array {
            $updated = 0;
            $skippedLocked = 0;

            $stmtCheck = $pdo->prepare(
                "SELECT kd.id AS krs_detail_id, g.id AS grade_id, g.is_finalized
                 FROM krs_details kd
                 INNER JOIN krs k ON k.id = kd.krs_id
                 LEFT JOIN grades g ON g.krs_detail_id = kd.id
                 WHERE kd.id = :krs_detail_id
                   AND kd.class_schedule_id = :schedule_id
                   AND kd.status = 'active'
                   AND k.status = 'approved'
                 LIMIT 1"
            );

            $stmtInsert = $pdo->prepare(
                "INSERT INTO grades
                    (krs_detail_id, assignment_score, quiz_score, midterm_score, final_score,
                     final_numeric_score, grade_letter, grade_point, is_finalized, graded_by, graded_at)
                 VALUES
                    (:krs_detail_id, :assignment_score, :quiz_score, :midterm_score, :final_score,
                     :final_numeric_score, :grade_letter, :grade_point, :is_finalized, :graded_by, NOW())"
            );

            $stmtUpdate = $pdo->prepare(
                "UPDATE grades
                 SET assignment_score = :assignment_score,
                     quiz_score = :quiz_score,
                     midterm_score = :midterm_score,
                     final_score = :final_score,
                     final_numeric_score = :final_numeric_score,
                     grade_letter = :grade_letter,
                     grade_point = :grade_point,
                     is_finalized = :is_finalized,
                     graded_by = :graded_by,
                     graded_at = NOW()
                 WHERE krs_detail_id = :krs_detail_id"
            );

            foreach ($rows as $krsDetailId => $scores) {
                $detailId = (int) $krsDetailId;
                $stmtCheck->execute([
                    ':krs_detail_id' => $detailId,
                    ':schedule_id' => $scheduleId,
                ]);
                $existing = $stmtCheck->fetch();
                if (!$existing) {
                    continue;
                }

                if ((int) ($existing['is_finalized'] ?? 0) === 1 && !$allowUnlock) {
                    $skippedLocked++;
                    continue;
                }

                $assignment = max(0.0, min(100.0, (float) ($scores['assignment_score'] ?? 0)));
                $quiz = max(0.0, min(100.0, (float) ($scores['quiz_score'] ?? 0)));
                $midterm = max(0.0, min(100.0, (float) ($scores['midterm_score'] ?? 0)));
                $final = max(0.0, min(100.0, (float) ($scores['final_score'] ?? 0)));

                $calc = $this->calculateFinalScore($assignment, $quiz, $midterm, $final);
                $params = [
                    ':krs_detail_id' => $detailId,
                    ':assignment_score' => $assignment,
                    ':quiz_score' => $quiz,
                    ':midterm_score' => $midterm,
                    ':final_score' => $final,
                    ':final_numeric_score' => $calc['numeric'],
                    ':grade_letter' => $calc['letter'],
                    ':grade_point' => $calc['point'],
                    ':is_finalized' => $finalize ? 1 : 0,
                    ':graded_by' => $gradedByUserId,
                ];

                if ($existing['grade_id']) {
                    $stmtUpdate->execute($params);
                } else {
                    $stmtInsert->execute($params);
                }
                $updated++;
            }

            return [
                'ok' => true,
                'updated' => $updated,
                'skipped_locked' => $skippedLocked,
            ];
        });
    }
}
