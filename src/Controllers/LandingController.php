<?php

declare(strict_types=1);

/**
 * Ruang Belajar — Landing Page Les Privat Kuliah & Registrasi Langganan Paket Belajar
 *
 * @author    Muhammad Ikhsan Habibie
 * @copyright Copyright (c) 2026 Muhammad Ikhsan Habibie. All Rights Reserved.
 */
namespace App\Controllers;

use App\Core\Auth;
use App\Core\Database;
use App\Core\Flash;
use App\Core\Lang;
use App\Core\Validator;
use App\Core\View;
use DateTimeImmutable;

class LandingController
{
    /**
     * Metadata tampilan visual untuk setiap kode jurusan di landing page.
     */
    private function majorCatalogMeta(): array
    {
        return [
            'TI' => [
                'category' => 'teknologi',
                'category_label' => 'Teknologi & IT',
                'icon' => 'bi-code-slash',
                'accent' => '#1d4ed8',
                'gradient' => 'linear-gradient(135deg, #0f172a 0%, #1d4ed8 100%)',
                'image' => 'ti.jpg',
                'overlay' => 'linear-gradient(180deg, rgba(15,23,42,0.18) 0%, rgba(15,23,42,0.42) 45%, rgba(12,31,92,0.94) 100%)',
                'tagline' => 'Kuasai Algoritma, Struktur Data, Web Fullstack, Basis Data hingga Kecerdasan Buatan.',
                'highlights' => ['Live Coding & Debugging', 'Proyek Aplikasi Nyata', 'Persiapan UTS/UAS Praktikum'],
                'outcomes' => ['Fullstack Web Developer', 'Software Engineer', 'Data & AI Specialist', 'Cloud / DevOps Engineer'],
                'benefits' => [
                    ['icon' => 'bi-terminal-fill', 'color' => 'primary', 'title' => 'Live Coding & Debugging 1-on-1', 'desc' => 'Mentor bantu bedah error kode (PHP, Python, Java, SQL) langsung secara interaktif sampai program berjalan mulus.'],
                    ['icon' => 'bi-laptop-fill', 'color' => 'success', 'title' => 'Portal Mahasiswa & Modul 16 Sesi', 'desc' => 'Akses materi PDF, source code, video pembahasan, dan forum diskusi tiap pertemuan di LMS Ruang Belajar.'],
                    ['icon' => 'bi-diagram-2-fill', 'color' => 'info', 'title' => 'Pendampingan Proyek & Praktikum', 'desc' => 'Dibimbing menyusun ERD, UML, aplikasi MVC, hingga proyek besar untuk portofolio GitHub & nilai praktikum A.'],
                    ['icon' => 'bi-journal-check', 'color' => 'warning', 'title' => 'Bedah Soal UTS, UAS & Kuis', 'desc' => 'Latihan soal algoritma, kompleksitas, dan studi kasus rekayasa perangkat lunak untuk target IPK 3.8+.'],
                    ['icon' => 'bi-chat-dots-fill', 'color' => 'danger', 'title' => 'Koreksi Tugas + Feedback Mentor', 'desc' => 'Unggah tugas & formatif langsung di LMS, dapatkan penilaian transparan serta catatan perbaikan baris kode.'],
                    ['icon' => 'bi-award-fill', 'color' => 'primary', 'title' => 'Kesiapan Skripsi & Karier Tech', 'desc' => 'Rekomendasi topik tugas akhir, arsitektur sistem, serta latihan presentasi teknis layaknya engineer profesional.'],
                ],
            ],
            'SI' => [
                'category' => 'teknologi',
                'category_label' => 'Teknologi & IT',
                'icon' => 'bi-diagram-3-fill',
                'accent' => '#0f766e',
                'gradient' => 'linear-gradient(135deg, #064e3b 0%, #0f766e 100%)',
                'image' => 'si.jpg',
                'overlay' => 'linear-gradient(180deg, rgba(6,78,59,0.18) 0%, rgba(6,78,59,0.42) 45%, rgba(6,60,49,0.94) 100%)',
                'tagline' => 'Pendampingan Analisis Sistem, UML, BPMN, UI/UX, ERP hingga Business Intelligence.',
                'highlights' => ['Pemodelan UML & ERD', 'Analisis Proses Bisnis', 'Desain Sistem Enterprise'],
                'outcomes' => ['System Analyst', 'IT Business Analyst', 'Product / UI-UX Designer', 'BI & Data Analyst'],
                'benefits' => [
                    ['icon' => 'bi-diagram-3-fill', 'color' => 'success', 'title' => 'Praktik UML, BPMN & ERD Draw.io', 'desc' => 'Bimbingan langkah demi langkah menyusun Use Case, Activity, Sequence Diagram & normalisasi database yang rapi.'],
                    ['icon' => 'bi-window-desktop', 'color' => 'primary', 'title' => 'Prototyping UI/UX & Studi Kasus ERP', 'desc' => 'Belajar merancang antarmuka sistem informasi bisnis dan integrasi proses perusahaan berbasis kasus nyata.'],
                    ['icon' => 'bi-bar-chart-line-fill', 'color' => 'info', 'title' => 'Dashboard BI & Data Warehouse', 'desc' => 'Pahami konsep ETL, star schema, OLAP, dan visualisasi data eksekutif untuk tugas proyek & presentasi.'],
                    ['icon' => 'bi-laptop-fill', 'color' => 'warning', 'title' => 'Akses LMS & Template Dokumen SRS', 'desc' => 'Gratis unduh template SRS, laporan analisis sistem (Word/Excel/PDF), video & forum diskusi mentor 16 sesi.'],
                    ['icon' => 'bi-patch-check-fill', 'color' => 'danger', 'title' => 'Evaluasi Tugas & Persiapan Ujian', 'desc' => 'Koreksi langsung laporan proyek TI, manajemen risiko, serta simulasi soal UTS & UAS bersama mentor.'],
                    ['icon' => 'bi-briefcase-fill', 'color' => 'success', 'title' => 'Portofolio Siap Magang & Skripsi', 'desc' => 'Hasil tugas sistem informasi Anda dipoles menjadi portofolio kuat untuk melamar magang BUMN & startup.'],
                ],
            ],
            'MI' => [
                'category' => 'teknologi',
                'category_label' => 'Teknologi & IT',
                'icon' => 'bi-hdd-network-fill',
                'accent' => '#4338ca',
                'gradient' => 'linear-gradient(135deg, #1e1b4b 0%, #4338ca 100%)',
                'image' => 'mi.jpg',
                'overlay' => 'linear-gradient(180deg, rgba(30,27,75,0.18) 0%, rgba(30,27,75,0.44) 45%, rgba(30,27,75,0.94) 100%)',
                'tagline' => 'Fokus vokasi praktis: Web Aplikasi Bisnis PHP/MySQL, Jaringan Komputer & Administrasi Server.',
                'highlights' => ['Praktikum PHP & MySQL', 'Lab Jaringan & Server', 'Siap Tugas Akhir Vokasi'],
                'outcomes' => ['Web Application Developer', 'IT Support & SysAdmin', 'Network Administrator', 'Database Operator'],
                'benefits' => [
                    ['icon' => 'bi-filetype-php', 'color' => 'primary', 'title' => 'Bikin Aplikasi Bisnis dari Nol', 'desc' => 'Praktek langsung membangun CRUD PHP & MySQL (sistem kasir, arsip, akademik) sampai siap demo ke dosen.'],
                    ['icon' => 'bi-router-fill', 'color' => 'info', 'title' => 'Simulasi Jaringan & Server Linux', 'desc' => 'Bimbingan konfigurasi IP/subnetting, DNS, web server lokal (XAMPP/Linux), dan troubleshooting jaringan.'],
                    ['icon' => 'bi-laptop-fill', 'color' => 'success', 'title' => 'Portal Mahasiswa & Bank Modul', 'desc' => 'Materi praktikum 16 pertemuan, template laporan, video tutorial, serta diskusi terstruktur di LMS.'],
                    ['icon' => 'bi-clipboard2-check-fill', 'color' => 'warning', 'title' => 'Pendampingan KKI / Magang & TA', 'desc' => 'Siap bantu menyusun aplikasi proyek KKI, manual book penggunaan sistem, hingga persiapan sidang D3.'],
                    ['icon' => 'bi-check2-circle', 'color' => 'danger', 'title' => 'Review Tugas & Persiapan Ujian', 'desc' => 'Pembahasan soal ujian praktikum & teori disertai koreksi langsung oleh mentor vokasi berpengalaman.'],
                    ['icon' => 'bi-rocket-takeoff-fill', 'color' => 'primary', 'title' => 'Skill Siap Kerja Industri IT', 'desc' => 'Kurikulum difokuskan pada keterampilan praktis yang paling dicari perusahaan saat rekrutmen lulusan D3.'],
                ],
            ],
            'AK' => [
                'category' => 'bisnis',
                'category_label' => 'Ekonomi & Bisnis',
                'icon' => 'bi-calculator-fill',
                'accent' => '#b45309',
                'gradient' => 'linear-gradient(135deg, #451a03 0%, #b45309 100%)',
                'image' => 'ak.jpg',
                'overlay' => 'linear-gradient(180deg, rgba(69,26,3,0.16) 0%, rgba(69,26,3,0.44) 45%, rgba(69,26,3,0.94) 100%)',
                'tagline' => 'Bedah tuntas Siklus Akuntansi, PSAK, Akuntansi Biaya, Perpajakan SPT & Audit Keuangan.',
                'highlights' => ['Latihan Jurnal & Neraca', 'Simulasi PPh & PPN', 'Studi Kasus Laporan PSAK'],
                'outcomes' => ['Staff Akuntansi / Accounting', 'Tax Specialist / Konsultan Pajak', 'Internal & External Auditor', 'Financial Analyst'],
                'benefits' => [
                    ['icon' => 'bi-file-earmark-spreadsheet-fill', 'color' => 'warning', 'title' => 'Praktikum Siklus & Excel Akuntansi', 'desc' => 'Kuasai jurnal umum, penyesuaian, neraca lajur, hingga laporan laba rugi & arus kas memakai template Excel rapi.'],
                    ['icon' => 'bi-receipt-cutoff', 'color' => 'danger', 'title' => 'Simulasi Pajak PPh 21/23, PPN & SPT', 'desc' => 'Latihan hitung pajak terkini, rekonsiliasi fiskal, dan praktik pengisian e-Filing sesuai regulasi terbaru.'],
                    ['icon' => 'bi-calculator-fill', 'color' => 'primary', 'title' => 'Bedah Akuntansi Biaya & Audit', 'desc' => 'Pahami job order costing, process costing, varians biaya, dan kertas kerja audit tanpa bingung rumus.'],
                    ['icon' => 'bi-laptop-fill', 'color' => 'success', 'title' => 'Akses Penuh LMS & Kertas Kerja', 'desc' => 'Unduh kertas kerja Excel, handout PSAK (PDF), video pembahasan soal, dan forum tanya jawab 16 sesi.'],
                    ['icon' => 'bi-award-fill', 'color' => 'info', 'title' => 'Tryout & Drill Soal UTS/UAS', 'desc' => 'Pembahasan tuntas soal hitungan panjang dengan metode cepat & teliti agar neraca selalu balance saat ujian.'],
                    ['icon' => 'bi-briefcase-fill', 'color' => 'warning', 'title' => 'Siap Brevet Pajak & Karier KAP', 'desc' => 'Dibimbing praktisi bersertifikat CA/Akuntan sehingga siap tembus magang KAP maupun perusahaan multinasional.'],
                ],
            ],
            'MN' => [
                'category' => 'bisnis',
                'category_label' => 'Ekonomi & Bisnis',
                'icon' => 'bi-graph-up-arrow',
                'accent' => '#047857',
                'gradient' => 'linear-gradient(135deg, #064e3b 0%, #059669 100%)',
                'image' => 'mn.jpg',
                'overlay' => 'linear-gradient(180deg, rgba(6,78,59,0.16) 0%, rgba(6,78,59,0.42) 45%, rgba(4,62,47,0.94) 100%)',
                'tagline' => 'Pahami Manajemen Keuangan, Strategi Pemasaran Digital, SDM & Analisis Kasus Bisnis.',
                'highlights' => ['Analisis Rasio & NPV/IRR', 'Strategi Digital Branding', 'Presentasi Case Study'],
                'outcomes' => ['Business Development', 'Digital Marketing Strategist', 'Corporate Finance Analyst', 'HR & Operations Manager'],
                'benefits' => [
                    ['icon' => 'bi-cash-coin', 'color' => 'success', 'title' => 'Kuasai Hitungan Keuangan (NPV/IRR)', 'desc' => 'Bimbingan langkah demi langkah time value of money, rasio keuangan, WACC, dan valuasi investasi bisnis.'],
                    ['icon' => 'bi-megaphone-fill', 'color' => 'primary', 'title' => 'Strategi Marketing & Digital Branding', 'desc' => 'Bedah framework STP, 7P, funnel kampanye digital, hingga riset konsumen berbasis studi kasus brand nyata.'],
                    ['icon' => 'bi-easel2-fill', 'color' => 'warning', 'title' => 'Coaching Presentasi & Case Study', 'desc' => 'Latihan menyusun slide analisis SWOT, Porter Five Forces & Balanced Scorecard yang memukau dosen penguji.'],
                    ['icon' => 'bi-laptop-fill', 'color' => 'info', 'title' => 'LMS 16 Sesi & Template Bisnis', 'desc' => 'Akses modul materi, template business plan, kalkulator rasio Excel, video, dan diskusi kelas privat.'],
                    ['icon' => 'bi-clipboard-data-fill', 'color' => 'danger', 'title' => 'Review Makalah, Tugas & UTS/UAS', 'desc' => 'Koreksi makalah analisis manajemen + latihan soal esai & hitungan agar nilai tugas dan ujian maksimal.'],
                    ['icon' => 'bi-trophy-fill', 'color' => 'success', 'title' => 'Siap Kompetisi Bisnis & Skripsi', 'desc' => 'Pendampingan olah kuesioner riset pemasaran/SDM serta persiapan lomba business case nasional.'],
                ],
            ],
            'HK' => [
                'category' => 'sosial',
                'category_label' => 'Hukum, Psikologi & Kreatif',
                'icon' => 'bi-bank2',
                'accent' => '#881337',
                'gradient' => 'linear-gradient(135deg, #4c0519 0%, #9f1239 100%)',
                'image' => 'hk.jpg',
                'overlay' => 'linear-gradient(180deg, rgba(76,5,25,0.16) 0%, rgba(76,5,25,0.44) 45%, rgba(76,5,25,0.94) 100%)',
                'tagline' => 'Kupas tuntas Hukum Perdata, Pidana, Hukum Bisnis, Legal Drafting & Analisis Putusan.',
                'highlights' => ['Bedah Pasal & Yurisprudensi', 'Praktik Legal Drafting', 'Argumentasi Hukum Terstruktur'],
                'outcomes' => ['Corporate Legal Officer', 'Advokat / Konsultan Hukum', 'Contract & Legal Drafter', 'Compliance Specialist'],
                'benefits' => [
                    ['icon' => 'bi-journal-bookmark-fill', 'color' => 'danger', 'title' => 'Bedah Pasal & Analisis Putusan', 'desc' => 'Belajar memetakan isu hukum (IRAC), menganalisis KUHPerdata/KUHP, dan mengkaji yurisprudensi secara tajam.'],
                    ['icon' => 'bi-file-earmark-text-fill', 'color' => 'primary', 'title' => 'Praktik Legal Drafting & Kontrak', 'desc' => 'Bimbingan menyusun draf perjanjian komersial, somasi, gugatan, serta legal opinion sesuai standar firma hukum.'],
                    ['icon' => 'bi-mic-fill', 'color' => 'warning', 'title' => 'Latihan Argumentasi & Sidang Semu', 'desc' => 'Asah logika hukum dan kemampuan berargumen lisan maupun tertulis untuk kelas diskusi, moot court, & ujian.'],
                    ['icon' => 'bi-laptop-fill', 'color' => 'info', 'title' => 'LMS 16 Pertemuan & Bank Contoh Draf', 'desc' => 'Unduh ringkasan UU, contoh kontrak bisnis (Word/PDF), video bedah kasus, serta forum diskusi bersama mentor.'],
                    ['icon' => 'bi-check-circle-fill', 'color' => 'success', 'title' => 'Koreksi Legal Memo & Esai Ujian', 'desc' => 'Setiap jawaban kasus dan makalah hukum dikoreksi struktur sitasi dan ketepatan dasar hukumnya.'],
                    ['icon' => 'bi-shield-check', 'color' => 'danger', 'title' => 'Pendampingan Riset & Skripsi Hukum', 'desc' => 'Bimbingan metode penelitian hukum normatif/empiris hingga siap menghadapi sidang skripsi & PKPA.'],
                ],
            ],
            'PS' => [
                'category' => 'sosial',
                'category_label' => 'Hukum, Psikologi & Kreatif',
                'icon' => 'bi-heart-pulse-fill',
                'accent' => '#6d28d9',
                'gradient' => 'linear-gradient(135deg, #2e1065 0%, #7c3aed 100%)',
                'image' => 'ps.jpg',
                'overlay' => 'linear-gradient(180deg, rgba(46,16,101,0.16) 0%, rgba(46,16,101,0.44) 45%, rgba(46,16,101,0.94) 100%)',
                'tagline' => 'Bimbingan Statistika Psikologi (SPSS/JASP), Psikodiagnostika, Klinis & Riset Eksperimen.',
                'highlights' => ['Olah Data SPSS & JASP', 'Penyusunan Skala & Alat Ukur', 'Studi Kasus Asesmen Klinis'],
                'outcomes' => ['HR Assessment & Recruiter', 'Asisten Peneliti Psikologi', 'Konselor & Edukator', 'People Development Specialist'],
                'benefits' => [
                    ['icon' => 'bi-bar-chart-steps', 'color' => 'primary', 'title' => 'Praktek Olah Data SPSS & JASP', 'desc' => 'Kuasai uji normalitas, korelasi, regresi, ANOVA, hingga interpretasi tabel output statistik tanpa pusing.'],
                    ['icon' => 'bi-clipboard2-pulse-fill', 'color' => 'danger', 'title' => 'Konstruksi Skala & Alat Ukur', 'desc' => 'Dibimbing merancang blueprint skala psikologi, uji validitas & reliabilitas Cronbach Alpha untuk tugas riset.'],
                    ['icon' => 'bi-people-fill', 'color' => 'info', 'title' => 'Simulasi Wawancara & Observasi', 'desc' => 'Latihan teknik anamnesis, observasi perilaku, dan penyusunan laporan praktikum psikodiagnostika yang etis.'],
                    ['icon' => 'bi-laptop-fill', 'color' => 'success', 'title' => 'Portal LMS, Dataset & Panduan APA 7', 'desc' => 'Akses modul 16 pertemuan, template sitasi APA Style edisi 7, dataset latihan SPSS, serta diskusi mentor.'],
                    ['icon' => 'bi-patch-check-fill', 'color' => 'warning', 'title' => 'Review Laporan Praktikum & Ujian', 'desc' => 'Feedback terperinci pada laporan praktikum & latihan soal studi kasus psikologi perkembangan hingga klinis.'],
                    ['icon' => 'bi-mortarboard-fill', 'color' => 'primary', 'title' => 'Siap Skripsi Kuantitatif & Kualitatif', 'desc' => 'Pendampingan penentuan variabel, kajian pustaka jurnal bereputasi, dan analisis data hingga lulus sidang.'],
                ],
            ],
            'DKV' => [
                'category' => 'sosial',
                'category_label' => 'Hukum, Psikologi & Kreatif',
                'icon' => 'bi-palette-fill',
                'accent' => '#be185d',
                'gradient' => 'linear-gradient(135deg, #500724 0%, #db2777 100%)',
                'image' => 'dkv.jpg',
                'overlay' => 'linear-gradient(180deg, rgba(80,7,36,0.16) 0%, rgba(80,7,36,0.44) 45%, rgba(80,7,36,0.94) 100%)',
                'tagline' => 'Asah skill Tipografi, Branding, Desain UI/UX Figma, Prototyping & Motion Graphic.',
                'highlights' => ['Review Portofolio 1-on-1', 'Design System & Figma', 'Brand Identity & Motion'],
                'outcomes' => ['UI/UX Product Designer', 'Brand & Graphic Designer', 'Motion Designer', 'Creative Art Director'],
                'benefits' => [
                    ['icon' => 'bi-brush-fill', 'color' => 'danger', 'title' => 'Kritik Karya & Review Portofolio 1-on-1', 'desc' => 'Mentor desainer senior membedah layout, tipografi, warna & storytelling karyamu agar naik level seketika.'],
                    ['icon' => 'bi-phone-fill', 'color' => 'primary', 'title' => 'Mastering Figma, UI/UX & Prototype', 'desc' => 'Belajar auto-layout, design system, komponen interaktif, dan usability testing untuk tugas studio & magang.'],
                    ['icon' => 'bi-layers-fill', 'color' => 'warning', 'title' => 'Brand Guideline & Visual Identity', 'desc' => 'Panduan lengkap merancang logo system, kemasan, poster editorial, hingga presentasi konsep kreatif ke dosen.'],
                    ['icon' => 'bi-laptop-fill', 'color' => 'info', 'title' => 'LMS 16 Sesi + Resource Kit Desain', 'desc' => 'Akses modul visual, grid template, video tutorial, forum critique session & upload tugas desain di LMS.'],
                    ['icon' => 'bi-stars', 'color' => 'success', 'title' => 'Pendampingan Tugas Besar & Pameran', 'desc' => 'Siap kawal revisi tugas studio mingguan, konsep karya UTS/UAS, hingga persiapan pameran & sidang TA DKV.'],
                    ['icon' => 'bi-globe2', 'color' => 'danger', 'title' => 'Portofolio Siap Behance & Industri', 'desc' => 'Setiap tugas kuliah diarahkan menjadi studi kasus portofolio Behance/Dribbble yang siap dilirik agensi.'],
                ],
            ],
        ];
    }

