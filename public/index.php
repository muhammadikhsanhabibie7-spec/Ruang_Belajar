<?php

declare(strict_types=1);


/**
 * SIAKAD Digital — Politeknik LP3I Jakarta (Kampus Pengembangan)
 *
 * @author    Muhammad Ikhsan Habibie
 * @copyright Copyright (c) 2026 Muhammad Ikhsan Habibie. All Rights Reserved.
 * @license   Proprietary — Hak Cipta Dilindungi Undang-Undang.
 */
use App\Controllers\AcademicYearController;
use App\Controllers\AttendanceController;
use App\Controllers\AuthController;
use App\Controllers\CourseController;
use App\Controllers\DashboardController;
use App\Controllers\ElearningController;
use App\Controllers\GradeController;
use App\Controllers\KrsController;
use App\Controllers\KrsValidationController;
use App\Controllers\LandingController;
use App\Controllers\LecturerController;
use App\Controllers\ReportController;
use App\Controllers\RoomController;
use App\Controllers\ScheduleController;
use App\Controllers\StudentController;
use App\Controllers\StudentHubController;
use App\Controllers\StudyProgramController;
use App\Core\Auth;
use App\Core\Router;

$rootDir = dirname(__DIR__);
require $rootDir . '/vendor/autoload.php';
require $rootDir . '/src/Core/helpers.php';

$appConfig = require $rootDir . '/config/app.php';
date_default_timezone_set($appConfig['timezone']);

Auth::startSession();

$router = new Router();

// Beranda UP SKILLING (Ruang Belajar Nonformal), 40 Kursus, Workshop & Seminar, Artikel Jurnal, Free Trial, Pusat FAQ, Multi-Bahasa & Checkout
$router->get('/', [LandingController::class, 'index']);
$router->get('/lang/{code}', [LandingController::class, 'switchLanguage']);
$router->get('/up-skilling', [LandingController::class, 'showUpskillingCatalog']);
$router->get('/up-skilling/{code}', [LandingController::class, 'showUpskillingCourse']);
$router->get('/seminar', [LandingController::class, 'showSeminars']);
$router->get('/workshop', [LandingController::class, 'showWorkshops']);
$router->get('/events/{slug}', [LandingController::class, 'showEventDetail']);
$router->post('/events/register', [LandingController::class, 'registerEvent']);
$router->get('/jurusan/{code}', [LandingController::class, 'showMajor']);
$router->get('/articles', [LandingController::class, 'showArticles']);
$router->get('/articles/{slug}', [LandingController::class, 'showArticleDetail']);
$router->get('/trial', [LandingController::class, 'showTrial']);
$router->post('/trial', [LandingController::class, 'storeTrial']);
$router->get('/faq', [LandingController::class, 'showFaq']);
$router->get('/beli-paket', [LandingController::class, 'showCheckout']);
$router->post('/beli-paket', [LandingController::class, 'processSubscription']);
$router->get('/paket', [LandingController::class, 'showCheckout']);

// 3 Portal Login Terpisah (Mahasiswa, Mentor/Dosen, Admin) & Registrasi
$router->get('/login', [AuthController::class, 'showMahasiswaLogin']);
$router->post('/login', [AuthController::class, 'loginMahasiswa']);
$router->get('/login/mahasiswa', [AuthController::class, 'showMahasiswaLogin']);
$router->post('/login/mahasiswa', [AuthController::class, 'loginMahasiswa']);
$router->get('/mahasiswa/login', [AuthController::class, 'showMahasiswaLogin']);
$router->post('/mahasiswa/login', [AuthController::class, 'loginMahasiswa']);
$router->get('/login/dosen', [AuthController::class, 'showDosenLogin']);
$router->post('/login/dosen', [AuthController::class, 'loginDosen']);
$router->get('/dosen/login', [AuthController::class, 'showDosenLogin']);
$router->post('/dosen/login', [AuthController::class, 'loginDosen']);
$router->get('/login/admin', [AuthController::class, 'showAdminLogin']);
$router->post('/login/admin', [AuthController::class, 'loginAdmin']);
$router->get('/admin/login', [AuthController::class, 'showAdminLogin']);
$router->post('/admin/login', [AuthController::class, 'loginAdmin']);
$router->get('/register', [AuthController::class, 'showRegister']);
$router->post('/register', [AuthController::class, 'register']);
$router->post('/logout', [AuthController::class, 'logout'], ['*']);
$router->get('/profile', [AuthController::class, 'profile'], ['*']);
$router->post('/profile/password', [AuthController::class, 'updatePassword'], ['*']);

