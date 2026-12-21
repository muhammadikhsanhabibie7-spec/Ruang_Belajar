<?php

declare(strict_types=1);

/**
 * HTTP Black Box Test Suite against live PHP web server (using siakad_akademik_test DB).
 */

$baseUrl = rtrim($argv[1] ?? 'http://127.0.0.1:18080', '/');
$passed = 0;
$failed = 0;

function check(bool $cond, string $label, ?array $res = null): void
{
    global $passed, $failed;
    if ($cond) {
        $passed++;
        echo "[PASS] $label\n";
    } else {
        $failed++;
        $diag = $res ? " [HTTP {$res['status']} URL={$res['effective_url']} LEN=" . strlen($res['body']) . " HEAD=" . substr(preg_replace('/\s+/', ' ', strip_tags($res['body'])), 0, 160) . "]" : '';
        echo "[FAIL] $label$diag\n";
    }
}

class HttpClient
{
    private string $cookieFile;
    private string $baseUrl;

    public function __construct(string $baseUrl)
    {
        $this->baseUrl = $baseUrl;
        $this->cookieFile = tempnam(sys_get_temp_dir(), 'siakad_cookie_');
    }

    public function __destruct()
    {
        @unlink($this->cookieFile);
    }

    public function resetSession(): void
    {
        file_put_contents($this->cookieFile, '');
    }

    public function request(string $method, string $path, array $postData = [], bool $follow = true): array
    {
        $ch = curl_init($this->baseUrl . $path);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HEADER => true,
            CURLOPT_FOLLOWLOCATION => $follow,
            CURLOPT_MAXREDIRS => 5,
            CURLOPT_COOKIEJAR => $this->cookieFile,
            CURLOPT_COOKIEFILE => $this->cookieFile,
            CURLOPT_TIMEOUT => 15,
        ]);
        if ($method === 'POST') {
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($postData));
        }

        $raw = (string) curl_exec($ch);
        $info = curl_getinfo($ch);
        curl_close($ch);

        $headerSize = (int) ($info['header_size'] ?? 0);
        return [
            'status' => (int) ($info['http_code'] ?? 0),
            'content_type' => (string) ($info['content_type'] ?? ''),
            'effective_url' => (string) ($info['url'] ?? ''),
            'headers' => substr($raw, 0, $headerSize),
            'body' => substr($raw, $headerSize),
        ];
    }

    public function extractCsrf(string $html): string
    {
        if (preg_match('/name="_csrf_token"\s+value="([^"]+)"/', $html, $m)) {
            return $m[1];
        }
        return '';
    }

    public function login(string $identifier, string $password): array
    {
        $this->resetSession();
        $loginPage = $this->request('GET', '/login');
        $csrf = $this->extractCsrf($loginPage['body']);
        return $this->request('POST', '/login', [
            '_csrf_token' => $csrf,
            'identifier' => $identifier,
            'password' => $password,
        ]);
    }
}

$client = new HttpClient($baseUrl);

function noPhpErrors(array $res): bool
{
    return !preg_match('/(Warning|Fatal error|Parse error|Uncaught|Notice|Deprecated):/i', $res['body']);
}

// 1. Unauthenticated redirect & Registration Page
$anonDash = $client->request('GET', '/dashboard', [], false);
check($anonDash['status'] === 302 && str_contains($anonDash['headers'], '/login'), 'Akses /dashboard tanpa login diarahkan ke /login', $anonDash);

$loginView = $client->request('GET', '/login');
check($loginView['status'] === 200 && str_contains($loginView['body'], '/register') && !str_contains($loginView['body'], 'Akun Simulasi Demo'), 'Halaman Login menampilkan tombol Registrasi & bebas kotak demo simulasi', $loginView);

$regPage = $client->request('GET', '/register');
check($regPage['status'] === 200 && noPhpErrors($regPage) && str_contains($regPage['body'], 'Buat Akun Baru'), 'Halaman Registrasi /register dapat diakses (HTTP 200)', $regPage);

$regCsrf = $client->extractCsrf($regPage['body']);
$regSubmit = $client->request('POST', '/register', [
    '_csrf_token' => $regCsrf,
    'role_type' => 'mahasiswa',
    'study_program_id' => '1',
    'identity_number' => '202699001',
    'username' => '202699001',
    'full_name' => 'Test User Registrasi Baru',
    'email' => 'test.reg@mhs.lp3ijakarta.ac.id',
    'entry_year' => '2026',
    'password' => 'secret123',
    'confirm_password' => 'secret123',
]);
check($regSubmit['status'] === 200 && str_contains($regSubmit['effective_url'], '/login') && str_contains($regSubmit['body'], 'Registrasi akun berhasil'), 'POST /register membuat akun Mahasiswa baru & redirect ke /login', $regSubmit);