    private function loadMajorsWithCourses(): array
    {
        $pdo = Database::getConnection();
        $metaMap = $this->majorCatalogMeta();

        $majors = $pdo->query(
            "SELECT sp.*,
                    (SELECT COUNT(*) FROM courses c WHERE c.study_program_id = sp.id AND c.is_active = 1) AS course_count,
                    (SELECT COUNT(*) FROM lecturers l WHERE l.study_program_id = sp.id AND l.status = 'aktif') AS mentor_count,
                    (SELECT COUNT(*) FROM students s WHERE s.study_program_id = sp.id AND s.status = 'aktif') AS student_count,
                    u.full_name AS head_mentor_name
             FROM study_programs sp
             LEFT JOIN lecturers hl ON hl.id = sp.head_lecturer_id
             LEFT JOIN users u ON u.id = hl.user_id
             ORDER BY sp.id ASC"
        )->fetchAll();

        $coursesRows = $pdo->query(
            "SELECT id, study_program_id, code, name, credits, semester_recommended, course_type, description
             FROM courses
             WHERE is_active = 1
             ORDER BY study_program_id ASC, semester_recommended ASC, code ASC"
        )->fetchAll();

        $coursesByProdi = [];
        foreach ($coursesRows as $c) {
            $coursesByProdi[(int) $c['study_program_id']][] = $c;
        }

        foreach ($majors as &$m) {
            $code = strtoupper((string) $m['code']);
            $m['meta'] = $metaMap[$code] ?? [
                'category' => 'teknologi',
                'category_label' => 'Program Kuliah',
                'icon' => 'bi-mortarboard-fill',
                'accent' => '#1d4ed8',
                'gradient' => 'linear-gradient(135deg, #0f172a 0%, #1d4ed8 100%)',
                'tagline' => 'Bimbingan les privat kuliah terstruktur dengan mentor spesialis jurusan & LMS terintegrasi.',
                'highlights' => ['Sesi Privat Fleksibel', 'Modul 16 Pertemuan', 'Pendampingan UTS & UAS'],
            ];
            $m['courses'] = $coursesByProdi[(int) $m['id']] ?? [];
        }
        unset($m);

        return $majors;
    }

