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
use PDO;

class AcademicYearController
{
    public function index(): string
    {
        $pdo = Database::getConnection();
        $years = $pdo->query(
            'SELECT ay.*,
                    (SELECT COUNT(*) FROM class_schedules cs WHERE cs.academic_year_id = ay.id) AS schedule_count,
                    (SELECT COUNT(*) FROM krs k WHERE k.academic_year_id = ay.id) AS krs_count
             FROM academic_years ay
             ORDER BY ay.start_date DESC'
        )->fetchAll();

        return View::render('academic_years/index', [
            'title' => 'Manajemen Tahun Akademik',
            'years' => $years,
        ]);
    }

    public function create(): string
    {
        return View::render('academic_years/form', [
            'title' => 'Tambah Tahun Akademik',
            'year' => null,
        ]);
    }

    public function edit(string $id): string
    {
        $year = $this->find((int) $id);
        if (!$year) {
            Flash::set('danger', 'Tahun akademik tidak ditemukan.');
            redirect('/academic-years');
        }
        return View::render('academic_years/form', [
            'title' => 'Edit Tahun Akademik',
            'year' => $year,
        ]);
    }

    public function store(): void
    {
        $this->save(null);
    }

    public function update(string $id): void
    {
        $this->save((int) $id);
    }

    public function activate(string $id): void
    {
        $year = $this->find((int) $id);
        if (!$year) {
            Flash::set('danger', 'Tahun akademik tidak ditemukan.');
            redirect('/academic-years');
        }

        Database::transaction(function (PDO $pdo) use ($id): void {
            $pdo->exec('UPDATE academic_years SET is_active = 0');
            $pdo->prepare('UPDATE academic_years SET is_active = 1 WHERE id = :id')->execute([':id' => (int) $id]);
        });

        Flash::set('success', "{$year['name']} sekarang menjadi Tahun Akademik Aktif.");
        redirect('/academic-years');
    }

    public function delete(string $id): void
    {
        $year = $this->find((int) $id);
        if (!$year) {
            Flash::set('danger', 'Tahun akademik tidak ditemukan.');
            redirect('/academic-years');
        }
        if ((int) $year['is_active'] === 1) {
            Flash::set('danger', 'Tahun akademik yang sedang aktif tidak dapat dihapus.');
            redirect('/academic-years');
        }

        try {
            $pdo = Database::getConnection();
            $pdo->prepare('DELETE FROM academic_years WHERE id = :id')->execute([':id' => (int) $id]);
            Flash::set('success', 'Tahun akademik berhasil dihapus.');
        } catch (\Throwable $e) {
            Flash::set('danger', 'Tahun akademik tidak dapat dihapus karena sudah memiliki jadwal atau data KRS.');
        }
        redirect('/academic-years');
    }

    private function save(?int $id): void
    {
        $pdo = Database::getConnection();
        $validator = new Validator();
        $errors = $validator->validate($_POST, [
            'code' => 'required|min:4|max:20',
            'name' => 'required|min:5|max:120',
            'semester_type' => 'required|in:Ganjil,Genap,Pendek',
            'start_date' => 'required|date',
            'end_date' => 'required|date',
            'krs_start_date' => 'required|date',
            'krs_end_date' => 'required|date',
        ], [
            'code' => 'Kode Tahun Akademik',
            'name' => 'Nama Tahun Akademik',
            'semester_type' => 'Jenis Semester',
            'start_date' => 'Tanggal Mulai',
            'end_date' => 'Tanggal Selesai',
            'krs_start_date' => 'Mulai Pengisian KRS',
            'krs_end_date' => 'Batas Akhir Pengisian KRS',
        ]);

        if (empty($errors)) {
            if ($_POST['end_date'] <= $_POST['start_date']) {
                $errors['end_date'] = 'Tanggal selesai perkuliahan harus setelah tanggal mulai.';
            }
            if ($_POST['krs_end_date'] < $_POST['krs_start_date']) {
                $errors['krs_end_date'] = 'Batas akhir KRS tidak boleh lebih awal dari tanggal mulai KRS.';
            }
        }

        $code = trim((string) ($_POST['code'] ?? ''));
        $stmtDup = $pdo->prepare('SELECT id FROM academic_years WHERE code = :code' . ($id ? ' AND id <> :id' : ''));
        $paramsDup = [':code' => $code];
        if ($id) {
            $paramsDup[':id'] = $id;
        }
        $stmtDup->execute($paramsDup);
        if ($stmtDup->fetch()) {
            $errors['code'] = 'Kode tahun akademik sudah terdaftar.';
        }

        if (!empty($errors)) {
            Flash::setOld($_POST);
            Flash::setErrors($errors);
            redirect($id ? "/academic-years/$id/edit" : '/academic-years/create');
        }

        $makeActive = isset($_POST['is_active']);

        Database::transaction(function (PDO $pdo) use ($id, $code, $makeActive): void {
            if ($makeActive) {
                $pdo->exec('UPDATE academic_years SET is_active = 0');
            }

            $data = [
                ':code' => $code,
                ':name' => trim((string) $_POST['name']),
                ':semester_type' => $_POST['semester_type'],
                ':start_date' => $_POST['start_date'],
                ':end_date' => $_POST['end_date'],
                ':krs_start_date' => $_POST['krs_start_date'],
                ':krs_end_date' => $_POST['krs_end_date'],
            ];

            if ($id === null) {
                $data[':is_active'] = $makeActive ? 1 : 0;
                $pdo->prepare(
                    'INSERT INTO academic_years
                        (code, name, semester_type, start_date, end_date, krs_start_date, krs_end_date, is_active)
                     VALUES
                        (:code, :name, :semester_type, :start_date, :end_date, :krs_start_date, :krs_end_date, :is_active)'
                )->execute($data);
            } else {
                $sql = 'UPDATE academic_years
                        SET code = :code, name = :name, semester_type = :semester_type,
                            start_date = :start_date, end_date = :end_date,
                            krs_start_date = :krs_start_date, krs_end_date = :krs_end_date';
                if ($makeActive) {
                    $sql .= ', is_active = 1';
                }
                $sql .= ' WHERE id = :id';
                $data[':id'] = $id;
                $pdo->prepare($sql)->execute($data);
            }
        });

        Flash::set('success', $id ? 'Tahun akademik berhasil diperbarui.' : 'Tahun akademik baru berhasil ditambahkan.');
        redirect('/academic-years');
    }

    private function find(int $id): ?array
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare('SELECT * FROM academic_years WHERE id = :id LIMIT 1');
        $stmt->execute([':id' => $id]);
        return $stmt->fetch() ?: null;
    }
}
