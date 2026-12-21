# Ruang Belajar — Nonformal UP SKILLING Online Academy & LMS

Platform pendidikan nonformal **UP SKILLING** berbasis PHP 8 MVC, Bootstrap 5, dan MySQL (`ruangbelajar`, 29 tabel relasional InnoDB) yang dirancang untuk kursus terstruktur, kegiatan promosi **1. Seminar & 2. Workshop**, serta ruang kelas interaktif bergaya **Kodland (`at-class`)**.

## Fitur Utama

- **3 Akademi & 40 Kursus UP SKILLING** (`IT-01..IT-16` termasuk 4 kursus *Kids Coding*, `BM-01..BM-12`, `AF-01..AF-12`) dengan 3 pilihan tier harga (*Self-Paced Learning*, *Standard + Live Webinar*, dan *Mentoring Kelas Kecil*).
- **2 Pilihan Kegiatan: 1. Seminar & 2. Workshop** (`/seminar`, `/workshop`, `/events/{slug}`) dengan validasi ketat alamat **`@gmail.com`** untuk pengiriman E-Sertifikat resmi serta halaman manajemen peserta (`/admin/events`).
- **4 Tutor Pilihan Sebaris** tepat sebelum video suasana belajar *Multi-POV*.
- **Ruang Kelas Interaktif ala Kodland (`/elearning`)**: banner gradien *"Sedang berlangsung"* + *"Peringkat di grup"*, strip **Modul 1–12** horizontal (*aktif*, *centang selesai*, *terkunci*), kontainer **Tugas Mandiri (`#FFF0F6`)**, dan **Materi & Praktik (`#F6F7F9`)**.
- **Evaluasi Tugas Mandiri per Pertemuan → Sertifikat Digital PDF A4 (`/certificates`)**: skor tugas mandiri tiap sesi dirangkum otomatis ke dalam Sertifikat Kompetensi Digital PDF.
- **Dukungan 4 Bahasa Penuh** (Indonesia, English, 日本語, Bahasa Melayu) dengan sistem terjemahan ter-cache.
- **Diagram Alur Kerja & ERD Lengkap** di folder [`docs alur kerja/`](docs%20alur%20kerja/) (Flowchart, Use Case, Activity Diagram, dan ERD 29 Tabel).

## Instalasi Lokal (XAMPP)

1. Salin folder proyek ke `C:\xampp\htdocs\Ruang_Belajar`.
2. Jalankan Apache & MySQL di XAMPP Control Panel.
3. Buat database `ruangbelajar` di phpMyAdmin lalu impor [`database/ruangbelajar.sql`](database/ruangbelajar.sql).
4. Buka di browser: `http://localhost/Ruang_Belajar/public/`

## Akun Demo

| Peran | URL Login | Username / ID | Password |
| :--- | :--- | :--- | :--- |
| Peserta | `/login/mahasiswa` | `202401001` | `qwerty` |
| Tutor / Mentor | `/login/dosen` | `dosen1` | `qwerty` |
| Administrator | `/login/admin` | `admin` | `qwerty` |

---
&copy; 2026 **Muhammad Ikhsan Habibie** — Ruang Belajar Academy.
