<?php

declare(strict_types=1);

/**
 * Automated Functional & Integration Test Suite for SIAKAD Digital
 * Uses an isolated database (siakad_akademik_test) imported fresh from database/siakad_akademik.sql.
 */

$rootDir = dirname(__DIR__);
require $rootDir . '/vendor/autoload.php';
require $rootDir . '/src/Core/helpers.php';

use App\Core\Auth;
use App\Core\Database;
use App\Core\ExcelExporter;
use App\Core\PdfExporter;
use App\Core\View;
use App\Services\AcademicGradeService;
use App\Services\DashboardService;
use App\Services\ElearningService;
use App\Services\KrsService;
use App\Services\ScheduleService;

$passed = 0;
$failed = 0;

function assertTrue(bool $condition, string $label): void
{
    global $passed, $failed;
    if ($condition) {
        $passed++;
        echo "[PASS] $label\n";
    } else {
        $failed++;
        echo "[FAIL] $label\n";
    }
}

function assertEquals(mixed $expected, mixed $actual, string $label): void
{
    global $passed, $failed;
    if ($expected === $actual) {
        $passed++;
        echo "[PASS] $label\n";
    } else {
        $failed++;
        echo "[FAIL] $label (Expected: " . var_export($expected, true) . ", Actual: " . var_export($actual, true) . ")\n";
    }
}

echo "=== SETUP TEST DATABASE (siakad_akademik_test) ===\n";
$rootPdo = new PDO('mysql:host=127.0.0.1;port=3306;charset=utf8mb4', 'root', '', [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
]);
$sqlFile = file_get_contents($rootDir . '/database/siakad_akademik.sql');
$testSql = str_replace('`siakad_akademik`', '`siakad_akademik_test`', $sqlFile);
$rootPdo->exec($testSql);

$testPdo = new PDO('mysql:host=127.0.0.1;port=3306;dbname=siakad_akademik_test;charset=utf8mb4', 'root', '', [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false,
]);
Database::setConnection($testPdo);

// 1. Verifikasi 18 tabel (13 SIAKAD + 5 LMS E-Learning) & data seed
$tables = $testPdo->query('SHOW TABLES')->fetchAll(PDO::FETCH_COLUMN);
assertEquals(18, count($tables), 'Skema database memiliki tepat 18 tabel (SIAKAD + LMS)');
$expectedTables = [
    'academic_years', 'attendance', 'class_schedules', 'courses',
    'elearning_assignments', 'elearning_discussions', 'elearning_materials', 'elearning_sessions', 'elearning_submissions',
    'grades', 'krs', 'krs_details', 'lecturers', 'roles', 'rooms', 'students', 'study_programs', 'users',
];
sort($tables);
assertEquals($expectedTables, $tables, 'Nama seluruh 18 tabel sesuai rancangan');

// 2. Uji Autentikasi 3 Portal Login Terpisah & Penolakan Lintas Portal
$_SESSION = [];
$authAdmin = Auth::attempt('admin', 'qwerty', ['admin_akademik']);
assertTrue($authAdmin['ok'] && $authAdmin['user']['role_name'] === 'admin_akademik', 'Portal Admin menerima akun Admin Akademik');
$authAdminWrongPortal = Auth::attempt('admin', 'qwerty', ['mahasiswa']);
assertTrue(!$authAdminWrongPortal['ok'], 'Portal Mahasiswa menolak akun Admin Akademik (isolasi 3 login)');
$authKaprodi = Auth::attempt('kaprodi_ti', 'qwerty', ['dosen', 'kaprodi']);
assertTrue($authKaprodi['ok'] && $authKaprodi['user']['role_name'] === 'kaprodi', 'Portal Dosen menerima akun Kaprodi TI');
$authDosen = Auth::attempt('dosen1', 'qwerty', ['dosen', 'kaprodi']);
assertTrue($authDosen['ok'] && $authDosen['user']['role_name'] === 'dosen', 'Portal Dosen menerima akun Dosen');
$authDosenWrongPortal = Auth::attempt('dosen1', 'qwerty', ['admin_akademik']);
assertTrue(!$authDosenWrongPortal['ok'], 'Portal Admin menolak akun Dosen (isolasi 3 login)');
$authMhs = Auth::attempt('202401001', 'qwerty', ['mahasiswa']);
assertTrue($authMhs['ok'] && $authMhs['user']['role_name'] === 'mahasiswa', 'Portal Mahasiswa menerima NIM Mahasiswa');
$authMhsWrongPortal = Auth::attempt('202401001', 'qwerty', ['dosen', 'kaprodi']);
assertTrue(!$authMhsWrongPortal['ok'], 'Portal Dosen menolak akun Mahasiswa (isolasi 3 login)');
$authWrong = Auth::attempt('admin', 'salah_password', ['admin_akademik']);
assertTrue(!$authWrong['ok'], 'Login dengan password salah ditolak');

