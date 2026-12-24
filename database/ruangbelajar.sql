-- MariaDB dump 10.19  Distrib 10.4.32-MariaDB, for Win64 (AMD64)
--
-- Host: localhost    Database: ruangbelajar
-- ------------------------------------------------------
-- Server version	10.4.32-MariaDB

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `academic_years`
--

DROP TABLE IF EXISTS `academic_years`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `academic_years` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `code` varchar(20) NOT NULL,
  `name` varchar(120) NOT NULL,
  `semester_type` enum('Ganjil','Genap','Pendek') NOT NULL,
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `krs_start_date` date NOT NULL,
  `krs_end_date` date NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_academic_years_code` (`code`),
  KEY `idx_academic_years_active` (`is_active`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `academic_years`
--

LOCK TABLES `academic_years` WRITE;
/*!40000 ALTER TABLE `academic_years` DISABLE KEYS */;
INSERT INTO `academic_years` VALUES (1,'2024/2025-1','Batch 1 — 2024/2025 (Program UP SKILLING)','Ganjil','2024-09-02','2025-01-24','2024-08-15','2024-09-05',0,'2026-12-18 14:07:11'),(2,'2024/2025-2','Batch 2 — 2024/2025 (Program UP SKILLING)','Genap','2025-02-10','2025-07-04','2025-01-27','2025-02-14',0,'2026-12-18 14:07:11'),(3,'2025/2026-1','Batch 1 — 2025/2026 (Program UP SKILLING)','Ganjil','2025-09-01','2026-01-23','2025-08-18','2025-09-06',0,'2026-12-18 14:07:11'),(4,'2025/2026-2','Batch 2 — 2025/2026 (Program UP SKILLING)','Genap','2026-02-09','2026-07-03','2026-01-26','2026-02-13',0,'2026-12-18 14:07:11'),(5,'2026/2027-1','Batch Q4 2026 — Program UP SKILLING Nonformal','Ganjil','2026-09-01','2027-01-29','2026-08-15','2026-12-31',1,'2026-12-18 14:07:11');
/*!40000 ALTER TABLE `academic_years` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `articles`
--

DROP TABLE IF EXISTS `articles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `articles` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `slug` varchar(160) NOT NULL,
  `study_program_id` bigint(20) unsigned NOT NULL,
  `title` varchar(220) NOT NULL,
  `title_en` varchar(220) NOT NULL,
  `excerpt` text NOT NULL,
  `excerpt_en` text NOT NULL,
  `content` longtext NOT NULL,
  `content_en` longtext NOT NULL,
  `author_name` varchar(140) NOT NULL,
  `read_minutes` tinyint(3) unsigned NOT NULL DEFAULT 5,
  `cover_image` varchar(120) NOT NULL DEFAULT 'ti.jpg',
  `tags` varchar(200) DEFAULT NULL,
  `views_count` int(10) unsigned NOT NULL DEFAULT 120,
  `published_at` date NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_articles_slug` (`slug`),
  KEY `idx_articles_prodi` (`study_program_id`),
  CONSTRAINT `fk_articles_prodi` FOREIGN KEY (`study_program_id`) REFERENCES `study_programs` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `articles`
--

LOCK TABLES `articles` WRITE;
/*!40000 ALTER TABLE `articles` DISABLE KEYS */;
INSERT INTO `articles` VALUES (1,'panduan-algoritma-struktur-data-big-o',1,'Panduan Menguasai Algoritma, Struktur Data & Big-O Notation untuk Developer Pemula','Mastering Algorithms, Data Structures & Big-O Notation for Aspiring Developers','Cara memahami kompleksitas waktu, array, linked list, stack, queue, hingga tree secara visual agar lolos tes coding & mahir membangun aplikasi efisien.','A visual guide to time complexity, arrays, linked lists, stacks, queues, and trees to excel in technical interviews and build fast applications.','Banyak peserta jalur Coding & Software Engineering merasa kesulitan di tahap awal belajar bukan karena tidak bisa mengetik kode, melainkan karena belum memvisualisasikan cara kerja struktur data di dalam memori.\n\n1. Pahami Big-O Secara Intuitif\nO(1) berarti akses langsung seperti membuka loker bernomor, O(log n) seperti mencari kata di kamus yang terurut (Binary Search), sedangkan O(n^2) terjadi saat ada perulangan bersarang. Biasakan mengecek kompleksitas sebelum mengumpulkan Tugas Mandiri praktik.\n\n2. Pilih Struktur Data Sesuai Kasus\nGunakan HashMap/Associative Array untuk pencarian cepat, Stack (LIFO) untuk fitur Undo/Redo, Queue (FIFO) untuk antrean proses, serta Binary Search Tree atau Graph untuk jalur terpendek.\n\n3. Latihan Tracing di Kertas Sebelum Coding\nSebelum menyentuh IDE, gambar pointer Linked List atau rekursi di kertas. Metode tracing ini terbukti mengurangi bug hingga 70% saat ujian praktikum live coding.','Many Computer Science learners struggle not with syntax, but with visualizing how data structures behave in memory.\n\n1. Build Intuition for Big-O Notation\nThink of O(1) as opening a numbered locker directly, O(log n) as binary-searching a sorted dictionary, and O(n^2) as nested loops comparing every pair.\n\n2. Pick the Right Structure for the Job\nUse Hash Maps for instant lookups, Stacks (LIFO) for undo history and call frames, Queues (FIFO) for job scheduling, and Trees/Graphs for hierarchical or routing problems.\n\n3. Dry-Run on Paper First\nSketch pointers and state transitions before writing code. Tracing by hand eliminates most off-by-one and null-pointer errors during lab assessments.','Budi Santoso, S.Kom., M.Kom.',6,'ti.jpg','Algoritma,Struktur Data,Big-O,Coding',491,'2026-12-10','2026-12-18 14:07:11'),(2,'roadmap-fullstack-php-mvc-mysql',1,'Roadmap Fullstack Web MVC PHP & MySQL: Dari CRUD Dasar hingga Proyek Akhir','Fullstack PHP MVC & MySQL Roadmap: From Basic CRUD to Final Capstone','Pelajari arsitektur pemisahan Controller, Service, dan View, proteksi CSRF, prepared statements PDO, serta desain tabel relasional untuk aplikasi industri profesional.','Learn clean Controller-Service-View separation, CSRF protection, PDO prepared statements, and relational database design for capstone web apps.','Membangun aplikasi web profesional tidak cukup hanya menumpuk HTML dan query SQL dalam satu file. Arsitektur MVC (Model-View-Controller) membuat proyek kursus nonformal mudah dirawat dan mendapat nilai maksimal saat sidang.\n\n1. Pisahkan Router, Controller & View\nSemua permintaan masuk melalui satu Front Controller (public/index.php), lalu diarahkan ke Controller spesifik agar logika bisnis tidak bercampur dengan tampilan HTML.\n\n2. Keamanan Wajib untuk Proyek Kursus Nonformal\nSelalu gunakan PDO Prepared Statements untuk mencegah SQL Injection, password_hash() Bcrypt untuk kata sandi, htmlspecialchars() untuk mencegah XSS, serta token CSRF di setiap form POST.\n\n3. Normalisasi Database & Transaksi\nGunakan tipe tabel InnoDB dengan Foreign Key dan bungkus operasi multi-tabel dalam PDO Transaction agar data tidak korup saat terjadi kegagalan di tengah proses.','Building production-grade university web apps goes beyond mixing HTML and SQL in a single script. Clean MVC architecture makes your capstone maintainable and assessment-ready.\n\n1. Separate Routing, Controllers & Views\nRoute every request through a single front controller so business logic stays clean and decoupled from HTML templates.\n\n2. Essential Web Security Checklist\nAlways use PDO prepared statements against SQL injection, Bcrypt hashing for passwords, strict output escaping against XSS, and CSRF tokens on state-changing POST forms.\n\n3. Relational Integrity & Transactions\nEnforce InnoDB foreign keys and wrap multi-table writes inside atomic database transactions so partial failures never corrupt your records.','Rina Kusuma, S.Kom., M.Cs.',7,'ti.jpg','PHP MVC,MySQL,Web Development,Proyek Akhir',403,'2026-12-14','2026-12-18 14:07:11'),(3,'cara-menyusun-uml-bpmn-erd-tanpa-revisi',2,'Cara Cepat Menyusun Diagram UML, BPMN & Normalisasi ERD Siap Presentasi Klien','How to Design Clean UML, BPMN & Normalized ERD Diagrams for Real Projects','Panduan langkah demi langkah menyusun Use Case, Activity Diagram, dan struktur database relasional tanpa redundansi untuk proyek aplikasi bisnis.','Step-by-step guide to crafting Use Case, Activity Diagrams, and clean relational databases for real-world business applications.','Kesalahan paling umum peserta jalur Data & Sistem Bisnis dalam menyusun laporan SRS atau tugas besar adalah ketidakkonsistenan antar diagram.\n\n1. Mulai dari Aktor & Use Case yang Jelas\nSetiap Use Case harus merepresentasikan tujuan nyata pengguna (bukan sekadar tombol UI). Gunakan relasi <<include>> untuk proses wajib dan <<extend>> untuk fitur opsional.\n\n2. Selaraskan Activity & Sequence Diagram\nPastikan setiap langkah swimlane pada Activity Diagram cocok dengan alur panggilan Controller ÔåÆ Service ÔåÆ Database di Sequence Diagram.\n\n3. Normalisasi ERD hingga 3NF\nEliminasi data berulang, pisahkan relasi N:M menggunakan tabel penghubung (junction table seperti krs_details), dan pastikan setiap Foreign Key memiliki kardinalitas Crow\'s Foot yang tepat.','The most common reason Information Systems reports get sent back for revision is inconsistency across diagrams.\n\n1. Start with Real Actors & User Goals\nEach Use Case should capture a meaningful business goal rather than a single UI click. Use <<include>> for mandatory steps and <<extend>> for conditional flows.\n\n2. Align Activity & Sequence Flows\nVerify that swimlane actions match the actual Controller ÔåÆ Service ÔåÆ Database interactions shown in your Sequence Diagrams.\n\n3. Normalize Your ERD to 3NF\nEliminate repeating groups, resolve many-to-many links with clean junction tables, and label every Crow\'s Foot cardinality accurately.','Fajar Nugroho, S.T., M.T.',6,'si.jpg','UML,BPMN,ERD,Sistem Informasi',343,'2026-12-11','2026-12-18 14:07:11'),(4,'mengenal-business-intelligence-data-warehouse',2,'Mengenal Business Intelligence, Data Warehouse & Dashboard Eksekutif Modern','Understanding Business Intelligence, Data Warehousing & Executive Dashboards','Pahami konsep ETL, skema bintang (Star Schema), Fact vs Dimension Table, dan cara merancang visualisasi KPI yang berdampak bagi manajemen perusahaan.','Explore ETL pipelines, Star Schema modeling, Fact vs Dimension tables, and actionable KPI dashboards for modern enterprises.','Data transaksi harian (OLTP) tidak dirancang untuk analitik skala besar. Di sinilah Data Warehouse dan Business Intelligence (BI) berperan penting bagi peserta jalur Data & Sistem Bisnis.\n\n1. Proses ETL (Extract, Transform, Load)\nData mentah dari berbagai sistem operasional dibersihkan, distandarkan format tanggal & kodenya, lalu dimuat ke gudang data analitik.\n\n2. Star Schema: Fact & Dimension Table\nTabel Fakta menyimpan angka terukur (nominal transaksi, jumlah jam praktik, nilai), sedangkan Tabel Dimensi menyimpan konteks (waktu, bidang UP SKILLING, wilayah, paket).\n\n3. Merancang Dashboard yang Bercerita\nTampilkan maksimal 4ÔÇô6 KPI inti di bagian atas, pilih grafik tren garis untuk waktu dan batang untuk perbandingan antar kategori agar pimpinan dapat mengambil keputusan dalam hitungan detik.','Daily transactional databases (OLTP) are optimized for speed, not executive analytics. That is where Data Warehousing and Business Intelligence shine.\n\n1. The ETL Pipeline\nExtract raw operational data, transform and clean inconsistent formats, and load structured snapshots into an analytical store.\n\n2. Star Schema Design\nCenter your schema on measurable Fact tables surrounded by descriptive Dimension tables such as time, program, region, and package.\n\n3. Storytelling with KPI Dashboards\nHighlight 4ÔÇô6 top-level metrics first, pair line charts with time trends, and use bar charts for category comparisons.','Dewi Lestari, S.SI., M.Kom.',5,'si.jpg','Business Intelligence,Data Warehouse,KPI',292,'2026-12-15','2026-12-18 14:07:11'),(5,'sukses-praktikum-aplikasi-bisnis-vokasi',3,'Strategi Membangun Aplikasi Bisnis PHP/MySQL Siap Pakai dari Nol hingga Deploy','Building Production-Ready PHP/MySQL Business Apps from Scratch to Deploy','Panduan praktik membangun aplikasi CRUD bisnis (kasir, inventori, arsip digital) lengkap dengan autentikasi aman dan laporan PDF/Excel.','Hands-on guide to building business CRUD applications (POS, inventory, digital archives) with secure auth and PDF/Excel reporting.','Peserta jalur Web & Aplikasi Bisnis dituntut menghasilkan perangkat lunak yang benar-benar berjalan dan memecahkan masalah operasional kantor.\n\n1. Mulai dari Alur Bisnis Nyata\nPetakan peran pengguna (Operator, Admin, Pimpinan) sejak hari pertama agar fitur Role-Based Access Control (RBAC) tidak bocor.\n\n2. Dokumentasi & Buku Panduan adalah Nilai Plus Besar\nJangan hanya fokus pada kode. Lengkapi proyek proyek industri atau Tugas Akhir dengan tangkapan layar nyata, tabel akun uji coba, dan skenario pengujian black-box.\n\n3. Backup Database & Skrip Migrasi\nSimpan selalu file .sql bersih yang dapat diimpor ulang dalam satu klik agar demonstrasi di hadapan klien & reviewer proyek berjalan 100% mulus tanpa error.','Vocational Informatics learners stand out when their software solves real office workflows cleanly.\n\n1. Model Real Organizational Roles First\nMap every user role (Operator, Admin, Supervisor) early so Role-Based Access Control (RBAC) protects sensitive actions.\n\n2. Ship Clear Documentation & Manuals\nPair working code with real screenshots, test credentials, and black-box test checklists to impress industry reviewers.\n\n3. Keep Clean SQL Seeds Ready\nMaintain a one-click importable SQL file so your live demo never fails during final defense.','Agus Prasetyo, M.Kom.',5,'mi.jpg','Manajemen Informatika,proyek industri,PHP,Vokasi',315,'2026-12-09','2026-12-18 14:07:11'),(6,'dasar-administrasi-server-subnetting-jaringan',3,'Dasar Administrasi Server Linux, Subnetting IP & Keamanan Jaringan untuk Pemula','Linux Server Administration, IP Subnetting & Network Security Fundamentals','Cara cepat menghitung CIDR /24 hingga /30, konfigurasi web server Apache/Nginx, DNS lokal, dan firewall dasar agar lulus praktikum jaringan.','Quickly master CIDR subnetting (/24 to /30), Apache/Nginx setup, local DNS, and firewall rules for networking lab assessments.','Subnetting sering menjadi momok saat ujian Jaringan Komputer, padahal polanya sangat sistematis jika dipahami dari pangkat dua.\n\n1. Trik Cepat Menghitung CIDR\nIngat blok ukuran subnet: /24 = 256 alamat, /25 = 128, /26 = 64, /27 = 32, /28 = 16, /29 = 8, /30 = 4. Jumlah host aktif selalu (Ukuran Blok - 2) untuk Network ID dan Broadcast.\n\n2. Administrasi Web Server Lokal & Linux\nPahami struktur direktori /etc/apache2 atau /etc/nginx, cara membaca error log, serta hak akses berkas chmod/chown agar aplikasi web berjalan aman.\n\n3. Checklist Keamanan Dasar Server\nTutup port yang tidak diperlukan dengan firewall (UFW), gunakan SSH key, dan rutin perbarui paket sistem.','IP subnetting feels intimidating at first, yet it follows simple powers-of-two patterns.\n\n1. Fast CIDR Block Table\nMemorize block sizes: /24 = 256, /25 = 128, /26 = 64, /27 = 32, /28 = 16, /29 = 8, /30 = 4. Usable hosts always equal block size minus two.\n\n2. Web Server & Linux Basics\nLearn where Apache/Nginx configs live, how to inspect error logs, and how file permissions keep web apps running securely.\n\n3. Core Server Hardening\nClose unused firewall ports, prefer SSH keys over passwords, and keep system packages updated.','Eko Saputra, M.Sc.',6,'mi.jpg','Jaringan Komputer,Subnetting,Linux Server',267,'2026-12-13','2026-12-18 14:07:11'),(7,'panduan-siklus-akuntansi-jurnal-penyesuaian-psak',4,'Anti Salah Balance! Panduan Praktis Siklus Akuntansi & Jurnal Penyesuaian PSAK','Never Miss Balance Again: Practical Accounting Cycle & Adjusting Entries Guide','Pahami logika Debit-Kredit, saldo normal 5 kelompok akun, penyesuaian beban/pendapatan akrual, hingga penyusunan Neraca Lajur yang rapi.','Master Debit-Credit logic, normal balances of all 5 account groups, accrual adjustments, and spotless trial balance worksheets.','Kunci agar neraca lajur selalu seimbang (balance) bukanlah menghafal ratusan contoh soal, melainkan memahami persamaan dasar: Aset = Liabilitas + Ekuitas.\n\n1. Kuasai Saldo Normal 5 Akun Utama\nHarta (Aset) dan Beban bertambah di DEBIT. Utang (Liabilitas), Modal (Ekuitas), dan Pendapatan bertambah di KREDIT. Pegang prinsip ini untuk setiap transaksi.\n\n2. 4 Jenis Jurnal Penyesuaian yang Paling Sering Keluar di evaluasi proyek & sertifikasi\n(a) Beban dibayar di muka (sewa/asuransi), (b) Pendapatan diterima di muka, (c) Penyusutan aset tetap, dan (d) Beban yang masih harus dibayar (gaji/listrik akrual).\n\n3. Urutan Laporan Keuangan PSAK\nSusun berurutan: Laporan Laba Rugi ÔåÆ Perubahan Ekuitas ÔåÆ Posisi Keuangan (Neraca) ÔåÆ Arus Kas agar laba bersih mengalir akurat ke modal akhir.','Keeping your trial balance accurate isn\'t about memorizing transactionsÔÇöit\'s about grounding every entry in Assets = Liabilities + Equity.\n\n1. Know the 5 Normal Balances Cold\nAssets and Expenses increase on DEBIT. Liabilities, Equity, and Revenue increase on CREDIT.\n\n2. Four Classic Adjusting Entries\nMaster prepaid expenses, unearned revenue, fixed-asset depreciation, and accrued expensesÔÇöthese appear on virtually every midterm and final.\n\n3. Financial Statement Order\nPrepare Income Statement ÔåÆ Statement of Changes in Equity ÔåÆ Balance Sheet ÔåÆ Cash Flows so net income flows cleanly into ending equity.','Nadia Kartika, S.E., M.Ak., CA.',6,'ak.jpg','Akuntansi,PSAK,Neraca Lajur,Evaluasi Praktik',441,'2026-12-12','2026-12-18 14:07:11'),(8,'bedah-perhitungan-pph-21-ppn-spt-efiling',4,'Bedah Tuntas Perhitungan PPh Pasal 21, PPN & Praktik Pelaporan SPT Coretax','Complete Guide to PPh 21, VAT & Digital Tax Reporting Practice','Panduan praktik hitung pajak karyawan, pajak transaksi usaha, dan pelaporan pajak digital untuk staf keuangan maupun pemilik UMKM.','Practical walkthrough of payroll tax, business VAT calculation, and digital tax filing for finance staff and SME owners.','Modul kursus Perpajakan sangat aplikatif dan menjadi salah satu skill paling dicari perusahaan bagi lulusan Akuntansi.\n\n1. Alur Perhitungan PPh Pasal 21 Karyawan Tetap\nHitung Penghasilan Bruto setahun, kurangi Biaya Jabatan (5% maks Rp 6 juta/tahun) dan iuran pensiun, kurangi PTKP sesuai status (TK/0, K/1, dst.), lalu terapkan tarif progresif UU HPP.\n\n2. Mekanisme PPN Masukan & Keluaran\nJika Pajak Keluaran lebih besar daripada Pajak Masukan, timbul PPN Kurang Bayar yang wajib disetor ke kas negara sebelum akhir bulan berikutnya.\n\n3. Rekonsiliasi Fiskal Beda Tetap & Beda Waktu\nPahami koreksi positif (biaya natura/sanksi pajak yang tidak boleh dibebankan) dan koreksi negatif agar Laba Fiskal siap masuk SPT Tahunan Badan.','Taxation is one of the highest-demand practical competencies for Accounting graduates.\n\n1. Payroll Tax Calculation Steps\nStart from annual gross income, subtract allowable deductions and personal tax-free thresholds, then apply progressive statutory tax brackets.\n\n2. Input vs. Output VAT Reconciliation\nCompare collected Output VAT against creditable Input VAT each tax period to determine net VAT payable or carry-forward credit.\n\n3. Permanent vs. Temporary Fiscal Differences\nIdentify non-deductible expenses (positive fiscal corrections) and timing differences cleanly before completing corporate tax returns.','Nadia Kartika, S.E., M.Ak., CA.',7,'ak.jpg','Perpajakan,PPh 21,PPN,SPT',370,'2026-12-16','2026-12-18 14:07:11'),(9,'rumus-npv-irr-rasio-manajemen-keuangan',5,'Memahami Rumus NPV, IRR & Rasio Keuangan untuk Keputusan Investasi Bisnis','Mastering NPV, IRR & Financial Ratios for Smart Business Decisions','Cara cepat membaca laporan keuangan dan menghitung kelayakan investasi proyek bisnis dengan template Excel praktis.','Quickly analyze financial statements and evaluate business investment feasibility using practical Excel templates.','Banyak peserta jalur Bisnis & Keuangan tertahan di modul kursus Manajemen Keuangan karena rumus diskon arus kas terlihat rumit. Padahal intinya sangat logis.\n\n1. Prinsip Time Value of Money\nUang Rp 1 juta hari ini lebih berharga daripada Rp 1 juta lima tahun lagi karena potensi imbal hasil (bunga/investasi). Seluruh arus kas masa depan wajib didiskontokan ke nilai sekarang (Present Value).\n\n2. Keputusan Investasi dengan NPV & IRR\nProyek layak dijalankan jika NPV > 0 atau IRR > WACC (biaya modal). Bila membandingkan dua proyek yang saling meniadakan (mutually exclusive), selalu prioritaskan NPV tertinggi.\n\n3. Membaca Kesehatan Perusahaan dari 4 Kelompok Rasio\nAnalisis Current Ratio (likuiditas), Debt-to-Equity (solvabilitas), Inventory Turnover (aktivitas), dan ROE/Net Profit Margin (profitabilitas) secara menyeluruh.','Corporate Finance equations feel much simpler once you anchor every formula to core economic intuition.\n\n1. Time Value of Money\nA dollar today is worth more than a dollar tomorrow due to earning potentialÔÇöso every future cash flow must be discounted back to Present Value.\n\n2. Investment Rules: NPV vs. IRR\nAccept projects when NPV > 0 or IRR exceeds WACC. When choosing between mutually exclusive projects, always trust the highest NPV.\n\n3. Four Pillars of Financial Health\nCombine Liquidity (Current Ratio), Leverage (Debt-to-Equity), Efficiency (Turnover), and Profitability (ROE/Net Margin) to tell the complete story.','Reza Mahendra, S.E., M.B.A.',6,'mn.jpg','Manajemen Keuangan,NPV,IRR,Rasio',321,'2026-12-11','2026-12-18 14:07:11'),(10,'framework-stp-7p-digital-branding-modern',5,'Framework STP, 7P & Strategi Digital Branding untuk Studi Kasus Pemasaran','STP, 7P & Digital Branding Frameworks for Modern Marketing Case Studies','Cara menyusun presentasi kasus bisnis yang memukau tutor praktisi dengan riset segmentasi, positioning tajam, marketing funnel, dan pengukuran ROI kampanye.','Build winning business case presentations using sharp segmentation, positioning, digital funnels, and measurable campaign ROI.','Saat mengerjakan studi kasus Manajemen Pemasaran, tutor praktisi menilai ketajaman logika strategi AndaÔÇöbukan sekadar ide promosi yang acak.\n\n1. Tajamkan STP (Segmenting, Targeting, Positioning)\nJangan pernah menulis target pasar \'semua kalangan\'. Spesifikkan demografi, perilaku digital, dan pain point utama audiens agar pesan brand langsung mengena.\n\n2. Terapkan 7P secara Konsisten\nPastikan Product, Price, Place, Promotion, People, Process, dan Physical Evidence saling mendukung Positioning yang sudah dipilih.\n\n3. Ukur Dampak dengan Metrik Digital\nSertakan proyeksi CAC (Customer Acquisition Cost), Conversion Rate, dan ROAS pada slide presentasi kasus bisnis agar argumen Anda terlihat profesional layaknya konsultan.','In Marketing Management case studies, professors reward strategic coherenceÔÇönot random ad ideas.\n\n1. Sharpen Your STP\nNever define your target market as \'everyone\'. Narrow down demographics, digital habits, and core pain points so your positioning resonates.\n\n2. Align All 7Ps\nMake sure Product, Price, Place, Promotion, People, Process, and Physical Evidence reinforce one unified brand promise.\n\n3. Back Claims with Funnel Metrics\nAdd realistic estimates for CAC, Conversion Rate, and ROAS to elevate your presentation to consulting-grade quality.','Reza Mahendra, S.E., M.B.A.',5,'mn.jpg','Marketing,Digital Branding,STP,Case Study',277,'2026-12-15','2026-12-18 14:07:11'),(11,'teknik-irac-analisis-kasus-legal-opinion',6,'Teknik Metode IRAC: Cara Menyusun Analisis Kasus & Legal Opinion yang Tajam','Mastering the IRAC Method for Sharp Case Analysis & Legal Opinions','Pelajari struktur Issue, Rule, Application, dan Conclusion yang dipakai lembaga pelatihan hukum dan firma advokat dunia untuk menjawab soal kasus perdata & pidana.','Learn the Issue-Rule-Application-Conclusion framework used by top law schools and firms to write persuasive legal analyses.','Dalam ujian esai Ilmu Hukum, jawaban panjang berputar-putar sering kali tidak mendapat nilai tinggi. Tutor Praktisi mencari alur penalaran hukum yang terstruktur memakai metode IRAC.\n\n1. I ÔÇö Issue (Rumusan Masalah Hukum)\nIdentifikasi pertanyaan hukum utama dari kronologi kasus secara spesifik (misalnya: apakah tindakan Tergugat memenuhi unsur wanprestasi atau perbuatan melawan hukum?).\n\n2. R ÔÇö Rule (Dasar Hukum & Yurisprudensi)\nSebutkan pasal UU yang relevan secara presisi (KUHPerdata, KUHP, UU PT, dsb.), asas hukum, doktrin ahli, atau putusan MA.\n\n3. A & C ÔÇö Application & Conclusion\nTerapkan tiap unsur pasal ke fakta kasus satu per satu secara objektif, lalu tutup dengan kesimpulan hukum yang tegas dan rekomendasi langkah hukum.','In Law School assessments, rambling essays rarely score top marks. Professors look for structured legal reasoning using the IRAC method.\n\n1. I ÔÇö Issue\nPinpoint the exact legal question raised by the facts (e.g., breach of contract vs. tort liability).\n\n2. R ÔÇö Rule\nCite the governing statutes, legal principles, and landmark court precedents accurately.\n\n3. A & C ÔÇö Application & Conclusion\nMap each statutory element systematically against the case facts before delivering a clear, decisive legal conclusion.','Dr. Armand Pradipta, S.H., M.H.',6,'hk.jpg','Ilmu Hukum,IRAC,Legal Opinion,Perdata',353,'2026-12-10','2026-12-18 14:07:11'),(12,'panduan-legal-drafting-pasal-1320-kuhperdata',6,'Panduan Dasar Legal Drafting & Bedah Syarat Sah Perjanjian (Pasal 1320)','Legal Drafting Essentials & Contract Validity Checklist for Law Learners','Memahami anatomi kontrak komersial, syarat subjektif vs objektif, klausul force majeure, hingga mitigasi sengketa bisnis dalam praktik hukum.','Understand commercial contract anatomy, validity requirements, force majeure clauses, and dispute mitigation in legal drafting.','Kemampuan menyusun kontrak (Legal Drafting) adalah keterampilan emas bagi peserta jalur Legalitas Usaha yang mengincar karier Corporate Legal atau Advokat.\n\n1. Uji Validitas 4 Syarat Pasal 1320 KUHPerdata\nSyarat subjektif (sepakat & cakap) bila dilanggar membuat perjanjian dapat dibatalkan; syarat objektif (hal tertentu & sebab halal) bila dilanggar membuat perjanjian batal demi hukum.\n\n2. Anatomi Kontrak Bisnis yang Rapi\nLengkapi judul, komparisi para pihak, premis (recitals), definisi, hak & kewajiban, jangka waktu, kerahasiaan, force majeure, hingga pilihan forum penyelesaian sengketa.\n\n3. Hindari Kalimat Ambigu\nGunakan bahasa tegas, hindari tafsir ganda pada tenggat pembayaran & denda keterlambatan agar kontrak benar-benar melindungi klien.','Contract drafting is one of the highest-value skills for law learners pursuing corporate legal or litigation careers.\n\n1. Verify Contract Validity Elements\nAlways confirm mutual consent, legal capacity, a definite subject matter, and lawful cause before drafting commercial terms.\n\n2. Clean Commercial Contract Anatomy\nStructure every agreement with clear title, party recitals, definitions, rights & obligations, payment milestones, confidentiality, force majeure, and dispute resolution.\n\n3. Eliminate Ambiguity\nUse precise deadlines, clear deliverables, and explicit remedy clauses so the agreement protects both parties cleanly.','Dr. Armand Pradipta, S.H., M.H.',6,'hk.jpg','Legal Drafting,Kontrak,Hukum Bisnis',295,'2026-12-14','2026-12-18 14:07:11'),(13,'tutorial-spss-validitas-reliabilitas-regresi-psikologi',7,'Tutorial Praktis Analisis Data Survei, Validitas & Regresi untuk Riset SDM & Pasar','Practical Survey Data Analysis, Validity & Regression for HR & Market Research','Langkah mudah mengolah data kuesioner kepuasan pelanggan dan karyawan menggunakan tools statistik modern hingga interpretasi grafik.','Simple steps to analyze customer and employee survey datasets using modern analytics tools with clear visual reporting.','Statistika Psikologi dan pengolahan data SPSS sering menjadi hambatan utama menjelang seminar proposal hingga sidang Proyek Akhir portofolio. Mari sederhanakan alurnya!\n\n1. Uji Validitas & Reliabilitas Skala\nPastikan daya diskriminasi aitem (Corrected Item-Total Correlation) memenuhi batas (>= 0,30) dan nilai Cronbach\'s Alpha skala >= 0,70 agar instrumen layak ukur.\n\n2. Cek Uji Asumsi Sebelum Uji Hipotesis\nLakukan uji normalitas (Kolmogorov-Smirnov / Shapiro-Wilk), linearitas, dan homogenitas. Bila data tidak normal, gunakan alternatif non-parametrik seperti Spearman atau Mann-Whitney.\n\n3. Laporkan Hasil dengan Format APA Style\nCantumkan nilai R-square, F, df, beta, dan p-value secara ringkas (misal: R┬▓ = .34, F(1, 118) = 60.8, p < .001) disertai pemaknaan psikologisnya.','Psychology statistics and SPSS output become straightforward once you follow a repeatable research checklist.\n\n1. Scale Validity & Reliability\nVerify item discrimination indices (Corrected Item-Total Correlation >= 0.30) and Cronbach\'s Alpha >= 0.70 before running hypocapstone portfolio project tests.\n\n2. Check Parametric Assumptions First\nTest normality, linearity, and homogeneity of variance; switch to non-parametric tests (Spearman / Mann-Whitney) whenever assumptions fail.\n\n3. Report Results in Clean APA Style\nInclude effect size, test statistic, degrees of freedom, and exact p-values paired with meaningful psychological interpretation.','Clara Wijayanti, S.Psi., M.Psi., Psikolog',7,'ps.jpg','SPSS,Statistika Psikologi,Proyek Akhir,APA',421,'2026-12-12','2026-12-18 14:07:11'),(14,'panduan-wawancara-klinis-observasi-apa-7',7,'Panduan Praktik Wawancara Kompetensi (BEI), Observasi & Asesmen Kandidat Kerja','Practical Guide to Competency Interviews, Observation & Candidate Assessment','Teknik wawancara terstruktur, penyusunan rubrik penilaian kandidat, dan pelaporan hasil asesmen profesional untuk praktisi HR.','Structured interviewing techniques, scoring rubrics, and professional assessment reporting for HR practitioners.','Praktikum Psikodiagnostika dan Psikologi Klinis membutuhkan ketelitian tinggi dalam pencatatan perilaku serta etika profesional.\n\n1. Membangun Rapport & Informed Consent\nAwali wawancara dengan menjelaskan tujuan asesmen, kerahasiaan data, dan ciptakan suasana aman tanpa menghakimi agar klien/partisipan terbuka.\n\n2. Pisahkan Fakta Observasi vs Interpretasi\nCatat perilaku teramati secara konkret (\'subjek mengetukkan jari 5 kali dan menunduk\'), bukan langsung melabeli (\'subjek gugup\'). Analisis baru dilakukan pada bagian dinamika psikologis.\n\n3. Checklist Sitasi APA 7th Edition\nUntuk 3+ penulis langsung gunakan \'et al.\' sejak kutipan pertama, sertakan DOI dalam format https://doi.org/... pada daftar pustaka.','Psychodiagnostics and clinical labs demand careful behavioral recording and ethical rigor.\n\n1. Ethical Rapport & Informed Consent\nAlways explain session scope and confidentiality upfront, creating a non-judgmental space for authentic responses.\n\n2. Separate Observable Facts from Interpretation\nLog concrete behaviors first (\'tapped fingers repeatedly and looked down\') before synthesizing clinical hypotheses.\n\n3. APA 7th Citation Essentials\nUse \'et al.\' on the first citation for three or more authors and format reference DOIs as clickable https://doi.org/ links.','Clara Wijayanti, S.Psi., M.Psi., Psikolog',5,'ps.jpg','Psikodiagnostika,Klinis,Observasi,APA 7',280,'2026-12-16','2026-12-18 14:07:11'),(15,'design-system-auto-layout-prototype-figma',8,'Rahasia Membangun Design System, Auto-Layout & Prototype Interaktif di Figma','Building Scalable Design Systems, Auto-Layout & Interactive Prototypes in Figma','Panduan praktis peserta jalur UI/UX & Desain Kreatif mengatur Color/Text Variables, komponen varian tombol, frame responsif, dan alur klik interaktif untuk presentasi studio.','A practical guide for Visual Design learners to structure Variables, component variants, responsive Auto-Layout frames, and clickable prototypes.','Karya UI/UX yang rapi di Figma bukan hanya enak dilihat, tapi juga terstruktur secara teknis agar mudah di-handoff ke developer maupun dinilai tutor praktisi.\n\n1. Wajib Gunakan Auto-Layout & Grid 8px\nAtur spacing, padding, dan alignment menggunakan kelipatan 8px (8, 16, 24, 32) serta Auto-Layout agar kartu, tombol, dan navbar tidak berantakan saat layar diubah ukurannya.\n\n2. Buat Component Set & Variables\nSimpan warna utama, warna netral, dan tipografi ke dalam Figma Variables. Bungkus tombol dengan varian Default, Hover, dan Disabled agar perubahan desain terjadi serentak.\n\n3. Hidupkan Alur dengan Smart Animate\nHubungkan layar utama hingga modal pop-up memakai Smart Animate (250ÔÇô300ms Ease Out) agar demonstrasi tugas studio terasa seperti aplikasi nyata.','Great UI/UX portfolios in Figma balance visual polish with clean technical structure.\n\n1. Standardize with Auto-Layout & an 8px Grid\nBuild cards, forms, and navbars on an 8px spacing scale with Auto-Layout so layouts resize gracefully across desktop and mobile.\n\n2. Leverage Variables & Component Variants\nCentralize color and typography tokens in Figma Variables and organize interactive states (Default, Hover, Disabled) inside Component Sets.\n\n3. Bring Flows Alive with Smart Animate\nConnect screens and modals using smooth 250ÔÇô300ms Ease Out transitions so critiques feel like testing a live product.','Bagus Pratama, S.Ds., M.Sn.',6,'dkv.jpg','Figma,UI/UX,Design System,DKV',463,'2026-12-13','2026-12-18 14:07:11'),(16,'grid-system-tipografi-portofolio-behance',8,'Prinsip Grid System, Hierarki Tipografi & Menyusun Portofolio Behance Memukau','Grid Systems, Typography Hierarchy & Crafting Standout Behance Case Studies','Cara memilih pasangan font yang harmonis, memanfaatkan whitespace, serta merangkai cerita proses kreatif (problem ÔåÆ concept ÔåÆ final mockup) di portofolio DKV.','Master font pairing, breathing whitespace, and storytelling case studies (problem ÔåÆ concept ÔåÆ final mockups) for your design portfolio.','Banyak peserta jalur UI/UX & Desain Kreatif berbakat gagal menonjolkan karyanya di portofolio karena hanya mengunggah gambar final tanpa menceritakan proses berpikir di baliknya.\n\n1. Aturan 3 Tingkat Hierarki Tipografi\nBatasi maksimal 2 keluarga huruf (misalnya Display Serif untuk judul + Clean Sans untuk isi). Pastikan kontras ukuran dan bobot jelas antara Headline, Subhead, dan Body.\n\n2. Beri Ruang Bernapas (Whitespace)\nDesain profesional tidak memadatkan setiap sudut kanvas. Margin lega dan grid kolom konsisten langsung menaikkan kesan premium karya editorial & branding Anda.\n\n3. Struktur Case Study Behance yang Dilirik Agensi\nSusun presentasi secara runtut: Latar Belakang Klien ÔåÆ Riset & Moodboard ÔåÆ Sketsa & Eksplorasi Logo ÔåÆ Sistem Warna/Tipografi ÔåÆ Mockup Nyata ÔåÆ Dampak Proyek.','Talented design learners often undersell their work by uploading only final posters without explaining the creative thinking behind them.\n\n1. Three-Level Typographic Hierarchy\nPair at most two complementary typefaces and maintain clear scale contrast between display headlines, subheads, and body copy.\n\n2. Embrace Generous Whitespace\nPremium editorial and brand layouts breathe. Consistent column grids and calm margins elevate visual clarity immediately.\n\n3. Agency-Ready Case Study Arc\nPresent every portfolio piece as a narrative: Brief & Challenge ÔåÆ Moodboard & Research ÔåÆ Sketches & Grid Construction ÔåÆ Color/Type System ÔåÆ Real-World Mockups.','Bagus Pratama, S.Ds., M.Sn.',5,'dkv.jpg','Tipografi,Branding,Portofolio,Behance',336,'2026-12-17','2026-12-18 14:07:11');
/*!40000 ALTER TABLE `articles` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `attendance`
--

DROP TABLE IF EXISTS `attendance`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `attendance` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `krs_detail_id` bigint(20) unsigned NOT NULL,
  `meeting_number` tinyint(3) unsigned NOT NULL,
  `meeting_date` date NOT NULL,
  `topic` varchar(200) DEFAULT NULL,
  `status` enum('present','excused','sick','absent') NOT NULL DEFAULT 'present',
  `notes` varchar(255) DEFAULT NULL,
  `recorded_by` bigint(20) unsigned DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_attendance_detail_meeting` (`krs_detail_id`,`meeting_number`),
  KEY `idx_attendance_recorded_by` (`recorded_by`),
  CONSTRAINT `fk_attendance_krs_detail` FOREIGN KEY (`krs_detail_id`) REFERENCES `krs_details` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_attendance_recorded_by` FOREIGN KEY (`recorded_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=21 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `attendance`
