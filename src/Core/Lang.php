<?php

declare(strict_types=1);

/**
 * Ruang Belajar — Multi-Language Localization Engine (ID, EN, JA, MS)
 * Supports international & regional visitors seamlessly via session + URL switch.
 *
 * @author    Muhammad Ikhsan Habibie
 * @copyright Copyright (c) 2026 Muhammad Ikhsan Habibie. All Rights Reserved.
 */
namespace App\Core;

class Lang
{
    private const SUPPORTED = ['id', 'en', 'ja', 'ms'];

    public static function languages(): array
    {
        return [
            'id' => ['code' => 'id', 'short' => 'ID', 'name' => 'Bahasa Indonesia'],
            'en' => ['code' => 'en', 'short' => 'EN', 'name' => 'English'],
            'ja' => ['code' => 'ja', 'short' => 'JP', 'name' => '日本語 (Japanese)'],
            'ms' => ['code' => 'ms', 'short' => 'MY', 'name' => 'Bahasa Melayu'],
        ];
    }

    public static function current(): string
    {
        if (isset($_GET['lang'])) {
            $req = strtolower(trim((string) $_GET['lang']));
            if (in_array($req, self::SUPPORTED, true)) {
                self::set($req);
                return $req;
            }
        }
        $stored = strtolower((string) ($_SESSION['rb_lang'] ?? $_COOKIE['rb_lang'] ?? 'id'));
        return in_array($stored, self::SUPPORTED, true) ? $stored : 'id';
    }

    public static function set(string $code): void
    {
        $c = strtolower(trim($code));
        if (in_array($c, self::SUPPORTED, true)) {
            $_SESSION['rb_lang'] = $c;
            $_COOKIE['rb_lang'] = $c;
            if (!headers_sent()) {
                setcookie('rb_lang', $c, [
                    'expires' => time() + (86400 * 30),
                    'path' => '/',
                    'samesite' => 'Lax',
                ]);
            }
        }
    }

    public static function isInternational(): bool
    {
        return in_array(self::current(), ['en', 'ja'], true);
    }

    public static function t(string $key, ?string $fallback = null): string
    {
        $lang = self::current();
        $dict = self::dictionary();
        if (isset($dict[$lang][$key])) {
            return $dict[$lang][$key];
        }
        if (isset($dict['id'][$key])) {
            return $dict['id'][$key];
        }
        return $fallback ?? $key;
    }