// Dashboard Akademik (semua role)
$router->get('/dashboard', [DashboardController::class, 'index'], ['*']);

// Manajemen Mahasiswa
$router->get('/students', [StudentController::class, 'index'], ['admin_akademik', 'kaprodi']);
$router->get('/students/export-excel', [StudentController::class, 'exportExcel'], ['admin_akademik', 'kaprodi']);
$router->get('/students/create', [StudentController::class, 'create'], ['admin_akademik']);
$router->post('/students', [StudentController::class, 'store'], ['admin_akademik']);
$router->get('/students/{id}', [StudentController::class, 'show'], ['admin_akademik', 'kaprodi']);
$router->get('/students/{id}/edit', [StudentController::class, 'edit'], ['admin_akademik']);
$router->post('/students/{id}/update', [StudentController::class, 'update'], ['admin_akademik']);
$router->post('/students/{id}/delete', [StudentController::class, 'delete'], ['admin_akademik']);

// Manajemen Dosen
$router->get('/lecturers', [LecturerController::class, 'index'], ['admin_akademik', 'kaprodi']);
$router->get('/lecturers/create', [LecturerController::class, 'create'], ['admin_akademik']);
$router->post('/lecturers', [LecturerController::class, 'store'], ['admin_akademik']);
$router->get('/lecturers/{id}', [LecturerController::class, 'show'], ['admin_akademik', 'kaprodi']);
$router->get('/lecturers/{id}/edit', [LecturerController::class, 'edit'], ['admin_akademik']);
$router->post('/lecturers/{id}/update', [LecturerController::class, 'update'], ['admin_akademik']);
$router->post('/lecturers/{id}/delete', [LecturerController::class, 'delete'], ['admin_akademik']);

// Manajemen Program Studi
$router->get('/study-programs', [StudyProgramController::class, 'index'], ['admin_akademik', 'kaprodi']);
$router->get('/study-programs/create', [StudyProgramController::class, 'create'], ['admin_akademik']);
$router->post('/study-programs', [StudyProgramController::class, 'store'], ['admin_akademik']);
$router->get('/study-programs/{id}/edit', [StudyProgramController::class, 'edit'], ['admin_akademik']);
$router->post('/study-programs/{id}/update', [StudyProgramController::class, 'update'], ['admin_akademik']);
$router->post('/study-programs/{id}/delete', [StudyProgramController::class, 'delete'], ['admin_akademik']);

// Manajemen Mata Kuliah
$router->get('/courses', [CourseController::class, 'index'], ['admin_akademik', 'kaprodi', 'dosen', 'mahasiswa']);
$router->get('/courses/create', [CourseController::class, 'create'], ['admin_akademik', 'kaprodi']);
$router->post('/courses', [CourseController::class, 'store'], ['admin_akademik', 'kaprodi']);
$router->get('/courses/{id}/edit', [CourseController::class, 'edit'], ['admin_akademik', 'kaprodi']);
$router->post('/courses/{id}/update', [CourseController::class, 'update'], ['admin_akademik', 'kaprodi']);
$router->post('/courses/{id}/delete', [CourseController::class, 'delete'], ['admin_akademik', 'kaprodi']);

// Manajemen Ruang Perkuliahan
$router->get('/rooms', [RoomController::class, 'index'], ['admin_akademik', 'kaprodi']);
$router->get('/rooms/create', [RoomController::class, 'create'], ['admin_akademik']);
$router->post('/rooms', [RoomController::class, 'store'], ['admin_akademik']);
$router->get('/rooms/{id}/edit', [RoomController::class, 'edit'], ['admin_akademik']);
$router->post('/rooms/{id}/update', [RoomController::class, 'update'], ['admin_akademik']);
$router->post('/rooms/{id}/delete', [RoomController::class, 'delete'], ['admin_akademik']);