    private function loadPackages(): array
    {
        $pdo = Database::getConnection();
        $packages = $pdo->query(
            "SELECT * FROM learning_packages WHERE is_active = 1 ORDER BY id ASC"
        )->fetchAll();

        foreach ($packages as &$pkg) {
            $decoded = json_decode((string) ($pkg['features_json'] ?? '[]'), true);
            $pkg['features'] = is_array($decoded) ? $decoded : [];
            $orig = max(1, (int) $pkg['price_original']);
            $disc = (int) $pkg['price_discount'];
            $pkg['save_amount'] = max(0, $orig - $disc);
            $pkg['save_percent'] = (int) round(($pkg['save_amount'] / $orig) * 100);
        }
        unset($pkg);

        return $packages;
    }

    private function loadAcademies(): array
    {
        $pdo = Database::getConnection();
        $rows = $pdo->query(
            "SELECT a.*,
                    (SELECT COUNT(*) FROM upskilling_courses uc WHERE uc.academy_id = a.id AND uc.is_active = 1) AS course_count
             FROM upskilling_academies a
             ORDER BY a.sort_order ASC, a.id ASC"
        )->fetchAll();

        foreach ($rows as &$r) {
            $depts = json_decode((string) ($r['departments_json'] ?? '[]'), true);
            $r['departments'] = is_array($depts) ? $depts : [];
        }
        unset($r);
        return $rows;
    }

    private function loadUpskillingCourses(?string $academyCode = null): array
    {
        $pdo = Database::getConnection();
        $sql = "SELECT uc.*, a.code AS academy_code, a.name AS academy_name, a.short_name AS academy_short,
                       a.accent_color, a.gradient_css, a.icon_class
                FROM upskilling_courses uc
                INNER JOIN upskilling_academies a ON a.id = uc.academy_id
                WHERE uc.is_active = 1";
        $params = [];
        if ($academyCode !== null && $academyCode !== '') {
            $sql .= ' AND LOWER(a.code) = :ac';
            $params[':ac'] = strtolower($academyCode);
        }
        $sql .= ' ORDER BY a.sort_order ASC, uc.id ASC';
        $st = $pdo->prepare($sql);
        $st->execute($params);
        $rows = $st->fetchAll();

        foreach ($rows as &$r) {
            $syl = json_decode((string) ($r['syllabus_json'] ?? '[]'), true);
            $r['syllabus'] = is_array($syl) ? $syl : [];
            $r['tools_list'] = array_values(array_filter(array_map('trim', explode(',', (string) $r['tools']))));
        }
        unset($r);
        return $rows;
    }

    private function loadFeaturedTutors(): array
    {
        $pdo = Database::getConnection();
        $rows = $pdo->query("SELECT * FROM featured_tutors ORDER BY sort_order ASC, id ASC LIMIT 4")->fetchAll();
        foreach ($rows as &$r) {
            $sk = json_decode((string) ($r['skills_json'] ?? '[]'), true);
            $r['skills'] = is_array($sk) ? $sk : [];
        }
        unset($r);
        return $rows;
    }

    private function loadEvents(?string $type = null): array
    {
        $pdo = Database::getConnection();
        $sql = "SELECT e.*,
                       (SELECT COUNT(*) FROM event_registrations er WHERE er.event_id = e.id) AS registered_count
                FROM events e
                WHERE e.is_active = 1";
        $params = [];
        if ($type !== null && in_array($type, ['seminar', 'workshop'], true)) {
            $sql .= ' AND e.event_type = :t';
            $params[':t'] = $type;
        }
        $sql .= ' ORDER BY e.is_featured DESC, e.event_date ASC, e.id ASC';
        $st = $pdo->prepare($sql);
        $st->execute($params);
        $rows = $st->fetchAll();
        foreach ($rows as &$r) {
            $ag = json_decode((string) ($r['agenda_json'] ?? '[]'), true);
            $bf = json_decode((string) ($r['benefits_json'] ?? '[]'), true);
            $r['agenda'] = is_array($ag) ? $ag : [];
            $r['benefits'] = is_array($bf) ? $bf : [];
        }
        unset($r);
        return $rows;
    }

    public function index(): string
    {
        $pdo = Database::getConnection();
        $majors = $this->loadMajorsWithCourses();
        $packages = $this->loadPackages();
        $academies = $this->loadAcademies();
        $upskillingCourses = $this->loadUpskillingCourses();
        $featuredTutors = $this->loadFeaturedTutors();
        $workshops = $this->loadEvents('workshop');
        $seminars = $this->loadEvents('seminar');

        $search = trim((string) ($_GET['search'] ?? ''));

        $stats = [
            'academies' => count($academies),
            'departments' => 18,
            'upskilling_courses' => count($upskillingCourses),
            'phase1_courses' => count(array_filter($upskillingCourses, static fn ($c) => (int) $c['launch_phase'] === 1)),
            'majors' => count($majors),
            'courses' => count($upskillingCourses),
            'mentors' => (int) $pdo->query("SELECT COUNT(*) FROM lecturers WHERE status = 'aktif'")->fetchColumn(),
            'students' => (int) $pdo->query("SELECT COUNT(*) FROM students WHERE status = 'aktif'")->fetchColumn(),
            'subscriptions' => (int) $pdo->query("SELECT COUNT(*) FROM student_subscriptions WHERE status = 'active'")->fetchColumn(),
        ];

        $featuredArticles = $pdo->query(
            "SELECT a.*, sp.code AS prodi_code, sp.name AS prodi_name, sp.degree_level
             FROM articles a
             INNER JOIN study_programs sp ON sp.id = a.study_program_id
             ORDER BY a.views_count DESC, a.published_at DESC
             LIMIT 4"
        )->fetchAll();

        return View::render('landing/home', [
            'title' => 'Ruang Belajar — UP SKILLING, Kursus Nonformal, Workshop & Seminar Bersertifikat',
            'majors' => $majors,
            'academies' => $academies,
            'upskillingCourses' => $upskillingCourses,
            'featuredTutors' => $featuredTutors,
            'workshops' => $workshops,
            'seminars' => $seminars,
            'packages' => $packages,
            'stats' => $stats,
            'searchQuery' => $search,
            'featuredArticles' => $featuredArticles,
        ], null);
    }

    public function showUpskillingCatalog(): string
    {
        $academies = $this->loadAcademies();
        $activeAc = strtolower(trim((string) ($_GET['academy'] ?? '')));
        $courses = $this->loadUpskillingCourses($activeAc !== '' ? $activeAc : null);

        return View::render('landing/upskilling_catalog', [
            'title' => 'Master Katalog UP SKILLING (40 Kursus) — Ruang Belajar',
            'academies' => $academies,
            'courses' => $courses,
            'activeAcademy' => $activeAc,
        ], null);
    }

    public function showUpskillingCourse(string $codeOrSlug): string
    {
        $pdo = Database::getConnection();
        $target = strtolower(trim($codeOrSlug));
        $st = $pdo->prepare(
            "SELECT uc.*, a.code AS academy_code, a.name AS academy_name, a.short_name AS academy_short,
                    a.accent_color, a.gradient_css, a.icon_class
             FROM upskilling_courses uc
             INNER JOIN upskilling_academies a ON a.id = uc.academy_id
             WHERE LOWER(uc.code) = :c1 OR LOWER(uc.slug) = :c2
             LIMIT 1"
        );
        $st->execute([':c1' => $target, ':c2' => $target]);
        $course = $st->fetch();
        if (!$course) {
            redirect('/#upskilling');
        }
        $course['syllabus'] = json_decode((string) ($course['syllabus_json'] ?? '[]'), true) ?: [];
        $course['tools_list'] = array_values(array_filter(array_map('trim', explode(',', (string) $course['tools']))));

        $relStmt = $pdo->prepare(
            "SELECT uc.*, a.code AS academy_code, a.short_name AS academy_short, a.accent_color
             FROM upskilling_courses uc
             INNER JOIN upskilling_academies a ON a.id = uc.academy_id
             WHERE uc.id <> :id AND uc.academy_id = :aid
             ORDER BY (uc.department = :dept) DESC, uc.launch_phase ASC, uc.id ASC
             LIMIT 3"
        );
        $relStmt->execute([
            ':id' => (int) $course['id'],
            ':aid' => (int) $course['academy_id'],
            ':dept' => (string) $course['department'],
        ]);
        $relatedCourses = $relStmt->fetchAll();

        $tutors = $this->loadFeaturedTutors();
        $academies = $this->loadAcademies();

        return View::render('landing/course_detail', [
            'title' => $course['code'] . ': ' . $course['title'] . ' — UP SKILLING Ruang Belajar',
            'course' => $course,
            'relatedCourses' => $relatedCourses,
            'tutors' => $tutors,
            'academies' => $academies,
        ], null);
    }

    public function showSeminars(): string
    {
        return $this->renderEventHub('seminar');
    }

    public function showWorkshops(): string
    {
        return $this->renderEventHub('workshop');
    }

    private function renderEventHub(string $type): string
    {
        $events = $this->loadEvents($type);
        $academies = $this->loadAcademies();
        $confirmedTicket = $_SESSION['_last_event_ticket'] ?? null;
        unset($_SESSION['_last_event_ticket']);

        $isWorkshop = ($type === 'workshop');
        return View::render('landing/events', [
            'title' => ($isWorkshop ? 'Workshop Praktik Langsung' : 'Seminar Nasional & Wawasan Industri') . ' — Ruang Belajar',
            'eventType' => $type,
            'events' => $events,
            'academies' => $academies,
            'confirmedTicket' => $confirmedTicket,
        ], null);
    }

    public function showEventDetail(string $slug): string
    {
        $pdo = Database::getConnection();
        $st = $pdo->prepare(
            "SELECT e.*,
                    (SELECT COUNT(*) FROM event_registrations er WHERE er.event_id = e.id) AS registered_count
             FROM events e
             WHERE e.slug = :slug AND e.is_active = 1 LIMIT 1"
        );
        $st->execute([':slug' => trim($slug)]);
        $event = $st->fetch();
        if (!$event) {
            redirect('/workshop');
        }
        $event['agenda'] = json_decode((string) ($event['agenda_json'] ?? '[]'), true) ?: [];
        $event['benefits'] = json_decode((string) ($event['benefits_json'] ?? '[]'), true) ?: [];

        $relatedCourse = null;
        if (!empty($event['related_course_code'])) {
            $rc = $pdo->prepare(
                "SELECT uc.*, a.short_name AS academy_short, a.accent_color
                 FROM upskilling_courses uc
                 INNER JOIN upskilling_academies a ON a.id = uc.academy_id
                 WHERE uc.code = :code LIMIT 1"
            );
            $rc->execute([':code' => $event['related_course_code']]);
            $relatedCourse = $rc->fetch() ?: null;
        }

        $confirmedTicket = $_SESSION['_last_event_ticket'] ?? null;
        unset($_SESSION['_last_event_ticket']);

        return View::render('landing/event_detail', [
            'title' => $event['title'] . ' — Ruang Belajar',
            'event' => $event,
            'relatedCourse' => $relatedCourse,
            'academies' => $this->loadAcademies(),
            'confirmedTicket' => $confirmedTicket,
        ], null);
    }