// 3. Uji ScheduleService (Deteksi Bentrok Ruangan, Dosen, dan Kuota)
$schSvc = new ScheduleService();
// Schedule 16 ada di TA=5, Course=10, Lecturer=4, Room=1, Senin 08:00-10:30
$conflictRoom = $schSvc->validateSchedule(5, 11, 5, 1, 'B', 'Senin', '09:00', '11:00', 30);
assertTrue(!$conflictRoom['ok'] && str_contains(implode(' ', $conflictRoom['errors']), 'Bentrok ruangan'), 'ScheduleService menolak bentrok ruangan');
$conflictLec = $schSvc->validateSchedule(5, 11, 4, 2, 'B', 'Senin', '08:30', '10:00', 30);
assertTrue(!$conflictLec['ok'] && str_contains(implode(' ', $conflictLec['errors']), 'Bentrok jadwal dosen'), 'ScheduleService menolak bentrok jadwal dosen');
$overQuota = $schSvc->validateSchedule(5, 11, 5, 3, 'B', 'Sabtu', '08:00', '10:00', 80); // Room 3 kapasitas 40
assertTrue(!$overQuota['ok'] && str_contains(implode(' ', $overQuota['errors']), 'kapasitas ruang'), 'ScheduleService menolak kuota melebihi kapasitas ruangan');
$validSch = $schSvc->validateSchedule(5, 11, 5, 3, 'B', 'Sabtu', '08:00', '10:30', 35);
assertTrue($validSch['ok'], 'ScheduleService menerima jadwal bebas bentrok');

// 4. Uji AcademicGradeService (Rumus, Huruf Mutu, KHS, Transkrip, Retake)
$gradeSvc = new AcademicGradeService();
$calcA = $gradeSvc->calculateFinalScore(90, 88, 86, 90); // 18 + 13.2 + 25.8 + 31.5 = 88.5
assertEquals(88.5, $calcA['numeric'], 'Perhitungan nilai akhir bobot 20/15/30/35 akurat');
assertEquals('A', $calcA['letter'], 'Konversi nilai >= 85 menjadi huruf A');
assertEquals(4.00, $calcA['point'], 'Konversi huruf A menjadi bobot 4.00');

$calcC = $gradeSvc->calculateFinalScore(60, 55, 58, 56); // 12 + 8.25 + 17.4 + 19.6 = 57.25
assertEquals('C', $calcC['letter'], 'Konversi nilai 57.25 menjadi huruf C');
assertEquals(24, $gradeSvc->maxCreditsFromIps(3.50), 'Batas SKS untuk IPS >= 3.00 adalah 24 SKS');
assertEquals(16, $gradeSvc->maxCreditsFromIps(1.85), 'Batas SKS untuk IPS < 2.00 adalah 16 SKS');

$khsAhmad = $gradeSvc->getKhsData(1, 1); // Student 1 TA 1: IF101(4.0*3=12) + IF102(3.7*3=11.1) + IF103(3.3*3=9.9) = 33 / 9 = 3.67
assertEquals(9, $khsAhmad['total_credits'], 'KHS Ahmad TA 1 memiliki total 9 SKS');
assertEquals(3.67, $khsAhmad['ips'], 'IPS Ahmad TA 1 akurat (3.67)');

$trAhmad = $gradeSvc->getTranscriptData(1);
assertEquals(27, $trAhmad['total_credits'], 'Transkrip Ahmad memiliki 27 SKS kumulatif lintas 4 semester');
assertTrue($trAhmad['ipk'] > 3.70, 'IPK Ahmad terhitung akurat (' . $trAhmad['ipk'] . ')');

// 5. Uji Integrasi Transaksi End-to-End: KRS -> Validasi -> Nilai -> KHS -> PDF & Excel
$krsSvc = new KrsService($gradeSvc);
// Ahmad (student_id=1) mencoba mengambil SI301 (schedule_id=25) yg prasyaratnya SI201 belum diambil -> harus ditolak
$failPrereq = $krsSvc->addCourseToKrs(1, 5, 25, true);
assertTrue(!$failPrereq['ok'] && str_contains($failPrereq['message'], 'Prasyarat'), 'KRS menolak mata kuliah jika prasyarat belum lulus');