$loginNewUser = $client->login('202699001', 'secret123');
check($loginNewUser['status'] === 200 && noPhpErrors($loginNewUser) && str_contains($loginNewUser['body'], 'Test User Registrasi Baru'), 'User baru Mahasiswa hasil registrasi langsung berhasil login ke Dashboard', $loginNewUser);
$client->resetSession();

$regPageDosen = $client->request('GET', '/register');
$regCsrfDosen = $client->extractCsrf($regPageDosen['body']);
$regSubmitDosen = $client->request('POST', '/register', [
    '_csrf_token' => $regCsrfDosen,
    'role_type' => 'dosen',
    'study_program_id' => '1',
    'identity_number' => '0599887766',
    'username' => 'dosen_reg_baru',
    'full_name' => 'Dr. Test Dosen Registrasi',
    'email' => 'dosen.reg@lp3ijakarta.ac.id',
    'entry_year' => '2026',
    'password' => 'secret123',
    'confirm_password' => 'secret123',
]);
check($regSubmitDosen['status'] === 200 && str_contains($regSubmitDosen['effective_url'], '/login') && str_contains($regSubmitDosen['body'], 'Registrasi akun berhasil'), 'POST /register membuat akun Dosen baru & redirect ke /login', $regSubmitDosen);

$loginNewDosenByNidn = $client->login('0599887766', 'secret123');
check($loginNewDosenByNidn['status'] === 200 && noPhpErrors($loginNewDosenByNidn) && str_contains($loginNewDosenByNidn['body'], 'Dr. Test Dosen Registrasi'), 'User baru Dosen hasil registrasi dapat login menggunakan NIDN ke Dashboard', $loginNewDosenByNidn);
$client->resetSession();

// Sticky old('identifier') check on failed login
$badLogin = $client->login('kaprodi_ti', 'wrongpass123');
check($badLogin['status'] === 200 && str_contains($badLogin['body'], 'value="kaprodi_ti"'), 'Gagal login mempertahankan nilai old(identifier) pada form', $badLogin);
$client->resetSession();

// 2. Admin login (username & email) + all admin endpoints + create room CRUD
$resAdminEmail = $client->login('admin@lp3ijakarta.ac.id', 'qwerty');
check($resAdminEmail['status'] === 200 && noPhpErrors($resAdminEmail) && str_contains($resAdminEmail['body'], 'Sebaran Mahasiswa per Program Studi'), 'Login Admin via Email berhasil membuka Dashboard Admin', $resAdminEmail);
$resAdmin = $client->login('admin', 'qwerty');
check($resAdmin['status'] === 200 && noPhpErrors($resAdmin) && str_contains($resAdmin['body'], 'Sebaran Mahasiswa per Program Studi'), 'Login Admin Akademik membuka Dashboard Admin tanpa error PHP', $resAdmin);

foreach (['/students', '/students/1', '/students/create', '/students/1/edit', '/lecturers', '/lecturers/4', '/lecturers/create', '/study-programs', '/study-programs/create', '/courses', '/courses/create', '/rooms', '/rooms/create', '/academic-years', '/academic-years/create', '/schedules', '/schedules/create', '/krs-validation', '/krs-validation/14', '/attendance', '/attendance/class/16/recap', '/grades', '/grades/class/16', '/reports/khs', '/reports/transcript', '/reports/academic-summary', '/profile'] as $route) {
    $r = $client->request('GET', $route);
    check($r['status'] === 200 && noPhpErrors($r), "Admin dapat mengakses $route (HTTP 200, bersih dari warning/error)", $r);
}

// Create room via POST
$roomForm = $client->request('GET', '/rooms/create');
$csrfRoom = $client->extractCsrf($roomForm['body']);
$roomPost = $client->request('POST', '/rooms', [
    '_csrf_token' => $csrfRoom,
    'code' => 'R.UJI99',
    'name' => 'Ruang Pengujian HTTP',
    'building' => 'Gedung FIK',
    'floor' => '2',
    'capacity' => '45',
    'room_type' => 'Teori',
    'facilities' => 'Proyektor',
    'is_active' => '1',
]);
check($roomPost['status'] === 200 && str_contains($roomPost['body'], 'R.UJI99'), 'Admin berhasil membuat Ruang baru via HTTP POST', $roomPost);

// 3. Kaprodi login (username & NIDN)
$resKaprodiNidn = $client->login('0514088101', 'qwerty');
check($resKaprodiNidn['status'] === 200 && noPhpErrors($resKaprodiNidn) && str_contains($resKaprodiNidn['body'], 'Distribusi Nilai Huruf Program Studi'), 'Login Kaprodi TI via NIDN membuka Dashboard Kaprodi', $resKaprodiNidn);
$resKaprodi = $client->login('kaprodi_ti', 'qwerty');
check($resKaprodi['status'] === 200 && noPhpErrors($resKaprodi) && str_contains($resKaprodi['body'], 'Distribusi Nilai Huruf Program Studi'), 'Login Kaprodi TI membuka Dashboard Kaprodi tanpa error PHP', $resKaprodi);
$kaprodiReport = $client->request('GET', '/reports/academic-summary');
check($kaprodiReport['status'] === 200 && noPhpErrors($kaprodiReport) && str_contains($kaprodiReport['body'], '202401001'), 'Kaprodi dapat melihat Rekap Akademik mahasiswa Prodi', $kaprodiReport);