    public function registerEvent(): void
    {
        $eventId = (int) ($_POST['event_id'] ?? 0);
        $fullName = trim((string) ($_POST['full_name'] ?? ''));
        $gmail = strtolower(trim((string) ($_POST['gmail'] ?? '')));
        $phone = trim((string) ($_POST['phone'] ?? ''));
        $institution = trim((string) ($_POST['institution'] ?? ''));
        $role = trim((string) ($_POST['participant_role'] ?? 'Pelajar / Mahasiswa'));
        $returnTo = trim((string) ($_POST['return_to'] ?? ''));

        $pdo = Database::getConnection();
        $evStmt = $pdo->prepare('SELECT * FROM events WHERE id = :id AND is_active = 1 LIMIT 1');
        $evStmt->execute([':id' => $eventId]);
        $event = $evStmt->fetch();

        $fallbackUrl = $returnTo !== '' && str_starts_with($returnTo, '/')
            ? $returnTo
            : ($event ? '/events/' . $event['slug'] : '/workshop');

        $errors = [];
        if (!$event) {
            $errors['event_id'] = 'Kegiatan tidak ditemukan atau sudah ditutup.';
        }
        if (mb_strlen($fullName, 'UTF-8') < 3) {
            $errors['full_name'] = 'Nama lengkap minimal 3 karakter (akan dicetak pada E-Sertifikat).';
        }
        if ($gmail === '' || !filter_var($gmail, FILTER_VALIDATE_EMAIL)) {
            $errors['gmail'] = 'Format alamat Gmail tidak valid.';
        } elseif (!str_ends_with($gmail, '@gmail.com')) {
            $errors['gmail'] = 'Wajib menggunakan alamat Gmail aktif (@gmail.com) agar pengiriman E-Sertifikat berjalan lancar!';
        }
        if (strlen(preg_replace('/\D+/', '', $phone) ?? '') < 9) {
            $errors['phone'] = 'Nomor WhatsApp aktif minimal 9 digit.';
        }

        if ($event && empty($errors)) {
            $dup = $pdo->prepare('SELECT id FROM event_registrations WHERE event_id = :eid AND LOWER(gmail) = :g LIMIT 1');
            $dup->execute([':eid' => $eventId, ':g' => $gmail]);
            if ($dup->fetch()) {
                $errors['gmail'] = 'Alamat Gmail ' . $gmail . ' sudah terdaftar pada kegiatan ini.';
            }
        }

        if (!empty($errors)) {
            Flash::setOld($_POST);
            Flash::setErrors($errors);
            redirect($fallbackUrl);
        }

        $prefix = $event['event_type'] === 'workshop' ? 'WS' : 'SM';
        $ticketCode = $prefix . '-' . date('Ymd') . '-' . strtoupper(substr(bin2hex(random_bytes(3)), 0, 5));

        $ins = $pdo->prepare(
            'INSERT INTO event_registrations (event_id, ticket_code, full_name, gmail, phone, institution, participant_role, certificate_status)
             VALUES (:eid, :ticket, :name, :gmail, :phone, :inst, :role, "scheduled")'
        );
        $ins->execute([
            ':eid' => $eventId,
            ':ticket' => $ticketCode,
            ':name' => $fullName,
            ':gmail' => $gmail,
            ':phone' => $phone,
            ':inst' => $institution !== '' ? $institution : '-',
            ':role' => $role,
        ]);

        $_SESSION['_last_event_ticket'] = [
            'ticket_code' => $ticketCode,
            'event_type' => $event['event_type'],
            'event_title' => $event['title'],
            'event_date' => $event['event_date'],
            'event_time' => $event['event_time'],
            'format_label' => $event['format_label'],
            'related_course_code' => $event['related_course_code'],
            'full_name' => $fullName,
            'gmail' => $gmail,
        ];

        Flash::set(
            'success',
            'Pendaftaran ' . ucfirst((string) $event['event_type']) . ' berhasil! Kode Tiket: ' . $ticketCode
            . '. E-Sertifikat resmi akan dikirim langsung ke alamat Gmail: ' . $gmail
        );
        redirect($fallbackUrl);
    }

    public function switchLanguage(string $code): void
    {
        Lang::set($code);
        header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
        $next = trim((string) ($_GET['next'] ?? ''));
        if ($next !== '' && str_starts_with($next, '/') && !str_starts_with($next, '//')) {
            redirect($next);
        }
        $ref = (string) ($_SERVER['HTTP_REFERER'] ?? '');
        $host = (string) ($_SERVER['HTTP_HOST'] ?? '');
        if ($ref !== '' && ($host === '' || str_contains($ref, $host))) {
            header('Location: ' . $ref);
            exit;
        }
        redirect('/');
    }

    public function showArticles(): string
    {
        $pdo = Database::getConnection();
        $majors = $this->loadMajorsWithCourses();
        $prodiFilter = strtolower(trim((string) ($_GET['jurusan'] ?? '')));
        $search = trim((string) ($_GET['q'] ?? ''));

        $sql = "SELECT a.*, sp.code AS prodi_code, sp.name AS prodi_name, sp.degree_level
                FROM articles a
                INNER JOIN study_programs sp ON sp.id = a.study_program_id
                WHERE 1=1";
        $params = [];
        if ($prodiFilter !== '') {
            $sql .= ' AND LOWER(sp.code) = :pcode';
            $params[':pcode'] = $prodiFilter;
        }
        if ($search !== '') {
            $sql .= ' AND (a.title LIKE :q1 OR a.title_en LIKE :q2 OR a.excerpt LIKE :q3 OR a.tags LIKE :q4 OR sp.name LIKE :q5)';
            $like = '%' . $search . '%';
            $params[':q1'] = $like;
            $params[':q2'] = $like;
            $params[':q3'] = $like;
            $params[':q4'] = $like;
            $params[':q5'] = $like;
        }
        $sql .= ' ORDER BY a.published_at DESC, a.id DESC';
        $st = $pdo->prepare($sql);
        $st->execute($params);
        $articles = $st->fetchAll();

        return View::render('landing/articles', [
            'title' => lang_t('articles_hero_title') . ' — Ruang Belajar',
            'majors' => $majors,
            'articles' => $articles,
            'activeProdi' => $prodiFilter,
            'searchQuery' => $search,
        ], null);
    }

    public function showArticleDetail(string $slug): string
    {
        $pdo = Database::getConnection();
        $st = $pdo->prepare(
            "SELECT a.*, sp.code AS prodi_code, sp.name AS prodi_name, sp.degree_level, sp.faculty
             FROM articles a
             INNER JOIN study_programs sp ON sp.id = a.study_program_id
             WHERE a.slug = :slug LIMIT 1"
        );
        $st->execute([':slug' => trim($slug)]);
        $article = $st->fetch();
        if (!$article) {
            redirect('/articles');
        }

        // Increment view counter
        $pdo->prepare('UPDATE articles SET views_count = views_count + 1 WHERE id = :id')
            ->execute([':id' => (int) $article['id']]);
        $article['views_count'] = (int) $article['views_count'] + 1;

        $relStmt = $pdo->prepare(
            "SELECT a.*, sp.code AS prodi_code, sp.name AS prodi_name
             FROM articles a
             INNER JOIN study_programs sp ON sp.id = a.study_program_id
             WHERE a.id <> :id
             ORDER BY (a.study_program_id = :sp) DESC, a.published_at DESC
             LIMIT 3"
        );
        $relStmt->execute([':id' => (int) $article['id'], ':sp' => (int) $article['study_program_id']]);
        $related = $relStmt->fetchAll();

        return View::render('landing/article_detail', [
            'title' => (Lang::isInternational() ? $article['title_en'] : $article['title']) . ' — Ruang Belajar Journal',
            'article' => $article,
            'related' => $related,
        ], null);
    }

    /**
     * Halaman detail khusus per Jurusan (gaya showcase les privat dengan mentor, testimoni, langkah belajar & FAQ).
     */
    public function showMajor(string $code): string
    {
        $majors = $this->loadMajorsWithCourses();
        $packages = $this->loadPackages();
        $target = strtolower(trim($code));

        $major = null;
        foreach ($majors as $m) {
            if (strtolower((string) $m['code']) === $target || (string) $m['id'] === $target) {
                $major = $m;
                break;
            }
        }
        if (!$major) {
            redirect('/#jurusan');
        }

        $pdo = Database::getConnection();
        $stmtMentors = $pdo->prepare(
            "SELECT l.id, l.nidn, l.academic_rank, l.specialization, u.full_name
             FROM lecturers l
             INNER JOIN users u ON u.id = l.user_id
             WHERE l.study_program_id = :sp AND l.status = 'aktif'
             ORDER BY l.id ASC"
        );
        $stmtMentors->execute([':sp' => (int) $major['id']]);
        $dbMentors = $stmtMentors->fetchAll();

        $codeUpper = strtoupper((string) $major['code']);
        $mentors = $this->buildShowcaseMentors($codeUpper, (string) $major['name'], $dbMentors);
        $testimonials = $this->buildShowcaseTestimonials($codeUpper, (string) $major['name'], $mentors);
        $faqs = $this->buildShowcaseFaqs((string) $major['name'], (string) $major['degree_level']);

        $artStmt = $pdo->prepare(
            "SELECT a.*, sp.code AS prodi_code, sp.name AS prodi_name
             FROM articles a
             INNER JOIN study_programs sp ON sp.id = a.study_program_id
             WHERE a.study_program_id = :sp
             ORDER BY a.published_at DESC"
        );
        $artStmt->execute([':sp' => (int) $major['id']]);
        $majorArticles = $artStmt->fetchAll();

        return View::render('landing/major_detail', [
            'title' => 'Les Privat ' . $major['degree_level'] . ' ' . $major['name'] . ' — Ruang Belajar',
            'major' => $major,
            'allMajors' => $majors,
            'packages' => $packages,
            'mentors' => $mentors,
            'testimonials' => $testimonials,
            'faqs' => $faqs,
            'majorArticles' => $majorArticles,
        ], null);
    }