// Ahmad (student_id=1) mengambil IF503 (schedule_id=18, Selasa 08:00-10:30, prasyarat IF402 sudah lulus A-) -> harus berhasil
$addOk = $krsSvc->addCourseToKrs(1, 5, 18, true);
assertTrue($addOk['ok'], 'KRS menerima mata kuliah yang memenuhi prasyarat & bebas bentrok');

$krsAfterAdd = $krsSvc->getOrCreateKrs(1, 5);
assertEquals(9, (int) $krsAfterAdd['total_credits'], 'Total SKS pada tabel krs otomatis bertambah menjadi 9 SKS');

// Ahmad mengajukan KRS -> status menjadi submitted
$subOk = $krsSvc->submitKrs(1, (int) $krsAfterAdd['id']);
assertTrue($subOk['ok'], 'Mahasiswa berhasil mengajukan KRS (submitted)');

// Dosen Wali (user_id=5) memvalidasi -> approved
$valOk = $krsSvc->validateKrs((int) $krsAfterAdd['id'], 'approved', 'Disetujui dalam uji integrasi', 5);
assertTrue($valOk['ok'], 'Dosen Wali berhasil menyetujui KRS (approved)');

// Dosen menginput & memfinalisasi nilai untuk KRS detail baru milik Ahmad
$details = $krsSvc->getKrsDetails((int) $krsAfterAdd['id']);
$targetDetailId = null;
foreach ($details as $d) {
    if ((int) $d['class_schedule_id'] === 18) {
        $targetDetailId = (int) $d['krs_detail_id'];
        break;
    }
}
assertTrue($targetDetailId !== null, 'Detail KRS untuk IF503 ditemukan setelah approved');

$saveGradeRes = $gradeSvc->saveClassGrades(18, [
    $targetDetailId => ['assignment_score' => 90, 'quiz_score' => 90, 'midterm_score' => 88, 'final_score' => 92],
], 9, true, false);
assertEquals(1, $saveGradeRes['updated'], 'Nilai mahasiswa baru berhasil disimpan dan difinalisasi');

// Pastikan nilai final terkunci jika non-admin mencoba menimpa ulang
$lockedRes = $gradeSvc->saveClassGrades(18, [
    $targetDetailId => ['assignment_score' => 50, 'quiz_score' => 50, 'midterm_score' => 50, 'final_score' => 50],
], 9, false, false);
assertEquals(1, $lockedRes['skipped_locked'], 'Nilai yang sudah difinalisasi terkunci dari overwrite non-admin');

// Pastikan KHS semester aktif sekarang memuat nilai baru tersebut
$khsActive = $gradeSvc->getKhsData(1, 5);
assertEquals(9, $khsActive['total_credits'], 'KHS semester aktif Ahmad memuat 9 SKS dari KRS approved');
assertEquals(4.00, $khsActive['ips'], 'IPS semester aktif terhitung dari nilai IF503 (A = 4.00)');

// 6. Uji Ekspor PDF (Dompdf) dan Excel (.xlsx)
$khsHtml = View::render('reports/pdf_khs', [
    'student' => [
        'nim' => '202401001', 'full_name' => 'Ahmad Rizky Pratama', 'degree_level' => 'S1',
        'prodi_name' => 'Teknik Informatika', 'faculty' => 'Fakultas Ilmu Komputer',
        'advisor_name' => 'Budi Santoso, M.Kom.', 'advisor_nidn' => '0518058801', 'kaprodi_name' => 'Dr. Hendra Wijaya, M.Kom.',
    ],
    'selectedYear' => ['name' => 'Tahun Akademik 2026/2027 Ganjil'],
    'khs' => $khsActive,
    'transcript' => $gradeSvc->getTranscriptData(1),
], null);
$pdfBytes = PdfExporter::renderBinary($khsHtml);
assertTrue(str_starts_with($pdfBytes, '%PDF-') && strlen($pdfBytes) > 2000, 'Ekspor PDF KHS menghasilkan dokumen PDF valid (' . strlen($pdfBytes) . ' bytes)');

$xlsxBytes = ExcelExporter::buildXlsxBytes(
    'KHS Test',
    ['Kode MK', 'Nama MK', 'SKS', 'Nilai', 'Huruf'],
    [['IF503', 'Keamanan Informasi dan Siber', 3, 90.30, 'A']],
    ['KHS TEST']
);
assertTrue(str_starts_with($xlsxBytes, 'PK') && strlen($xlsxBytes) > 1000, 'Ekspor Excel menghasilkan arsip OOXML .xlsx valid (' . strlen($xlsxBytes) . ' bytes)');