    private static function dictionary(): array
    {
        return [
            'id' => [
                'brand_sub' => 'UP SKILLING & ACADEMY',
                'nav_home' => 'Beranda',
                'nav_majors' => 'UP SKILLING',
                'nav_events' => 'Workshop & Seminar',
                'nav_packages' => 'Paket Belajar',
                'nav_articles' => 'Artikel',
                'nav_trial' => 'Coba Gratis',
                'nav_faq' => 'FAQ',
                'nav_contact' => 'Kontak',
                'btn_login' => 'Login',
                'btn_login_student' => 'Login Peserta',
                'btn_buy_pkg' => 'Daftar Kursus',
                'btn_buy_pkg_full' => 'Jelajahi 40 Kursus',
                'btn_free_trial' => 'Coba Gratis 1 Sesi',
                'btn_portal_mhs' => 'Portal Belajar',
                'hero_eyebrow' => 'Platform Pendidikan Nonformal • UP SKILLING & Sertifikat Digital',
                'hero_title' => 'Tingkatkan Skill Nyata, Bangun Portofolio & Raih Sertifikat Digital.',
                'hero_desc' => 'Lembaga kursus nonformal terstruktur untuk Anak (Kids Coding 8–16 Thn), Pelajar, Mahasiswa, Karyawan hingga UMKM di 3 Academy: IT & Digital Technology, Business & Management, serta Accounting & Finance.',
                'sec_majors_eyebrow' => 'Master Katalog UP SKILLING',
                'sec_majors_title' => '3 Academy Utama & 40 Program Kursus Siap Pakai',
                'sec_majors_sub' => 'Pilih kursus sesuai jenjang (Level 1 Foundation hingga Level 4 Specialist) lengkap dengan Self-Paced, Live Webinar, Tugas Mandiri, Final Project & Sertifikat Digital.',
                'sec_pkg_eyebrow' => 'Paket Langganan Belajar',
                'sec_pkg_title' => 'Pilih Paket Les Privat Sesuai Target Akademikmu',
                'sec_articles_eyebrow' => 'Jurnal & Artikel Edukasi',
                'sec_articles_title' => 'Artikel Belajar Pilihan untuk Setiap Jurusan',
                'sec_articles_sub' => 'Panduan praktis, tips praktikum, rumus cepat UTS/UAS, hingga strategi skripsi yang disusun langsung oleh mentor spesialis jurusan.',
                'btn_all_articles' => 'Lihat Semua Artikel Jurnal',
                'btn_read_article' => 'Baca Artikel',
                'btn_detail_major' => 'Lihat Detail, Mentor & Benefit',
                'btn_buy_major' => 'Beli Paket Jurusan Ini',
                'video_badge' => 'LIVE LEARNING PREVIEW',
                'video_title' => 'Lihat Langsung Suasana Pembelajaran Interaktif di Ruang Belajar',
                'video_desc' => 'Proses belajar privat 1-on-1 dan diskusi interaktif langsung bersama mentor ahli — bedah kode, latihan soal, review proyek, hingga persiapan sidang secara real-time.',
                'detail_hero_prefix' => 'Jago Kuasai Mata Kuliah & Raih IPK 3.8+ di Jurusan',
                'detail_why_prefix' => 'Mengapa memilih les privat',
                'detail_why_suffix' => 'di Ruang Belajar?',
                'detail_benefit_title' => 'Benefit Eksklusif untuk Mahasiswa',
                'detail_mentor_title' => 'dengan Pengajar Terbaik',
                'detail_testi_title' => 'Pengalaman Mereka Belajar di Ruang Belajar Privat',
                'detail_articles_title' => 'Artikel & Panduan Belajar Khusus Jurusan',
                'detail_steps_title' => 'Langkah Mudah Belajar di Ruang Belajar Privat',
                'detail_faq_title' => 'Paling Sering Ditanyakan',
                'btn_subscribe_now' => 'Langganan Sekarang',
                'btn_order_now' => 'Pesan Sekarang',
                'btn_register_buy' => 'Daftar & Beli Paket',
                'float_consult' => 'TANYA KONSULTAN',
                'articles_hero_title' => 'Jurnal & Artikel Belajar Multi-Jurusan',
                'articles_hero_sub' => 'Kumpulan artikel edukasi, tutorial praktikum, panduan UTS/UAS, dan tips karier yang dikurasi khusus untuk 8 jurusan kuliah.',
                'filter_all_majors' => 'Semua Jurusan',
                'read_min' => 'mnt baca',
            ],
            'en' => [
                'brand_sub' => 'UP SKILLING & ACADEMY',
                'nav_home' => 'Home',
                'nav_majors' => 'UP SKILLING',
                'nav_events' => 'Workshop & Seminar',
                'nav_packages' => 'Courses & Pricing',
                'nav_articles' => 'Articles',
                'nav_trial' => 'Free Trial',
                'nav_faq' => 'FAQ',
                'nav_contact' => 'Contact',
                'btn_login' => 'Sign In',
                'btn_login_student' => 'Learner Login',
                'btn_buy_pkg' => 'Enroll Course',
                'btn_buy_pkg_full' => 'Explore 40 Courses',
                'btn_free_trial' => 'Book 1 Free Trial',
                'btn_portal_mhs' => 'Learning Portal',
                'hero_eyebrow' => 'Nonformal Education • UP SKILLING & Digital Certificates',
                'hero_title' => 'Build Real-World Skills, Launch Portfolios & Earn Digital Certificates.',
                'hero_desc' => 'Structured nonformal courses for Kids Coding (ages 8–16), students, professionals, and SMEs across 3 Academies: IT & Digital Technology, Business & Management, and Accounting & Finance.',
                'sec_majors_eyebrow' => 'UP SKILLING Master Catalog',
                'sec_majors_title' => '3 Core Academies & 40 Practical Online Courses',
                'sec_majors_sub' => 'Pick courses from Level 1 Foundation to Level 4 Specialist with Self-Paced videos, Live Webinars, Practical Assignments, Final Projects & Verified Digital Certificates.',
                'sec_pkg_eyebrow' => 'Learning Packages',
                'sec_pkg_title' => 'Pick the Tutoring Plan That Fits Your Academic Goals',
                'sec_articles_eyebrow' => 'Academic Journal & Articles',
                'sec_articles_title' => 'Curated Study Articles for Every Major',
                'sec_articles_sub' => 'Practical study guides, lab walkthroughs, exam formulas, and thesis strategies written by our specialist mentors.',
                'btn_all_articles' => 'Browse All Journal Articles',
                'btn_read_article' => 'Read Article',
                'btn_detail_major' => 'View Details, Mentors & Benefits',
                'btn_buy_major' => 'Enroll in This Major',
                'video_badge' => 'LIVE LEARNING PREVIEW',
                'video_title' => 'Experience Interactive 1-on-1 Learning Sessions in Action',
                'video_desc' => 'Watch how students collaborate live with expert mentors — live debugging, case studies, assignment reviews, and exam prep inside one integrated learning hub.',
                'detail_hero_prefix' => 'Master Every Course & Achieve a 3.8+ GPA in',
                'detail_why_prefix' => 'Why choose private tutoring for',
                'detail_why_suffix' => 'at Ruang Belajar?',
                'detail_benefit_title' => 'Exclusive Student Benefits for',
                'detail_mentor_title' => 'with Top Specialist Mentors',
                'detail_testi_title' => 'What Our University Students Say',
                'detail_articles_title' => 'Featured Study Articles for',
                'detail_steps_title' => '6 Easy Steps to Start Learning',
                'detail_faq_title' => 'Frequently Asked Questions',
                'btn_subscribe_now' => 'Subscribe Now',
                'btn_order_now' => 'Enroll Now',
                'btn_register_buy' => 'Register & Buy Plan',
                'float_consult' => 'ASK CONSULTANT',
                'articles_hero_title' => 'Multi-Major University Study Journal',
                'articles_hero_sub' => 'In-depth guides, lab tutorials, exam preparation playbooks, and career tips curated for all 8 college majors.',
                'filter_all_majors' => 'All Majors',
                'read_min' => 'min read',
            ],
            'ja' => [
                'brand_sub' => 'UP SKILLING・オンラインアカデミー',
                'nav_home' => 'ホーム',
                'nav_majors' => 'UP SKILLING',
                'nav_events' => 'ワークショップ・セミナー',
                'nav_packages' => '料金プラン',
                'nav_articles' => '学習記事',
                'nav_trial' => '無料体験',
                'nav_faq' => 'よくある質問',
                'nav_contact' => 'お問い合わせ',
                'btn_login' => 'ログイン',
                'btn_login_student' => '受講生ログイン',
                'btn_buy_pkg' => 'コース申込',
                'btn_buy_pkg_full' => '40講座を見る',
                'btn_free_trial' => '無料体験を予約',
                'btn_portal_mhs' => '学習ポータル',
                'hero_eyebrow' => 'ノンフォーマル教育・UP SKILLING＆デジタル修了証',
                'hero_title' => '実践スキルを磨き、ポートフォリオとデジタル修了証を手に入れよう。',
                'hero_desc' => 'キッズプログラミング（8〜16歳）から学生・社会人・中小企業まで対応。IT＆デジタル、ビジネス＆マネジメント、会計＆ファイナンスの3アカデミー・全40講座。',
                'sec_majors_eyebrow' => 'UP SKILLING マスターカタログ',
                'sec_majors_title' => '3つの専門アカデミー＆実践40コース',
                'sec_majors_sub' => '基礎〜スペシャリストまで、動画学習・ライブ講義・実践課題・最終プロジェクト・デジタル修了証を完備。',
                'sec_pkg_eyebrow' => '学習パッケージ',
                'sec_pkg_title' => '目標に合わせた個別指導プランを選択',
                'sec_articles_eyebrow' => 'アカデミックジャーナル',
                'sec_articles_title' => '専攻別の厳選学習記事・攻略ガイド',
                'sec_articles_sub' => '試験対策・実習チュートリアル・卒業論文のコツを専任メンターが分かりやすく解説します。',
                'btn_all_articles' => 'すべての学習記事を見る',
                'btn_read_article' => '記事を読む',
                'btn_detail_major' => '詳細・メンター・特典を見る',
                'btn_buy_major' => 'この専攻に申し込む',
                'video_badge' => 'ライブ授業プレビュー',
                'video_title' => '進行中のインタラクティブ個別指導を覗いてみよう',
                'video_desc' => '現役メンターとのマンツーマン指導、演習サポート、課題レビュー、試験対策までリアルな学習体験をご覧いただけます。',
                'detail_hero_prefix' => '専任メンターとGPA 3.8+を目指す個別指導：',
                'detail_why_prefix' => 'Ruang Belajarで学ぶ理由：',
                'detail_why_suffix' => '',
                'detail_benefit_title' => '受講生限定の学習特典：',
                'detail_mentor_title' => '専任トップメンター陣',
                'detail_testi_title' => '受講生のリアルな声',
                'detail_articles_title' => '専攻おすすめ学習記事：',
                'detail_steps_title' => '学習開始までの簡単6ステップ',
                'detail_faq_title' => 'よくある質問 (FAQ)',
                'btn_subscribe_now' => '今すぐ申し込む',
                'btn_order_now' => 'プランを申し込む',
                'btn_register_buy' => '登録して購入',
                'float_consult' => '学習相談をする',
                'articles_hero_title' => '大学専攻別 学習ジャーナル＆記事一覧',
                'articles_hero_sub' => '8つの大学専攻に向けた実践ガイド・試験対策・実習ノウハウをまとめました。',
                'filter_all_majors' => 'すべての専攻',
                'read_min' => '分で読了',
            ],
            'ms' => [
                'brand_sub' => 'UP SKILLING & AKADEMI',
                'nav_home' => 'Utama',
                'nav_majors' => 'UP SKILLING',
                'nav_events' => 'Bengkel & Seminar',
                'nav_packages' => 'Pakej Kursus',
                'nav_articles' => 'Artikel',
                'nav_trial' => 'Cuba Percuma',
                'nav_faq' => 'Soalan Lazim',
                'nav_contact' => 'Hubungi',
                'btn_login' => 'Log Masuk',
                'btn_login_student' => 'Log Masuk Peserta',
                'btn_buy_pkg' => 'Daftar Kursus',
                'btn_buy_pkg_full' => 'Lihat 40 Kursus',
                'btn_free_trial' => 'Cuba Percuma 1 Sesi',
                'btn_portal_mhs' => 'Portal Belajar',
                'hero_eyebrow' => 'Pendidikan Nonformal • UP SKILLING & Sijil Digital',
                'hero_title' => 'Tingkatkan Kemahiran Sebenar, Bina Portfolio & Raih Sijil Digital.',
                'hero_desc' => 'Kursus nonformal berstruktur untuk Kanak-Kanak (Kids Coding 8–16 Thn), Pelajar, Pekerja hingga Usahawan merangkumi 3 Akademi: IT & Digital, Perniagaan & Pengurusan, serta Perakaunan & Kewangan.',
                'sec_majors_eyebrow' => 'Katalog Induk UP SKILLING',
                'sec_majors_title' => '3 Akademi Utama & 40 Program Kursus Praktikal',
                'sec_majors_sub' => 'Pilih kursus daripada Tahap 1 Asas hingga Tahap 4 Pakar lengkap dengan Self-Paced, Live Webinar, Tugasan Praktikal, Projek Akhir & Sijil Digital.',
                'sec_pkg_eyebrow' => 'Pakej Langganan Belajar',
                'sec_pkg_title' => 'Pilih Pakej Tuisyen Mengikut Sasaran Akademik Anda',
                'sec_articles_eyebrow' => 'Jurnal & Artikel Pendidikan',
                'sec_articles_title' => 'Artikel Panduan Belajar Pilihan Setiap Jurusan',
                'sec_articles_sub' => 'Panduan praktikal, tips makmal, rumusan peperiksaan, dan strategi tesis daripada mentor pakar jurusan.',
                'btn_all_articles' => 'Lihat Semua Artikel Jurnal',
                'btn_read_article' => 'Baca Artikel',
                'btn_detail_major' => 'Lihat Butiran, Mentor & Manfaat',
                'btn_buy_major' => 'Daftar Jurusan Ini',
                'video_badge' => 'PRATONTON SESI LANGSUNG',
                'video_title' => 'Saksikan Suasana Pembelajaran Interaktif Secara Langsung',
                'video_desc' => 'Bimbingan 1-on-1 bersama mentor pakar — bedah kod, kajian kes, semakan tugasan, dan persediaan peperiksaan secara masa nyata.',
                'detail_hero_prefix' => 'Kuasai Subjek & Capai PNGK 3.8+ dalam Jurusan',
                'detail_why_prefix' => 'Mengapa pilih tuisyen persendirian',
                'detail_why_suffix' => 'di Ruang Belajar?',
                'detail_benefit_title' => 'Manfaat Eksklusif untuk Pelajar',
                'detail_mentor_title' => 'Bersama Mentor Pakar Terbaik',
                'detail_testi_title' => 'Pengalaman Pelajar Bersama Ruang Belajar',
                'detail_articles_title' => 'Artikel & Panduan Belajar Khas Jurusan',
                'detail_steps_title' => '6 Langkah Mudah Mula Belajar',
                'detail_faq_title' => 'Soalan Lazim (FAQ)',
                'btn_subscribe_now' => 'Langgan Sekarang',
                'btn_order_now' => 'Tempah Sekarang',
                'btn_register_buy' => 'Daftar & Beli Pakej',
                'float_consult' => 'TANYA KONSULTAN',
                'articles_hero_title' => 'Jurnal & Artikel Pelbagai Jurusan Universiti',
                'articles_hero_sub' => 'Himpunan panduan belajar, tutorial praktikum, dan tips kerjaya untuk kesemua 8 jurusan.',
                'filter_all_majors' => 'Semua Jurusan',
                'read_min' => 'min bacaan',
            ],
        ];
    }
}
