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
                'hero_desc' => 'Lembaga kursus nonformal terstruktur untuk Anak (Kids Coding 8–16 Thn), Pelajar, Fresh Graduate, Karyawan hingga UMKM di 3 Academy: IT & Digital Technology, Business & Management, serta Accounting & Finance.',
                'sec_majors_eyebrow' => 'Master Katalog UP SKILLING',
                'sec_majors_title' => '3 Academy Utama & 40 Kursus Praktis Bersertifikat',
                'sec_majors_sub' => 'Pilih kursus sesuai jenjang (Level 1 Foundation hingga Level 4 Specialist) lengkap dengan Self-Paced, Live Webinar, Tugas Mandiri, Final Project & Sertifikat Digital.',
                'sec_pkg_eyebrow' => '3 Pilihan Tier Kursus Nonformal',
                'sec_pkg_title' => 'Pilih Tier Belajar Sesuai Target Skill & Kariermu',
                'sec_articles_eyebrow' => 'Jurnal & Artikel UP SKILLING',
                'sec_articles_title' => 'Artikel Belajar Praktis untuk Setiap Bidang Skill',
                'sec_articles_sub' => 'Panduan praktis, tutorial coding & bisnis, bedah studi kasus industri, hingga tips portofolio dari tutor praktisi.',
                'btn_all_articles' => 'Lihat Semua Artikel Jurnal',
                'btn_read_article' => 'Baca Artikel',
                'btn_detail_major' => 'Lihat Detail, Tutor & Benefit',
                'btn_buy_major' => 'Daftar Jalur Skill Ini',
                'video_badge' => 'LIVE LEARNING PREVIEW',
                'video_title' => 'Lihat Langsung Suasana Pembelajaran Interaktif di Ruang Belajar',
                'video_desc' => 'Proses belajar kursus nonformal dan mentoring langsung bersama tutor praktisi — bedah kode, praktik tools, review Tugas Mandiri & Proyek Akhir secara real-time.',
                'detail_hero_prefix' => 'Kuasai Skill Praktis & Raih Sertifikat Digital di Bidang',
                'detail_why_prefix' => 'Mengapa memilih kursus nonformal',
                'detail_why_suffix' => 'di Ruang Belajar?',
                'detail_benefit_title' => 'Benefit Eksklusif untuk Peserta',
                'detail_mentor_title' => 'dengan Tutor Praktisi Terbaik',
                'detail_testi_title' => 'Pengalaman Peserta Belajar di Ruang Belajar',
                'detail_articles_title' => 'Artikel & Panduan Belajar Khusus Bidang',
                'detail_steps_title' => 'Langkah Mudah Belajar di Ruang Belajar',
                'detail_faq_title' => 'Paling Sering Ditanyakan',
                'btn_subscribe_now' => 'Daftar Sekarang',
                'btn_order_now' => 'Daftar Kursus',
                'btn_register_buy' => 'Daftar & Pilih Tier',
                'float_consult' => 'TANYA KONSULTAN',
                'articles_hero_title' => 'Jurnal & Artikel UP SKILLING Nonformal',
                'articles_hero_sub' => 'Kumpulan artikel edukasi praktis, tutorial coding, bisnis, keuangan, dan tips pengembangan karier dari tutor Ruang Belajar.',
                'filter_all_majors' => 'Semua Bidang',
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
                'hero_desc' => 'Structured nonformal courses for Kids Coding (ages 8–16), youth learners, career switchers, professionals, and SMEs across 3 Academies: IT & Digital Technology, Business & Management, and Accounting & Finance.',
                'sec_majors_eyebrow' => 'UP SKILLING Master Catalog',
                'sec_majors_title' => '3 Core Academies & 40 Practical Online Courses',
                'sec_majors_sub' => 'Pick courses from Level 1 Foundation to Level 4 Specialist with Self-Paced videos, Live Webinars, Practical Assignments, Final Projects & Verified Digital Certificates.',
                'sec_pkg_eyebrow' => '3 Learning Tiers',
                'sec_pkg_title' => 'Pick the Nonformal Course Tier That Fits Your Skill Goals',
                'sec_articles_eyebrow' => 'UP SKILLING Journal & Articles',
                'sec_articles_title' => 'Practical Learning Articles for Every Skill Track',
                'sec_articles_sub' => 'Hands-on tutorials, industry workflows, portfolio tips, and practical guides written by our expert practitioner tutors.',
                'btn_all_articles' => 'Browse All Journal Articles',
                'btn_read_article' => 'Read Article',
                'btn_detail_major' => 'View Details, Tutors & Benefits',
                'btn_buy_major' => 'Enroll in This Track',
                'video_badge' => 'LIVE LEARNING PREVIEW',
                'video_title' => 'Experience Interactive Practical Learning Sessions in Action',
                'video_desc' => 'Watch how learners collaborate live with practitioner tutors — hands-on coding, case studies, assignment feedback, and final projects inside one integrated LMS.',
                'detail_hero_prefix' => 'Master Practical Skills & Earn a Digital Certificate in',
                'detail_why_prefix' => 'Why choose nonformal courses in',
                'detail_why_suffix' => 'at Ruang Belajar?',
                'detail_benefit_title' => 'Exclusive Learner Benefits for',
                'detail_mentor_title' => 'with Top Practitioner Tutors',
                'detail_testi_title' => 'What Our Course Learners Say',
                'detail_articles_title' => 'Featured Practical Articles for',
                'detail_steps_title' => '6 Easy Steps to Start Learning',
                'detail_faq_title' => 'Frequently Asked Questions',
                'btn_subscribe_now' => 'Enroll Now',
                'btn_order_now' => 'Enroll Course',
                'btn_register_buy' => 'Register & Choose Tier',
                'float_consult' => 'ASK CONSULTANT',
                'articles_hero_title' => 'Nonformal UP SKILLING Learning Journal',
                'articles_hero_sub' => 'Practical guides, coding & business walkthroughs, finance tips, and career playbooks curated by our tutors.',
                'filter_all_majors' => 'All Tracks',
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
                'hero_desc' => 'キッズプログラミング（8〜16歳）から若手・社会人・中小企業まで対応。IT＆デジタル、ビジネス＆マネジメント、会計＆ファイナンスの3アカデミー・全40講座。',
                'sec_majors_eyebrow' => 'UP SKILLING マスターカタログ',
                'sec_majors_title' => '3つの専門アカデミー＆実践40コース',
                'sec_majors_sub' => '基礎〜スペシャリストまで、動画学習・ライブ講義・実践課題・最終プロジェクト・デジタル修了証を完備。',
                'sec_pkg_eyebrow' => '3つの受講ティア',
                'sec_pkg_title' => '目標スキルに合わせたノンフォーマル講座プランを選択',
                'sec_articles_eyebrow' => 'UP SKILLING 学習ジャーナル',
                'sec_articles_title' => '分野別の実践学習記事・スキルガイド',
                'sec_articles_sub' => 'プログラミング・ビジネス・会計の実務チュートリアルやポートフォリオ制作のコツを講師が解説します。',
                'btn_all_articles' => 'すべての学習記事を見る',
                'btn_read_article' => '記事を読む',
                'btn_detail_major' => '詳細・講師・特典を見る',
                'btn_buy_major' => 'このコースに申し込む',
                'video_badge' => 'ライブ授業プレビュー',
                'video_title' => '進行中のインタラクティブ実践授業を覗いてみよう',
                'video_desc' => '現役講師との実践指導、ハンズオン演習、毎回の課題フィードバック、最終プロジェクト制作までリアルな学習体験をご覧いただけます。',
                'detail_hero_prefix' => '実践スキルとデジタル修了証を取得：',
                'detail_why_prefix' => 'Ruang Belajarの実践講座が選ばれる理由：',
                'detail_why_suffix' => '',
                'detail_benefit_title' => '受講生限定の学習特典：',
                'detail_mentor_title' => '現役プロ講師陣',
                'detail_testi_title' => '受講生のリアルな声',
                'detail_articles_title' => '分野別おすすめ学習記事：',
                'detail_steps_title' => '学習開始までの簡単6ステップ',
                'detail_faq_title' => 'よくある質問 (FAQ)',
                'btn_subscribe_now' => '今すぐ申し込む',
                'btn_order_now' => 'コースを申し込む',
                'btn_register_buy' => '登録してティア選択',
                'float_consult' => '学習相談をする',
                'articles_hero_title' => 'ノンフォーマル UP SKILLING 学習ジャーナル',
                'articles_hero_sub' => 'IT・キッズコーディング・ビジネス・会計の実践ガイドとキャリアアップ記事をまとめました。',
                'filter_all_majors' => 'すべての分野',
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
                'sec_pkg_eyebrow' => '3 Pilihan Peringkat Kursus',
                'sec_pkg_title' => 'Pilih Peringkat Kursus Nonformal Mengikut Sasaran Kemahiran Anda',
                'sec_articles_eyebrow' => 'Jurnal & Artikel UP SKILLING',
                'sec_articles_title' => 'Artikel Panduan Praktikal Setiap Bidang Kemahiran',
                'sec_articles_sub' => 'Panduan praktikal, tutorial kemahiran digital, perniagaan & kewangan serta tips portfolio daripada tutor pakar.',
                'btn_all_articles' => 'Lihat Semua Artikel Jurnal',
                'btn_read_article' => 'Baca Artikel',
                'btn_detail_major' => 'Lihat Butiran, Tutor & Manfaat',
                'btn_buy_major' => 'Daftar Bidang Ini',
                'video_badge' => 'PRATONTON SESI LANGSUNG',
                'video_title' => 'Saksikan Suasana Pembelajaran Interaktif Secara Langsung',
                'video_desc' => 'Bimbingan langsung bersama tutor praktisi — latihan kod, kajian kes, semakan tugasan praktikal, dan projek akhir secara masa nyata.',
                'detail_hero_prefix' => 'Kuasai Kemahiran Praktikal & Raih Sijil Digital dalam',
                'detail_why_prefix' => 'Mengapa pilih kursus nonformal',
                'detail_why_suffix' => 'di Ruang Belajar?',
                'detail_benefit_title' => 'Manfaat Eksklusif untuk Peserta',
                'detail_mentor_title' => 'Bersama Tutor Praktisi Terbaik',
                'detail_testi_title' => 'Pengalaman Peserta Bersama Ruang Belajar',
                'detail_articles_title' => 'Artikel & Panduan Praktikal Khas Bidang',
                'detail_steps_title' => '6 Langkah Mudah Mula Belajar',
                'detail_faq_title' => 'Soalan Lazim (FAQ)',
                'btn_subscribe_now' => 'Daftar Sekarang',
                'btn_order_now' => 'Daftar Kursus',
                'btn_register_buy' => 'Daftar & Pilih Peringkat',
                'float_consult' => 'TANYA KONSULTAN',
                'articles_hero_title' => 'Jurnal & Artikel UP SKILLING Nonformal',
                'articles_hero_sub' => 'Himpunan panduan praktikal, tutorial kemahiran IT, perniagaan, kewangan dan tips kerjaya daripada tutor kami.',
                'filter_all_majors' => 'Semua Bidang',
                'read_min' => 'min bacaan',
            ],
        ];
    }
}