// Manajemen Tahun Akademik
$router->get('/academic-years', [AcademicYearController::class, 'index'], ['admin_akademik', 'kaprodi']);
$router->get('/academic-years/create', [AcademicYearController::class, 'create'], ['admin_akademik']);
$router->post('/academic-years', [AcademicYearController::class, 'store'], ['admin_akademik']);
$router->get('/academic-years/{id}/edit', [AcademicYearController::class, 'edit'], ['admin_akademik']);
$router->post('/academic-years/{id}/update', [AcademicYearController::class, 'update'], ['admin_akademik']);
$router->post('/academic-years/{id}/activate', [AcademicYearController::class, 'activate'], ['admin_akademik']);
$router->post('/academic-years/{id}/delete', [AcademicYearController::class, 'delete'], ['admin_akademik']);

// Pengelolaan Jadwal Perkuliahan
$router->get('/schedules', [ScheduleController::class, 'index'], ['*']);
$router->get('/schedules/create', [ScheduleController::class, 'create'], ['admin_akademik', 'kaprodi']);
$router->post('/schedules', [ScheduleController::class, 'store'], ['admin_akademik', 'kaprodi']);
$router->get('/schedules/{id}/edit', [ScheduleController::class, 'edit'], ['admin_akademik', 'kaprodi']);
$router->post('/schedules/{id}/update', [ScheduleController::class, 'update'], ['admin_akademik', 'kaprodi']);
$router->post('/schedules/{id}/delete', [ScheduleController::class, 'delete'], ['admin_akademik', 'kaprodi']);

// Pengisian KRS Mahasiswa
$router->get('/krs', [KrsController::class, 'index'], ['mahasiswa']);
$router->post('/krs/add', [KrsController::class, 'addCourse'], ['mahasiswa']);
$router->post('/krs/remove/{detailId}', [KrsController::class, 'removeCourse'], ['mahasiswa']);
$router->post('/krs/submit', [KrsController::class, 'submit'], ['mahasiswa']);
$router->get('/krs/pdf', [KrsController::class, 'downloadPdf'], ['mahasiswa']);

// Validasi KRS (Dosen Wali, Kaprodi, Admin Akademik)
$router->get('/krs-validation', [KrsValidationController::class, 'index'], ['admin_akademik', 'kaprodi', 'dosen']);
$router->get('/krs-validation/{id}', [KrsValidationController::class, 'show'], ['admin_akademik', 'kaprodi', 'dosen']);
$router->post('/krs-validation/{id}/process', [KrsValidationController::class, 'process'], ['admin_akademik', 'kaprodi', 'dosen']);

// Input & Monitoring Kehadiran
$router->get('/attendance', [AttendanceController::class, 'index'], ['*']);
$router->get('/attendance/class/{scheduleId}', [AttendanceController::class, 'manage'], ['admin_akademik', 'dosen']);
$router->post('/attendance/class/{scheduleId}', [AttendanceController::class, 'store'], ['admin_akademik', 'dosen']);
$router->get('/attendance/class/{scheduleId}/recap', [AttendanceController::class, 'recap'], ['admin_akademik', 'kaprodi', 'dosen']);
$router->get('/attendance/class/{scheduleId}/excel', [AttendanceController::class, 'exportExcel'], ['admin_akademik', 'kaprodi', 'dosen']);

// Input & Pengolahan Nilai Mahasiswa
$router->get('/grades', [GradeController::class, 'index'], ['admin_akademik', 'kaprodi', 'dosen']);
$router->get('/grades/class/{scheduleId}', [GradeController::class, 'manage'], ['admin_akademik', 'kaprodi', 'dosen']);
$router->post('/grades/class/{scheduleId}', [GradeController::class, 'store'], ['admin_akademik', 'dosen']);
$router->get('/grades/class/{scheduleId}/excel', [GradeController::class, 'exportExcel'], ['admin_akademik', 'kaprodi', 'dosen']);

// Laporan KHS, Transkrip Nilai & Rekapitulasi
$router->get('/reports/khs', [ReportController::class, 'khs'], ['*']);
$router->get('/reports/khs/pdf', [ReportController::class, 'khsPdf'], ['*']);
$router->get('/reports/khs/excel', [ReportController::class, 'khsExcel'], ['*']);
$router->get('/reports/transcript', [ReportController::class, 'transcript'], ['*']);
$router->get('/reports/transcript/pdf', [ReportController::class, 'transcriptPdf'], ['*']);
$router->get('/reports/transcript/excel', [ReportController::class, 'transcriptExcel'], ['*']);
$router->get('/reports/academic-summary', [ReportController::class, 'academicSummary'], ['admin_akademik', 'kaprodi']);
$router->get('/reports/academic-summary/excel', [ReportController::class, 'academicSummaryExcel'], ['admin_akademik', 'kaprodi']);

