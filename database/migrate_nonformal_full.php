<?php

declare(strict_types=1);

/**
 * Migrasi menyeluruh konten database Ruang Belajar ke 100% Pendidikan Nonformal UP SKILLING.
 * Aman dijalankan berulang kali (idempotent).
 */

require_once __DIR__ . '/../src/Core/Database.php';

use App\Core\Database;

$pdo = Database::getConnection();
$pdo->beginTransaction();

try {
    // 1. Roles (display_name & description — pertahankan kolom `name` agar auth & routing tetap kompatibel)
    $roles = [
        'admin_akademik' => ['Administrator Akademi', 'Pengelola sistem Akademi Nonformal UP SKILLING dengan hak kelola penuh'],
        'kaprodi'        => ['Kepala Akademi', 'Pimpinan jalur akademi UP SKILLING untuk monitoring kurikulum, jadwal, dan sertifikasi'],
        'dosen'          => ['Tutor / Mentor', 'Tutor praktisi dan mentor pengajar kelas UP SKILLING serta penilai Tugas Mandiri'],
        'mahasiswa'      => ['Peserta Kursus', 'Peserta kursus nonformal UP SKILLING untuk ruang kelas LMS, Tugas Mandiri, dan Sertifikat Digital'],
    ];
    $stmtRole = $pdo->prepare('UPDATE roles SET display_name = :dn, description = :d WHERE name = :n');
    foreach ($roles as $name => [$dn, $desc]) {
        $stmtRole->execute([':dn' => $dn, ':d' => $desc, ':n' => $name]);
    }

    // 2. Periode Batch (tabel academic_years)
    $batches = [
        1 => 'Batch 1 — 2024/2025 (Program UP SKILLING)',
        2 => 'Batch 2 — 2024/2025 (Program UP SKILLING)',
        3 => 'Batch 1 — 2025/2026 (Program UP SKILLING)',
        4 => 'Batch 2 — 2025/2026 (Program UP SKILLING)',
        5 => 'Batch Q4 2026 — Program UP SKILLING Nonformal',
    ];
    $stmtBatch = $pdo->prepare('UPDATE academic_years SET name = :name WHERE id = :id');
    foreach ($batches as $id => $name) {
        $stmtBatch->execute([':name' => $name, ':id' => $id]);
    }

    // 3. Jalur Akademi Skill (tabel study_programs)
    $tracks = [
        1 => ['Coding & Software Engineering', 'IT & Digital Technology Academy'],
        2 => ['Data, Sistem Bisnis & BI', 'IT & Digital Technology Academy'],
        3 => ['Web Terapan, Jaringan & Cloud', 'IT & Digital Technology Academy'],
        4 => ['Akuntansi, Keuangan & Pajak', 'Accounting & Finance Academy'],
        5 => ['Bisnis, Manajemen & Digital Marketing', 'Business & Management Academy'],
        6 => ['Legalitas Usaha & Kontrak Bisnis', 'Business & Management Academy'],
        7 => ['People Analytics & HR Development', 'Business & Management Academy'],
        8 => ['UI/UX, Desain Grafis & Kreatif', 'IT & Digital Technology Academy'],
    ];
    $stmtSp = $pdo->prepare('UPDATE study_programs SET name = :name, faculty = :fac WHERE id = :id');
    foreach ($tracks as $id => [$name, $fac]) {
        $stmtSp->execute([':name' => $name, ':fac' => $fac, ':id' => $id]);
    }

    // 4. Paket / Tier Belajar (tabel learning_packages)
    $pkgs = [
        1 => [
            'name' => 'Self-Paced Learning',
            'desc' => 'Belajar mandiri fleksibel kapan saja dengan video HD 24/7, modul PDF, Tugas Mandiri & Sertifikat Digital.',
            'badge' => 'Hemat & Fleksibel',
            'features' => json_encode([
                'Akses Video Pembelajaran HD 24/7 (8–12 Jam)',
                'Modul PDF, Template Kerja & Kuis Interaktif',
                'Tugas Mandiri per Pertemuan & Proyek Akhir',
                'Akses Portal Peserta & LMS selama 90–180 Hari',
                'Sertifikat Kompetensi Digital PDF Bernomor Unik',
            ], JSON_UNESCAPED_UNICODE),
        ],
        2 => [
            'name' => 'Standard + Live Webinar',
            'desc' => 'Pilihan terfavorit peserta UP SKILLING: seluruh fitur Self-Paced ditambah Live Webinar rutin & review Tugas Mandiri.',
            'badge' => 'Paling Populer',
            'features' => json_encode([
                'Semua Fasilitas Tier Self-Paced Learning',
                'Sesi Live Webinar Rutin bersama Tutor Praktisi',
                'Rekaman Pelajaran (Session Replay) 24/7',
                'Forum Diskusi & Review Tugas Mandiri per Sesi',
                'Sertifikat Kompetensi Digital PDF Terverifikasi',
            ], JSON_UNESCAPED_UNICODE),
        ],
        3 => [
            'name' => 'Mentoring Kelas Kecil',
            'desc' => 'Pendampingan intensif kelas kecil maks. 8 peserta bersama tutor praktisi + bedah Proyek Akhir 1-on-1.',
            'badge' => 'Intensif Maks. 8 Peserta',
            'features' => json_encode([
                'Semua Fasilitas Tier Standard + Live Webinar',
                'Mentoring Kelas Kecil (Maks. 8 Peserta) & Q&A Prioritas',
                'Bedah Proyek Akhir 1-on-1 & Review Portofolio Karier',
                'Konsultasi Skill & Reschedule Sesi Fleksibel',
                'Sertifikat Kompetensi Digital + Tutor Endorsed Badge',
            ], JSON_UNESCAPED_UNICODE),
        ],
        4 => [
            'name' => 'Bootcamp Proyek Akhir & Portofolio',
            'desc' => 'Program intensif pembangunan Proyek Akhir nyata, review portofolio karier & Sertifikat Kompetensi Digital.',
            'badge' => 'Siap Karier',
            'features' => json_encode([
                'Pendampingan Penuh Pembuatan Proyek Akhir Nyata',
                'Review Portofolio GitHub / Behance / Bisnis 1-on-1',
                'Simulasi Presentasi & Konsultasi Kesiapan Kerja',
                'Akses Penuh LMS, Rekaman Sesi & Modul Praktik',
                'Sertifikat Kompetensi Digital PDF Bernomor Unik',
            ], JSON_UNESCAPED_UNICODE),
        ],
    ];
    $stmtPkg = $pdo->prepare('UPDATE learning_packages SET name = :n, tagline = :d, badge_text = :b, features_json = :f WHERE id = :id');
    foreach ($pkgs as $id => $p) {
        $stmtPkg->execute([':n' => $p['name'], ':d' => $p['desc'], ':b' => $p['badge'], ':f' => $p['features'], ':id' => $id]);
    }
    $pdo->exec("UPDATE learning_packages SET code = 'PKG-PROYEK', tier = 'Privat VIP' WHERE id = 4 AND code = 'PKG-SKRIPSI'");

    // 5. Ruang Kelas & Studio (tabel rooms)
    $rooms = [
        1 => ['Ruang Kelas Virtual Zoom 01', 'Learning Center Ruang Belajar'],
        2 => ['Ruang Kelas Virtual Zoom 02', 'Learning Center Ruang Belajar'],
        3 => ['Studio Live Webinar 03', 'Learning Center Ruang Belajar'],
        4 => ['Ruang Seminar & Workshop 401', 'Learning Center Ruang Belajar'],
        5 => ['Lab Praktik Coding & Software', 'Digital Practice Hub'],
        6 => ['Lab Data, Akuntansi & Bisnis', 'Digital Practice Hub'],
        7 => ['Lab Jaringan, IoT & Cloud', 'Digital Practice Hub'],
        8 => ['Main Auditorium Webinar & Workshop', 'Ruang Belajar Hub Jakarta'],
    ];
    $stmtRoom = $pdo->prepare('UPDATE rooms SET name = :n, building = :b WHERE id = :id');
    foreach ($rooms as $id => [$n, $b]) {
        $stmtRoom->execute([':n' => $n, ':b' => $b, ':id' => $id]);
    }

    // 6. Tutor & Mentor (tabel lecturers)
    $pdo->exec("UPDATE lecturers SET academic_rank = 'Head of Academy' WHERE academic_rank = 'Lektor Kepala'");
    $pdo->exec("UPDATE lecturers SET academic_rank = 'Lead Tutor' WHERE academic_rank = 'Lektor'");
    $pdo->exec("UPDATE lecturers SET academic_rank = 'Tutor Praktisi' WHERE academic_rank IN ('Asisten Ahli', 'Tenaga Pengajar', 'Dosen Tetap')");
    $pdo->exec("UPDATE lecturers SET office_room = REPLACE(office_room, 'R. Dosen FIK-', 'Studio Tutor IT-')");
    $pdo->exec("UPDATE lecturers SET office_room = REPLACE(office_room, 'Studio Privat FEB-', 'Studio Tutor Bisnis-')");
    $pdo->exec("UPDATE lecturers SET office_room = REPLACE(office_room, 'Studio Privat FH-', 'Studio Tutor Legal-')");
    $pdo->exec("UPDATE lecturers SET office_room = REPLACE(office_room, 'Studio Privat FPsi-', 'Studio Tutor HR-')");
    $pdo->exec("UPDATE lecturers SET office_room = REPLACE(office_room, 'Studio Privat DKV-', 'Studio Tutor Kreatif-')");

    // 7. Catatan pendaftaran kelas (tabel krs)
    $pdo->exec("UPDATE krs SET validation_notes = 'Pendaftaran kelas batch aktif disetujui oleh Mentor Pembimbing.' WHERE validation_notes LIKE '%KRS%' OR validation_notes LIKE '%Semester%' OR validation_notes LIKE '%Dosen%' OR validation_notes LIKE '%akademik%' OR validation_notes LIKE '%Mahasiswa%'");
    $pdo->exec("UPDATE krs SET validation_notes = REPLACE(validation_notes, 'mata kuliah pilihan', 'modul pilihan') WHERE validation_notes LIKE '%mata kuliah%'");
    $pdo->exec("UPDATE krs SET validation_notes = REPLACE(validation_notes, 'Paket Intensif IPK 3.8+', 'Tier Standard + Live Webinar UP SKILLING') WHERE validation_notes LIKE '%IPK%'");

    // 8. Reschedule sesi (tabel session_reschedules)
    $pdo->exec("UPDATE session_reschedules SET reason = 'Bentrok dengan jadwal kerja lembur pada hari Senin pagi.', review_notes = 'Disetujui, sesi live dipindahkan ke Rabu malam pukul 19:00 WIB.' WHERE id = 1");
    $pdo->exec("UPDATE session_reschedules SET reason = 'Izin mengikuti kegiatan komunitas teknologi, mohon pindah ke hari Kamis sore.' WHERE id = 2");

    // 9. Portofolio Proyek Akhir (tabel student_portfolios — arahkan ke link GitHub/Figma aktif agar tidak 404)
    $pdo->exec("UPDATE student_portfolios SET title = 'Platform LMS Kursus Nonformal & Sertifikasi Digital PHP MVC', description = 'Membangun platform kursus nonformal lengkap dengan 3 tier belajar, ruang kelas interaktif, penilaian Tugas Mandiri per sesi, dan cetak Sertifikat Kompetensi Digital PDF otomatis.', project_url = 'https://github.com/muhammadikhsanhabibie7-spec/Ruang_Belajar' WHERE id = 1");
    $pdo->exec("UPDATE student_portfolios SET title = 'Analisis Sentimen Ulasan Peserta Kursus Menggunakan Python AI', description = 'Model Machine Learning untuk menganalisis kepuasan peserta kursus daring dengan akurasi uji 91,4% pada dataset 2.500 ulasan.', project_url = 'https://github.com/muhammadikhsanhabibie7-spec/Ruang_Belajar/tree/main/docs%20alur%20kerja' WHERE id = 2");
    $pdo->exec("UPDATE student_portfolios SET project_url = 'https://github.com/muhammadikhsanhabibie7-spec' WHERE id = 4 AND project_url LIKE '%ruangbelajar-demo%'");

    // 10. Konten LMS E-Learning (assignments, discussions, sessions, submissions)
    $pdo->exec("UPDATE elearning_assignments SET
        title = 'Tugas Mandiri 1: Analisis Arsitektur Sistem Bisnis Digital',
        question_text = '1. Jelaskan 4 lapisan utama dalam Enterprise Architecture (Business, Data, Application, Technology) pada studi kasus platform kursus nonformal Ruang Belajar.\n2. Buat diagram alur integrasi antara portal pendaftaran peserta UP SKILLING dan ruang kelas LMS E-Learning.\n3. Unggah hasil jawaban lengkap dalam format PDF atau Word (.docx).'
        WHERE id = 1");
    $pdo->exec("UPDATE elearning_assignments SET
        question_text = REPLACE(question_text, 'sistem informasi akademik', 'platform manajemen kursus nonformal')
        WHERE question_text LIKE '%sistem informasi akademik%'");
    $pdo->exec("UPDATE elearning_discussions SET
        response_text = 'Integrasi portal peserta dengan ruang kelas LMS E-Learning memungkinkan jadwal live webinar langsung terhubung ke ruang belajar digital, materi pertemuan, diskusi, dan penilaian Tugas Mandiri secara real-time.'
        WHERE id = 2");
    $pdo->exec("UPDATE elearning_sessions SET
        description = 'Mempelajari konsep dasar arsitektur enterprise, integrasi sistem bisnis, dan peran platform LMS UP SKILLING terpadu dalam transformasi digital.'
        WHERE id = 1");
    $pdo->exec("UPDATE elearning_submissions SET
        answer_notes = 'Berikut saya lampirkan laporan analisis 4 lapisan Enterprise Architecture dan diagram integrasi portal peserta dengan LMS Ruang Belajar dalam format PDF.'
        WHERE id = 1");

    // 11. Booking Free Trial (tabel trial_bookings)
    $pdo->exec("UPDATE trial_bookings SET campus_origin = 'Karyawan IT • Jakarta' WHERE id = 1 AND campus_origin LIKE '%Universitas%'");
    $pdo->exec("UPDATE trial_bookings SET campus_origin = 'Staf Keuangan UMKM • Tangerang' WHERE id = 2 AND campus_origin LIKE '%Universitas%'");
    $pdo->exec("UPDATE trial_bookings SET campus_origin = 'Freelance Designer • Bekasi' WHERE id = 3 AND campus_origin LIKE '%Universitas%'");

    // 12. Subscriptions & Students demo rows
    $pdo->exec("UPDATE student_subscriptions SET campus_origin = 'Karyawan Swasta • Jakarta' WHERE id = 1 AND (campus_origin LIKE '%Politeknik%' OR campus_origin LIKE '%Universitas%')");
    $pdo->exec("UPDATE student_subscriptions SET campus_origin = 'Fresh Graduate • Depok' WHERE id = 2 AND (campus_origin LIKE '%Politeknik%' OR campus_origin LIKE '%Universitas%')");
    $pdo->exec("UPDATE student_subscriptions SET campus_origin = 'Pelaku UMKM Digital • Tangerang' WHERE id = 3 AND (campus_origin LIKE '%Politeknik%' OR campus_origin LIKE '%Universitas%')");
    $pdo->exec("UPDATE student_subscriptions SET campus_origin = 'Peserta Umum • Jakarta' WHERE id = 4 AND (campus_origin LIKE '%Politeknik%' OR campus_origin LIKE '%Universitas%')");
    $pdo->exec("UPDATE students SET address = REPLACE(address, 'Asal Kampus:', 'Asal Instansi:') WHERE address LIKE '%Asal Kampus:%'");

    // 12b. Email domain lembaga (pertahankan username agar seluruh akun demo tetap bisa login dengan sandi qwerty)
    $pdo->exec("UPDATE users SET email = 'kepala.it@ruangbelajar.id' WHERE email = 'kaprodi.ti@lp3ijakarta.ac.id'");
    $pdo->exec("UPDATE users SET email = 'kepala.data@ruangbelajar.id' WHERE email = 'kaprodi.si@lp3ijakarta.ac.id'");
    $pdo->exec("UPDATE users SET email = 'kepala.web@ruangbelajar.id' WHERE email = 'kaprodi.mi@lp3ijakarta.ac.id'");
    $pdo->exec("UPDATE users SET email = REPLACE(email, '@mhs.lp3ijakarta.ac.id', '@peserta.ruangbelajar.id') WHERE email LIKE '%@mhs.lp3ijakarta.ac.id'");
    $pdo->exec("UPDATE users SET email = REPLACE(email, '@lp3ijakarta.ac.id', '@ruangbelajar.id') WHERE email LIKE '%@lp3ijakarta.ac.id'");

    // 12c. Events (Seminar & Workshop — pastikan target peserta murni nonformal)
    $pdo->exec("UPDATE events SET description = REPLACE(description, 'mahasiswa, dan fresh graduate', 'pencari kerja, dan fresh graduate') WHERE description LIKE '%mahasiswa, dan fresh graduate%'");
    $pdo->exec("UPDATE events SET description = REPLACE(description, 'pelajar, mahasiswa, dan profesional', 'pelajar, fresh graduate, dan profesional') WHERE description LIKE '%pelajar, mahasiswa, dan profesional%'");
    $pdo->exec("UPDATE events SET description = REPLACE(description, 'mahasiswa bisnis, dan profesional', 'calon pebisnis, dan profesional') WHERE description LIKE '%mahasiswa bisnis, dan profesional%'");
    $pdo->exec("UPDATE events SET subtitle = REPLACE(subtitle, 'bagi mahasiswa, karyawan', 'bagi fresh graduate, karyawan') WHERE subtitle LIKE '%bagi mahasiswa, karyawan%'");

    // 12d. Katalog 40 Kursus UP SKILLING (target_audience & prerequisites 100% nonformal)
    $upRows = $pdo->query('SELECT id, target_audience, prerequisites FROM upskilling_courses')->fetchAll();
    $upRepl = [
        'Pelajar SMK, Mahasiswa, Umum' => 'Pelajar SMK, Pencari Kerja & Umum',
        'Mahasiswa, Fresh Graduate' => 'Pencari Kerja, Fresh Graduate',
        'Mahasiswa, Developer Pemula' => 'Pemula, Junior Developer',
        'Mahasiswa IT' => 'Pemula IT',
        'Mahasiswa Akuntansi' => 'Calon Akuntan',
        'Mahasiswa Tingkat Akhir' => 'Fresh Graduate',
        'Pelajar, Mahasiswa, UMKM' => 'Pelajar, Peserta Umum, UMKM',
        'Siswa, Mahasiswa, Karyawan' => 'Pelajar, Fresh Graduate, Karyawan',
        'Mahasiswa, Karyawan' => 'Peserta Umum, Karyawan',
        'Mahasiswa, Desainer Pemula' => 'Peserta Umum, Desainer Pemula',
        'Mahasiswa, Analis Data' => 'Pemula Data, Analis Data',
        'Mahasiswa, Siswa SMK' => 'Fresh Graduate, Pelajar SMK',
        'Mahasiswa' => 'Fresh Graduate',
        'mahasiswa ekonomi/manajemen' => 'praktisi bisnis/keuangan',
        'mahasiswa' => 'peserta umum',
    ];
    $stmtUp = $pdo->prepare('UPDATE upskilling_courses SET target_audience = :ta, prerequisites = :pr WHERE id = :id');
    foreach ($upRows as $ur) {
        $stmtUp->execute([
            ':ta' => strtr((string) $ur['target_audience'], $upRepl),
            ':pr' => strtr((string) $ur['prerequisites'], $upRepl),
            ':id' => (int) $ur['id'],
        ]);
    }

    // 13. Artikel Jurnal (tabel articles — bersihkan seluruh istilah formal di judul, excerpt, dan isi ID/EN)
    $articleTitleFixes = [
        1 => [
            'Panduan Menguasai Algoritma, Struktur Data & Big-O Notation untuk Developer Pemula',
            'Mastering Algorithms, Data Structures & Big-O Notation for Aspiring Developers',
            'Cara memahami kompleksitas waktu, array, linked list, stack, queue, hingga tree secara visual agar lolos tes coding & mahir membangun aplikasi efisien.',
            'A visual guide to time complexity, arrays, linked lists, stacks, queues, and trees to excel in technical interviews and build fast applications.',
        ],
        3 => [
            'Cara Cepat Menyusun Diagram UML, BPMN & Normalisasi ERD Siap Presentasi Klien',
            'How to Design Clean UML, BPMN & Normalized ERD Diagrams for Real Projects',
            'Panduan langkah demi langkah menyusun Use Case, Activity Diagram, dan struktur database relasional tanpa redundansi untuk proyek aplikasi bisnis.',
            'Step-by-step guide to crafting Use Case, Activity Diagrams, and clean relational databases for real-world business applications.',
        ],
        5 => [
            'Strategi Membangun Aplikasi Bisnis PHP/MySQL Siap Pakai dari Nol hingga Deploy',
            'Building Production-Ready PHP/MySQL Business Apps from Scratch to Deploy',
            'Panduan praktik membangun aplikasi CRUD bisnis (kasir, inventori, arsip digital) lengkap dengan autentikasi aman dan laporan PDF/Excel.',
            'Hands-on guide to building business CRUD applications (POS, inventory, digital archives) with secure auth and PDF/Excel reporting.',
        ],
        8 => [
            'Bedah Tuntas Perhitungan PPh Pasal 21, PPN & Praktik Pelaporan SPT Coretax',
            'Complete Guide to PPh 21, VAT & Digital Tax Reporting Practice',
            'Panduan praktik hitung pajak karyawan, pajak transaksi usaha, dan pelaporan pajak digital untuk staf keuangan maupun pemilik UMKM.',
            'Practical walkthrough of payroll tax, business VAT calculation, and digital tax filing for finance staff and SME owners.',
        ],
        9 => [
            'Memahami Rumus NPV, IRR & Rasio Keuangan untuk Keputusan Investasi Bisnis',
            'Mastering NPV, IRR & Financial Ratios for Smart Business Decisions',
            'Cara cepat membaca laporan keuangan dan menghitung kelayakan investasi proyek bisnis dengan template Excel praktis.',
            'Quickly analyze financial statements and evaluate business investment feasibility using practical Excel templates.',
        ],
        13 => [
            'Tutorial Praktis Analisis Data Survei, Validitas & Regresi untuk Riset SDM & Pasar',
            'Practical Survey Data Analysis, Validity & Regression for HR & Market Research',
            'Langkah mudah mengolah data kuesioner kepuasan pelanggan dan karyawan menggunakan tools statistik modern hingga interpretasi grafik.',
            'Simple steps to analyze customer and employee survey datasets using modern analytics tools with clear visual reporting.',
        ],
        14 => [
            'Panduan Praktik Wawancara Kompetensi (BEI), Observasi & Asesmen Kandidat Kerja',
            'Practical Guide to Competency Interviews, Observation & Candidate Assessment',
            'Teknik wawancara terstruktur, penyusunan rubrik penilaian kandidat, dan pelaporan hasil asesmen profesional untuk praktisi HR.',
            'Structured interviewing techniques, scoring rubrics, and professional assessment reporting for HR practitioners.',
        ],
    ];
    $stmtArtFix = $pdo->prepare('UPDATE articles SET title = :t, title_en = :te, excerpt = :e, excerpt_en = :ee WHERE id = :id');
    foreach ($articleTitleFixes as $id => [$t, $te, $e, $ee]) {
        $stmtArtFix->execute([':t' => $t, ':te' => $te, ':e' => $e, ':ee' => $ee, ':id' => $id]);
    }

    // Sweep replacement pada seluruh teks artikel (ID, EN & tags) agar tidak tersisa 1 pun kata formal
    $allArticles = $pdo->query('SELECT id, title, title_en, excerpt, excerpt_en, content, content_en, tags FROM articles')->fetchAll();
    $idRepl = [
        'mahasiswa Teknik Informatika' => 'peserta jalur Coding & Software Engineering',
        'Mahasiswa Teknik Informatika' => 'Peserta jalur Coding & Software Engineering',
        'mahasiswa TI' => 'peserta IT & Coding',
        'Mahasiswa TI' => 'Peserta IT & Coding',
        'Mahasiswa D3 Manajemen Informatika' => 'Peserta jalur Web & Aplikasi Bisnis',
        'mahasiswa Sistem Informasi' => 'peserta jalur Data & Sistem Bisnis',
        'mahasiswa Manajemen Bisnis' => 'peserta jalur Bisnis & Keuangan',
        'mahasiswa Ilmu Hukum' => 'peserta jalur Legalitas Usaha',
        'mahasiswa DKV' => 'peserta jalur UI/UX & Desain Kreatif',
        'fakultas hukum' => 'lembaga pelatihan hukum',
        'Fakultas Hukum' => 'Lembaga Pelatihan Hukum',
        'fakultas' => 'akademi',
        'Fakultas' => 'Akademi',
        'mahasiswa' => 'peserta kursus',
        'Mahasiswa' => 'Peserta Kursus',
        'dosen penguji' => 'klien & reviewer proyek',
        'Dosen Penguji' => 'Klien & Reviewer Proyek',
        'revisi dosen' => 'revisi berulang',
        'Revisi Dosen' => 'Revisi Berulang',
        'dosen' => 'tutor praktisi',
        'Dosen' => 'Tutor Praktisi',
        'semester awal' => 'tahap awal belajar',
        'Semester awal' => 'Tahap awal belajar',
        'semester' => 'batch kursus',
        'Semester' => 'Batch Kursus',
        'UTS & UAS' => 'evaluasi proyek & sertifikasi',
        'UTS/UAS' => 'evaluasi proyek & sertifikasi',
        'saat UTS' => 'saat praktik kerja',
        'UTS' => 'Evaluasi Praktik',
        'UAS' => 'Proyek Akhir',
        'tugas praktikum' => 'Tugas Mandiri praktik',
        'Tugas praktikum' => 'Tugas Mandiri praktik',
        'tugas kuliah' => 'Tugas Mandiri kursus',
        'mata kuliah' => 'modul kursus',
        'Mata kuliah' => 'Modul kursus',
        'Mata Kuliah' => 'Modul Kursus',
        'SKS' => 'jam praktik',
        'skripsi' => 'Proyek Akhir portofolio',
        'Skripsi' => 'Proyek Akhir',
        'kuliah' => 'kursus nonformal',
        'Kuliah' => 'Kursus Nonformal',
        'kampus' => 'industri',
        'Kampus' => 'Industri',
        'jurusan' => 'bidang UP SKILLING',
        'Jurusan' => 'Bidang UP SKILLING',
        'KKI' => 'proyek industri',
        'Vokasi D3' => 'Terapan',
        'IPK' => 'skor sertifikat',
    ];
    $enRepl = [
        'CS Students' => 'Aspiring Developers',
        'university students' => 'course learners',
        'University students' => 'Course learners',
        'college students' => 'course learners',
        'College students' => 'Course learners',
        'students' => 'learners',
        'Students' => 'Learners',
        'student' => 'learner',
        'Student' => 'Learner',
        'Computer Science exams' => 'technical assessments',
        'midterm exams' => 'practical assessments',
        'final exams' => 'final projects',
        'exams' => 'assessments',
        'exam' => 'assessment',
        'thesis' => 'capstone portfolio project',
        'Thesis' => 'Capstone Portfolio Project',
        'lecturer' => 'practitioner tutor',
        'Lecturer' => 'Practitioner Tutor',
        'campus' => 'workplace',
        'Campus' => 'Workplace',
        'semester' => 'course batch',
        'Semester' => 'Course Batch',
        'GPA' => 'certificate score',
    ];

    $updArt = $pdo->prepare('UPDATE articles SET title = :t, title_en = :te, excerpt = :e, excerpt_en = :ee, content = :c, content_en = :ce, tags = :tg WHERE id = :id');
    foreach ($allArticles as $a) {
        $updArt->execute([
            ':t'  => strtr((string) $a['title'], $idRepl),
            ':te' => strtr((string) $a['title_en'], $enRepl),
            ':e'  => strtr((string) $a['excerpt'], $idRepl),
            ':ee' => strtr((string) $a['excerpt_en'], $enRepl),
            ':c'  => strtr((string) $a['content'], $idRepl),
            ':ce' => strtr((string) $a['content_en'], $enRepl),
            ':tg' => strtr((string) ($a['tags'] ?? ''), $idRepl),
            ':id' => (int) $a['id'],
        ]);
    }

    $pdo->commit();
    echo "MIGRATE_NONFORMAL_OK: Seluruh tabel database Ruang Belajar berhasil dikonversi ke 100% Pendidikan Nonformal UP SKILLING.\n";
} catch (\Throwable $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    fwrite(STDERR, 'MIGRATION ERROR: ' . $e->getMessage() . "\n");
    exit(1);
}