    private function buildShowcaseMentors(string $code, string $majorName, array $dbMentors): array
    {
        $palette = ['#1d4ed8', '#0f766e', '#7c3aed'];
        $mentors = [];

        foreach (array_slice($dbMentors, 0, 3) as $idx => $dm) {
            $name = (string) $dm['full_name'];
            $parts = preg_split('/\s+/', trim(preg_replace('/^(Dr\.|Prof\.|Ir\.|Dra\.)\s*/i', '', $name))) ?: ['M'];
            $initials = strtoupper(substr($parts[0], 0, 1) . substr($parts[1] ?? $parts[0], 0, 1));
            $mentors[] = [
                'name' => $name,
                'role' => 'Mentor Senior ' . $majorName,
                'initials' => $initials,
                'avatar_bg' => $palette[$idx % 3],
                'experience' => (7 + ($idx * 2)) . ' tahun pengalaman mengajar & membimbing mahasiswa',
                'specialty' => (string) ($dm['specialization'] ?: 'Mata Kuliah Inti & Praktikum ' . $majorName),
                'credential' => ($dm['academic_rank'] ?: 'Dosen & Praktisi') . ' • Pembimbing Tugas Akhir & Proyek',
            ];
        }

        $fallbackPool = [
            'TI' => [
                ['name' => 'Dimas Prakoso, S.Kom., M.T.', 'exp' => '8 tahun mengajar & Senior Software Engineer', 'spec' => 'Algoritma, Struktur Data, Web MVC & Cloud DevOps', 'cred' => 'Alumnus S2 Informatika ITB • Mentor Proyek Capstone'],
                ['name' => 'Aulia Rahma, S.Kom., M.Cs.', 'exp' => '6 tahun membimbing mahasiswa IT & Data', 'spec' => 'Machine Learning, Python, Basis Data & AI', 'cred' => 'Alumnus S2 Ilmu Komputer UGM • Reviewer Skripsi'],
            ],
            'SI' => [
                ['name' => 'Kevin Gunawan, S.SI., M.M.S.I.', 'exp' => '9 tahun praktisi System Analyst & ERP', 'spec' => 'UML, BPMN, Analisis Proses Bisnis & UI/UX', 'cred' => 'Lead Business Analyst • Pembimbing Proyek Enterprise'],
                ['name' => 'Putri Andini, S.Kom., M.T.I.', 'exp' => '7 tahun mengajar Sistem Informasi & BI', 'spec' => 'Data Warehouse, ETL, Dashboard BI & Audit TI', 'cred' => 'Alumnus S2 MTI UI • Mentor Sertifikasi Analis'],
            ],
            'MI' => [
                ['name' => 'Rizky Ramadhan, S.ST., M.Kom.', 'exp' => '7 tahun mentor Vokasi IT & Fullstack', 'spec' => 'PHP/MySQL Aplikasi Bisnis, API & Keamanan Web', 'cred' => 'Praktisi Developer & Pembimbing KKI / Tugas Akhir D3'],
                ['name' => 'Taufik Hidayat, S.Kom., M.T.', 'exp' => '8 tahun praktisi Jaringan & Linux Server', 'spec' => 'Administrasi Server, Cisco/MikroTik & Cloud', 'cred' => 'Certified Network Engineer • Mentor Lab Praktikum'],
            ],
            'AK' => [
                ['name' => 'Hendra Kusuma, S.E., M.Ak., BKP.', 'exp' => '10 tahun praktisi Pajak & Akuntansi', 'spec' => 'Perpajakan PPh/PPN, SPT & Rekonsiliasi Fiskal', 'cred' => 'Konsultan Pajak Bersertifikat • Alumnus FEB UI'],
                ['name' => 'Siti Nurhaliza, S.Ak., M.Ak., CPA.', 'exp' => '7 tahun auditor KAP & dosen privat', 'spec' => 'Pengantar Akuntansi, PSAK, Audit & Akuntansi Biaya', 'cred' => 'Senior Auditor • Mentor Persiapan Ujian & Skripsi'],
            ],
            'MN' => [
                ['name' => 'Farhan Alfarizi, S.E., M.M.', 'exp' => '9 tahun praktisi Corporate Finance', 'spec' => 'Manajemen Keuangan, Valuasi NPV/IRR & Investasi', 'cred' => 'Alumnus MM UGM • Pembimbing Case Study Bisnis'],
                ['name' => 'Dewi Anggraini, S.M., M.B.A.', 'exp' => '6 tahun Digital Marketing Strategist', 'spec' => 'Pemasaran Digital, Riset Pasar & Manajemen Strategis', 'cred' => 'Alumnus SBM ITB • Coach Kompetisi Bisnis'],
            ],
            'HK' => [
                ['name' => 'Radian Syahputra, S.H., M.H.', 'exp' => '9 tahun Corporate Legal & Advokat', 'spec' => 'Hukum Bisnis, Kontrak Komersial & Legal Drafting', 'cred' => 'Advokat PERADI • Alumnus FH Universitas Indonesia'],
                ['name' => 'Melati Puspita, S.H., LL.M.', 'exp' => '7 tahun pengajar Hukum Perdata & Pidana', 'spec' => 'Analisis Putusan, Hukum Acara & Penelitian Hukum', 'cred' => 'Pembimbing Moot Court & Skripsi Ilmu Hukum'],
            ],
            'PS' => [
                ['name' => 'Naufal Hakim, S.Psi., M.Si.', 'exp' => '8 tahun spesialis Statistika & Riset', 'spec' => 'Statistika Psikologi, SPSS, JASP & Konstruksi Skala', 'cred' => 'Peneliti Psikometri • Pembimbing Skripsi Kuantitatif'],
                ['name' => 'Indah Permata, S.Psi., M.Psi.', 'exp' => '7 tahun Psikolog Industri & Klinis', 'spec' => 'Psikodiagnostika, Asesmen Wawancara & Observasi', 'cred' => 'Praktisi HR Assessment • Alumnus Psikologi Unpad'],
            ],
            'DKV' => [
                ['name' => 'Alvin Darmawan, S.Ds., M.Ds.', 'exp' => '8 tahun Lead UI/UX Product Designer', 'spec' => 'UI/UX Design, Design System & Prototyping Figma', 'cred' => 'Mentor Portofolio Behance & Dribbble • Praktisi Startup'],
                ['name' => 'Kirana Larasati, S.Sn., M.Ds.', 'exp' => '7 tahun Art Director & Brand Designer', 'spec' => 'Tipografi, Branding Guideline, Editorial & Motion', 'cred' => 'Alumnus FSRD ITB • Pembimbing Tugas Besar Studio'],
            ],
        ];

        $extras = $fallbackPool[$code] ?? [];
        $idx = count($mentors);
        foreach ($extras as $ex) {
            if (count($mentors) >= 3) {
                break;
            }
            $parts = preg_split('/\s+/', trim($ex['name'])) ?: ['M'];
            $initials = strtoupper(substr($parts[0], 0, 1) . substr($parts[1] ?? $parts[0], 0, 1));
            $mentors[] = [
                'name' => $ex['name'],
                'role' => 'Mentor Privat ' . $majorName,
                'initials' => $initials,
                'avatar_bg' => $palette[$idx % 3],
                'experience' => $ex['exp'],
                'specialty' => $ex['spec'],
                'credential' => $ex['cred'],
            ];
            $idx++;
        }

        return $mentors;
    }

    private function buildShowcaseTestimonials(string $code, string $majorName, array $mentors): array
    {
        $m1 = $mentors[0]['name'] ?? 'Mentor Ruang Belajar';
        $m2 = $mentors[1]['name'] ?? $m1;
        $m3 = $mentors[2]['name'] ?? $m1;

        $specific = match ($code) {
            'TI', 'SI', 'MI' => [
                ['name' => 'Alvino Savier Nugraha', 'campus' => 'Semester 5 • Politeknik LP3I Jakarta', 'quote' => 'Awalnya selalu stuck saat praktikum Pemrograman Web dan Basis Data. Setelah ikut les privat di Ruang Belajar, mentor bantu live debugging sampai paham konsep MVC & ERD. Nilai UAS langsung tembus A!', 'mentor' => $m1, 'rating' => '4.9/5'],
                ['name' => 'Ellsyara Gyara Zevyora', 'campus' => 'Semester 3 • Universitas Bina Nusantara', 'quote' => 'Mentornya menjelaskan algoritma, UML, dan studi kasus sistem dengan sangat detail tapi santai. Modul 16 pertemuan dan forum diskusi di Portal Mahasiswa sangat membantu belajar sebelum kuis!', 'mentor' => $m2, 'rating' => '5.0/5'],
                ['name' => 'Florentina Aurelia', 'campus' => 'Semester 6 • Universitas Gunadarma', 'quote' => 'IPK semester ini naik drastis dari 3.21 jadi 3.84! Suka banget karena jadwal privat fleksibel dan semua tugas besar proyek aplikasi dikoreksi langsung dengan catatan perbaikan.', 'mentor' => $m3, 'rating' => '5.0/5'],
            ],
            'AK', 'MN' => [
                ['name' => 'Nadia Putri Rahmadani', 'campus' => 'Semester 4 • Universitas Trisakti', 'quote' => 'Dulu paling pusing kalau neraca lajur tidak balance dan hitung PPh 21. Bersama mentor Ruang Belajar, diajari step-by-step pakai template Excel sampai paham logikanya. UTS & UAS lancar jaya!', 'mentor' => $m1, 'rating' => '4.9/5'],
                ['name' => 'Bagas Prakoso', 'campus' => 'Semester 5 • Universitas Indonesia', 'quote' => 'Bimbingan analisis rasio keuangan, NPV/IRR, dan studi kasus manajemen strategisnya super daging! Presentasi kelompok di kelas dapat pujian langsung dari dosen.', 'mentor' => $m2, 'rating' => '5.0/5'],
                ['name' => 'Siti Aisyah Kartika', 'campus' => 'Semester 7 • Politeknik LP3I Jakarta', 'quote' => 'Sangat terbantu untuk persiapan skripsi & praktikum perpajakan. Portal Mahasiswanya rapi, semua materi dan latihan soal bisa diunduh kapan saja.', 'mentor' => $m3, 'rating' => '5.0/5'],
            ],
            default => [
                ['name' => 'Rafiq Mahendra', 'campus' => 'Semester 4 • Universitas Padjadjaran', 'quote' => 'Mentornya sabar banget membimbing dari dasar sampai paham struktur analisis kasus dan tugas praktikum ' . $majorName . '. Cara penyampaiannya enak dan terarah.', 'mentor' => $m1, 'rating' => '4.9/5'],
                ['name' => 'Tiara Kusumawardhani', 'campus' => 'Semester 5 • Universitas Brawijaya', 'quote' => 'Nilai tugas dan UTS meningkat jauh! Saya suka banget karena setelah daftar paket langsung dapat akun Portal Mahasiswa lengkap dengan modul 16 pertemuan dan feedback tugas.', 'mentor' => $m2, 'rating' => '5.0/5'],
                ['name' => 'Farel Adriansyah', 'campus' => 'Semester 6 • Universitas Tarumanagara', 'quote' => 'Fleksibel banget buat jadwal kuliah yang padat. Bisa request bahas materi praktikum, revisi proyek studio/riset, sampai persiapan sidang tugas akhir.', 'mentor' => $m3, 'rating' => '5.0/5'],
            ],
        };

        return $specific;
    }

    private function buildShowcaseFaqs(string $majorName, string $degree): array
    {
        return [
            [
                'q' => "Apa saja yang dipelajari di Les Privat {$degree} {$majorName} Ruang Belajar?",
                'a' => "Kamu akan mendapatkan pendampingan menyeluruh mulai dari mata kuliah dasar semester awal, praktikum/studi kasus inti {$majorName}, persiapan intensif UTS & UAS, hingga bimbingan proyek besar atau skripsi. Semua materi juga tersedia terstruktur per pertemuan 1–16 di Portal Mahasiswa.",
            ],
            [
                'q' => 'Apakah setelah membeli paket belajar saya langsung mendapatkan akses Portal Mahasiswa & LMS?',
                'a' => 'Ya! Begitu kamu menyelesaikan formulir Beli Paket Belajar & Registrasi Langganan, sistem langsung mengaktifkan akun mahasiswa, menerbitkan nomor Invoice, mendaftarkan kelas semester aktif sesuai jurusanmu, dan langsung mengarahkanmu ke halaman Login Mahasiswa.',
            ],
            [
                'q' => 'Apakah saya bisa request fokus ke materi kuliah atau tugas kampus tertentu?',
                'a' => 'Tentu saja! Salah satu keunggulan utama les privat di Ruang Belajar adalah kurikulum fleksibel. Kamu bebas membawa silabus kampus, tugas mingguan, latihan soal UTS/UAS, proyek praktikum, atau revisi skripsi untuk dibedah langsung bersama mentor.',
            ],
            [
                'q' => 'Apakah kelas tersedia secara Online, Tatap Muka, atau Hybrid?',
                'a' => 'Semua tersedia! Saat mendaftar paket belajar, kamu bisa memilih mode Online Interaktif (via kelas virtual & LMS), Tatap Muka, atau Hybrid (kombinasi keduanya) menyesuaikan jadwal kuliah reguler maupun kelas karyawan.',
            ],
            [
                'q' => 'Siapa saja mentor yang mengajar di jurusan ' . $majorName . '?',
                'a' => "Mentor kami adalah dosen aktif, asisten ahli, dan praktisi industri terseleksi di bidang {$majorName} yang berpengalaman membimbing mahasiswa dari berbagai universitas dan politeknik di Indonesia.",
            ],
            [
                'q' => 'Apakah ada jaminan puas atau ganti mentor jika gaya belajar belum cocok?',
                'a' => 'Ada! Kami memberikan jaminan kenyamanan belajar. Jika kamu merasa perlu penyesuaian jadwal atau ingin berganti mentor yang lebih sesuai gaya belajarmu, tim akademik Ruang Belajar siap memfasilitasi tanpa biaya tambahan.',
            ],
        ];
    }