// 7. Uji DashboardService untuk ke-4 role
$dashSvc = new DashboardService($gradeSvc);
$dAdmin = $dashSvc->getDashboardData(['role_name' => 'admin_akademik']);
assertTrue($dAdmin['counts']['students_active'] >= 10, 'Dashboard Admin menampilkan jumlah mahasiswa aktif dari DB');
$dKaprodi = $dashSvc->getDashboardData(['role_name' => 'kaprodi', 'head_study_program_id' => 1]);
assertTrue($dKaprodi['counts']['students'] >= 5, 'Dashboard Kaprodi memfilter data mahasiswa prodi TI');
$dDosen = $dashSvc->getDashboardData(['role_name' => 'dosen', 'lecturer_id' => 4]);
assertTrue(count($dDosen['classes']) >= 3, 'Dashboard Dosen menampilkan kelas yang diampu');
$dMhs = $dashSvc->getDashboardData(['role_name' => 'mahasiswa', 'student_id' => 1]);
assertTrue($dMhs['transcript']['ipk'] > 0, 'Dashboard Mahasiswa menampilkan IPK aktual');

// 8. Uji LMS E-Learning Service (Kunci Jadwal, Parser YouTube 022_portalN, Waktu Tambahan Tugas)
$elSvc = new ElearningService();
$strictSched = ['day_of_week' => 'Senin', 'start_time' => '08:00:00', 'end_time' => '10:30:00', 'elearning_open_anytime' => 0];
$mhsUser = ['role_name' => 'mahasiswa', 'student_id' => 2];
$dosenUser = ['role_name' => 'dosen', 'lecturer_id' => 4];
$inSlot = $elSvc->checkScheduleAccess($strictSched, $mhsUser, new DateTimeImmutable('2026-12-14 09:00:00')); // Senin 09:00
assertTrue($inSlot['allowed'] && $inSlot['is_in_schedule'], 'Mahasiswa diizinkan masuk E-Learning saat Hari & Jam sesuai jadwal');
$outSlot = $elSvc->checkScheduleAccess($strictSched, $mhsUser, new DateTimeImmutable('2026-12-15 15:00:00')); // Selasa 15:00
assertTrue(!$outSlot['allowed'], 'Mahasiswa ditolak masuk kelas terkunci di luar Hari & Jam jadwal');
$dosenOutSlot = $elSvc->checkScheduleAccess($strictSched, $dosenUser, new DateTimeImmutable('2026-12-15 15:00:00'));
assertTrue($dosenOutSlot['allowed'], 'Dosen selalu dapat masuk E-Learning kapan saja untuk kelola materi & nilai');

$yt1 = $elSvc->parseVideoUrl('https://www.youtube.com/watch?v=dQw4w9WgXcQ');
$yt2 = $elSvc->parseVideoUrl('https://youtu.be/dQw4w9WgXcQ');
$yt3 = $elSvc->parseVideoUrl('https://www.youtube.com/shorts/dQw4w9WgXcQ');
assertTrue($yt1['type'] === 'youtube' && $yt2['embed'] === 'https://www.youtube.com/embed/dQw4w9WgXcQ' && $yt3['type'] === 'youtube', 'Parser YouTube mendukung watch, youtu.be, dan shorts (pola 022_portalN)');

$asgExt = ['deadline_at' => '2026-12-10 23:59:00', 'extended_deadline_at' => '2026-12-20 23:59:00'];
$extStatus = $elSvc->getAssignmentTimeStatus($asgExt, new DateTimeImmutable('2026-12-15 12:00:00'));
assertTrue($extStatus['is_open'] && $extStatus['in_extension_window'], 'Tugas tetap terbuka selama masa Waktu Tambahan dari Dosen');
$expiredStatus = $elSvc->getAssignmentTimeStatus($asgExt, new DateTimeImmutable('2026-12-21 00:05:00'));
assertTrue(!$expiredStatus['is_open'], 'Tugas otomatis tertutup setelah Waktu Tambahan berakhir');

$matCount = (int) $testPdo->query('SELECT COUNT(*) FROM elearning_materials WHERE class_schedule_id = 16')->fetchColumn();
assertTrue($matCount >= 4, 'Data seed materi (PDF, Word, Excel, Video) tersedia pada kelas IF501');
$discCount = (int) $testPdo->query('SELECT COUNT(*) FROM elearning_discussions WHERE class_schedule_id = 16')->fetchColumn();
assertTrue($discCount >= 2, 'Data seed tanggapan diskusi mahasiswa (konsep UT) tersedia');

echo "\n=== RINGKASAN UJI FUNGSIONAL & INTEGRASI ===\n";
echo "Total Lulus (PASS): $passed\n";
echo "Total Gagal (FAIL): $failed\n";

exit($failed > 0 ? 1 : 0);