--

LOCK TABLES `attendance` WRITE;
/*!40000 ALTER TABLE `attendance` DISABLE KEYS */;
INSERT INTO `attendance` VALUES (1,26,1,'2026-09-07','Pengenalan Arsitektur Sistem Informasi Enterprise','present',NULL,5,'2026-12-18 14:07:11','2026-12-18 14:07:11'),(2,26,2,'2026-09-14','Pemodelan Proses Bisnis & Integrasi Data','present',NULL,5,'2026-12-18 14:07:11','2026-12-18 14:07:11'),(3,26,3,'2026-09-21','Enterprise Resource Planning (ERP) Core Modules','present',NULL,5,'2026-12-18 14:07:11','2026-12-18 14:07:11'),(4,26,4,'2026-09-28','Service-Oriented Architecture & Microservices','present',NULL,5,'2026-12-18 14:07:11','2026-12-18 14:07:11'),(5,27,1,'2026-09-07','Konsep Dasar Kecerdasan Buatan & Agen Cerdas','present',NULL,6,'2026-12-18 14:07:11','2026-12-18 14:07:11'),(6,27,2,'2026-09-14','Algoritma Pencarian Buta & Heuristik (A*)','present',NULL,6,'2026-12-18 14:07:11','2026-12-18 14:07:11'),(7,27,3,'2026-09-21','Representasi Pengetahuan & Sistem Pakar','sick','Surat keterangan dokter',6,'2026-12-18 14:07:11','2026-12-18 14:07:11'),(8,27,4,'2026-09-28','Pengantar Supervised Machine Learning','present',NULL,6,'2026-12-18 14:07:11','2026-12-18 14:07:11'),(9,33,1,'2026-09-09','Arsitektur MVC pada PHP Modern','present',NULL,5,'2026-12-18 14:07:11','2026-12-18 14:07:11'),(10,33,2,'2026-09-16','Routing, Middleware, dan Security Best Practices','present',NULL,5,'2026-12-18 14:07:11','2026-12-18 14:07:11'),(11,33,3,'2026-09-23','PDO Prepared Statements & Query Optimization','absent','Tanpa keterangan',5,'2026-12-18 14:07:11','2026-12-18 14:07:11'),(12,33,4,'2026-09-30','Validasi Form, CSRF Protection & Session Hardening','present',NULL,5,'2026-12-18 14:07:11','2026-12-18 14:07:11'),(13,37,1,'2026-09-07','Identifikasi Masalah & Elisiatasi Kebutuhan','present',NULL,7,'2026-12-18 14:07:11','2026-12-18 14:07:11'),(14,37,2,'2026-09-14','Use Case Modeling & Activity Diagram','present',NULL,7,'2026-12-18 14:07:11','2026-12-18 14:07:11'),(15,37,3,'2026-09-21','Sequence Diagram & Normalisasi ERD','excused','Izin kegiatan himpunan',7,'2026-12-18 14:07:11','2026-12-18 14:07:11'),(16,37,4,'2026-09-28','Desain UI/UX & Prototyping Sistem','present',NULL,7,'2026-12-18 14:07:11','2026-12-18 14:07:11'),(17,44,1,'2026-09-10','Pengantar Algoritma & Flowchart','present',NULL,6,'2026-12-18 14:07:11','2026-12-18 14:07:11'),(18,44,2,'2026-09-17','Tipe Data, Variabel, dan Operator','present',NULL,6,'2026-12-18 14:07:11','2026-12-18 14:07:11'),(19,44,3,'2026-09-24','Struktur Percabangan (If-Else & Switch)','present',NULL,6,'2026-12-18 14:07:11','2026-12-18 14:07:11'),(20,44,4,'2026-10-01','Struktur Perulangan (For, While, Do-While)','present',NULL,6,'2026-12-18 14:07:11','2026-12-18 14:07:11');
/*!40000 ALTER TABLE `attendance` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `class_schedules`
--

DROP TABLE IF EXISTS `class_schedules`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `class_schedules` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `academic_year_id` bigint(20) unsigned NOT NULL,
  `course_id` bigint(20) unsigned NOT NULL,
  `lecturer_id` bigint(20) unsigned NOT NULL,
  `room_id` bigint(20) unsigned NOT NULL,
  `class_name` varchar(20) NOT NULL DEFAULT 'A',
  `day_of_week` enum('Senin','Selasa','Rabu','Kamis','Jumat','Sabtu') NOT NULL,
  `start_time` time NOT NULL,
  `end_time` time NOT NULL,
  `quota` smallint(5) unsigned NOT NULL DEFAULT 40,
  `elearning_open_anytime` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_schedule_course_class_year` (`academic_year_id`,`course_id`,`class_name`),
  KEY `idx_schedules_academic_year` (`academic_year_id`),
  KEY `idx_schedules_course` (`course_id`),
  KEY `idx_schedules_lecturer` (`lecturer_id`),
  KEY `idx_schedules_room` (`room_id`),
  CONSTRAINT `fk_schedules_academic_year` FOREIGN KEY (`academic_year_id`) REFERENCES `academic_years` (`id`) ON UPDATE CASCADE,
  CONSTRAINT `fk_schedules_course` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON UPDATE CASCADE,
  CONSTRAINT `fk_schedules_lecturer` FOREIGN KEY (`lecturer_id`) REFERENCES `lecturers` (`id`) ON UPDATE CASCADE,
  CONSTRAINT `fk_schedules_room` FOREIGN KEY (`room_id`) REFERENCES `rooms` (`id`) ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=45 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `class_schedules`
--

LOCK TABLES `class_schedules` WRITE;
/*!40000 ALTER TABLE `class_schedules` DISABLE KEYS */;
INSERT INTO `class_schedules` VALUES (1,1,1,5,5,'A','Senin','08:00:00','10:30:00',40,1,'2026-12-18 14:07:11'),(2,1,2,1,1,'A','Selasa','08:00:00','10:30:00',40,1,'2026-12-18 14:07:11'),(3,1,3,8,2,'A','Rabu','10:30:00','13:00:00',40,1,'2026-12-18 14:07:11'),(4,1,14,6,3,'A','Kamis','08:00:00','10:30:00',40,1,'2026-12-18 14:07:11'),(5,2,4,5,5,'A','Senin','10:30:00','13:00:00',40,1,'2026-12-18 14:07:11'),(6,2,5,7,6,'A','Selasa','10:30:00','13:00:00',40,1,'2026-12-18 14:07:11'),(7,2,15,6,3,'A','Kamis','10:30:00','13:00:00',40,1,'2026-12-18 14:07:11'),(8,3,6,4,5,'A','Senin','08:00:00','10:30:00',40,1,'2026-12-18 14:07:11'),(9,3,7,8,2,'A','Rabu','08:00:00','10:30:00',40,1,'2026-12-18 14:07:11'),(10,3,1,5,5,'B','Kamis','08:00:00','10:30:00',40,1,'2026-12-18 14:07:11'),(11,3,14,6,3,'A','Jumat','08:00:00','10:30:00',40,1,'2026-12-18 14:07:11'),(12,4,8,4,1,'A','Selasa','08:00:00','10:30:00',40,1,'2026-12-18 14:07:11'),(13,4,9,8,7,'A','Kamis','13:00:00','15:30:00',36,1,'2026-12-18 14:07:11'),(14,4,4,5,5,'B','Senin','13:00:00','15:30:00',40,1,'2026-12-18 14:07:11'),(15,4,5,7,6,'B','Rabu','13:00:00','15:30:00',40,1,'2026-12-18 14:07:11'),(16,5,10,4,1,'A','Senin','08:00:00','10:30:00',40,1,'2026-12-18 14:07:11'),(17,5,11,5,5,'A','Senin','10:45:00','13:15:00',40,1,'2026-12-18 14:07:11'),(18,5,12,8,7,'A','Selasa','08:00:00','10:30:00',36,0,'2026-12-18 14:07:11'),(19,5,13,4,5,'A','Selasa','13:00:00','15:30:00',40,1,'2026-12-18 14:07:11'),(20,5,6,4,5,'A','Rabu','08:00:00','10:30:00',40,1,'2026-12-18 14:07:11'),(21,5,7,8,2,'A','Rabu','10:45:00','13:15:00',40,1,'2026-12-18 14:07:11'),(22,5,1,5,6,'A','Kamis','08:00:00','10:30:00',40,1,'2026-12-18 14:07:11'),(23,5,2,1,1,'A','Kamis','10:45:00','13:15:00',45,1,'2026-12-18 14:07:11'),(24,5,3,8,3,'A','Jumat','08:00:00','10:30:00',40,1,'2026-12-18 14:07:11'),(25,5,16,6,4,'A','Senin','13:00:00','16:20:00',50,1,'2026-12-18 14:07:11'),(26,5,17,2,2,'A','Selasa','10:45:00','13:15:00',45,1,'2026-12-18 14:07:11'),(27,5,18,7,6,'A','Rabu','13:00:00','15:30:00',40,1,'2026-12-18 14:07:11'),(28,5,19,3,6,'A','Kamis','13:00:00','15:30:00',40,1,'2026-12-18 14:07:11'),(29,5,20,8,7,'A','Jumat','13:30:00','16:00:00',36,1,'2026-12-18 14:07:11'),(30,5,21,9,1,'Privat-A','Senin','16:00:00','18:00:00',25,1,'2026-12-18 14:07:11'),(31,5,22,9,2,'Privat-A','Rabu','16:00:00','18:00:00',25,1,'2026-12-18 14:07:11'),(32,5,23,9,3,'Privat-A','Jumat','16:00:00','18:00:00',25,1,'2026-12-18 14:07:11'),(33,5,24,10,1,'Privat-A','Selasa','16:00:00','18:00:00',25,1,'2026-12-18 14:07:11'),(34,5,25,10,2,'Privat-A','Kamis','16:00:00','18:00:00',25,1,'2026-12-18 14:07:11'),(35,5,26,10,4,'Privat-A','Sabtu','09:00:00','11:00:00',25,1,'2026-12-18 14:07:11'),(36,5,27,11,3,'Privat-A','Senin','18:30:00','20:30:00',25,1,'2026-12-18 14:07:11'),(37,5,28,11,3,'Privat-A','Rabu','18:30:00','20:30:00',25,1,'2026-12-18 14:07:11'),(38,5,29,11,4,'Privat-A','Sabtu','13:00:00','15:00:00',25,1,'2026-12-18 14:07:11'),(39,5,30,12,2,'Privat-A','Selasa','18:30:00','20:30:00',25,1,'2026-12-18 14:07:11'),(40,5,31,12,6,'Privat-A','Kamis','18:30:00','20:30:00',25,1,'2026-12-18 14:07:11'),(41,5,32,12,4,'Privat-A','Sabtu','10:00:00','12:00:00',25,1,'2026-12-18 14:07:11'),(42,5,33,13,5,'Privat-A','Senin','16:00:00','18:00:00',25,1,'2026-12-18 14:07:11'),(43,5,34,13,5,'Privat-A','Rabu','16:00:00','18:00:00',25,1,'2026-12-18 14:07:11'),(44,5,35,13,5,'Privat-A','Jumat','16:00:00','18:00:00',25,1,'2026-12-18 14:07:11');
/*!40000 ALTER TABLE `class_schedules` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `courses`
--

DROP TABLE IF EXISTS `courses`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `courses` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `study_program_id` bigint(20) unsigned NOT NULL,
  `code` varchar(25) NOT NULL,
  `name` varchar(150) NOT NULL,
  `credits` tinyint(3) unsigned NOT NULL,
  `semester_recommended` tinyint(3) unsigned NOT NULL DEFAULT 1,
  `course_type` enum('Wajib','Pilihan') NOT NULL DEFAULT 'Wajib',
  `prerequisite_course_id` bigint(20) unsigned DEFAULT NULL,
  `description` text DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_courses_code` (`code`),
  KEY `idx_courses_study_program` (`study_program_id`),
  KEY `idx_courses_prereq` (`prerequisite_course_id`),
  CONSTRAINT `fk_courses_prerequisite` FOREIGN KEY (`prerequisite_course_id`) REFERENCES `courses` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_courses_study_program` FOREIGN KEY (`study_program_id`) REFERENCES `study_programs` (`id`) ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=36 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `courses`
--

LOCK TABLES `courses` WRITE;
/*!40000 ALTER TABLE `courses` DISABLE KEYS */;
INSERT INTO `courses` VALUES (1,1,'IF101','Algoritma dan Pemrograman',3,1,'Wajib',NULL,'Dasar pemrograman terstruktur, logika algoritmik, dan implementasi bahasa pemrograman.',1,'2026-12-18 14:07:11'),(2,1,'IF102','Matematika Diskrit',3,1,'Wajib',NULL,'Logika matematika, himpunan, relasi, graf, dan kombinatorika untuk informatika.',1,'2026-12-18 14:07:11'),(3,1,'IF103','Arsitektur dan Organisasi Komputer',3,1,'Wajib',NULL,'Struktur internal CPU, memori, bus sistem, dan representasi data digital.',1,'2026-12-18 14:07:11'),(4,1,'IF201','Struktur Data',3,2,'Wajib',1,'Array, linked list, stack, queue, tree, graph, serta analisis kompleksitas algoritma.',1,'2026-12-18 14:07:11'),(5,1,'IF202','Basis Data Relasional',3,2,'Wajib',NULL,'Pemodelan ERD, normalisasi, aljabar relasional, dan SQL tingkat lanjut.',1,'2026-12-18 14:07:11'),(6,1,'IF301','Pemrograman Web Lanjut',3,3,'Wajib',1,'Pengembangan aplikasi web modern berbasis MVC, REST API, dan keamanan aplikasi.',1,'2026-12-18 14:07:11'),(7,1,'IF302','Sistem Operasi',3,3,'Wajib',3,'Manajemen proses, konkurensi, penjadwalan CPU, memori virtual, dan sistem berkas.',1,'2026-12-18 14:07:11'),(8,1,'IF401','Rekayasa Perangkat Lunak',3,4,'Wajib',5,'SDLC, UML, SRS, arsitektur perangkat lunak, pengujian black box, dan manajemen proyek.',1,'2026-12-18 14:07:11'),(9,1,'IF402','Jaringan Komputer',3,4,'Wajib',3,'Model OSI/TCP-IP, routing, switching, subnetting, dan layanan jaringan.',1,'2026-12-18 14:07:11'),(10,1,'IF501','Pengembangan Sistem Informasi Enterprise',3,5,'Wajib',8,'Integrasi sistem informasi skala organisasi, ERP, dan arsitektur layanan digital.',1,'2026-12-18 14:07:11'),(11,1,'IF502','Kecerdasan Buatan',3,5,'Wajib',4,'Pencarian heuristik, representasi pengetahuan, machine learning dasar, dan sistem pakar.',1,'2026-12-18 14:07:11'),(12,1,'IF503','Keamanan Informasi dan Siber',3,5,'Pilihan',9,'Kriptografi terapan, keamanan aplikasi web, manajemen risiko, dan audit keamanan.',1,'2026-12-18 14:07:11'),(13,1,'IF504','Cloud Computing & DevOps',3,5,'Pilihan',7,'Virtualisasi, containerization, orkestrasi layanan cloud, dan CI/CD pipeline.',1,'2026-12-18 14:07:11'),(14,2,'SI101','Pengantar Sistem Informasi',3,1,'Wajib',NULL,'Konsep sistem informasi manajemen, proses bisnis digital, dan transformasi organisasi.',1,'2026-12-18 14:07:11'),(15,2,'SI201','Pemodelan Proses Bisnis',3,3,'Wajib',14,'Notasi BPMN, analisis As-Is dan To-Be, serta optimalisasi alur kerja.',1,'2026-12-18 14:07:11'),(16,2,'SI301','Analisis dan Perancangan Sistem Informasi',4,5,'Wajib',15,'Analisis kebutuhan pengguna, UML, desain database, dan perancangan UI/UX.',1,'2026-12-18 14:07:11'),(17,2,'SI302','Manajemen Proyek Sistem Informasi',3,5,'Wajib',15,'Perencanaan proyek TI, estimasi biaya, manajemen risiko, dan pengendalian mutu.',1,'2026-12-18 14:07:11'),(18,2,'SI303','Business Intelligence & Data Warehouse',3,5,'Pilihan',14,'ETL, pemodelan skema bintang, OLAP, dan visualisasi analitik eksekutif.',1,'2026-12-18 14:07:11'),(19,3,'MI201','Pemrograman Web Aplikasi Bisnis',3,3,'Wajib',NULL,'Pembangunan sistem administrasi berbasis PHP dan MySQL untuk kebutuhan bisnis.',1,'2026-12-18 14:07:11'),(20,3,'MI202','Administrasi Jaringan dan Server',3,3,'Wajib',NULL,'Konfigurasi server Linux/Windows, web server, DNS, dan manajemen layanan.',1,'2026-12-18 14:07:11'),(21,4,'AK101','Pengantar Akuntansi & Siklus Laporan Keuangan',3,1,'Wajib',NULL,'Jurnal umum, buku besar, neraca lajur, penyesuaian, hingga penyusunan laporan keuangan berbasis PSAK.',1,'2026-12-18 14:07:11'),(22,4,'AK201','Akuntansi Biaya & Manajerial',3,3,'Wajib',NULL,'Perhitungan harga pokok produksi, job order costing, process costing, dan analisis varians biaya.',1,'2026-12-18 14:07:11'),(23,4,'AK301','Perpajakan Indonesia & Praktikum SPT',3,5,'Wajib',NULL,'Perhitungan PPh Pasal 21/22/23/25, PPN, rekonsiliasi fiskal, dan simulasi pelaporan e-Filing pajak.',1,'2026-12-18 14:07:11'),(24,5,'MN101','Manajemen Pemasaran & Digital Branding',3,1,'Wajib',NULL,'Riset pasar, segmentasi STP, bauran pemasaran 7P, strategi kampanye digital, dan analisis ROI.',1,'2026-12-18 14:07:11'),(25,5,'MN201','Manajemen Keuangan Perusahaan',3,3,'Wajib',NULL,'Analisis rasio keuangan, time value of money, capital budgeting (NPV/IRR), dan struktur modal.',1,'2026-12-18 14:07:11'),(26,5,'MN301','Manajemen Strategis & Studi Kasus Bisnis',3,5,'Wajib',NULL,'Analisis SWOT, Porter Five Forces, Balanced Scorecard, dan perumusan strategi ekspansi bisnis.',1,'2026-12-18 14:07:11'),(27,6,'HK101','Pengantar Ilmu Hukum & Hukum Perdata',3,1,'Wajib',NULL,'Asas hukum, subjek dan objek hukum, hukum perikatan, perjanjian, serta analisis kasus perdata.',1,'2026-12-18 14:07:11'),(28,6,'HK201','Hukum Pidana & Hukum Acara',3,3,'Wajib',NULL,'Unsur tindak pidana, pertanggungjawaban pidana, pembuktian, dan alur persidangan peradilan.',1,'2026-12-18 14:07:11'),(29,6,'HK301','Hukum Bisnis, Kontrak & Legal Drafting',3,5,'Wajib',NULL,'Penyusunan kontrak komersial, hukum perusahaan (UU PT), HaKI, serta mitigasi sengketa bisnis.',1,'2026-12-18 14:07:11'),(30,7,'PS101','Psikologi Umum & Perkembangan Manusia',3,1,'Wajib',NULL,'Dasar proses kognitif, emosi, motivasi, serta tahap perkembangan psikososial sepanjang rentang hidup.',1,'2026-12-18 14:07:11'),(31,7,'PS201','Statistika Psikologi & Pengolahan Data SPSS',3,3,'Wajib',NULL,'Uji normalitas, korelasi, regresi, ANOVA, validitas/reliabilitas instrumen dengan SPSS & JASP.',1,'2026-12-18 14:07:11'),(32,7,'PS301','Psikodiagnostika & Asesmen Klinis',3,5,'Wajib',NULL,'Teknik wawancara klinis, observasi perilaku, dasar tes psikologi, dan penyusunan laporan asesmen.',1,'2026-12-18 14:07:11'),(33,8,'DKV101','Nirmana, Tipografi & Prinsip Desain Visual',3,1,'Wajib',NULL,'Komposisi warna, grid system, hierarki tipografi, dan eksplorasi layout editorial modern.',1,'2026-12-18 14:07:11'),(34,8,'DKV201','Desain UI/UX & Prototyping Figma',3,3,'Wajib',NULL,'User research, wireframe, design system, interactive prototyping Figma, dan usability testing.',1,'2026-12-18 14:07:11'),(35,8,'DKV301','Identitas Merek (Branding) & Motion Graphic',3,5,'Wajib',NULL,'Perancangan brand guideline komprehensif, logo system, serta animasi visual untuk media digital.',1,'2026-12-18 14:07:11');
/*!40000 ALTER TABLE `courses` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `elearning_assignments`
--

DROP TABLE IF EXISTS `elearning_assignments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `elearning_assignments` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `class_schedule_id` bigint(20) unsigned NOT NULL,
  `meeting_number` tinyint(3) unsigned NOT NULL,
  `assignment_type` enum('tugas','formatif') NOT NULL DEFAULT 'tugas',
  `title` varchar(200) NOT NULL,
  `question_text` text NOT NULL,
  `deadline_at` datetime NOT NULL,
  `extended_deadline_at` datetime DEFAULT NULL,
  `max_score` decimal(5,2) NOT NULL DEFAULT 100.00,
  `created_by` bigint(20) unsigned DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_el_assign_sched_meet` (`class_schedule_id`,`meeting_number`),
  KEY `fk_el_assign_creator` (`created_by`),
  CONSTRAINT `fk_el_assign_creator` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_el_assign_schedule` FOREIGN KEY (`class_schedule_id`) REFERENCES `class_schedules` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `elearning_assignments`
--

LOCK TABLES `elearning_assignments` WRITE;
/*!40000 ALTER TABLE `elearning_assignments` DISABLE KEYS */;
INSERT INTO `elearning_assignments` VALUES (1,16,1,'tugas','Tugas Mandiri 1: Analisis Arsitektur Sistem Bisnis Digital','1. Jelaskan 4 lapisan utama dalam Enterprise Architecture (Business, Data, Application, Technology) pada studi kasus platform kursus nonformal Ruang Belajar.\n2. Buat diagram alur integrasi antara portal pendaftaran peserta UP SKILLING dan ruang kelas LMS E-Learning.\n3. Unggah hasil jawaban lengkap dalam format PDF atau Word (.docx).','2026-12-20 23:59:00','2026-12-27 23:59:00',100.00,5,'2026-12-18 14:07:11','2026-12-23 13:12:50'),(2,16,1,'formatif','Tes Formatif 1: Konsep Integrasi ERP & Microservices','Jawablah pertanyaan formatif berikut secara ringkas dan unggah dokumen jawaban (PDF/Word/Excel):\n1. Apa perbedaan utama arsitektur monolitik dengan microservices?\n2. Mengapa validasi prasyarat dan jadwal anti-bentrok penting dalam platform manajemen kursus nonformal?\n3. Berikan contoh indikator keberhasilan implementasi LMS berbasis pertemuan 1-16.','2026-12-25 23:59:00',NULL,100.00,5,'2026-12-18 14:07:11','2026-12-23 13:12:50');
/*!40000 ALTER TABLE `elearning_assignments` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `elearning_discussions`
--

DROP TABLE IF EXISTS `elearning_discussions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `elearning_discussions` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `class_schedule_id` bigint(20) unsigned NOT NULL,
  `meeting_number` tinyint(3) unsigned NOT NULL,
  `student_id` bigint(20) unsigned NOT NULL,
  `response_text` text NOT NULL,
  `score` decimal(5,2) DEFAULT NULL,
  `lecturer_feedback` text DEFAULT NULL,
  `graded_by` bigint(20) unsigned DEFAULT NULL,
  `graded_at` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_el_disc` (`class_schedule_id`,`meeting_number`,`student_id`),
  KEY `fk_el_disc_student` (`student_id`),
  KEY `fk_el_disc_grader` (`graded_by`),
  CONSTRAINT `fk_el_disc_grader` FOREIGN KEY (`graded_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_el_disc_schedule` FOREIGN KEY (`class_schedule_id`) REFERENCES `class_schedules` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_el_disc_student` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `elearning_discussions`
--

LOCK TABLES `elearning_discussions` WRITE;
/*!40000 ALTER TABLE `elearning_discussions` DISABLE KEYS */;
INSERT INTO `elearning_discussions` VALUES (1,16,1,2,'Menurut saya, penerapan arsitektur enterprise terintegrasi sangat membantu menghilangkan silo data antar bagian akademik, keuangan, dan e-learning sehingga keputusan pimpinan lebih cepat dan akurat.',92.00,'Analisis sangat baik dan relevan dengan studi kasus perguruan tinggi. Pertahankan!',5,'2026-12-14 10:15:00','2026-12-18 14:07:11','2026-12-18 14:07:11'),(2,16,1,1,'Integrasi portal peserta dengan ruang kelas LMS E-Learning memungkinkan jadwal live webinar langsung terhubung ke ruang belajar digital, materi pertemuan, diskusi, dan penilaian Tugas Mandiri secara real-time.',NULL,NULL,NULL,NULL,'2026-12-18 14:07:11','2026-12-23 13:12:50');
/*!40000 ALTER TABLE `elearning_discussions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `elearning_materials`
--

DROP TABLE IF EXISTS `elearning_materials`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `elearning_materials` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `class_schedule_id` bigint(20) unsigned NOT NULL,
  `meeting_number` tinyint(3) unsigned NOT NULL,
  `title` varchar(200) NOT NULL,
  `description` text DEFAULT NULL,
  `material_type` enum('file','video') NOT NULL DEFAULT 'file',
  `file_path` varchar(255) DEFAULT NULL,
  `file_name` varchar(255) DEFAULT NULL,
  `file_ext` varchar(20) DEFAULT NULL,
  `file_size` int(10) unsigned DEFAULT NULL,
  `video_url` varchar(500) DEFAULT NULL,
  `uploaded_by` bigint(20) unsigned DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_el_mat_sched_meet` (`class_schedule_id`,`meeting_number`),
  KEY `fk_el_materials_user` (`uploaded_by`),
  CONSTRAINT `fk_el_materials_schedule` FOREIGN KEY (`class_schedule_id`) REFERENCES `class_schedules` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_el_materials_user` FOREIGN KEY (`uploaded_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `elearning_materials`
--

LOCK TABLES `elearning_materials` WRITE;
/*!40000 ALTER TABLE `elearning_materials` DISABLE KEYS */;
INSERT INTO `elearning_materials` VALUES (1,16,1,'Modul 01 - Arsitektur Sistem Informasi Enterprise (PDF)','Slide dan bahan bacaan utama pertemuan 1 mengenai arsitektur enterprise dan TOGAF.','file','uploads/elearning/materials/modul_01_if501_enterprise.pdf','Modul_01_IF501_Arsitektur_Enterprise.pdf','pdf',18420,NULL,5,'2026-12-18 14:07:11'),(2,16,1,'Template Analisis Proses Bisnis & Studi Kasus (Word)','Lembar kerja dokumen Microsoft Word untuk pemetaan proses bisnis enterprise.','file','uploads/elearning/materials/template_studi_kasus_if501.docx','Template_Studi_Kasus_IF501.docx','docx',12640,NULL,5,'2026-12-18 14:07:11'),(3,16,1,'Matriks Perhitungan ROI & Integrasi Data (Excel)','File spreadsheet Excel untuk latihan evaluasi biaya dan manfaat integrasi sistem.','file','uploads/elearning/materials/matriks_roi_if501.xlsx','Matriks_ROI_Enterprise_IF501.xlsx','xlsx',9850,NULL,5,'2026-12-18 14:07:11'),(4,16,1,'Video Pembelajaran: Pengantar Enterprise Information Systems','Penjelasan visual mengenai integrasi ERP, CRM, dan arsitektur microservices.','video',NULL,NULL,NULL,NULL,'https://www.youtube.com/watch?v=dQw4w9WgXcQ',5,'2026-12-18 14:07:11'),(5,17,1,'Handout Pertemuan 1 - Intelligent Agents (PDF)','Materi dasar kecerdasan buatan dan klasifikasi agen cerdas.','file','uploads/elearning/materials/modul_01_if501_enterprise.pdf','Handout_P1_Kecerdasan_Buatan.pdf','pdf',18420,NULL,6,'2026-12-18 14:07:11');
/*!40000 ALTER TABLE `elearning_materials` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `elearning_sessions`
--

DROP TABLE IF EXISTS `elearning_sessions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `elearning_sessions` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `class_schedule_id` bigint(20) unsigned NOT NULL,
  `meeting_number` tinyint(3) unsigned NOT NULL,
  `topic_title` varchar(200) NOT NULL,
  `description` text DEFAULT NULL,
  `live_meeting_url` varchar(500) DEFAULT NULL,
  `recording_url` varchar(500) DEFAULT NULL,
  `updated_by` bigint(20) unsigned DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_el_session` (`class_schedule_id`,`meeting_number`),
  KEY `fk_el_sessions_user` (`updated_by`),
  CONSTRAINT `fk_el_sessions_schedule` FOREIGN KEY (`class_schedule_id`) REFERENCES `class_schedules` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_el_sessions_user` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `elearning_sessions`
--

LOCK TABLES `elearning_sessions` WRITE;
/*!40000 ALTER TABLE `elearning_sessions` DISABLE KEYS */;
INSERT INTO `elearning_sessions` VALUES (1,16,1,'Pengenalan Arsitektur Sistem Informasi Enterprise','Mempelajari konsep dasar arsitektur enterprise, integrasi sistem bisnis, dan peran platform LMS UP SKILLING terpadu dalam transformasi digital.','https://meet.google.com/ruang-belajar-live','https://youtu.be/OZ8dWFmkbdE',5,'2026-12-18 14:07:11','2026-12-23 13:12:50'),(2,16,2,'Pemodelan Proses Bisnis & Integrasi Data','Analisis alur proses bisnis lintas departemen menggunakan BPMN dan pertukaran data terstruktur.',NULL,NULL,5,'2026-12-18 14:07:11','2026-12-18 14:07:11'),(3,17,1,'Konsep Dasar Kecerdasan Buatan & Agen Cerdas','Pengenalan intelligent agent, environment, serta penerapan AI pada sistem informasi modern.','https://meet.google.com/ruang-belajar-live','https://youtu.be/OZ8dWFmkbdE',6,'2026-12-18 14:07:11','2026-12-18 14:07:11'),(4,20,1,'Arsitektur MVC pada PHP Modern','Implementasi pemisahan Model-View-Controller, routing bersih, dan keamanan sesi PHP.','https://meet.google.com/ruang-belajar-live','https://youtu.be/OZ8dWFmkbdE',5,'2026-12-18 14:07:11','2026-12-18 14:07:11'),(5,25,1,'Identifikasi Masalah & Elisitasi Kebutuhan Sistem','Teknik pengumpulan kebutuhan fungsional dan nonfungsional untuk pengembangan sistem informasi.','https://meet.google.com/ruang-belajar-live','https://youtu.be/OZ8dWFmkbdE',7,'2026-12-18 14:07:11','2026-12-18 14:07:11'),(6,30,1,'Persamaan Dasar Akuntansi & Jurnal Umum','Bedah langkah demi langkah transaksi perusahaan jasa & dagang hingga neraca saldo.','https://meet.google.com/ruang-belajar-live','https://youtu.be/OZ8dWFmkbdE',20,'2026-12-18 14:07:11','2026-12-18 14:07:11'),(7,33,1,'Strategi Segmentasi Pasar (STP) & Positioning Brand','Studi kasus praktis penerapan STP pada brand digital Indonesia.','https://meet.google.com/ruang-belajar-live','https://youtu.be/OZ8dWFmkbdE',21,'2026-12-18 14:07:11','2026-12-18 14:07:11'),(8,36,1,'Pengantar Sistem Hukum Indonesia & Asas Perjanjian','Analisis Pasal 1320 KUHPerdata tentang syarat sah perjanjian dan bedah kasus.','https://meet.google.com/ruang-belajar-live','https://youtu.be/OZ8dWFmkbdE',22,'2026-12-18 14:07:11','2026-12-18 14:07:11'),(9,39,1,'Pengantar Psikologi Kognitif & Metode Riset','Memahami dinamika memori, persepsi, dan dasar penyusunan hipotesis riset psikologi.','https://meet.google.com/ruang-belajar-live','https://youtu.be/OZ8dWFmkbdE',23,'2026-12-18 14:07:11','2026-12-18 14:07:11'),(10,42,1,'Grid System, Hierarki Tipografi & Komposisi Visual','Latihan praktis membangun layout poster dan antarmuka digital yang harmonis.','https://meet.google.com/ruang-belajar-live','https://youtu.be/OZ8dWFmkbdE',24,'2026-12-18 14:07:11','2026-12-18 14:07:11');
/*!40000 ALTER TABLE `elearning_sessions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `elearning_submissions`
--

DROP TABLE IF EXISTS `elearning_submissions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `elearning_submissions` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `assignment_id` bigint(20) unsigned NOT NULL,
  `student_id` bigint(20) unsigned NOT NULL,
  `answer_notes` text DEFAULT NULL,
  `file_path` varchar(255) NOT NULL,
  `file_name` varchar(255) NOT NULL,
  `file_ext` varchar(20) NOT NULL,
  `file_size` int(10) unsigned DEFAULT NULL,
  `submitted_at` datetime NOT NULL,
  `is_extended_window` tinyint(1) NOT NULL DEFAULT 0,
  `score` decimal(5,2) DEFAULT NULL,
  `lecturer_feedback` text DEFAULT NULL,
  `graded_by` bigint(20) unsigned DEFAULT NULL,
  `graded_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_el_sub` (`assignment_id`,`student_id`),
  KEY `fk_el_sub_student` (`student_id`),
  KEY `fk_el_sub_grader` (`graded_by`),
  CONSTRAINT `fk_el_sub_assignment` FOREIGN KEY (`assignment_id`) REFERENCES `elearning_assignments` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_el_sub_grader` FOREIGN KEY (`graded_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_el_sub_student` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `elearning_submissions`
--

LOCK TABLES `elearning_submissions` WRITE;
/*!40000 ALTER TABLE `elearning_submissions` DISABLE KEYS */;
INSERT INTO `elearning_submissions` VALUES (1,1,2,'Berikut saya lampirkan laporan analisis 4 lapisan Enterprise Architecture dan diagram integrasi portal peserta dengan LMS Ruang Belajar dalam format PDF.','uploads/elearning/submissions/jawaban_nabila_tugas1_if501.pdf','Jawaban_Tugas1_202401002_Nabila.pdf','pdf',15240,'2026-12-14 14:20:00',0,90.00,'Struktur analisis lengkap, diagram integrasi sangat jelas dan sistematis.',5,'2026-12-14 16:00:00');
/*!40000 ALTER TABLE `elearning_submissions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `event_registrations`
--

DROP TABLE IF EXISTS `event_registrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `event_registrations` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `event_id` int(11) NOT NULL,
  `ticket_code` varchar(40) NOT NULL,
  `full_name` varchar(140) NOT NULL,
  `gmail` varchar(160) NOT NULL,
  `phone` varchar(40) NOT NULL,
  `institution` varchar(160) DEFAULT NULL,
  `participant_role` varchar(80) NOT NULL DEFAULT 'Umum / Pelajar',
  `certificate_status` enum('scheduled','sent') NOT NULL DEFAULT 'scheduled',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `ticket_code` (`ticket_code`),
  KEY `fk_er_event` (`event_id`),
  CONSTRAINT `fk_er_event` FOREIGN KEY (`event_id`) REFERENCES `events` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `event_registrations`
--

LOCK TABLES `event_registrations` WRITE;
/*!40000 ALTER TABLE `event_registrations` DISABLE KEYS */;
/*!40000 ALTER TABLE `event_registrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `events`
--

DROP TABLE IF EXISTS `events`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `events` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `slug` varchar(140) NOT NULL,
  `event_type` enum('seminar','workshop') NOT NULL,
  `title` varchar(200) NOT NULL,
  `subtitle` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `speaker_name` varchar(120) NOT NULL,
  `speaker_role` varchar(160) NOT NULL,
  `speaker_photo` varchar(120) NOT NULL DEFAULT 'tutors/tutor_1.jpg',
  `event_date` date NOT NULL,
  `event_time` varchar(60) NOT NULL,
  `format_label` varchar(80) NOT NULL DEFAULT 'Online Live via Zoom + Praktik',
  `price` int(11) NOT NULL DEFAULT 0,
  `quota` int(11) NOT NULL DEFAULT 100,
  `related_course_code` varchar(16) DEFAULT NULL,
  `tools_needed` varchar(220) DEFAULT NULL,
  `agenda_json` text NOT NULL,
  `benefits_json` text NOT NULL,
  `cover_image` varchar(120) NOT NULL DEFAULT 'majors/ti.jpg',
  `is_featured` tinyint(1) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `events`
--

LOCK TABLES `events` WRITE;
/*!40000 ALTER TABLE `events` DISABLE KEYS */;
INSERT INTO `events` VALUES (1,'workshop-pengenalan-unity-game-dev','workshop','Workshop Dasar Membangun Game 3D dengan Unity','Pelatihan singkat & praktik langsung bikin mini-game 3D pertama dalam 2 jam bersama instruktur game dev!','Ingin tahu bagaimana game 3D dibuat dari nol? Di workshop praktik singkat ini, peserta akan langsung mengenal workspace Unity, menyusun arena 3D, menggerakkan karakter dengan skrip dasar, dan mencoba memainkan game buatan sendiri — gerbang awal yang seru sebelum melanjut ke program penuh Game Development!','Budi Santoso, M.Kom.','Lead IT & Game Development Tutor','tutors/tutor_1.jpg','2026-12-27','14:00 – 16:00 WIB','Online Live + Praktik Langsung (Zoom)',0,80,'IT-02','Laptop/PC, Unity Hub (atau simulasi interaktif layar)','[\"00:00 – 00:25 | Pengenalan Game Engine Unity & Struktur Scene 3D\",\"00:25 – 01:05 | Praktik Langsung: Membuat Terrain, Player & Kontrol Gerakan\",\"01:05 – 01:40 | Menambahkan Rintangan, Poin Skor & Testing Game\",\"01:40 – 02:00 | Demo Peserta, Q&A & Roadmap Program UP SKILLING Game Dev\"]','[\"Praktik langsung membuat mini-game 3D yang bisa langsung dimainkan\",\"E-Sertifikat resmi Workshop dikirim langsung ke alamat Gmail Anda\",\"File aset starter project & panduan instalasi Unity gratis\",\"Voucher diskon khusus untuk lanjut ke kursus penuh UP SKILLING\"]','majors/ti.jpg',1,1,'2026-12-20 02:08:41'),(2,'workshop-kids-coding-scratch-game','workshop','Workshop Coding Anak: Bikin Game Edukasi dengan Scratch','Aktivitas akhir pekan seru untuk anak usia 8–12 tahun membuat game interaktif pertamanya sambil bermain!','Dirancang khusus agar anak-anak mengenal logika pemrograman secara visual, ramah anak, dan menyenangkan. Orang tua dapat mendampingi anak merakit sprite, animasi, suara, dan sistem skor sederhana di Scratch dalam sesi praktik 90 menit.','Nadya Larasati, S.Ds., M.M.','Kids Creative Tech & UI/UX Tutor','tutors/tutor_2.jpg','2026-12-30','10:00 – 11:30 WIB','Online Live Praktik Anak (Zoom)',0,60,'IT-01','Laptop/Tablet & Browser (Scratch Online Gratis)','[\"00:00 – 00:20 | Mengenal Algoritma Seru & Antarmuka Scratch\",\"00:20 – 00:55 | Praktik: Menggerakkan Karakter, Suara & Efek Animasi\",\"00:55 – 01:20 | Membuat Sistem Skor & Tantangan Mini-Game\",\"01:20 – 01:30 | Show & Tell Karya Anak + Pengiriman E-Sertifikat via Gmail\"]','[\"Anak langsung menghasilkan 1 karya mini-game Scratch\",\"E-Sertifikat partisipasi anak dikirim langsung ke Gmail orang tua\",\"Konsultasi singkat minat bakat teknologi anak bersama tutor\"]','majors/dkv.jpg',1,1,'2026-12-20 02:08:41'),(3,'workshop-praktik-coretax-excel-umkm','workshop','Workshop Praktik Pembukuan Excel Otomatis & Pengenalan Coretax','Latihan langsung membuat laporan laba rugi otomatis di Excel + panduan praktis administrasi Coretax 2026.','Pelatihan praktik singkat bagi staf keuangan, pelaku UMKM, pencari kerja, dan fresh graduate untuk merasakan langsung cara menyusun pembukuan rapi dengan rumus Excel otomatis serta mengenal alur pelaporan pajak terbaru di Coretax.','Siti Rahmawati, S.E., M.Ak., CA.','Senior Accounting & Taxation Tutor','tutors/tutor_4.jpg','2027-01-03','19:00 – 21:00 WIB','Online Live + Template Praktik',0,100,'AF-05','Microsoft Excel / Google Sheets','[\"00:00 – 00:30 | Bedah Struktur Template Pembukuan Otomatis Excel\",\"00:30 – 01:15 | Praktik Rumus Jurnal, Buku Besar & Laba Rugi Otomatis\",\"01:15 – 01:45 | Pengenalan Alur Administrasi Pajak & Simulasi Coretax\",\"01:45 – 02:00 | Tanya Jawab Kasus & Informasi Program Accounting Academy\"]','[\"Gratis file template pembukuan Excel siap pakai untuk bisnis\\/kantor\",\"E-Sertifikat resmi Workshop dikirim langsung ke Gmail peserta\",\"Akses rekaman sesi & grup diskusi lanjutan\"]','majors/ak.jpg',0,1,'2026-12-20 02:08:41'),(4,'seminar-tren-generative-ai-karier-2026','seminar','Seminar Nasional: Peluang Karier & Produktivitas Kerja di Era Generative AI','Kupas tuntas skill digital paling dicari industri 2026–2030 dan cara memanfaatkan AI tanpa tergantikan.','Seminar interaktif bersama praktisi industri IT & AI yang membedah peta kebutuhan talenta digital terkini, studi kasus pemanfaatan ChatGPT/Gemini dalam riset & pekerjaan, serta jalur UP SKILLING tercepat bagi pelajar, fresh graduate, dan profesional.','Budi Santoso, M.Kom.','Lead IT & AI Architecture Practitioner','tutors/tutor_1.jpg','2026-12-25','19:00 – 20:45 WIB','Online Live Webinar (Zoom & YouTube)',0,250,'IT-10','Tidak perlu instalasi software (cukup Zoom/Browser)','[\"19:00 – 19:20 | Keynote: Peta Skill Digital & AI Industri Indonesia 2026\",\"19:20 – 20:00 | Demo Live Workflow AI untuk Riset, Data & Coding\",\"20:00 – 20:30 | Sesi Diskusi & Tanya Jawab Terbuka Bersama Narasumber\",\"20:30 – 20:45 | Panduan Klaim E-Sertifikat Gmail & Program UP SKILLING\"]','[\"E-Sertifikat Seminar bernomor unik dikirim langsung ke Gmail Anda\",\"Slide presentasi PDF & E-Book \\\"50 Prompt AI Produktif\\\" gratis\",\"Sesi Q&A langsung bersama praktisi industri IT\"]','majors/si.jpg',1,1,'2026-12-20 02:08:41'),(5,'seminar-strategi-digital-marketing-umkm-naik-kelas','seminar','Seminar Bisnis: Strategi Digital Marketing & Funnel Penjualan untuk UMKM & Karier','Cara membaca tren perilaku konsumen digital, konten viral yang menjual, dan optimasi iklan efisien.','Seminar praktis bagi pemilik UMKM, calon pebisnis, dan profesional marketing yang ingin memahami framework funnel penjualan modern, kombinasi konten organik + iklan Meta/Google Ads, serta pengukuran KPI bisnis secara terukur.','Rendra Pratama, M.B.A.','Business & Digital Marketing Strategist','tutors/tutor_3.jpg','2027-01-01','19:30 – 21:00 WIB','Online Live Webinar (Zoom)',0,200,'BM-07','Zoom / Browser','[\"19:30 – 20:00 | Memahami Customer Persona & Marketing Funnel 2026\",\"20:00 – 20:30 | Studi Kasus Campaign UMKM: Konten, SEO & Meta Ads\",\"20:30 – 21:00 | Bedah Kasus Peserta & Pengiriman E-Sertifikat via Gmail\"]','[\"E-Sertifikat Seminar dikirim otomatis ke Gmail terdaftar\",\"Checklist Audit Akun Bisnis & Template Kalender Konten 30 Hari\",\"Kesempatan konsultasi langsung strategi bisnis saat sesi Q&A\"]','majors/mn.jpg',1,1,'2026-12-20 02:08:41'),(6,'seminar-literasi-keuangan-pajak-modern','seminar','Seminar Keuangan: Melek Finansial, Karier Accounting & Kesiapan Era Coretax','Bekal wajib bagi fresh graduate, karyawan, dan pelaku usaha mengelola arus kas dan kepatuhan pajak modern.','Pahami transformasi administrasi pajak Coretax, peluang karier akuntan & analis keuangan di era digital, serta prinsip dasar perencanaan keuangan pribadi maupun UMKM agar terhindar dari kesalahan pencatatan.','Siti Rahmawati, S.E., M.Ak., CA.','Chartered Accountant & Tax Educator','tutors/tutor_4.jpg','2027-01-05','15:00 – 16:45 WIB','Online Live Webinar (Zoom)',0,200,'AF-10','Zoom / Browser','[\"15:00 – 15:35 | Fondasi Literasi Keuangan Pribadi & Arus Kas Sehat\",\"15:35 – 16:15 | Peluang Karier Finance & Update Kesiapan Pajak Coretax\",\"16:15 – 16:45 | Q&A Interaktif & Distribusi E-Sertifikat Gmail\"]','[\"E-Sertifikat resmi Seminar dikirim langsung ke Gmail peserta\",\"Bonus template Excel Personal Financial Plan 12 Bulan\",\"Akses sesi diskusi dengan praktisi Chartered Accountant\"]','majors/ak.jpg',0,1,'2026-12-20 02:08:41');
/*!40000 ALTER TABLE `events` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `featured_tutors`
--

DROP TABLE IF EXISTS `featured_tutors`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `featured_tutors` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `full_name` varchar(140) NOT NULL,
  `role_title` varchar(140) NOT NULL,
  `academy_code` varchar(10) NOT NULL,
  `photo_path` varchar(120) NOT NULL,
  `skills_json` text NOT NULL,
  `bio_short` varchar(255) NOT NULL,
  `experience_years` tinyint(4) NOT NULL DEFAULT 5,
  `sort_order` int(11) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `featured_tutors`
--

LOCK TABLES `featured_tutors` WRITE;
/*!40000 ALTER TABLE `featured_tutors` DISABLE KEYS */;
INSERT INTO `featured_tutors` VALUES (1,'Budi Santoso, M.Kom.','Lead IT & Kids Coding Tutor','IT','tutors/tutor_1.jpg','[\"Scratch & Roblox\",\"Unity 3D\",\"PHP & Laravel\",\"Python & AI\"]','Praktisi software engineer & instruktur coding anak-dewasa dengan 8+ tahun pengalaman proyek nyata.',8,1),(2,'Nadya Larasati, S.Ds., M.M.','UI/UX & Creative Tech Tutor','IT','tutors/tutor_2.jpg','[\"Figma UI\\/UX\",\"Design System\",\"Canva & CapCut\",\"Kids Scratch\"]','Product designer & kreatif edukator spesialis antarmuka modern, portofolio desain, dan kelas kreatif anak.',6,2),(3,'Rendra Pratama, M.B.A.','Business & Digital Marketing Tutor','BM','tutors/tutor_3.jpg','[\"Project Mgmt\",\"Agile & Scrum\",\"Meta & Google Ads\",\"CRM & UMKM\"]','Konsultan manajemen proyek & strategi pemasaran digital untuk startup, korporasi, dan UMKM berkembang.',9,3),(4,'Siti Rahmawati, S.E., M.Ak., CA.','Accounting, Coretax & Finance Tutor','AF','tutors/tutor_4.jpg','[\"Accurate & Excel\",\"Coretax & SPT\",\"Financial Modeling\",\"Internal Audit\"]','Chartered Accountant berpengalaman membimbing pembukuan bisnis, perpajakan Coretax, dan analisis keuangan.',10,4);
/*!40000 ALTER TABLE `featured_tutors` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `grades`
--

DROP TABLE IF EXISTS `grades`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `grades` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `krs_detail_id` bigint(20) unsigned NOT NULL,
  `assignment_score` decimal(5,2) NOT NULL DEFAULT 0.00,
  `quiz_score` decimal(5,2) NOT NULL DEFAULT 0.00,
  `midterm_score` decimal(5,2) NOT NULL DEFAULT 0.00,
  `final_score` decimal(5,2) NOT NULL DEFAULT 0.00,
  `final_numeric_score` decimal(5,2) NOT NULL DEFAULT 0.00,
  `grade_letter` varchar(3) NOT NULL DEFAULT 'E',
  `grade_point` decimal(3,2) NOT NULL DEFAULT 0.00,
  `is_finalized` tinyint(1) NOT NULL DEFAULT 0,
  `graded_by` bigint(20) unsigned DEFAULT NULL,
  `graded_at` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_grades_krs_detail` (`krs_detail_id`),
  KEY `idx_grades_graded_by` (`graded_by`),
  CONSTRAINT `fk_grades_graded_by` FOREIGN KEY (`graded_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_grades_krs_detail` FOREIGN KEY (`krs_detail_id`) REFERENCES `krs_details` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=26 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `grades`
--

LOCK TABLES `grades` WRITE;
/*!40000 ALTER TABLE `grades` DISABLE KEYS */;
INSERT INTO `grades` VALUES (1,1,90.00,86.00,85.00,88.00,87.20,'A',4.00,1,6,'2025-01-20 10:00:00','2026-12-18 14:07:11','2026-12-18 14:07:11'),(2,2,82.00,80.00,78.00,84.00,81.20,'A-',3.70,1,2,'2025-01-20 10:30:00','2026-12-18 14:07:11','2026-12-18 14:07:11'),(3,3,78.00,76.00,75.00,79.00,77.15,'B+',3.30,1,9,'2025-01-21 09:00:00','2026-12-18 14:07:11','2026-12-18 14:07:11'),(4,4,88.00,85.00,84.00,86.00,85.65,'A',4.00,1,6,'2025-07-01 11:00:00','2026-12-18 14:07:11','2026-12-18 14:07:11'),(5,5,85.00,82.00,80.00,83.00,82.35,'A-',3.70,1,8,'2025-07-01 11:30:00','2026-12-18 14:07:11','2026-12-18 14:07:11'),(6,6,92.00,88.00,90.00,91.00,90.45,'A',4.00,1,5,'2026-01-19 14:00:00','2026-12-18 14:07:11','2026-12-18 14:07:11'),(7,7,80.00,78.00,76.00,82.00,79.20,'B+',3.30,1,9,'2026-01-19 14:30:00','2026-12-18 14:07:11','2026-12-18 14:07:11'),(8,8,86.00,84.00,85.00,88.00,86.10,'A',4.00,1,5,'2026-06-30 15:00:00','2026-12-18 14:07:11','2026-12-18 14:07:11'),(9,9,84.00,80.00,82.00,84.00,82.80,'A-',3.70,1,9,'2026-06-30 15:30:00','2026-12-18 14:07:11','2026-12-18 14:07:11'),(10,10,94.00,90.00,88.00,92.00,90.90,'A',4.00,1,6,'2025-01-20 10:00:00','2026-12-18 14:07:11','2026-12-18 14:07:11'),(11,11,88.00,85.00,84.00,88.00,86.35,'A',4.00,1,2,'2025-01-20 10:30:00','2026-12-18 14:07:11','2026-12-18 14:07:11'),(12,12,85.00,82.00,80.00,82.00,82.00,'A-',3.70,1,9,'2025-01-21 09:00:00','2026-12-18 14:07:11','2026-12-18 14:07:11'),(13,13,90.00,88.00,86.00,90.00,88.50,'A',4.00,1,6,'2025-07-01 11:00:00','2026-12-18 14:07:11','2026-12-18 14:07:11'),(14,14,86.00,84.00,85.00,86.00,85.40,'A',4.00,1,8,'2025-07-01 11:30:00','2026-12-18 14:07:11','2026-12-18 14:07:11'),(15,15,90.00,88.00,88.00,91.00,89.45,'A',4.00,1,5,'2026-01-19 14:00:00','2026-12-18 14:07:11','2026-12-18 14:07:11'),(16,16,86.00,82.00,84.00,85.00,84.45,'A-',3.70,1,9,'2026-01-19 14:30:00','2026-12-18 14:07:11','2026-12-18 14:07:11'),(17,17,92.00,90.00,88.00,90.00,89.80,'A',4.00,1,5,'2026-06-30 15:00:00','2026-12-18 14:07:11','2026-12-18 14:07:11'),(18,18,86.00,84.00,86.00,88.00,86.40,'A',4.00,1,9,'2026-06-30 15:30:00','2026-12-18 14:07:11','2026-12-18 14:07:11'),(19,19,82.00,80.00,78.00,80.00,79.80,'B+',3.30,1,6,'2026-01-19 15:00:00','2026-12-18 14:07:11','2026-12-18 14:07:11'),(20,20,76.00,74.00,72.00,78.00,75.40,'B+',3.30,1,6,'2026-06-30 15:00:00','2026-12-18 14:07:11','2026-12-18 14:07:11'),(21,21,84.00,80.00,82.00,85.00,83.15,'A-',3.70,1,8,'2026-06-30 15:30:00','2026-12-18 14:07:11','2026-12-18 14:07:11'),(22,22,88.00,86.00,85.00,89.00,87.15,'A',4.00,1,7,'2025-01-20 11:00:00','2026-12-18 14:07:11','2026-12-18 14:07:11'),(23,23,85.00,80.00,82.00,86.00,83.70,'A-',3.70,1,7,'2025-07-01 12:00:00','2026-12-18 14:07:11','2026-12-18 14:07:11'),(24,26,90.00,88.00,85.00,0.00,56.70,'C',2.00,0,5,'2026-11-10 10:00:00','2026-12-18 14:07:11','2026-12-18 14:07:11'),(25,33,84.00,80.00,82.00,0.00,53.40,'D',1.00,0,5,'2026-11-10 10:30:00','2026-12-18 14:07:11','2026-12-18 14:07:11');
/*!40000 ALTER TABLE `grades` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `krs`
--

DROP TABLE IF EXISTS `krs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `krs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `student_id` bigint(20) unsigned NOT NULL,
  `academic_year_id` bigint(20) unsigned NOT NULL,
  `total_credits` smallint(5) unsigned NOT NULL DEFAULT 0,
  `status` enum('draft','submitted','approved','rejected','revision') NOT NULL DEFAULT 'draft',
  `submitted_at` datetime DEFAULT NULL,
  `validated_by` bigint(20) unsigned DEFAULT NULL,
  `validated_at` datetime DEFAULT NULL,
  `validation_notes` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_krs_student_year` (`student_id`,`academic_year_id`),
  KEY `idx_krs_academic_year` (`academic_year_id`),
  KEY `idx_krs_status` (`status`),
  KEY `idx_krs_validated_by` (`validated_by`),
  CONSTRAINT `fk_krs_academic_year` FOREIGN KEY (`academic_year_id`) REFERENCES `academic_years` (`id`) ON UPDATE CASCADE,
  CONSTRAINT `fk_krs_student` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_krs_validator` FOREIGN KEY (`validated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=23 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `krs`
--

LOCK TABLES `krs` WRITE;
/*!40000 ALTER TABLE `krs` DISABLE KEYS */;
INSERT INTO `krs` VALUES (1,1,1,9,'approved','2024-08-22 10:15:00',5,'2024-08-23 09:00:00','Pendaftaran kelas batch aktif disetujui oleh Mentor Pembimbing.','2026-12-18 14:07:11','2026-12-23 13:12:50'),(2,1,2,6,'approved','2025-02-01 11:20:00',5,'2025-02-02 14:10:00','Pendaftaran kelas batch aktif disetujui oleh Mentor Pembimbing.','2026-12-18 14:07:11','2026-12-23 13:12:50'),(3,1,3,6,'approved','2025-08-24 09:30:00',5,'2025-08-25 10:00:00','Pendaftaran kelas batch aktif disetujui oleh Mentor Pembimbing.','2026-12-18 14:07:11','2026-12-23 13:12:50'),(4,1,4,6,'approved','2026-02-02 13:45:00',5,'2026-02-03 08:30:00','Memenuhi syarat prasyarat.','2026-12-18 14:07:11','2026-12-18 14:07:11'),(5,2,1,9,'approved','2024-08-22 11:00:00',5,'2024-08-23 09:15:00','Disetujui.','2026-12-18 14:07:11','2026-12-18 14:07:11'),(6,2,2,6,'approved','2025-02-01 14:00:00',5,'2025-02-02 14:20:00','Disetujui.','2026-12-18 14:07:11','2026-12-18 14:07:11'),(7,2,3,6,'approved','2025-08-24 10:15:00',5,'2025-08-25 10:10:00','Disetujui.','2026-12-18 14:07:11','2026-12-18 14:07:11'),(8,2,4,6,'approved','2026-02-02 14:00:00',5,'2026-02-03 08:40:00','Disetujui.','2026-12-18 14:07:11','2026-12-18 14:07:11'),(9,4,3,3,'approved','2025-08-25 09:00:00',6,'2025-08-26 11:00:00','Disetujui.','2026-12-18 14:07:11','2026-12-18 14:07:11'),(10,4,4,6,'approved','2026-02-03 09:00:00',6,'2026-02-04 10:00:00','Disetujui.','2026-12-18 14:07:11','2026-12-18 14:07:11'),(11,6,1,3,'approved','2024-08-24 09:00:00',7,'2024-08-25 10:00:00','Disetujui.','2026-12-18 14:07:11','2026-12-18 14:07:11'),(12,6,2,3,'approved','2025-02-04 09:00:00',7,'2025-02-05 10:00:00','Disetujui.','2026-12-18 14:07:11','2026-12-18 14:07:11'),(13,1,5,6,'draft',NULL,NULL,NULL,NULL,'2026-12-18 14:07:11','2026-12-18 14:07:11'),(14,2,5,12,'approved','2026-08-20 09:15:00',5,'2026-08-21 10:00:00','Pendaftaran kelas batch aktif disetujui oleh Mentor Pembimbing.','2026-12-18 14:07:11','2026-12-23 13:12:50'),(15,3,5,9,'submitted','2026-08-25 14:20:00',NULL,NULL,NULL,'2026-12-18 14:07:11','2026-12-18 14:07:11'),(16,4,5,6,'approved','2026-08-21 10:00:00',6,'2026-08-22 09:30:00','Pendaftaran kelas batch aktif disetujui oleh Mentor Pembimbing.','2026-12-18 14:07:11','2026-12-23 13:12:50'),(17,5,5,6,'submitted','2026-08-26 11:05:00',NULL,NULL,NULL,'2026-12-18 14:07:11','2026-12-18 14:07:11'),(18,6,5,10,'approved','2026-08-21 13:10:00',7,'2026-08-22 14:00:00','Disetujui.','2026-12-18 14:07:11','2026-12-18 14:07:11'),(19,7,5,7,'revision','2026-08-23 16:00:00',7,'2026-08-24 09:45:00','Mohon tambahkan modul pilihan Business Intelligence (SI303).','2026-12-18 14:07:11','2026-12-23 13:12:50'),(20,9,5,6,'approved','2026-08-22 08:30:00',9,'2026-08-22 15:00:00','Pendaftaran kelas batch aktif disetujui oleh Mentor Pembimbing.','2026-12-18 14:07:11','2026-12-23 13:12:50'),(21,10,5,9,'approved','2026-08-24 10:00:00',5,'2026-08-25 08:15:00','Pendaftaran kelas batch aktif disetujui oleh Mentor Pembimbing.','2026-12-18 14:07:11','2026-12-23 13:12:50'),(22,11,5,9,'approved','2026-12-21 18:48:00',NULL,'2026-12-21 18:48:00','Kelas privat otomatis aktif melalui langganan Tier Standard + Live Webinar UP SKILLING (Invoice RB-20261221-D97D8).','2026-12-21 11:48:00','2026-12-23 13:12:50');
/*!40000 ALTER TABLE `krs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `krs_details`
--

DROP TABLE IF EXISTS `krs_details`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `krs_details` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `krs_id` bigint(20) unsigned NOT NULL,
  `class_schedule_id` bigint(20) unsigned NOT NULL,
  `status` enum('active','dropped') NOT NULL DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_krs_detail_unique_class` (`krs_id`,`class_schedule_id`),
  KEY `idx_krs_details_schedule` (`class_schedule_id`),
  CONSTRAINT `fk_krs_details_krs` FOREIGN KEY (`krs_id`) REFERENCES `krs` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_krs_details_schedule` FOREIGN KEY (`class_schedule_id`) REFERENCES `class_schedules` (`id`) ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=53 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `krs_details`
--

LOCK TABLES `krs_details` WRITE;
/*!40000 ALTER TABLE `krs_details` DISABLE KEYS */;
INSERT INTO `krs_details` VALUES (1,1,1,'active','2026-12-18 14:07:11'),(2,1,2,'active','2026-12-18 14:07:11'),(3,1,3,'active','2026-12-18 14:07:11'),(4,2,5,'active','2026-12-18 14:07:11'),(5,2,6,'active','2026-12-18 14:07:11'),(6,3,8,'active','2026-12-18 14:07:11'),(7,3,9,'active','2026-12-18 14:07:11'),(8,4,12,'active','2026-12-18 14:07:11'),(9,4,13,'active','2026-12-18 14:07:11'),(10,5,1,'active','2026-12-18 14:07:11'),(11,5,2,'active','2026-12-18 14:07:11'),(12,5,3,'active','2026-12-18 14:07:11'),(13,6,5,'active','2026-12-18 14:07:11'),(14,6,6,'active','2026-12-18 14:07:11'),(15,7,8,'active','2026-12-18 14:07:11'),(16,7,9,'active','2026-12-18 14:07:11'),(17,8,12,'active','2026-12-18 14:07:11'),(18,8,13,'active','2026-12-18 14:07:11'),(19,9,10,'active','2026-12-18 14:07:11'),(20,10,14,'active','2026-12-18 14:07:11'),(21,10,15,'active','2026-12-18 14:07:11'),(22,11,4,'active','2026-12-18 14:07:11'),(23,12,7,'active','2026-12-18 14:07:11'),(24,13,16,'active','2026-12-18 14:07:11'),(25,13,17,'active','2026-12-18 14:07:11'),(26,14,16,'active','2026-12-18 14:07:11'),(27,14,17,'active','2026-12-18 14:07:11'),(28,14,18,'active','2026-12-18 14:07:11'),(29,14,19,'active','2026-12-18 14:07:11'),(30,15,16,'active','2026-12-18 14:07:11'),(31,15,17,'active','2026-12-18 14:07:11'),(32,15,18,'active','2026-12-18 14:07:11'),(33,16,20,'active','2026-12-18 14:07:11'),(34,16,21,'active','2026-12-18 14:07:11'),(35,17,20,'active','2026-12-18 14:07:11'),(36,17,21,'active','2026-12-18 14:07:11'),(37,18,25,'active','2026-12-18 14:07:11'),(38,18,26,'active','2026-12-18 14:07:11'),(39,18,27,'active','2026-12-18 14:07:11'),(40,19,25,'active','2026-12-18 14:07:11'),(41,19,26,'active','2026-12-18 14:07:11'),(42,20,28,'active','2026-12-18 14:07:11'),(43,20,29,'active','2026-12-18 14:07:11'),(44,21,22,'active','2026-12-18 14:07:11'),(45,21,23,'active','2026-12-18 14:07:11'),(46,21,24,'active','2026-12-18 14:07:11'),(47,22,22,'active','2026-12-21 11:48:00'),(48,22,23,'active','2026-12-21 11:48:00'),(49,22,24,'active','2026-12-21 11:48:00'),(50,13,22,'active','2026-12-23 03:53:21'),(51,13,23,'active','2026-12-23 03:53:21'),(52,13,24,'active','2026-12-23 03:53:21');
/*!40000 ALTER TABLE `krs_details` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `learning_packages`
--

DROP TABLE IF EXISTS `learning_packages`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `learning_packages` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `code` varchar(30) NOT NULL,
  `slug` varchar(60) NOT NULL,
  `name` varchar(150) NOT NULL,
  `tagline` varchar(220) NOT NULL,
  `tier` enum('Starter','Intensif','Privat VIP','Skripsi') NOT NULL DEFAULT 'Intensif',
  `duration_months` tinyint(3) unsigned NOT NULL DEFAULT 1,
  `sessions_per_week` tinyint(3) unsigned NOT NULL DEFAULT 2,
  `price_original` int(10) unsigned NOT NULL,
  `price_discount` int(10) unsigned NOT NULL,
  `badge_text` varchar(60) DEFAULT NULL,
  `features_json` text NOT NULL,
  `is_featured` tinyint(1) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_learning_packages_code` (`code`),
  UNIQUE KEY `uq_learning_packages_slug` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `learning_packages`
--

LOCK TABLES `learning_packages` WRITE;
/*!40000 ALTER TABLE `learning_packages` DISABLE KEYS */;
INSERT INTO `learning_packages` VALUES (1,'PKG-STARTER','starter-semester','Self-Paced Learning','Belajar mandiri fleksibel kapan saja dengan video HD 24/7, modul PDF, Tugas Mandiri & Sertifikat Digital.','Starter',1,2,349000,249000,'Hemat & Fleksibel','[\"Akses Video Pembelajaran HD 24\\/7 (8–12 Jam)\",\"Modul PDF, Template Kerja & Kuis Interaktif\",\"Tugas Mandiri per Pertemuan & Proyek Akhir\",\"Akses Portal Peserta & LMS selama 90–180 Hari\",\"Sertifikat Kompetensi Digital PDF Bernomor Unik\"]',0,1,'2026-12-18 14:07:11'),(2,'PKG-INTENSIF','intensif-ipk','Standard + Live Webinar','Pilihan terfavorit peserta UP SKILLING: seluruh fitur Self-Paced ditambah Live Webinar rutin & review Tugas Mandiri.','Intensif',6,3,1790000,1190000,'Paling Populer','[\"Semua Fasilitas Tier Self-Paced Learning\",\"Sesi Live Webinar Rutin bersama Tutor Praktisi\",\"Rekaman Pelajaran (Session Replay) 24\\/7\",\"Forum Diskusi & Review Tugas Mandiri per Sesi\",\"Sertifikat Kompetensi Digital PDF Terverifikasi\"]',1,1,'2026-12-18 14:07:11'),(3,'PKG-VIP','privat-vip','Mentoring Kelas Kecil','Pendampingan intensif kelas kecil maks. 8 peserta bersama tutor praktisi + bedah Proyek Akhir 1-on-1.','Privat VIP',6,4,2950000,2150000,'Intensif Maks. 8 Peserta','[\"Semua Fasilitas Tier Standard + Live Webinar\",\"Mentoring Kelas Kecil (Maks. 8 Peserta) & Q&A Prioritas\",\"Bedah Proyek Akhir 1-on-1 & Review Portofolio Karier\",\"Konsultasi Skill & Reschedule Sesi Fleksibel\",\"Sertifikat Kompetensi Digital + Tutor Endorsed Badge\"]',0,1,'2026-12-18 14:07:11'),(4,'PKG-PROYEK','bimbingan-skripsi','Bootcamp Proyek Akhir & Portofolio','Program intensif pembangunan Proyek Akhir nyata, review portofolio karier & Sertifikat Kompetensi Digital.','Privat VIP',3,3,2100000,1490000,'Siap Karier','[\"Pendampingan Penuh Pembuatan Proyek Akhir Nyata\",\"Review Portofolio GitHub \\/ Behance \\/ Bisnis 1-on-1\",\"Simulasi Presentasi & Konsultasi Kesiapan Kerja\",\"Akses Penuh LMS, Rekaman Sesi & Modul Praktik\",\"Sertifikat Kompetensi Digital PDF Bernomor Unik\"]',0,1,'2026-12-18 14:07:11');
/*!40000 ALTER TABLE `learning_packages` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `lecturers`
--

DROP TABLE IF EXISTS `lecturers`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `lecturers` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `nidn` varchar(30) NOT NULL,
  `nip` varchar(35) DEFAULT NULL,
  `study_program_id` bigint(20) unsigned NOT NULL,
  `academic_rank` varchar(80) NOT NULL DEFAULT 'Lektor',
  `specialization` varchar(150) DEFAULT NULL,
  `phone` varchar(30) DEFAULT NULL,
  `office_room` varchar(60) DEFAULT NULL,
  `status` enum('aktif','tugas_belajar','nonaktif') NOT NULL DEFAULT 'aktif',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_lecturers_user_id` (`user_id`),
  UNIQUE KEY `uq_lecturers_nidn` (`nidn`),
  KEY `idx_lecturers_study_program` (`study_program_id`),
  CONSTRAINT `fk_lecturers_study_program` FOREIGN KEY (`study_program_id`) REFERENCES `study_programs` (`id`) ON UPDATE CASCADE,
  CONSTRAINT `fk_lecturers_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `lecturers`
--

LOCK TABLES `lecturers` WRITE;
/*!40000 ALTER TABLE `lecturers` DISABLE KEYS */;
INSERT INTO `lecturers` VALUES (1,2,'0514088101','198108142009121002',1,'Head of Academy','Rekayasa Perangkat Lunak & AI','081234560001','Studio Tutor IT-101','aktif','2026-12-18 14:07:11'),(2,3,'0522038402','198403222010122001',2,'Head of Academy','Tata Kelola TI & Enterprise Architecture','081234560002','Studio Tutor IT-102','aktif','2026-12-18 14:07:11'),(3,4,'0509118603','198611092014041001',3,'Lead Tutor','Sistem Informasi Bisnis & Basis Data','081234560003','Studio Tutor IT-103','aktif','2026-12-18 14:07:11'),(4,5,'0518058801','198805182015041002',1,'Lead Tutor','Pemrograman Web & Cloud Computing','081234560004','Studio Tutor IT-201','aktif','2026-12-18 14:07:11'),(5,6,'0503079002','199007032018032001',1,'Tutor Praktisi','Struktur Data, Algoritma & Data Science','081234560005','Studio Tutor IT-202','aktif','2026-12-18 14:07:11'),(6,7,'0527098704','198709272016031001',2,'Lead Tutor','Analisis Perancangan Sistem & UI/UX','081234560006','Studio Tutor IT-203','aktif','2026-12-18 14:07:11'),(7,8,'0511129101','199112112019032002',2,'Tutor Praktisi','Basis Data Terdistribusi & ERP','081234560007','Studio Tutor IT-204','aktif','2026-12-18 14:07:11'),(8,9,'0530018902','198901302017041001',3,'Lead Tutor','Jaringan Komputer & Keamanan Siber','081234560008','Studio Tutor IT-205','aktif','2026-12-18 14:07:11'),(9,20,'0510048801','198804102016012001',4,'Lead Tutor','Akuntansi Keuangan, Perpajakan & Audit PSAK','081234560009','Studio Tutor Bisnis-1','aktif','2026-12-18 14:07:11'),(10,21,'0512068702','198706122015031002',5,'Lead Tutor','Manajemen Strategis, Pemasaran Digital & Keuangan','081234560010','Studio Tutor Bisnis-2','aktif','2026-12-18 14:07:11'),(11,22,'0508098203','198209082012041003',6,'Head of Academy','Hukum Bisnis, Perdata, Pidana & Legal Drafting','081234560011','Studio Tutor Legal-1','aktif','2026-12-18 14:07:11'),(12,23,'0521038904','198903212017022004',7,'Lead Tutor','Statistika Psikologi, Klinis & Psikodiagnostika','081234560012','Studio Tutor HR-1','aktif','2026-12-18 14:07:11'),(13,24,'0515119005','199011152018051005',8,'Tutor Praktisi','UI/UX Design, Branding, Tipografi & Motion Graphic','081234560013','Studio Tutor Kreatif-1','aktif','2026-12-18 14:07:11');
/*!40000 ALTER TABLE `lecturers` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `roles`
--

DROP TABLE IF EXISTS `roles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `roles` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(50) NOT NULL,
  `display_name` varchar(100) NOT NULL,
  `description` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_roles_name` (`name`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `roles`
--

LOCK TABLES `roles` WRITE;
/*!40000 ALTER TABLE `roles` DISABLE KEYS */;
INSERT INTO `roles` VALUES (1,'admin_akademik','Administrator Akademi','Pengelola sistem Akademi Nonformal UP SKILLING dengan hak kelola penuh','2026-12-18 14:07:11'),(2,'kaprodi','Kepala Akademi','Pimpinan jalur akademi UP SKILLING untuk monitoring kurikulum, jadwal, dan sertifikasi','2026-12-18 14:07:11'),(3,'dosen','Tutor / Mentor','Tutor praktisi dan mentor pengajar kelas UP SKILLING serta penilai Tugas Mandiri','2026-12-18 14:07:11'),(4,'mahasiswa','Peserta Kursus','Peserta kursus nonformal UP SKILLING untuk ruang kelas LMS, Tugas Mandiri, dan Sertifikat Digital','2026-12-18 14:07:11');
/*!40000 ALTER TABLE `roles` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `rooms`
--

DROP TABLE IF EXISTS `rooms`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `rooms` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `code` varchar(30) NOT NULL,
  `name` varchar(100) NOT NULL,
  `building` varchar(100) NOT NULL,
  `floor` tinyint(3) unsigned NOT NULL DEFAULT 1,
  `capacity` smallint(5) unsigned NOT NULL DEFAULT 40,
  `room_type` enum('Teori','Laboratorium','Aula','Seminar') NOT NULL DEFAULT 'Teori',
  `facilities` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_rooms_code` (`code`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `rooms`
--

LOCK TABLES `rooms` WRITE;
/*!40000 ALTER TABLE `rooms` DISABLE KEYS */;
INSERT INTO `rooms` VALUES (1,'R.301','Ruang Kelas Virtual Zoom 01','Learning Center Ruang Belajar',3,45,'Teori','Proyektor LCD, AC, Whiteboard, Audio',1,'2026-12-18 14:07:11'),(2,'R.302','Ruang Kelas Virtual Zoom 02','Learning Center Ruang Belajar',3,45,'Teori','Proyektor LCD, AC, Whiteboard',1,'2026-12-18 14:07:11'),(3,'R.303','Studio Live Webinar 03','Learning Center Ruang Belajar',3,40,'Teori','Smart TV 75 Inch, AC, Whiteboard',1,'2026-12-18 14:07:11'),(4,'R.401','Ruang Seminar & Workshop 401','Learning Center Ruang Belajar',4,60,'Seminar','Dual Projector, AC, Sound System',1,'2026-12-18 14:07:11'),(5,'LAB-01','Lab Praktik Coding & Software','Digital Practice Hub',2,40,'Laboratorium','40 PC Core i7, Gigabit LAN, Proyektor',1,'2026-12-18 14:07:11'),(6,'LAB-02','Lab Data, Akuntansi & Bisnis','Digital Practice Hub',2,40,'Laboratorium','40 PC Core i7, Server Lokal, Proyektor',1,'2026-12-18 14:07:11'),(7,'LAB-03','Lab Jaringan, IoT & Cloud','Digital Practice Hub',3,36,'Laboratorium','36 PC, Cisco Rack, MikroTik, Proyektor',1,'2026-12-18 14:07:11'),(8,'AULA-FIK','Main Auditorium Webinar & Workshop','Ruang Belajar Hub Jakarta',2,120,'Aula','LED Wall, Sound System, AC Sentral',1,'2026-12-18 14:07:11');
/*!40000 ALTER TABLE `rooms` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `session_reschedules`
--

DROP TABLE IF EXISTS `session_reschedules`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `session_reschedules` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `student_id` bigint(20) unsigned NOT NULL,
  `class_schedule_id` bigint(20) unsigned NOT NULL,
  `meeting_number` tinyint(3) unsigned NOT NULL DEFAULT 1,
  `original_date` date NOT NULL,
  `requested_date` date NOT NULL,
  `requested_time` varchar(25) NOT NULL,
  `reason` text NOT NULL,
  `status` enum('pending','approved','rejected') NOT NULL DEFAULT 'pending',
  `reviewed_by` bigint(20) unsigned DEFAULT NULL,
  `review_notes` varchar(255) DEFAULT NULL,
  `reviewed_at` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_resch_student` (`student_id`),
  KEY `idx_resch_schedule` (`class_schedule_id`),
  KEY `fk_resch_reviewer` (`reviewed_by`),
  CONSTRAINT `fk_resch_reviewer` FOREIGN KEY (`reviewed_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_resch_schedule` FOREIGN KEY (`class_schedule_id`) REFERENCES `class_schedules` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_resch_student` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `session_reschedules`
--

LOCK TABLES `session_reschedules` WRITE;
/*!40000 ALTER TABLE `session_reschedules` DISABLE KEYS */;
INSERT INTO `session_reschedules` VALUES (1,2,16,5,'2026-12-21','2026-12-23','19:00 WIB','Bentrok dengan jadwal kerja lembur pada hari Senin pagi.','approved',5,'Disetujui, sesi live dipindahkan ke Rabu malam pukul 19:00 WIB.','2026-12-17 15:20:00','2026-12-18 14:07:11'),(2,1,17,5,'2026-12-21','2026-12-24','16:30 WIB','Izin mengikuti kegiatan komunitas teknologi, mohon pindah ke hari Kamis sore.','pending',NULL,NULL,NULL,'2026-12-18 14:07:11');
/*!40000 ALTER TABLE `session_reschedules` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `student_portfolios`
--

DROP TABLE IF EXISTS `student_portfolios`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `student_portfolios` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `student_id` bigint(20) unsigned NOT NULL,
  `course_id` bigint(20) unsigned DEFAULT NULL,
  `title` varchar(180) NOT NULL,
  `category` varchar(80) NOT NULL DEFAULT 'Proyek Akademik',
  `tech_stack` varchar(200) DEFAULT NULL,
  `description` text NOT NULL,
  `project_url` varchar(500) DEFAULT NULL,
  `mentor_endorsed` tinyint(1) NOT NULL DEFAULT 0,
  `endorsed_by` bigint(20) unsigned DEFAULT NULL,
  `mentor_comment` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_port_student` (`student_id`),
  KEY `idx_port_course` (`course_id`),
  KEY `fk_port_endorser` (`endorsed_by`),
  CONSTRAINT `fk_port_course` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_port_endorser` FOREIGN KEY (`endorsed_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_port_student` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `student_portfolios`
--

LOCK TABLES `student_portfolios` WRITE;
/*!40000 ALTER TABLE `student_portfolios` DISABLE KEYS */;
INSERT INTO `student_portfolios` VALUES (1,1,10,'Platform LMS Kursus Nonformal & Sertifikasi Digital PHP MVC','Aplikasi Web','PHP 8.2, MySQL InnoDB, Bootstrap 5, Chart.js, Dompdf','Membangun platform kursus nonformal lengkap dengan 3 tier belajar, ruang kelas interaktif, penilaian Tugas Mandiri per sesi, dan cetak Sertifikat Kompetensi Digital PDF otomatis.','https://github.com/muhammadikhsanhabibie7-spec/Ruang_Belajar',1,5,'Arsitektur MVC rapi, relasi database terstruktur, sangat layak masuk portofolio kerja!','2026-12-18 14:07:11'),(2,2,11,'Analisis Sentimen Ulasan Peserta Kursus Menggunakan Python AI','Kecerdasan Buatan','Python, Scikit-Learn, Pandas, Matplotlib','Model Machine Learning untuk menganalisis kepuasan peserta kursus daring dengan akurasi uji 91,4% pada dataset 2.500 ulasan.','https://github.com/muhammadikhsanhabibie7-spec/Ruang_Belajar/tree/main/docs%20alur%20kerja',1,6,'Evaluasi confusion matrix lengkap dan visualisasi insight sangat tajam.','2026-12-18 14:07:11'),(3,6,16,'Blueprint Analisis Sistem & Prototype UI/UX ERP Retail','Analisis Sistem','Figma, Draw.io UML, BPMN 2.0, MySQL ERD','Dokumen SRS, Use Case, Activity Diagram, Normalisasi ERD 12 tabel, serta prototype interaktif modul inventori dan kasir.','https://www.figma.com/',1,7,'Pemodelan proses bisnis As-Is dan To-Be sangat komprehensif.','2026-12-18 14:07:11'),(4,9,19,'Aplikasi Web Arsip Surat Digital & Disposisi e-Filing v2.0','Aplikasi Web','PHP Native, MySQL, RBAC 4 Role, Audit Trail','Sistem kearsipan elektronik surat masuk/keluar, peminjaman arsip berjenjang, jadwal retensi, dan audit trail permanen.','https://github.com/muhammadikhsanhabibie7-spec',0,NULL,NULL,'2026-12-18 14:07:11');
/*!40000 ALTER TABLE `student_portfolios` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `student_subscriptions`
--

DROP TABLE IF EXISTS `student_subscriptions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `student_subscriptions` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `invoice_code` varchar(40) NOT NULL,
  `student_id` bigint(20) unsigned NOT NULL,
  `user_id` bigint(20) unsigned NOT NULL,
  `package_id` bigint(20) unsigned NOT NULL,
  `study_program_id` bigint(20) unsigned NOT NULL,
  `upskilling_course_id` int(11) DEFAULT NULL,
  `selected_tier` varchar(60) DEFAULT 'Standard + Live Webinar',
  `tier_code` varchar(16) NOT NULL DEFAULT 'T2-STD',
  `order_marker` varchar(80) DEFAULT NULL,
  `campus_origin` varchar(150) DEFAULT NULL,
  `learning_mode` enum('Online Interaktif','Tatap Muka','Hybrid') NOT NULL DEFAULT 'Online Interaktif',
  `payment_method` varchar(60) NOT NULL DEFAULT 'QRIS Instant',
  `amount_paid` int(10) unsigned NOT NULL,
  `total_sessions` smallint(5) unsigned NOT NULL DEFAULT 24,
  `remaining_sessions` smallint(5) unsigned NOT NULL DEFAULT 24,
  `status` enum('active','pending','expired') NOT NULL DEFAULT 'active',
  `started_at` datetime NOT NULL,
  `expires_at` datetime NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_sub_invoice` (`invoice_code`),
  KEY `idx_sub_student` (`student_id`),
  KEY `idx_sub_package` (`package_id`),
  KEY `idx_sub_prodi` (`study_program_id`),
  KEY `fk_sub_user` (`user_id`),
  CONSTRAINT `fk_sub_package` FOREIGN KEY (`package_id`) REFERENCES `learning_packages` (`id`) ON UPDATE CASCADE,
  CONSTRAINT `fk_sub_prodi` FOREIGN KEY (`study_program_id`) REFERENCES `study_programs` (`id`) ON UPDATE CASCADE,
  CONSTRAINT `fk_sub_student` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_sub_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `student_subscriptions`
--

LOCK TABLES `student_subscriptions` WRITE;
/*!40000 ALTER TABLE `student_subscriptions` DISABLE KEYS */;
INSERT INTO `student_subscriptions` VALUES (1,'RB-20260901-0001',1,10,2,1,NULL,'Standard + Live Webinar','T2-STD','[TI | T2-STANDARD #01]','Karyawan Swasta • Jakarta','Hybrid','Transfer Virtual Account BCA',1190000,48,42,'active','2026-09-01 09:00:00','2027-03-01 23:59:59','2026-12-18 14:07:11'),(2,'RB-20260902-0002',2,11,3,1,NULL,'Standard + Live Webinar','T2-STD','[TI | T2-STANDARD #02]','Fresh Graduate • Depok','Online Interaktif','QRIS Instant',2150000,64,56,'active','2026-09-02 10:30:00','2027-03-02 23:59:59','2026-12-18 14:07:11'),(3,'RB-20260905-0003',6,15,2,2,NULL,'Standard + Live Webinar','T2-STD','[SI | T2-STANDARD #01]','Pelaku UMKM Digital • Tangerang','Online Interaktif','E-Wallet GoPay / OVO / DANA',1190000,48,39,'active','2026-09-05 14:15:00','2027-03-05 23:59:59','2026-12-18 14:07:11'),(4,'RB-20260910-0004',9,18,1,3,NULL,'Standard + Live Webinar','T2-STD','[MI | T2-STANDARD #01]','Peserta Umum • Jakarta','Tatap Muka','Transfer Virtual Account Mandiri',249000,8,2,'active','2026-12-01 11:00:00','2027-01-01 23:59:59','2026-12-18 14:07:11'),(5,'RB-20261221-D97D8',11,25,2,1,1,'Standard + Live Webinar','T2-STD','[IT-01 | T2-STANDARD #01]','SMKN 21 JAKARTA','Online Interaktif','QRIS Instant',299000,8,8,'active','2026-12-21 18:48:00','2027-06-21 23:59:59','2026-12-21 11:48:00');
/*!40000 ALTER TABLE `student_subscriptions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `students`
--

DROP TABLE IF EXISTS `students`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `students` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `nim` varchar(30) NOT NULL,
  `study_program_id` bigint(20) unsigned NOT NULL,
  `advisor_lecturer_id` bigint(20) unsigned DEFAULT NULL,
  `entry_year` smallint(5) unsigned NOT NULL,
  `current_semester` tinyint(3) unsigned NOT NULL DEFAULT 1,
  `status` enum('aktif','cuti','lulus','nonaktif') NOT NULL DEFAULT 'aktif',
  `phone` varchar(30) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `gender` enum('L','P') NOT NULL DEFAULT 'L',
  `birth_date` date DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_students_user_id` (`user_id`),
  UNIQUE KEY `uq_students_nim` (`nim`),
  KEY `idx_students_study_program` (`study_program_id`),
  KEY `idx_students_advisor` (`advisor_lecturer_id`),
  CONSTRAINT `fk_students_advisor_lecturer` FOREIGN KEY (`advisor_lecturer_id`) REFERENCES `lecturers` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_students_study_program` FOREIGN KEY (`study_program_id`) REFERENCES `study_programs` (`id`) ON UPDATE CASCADE,
  CONSTRAINT `fk_students_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `students`
--

LOCK TABLES `students` WRITE;
/*!40000 ALTER TABLE `students` DISABLE KEYS */;
INSERT INTO `students` VALUES (1,10,'202401001',1,4,2024,5,'aktif','085611110001','Jl. Kaliurang KM 7, Sleman','L','2005-04-12','2026-12-18 14:07:11'),(2,11,'202401002',1,4,2024,5,'aktif','085611110002','Jl. Gejayan No. 18, Yogyakarta','P','2005-08-21','2026-12-18 14:07:11'),(3,12,'202401003',1,5,2024,5,'aktif','085611110003','Jl. Magelang KM 5, Sleman','L','2005-02-09','2026-12-18 14:07:11'),(4,13,'202501004',1,5,2025,3,'aktif','085611110004','Jl. Parangtritis KM 4, Bantul','P','2006-06-15','2026-12-18 14:07:11'),(5,14,'202501005',1,4,2025,3,'aktif','085611110005','Jl. Solo KM 8, Sleman','L','2006-11-03','2026-12-18 14:07:11'),(6,15,'202402001',2,6,2024,5,'aktif','085611110006','Jl. Kusumanegara No. 32, Yogyakarta','P','2005-07-19','2026-12-18 14:07:11'),(7,16,'202402002',2,6,2024,5,'aktif','085611110007','Jl. Wonosari KM 6, Bantul','L','2005-09-25','2026-12-18 14:07:11'),(8,17,'202502003',2,7,2025,3,'aktif','085611110008','Jl. Palagan No. 14, Sleman','P','2006-03-30','2026-12-18 14:07:11'),(9,18,'202503001',3,8,2025,3,'aktif','085611110009','Jl. Godean KM 5, Sleman','L','2006-01-17','2026-12-18 14:07:11'),(10,19,'202601001',1,4,2026,1,'aktif','085611110010','Jl. Seturan Raya No. 9, Sleman','P','2007-05-11','2026-12-18 14:07:11'),(11,25,'41545',1,1,2026,1,'aktif','02123457','Asal Instansi: SMKN 21 JAKARTA','L',NULL,'2026-12-21 11:48:00');
/*!40000 ALTER TABLE `students` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `study_programs`
--

DROP TABLE IF EXISTS `study_programs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `study_programs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `code` varchar(20) NOT NULL,
  `name` varchar(150) NOT NULL,
  `degree_level` enum('D3','D4','S1','S2') NOT NULL DEFAULT 'S1',
  `faculty` varchar(150) NOT NULL,
  `accreditation` enum('Unggul','Baik Sekali','Baik','A','B','C') NOT NULL DEFAULT 'Baik Sekali',
  `head_lecturer_id` bigint(20) unsigned DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_study_programs_code` (`code`),
  KEY `idx_study_programs_head` (`head_lecturer_id`),
  CONSTRAINT `fk_study_programs_head_lecturer` FOREIGN KEY (`head_lecturer_id`) REFERENCES `lecturers` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `study_programs`
--

LOCK TABLES `study_programs` WRITE;
/*!40000 ALTER TABLE `study_programs` DISABLE KEYS */;
INSERT INTO `study_programs` VALUES (1,'TI','Coding & Software Engineering','S1','IT & Digital Technology Academy','Unggul',1,'2026-12-18 14:07:11'),(2,'SI','Data, Sistem Bisnis & BI','S1','IT & Digital Technology Academy','Baik Sekali',2,'2026-12-18 14:07:11'),(3,'MI','Web Terapan, Jaringan & Cloud','D3','IT & Digital Technology Academy','Baik Sekali',3,'2026-12-18 14:07:11'),(4,'AK','Akuntansi, Keuangan & Pajak','S1','Accounting & Finance Academy','Unggul',9,'2026-12-18 14:07:11'),(5,'MN','Bisnis, Manajemen & Digital Marketing','S1','Business & Management Academy','Unggul',10,'2026-12-18 14:07:11'),(6,'HK','Legalitas Usaha & Kontrak Bisnis','S1','Business & Management Academy','Baik Sekali',11,'2026-12-18 14:07:11'),(7,'PS','People Analytics & HR Development','S1','Business & Management Academy','Baik Sekali',12,'2026-12-18 14:07:11'),(8,'DKV','UI/UX, Desain Grafis & Kreatif','S1','IT & Digital Technology Academy','Unggul',13,'2026-12-18 14:07:11');
/*!40000 ALTER TABLE `study_programs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `trial_bookings`
--

DROP TABLE IF EXISTS `trial_bookings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `trial_bookings` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `booking_code` varchar(40) NOT NULL,
  `full_name` varchar(150) NOT NULL,
  `email` varchar(120) NOT NULL,
  `phone` varchar(30) NOT NULL,
  `campus_origin` varchar(150) NOT NULL,
  `study_program_id` bigint(20) unsigned NOT NULL,
  `difficult_topic` varchar(220) NOT NULL,
  `skill_level` enum('Pemula','Menengah','Lanjutan') NOT NULL DEFAULT 'Pemula',
  `preferred_date` date NOT NULL,
  `preferred_time` varchar(20) NOT NULL,
  `learning_mode` enum('Online Interaktif','Tatap Muka','Hybrid') NOT NULL DEFAULT 'Online Interaktif',
  `status` enum('pending','confirmed','completed','cancelled') NOT NULL DEFAULT 'pending',
  `assigned_mentor_id` bigint(20) unsigned DEFAULT NULL,
  `mentor_notes` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_trial_booking_code` (`booking_code`),
  KEY `idx_trial_prodi` (`study_program_id`),
  KEY `idx_trial_mentor` (`assigned_mentor_id`),
  CONSTRAINT `fk_trial_mentor` FOREIGN KEY (`assigned_mentor_id`) REFERENCES `lecturers` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_trial_prodi` FOREIGN KEY (`study_program_id`) REFERENCES `study_programs` (`id`) ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `trial_bookings`
--

LOCK TABLES `trial_bookings` WRITE;
/*!40000 ALTER TABLE `trial_bookings` DISABLE KEYS */;
INSERT INTO `trial_bookings` VALUES (1,'TR-20261218-0001','Fajar Ramadhan','fajar.ramadhan@gmail.com','081288110001','Karyawan IT • Jakarta',1,'Pemrograman Web PHP MVC & Query JOIN MySQL','Pemula','2026-12-20','19:00 WIB','Online Interaktif','confirmed',4,'Link Zoom trial sudah dikirim via WhatsApp.','2026-12-18 14:07:11'),(2,'TR-20261218-0002','Alya Kusuma Putri','alya.kusuma@gmail.com','081288110002','Staf Keuangan UMKM • Tangerang',4,'Siklus Akuntansi Biaya & Perhitungan PPh 21','Menengah','2026-12-21','16:00 WIB','Online Interaktif','pending',9,NULL,'2026-12-18 14:07:11'),(3,'TR-20261218-0003','Kevin Pratama','kevin.dkv@gmail.com','081288110003','Freelance Designer • Bekasi',8,'Design System & Interactive Prototype di Figma','Menengah','2026-12-22','14:00 WIB','Hybrid','pending',13,NULL,'2026-12-18 14:07:11');
/*!40000 ALTER TABLE `trial_bookings` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `upskilling_academies`
--

DROP TABLE IF EXISTS `upskilling_academies`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `upskilling_academies` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `code` varchar(10) NOT NULL,
  `slug` varchar(80) NOT NULL,
  `name` varchar(140) NOT NULL,
  `short_name` varchar(60) NOT NULL,
  `tagline` varchar(255) NOT NULL,
  `accent_color` varchar(20) NOT NULL DEFAULT '#1d4ed8',
  `gradient_css` varchar(200) NOT NULL,
  `icon_class` varchar(60) NOT NULL DEFAULT 'bi-cpu-fill',
  `cover_image` varchar(100) NOT NULL DEFAULT 'ti.jpg',
  `departments_json` text NOT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `code` (`code`),
  UNIQUE KEY `slug` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `upskilling_academies`
--

LOCK TABLES `upskilling_academies` WRITE;
/*!40000 ALTER TABLE `upskilling_academies` DISABLE KEYS */;
INSERT INTO `upskilling_academies` VALUES (1,'IT','it-digital-technology','IT & Digital Technology Academy','IT Academy','Dari Kids Coding (Scratch, Roblox, Robotika) hingga Fullstack Web, Flutter, AI, Cybersecurity & UI/UX Figma.','#1d4ed8','linear-gradient(135deg, #070e33 0%, #1d4ed8 100%)','bi-cpu-fill','ti.jpg','[\"Kids Coding & Creative Technology\",\"Programming & Software Development\",\"Data Science, AI & Business Intelligence\",\"Networking, Cybersecurity & Cloud\",\"UI\\/UX, Graphic Design & Multimedia\",\"Digital Productivity & IT Professional Skills\"]',1,'2026-12-20 02:08:41'),(2,'BM','business-management','Business & Management Academy','Business Academy','Kuasai Manajemen, Project Management, Agile Scrum, Digital Marketing, UMKM, HR & Business Analytics.','#047857','linear-gradient(135deg, #064e3b 0%, #059669 100%)','bi-briefcase-fill','mn.jpg','[\"Business Management & Administration\",\"Project Management\",\"Digital Business & Entrepreneurship\",\"Digital Marketing & Sales\",\"Human Resources & Professional Development\",\"Business Analytics & Decision Making\"]',2,'2026-12-20 02:08:41'),(3,'AF','accounting-finance','Accounting & Finance Academy','Finance Academy','Praktikum Akuntansi, Accurate, Excel Pembukuan, Perpajakan Coretax, Audit Internal & Financial Modeling.','#b45309','linear-gradient(135deg, #451a03 0%, #d97706 100%)','bi-calculator-fill','ak.jpg','[\"Financial Accounting\",\"Computerized Accounting\",\"Taxation & Tax Administration\",\"Financial Management\",\"Auditing & Internal Control\",\"Banking, Investment & Financial Literacy\"]',3,'2026-12-20 02:08:41');
/*!40000 ALTER TABLE `upskilling_academies` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `upskilling_courses`
--

DROP TABLE IF EXISTS `upskilling_courses`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `upskilling_courses` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `academy_id` int(11) NOT NULL,
  `code` varchar(16) NOT NULL,
  `slug` varchar(140) NOT NULL,
  `department` varchar(120) NOT NULL,
  `title` varchar(180) NOT NULL,
  `target_audience` varchar(220) NOT NULL,
  `age_badge` varchar(60) DEFAULT NULL,
  `is_kids` tinyint(1) NOT NULL DEFAULT 0,
  `level` varchar(80) NOT NULL DEFAULT 'Level 1 – Foundation',
  `level_num` tinyint(4) NOT NULL DEFAULT 1,
  `duration_sessions` tinyint(4) NOT NULL DEFAULT 8,
  `total_hours` varchar(30) NOT NULL DEFAULT '23–36 jam',
  `access_days` varchar(30) NOT NULL DEFAULT '90–180 hari',
  `prerequisites` varchar(220) NOT NULL DEFAULT 'Terbuka untuk pemula, mampu mengoperasikan komputer dasar.',
  `tools` varchar(220) NOT NULL DEFAULT '-',
  `competency_target` text NOT NULL,
  `syllabus_json` longtext NOT NULL,
  `final_project` text NOT NULL,
  `price_self_paced` int(11) NOT NULL DEFAULT 249000,
  `price_standard` int(11) NOT NULL DEFAULT 499000,
  `price_mentoring` int(11) NOT NULL DEFAULT 899000,
  `launch_phase` tinyint(4) NOT NULL DEFAULT 1,
  `cover_image` varchar(100) NOT NULL DEFAULT 'ti.jpg',
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `code` (`code`),
  UNIQUE KEY `slug` (`slug`),
  KEY `fk_uc_academy` (`academy_id`),
  CONSTRAINT `fk_uc_academy` FOREIGN KEY (`academy_id`) REFERENCES `upskilling_academies` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=41 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `upskilling_courses`
--

LOCK TABLES `upskilling_courses` WRITE;
/*!40000 ALTER TABLE `upskilling_courses` DISABLE KEYS */;
INSERT INTO `upskilling_courses` VALUES (1,1,'IT-01','it-01-coding-for-kids-with-scratch','Kids Coding & Creative Technology','Coding for Kids with Scratch','Anak usia 8–12 tahun','Usia 8–12 Thn',1,'Level 1 – Foundation',1,8,'16 jam','90–180 hari','Mampu menggunakan komputer dasar.','Scratch','Anak mampu memahami logika algoritma, menggunakan blok pemrograman, membuat animasi, dan menghasilkan game sederhana.','[\"Pengenalan komputer, algoritma, computational thinking dan Scratch.\",\"Mengenal sprite, backdrop, motion dan event.\",\"Menggunakan sequence dan control.\",\"Variabel, operator, dan kondisi IF.\",\"Membuat animasi interaktif dan suara.\",\"Membuat game sederhana dengan skor dan level.\",\"Pengembangan game dan debugging.\",\"Presentasi dan evaluasi proyek akhir.\"]','Membuat game edukasi sederhana (menangkap objek, kuis matematika, atau permainan mengenal huruf).',149000,299000,499000,1,'ti.jpg',1,'2026-12-20 02:08:41'),(2,1,'IT-02','it-02-junior-game-developer-with-roblox-studio','Kids Coding & Creative Technology','Junior Game Developer with Roblox Studio','Anak & Remaja usia 11–16 tahun','Usia 11–16 Thn',1,'Foundation–Intermediate',2,8,'18–24 jam','90–180 hari','Mampu mengoperasikan komputer/laptop dasar.','Roblox Studio, Lua/Luau','Membuat lingkungan game 3D, objek interaktif, mekanisme permainan, dan memahami logika scripting dasar Lua/Luau.','[\"Pengenalan game development dan Roblox Studio.\",\"Membuat map, terrain, dan objek 3D.\",\"Properties, object dan workspace.\",\"Dasar scripting Lua\\/Luau.\",\"Event, kondisi, dan interaksi pemain.\",\"Membuat sistem skor dan tantangan.\",\"Testing, debugging, dan penyempurnaan game.\",\"Presentasi dan demo game.\"]','Game obby atau adventure 3D sederhana dengan sistem skor dan tantangan.',199000,399000,599000,2,'dkv.jpg',1,'2026-12-20 02:08:41'),(3,1,'IT-03','it-03-python-programming-for-teens','Kids Coding & Creative Technology','Python Programming for Teens','Remaja usia 13–17 tahun','Usia 13–17 Thn',1,'Level 1 – Foundation',1,8,'20–26 jam','90–180 hari','Dasar komputer & logika matematika SMP/SMA.','Python, Google Colab / Thonny','Memahami sintaks Python, variabel, kondisi, perulangan, fungsi, dan pengolahan data sederhana.','[\"Pengenalan Python dan lingkungan pemrograman.\",\"Variabel, tipe data, dan operator.\",\"Input, output, dan percabangan.\",\"Perulangan for dan while.\",\"List, dictionary, dan string.\",\"Function dan modular programming.\",\"Pengolahan data dan debugging.\",\"Presentasi proyek akhir.\"]','Aplikasi kuis interaktif, kalkulator, atau aplikasi pencatatan nilai sederhana.',249000,449000,699000,1,'ti.jpg',1,'2026-12-20 02:08:41'),(4,1,'IT-04','it-04-robotics-iot-for-kids','Kids Coding & Creative Technology','Robotics & IoT for Kids','Anak & Remaja usia 10–16 tahun','Usia 10–16 Thn',1,'Level 1 – Foundation',1,8,'18–24 jam','90–180 hari','Mampu menggunakan komputer dasar (kit hardware opsional/simulator).','micro:bit, Arduino, Tinkercad','Memahami komponen elektronika dasar, sensor input/output, dan merakit prototipe sistem otomatis IoT sederhana.','[\"Pengenalan robotika dan IoT.\",\"Komponen elektronik dasar.\",\"Pengenalan micro:bit\\/Arduino.\",\"Input, output, dan sensor.\",\"LED, buzzer, dan kontrol sederhana.\",\"Membuat sistem otomatis.\",\"Integrasi sensor dan pengujian.\",\"Demo proyek akhir.\"]','Smart lamp, alarm pintu otomatis, atau sistem monitoring suhu sederhana.',349000,599000,899000,3,'mi.jpg',1,'2026-12-20 02:08:41'),(5,1,'IT-05','it-05-web-programming-with-html-css-javascript','Programming & Software Development','Web Programming with HTML, CSS & JavaScript','Pelajar SMK, Pencari Kerja & Umum',NULL,0,'Level 1 – Foundation',1,8,'23–30 jam','90–180 hari','Dasar komputer, belum perlu pengalaman coding.','VS Code, HTML5, CSS3, JavaScript, Bootstrap 5','Membuat website responsif dengan struktur HTML semantik, layout modern CSS Flexbox/Grid, dan interaksi JavaScript.','[\"Konsep website, HTML dan struktur dokumen.\",\"HTML semantic, form, tabel dan multimedia.\",\"CSS, selector, box model dan layout.\",\"Flexbox, Grid dan responsive design.\",\"JavaScript, variabel, operator dan DOM.\",\"Event, validasi form dan interaksi.\",\"Bootstrap 5 dan integrasi komponen.\",\"Deployment website dan presentasi.\"]','Website profil perusahaan atau landing page produk yang responsif.',399000,649000,899000,2,'ti.jpg',1,'2026-12-20 02:08:41'),(6,1,'IT-06','it-06-php-mysql-web-application-development','Programming & Software Development','PHP & MySQL Web Application Development','Pencari Kerja, Fresh Graduate & Calon Web Developer',NULL,0,'Level 2 – Intermediate',2,10,'28–36 jam','90–180 hari','Memahami dasar HTML & CSS.','PHP 8, MySQL, Bootstrap 5, XAMPP, VS Code','Membangun aplikasi web dinamis lengkap dengan autentikasi pengguna, relasi database MySQL, keamanan prepared statement, dan dashboard admin.','[\"Arsitektur web dan dasar PHP.\",\"Variabel, array, fungsi dan pemrosesan form.\",\"Database MySQL dan SQL.\",\"Koneksi PHP dengan MySQL dan CRUD.\",\"Session, login dan manajemen pengguna.\",\"Relasi tabel dan JOIN.\",\"Validasi input, keamanan dan prepared statement.\",\"Bootstrap dan dashboard administrasi.\",\"Pengembangan aplikasi terintegrasi.\",\"Testing, deployment dan presentasi.\"]','Aplikasi manajemen data peserta kursus dengan login admin, CRUD, pencarian, dan laporan.',599000,899000,1299000,1,'ti.jpg',1,'2026-12-20 02:08:41'),(7,1,'IT-07','it-07-full-stack-web-developer-with-laravel','Programming & Software Development','Full Stack Web Developer with Laravel','Pemula, Junior Developer & Profesional IT',NULL,0,'Intermediate–Professional',3,12,'32–36 jam','90–180 hari','Memahami dasar PHP, SQL, dan HTML/CSS.','PHP, Laravel, MySQL, Git, Bootstrap','Merancang dan men-deploy aplikasi web fullstack skala produksi berbasis MVC Laravel, Eloquent ORM, REST API, dan middleware keamanan.','[\"Arsitektur MVC dan Laravel.\",\"Routing, controller dan request.\",\"Blade template dan layout.\",\"Database migration dan seeder.\",\"Eloquent ORM dan relasi.\",\"Authentication dan authorization.\",\"Form validation dan file upload.\",\"REST API dan JSON.\",\"Integrasi frontend dan backend.\",\"Security, middleware dan testing.\",\"Deployment aplikasi.\",\"Presentasi proyek akhir.\"]','Aplikasi sistem informasi akademik mini atau platform LMS mini berbasis Laravel.',999000,1699000,2499000,2,'ti.jpg',1,'2026-12-20 02:08:41'),(8,1,'IT-08','it-08-mobile-application-development-with-flutter','Programming & Software Development','Mobile Application Development with Flutter','Pencari Kerja, Fresh Graduate & Calon Mobile Dev',NULL,0,'Level 2 – Intermediate',2,10,'28–34 jam','90–180 hari','Memahami dasar logika pemrograman OOP.','Dart, Flutter, Android Studio, Firebase','Membangun aplikasi mobile lintas platform dengan Flutter, integrasi REST API, autentikasi Firebase, dan penyimpanan lokal.','[\"Pengenalan Flutter dan Dart.\",\"Widget, layout dan struktur aplikasi.\",\"Navigasi halaman.\",\"State management dasar.\",\"Form dan validasi.\",\"Integrasi REST API.\",\"Firebase dan autentikasi.\",\"Local storage dan database.\",\"Testing dan build aplikasi.\",\"Demo dan evaluasi aplikasi.\"]','Aplikasi absensi atau pencatatan aktivitas produktivitas berbasis Android.',899000,1399000,1999000,2,'si.jpg',1,'2026-12-20 02:08:41'),(9,1,'IT-09','it-09-data-analytics-with-excel-power-bi','Data Science, AI & Business Intelligence','Data Analytics with Excel & Power BI','Fresh Graduate, Staf Administrasi, Supervisor & Manajer',NULL,0,'Foundation–Intermediate',2,8,'23–30 jam','90–180 hari','Dasar penggunaan Microsoft Excel.','Microsoft Excel, Power Query, Power BI','Membersihkan data, menyusun data model dengan Power Query/DAX, dan merancang dashboard KPI interaktif di Power BI.','[\"Pengenalan data analytics dan data literacy.\",\"Excel formulas, functions dan data cleaning.\",\"Pivot Table dan Pivot Chart.\",\"Data modeling dan Power Query.\",\"Visualisasi data dan dashboard Power BI.\",\"DAX dan calculated measures dasar.\",\"Analisis KPI dan interpretasi data.\",\"Presentasi dashboard.\"]','Dashboard interaktif penjualan, keuangan, atau kinerja karyawan.',399000,699000,999000,1,'si.jpg',1,'2026-12-20 02:08:41'),(10,1,'IT-10','it-10-generative-ai-prompt-engineering','Data Science, AI & Business Intelligence','Generative AI & Prompt Engineering','Peserta Umum, Karyawan, Pendidik & Pengusaha',NULL,0,'Level 1 – Foundation',1,8,'23–28 jam','90–180 hari','Terbuka untuk semua latar belakang (non-IT & IT).','ChatGPT, Gemini, AI Productivity Tools','Menguasai teknik prompt engineering untuk riset, penulisan profesional, analisis data, coding, serta penerapan etika & verifikasi AI.','[\"Konsep AI, machine learning dan generative AI.\",\"Prompt engineering fundamentals.\",\"AI untuk riset dan pencarian informasi.\",\"AI untuk penulisan dokumen dan presentasi.\",\"AI untuk analisis data.\",\"AI untuk coding dan produktivitas.\",\"Etika, privasi, bias dan verifikasi hasil AI.\",\"Pembuatan solusi berbasis AI.\"]','Paket workflow AI praktis untuk pekerjaan, bisnis, atau pendidikan.',299000,549000,799000,1,'ti.jpg',1,'2026-12-20 02:08:41'),(11,1,'IT-11','it-11-python-for-data-science','Data Science, AI & Business Intelligence','Python for Data Science','Pemula Data, Analis Data & Calon Data Scientist',NULL,0,'Level 2 – Intermediate',2,10,'28–36 jam','90–180 hari','Memahami dasar Python atau logika pemrograman.','Python, Jupyter Notebook, NumPy, Pandas, Matplotlib','Melakukan manipulasi dataset, data cleaning, Exploratory Data Analysis (EDA), visualisasi statistik, hingga pengantar machine learning.','[\"Python dan Jupyter Notebook.\",\"Data structures dan function.\",\"NumPy.\",\"Pandas dan data manipulation.\",\"Data cleaning.\",\"Exploratory Data Analysis.\",\"Data visualization.\",\"Statistical analysis dasar.\",\"Machine learning pengantar.\",\"Presentasi analisis data.\"]','Analisis mendalam dataset penjualan, pendidikan, atau perilaku pelanggan.',799000,1299000,1799000,3,'si.jpg',1,'2026-12-20 02:08:41'),(12,1,'IT-12','it-12-mikrotik-network-administration','Networking, Cybersecurity & Cloud','MikroTik Network Administration','Pelajar TKJ/SMK, Pemula IT & Staf IT Support',NULL,0,'Foundation–Intermediate',2,8,'24–32 jam','90–180 hari','Dasar komputer & pengenalan internet.','MikroTik RouterOS, WinBox, GNS3 / CHR','Mengonfigurasi router MikroTik, subnetting TCP/IP, DHCP/DNS/NAT, firewall, manajemen bandwidth, serta troubleshooting jaringan.','[\"Konsep jaringan dan TCP\\/IP.\",\"IP addressing dan subnetting.\",\"Konfigurasi dasar MikroTik.\",\"DHCP, DNS dan NAT.\",\"Routing dan firewall dasar.\",\"Wireless dan bandwidth management.\",\"Monitoring dan troubleshooting.\",\"Simulasi jaringan dan evaluasi.\"]','Rancangan & simulasi jaringan laboratorium komputer atau kantor kecil.',499000,849000,1199000,3,'mi.jpg',1,'2026-12-20 02:08:41'),(13,1,'IT-13','it-13-cybersecurity-fundamentals','Networking, Cybersecurity & Cloud','Cybersecurity Fundamentals','Pemula IT, Admin Jaringan & Profesional Teknis',NULL,0,'Level 1 – Foundation',1,8,'24–32 jam','90–180 hari','Dasar jaringan komputer & sistem operasi.','VirtualBox, Linux, Wireshark, Lab Simulasi Legal','Memahami konsep keamanan informasi, kerentanan OWASP Top 10, analisis log, dan langkah respons insiden secara aman di lab legal.','[\"Dasar cybersecurity dan keamanan informasi.\",\"Ancaman, vulnerability dan risk.\",\"Network security fundamentals.\",\"Sistem operasi dan keamanan akun.\",\"Web security dan OWASP Top 10.\",\"Security monitoring dan log analysis.\",\"Incident response dan backup.\",\"Simulasi keamanan di lingkungan lab.\"]','Security assessment sederhana terhadap laboratorium simulasi legal.',499000,899000,1299000,3,'mi.jpg',1,'2026-12-20 02:08:41'),(14,1,'IT-14','it-14-ui-ux-design-with-figma','UI/UX, Graphic Design & Multimedia','UI/UX Design with Figma','Peserta Umum, Desainer Pemula & Calon Product Designer',NULL,0,'Foundation–Intermediate',2,8,'24–32 jam','90–180 hari','Terbuka untuk pemula, memiliki akun Figma gratis.','Figma','Menerapkan design thinking, riset pengguna, wireframe, design system, hingga merancang prototipe interaktif siap uji di Figma.','[\"Pengantar UI\\/UX dan design thinking.\",\"User research dan persona.\",\"User journey dan information architecture.\",\"Wireframe dan low-fidelity prototype.\",\"Design system dan typography.\",\"High-fidelity interface design.\",\"Interactive prototype dan usability testing.\",\"Presentasi hasil desain.\"]','Desain prototipe interaktif aplikasi mobile atau website lengkap dengan design system.',399000,699000,999000,2,'dkv.jpg',1,'2026-12-20 02:08:41'),(15,1,'IT-15','it-15-digital-content-creation','UI/UX, Graphic Design & Multimedia','Digital Content Creation','Pelajar, Peserta Umum, UMKM & Kreator Konten',NULL,0,'Level 1 – Foundation',1,8,'23–28 jam','90–180 hari','Smartphone / laptop dengan Canva & CapCut.','Canva, CapCut','Menyusun strategi konten, desain visual branding di Canva, copywriting, teknik video pendek, dan editing profesional dengan CapCut.','[\"Strategi konten digital.\",\"Desain visual dan branding.\",\"Canva untuk desain media sosial.\",\"Copywriting dan storytelling.\",\"Teknik pengambilan video.\",\"Editing dengan CapCut.\",\"Kalender konten dan distribusi.\",\"Presentasi portofolio konten.\"]','Paket 10 desain media sosial profesional dan 3 video pendek siap tayang.',249000,449000,699000,2,'dkv.jpg',1,'2026-12-20 02:08:41'),(16,1,'IT-16','it-16-microsoft-office-google-workspace','Digital Productivity & IT Professional Skills','Microsoft Office & Google Workspace','Pelajar, Fresh Graduate, Karyawan & Staf Administrasi',NULL,0,'Level 1 – Foundation',1,8,'23–28 jam','90–180 hari','Terbuka untuk pemula.','Word, Excel, PowerPoint, Google Docs, Sheets, Slides','Menguasai penyusunan dokumen profesional, formula & Pivot Table Excel, presentasi eksekutif, serta kolaborasi cloud Google Workspace.','[\"Pengenalan produktivitas digital dan manajemen file.\",\"Microsoft Word untuk dokumen profesional.\",\"Microsoft Excel: formula dan fungsi.\",\"Excel: Pivot Table dan grafik.\",\"PowerPoint untuk presentasi.\",\"Google Workspace dan kolaborasi.\",\"Cloud storage dan manajemen dokumen.\",\"Praktik integrasi aplikasi perkantoran.\"]','Paket administrasi kantor: surat resmi, spreadsheet laporan, presentasi, dan folder kolaborasi.',199000,349000,499000,2,'si.jpg',1,'2026-12-20 02:08:41'),(17,2,'BM-01','bm-01-fundamental-management','Business Management & Administration','Fundamental Management','Pencari Kerja, Fresh Graduate, Staf Admin & Calon Supervisor',NULL,0,'Level 1 – Foundation',1,8,'23–30 jam','90–180 hari','Terbuka untuk umum.','Template KPI, Studi Kasus Organisasi','Memahami fungsi manajemen (POAC) dan mampu menerapkan perencanaan, pengorganisasian, kepemimpinan, serta pengukuran KPI organisasi.','[\"Konsep dasar manajemen dan organisasi.\",\"Planning: visi, misi, tujuan dan sasaran.\",\"Organizing: struktur dan pembagian pekerjaan.\",\"Actuating: kepemimpinan dan motivasi.\",\"Controlling: pengawasan dan evaluasi.\",\"Pengambilan keputusan dan problem solving.\",\"KPI dan pengukuran kinerja.\",\"Studi kasus pengelolaan organisasi.\"]','Rancangan manajemen operasional sebuah unit usaha atau departemen perusahaan.',299000,499000,699000,2,'mn.jpg',1,'2026-12-20 02:08:41'),(18,2,'BM-02','bm-02-professional-office-administration','Business Management & Administration','Professional Office Administration','Staf Administrasi, Sekretaris, Fresh Graduate & Fresh Graduate',NULL,0,'Foundation–Intermediate',2,8,'23–28 jam','90–180 hari','Mampu mengoperasikan aplikasi perkantoran dasar.','MS Word, Excel, Google Drive, Template SOP','Mengelola tata kelola kantor, korespondensi bisnis, pengarsipan digital, notulensi rapat, administrasi keuangan, dan SOP perkantoran.','[\"Konsep administrasi dan tata kelola kantor.\",\"Surat-menyurat dan dokumen bisnis.\",\"Pengarsipan digital dan manajemen dokumen.\",\"Administrasi rapat dan notulensi.\",\"Administrasi keuangan dan perjalanan dinas.\",\"Pengelolaan data dan laporan kantor.\",\"SOP dan workflow administrasi.\",\"Simulasi pengelolaan administrasi kantor.\"]','Sistem administrasi kantor sederhana lengkap dengan SOP, surat, arsip, notulensi, dan laporan.',249000,399000,599000,2,'mn.jpg',1,'2026-12-20 02:08:41'),(19,2,'BM-03','bm-03-professional-project-management','Project Management','Professional Project Management','Fresh Graduate, Staf Proyek, Supervisor & Profesional',NULL,0,'Foundation–Intermediate',2,8,'24–32 jam','90–180 hari','Terbuka untuk semua bidang pekerjaan.','Trello, Microsoft Project, Jira / Asana','Menyusun Project Charter, WBS, jadwal Gantt Chart, estimasi biaya & sumber daya, mitigasi risiko, hingga monitoring proyek.','[\"Konsep proyek dan project management.\",\"Project charter dan stakeholder analysis.\",\"Work Breakdown Structure (WBS).\",\"Project scheduling dan Gantt Chart.\",\"Project cost dan resource management.\",\"Project risk dan quality management.\",\"Monitoring, evaluation dan project closure.\",\"Presentasi rencana proyek.\"]','Dokumen Project Management Plan lengkap untuk proyek aplikasi, event, atau kegiatan bisnis.',499000,749000,999000,1,'mn.jpg',1,'2026-12-20 02:08:41'),(20,2,'BM-04','bm-04-agile-scrum-project-management','Project Management','Agile & Scrum Project Management','Tim Produk, Staf IT, Supervisor & Calon Scrum Master',NULL,0,'Level 2 – Intermediate',2,8,'24–32 jam','90–180 hari','Disarankan memahami dasar manajemen proyek.','Jira, Trello, Miro','Menerapkan kerangka kerja Scrum, menyusun product backlog & user stories, menjalankan sprint planning, review, dan manajemen board di Jira.','[\"Agile mindset dan Agile Manifesto.\",\"Scrum framework dan roles.\",\"Product backlog dan user stories.\",\"Sprint planning.\",\"Daily Scrum dan sprint execution.\",\"Sprint review dan retrospective.\",\"Jira untuk manajemen pekerjaan.\",\"Simulasi proyek Agile.\"]','Simulasi pengembangan produk digital menyeluruh menggunakan kerangka Scrum di Jira.',499000,799000,1099000,3,'si.jpg',1,'2026-12-20 02:08:41'),(21,2,'BM-05','bm-05-digital-entrepreneurship-startup-business','Digital Business & Entrepreneurship','Digital Entrepreneurship & Startup Business','Fresh Graduate, Calon Pengusaha, UMKM & Umum',NULL,0,'Foundation–Intermediate',2,8,'23–30 jam','90–180 hari','Terbuka untuk pemula yang ingin membangun usaha.','Business Model Canvas, Pitch Deck, Excel Keuangan','Mengidentifikasi peluang bisnis, menyusun Business Model Canvas, merancang produk, rencana pemasaran digital, dan pitching startup.','[\"Mindset entrepreneur dan peluang usaha.\",\"Analisis pasar dan pelanggan.\",\"Business Model Canvas.\",\"Value proposition dan product development.\",\"Digital business dan e-commerce.\",\"Business plan dan strategi pemasaran.\",\"Perencanaan keuangan dan analisis kelayakan.\",\"Pitching dan presentasi bisnis.\"]','Business Model Canvas, rencana bisnis, dan pitch deck startup atau UMKM.',399000,649000,899000,2,'mn.jpg',1,'2026-12-20 02:08:41'),(22,2,'BM-06','bm-06-e-commerce-marketplace-management','Digital Business & Entrepreneurship','E-Commerce & Marketplace Management','UMKM, Entrepreneur, Fresh Graduate & Pengelola Toko Online',NULL,0,'Foundation–Intermediate',2,8,'23–28 jam','90–180 hari','Terbuka untuk pemula.','Marketplace Seller Center, Spreadsheet Katalog','Mengelola operasional toko online dari katalog digital, strategi harga & promosi, manajemen pesanan, customer experience, hingga analitik penjualan.','[\"Konsep e-commerce dan model bisnis digital.\",\"Persiapan toko online dan marketplace.\",\"Pengelolaan produk dan katalog digital.\",\"Harga, promosi dan strategi penjualan.\",\"Pengelolaan pesanan dan persediaan.\",\"Customer service dan customer experience.\",\"Analisis penjualan dan performa toko.\",\"Simulasi operasional toko online.\"]','Rancangan toko online lengkap dengan katalog, strategi promosi, dan simulasi laporan penjualan.',299000,549000,799000,2,'mn.jpg',1,'2026-12-20 02:08:41'),(23,2,'BM-07','bm-07-digital-marketing-specialist','Digital Marketing & Sales','Digital Marketing Specialist','Fresh Graduate, UMKM, Karyawan & Profesional Marketing',NULL,0,'Foundation–Intermediate',2,10,'28–36 jam','90–180 hari','Terbuka untuk pemula.','Meta Business Suite, Google Analytics, Canva, Google Ads','Merancang marketing funnel, konten & copywriting, SEO dasar, kampanye berbayar Google & Meta Ads, serta membaca konversi analitik.','[\"Digital marketing fundamentals.\",\"Customer persona dan marketing funnel.\",\"Content marketing dan content planning.\",\"Social media marketing.\",\"Copywriting dan storytelling.\",\"SEO fundamentals.\",\"Google Ads dan paid advertising.\",\"Meta Ads dan campaign management.\",\"Analytics, conversion dan KPI.\",\"Presentasi digital marketing campaign.\"]','Rencana & simulasi kampanye pemasaran digital 30 hari untuk produk atau jasa.',499000,899000,1299000,1,'dkv.jpg',1,'2026-12-20 02:08:41'),(24,2,'BM-08','bm-08-sales-customer-relationship-management','Digital Marketing & Sales','Sales & Customer Relationship Management','Tim Sales, Account Executive, UMKM & Fresh Graduate',NULL,0,'Foundation–Intermediate',2,8,'23–28 jam','90–180 hari','Terbuka untuk umum.','CRM Spreadsheet, HubSpot CRM','Mengelola prospek, sales funnel & pipeline, teknik negosiasi & closing, penanganan komplain, serta retensi pelanggan berbasis CRM.','[\"Konsep sales dan customer relationship.\",\"Prospecting dan lead generation.\",\"Sales funnel dan pipeline.\",\"Teknik komunikasi dan negosiasi.\",\"Handling objection dan closing.\",\"Customer service dan complaint handling.\",\"CRM dan customer retention.\",\"Simulasi penjualan dan evaluasi.\"]','Sales pipeline, database pelanggan CRM, dan skrip strategi follow-up pelanggan.',299000,499000,699000,2,'mn.jpg',1,'2026-12-20 02:08:41'),(25,2,'BM-09','bm-09-human-resource-management','Human Resources & Professional Development','Human Resource Management','HR Staff, Supervisor, Fresh Graduate & Pemilik Usaha',NULL,0,'Foundation–Intermediate',2,8,'23–30 jam','90–180 hari','Terbuka untuk pemula & praktisi HR.','Template Job Desc, Matrix KPI, TNA Form','Menyusun job analysis & rekrutmen, program onboarding & TNA, sistem penilaian kinerja KPI, serta administrasi kompensasi SDM.','[\"Konsep dan fungsi HR Management.\",\"Job analysis dan job description.\",\"Recruitment dan selection.\",\"Onboarding dan employee development.\",\"Training Need Analysis dan pelatihan.\",\"Performance appraisal dan KPI.\",\"Compensation, benefit dan administrasi SDM.\",\"HR planning dan studi kasus.\"]','Dokumen perencanaan SDM, job description, KPI, dan program pelatihan karyawan.',399000,649000,899000,2,'ps.jpg',1,'2026-12-20 02:08:41'),(26,2,'BM-10','bm-10-leadership-supervisory-skills','Human Resources & Professional Development','Leadership & Supervisory Skills','Calon Supervisor, Kepala Bagian, Team Leader & Manajer Baru',NULL,0,'Foundation–Intermediate',2,8,'23–30 jam','90–180 hari','Terbuka untuk karyawan, peserta umum & pemimpin tim.','Leadership Framework, Coaching Canvas','Mengembangkan gaya kepemimpinan efektif, delegasi, resolusi konflik, coaching, serta pengambilan keputusan untuk mencapai KPI tim.','[\"Leadership fundamentals.\",\"Gaya kepemimpinan dan komunikasi.\",\"Team building dan delegasi.\",\"Motivasi dan engagement karyawan.\",\"Conflict management.\",\"Problem solving dan decision making.\",\"Coaching dan feedback.\",\"Simulasi kepemimpinan.\"]','Rencana pengembangan tim 90 hari beserta target KPI unit kerja.',399000,649000,899000,2,'ps.jpg',1,'2026-12-20 02:08:41'),(27,2,'BM-11','bm-11-business-analytics-for-managers','Business Analytics & Decision Making','Business Analytics for Managers','Supervisor, Manajer, Analis Bisnis & Pemilik Usaha',NULL,0,'Level 2 – Intermediate',2,8,'24–32 jam','90–180 hari','Memahami dasar Microsoft Excel.','Excel, Power BI, Google Sheets','Mengolah data penjualan & operasional menjadi dashboard manajemen Power BI guna mendukung pengambilan keputusan strategis.','[\"Konsep business analytics.\",\"Data bisnis dan KPI.\",\"Pengumpulan dan pembersihan data.\",\"Analisis penjualan dan pelanggan.\",\"Analisis operasional.\",\"Dashboard bisnis dengan Power BI.\",\"Interpretasi data dan pengambilan keputusan.\",\"Presentasi rekomendasi bisnis.\"]','Dashboard manajemen terintegrasi yang memuat penjualan, pelanggan, biaya, dan KPI.',499000,799000,1099000,3,'si.jpg',1,'2026-12-20 02:08:41'),(28,2,'BM-12','bm-12-business-process-management-sop','Business Analytics & Decision Making','Business Process Management & SOP','Staf Operasional, Business Analyst, Supervisor & UMKM',NULL,0,'Level 2 – Intermediate',2,8,'24–30 jam','90–180 hari','Terbuka untuk staf bisnis, IT, dan manajemen.','Draw.io, Bizagi Modeler (BPMN)','Memetakan proses bisnis dengan Flowchart & BPMN, mengidentifikasi bottleneck (As-Is), merancang proses baru (To-Be), dan menyusun SOP.','[\"Dasar business process management.\",\"Identifikasi proses bisnis.\",\"Flowchart dan BPMN.\",\"Analisis proses berjalan (As-Is).\",\"Identifikasi bottleneck.\",\"Perancangan proses baru (To-Be).\",\"Penyusunan SOP dan KPI.\",\"Presentasi perbaikan proses.\"]','Dokumentasi pemodelan proses bisnis BPMN dan SOP lengkap untuk satu unit kerja.',399000,649000,899000,3,'si.jpg',1,'2026-12-20 02:08:41'),(29,3,'AF-01','af-01-basic-accounting-financial-statements','Financial Accounting','Basic Accounting & Financial Statements','Fresh Graduate, Pelajar SMK, Staf Keuangan & UMKM',NULL,0,'Level 1 – Foundation',1,8,'23–30 jam','90–180 hari','Terbuka untuk pemula tanpa latar belakang akuntansi.','Kertas Kerja Akuntansi, Excel','Mampu mencatat transaksi, membuat jurnal umum & penyesuaian, buku besar, neraca saldo, hingga menyusun laporan keuangan lengkap.','[\"Konsep dasar akuntansi dan persamaan akuntansi.\",\"Akun, debit, kredit dan jurnal umum.\",\"Buku besar dan posting transaksi.\",\"Neraca saldo dan jurnal penyesuaian.\",\"Laporan laba rugi.\",\"Laporan perubahan modal dan neraca.\",\"Laporan arus kas dan penutupan buku.\",\"Praktik siklus akuntansi.\"]','Menyusun satu siklus akuntansi perusahaan jasa dari bukti transaksi hingga laporan keuangan.',299000,499000,699000,2,'ak.jpg',1,'2026-12-20 02:08:41'),(30,3,'AF-02','af-02-financial-accounting-for-business','Financial Accounting','Financial Accounting for Business','Staf Accounting, Calon Akuntan & Staf Keuangan',NULL,0,'Level 2 – Intermediate',2,10,'28–36 jam','90–180 hari','Memahami dasar siklus akuntansi.','Excel Akuntansi, Standar PSAK','Mengelola pencatatan kas/bank, piutang, persediaan & HPP, aset tetap & penyusutan, kewajiban, ekuitas, hingga analisis rasio keuangan.','[\"Review siklus akuntansi.\",\"Akuntansi kas dan bank.\",\"Piutang dan penyisihan kerugian.\",\"Persediaan dan harga pokok penjualan.\",\"Aset tetap dan penyusutan.\",\"Utang dan kewajiban.\",\"Ekuitas dan transaksi modal.\",\"Penyusunan laporan keuangan.\",\"Analisis rasio keuangan.\",\"Studi kasus laporan perusahaan.\"]','Menyusun dan menganalisis laporan keuangan lengkap perusahaan dagang.',499000,749000,999000,2,'ak.jpg',1,'2026-12-20 02:08:41'),(31,3,'AF-03','af-03-computerized-accounting-with-accurate','Computerized Accounting','Computerized Accounting with Accurate','Fresh Graduate, Staf Accounting, UMKM & Pengusaha',NULL,0,'Foundation–Intermediate',2,8,'24–32 jam','90–180 hari','Memahami dasar pembukuan akuntansi.','Accurate Online / Desktop','Mengoperasikan software akuntansi Accurate mulai dari setup database, akun & saldo awal, transaksi jual-beli, aset tetap, hingga rekonsiliasi laporan.','[\"Pengenalan komputerisasi akuntansi.\",\"Setup database perusahaan.\",\"Pengaturan akun dan saldo awal.\",\"Pencatatan transaksi pembelian dan penjualan.\",\"Kas, bank dan pembayaran.\",\"Persediaan dan aset tetap.\",\"Laporan keuangan dan rekonsiliasi.\",\"Simulasi operasional perusahaan.\"]','Database perusahaan dagang lengkap di Accurate dengan transaksi & laporan keuangan.',499000,799000,1099000,2,'ak.jpg',1,'2026-12-20 02:08:41'),(32,3,'AF-04','af-04-accounting-with-excel-google-sheets','Computerized Accounting','Accounting with Excel & Google Sheets','Staf Admin Keuangan, Fresh Graduate & Pelaku UMKM',NULL,0,'Foundation–Intermediate',2,8,'23–30 jam','90–180 hari','Dasar penggunaan Excel/Google Sheets.','Microsoft Excel, Google Sheets','Merancang sistem pembukuan otomatis di Excel/Sheets mulai dari jurnal umum, buku besar otomatis, neraca saldo, laporan laba rugi, hingga dashboard.','[\"Dasar pembukuan dan spreadsheet.\",\"Formula akuntansi.\",\"Jurnal umum dan buku besar otomatis.\",\"Neraca saldo otomatis.\",\"Laporan laba rugi.\",\"Neraca dan arus kas.\",\"Pivot Table dan dashboard keuangan.\",\"Otomatisasi laporan keuangan.\"]','Template aplikasi pembukuan dan laporan keuangan otomatis untuk UMKM.',249000,429000,599000,1,'ak.jpg',1,'2026-12-20 02:08:41'),(33,3,'AF-05','af-05-praktik-perpajakan-indonesia-coretax','Taxation & Tax Administration','Praktik Perpajakan Indonesia & Coretax','Staf Pajak, Accounting, Fresh Graduate & Pengusaha',NULL,0,'Foundation–Intermediate',2,8,'24–32 jam','90–180 hari','Terbuka untuk pemula & praktisi keuangan.','Simulasi Coretax, Kalkulator PPh/PPN Excel','Menguasai penghitungan PPh 21, PPh 23, PPN & faktur pajak, rekonsiliasi fiskal, serta praktik administrasi pelaporan SPT melalui Coretax.','[\"Dasar perpajakan dan administrasi pajak Indonesia.\",\"NPWP, administrasi wajib pajak dan kewajiban perpajakan.\",\"PPh 21 dan simulasi penghitungan.\",\"PPh 23 dan pemotongan\\/pemungutan.\",\"PPN dan administrasi faktur pajak.\",\"Pajak badan dan rekonsiliasi fiskal.\",\"Praktik administrasi dan simulasi Coretax.\",\"Simulasi pelaporan SPT sesuai kasus.\"]','Simulasi administrasi perpajakan dan pelaporan SPT perusahaan berbasis data kasus.',399000,699000,999000,1,'hk.jpg',1,'2026-12-20 02:08:41'),(34,3,'AF-06','af-06-tax-accounting-tax-planning','Taxation & Tax Administration','Tax Accounting & Tax Planning','Staf Pajak, Staf Accounting & Pemilik Perusahaan',NULL,0,'Level 2 – Intermediate',2,8,'24–32 jam','90–180 hari','Memahami dasar akuntansi & perpajakan.','Excel Rekonsiliasi Fiskal, Regulasi Pajak','Menyusun rekonsiliasi laba komersial dan fiskal (koreksi positif/negatif), menghitung PPh Badan, serta menyusun tax planning yang patuh aturan.','[\"Konsep akuntansi dan perpajakan.\",\"Perbedaan laba komersial dan fiskal.\",\"Koreksi fiskal positif dan negatif.\",\"Perhitungan penghasilan kena pajak.\",\"Penghitungan PPh badan.\",\"Tax planning yang sesuai ketentuan.\",\"Dokumentasi dan rekonsiliasi pajak.\",\"Studi kasus perpajakan perusahaan.\"]','Kertas kerja rekonsiliasi fiskal dan simulasi kewajiban pajak perusahaan.',499000,849000,1199000,3,'hk.jpg',1,'2026-12-20 02:08:41'),(35,3,'AF-07','af-07-financial-management-for-umkm','Financial Management','Financial Management for UMKM','Pengusaha, UMKM, Entrepreneur & Pengelola Usaha',NULL,0,'Level 1 – Foundation',1,8,'23–28 jam','90–180 hari','Terbuka untuk semua pemilik & calon pemilik usaha.','Template Cashflow & HPP Excel','Memisahkan keuangan pribadi & usaha, menghitung HPP dan harga jual tepat, mengatur arus kas, budgeting modal, serta analisis kelayakan UMKM.','[\"Dasar pengelolaan keuangan usaha.\",\"Pemisahan keuangan pribadi dan usaha.\",\"Pencatatan pemasukan dan pengeluaran.\",\"Pengelolaan kas dan arus kas.\",\"Perhitungan HPP dan harga jual.\",\"Budgeting dan perencanaan modal.\",\"Analisis laba dan kelayakan usaha.\",\"Penyusunan laporan keuangan UMKM.\"]','Sistem pengelolaan arus kas, kalkulasi HPP, dan laporan keuangan praktis untuk usaha kecil.',249000,429000,599000,2,'ak.jpg',1,'2026-12-20 02:08:41'),(36,3,'AF-08','af-08-corporate-financial-analysis','Financial Management','Corporate Financial Analysis','Staf Keuangan, Analis Bisnis, Manajer & Fresh Graduate',NULL,0,'Level 2 – Intermediate',2,8,'24–32 jam','90–180 hari','Memahami dasar laporan keuangan.','Microsoft Excel, Annual Report Studi Kasus','Menganalisis kesehatan keuangan perusahaan melalui laporan laba rugi, neraca, arus kas, rasio likuiditas/solvabilitas/profitabilitas, dan forecasting.','[\"Pengantar analisis keuangan.\",\"Analisis laporan laba rugi.\",\"Analisis neraca.\",\"Analisis arus kas.\",\"Analisis rasio likuiditas dan solvabilitas.\",\"Analisis profitabilitas dan aktivitas.\",\"Financial forecasting dan budgeting.\",\"Presentasi analisis perusahaan.\"]','Laporan analisis kesehatan keuangan komprehensif berdasarkan studi kasus perusahaan.',499000,749000,999000,3,'ak.jpg',1,'2026-12-20 02:08:41'),(37,3,'AF-09','af-09-internal-auditing-internal-control','Auditing & Internal Control','Internal Auditing & Internal Control','Staf Audit, Accounting, Supervisor & Fresh Graduate',NULL,0,'Level 2 – Intermediate',2,8,'24–32 jam','90–180 hari','Memahami dasar akuntansi & proses bisnis.','Audit Program Checklist, Kertas Kerja Audit','Merancang audit program berbasis risiko, menguji pengendalian internal, mengumpulkan bukti audit, serta menyusun temuan dan rekomendasi laporan audit.','[\"Pengantar audit internal.\",\"Konsep internal control dan governance.\",\"Identifikasi risiko operasional.\",\"Penyusunan audit program.\",\"Teknik pengumpulan bukti audit.\",\"Pengujian pengendalian internal.\",\"Temuan, rekomendasi dan laporan audit.\",\"Simulasi audit internal.\"]','Audit checklist dan laporan hasil pemeriksaan internal berdasarkan studi kasus.',499000,749000,999000,3,'hk.jpg',1,'2026-12-20 02:08:41'),(38,3,'AF-10','af-10-personal-financial-planning-financial-literacy','Banking, Investment & Financial Literacy','Personal Financial Planning & Financial Literacy','Masyarakat Umum, Fresh Graduate & Karyawan',NULL,0,'Level 1 – Foundation',1,8,'23–26 jam','90–180 hari','Terbuka untuk semua kalangan.','Personal Budget Tracker, Simulasi Investasi','Mengatur anggaran pribadi, membangun dana darurat, mengelola utang sehat, memahami produk perbankan/investasi, dan menyusun rencana keuangan 12 bulan.','[\"Dasar literasi dan perencanaan keuangan.\",\"Mengatur pendapatan dan pengeluaran.\",\"Anggaran rumah tangga dan dana darurat.\",\"Pengelolaan utang.\",\"Pengenalan produk keuangan dan perbankan.\",\"Pengenalan investasi dan risiko.\",\"Perencanaan tujuan keuangan jangka panjang.\",\"Penyusunan rencana keuangan pribadi.\"]','Personal Financial Plan 12 bulan lengkap dengan alokasi dana darurat & investasi.',149000,279000,399000,2,'ak.jpg',1,'2026-12-20 02:08:41'),(39,3,'AF-11','af-11-banking-operations-credit-analysis','Banking, Investment & Financial Literacy','Banking Operations & Credit Analysis','Fresh Graduate, Staf Administrasi Bank, Calon Analis Kredit & Umum',NULL,0,'Foundation–Intermediate',2,8,'24–30 jam','90–180 hari','Terbuka untuk pemula & praktisi bisnis/keuangan.','Form Analisis 5C, Rasio Kelayakan Kredit','Memahami operasional simpanan & pembiayaan bank, menganalisis karakter/kapasitas dan laporan keuangan debitur, serta mitigasi risiko kredit.','[\"Dasar perbankan dan lembaga keuangan.\",\"Produk simpanan dan layanan perbankan.\",\"Kredit dan pembiayaan.\",\"Analisis karakter dan kapasitas debitur.\",\"Analisis laporan keuangan calon debitur.\",\"Analisis risiko kredit dan mitigasi.\",\"Administrasi dan dokumentasi kredit.\",\"Simulasi analisis pengajuan kredit.\"]','Laporan analisis kelayakan kredit komprehensif berdasarkan data debitur simulasi.',399000,649000,899000,3,'mn.jpg',1,'2026-12-20 02:08:41'),(40,3,'AF-12','af-12-financial-modeling-with-excel','Banking, Investment & Financial Literacy','Financial Modeling with Excel','Staf Keuangan, Analis Bisnis, Fresh Graduate & Profesional',NULL,0,'Intermediate–Professional',3,10,'30–36 jam','90–180 hari','Menguasai Excel & memahami laporan keuangan.','Microsoft Excel (3-Statement & Scenario Modeling)','Membangun model proyeksi keuangan 3 tahun terintegrasi (Laba Rugi, Neraca, Arus Kas), analisis sensitivitas, skenario, hingga valuasi dasar.','[\"Dasar financial modeling.\",\"Struktur model keuangan dan asumsi.\",\"Revenue forecasting.\",\"Cost dan expense forecasting.\",\"Proyeksi laba rugi.\",\"Proyeksi neraca dan arus kas.\",\"Cash flow dan working capital.\",\"Sensitivity dan scenario analysis.\",\"Valuasi dasar dan analisis kelayakan.\",\"Presentasi model keuangan.\"]','Model proyeksi keuangan 3 tahun perusahaan lengkap dengan analisis skenario & valuasi.',699000,1099000,1499000,3,'ak.jpg',1,'2026-12-20 02:08:41');
/*!40000 ALTER TABLE `upskilling_courses` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `users` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `role_id` bigint(20) unsigned NOT NULL,
  `username` varchar(60) NOT NULL,
  `email` varchar(120) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `full_name` varchar(150) NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `last_login_at` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_users_username` (`username`),
  UNIQUE KEY `uq_users_email` (`email`),
  KEY `idx_users_role_id` (`role_id`),
  CONSTRAINT `fk_users_role` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=26 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,1,'admin','admin@ruangbelajar.id','$2y$10$uuIqwxz8EC64Fq.0.Y4g0uYBRSDExwH1yaWQZRIfz0tZ.C6dFVT2C','Dra. Ratna Dewi, M.Si.',1,'2026-12-24 13:33:30','2026-12-18 14:07:11','2026-12-24 06:33:30'),(2,2,'kaprodi_ti','kepala.it@ruangbelajar.id','$2y$10$uuIqwxz8EC64Fq.0.Y4g0uYBRSDExwH1yaWQZRIfz0tZ.C6dFVT2C','Dr. Hendra Wijaya, M.Kom.',1,'2026-12-24 13:33:15','2026-12-18 14:07:11','2026-12-24 06:33:15'),(3,2,'kaprodi_si','kepala.data@ruangbelajar.id','$2y$10$uuIqwxz8EC64Fq.0.Y4g0uYBRSDExwH1yaWQZRIfz0tZ.C6dFVT2C','Dr. Siti Rahmawati, M.T.',1,NULL,'2026-12-18 14:07:11','2026-12-23 13:12:50'),(4,2,'kaprodi_mi','kepala.web@ruangbelajar.id','$2y$10$uuIqwxz8EC64Fq.0.Y4g0uYBRSDExwH1yaWQZRIfz0tZ.C6dFVT2C','Agus Prasetyo, M.Kom.',1,NULL,'2026-12-18 14:07:11','2026-12-23 13:12:50'),(5,3,'dosen1','budi.santoso@ruangbelajar.id','$2y$10$uuIqwxz8EC64Fq.0.Y4g0uYBRSDExwH1yaWQZRIfz0tZ.C6dFVT2C','Budi Santoso, S.Kom., M.Kom.',1,'2026-12-24 13:33:16','2026-12-18 14:07:11','2026-12-24 06:33:16'),(6,3,'dosen2','rina.kusuma@ruangbelajar.id','$2y$10$uuIqwxz8EC64Fq.0.Y4g0uYBRSDExwH1yaWQZRIfz0tZ.C6dFVT2C','Rina Kusuma, S.Kom., M.Cs.',1,NULL,'2026-12-18 14:07:11','2026-12-23 13:12:50'),(7,3,'dosen3','fajar.nugroho@ruangbelajar.id','$2y$10$uuIqwxz8EC64Fq.0.Y4g0uYBRSDExwH1yaWQZRIfz0tZ.C6dFVT2C','Fajar Nugroho, S.T., M.T.',1,NULL,'2026-12-18 14:07:11','2026-12-23 13:12:50'),(8,3,'dosen4','dewi.lestari@ruangbelajar.id','$2y$10$uuIqwxz8EC64Fq.0.Y4g0uYBRSDExwH1yaWQZRIfz0tZ.C6dFVT2C','Dewi Lestari, S.SI., M.Kom.',1,NULL,'2026-12-18 14:07:11','2026-12-23 13:12:50'),(9,3,'dosen5','eko.saputra@ruangbelajar.id','$2y$10$uuIqwxz8EC64Fq.0.Y4g0uYBRSDExwH1yaWQZRIfz0tZ.C6dFVT2C','Eko Saputra, M.Sc.',1,NULL,'2026-12-18 14:07:11','2026-12-23 13:12:50'),(10,4,'202401001','ahmad.rizky@peserta.ruangbelajar.id','$2y$10$uuIqwxz8EC64Fq.0.Y4g0uYBRSDExwH1yaWQZRIfz0tZ.C6dFVT2C','Ahmad Rizky Pratama',1,'2026-12-24 13:33:17','2026-12-18 14:07:11','2026-12-24 06:33:17'),(11,4,'202401002','nabila.putri@peserta.ruangbelajar.id','$2y$10$uuIqwxz8EC64Fq.0.Y4g0uYBRSDExwH1yaWQZRIfz0tZ.C6dFVT2C','Nabila Putri Azzahra',1,NULL,'2026-12-18 14:07:11','2026-12-23 13:12:50'),(12,4,'202401003','dimas.aryo@peserta.ruangbelajar.id','$2y$10$uuIqwxz8EC64Fq.0.Y4g0uYBRSDExwH1yaWQZRIfz0tZ.C6dFVT2C','Dimas Aryo Wibowo',1,NULL,'2026-12-18 14:07:11','2026-12-23 13:12:50'),(13,4,'202501004','citra.maharani@peserta.ruangbelajar.id','$2y$10$uuIqwxz8EC64Fq.0.Y4g0uYBRSDExwH1yaWQZRIfz0tZ.C6dFVT2C','Citra Maharani',1,NULL,'2026-12-18 14:07:11','2026-12-23 13:12:50'),(14,4,'202501005','bagas.maulana@peserta.ruangbelajar.id','$2y$10$uuIqwxz8EC64Fq.0.Y4g0uYBRSDExwH1yaWQZRIfz0tZ.C6dFVT2C','Bagas Maulana',1,NULL,'2026-12-18 14:07:11','2026-12-23 13:12:50'),(15,4,'202402001','salsa.amalia@peserta.ruangbelajar.id','$2y$10$uuIqwxz8EC64Fq.0.Y4g0uYBRSDExwH1yaWQZRIfz0tZ.C6dFVT2C','Salsabila Amalia',1,NULL,'2026-12-18 14:07:11','2026-12-23 13:12:50'),(16,4,'202402002','rafi.akbar@peserta.ruangbelajar.id','$2y$10$uuIqwxz8EC64Fq.0.Y4g0uYBRSDExwH1yaWQZRIfz0tZ.C6dFVT2C','Rafi Akbar Ramadhan',1,NULL,'2026-12-18 14:07:11','2026-12-23 13:12:50'),(17,4,'202502003','intan.permata@peserta.ruangbelajar.id','$2y$10$uuIqwxz8EC64Fq.0.Y4g0uYBRSDExwH1yaWQZRIfz0tZ.C6dFVT2C','Intan Permata Sari',1,NULL,'2026-12-18 14:07:11','2026-12-23 13:12:50'),(18,4,'202503001','yoga.pratama@peserta.ruangbelajar.id','$2y$10$uuIqwxz8EC64Fq.0.Y4g0uYBRSDExwH1yaWQZRIfz0tZ.C6dFVT2C','Yoga Pratama Putra',1,NULL,'2026-12-18 14:07:11','2026-12-23 13:12:50'),(19,4,'202601001','laras.wulandari@peserta.ruangbelajar.id','$2y$10$uuIqwxz8EC64Fq.0.Y4g0uYBRSDExwH1yaWQZRIfz0tZ.C6dFVT2C','Laras Wulandari',1,NULL,'2026-12-18 14:07:11','2026-12-23 13:12:50'),(20,3,'mentor_ak','nadia.akuntansi@ruangbelajar.id','$2y$10$uuIqwxz8EC64Fq.0.Y4g0uYBRSDExwH1yaWQZRIfz0tZ.C6dFVT2C','Nadia Kartika, S.E., M.Ak., CA.',1,'2026-12-24 13:33:16','2026-12-18 14:07:11','2026-12-24 06:33:16'),(21,3,'mentor_mn','reza.manajemen@ruangbelajar.id','$2y$10$uuIqwxz8EC64Fq.0.Y4g0uYBRSDExwH1yaWQZRIfz0tZ.C6dFVT2C','Reza Mahendra, S.E., M.B.A.',1,NULL,'2026-12-18 14:07:11','2026-12-18 14:07:11'),(22,3,'mentor_hk','armand.hukum@ruangbelajar.id','$2y$10$uuIqwxz8EC64Fq.0.Y4g0uYBRSDExwH1yaWQZRIfz0tZ.C6dFVT2C','Dr. Armand Pradipta, S.H., M.H.',1,NULL,'2026-12-18 14:07:11','2026-12-18 14:07:11'),(23,3,'mentor_ps','clara.psikologi@ruangbelajar.id','$2y$10$uuIqwxz8EC64Fq.0.Y4g0uYBRSDExwH1yaWQZRIfz0tZ.C6dFVT2C','Clara Wijayanti, S.Psi., M.Psi., Psikolog',1,NULL,'2026-12-18 14:07:11','2026-12-18 14:07:11'),(24,3,'mentor_dkv','bagus.dkv@ruangbelajar.id','$2y$10$uuIqwxz8EC64Fq.0.Y4g0uYBRSDExwH1yaWQZRIfz0tZ.C6dFVT2C','Bagus Pratama, S.Ds., M.Sn.',1,NULL,'2026-12-18 14:07:11','2026-12-18 14:07:11'),(25,4,'Dito','dito@gmail.com','$2y$10$MT0neMHIxjguRsUZKQHI.ePaAFa2Z0GEBCHxpcttK4U7YHH3jJANe','Nandito',1,'2026-12-21 18:48:06','2026-12-21 11:48:00','2026-12-21 11:48:06');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping routines for database 'ruangbelajar'
--
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-12-24 13:53:16