    public function showCheckout(): string
    {
        $majors = $this->loadMajorsWithCourses();
        $packages = $this->loadPackages();

        $upskillingCourses = $this->loadUpskillingCourses();
        $reqSlug = trim((string) ($_GET['paket'] ?? ''));
        $reqProdiId = (int) ($_GET['prodi'] ?? 0);
        $reqCourseCode = strtoupper(trim((string) ($_GET['kursus'] ?? '')));
        $reqTier = strtolower(trim((string) ($_GET['tier'] ?? 'standard')));
        if (!in_array($reqTier, ['self_paced', 'standard', 'mentoring'], true)) {
            $reqTier = 'standard';
        }

        $selectedCourse = null;
        foreach ($upskillingCourses as $uc) {
            if ($reqCourseCode !== '' && strtoupper((string) $uc['code']) === $reqCourseCode) {
                $selectedCourse = $uc;
                break;
            }
        }
        if ($selectedCourse === null && !empty($upskillingCourses)) {
            $selectedCourse = $upskillingCourses[0];
        }

        $selectedPackageId = 0;
        foreach ($packages as $pkg) {
            if ($reqSlug !== '' && $pkg['slug'] === $reqSlug) {
                $selectedPackageId = (int) $pkg['id'];
                break;
            }
            if ((int) $pkg['is_featured'] === 1 && $selectedPackageId === 0) {
                $selectedPackageId = (int) $pkg['id'];
            }
        }
        if ($selectedPackageId === 0 && !empty($packages)) {
            $selectedPackageId = (int) $packages[0]['id'];
        }

        $oldPkg = (int) old('package_id', $selectedPackageId);
        if ($oldPkg > 0) {
            $selectedPackageId = $oldPkg;
        }

        $selectedProdiId = (int) old('study_program_id', $reqProdiId);
        if ($selectedProdiId <= 0 && !empty($majors)) {
            $selectedProdiId = (int) $majors[0]['id'];
        }

        $loggedInStudent = null;
        if (Auth::check() && (Auth::user()['role_name'] ?? '') === 'mahasiswa' && (int) (Auth::user()['student_id'] ?? 0) > 0) {
            $loggedInStudent = Auth::user();
        }

        return View::render('landing/checkout', [
            'title' => 'Pendaftaran Kursus UP SKILLING — Ruang Belajar',
            'majors' => $majors,
            'upskillingCourses' => $upskillingCourses,
            'selectedCourse' => $selectedCourse,
            'selectedTier' => (string) old('selected_tier', $reqTier),
            'packages' => $packages,
            'selectedPackageId' => $selectedPackageId,
            'selectedProdiId' => $selectedProdiId,
            'loggedInStudent' => $loggedInStudent,
        ], null);
    }