// 4. Dosen login (email & username) + Input Presensi + Export Excel Nilai
$resDosenEmail = $client->login('budi.santoso@lp3ijakarta.ac.id', 'qwerty');
check($resDosenEmail['status'] === 200 && noPhpErrors($resDosenEmail) && str_contains($resDosenEmail['body'], 'Jadwal Mengajar Semester Aktif'), 'Login Dosen via Email membuka Dashboard Dosen', $resDosenEmail);
$resDosen = $client->login('dosen1', 'qwerty');
check($resDosen['status'] === 200 && noPhpErrors($resDosen) && str_contains($resDosen['body'], 'Jadwal Mengajar Semester Aktif'), 'Login Dosen membuka Dashboard Dosen tanpa error PHP', $resDosen);
$attPage = $client->request('GET', '/attendance/class/16?meeting=5');
check($attPage['status'] === 200 && noPhpErrors($attPage) && str_contains($attPage['body'], '202401002'), 'Dosen dapat membuka form presensi kelas yang diampu', $attPage);
$gradeExcel = $client->request('GET', '/grades/class/16/excel');
check($gradeExcel['status'] === 200 && str_starts_with($gradeExcel['body'], 'PK'), 'Dosen dapat mengunduh Daftar Nilai Excel (.xlsx)');

// 5. Mahasiswa login + RBAC blocking + CSRF check + KRS + PDF/Excel KHS & Transcript
$resMhs = $client->login('202401002', 'qwerty');
check($resMhs['status'] === 200 && noPhpErrors($resMhs) && str_contains($resMhs['body'], 'Grafik Perkembangan IPS'), 'Login Mahasiswa membuka Dashboard Mahasiswa tanpa error PHP', $resMhs);

// RBAC Negative Checks
$mhsStudents = $client->request('GET', '/students');
check($mhsStudents['status'] === 403, 'RBAC memblokir Mahasiswa mengakses /students (HTTP 403)', $mhsStudents);
$mhsGrades = $client->request('GET', '/grades');
check($mhsGrades['status'] === 403, 'RBAC memblokir Mahasiswa mengakses /grades (HTTP 403)', $mhsGrades);

// CSRF Negative Check
$badCsrf = $client->request('POST', '/profile/password', [
    '_csrf_token' => 'invalid_token_123',
    'current_password' => 'qwerty',
    'new_password' => 'abcdef',
    'confirm_password' => 'abcdef',
], false);
check($badCsrf['status'] === 419, 'CSRF protection menolak POST tanpa token valid (HTTP 419)', $badCsrf);

// Mahasiswa pages
foreach (['/krs', '/schedules', '/courses', '/attendance', '/reports/khs', '/reports/transcript', '/profile'] as $mRoute) {
    $mr = $client->request('GET', $mRoute);
    check($mr['status'] === 200 && noPhpErrors($mr), "Mahasiswa dapat mengakses $mRoute (HTTP 200, bersih dari error)", $mr);
}

// PDF & Excel Downloads for Mahasiswa
$krsPdf = $client->request('GET', '/krs/pdf');
check($krsPdf['status'] === 200 && str_starts_with($krsPdf['body'], '%PDF-'), 'Mahasiswa dapat mengunduh PDF KRS resmi');
$khsPdf = $client->request('GET', '/reports/khs/pdf?academic_year_id=4');
check($khsPdf['status'] === 200 && str_starts_with($khsPdf['body'], '%PDF-'), 'Mahasiswa dapat mengunduh PDF KHS resmi');
$khsXlsx = $client->request('GET', '/reports/khs/excel?academic_year_id=4');
check($khsXlsx['status'] === 200 && str_starts_with($khsXlsx['body'], 'PK'), 'Mahasiswa dapat mengunduh Excel KHS (.xlsx)');
$trPdf = $client->request('GET', '/reports/transcript/pdf');
check($trPdf['status'] === 200 && str_starts_with($trPdf['body'], '%PDF-'), 'Mahasiswa dapat mengunduh PDF Transkrip Nilai resmi');
$trXlsx = $client->request('GET', '/reports/transcript/excel');
check($trXlsx['status'] === 200 && str_starts_with($trXlsx['body'], 'PK'), 'Mahasiswa dapat mengunduh Excel Transkrip Nilai (.xlsx)');

echo "\n=== RINGKASAN HTTP BLACK BOX TESTING ===\n";
echo "Total Lulus (PASS): $passed\n";
echo "Total Gagal (FAIL): $failed\n";

exit($failed > 0 ? 1 : 0);
