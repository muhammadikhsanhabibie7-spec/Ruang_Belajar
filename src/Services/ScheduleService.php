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

class ScheduleService
{
    public function validateSchedule(
        int $academicYearId,
        int $courseId,
        int $lecturerId,
        int $roomId,
        string $className,
        string $dayOfWeek,
        string $startTime,
        string $endTime,
        int $quota,
        ?int $ignoreId = null
    ): array {
        $errors = [];
        $pdo = Database::getConnection();

        $startNorm = strlen($startTime) === 5 ? $startTime . ':00' : $startTime;
        $endNorm = strlen($endTime) === 5 ? $endTime . ':00' : $endTime;

        if ($endNorm <= $startNorm) {
            $errors[] = 'Jam selesai perkuliahan harus lebih besar dari jam mulai.';
        }

        // Cek duplikasi kelas pada mata kuliah dan tahun akademik yang sama
        $sqlDup = 'SELECT id FROM class_schedules WHERE academic_year_id = :ay AND course_id = :c AND class_name = :cls';
        $paramsDup = [':ay' => $academicYearId, ':c' => $courseId, ':cls' => $className];
        if ($ignoreId !== null) {
            $sqlDup .= ' AND id <> :ignore_id';
            $paramsDup[':ignore_id'] = $ignoreId;
        }
        $stmtDup = $pdo->prepare($sqlDup);
        $stmtDup->execute($paramsDup);
        if ($stmtDup->fetch()) {
            $errors[] = "Kelas '$className' untuk mata kuliah dan tahun akademik tersebut sudah terdaftar.";
        }

        // Cek kapasitas ruangan
        $stmtRoom = $pdo->prepare('SELECT code, name, capacity FROM rooms WHERE id = :id LIMIT 1');
        $stmtRoom->execute([':id' => $roomId]);
        $room = $stmtRoom->fetch();
        if (!$room) {
            $errors[] = 'Ruang perkuliahan tidak ditemukan.';
        } elseif ($quota > (int) $room['capacity']) {
            $errors[] = "Kuota kelas ($quota) melebihi kapasitas ruang {$room['code']} ({$room['capacity']} kursi).";
        }

        // Cek bentrok ruang perkuliahan
        $sqlRoomConflict = "SELECT cs.id, cs.class_name, cs.start_time, cs.end_time, c.code AS course_code, c.name AS course_name
                            FROM class_schedules cs
                            INNER JOIN courses c ON c.id = cs.course_id
                            WHERE cs.academic_year_id = :ay
                              AND cs.room_id = :room_id
                              AND cs.day_of_week = :day
                              AND cs.start_time < :end_time
                              AND cs.end_time > :start_time";
        $paramsRoom = [
            ':ay' => $academicYearId,
            ':room_id' => $roomId,
            ':day' => $dayOfWeek,
            ':start_time' => $startNorm,
            ':end_time' => $endNorm,
        ];
        if ($ignoreId !== null) {
            $sqlRoomConflict .= ' AND cs.id <> :ignore_id';
            $paramsRoom[':ignore_id'] = $ignoreId;
        }
        $stmtRc = $pdo->prepare($sqlRoomConflict);
        $stmtRc->execute($paramsRoom);
        if ($conflict = $stmtRc->fetch()) {
            $errors[] = sprintf(
                'Bentrok ruangan pada hari %s pukul %s-%s dengan %s (%s Kelas %s).',
                $dayOfWeek,
                substr($conflict['start_time'], 0, 5),
                substr($conflict['end_time'], 0, 5),
                $conflict['course_name'],
                $conflict['course_code'],
                $conflict['class_name']
            );
        }

        // Cek bentrok jadwal dosen
        $sqlLecConflict = "SELECT cs.id, cs.class_name, cs.start_time, cs.end_time, c.code AS course_code, c.name AS course_name
                           FROM class_schedules cs
                           INNER JOIN courses c ON c.id = cs.course_id
                           WHERE cs.academic_year_id = :ay
                             AND cs.lecturer_id = :lecturer_id
                             AND cs.day_of_week = :day
                             AND cs.start_time < :end_time
                             AND cs.end_time > :start_time";
        $paramsLec = [
            ':ay' => $academicYearId,
            ':lecturer_id' => $lecturerId,
            ':day' => $dayOfWeek,
            ':start_time' => $startNorm,
            ':end_time' => $endNorm,
        ];
        if ($ignoreId !== null) {
            $sqlLecConflict .= ' AND cs.id <> :ignore_id';
            $paramsLec[':ignore_id'] = $ignoreId;
        }
        $stmtLc = $pdo->prepare($sqlLecConflict);
        $stmtLc->execute($paramsLec);
        if ($conflict = $stmtLc->fetch()) {
            $errors[] = sprintf(
                'Bentrok jadwal dosen pada hari %s pukul %s-%s (mengajar %s %s Kelas %s).',
                $dayOfWeek,
                substr($conflict['start_time'], 0, 5),
                substr($conflict['end_time'], 0, 5),
                $conflict['course_code'],
                $conflict['course_name'],
                $conflict['class_name']
            );
        }

        return [
            'ok' => empty($errors),
            'errors' => $errors,
            'start_time' => $startNorm,
            'end_time' => $endNorm,
        ];
    }
}