    public function processSubscription(): void
    {
        $packageId = (int) ($_POST['package_id'] ?? 0);
        $upskillingCourseId = (int) ($_POST['upskilling_course_id'] ?? 0);
        $selectedTier = strtolower(trim((string) ($_POST['selected_tier'] ?? 'standard')));
        if (!in_array($selectedTier, ['self_paced', 'standard', 'mentoring'], true)) {
            $selectedTier = 'standard';
        }
        $studyProgramId = (int) ($_POST['study_program_id'] ?? 0);
        $fullName = trim((string) ($_POST['full_name'] ?? ''));
        $campusOrigin = trim((string) ($_POST['campus_origin'] ?? 'Umum / Nonformal'));
        $phone = trim((string) ($_POST['phone'] ?? ''));
        $nimInput = trim((string) ($_POST['nim'] ?? ''));
        $username = trim((string) ($_POST['username'] ?? ''));
        $email = trim((string) ($_POST['email'] ?? ''));
        $learningMode = trim((string) ($_POST['learning_mode'] ?? 'Online Interaktif'));
        $paymentMethod = trim((string) ($_POST['payment_method'] ?? 'QRIS Instant'));
        $password = (string) ($_POST['password'] ?? '');
        $confirmPassword = (string) ($_POST['confirm_password'] ?? '');

        $loggedUser = Auth::check() ? Auth::user() : null;
        $useExistingAccount = (
            ($_POST['existing_account'] ?? '') === '1'
            && $loggedUser !== null
            && ($loggedUser['role_name'] ?? '') === 'mahasiswa'
            && (int) ($loggedUser['student_id'] ?? 0) > 0
        );

        $pdo = Database::getConnection();

        // Support UP SKILLING course checkout directly (maps academy -> default LMS study_program_id & package_id)
        $upskillingCourse = null;
        if ($upskillingCourseId > 0) {
            $ucStmt = $pdo->prepare(
                "SELECT uc.*, a.code AS academy_code, a.name AS academy_name
                 FROM upskilling_courses uc
                 INNER JOIN upskilling_academies a ON a.id = uc.academy_id
                 WHERE uc.id = :id AND uc.is_active = 1 LIMIT 1"
            );
            $ucStmt->execute([':id' => $upskillingCourseId]);
            $upskillingCourse = $ucStmt->fetch() ?: null;
            if ($upskillingCourse) {
                $acToSp = ['IT' => 'TI', 'BM' => 'MN', 'AF' => 'AK'];
                $spCode = $acToSp[$upskillingCourse['academy_code']] ?? 'TI';
                $mappedSp = (int) $pdo->query("SELECT id FROM study_programs WHERE code = " . $pdo->quote($spCode) . " LIMIT 1")->fetchColumn();
                if ($mappedSp > 0) {
                    $studyProgramId = $mappedSp;
                }
                if ($packageId <= 0) {
                    $packageId = (int) $pdo->query("SELECT id FROM learning_packages WHERE is_active = 1 ORDER BY is_featured DESC, id ASC LIMIT 1")->fetchColumn();
                }
            }
        }
        $_POST['package_id'] = (string) $packageId;
        $_POST['study_program_id'] = (string) $studyProgramId;
        if ($campusOrigin === '') {
            $campusOrigin = 'Peserta UP SKILLING';
            $_POST['campus_origin'] = $campusOrigin;
        }

        $errors = [];
        if (!$useExistingAccount) {
            $validator = new Validator();
            $errors = $validator->validate($_POST, [
                'package_id' => 'required',
                'study_program_id' => 'required',
                'full_name' => 'required|min:3|max:150',
                'campus_origin' => 'required|min:2|max:150',
                'phone' => 'required|min:8|max:30',
                'username' => 'required|min:4|max:60',
                'email' => 'required|email|max:120',
                'password' => 'required|min:6|max:100',
                'confirm_password' => 'required',
            ], [
                'package_id' => 'Paket Belajar',
                'study_program_id' => 'Program UP SKILLING',
                'full_name' => 'Nama Lengkap',
                'campus_origin' => 'Instansi / Sekolah / Umum',
                'phone' => 'Nomor WhatsApp',
                'username' => 'Username Login',
                'email' => 'Email Aktif',
                'password' => 'Kata Sandi',
                'confirm_password' => 'Konfirmasi Kata Sandi',
            ]);

            if ($username !== '' && !preg_match('/^[a-zA-Z0-9._-]{4,60}$/', $username)) {
                $errors['username'] = 'Username hanya boleh huruf, angka, titik, garis bawah, atau tanda hubung (tanpa spasi).';
            }
            if ($password !== $confirmPassword) {
                $errors['confirm_password'] = 'Konfirmasi kata sandi tidak sama.';
            }
        }

        $allowedModes = ['Online Interaktif', 'Tatap Muka', 'Hybrid'];
        if (!in_array($learningMode, $allowedModes, true)) {
            $learningMode = 'Online Interaktif';
        }
        $allowedPayments = [
            'QRIS Instant',
            'Transfer Virtual Account BCA',
            'Transfer Virtual Account Mandiri',
            'E-Wallet GoPay / OVO / DANA',
        ];
        if (!in_array($paymentMethod, $allowedPayments, true)) {
            $paymentMethod = 'QRIS Instant';
        }

        $pdo = Database::getConnection();

        $pkgStmt = $pdo->prepare('SELECT * FROM learning_packages WHERE id = :id AND is_active = 1 LIMIT 1');
        $pkgStmt->execute([':id' => $packageId]);
        $package = $pkgStmt->fetch();
        if (!$package) {
            $errors['package_id'] = 'Paket belajar tidak ditemukan atau sudah tidak aktif.';
        }

        $spStmt = $pdo->prepare('SELECT * FROM study_programs WHERE id = :id LIMIT 1');
        $spStmt->execute([':id' => $studyProgramId]);
        $prodi = $spStmt->fetch();
        if (!$prodi) {
            $errors['study_program_id'] = 'Jurusan kuliah wajib dipilih.';
        }

        if (!$useExistingAccount) {
            if ($username !== '') {
                $uStmt = $pdo->prepare('SELECT id FROM users WHERE username = :u LIMIT 1');
                $uStmt->execute([':u' => $username]);
                if ($uStmt->fetch()) {
                    $errors['username'] = 'Username sudah terdaftar. Silakan pilih username lain atau login jika sudah punya akun.';
                }
            }

            if ($email !== '') {
                $eStmt = $pdo->prepare('SELECT id FROM users WHERE email = :e LIMIT 1');
                $eStmt->execute([':e' => $email]);
                if ($eStmt->fetch()) {
                    $errors['email'] = 'Email sudah digunakan oleh akun lain.';
                }
            }

            if ($nimInput !== '') {
                if (strlen($nimInput) < 5 || strlen($nimInput) > 30) {
                    $errors['nim'] = 'ID Peserta minimal 5 dan maksimal 30 karakter.';
                } else {
                    $nStmt = $pdo->prepare('SELECT id FROM students WHERE nim = :nim LIMIT 1');
                    $nStmt->execute([':nim' => $nimInput]);
                    if ($nStmt->fetch()) {
                        $errors['nim'] = 'ID Peserta tersebut sudah terdaftar pada sistem.';
                    }
                }
            }
        }

        if (!empty($errors)) {
            Flash::setOld($_POST);
            Flash::setErrors($errors);
            $qs = [];
            if ($upskillingCourse && !empty($upskillingCourse['code'])) {
                $qs[] = 'kursus=' . urlencode((string) $upskillingCourse['code']);
                $qs[] = 'tier=' . urlencode($selectedTier);
            } else {
                if ($package && !empty($package['slug'])) {
                    $qs[] = 'paket=' . urlencode((string) $package['slug']);
                }
                if ($studyProgramId > 0) {
                    $qs[] = 'prodi=' . $studyProgramId;
                }
            }
            redirect('/beli-paket' . (!empty($qs) ? '?' . implode('&', $qs) : ''));
        }

        $roleStmt = $pdo->prepare("SELECT id FROM roles WHERE name = 'mahasiswa' LIMIT 1");
        $roleStmt->execute();
        $roleId = (int) $roleStmt->fetchColumn();
        if ($roleId <= 0) {
            Flash::set('danger', 'Role peserta tidak ditemukan pada database.');
            redirect('/beli-paket');
        }

        // Bangun kode penanda tier & kode invoice terstruktur agar pesanan kursus sama (mis. IT-04 T1 vs IT-04 T3) tidak pernah tertukar!
        $tierMap = [
            'self_paced' => ['code' => 'T1-SP',  'short' => 'T1', 'marker' => 'T1-SELF-PACED', 'label' => 'Self-Paced Learning'],
            'standard'   => ['code' => 'T2-STD', 'short' => 'T2', 'marker' => 'T2-STANDARD',   'label' => 'Standard + Live Webinar'],
            'mentoring'  => ['code' => 'T3-MNT', 'short' => 'T3', 'marker' => 'T3-MENTORING',  'label' => 'Mentoring Kelas Kecil'],
        ];
        $tierInfo  = $tierMap[$selectedTier] ?? $tierMap['standard'];
        $tierCode  = $tierInfo['code'];
        $tierLabel = $tierInfo['label'];

        $courseCodeDisp  = $upskillingCourse ? strtoupper((string) $upskillingCourse['code']) : strtoupper((string) ($prodi['code'] ?? 'UP'));
        $courseCodeClean = preg_replace('/[^A-Z0-9]/', '', $courseCodeDisp) ?: 'UP';

        // Hitung nomor urut pesanan khusus untuk kombinasi (Kursus + Tier) ini agar pembelian identik pun tetap bertanda #01, #02, #03...
        if ($upskillingCourse) {
            $seqStmt = $pdo->prepare('SELECT COUNT(*) FROM student_subscriptions WHERE upskilling_course_id = :uc AND tier_code = :tc');
            $seqStmt->execute([':uc' => (int) $upskillingCourse['id'], ':tc' => $tierCode]);
        } else {
            $seqStmt = $pdo->prepare('SELECT COUNT(*) FROM student_subscriptions WHERE study_program_id = :sp AND tier_code = :tc');
            $seqStmt->execute([':sp' => $studyProgramId, ':tc' => $tierCode]);
        }
        $orderSeq    = ((int) $seqStmt->fetchColumn()) + 1;
        $orderMarker = sprintf('[%s | %s #%02d]', $courseCodeDisp, $tierInfo['marker'], $orderSeq);
        $invoiceCode = sprintf('RB-%s-%s-%s-%s', $courseCodeClean, $tierInfo['short'], date('Ymd'), strtoupper(substr(bin2hex(random_bytes(3)), 0, 5)));

        // Auto-generate unique ID Peserta for new accounts
        $nim = $nimInput;
        if (!$useExistingAccount && $nim === '') {
            $yearPrefix = date('Y') . str_pad((string) $studyProgramId, 2, '0', STR_PAD_LEFT);
            for ($attempt = 0; $attempt < 15; $attempt++) {
                $candidate = 'RB' . $yearPrefix . str_pad((string) random_int(100, 9999), 4, '0', STR_PAD_LEFT);
                $chk = $pdo->prepare('SELECT id FROM students WHERE nim = :nim LIMIT 1');
                $chk->execute([':nim' => $candidate]);
                if (!$chk->fetch()) {
                    $nim = $candidate;
                    break;
                }
            }
            if ($nim === '') {
                $nim = 'RB' . date('YmdHis');
            }
        }

        $now = new DateTimeImmutable('now');
        $expires = $now->modify('+' . max(1, (int) $package['duration_months']) . ' months');

        try {
            $pdo->beginTransaction();

            if ($useExistingAccount) {
                $newUserId = (int) $loggedUser['id'];
                $newStudentId = (int) $loggedUser['student_id'];
                $stNim = $pdo->prepare('SELECT nim FROM students WHERE id = :sid LIMIT 1');
                $stNim->execute([':sid' => $newStudentId]);
                $nim = (string) ($stNim->fetchColumn() ?: ('RB' . $newStudentId));
                $username = (string) ($loggedUser['username'] ?? '');
            } else {
                // 1. Create Mahasiswa/Peserta user account
                $insUser = $pdo->prepare(
                    'INSERT INTO users (role_id, username, email, password_hash, full_name, is_active)
                     VALUES (:role_id, :username, :email, :password_hash, :full_name, 1)'
                );
                $insUser->execute([
                    ':role_id' => $roleId,
                    ':username' => $username,
                    ':email' => $email,
                    ':password_hash' => password_hash($password, PASSWORD_BCRYPT),
                    ':full_name' => $fullName,
                ]);
                $newUserId = (int) $pdo->lastInsertId();

                // 2. Pick mentor matching chosen academy
                $advStmt = $pdo->prepare(
                    "SELECT id FROM lecturers WHERE study_program_id = :sp AND status = 'aktif' ORDER BY id ASC LIMIT 1"
                );
                $advStmt->execute([':sp' => $studyProgramId]);
                $advisorId = $advStmt->fetchColumn();
                if ($advisorId === false) {
                    $advisorId = $pdo->query("SELECT id FROM lecturers WHERE status = 'aktif' ORDER BY id ASC LIMIT 1")->fetchColumn();
                }

                // 3. Create student record
                $insStu = $pdo->prepare(
                    'INSERT INTO students (user_id, nim, study_program_id, advisor_lecturer_id, entry_year, current_semester, status, phone, address)
                     VALUES (:user_id, :nim, :sp_id, :advisor_id, :entry_year, 1, "aktif", :phone, :address)'
                );
                $insStu->execute([
                    ':user_id' => $newUserId,
                    ':nim' => $nim,
                    ':sp_id' => $studyProgramId,
                    ':advisor_id' => $advisorId !== false ? (int) $advisorId : null,
                    ':entry_year' => (int) date('Y'),
                    ':phone' => $phone,
                    ':address' => 'Instansi: ' . $campusOrigin,
                ]);
                $newStudentId = (int) $pdo->lastInsertId();
            }

            // 4. Create active UP SKILLING subscription with unique Course+Tier Invoice & Order Marker!
            $amountPaid = (int) $package['price_discount'];
            $totalSessions = max(4, (int) $package['duration_months'] * 4 * (int) $package['sessions_per_week']);
            if ($upskillingCourse) {
                $amountPaid = match ($selectedTier) {
                    'self_paced' => (int) $upskillingCourse['price_self_paced'],
                    'mentoring'  => (int) $upskillingCourse['price_mentoring'],
                    default      => (int) $upskillingCourse['price_standard'],
                };
                $totalSessions = max(8, (int) $upskillingCourse['duration_sessions']);
            }

            $insSub = $pdo->prepare(
                'INSERT INTO student_subscriptions
                    (invoice_code, student_id, user_id, package_id, study_program_id, upskilling_course_id, selected_tier, tier_code, order_marker, campus_origin, learning_mode, payment_method, amount_paid, total_sessions, remaining_sessions, status, started_at, expires_at)
                 VALUES
                    (:invoice, :sid, :uid, :pid, :sp_id, :uc_id, :tier, :tcode, :marker, :campus, :mode, :pay, :amount, :tot_ses, :rem_ses, "active", :started, :expires)'
            );
            $insSub->execute([
                ':invoice' => $invoiceCode,
                ':sid' => $newStudentId,
                ':uid' => $newUserId,
                ':pid' => (int) $package['id'],
                ':sp_id' => $studyProgramId,
                ':uc_id' => $upskillingCourse ? (int) $upskillingCourse['id'] : null,
                ':tier' => $tierLabel,
                ':tcode' => $tierCode,
                ':marker' => $orderMarker,
                ':campus' => $campusOrigin,
                ':mode' => $learningMode,
                ':pay' => $paymentMethod,
                ':amount' => $amountPaid,
                ':tot_ses' => $totalSessions,
                ':rem_ses' => $totalSessions,
                ':started' => $now->format('Y-m-d H:i:s'),
                ':expires' => $expires->format('Y-m-d 23:59:59'),
            ]);

            // 5. Auto-enroll student in active batch classes (safe for existing accounts too!)
            $ayId = (int) $pdo->query('SELECT id FROM academic_years WHERE is_active = 1 ORDER BY id DESC LIMIT 1')->fetchColumn();
            if ($ayId > 0) {
                $schedStmt = $pdo->prepare(
                    'SELECT cs.id, c.credits
                     FROM class_schedules cs
                     INNER JOIN courses c ON c.id = cs.course_id
                     WHERE cs.academic_year_id = :ay AND c.study_program_id = :sp
                     ORDER BY c.semester_recommended ASC, cs.id ASC
                     LIMIT 3'
                );
                $schedStmt->execute([':ay' => $ayId, ':sp' => $studyProgramId]);
                $starterSchedules = $schedStmt->fetchAll();

                if (!empty($starterSchedules)) {
                    $chkKrs = $pdo->prepare('SELECT id FROM krs WHERE student_id = :sid AND academic_year_id = :ay LIMIT 1');
                    $chkKrs->execute([':sid' => $newStudentId, ':ay' => $ayId]);
                    $krsId = (int) $chkKrs->fetchColumn();

                    if ($krsId <= 0) {
                        $totalCredits = array_sum(array_map(static fn ($s) => (int) $s['credits'], $starterSchedules));
                        $insKrs = $pdo->prepare(
                            'INSERT INTO krs (student_id, academic_year_id, total_credits, status, submitted_at, validated_at, validation_notes)
                             VALUES (:sid, :ay, :credits, "approved", NOW(), NOW(), :notes)'
                        );
                        $insKrs->execute([
                            ':sid' => $newStudentId,
                            ':ay' => $ayId,
                            ':credits' => $totalCredits,
                            ':notes' => 'Auto-enroll UP SKILLING ' . $orderMarker . ' (Invoice ' . $invoiceCode . ').',
                        ]);
                        $krsId = (int) $pdo->lastInsertId();
                    }

                    $chkDet = $pdo->prepare('SELECT id FROM krs_details WHERE krs_id = :kid AND class_schedule_id = :csid LIMIT 1');
                    $insDet = $pdo->prepare('INSERT INTO krs_details (krs_id, class_schedule_id, status) VALUES (:kid, :csid, "active")');
                    foreach ($starterSchedules as $sc) {
                        $chkDet->execute([':kid' => $krsId, ':csid' => (int) $sc['id']]);
                        if (!$chkDet->fetch()) {
                            $insDet->execute([':kid' => $krsId, ':csid' => (int) $sc['id']]);
                        }
                    }
                }
            }

            $pdo->commit();
        } catch (\Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            Flash::setOld($_POST);
            Flash::set('danger', 'Gagal memproses pendaftaran: ' . $e->getMessage());
            $errQs = $upskillingCourse ? ('kursus=' . urlencode((string) $upskillingCourse['code']) . '&tier=' . urlencode($selectedTier)) : '';
            redirect('/beli-paket' . ($errQs !== '' ? '?' . $errQs : ''));
        }

        $courseSummary = $upskillingCourse
            ? ($upskillingCourse['code'] . ': ' . $upskillingCourse['title'] . ' (' . $tierLabel . ')')
            : ($package['name'] . ' • ' . $prodi['name']);

        if ($useExistingAccount) {
            Flash::set(
                'success',
                'Pesanan baru berhasil ditambahkan! Penanda Pesanan: ' . $orderMarker
                . ' • Kode Invoice: ' . $invoiceCode
                . ' • Program: ' . $courseSummary
                . ' • Kuota: ' . $totalSessions . ' Sesi.'
            );
            redirect('/dashboard');
        }

        // Pastikan jika sebelumnya ada sesi login aktif (mis. admin/dosen), keluar terlebih dahulu agar diarahkan ke Login Peserta
        if (Auth::check()) {
            Auth::logout();
            Auth::startSession();
        }

        Flash::setOld(['identifier' => $username]);
        Flash::set(
            'success',
            'Pendaftaran UP SKILLING berhasil diaktifkan! Penanda Pesanan: ' . $orderMarker
            . ' • Kode Invoice: ' . $invoiceCode
            . ' • Program: ' . $courseSummary
            . ' • ID Peserta: ' . $nim
            . '. Silakan login untuk mulai belajar.'
        );
        redirect('/login/mahasiswa');
    }

    /**
     * Halaman Booking Kelas Percobaan Gratis 1-on-1 (Free Trial 60 Menit + Diagnostik).
     */
    public function showTrial(): string
    {
        $majors = $this->loadMajorsWithCourses();
        $reqProdi = (int) old('study_program_id', (int) ($_GET['prodi'] ?? 0));
        if ($reqProdi <= 0 && !empty($majors)) {
            $reqProdi = (int) $majors[0]['id'];
        }

        $confirmedBooking = $_SESSION['_last_trial_booking'] ?? null;
        unset($_SESSION['_last_trial_booking']);

        return View::render('landing/trial', [
            'title' => 'Coba Kelas Gratis 1-on-1 (Free Trial) — Ruang Belajar',
            'majors' => $majors,
            'selectedProdiId' => $reqProdi,
            'confirmedBooking' => $confirmedBooking,
        ], null);
    }

