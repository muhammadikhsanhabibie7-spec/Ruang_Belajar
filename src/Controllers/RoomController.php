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

use App\Core\Database;
use App\Core\Flash;
use App\Core\Validator;
use App\Core\View;

class RoomController
{
    public function index(): string
    {
        $pdo = Database::getConnection();
        $rooms = $pdo->query(
            'SELECT r.*,
                    (SELECT COUNT(*) FROM class_schedules cs WHERE cs.room_id = r.id) AS usage_count
             FROM rooms r
             ORDER BY r.building ASC, r.code ASC'
        )->fetchAll();

        return View::render('rooms/index', [
            'title' => 'Manajemen Ruang Perkuliahan',
            'rooms' => $rooms,
        ]);
    }

    public function create(): string
    {
        return View::render('rooms/form', ['title' => 'Tambah Ruang Perkuliahan', 'room' => null]);
    }

    public function edit(string $id): string
    {
        $room = $this->find((int) $id);
        if (!$room) {
            Flash::set('danger', 'Data ruangan tidak ditemukan.');
            redirect('/rooms');
        }
        return View::render('rooms/form', ['title' => 'Edit Ruang Perkuliahan', 'room' => $room]);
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
        try {
            $pdo = Database::getConnection();
            $pdo->prepare('DELETE FROM rooms WHERE id = :id')->execute([':id' => (int) $id]);
            Flash::set('success', 'Data ruangan berhasil dihapus.');
        } catch (\Throwable $e) {
            Flash::set('danger', 'Ruangan tidak dapat dihapus karena masih digunakan pada jadwal perkuliahan.');
        }
        redirect('/rooms');
    }

    private function save(?int $id): void
    {
        $pdo = Database::getConnection();
        $validator = new Validator();
        $errors = $validator->validate($_POST, [
            'code' => 'required|min:2|max:30',
            'name' => 'required|min:3|max:100',
            'building' => 'required|min:2|max:100',
            'floor' => 'required|int|between:1,20',
            'capacity' => 'required|int|between:5,500',
            'room_type' => 'required|in:Teori,Laboratorium,Aula,Seminar',
        ], [
            'code' => 'Kode Ruang',
            'name' => 'Nama Ruang',
            'building' => 'Gedung',
            'floor' => 'Lantai',
            'capacity' => 'Kapasitas',
            'room_type' => 'Tipe Ruang',
        ]);

        $code = strtoupper(trim((string) ($_POST['code'] ?? '')));
        $stmtDup = $pdo->prepare('SELECT id FROM rooms WHERE code = :code' . ($id ? ' AND id <> :id' : ''));
        $params = [':code' => $code];
        if ($id) {
            $params[':id'] = $id;
        }
        $stmtDup->execute($params);
        if ($stmtDup->fetch()) {
            $errors['code'] = 'Kode ruang sudah terdaftar.';
        }

        if (!empty($errors)) {
            Flash::setOld($_POST);
            Flash::setErrors($errors);
            redirect($id ? "/rooms/$id/edit" : '/rooms/create');
        }

        $data = [
            ':code' => $code,
            ':name' => trim((string) $_POST['name']),
            ':building' => trim((string) $_POST['building']),
            ':floor' => (int) $_POST['floor'],
            ':capacity' => (int) $_POST['capacity'],
            ':room_type' => $_POST['room_type'],
            ':facilities' => trim((string) ($_POST['facilities'] ?? '')) ?: null,
            ':is_active' => isset($_POST['is_active']) ? 1 : 0,
        ];

        if ($id === null) {
            $pdo->prepare(
                'INSERT INTO rooms (code, name, building, floor, capacity, room_type, facilities, is_active)
                 VALUES (:code, :name, :building, :floor, :capacity, :room_type, :facilities, :is_active)'
            )->execute($data);
        } else {
            $data[':id'] = $id;
            $pdo->prepare(
                'UPDATE rooms
                 SET code = :code, name = :name, building = :building, floor = :floor,
                     capacity = :capacity, room_type = :room_type, facilities = :facilities, is_active = :is_active
                 WHERE id = :id'
            )->execute($data);
        }

        Flash::set('success', $id ? 'Data ruang berhasil diperbarui.' : 'Ruang perkuliahan berhasil ditambahkan.');
        redirect('/rooms');
    }

    private function find(int $id): ?array
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare('SELECT * FROM rooms WHERE id = :id LIMIT 1');
        $stmt->execute([':id' => $id]);
        return $stmt->fetch() ?: null;
    }
}