// Portal Pembelajaran Online (LMS E-Learning — Materi, Video, Diskusi UT, Tugas & Formatif)
$router->get('/elearning', [ElearningController::class, 'index'], ['*']);
$router->get('/elearning/class/{scheduleId}', [ElearningController::class, 'showClass'], ['*']);
$router->post('/elearning/class/{scheduleId}/toggle-access', [ElearningController::class, 'toggleScheduleLock'], ['admin_akademik', 'kaprodi', 'dosen']);
$router->post('/elearning/class/{scheduleId}/session', [ElearningController::class, 'saveSession'], ['admin_akademik', 'kaprodi', 'dosen']);
$router->post('/elearning/class/{scheduleId}/materials', [ElearningController::class, 'storeMaterial'], ['admin_akademik', 'kaprodi', 'dosen']);
$router->post('/elearning/materials/{id}/delete', [ElearningController::class, 'deleteMaterial'], ['admin_akademik', 'kaprodi', 'dosen']);
$router->get('/elearning/materials/{id}/download', [ElearningController::class, 'downloadMaterial'], ['*']);
$router->post('/elearning/class/{scheduleId}/discussion', [ElearningController::class, 'storeDiscussion'], ['mahasiswa']);
$router->post('/elearning/discussions/{id}/grade', [ElearningController::class, 'gradeDiscussion'], ['admin_akademik', 'kaprodi', 'dosen']);
$router->post('/elearning/class/{scheduleId}/assignments', [ElearningController::class, 'storeAssignment'], ['admin_akademik', 'kaprodi', 'dosen']);
$router->post('/elearning/assignments/{id}/extend', [ElearningController::class, 'extendAssignment'], ['admin_akademik', 'kaprodi', 'dosen']);
$router->post('/elearning/assignments/{id}/delete', [ElearningController::class, 'deleteAssignment'], ['admin_akademik', 'kaprodi', 'dosen']);
$router->post('/elearning/assignments/{id}/submit', [ElearningController::class, 'submitAssignment'], ['mahasiswa']);
$router->get('/elearning/submissions/{id}/download', [ElearningController::class, 'downloadSubmission'], ['*']);
$router->post('/elearning/submissions/{id}/grade', [ElearningController::class, 'gradeSubmission'], ['admin_akademik', 'kaprodi', 'dosen']);

// Student Hub: Saldo Sesi & Reschedule, Portofolio Proyek, Sertifikat PDF & Manajemen Free Trial
$router->get('/reschedule', [StudentHubController::class, 'rescheduleIndex'], ['*']);
$router->post('/reschedule', [StudentHubController::class, 'rescheduleStore'], ['mahasiswa']);
$router->post('/reschedule/{id}/process', [StudentHubController::class, 'rescheduleProcess'], ['admin_akademik', 'kaprodi', 'dosen']);

$router->get('/portfolio', [StudentHubController::class, 'portfolioIndex'], ['*']);
$router->post('/portfolio', [StudentHubController::class, 'portfolioStore'], ['mahasiswa']);
$router->post('/portfolio/{id}/delete', [StudentHubController::class, 'portfolioDelete'], ['mahasiswa', 'admin_akademik']);
$router->post('/portfolio/{id}/endorse', [StudentHubController::class, 'portfolioEndorse'], ['admin_akademik', 'kaprodi', 'dosen']);

$router->get('/certificates', [StudentHubController::class, 'certificatesIndex'], ['*']);
$router->get('/certificates/pdf/{scheduleId}', [StudentHubController::class, 'certificateDownload'], ['*']);

$router->get('/trials', [StudentHubController::class, 'trialsIndex'], ['admin_akademik', 'kaprodi', 'dosen']);
$router->post('/trials/{id}/status', [StudentHubController::class, 'trialUpdateStatus'], ['admin_akademik', 'kaprodi', 'dosen']);

$router->get('/admin/events', [StudentHubController::class, 'eventsIndex'], ['admin_akademik', 'kaprodi', 'dosen']);
$router->post('/admin/events/{id}/certificate', [StudentHubController::class, 'eventMarkSent'], ['admin_akademik', 'kaprodi', 'dosen']);

$router->dispatch();