    public function storeTrial(): void
    {
        $fullName = trim((string) ($_POST['full_name'] ?? ''));
        $email = trim((string) ($_POST['email'] ?? ''));
        $phone = trim((string) ($_POST['phone'] ?? ''));
        $campus = trim((string) ($_POST['campus_origin'] ?? ''));
        $prodiId = (int) ($_POST['study_program_id'] ?? 0);
        $topic = trim((string) ($_POST['difficult_topic'] ?? ''));
        $level = trim((string) ($_POST['skill_level'] ?? 'Pemula'));
        $prefDate = trim((string) ($_POST['preferred_date'] ?? ''));
        $prefTime = trim((string) ($_POST['preferred_time'] ?? '19:00 WIB'));
        $mode = trim((string) ($_POST['learning_mode'] ?? 'Online Interaktif'));

        $validator = new Validator();
        $errors = $validator->validate($_POST, [
            'full_name' => 'required|min:3|max:150',
            'email' => 'required|email|max:120',
            'phone' => 'required|min:8|max:30',
            'campus_origin' => 'required|min:2|max:150',
            'study_program_id' => 'required',
            'difficult_topic' => 'required|min:4|max:220',
            'preferred_date' => 'required',
        ], [
            'full_name' => 'Nama Lengkap',
            'email' => 'Email Aktif',
            'phone' => 'Nomor WhatsApp',
            'campus_origin' => 'Asal Kampus',
            'study_program_id' => 'Jurusan Kuliah',
            'difficult_topic' => 'Mata Kuliah / Materi yang Ingin Dibahas',
            'preferred_date' => 'Tanggal Pilihan',
        ]);

        if (!in_array($level, ['Pemula', 'Menengah', 'Lanjutan'], true)) {
            $level = 'Pemula';
        }
        if (!in_array($mode, ['Online Interaktif', 'Tatap Muka', 'Hybrid'], true)) {
            $mode = 'Online Interaktif';
        }

        $pdo = Database::getConnection();
        $spStmt = $pdo->prepare('SELECT * FROM study_programs WHERE id = :id LIMIT 1');
        $spStmt->execute([':id' => $prodiId]);
        $prodi = $spStmt->fetch();
        if (!$prodi) {
            $errors['study_program_id'] = 'Jurusan kuliah wajib dipilih.';
        }

        if (!empty($errors)) {
            Flash::setOld($_POST);
            Flash::setErrors($errors);
            redirect('/trial' . ($prodiId > 0 ? '?prodi=' . $prodiId : ''));
        }

        $mentorStmt = $pdo->prepare(
            "SELECT l.id, u.full_name, l.specialization
             FROM lecturers l
             INNER JOIN users u ON u.id = l.user_id
             WHERE l.study_program_id = :sp AND l.status = 'aktif'
             ORDER BY l.id ASC LIMIT 1"
        );
        $mentorStmt->execute([':sp' => $prodiId]);
        $mentor = $mentorStmt->fetch() ?: null;

        $bookingCode = 'TR-' . date('Ymd') . '-' . strtoupper(substr(bin2hex(random_bytes(3)), 0, 5));
        $ins = $pdo->prepare(
            'INSERT INTO trial_bookings
                (booking_code, full_name, email, phone, campus_origin, study_program_id, difficult_topic, skill_level, preferred_date, preferred_time, learning_mode, status, assigned_mentor_id)
             VALUES
                (:code, :name, :email, :phone, :campus, :sp, :topic, :lvl, :pdate, :ptime, :mode, "pending", :mentor_id)'
        );
        $ins->execute([
            ':code' => $bookingCode,
            ':name' => $fullName,
            ':email' => $email,
            ':phone' => $phone,
            ':campus' => $campus,
            ':sp' => $prodiId,
            ':topic' => $topic,
            ':lvl' => $level,
            ':pdate' => $prefDate,
            ':ptime' => $prefTime,
            ':mode' => $mode,
            ':mentor_id' => $mentor ? (int) $mentor['id'] : null,
        ]);

        $_SESSION['_last_trial_booking'] = [
            'booking_code' => $bookingCode,
            'full_name' => $fullName,
            'prodi_id' => $prodiId,
            'prodi_name' => $prodi['degree_level'] . ' ' . $prodi['name'],
            'difficult_topic' => $topic,
            'skill_level' => $level,
            'preferred_date' => $prefDate,
            'preferred_time' => $prefTime,
            'learning_mode' => $mode,
            'mentor_name' => $mentor['full_name'] ?? 'Tim Mentor Senior Ruang Belajar',
        ];

        Flash::set('success', 'Booking Kelas Percobaan Gratis (Free Trial 60 Menit) berhasil dibuat! Kode Booking: ' . $bookingCode);
        redirect('/trial?prodi=' . $prodiId);
    }

    /**
     * Halaman Pusat FAQ Terkategori (mengadopsi kejelasan & transparansi FAQ Kodland).
     */
    public function showFaq(): string
    {
        $majors = $this->loadMajorsWithCourses();
        $faqGroups = [
            [
                'key' => 'trial',
                'label' => 'Kelas Trial Gratis',
                'icon' => 'bi-gift-fill',
                'color' => 'primary',
                'items' => [
                    ['q' => 'Apa yang saya dapatkan di Kelas Percobaan Gratis (Free Trial 60 Menit)?', 'a' => 'Kamu akan mengikuti sesi 1-on-1 gratis selama 60 menit bersama mentor spesialis jurusanmu. Mentor akan membedah 1 materi kuliah yang kamu anggap sulit, melakukan asesmen diagnostik level pemahamanmu, mengenalkan Portal Mahasiswa & LMS, serta merekomendasikan paket belajar yang paling pas.'],
                    ['q' => 'Apakah saya harus membayar atau memasukkan kartu kredit untuk ikut Free Trial?', 'a' => 'Tidak sama sekali! Kelas Free Trial 100% gratis tanpa kewajiban berlangganan. Kamu cukup mengisi formulir di halaman Coba Gratis (/trial) dan memilih tanggal serta jam yang tersedia.'],
                    ['q' => 'Apakah saya boleh membawa soal tugas kampus atau materi praktikum saat sesi Trial?', 'a' => 'Sangat boleh! Justru kami mendorong mahasiswa membawa 1 topik atau tugas yang sedang bikin bingung agar kamu langsung merasakan sendiri kualitas bimbingan mentor Ruang Belajar.'],
                ],
            ],
            [
                'key' => 'paket',
                'label' => 'Paket, Saldo & Pembayaran',
                'icon' => 'bi-wallet2',
                'color' => 'warning',
                'items' => [
                    ['q' => 'Bagaimana cara kerja Saldo Sesi (Session Balance) di Ruang Belajar?', 'a' => 'Setiap paket belajar memberikan kuota saldo pertemuan privat otomatis (Starter: 8 sesi, Skripsi: 24 sesi, Intensif IPK 3.8+: 48 sesi, Privat VIP: 64 sesi). Setiap kamu hadir pada sesi privat, saldo berkurang 1 secara transparan di Dashboard Mahasiswa. Saat sisa saldo <= 3 sesi, sistem menampilkan pengingat perpanjangan.'],
                    ['q' => 'Metode pembayaran apa saja yang didukung?', 'a' => 'Kami menerima QRIS Instant, Transfer Virtual Account BCA, Transfer Virtual Account Mandiri, serta E-Wallet (GoPay, OVO, DANA). Aktivasi akun Portal Mahasiswa & kelas jurusan berjalan instan setelah konfirmasi.'],
                    ['q' => 'Apakah ada jaminan kepuasan atau kebijakan refund jika saya tidak cocok?', 'a' => 'Ya! Kami menyediakan jaminan kepuasan 14 hari sejak sesi pertama. Kamu bebas mengajukan ganti mentor gratis tanpa biaya tambahan, atau mengajukan pengembalian dana proporsional sesuai sisa sesi yang belum terpakai.'],
                ],
            ],
            [
                'key' => 'reschedule',
                'label' => 'Reschedule & Ganti Mentor',
                'icon' => 'bi-calendar2-event-fill',
                'color' => 'success',
                'items' => [
                    ['q' => 'Bagaimana jika saya berhalangan hadir? Bisakah saya melakukan Reschedule?', 'a' => 'Untuk les privat 1-on-1 maupun jadwal fleksibel, kamu bisa mengajukan Reschedule langsung dari menu "Reschedule Jadwal" di Portal Mahasiswa minimal H-2 jam sebelum kelas dimulai. Mentor akan menyetujui jadwal pengganti secara real-time di sistem.'],
                    ['q' => 'Apa yang terjadi jika saya melewatkan sesi tanpa pemberitahuan sebelumnya?', 'a' => 'Jika pembatalan dilakukan mendadak (< 2 jam sebelum sesi) atau tanpa konfirmasi, sesi tetap terhitung terpakai, namun kamu tetap mendapatkan akses penuh ke Rekaman Sesi (Session Replay) dan modul pertemuan di Portal LMS agar tidak tertinggal materi.'],
                    ['q' => 'Bisakah saya mengganti mentor jika gaya mengajarnya dirasa kurang cocok?', 'a' => 'Tentu saja! Kenyamanan belajar adalah prioritas utama kami. Kamu dapat menghubungi konsultan akademik atau mengajukan pergantian mentor kapan saja tanpa dikenakan biaya tambahan.'],
                ],
            ],
            [
                'key' => 'lms',
                'label' => 'Portal LMS, Live Class & Rekaman',
                'icon' => 'bi-laptop-fill',
                'color' => 'info',
                'items' => [
                    ['q' => 'Bagaimana cara bergabung ke Live Class Online?', 'a' => 'Masuk ke Portal Mahasiswa → pilih kelas di menu E-Learning (LMS) → pilih pertemuan aktif. Tombol "Gabung Kelas Live (Zoom / Google Meet)" tersedia langsung di atas halaman pertemuan dan siap diklik menjelang jam sesi.'],
                    ['q' => 'Apakah setiap kelas memiliki Rekaman Sesi untuk ditonton ulang?', 'a' => 'Ya! Setiap pertemuan yang sudah selesai diunggah tautan rekaman videonya (Session Replay) langsung di halaman pertemuan LMS tersebut, lengkap dengan materi PDF, Word, Excel, dan catatan diskusi.'],
                    ['q' => 'Perangkat dan koneksi internet apa yang dibutuhkan untuk belajar?', 'a' => 'Cukup laptop/PC atau tablet dengan browser modern (Chrome/Edge/Firefox), mikrofon/headset yang jelas, dan koneksi internet stabil minimal 5 Mbps. Untuk jurusan IT/DKV/Psikologi, mentor akan membantu instalasi tools seperti XAMPP, VS Code, Figma, atau SPSS.'],
                ],
            ],
            [
                'key' => 'sertifikat',
                'label' => 'Sertifikat, Portofolio & XP',
                'icon' => 'bi-award-fill',
                'color' => 'danger',
                'items' => [
                    ['q' => 'Apakah mahasiswa mendapatkan Sertifikat Penyelesaian?', 'a' => 'Ya! Setiap mahasiswa aktif bisa mengunduh Sertifikat Penyelesaian Kelas Privat resmi berformat PDF resolusi tinggi langsung dari menu "Sertifikat & Portofolio" di Portal Mahasiswa, lengkap dengan nomor verifikasi unik (CERT-RB-...).'],
                    ['q' => 'Apa fungsi fitur Etalase Portofolio Proyek di Portal Mahasiswa?', 'a' => 'Kami menerapkan Project-Based Learning. Tugas besar, aplikasi web, laporan keuangan, legal drafting, hingga desain UI/UX yang kamu selesaikan bersama mentor bisa dipublikasikan ke Portofolio Proyek dan mendapatkan lencana "Mentor Endorsed ★" sebagai bukti nyata untuk melamar magang atau kerja.'],
                    ['q' => 'Bagaimana cara kerja XP Belajar, Level & Lencana (Gamifikasi)?', 'a' => 'Setiap aktivitas belajarmu dihargai secara otomatis: Hadir sesi (+50 XP), aktif diskusi (+75 XP), kumpul tugas (+120 XP), unggah portofolio (+150 XP), dan nilai A/A- (+200 XP). Kumpulkan XP untuk naik level dari Explorer hingga Dean\'s List Master!'],
                ],
            ],
        ];

        return View::render('landing/faq', [
            'title' => 'Pusat Bantuan & FAQ — Ruang Belajar',
            'majors' => $majors,
            'faqGroups' => $faqGroups,
        ], null);
    }
}
