<?php
/**
 * Ruang Belajar — Kodland-Style Interactive Step-by-Step Multi-POV Showcase
 * Menampilkan 1 Video Reel terpadu (POV 1 Online Screen-Share + PiP Webcam -> POV 2 Offline Kelas -> POV 3 Hybrid Lab)
 * yang tersinkronisasi penuh dengan panel teks STEP 1/3, STEP 2/3, STEP 3/3 + sentuhan dekorasi Natal Desember!
 *
 * Parameter opsional sebelum include:
 *   $reelId      (string) Unique DOM id, default 'rbMainReel'
 *   $reelContext (string) Label jurusan/konteks, misal 'Teknik Informatika' atau 'Ruang Belajar'
 *   $reelPoster  (string) Path poster relatif assets/, default 'images/majors/ti.jpg'
 *   $reelProdiId (int|null) Opsional ID prodi untuk pre-select link Free Trial & Beli Paket
 */
$reelId      = preg_replace('/[^a-zA-Z0-9_-]/', '', (string) ($reelId ?? 'rbMainReel'));
$reelContext = (string) ($reelContext ?? 'Ruang Belajar');
$reelPoster  = (string) ($reelPoster ?? 'images/majors/ti.jpg');
$reelProdiId = isset($reelProdiId) ? (int) $reelProdiId : 0;

$trialHref = $reelProdiId > 0 ? url('/trial?prodi=' . $reelProdiId) : url('/trial');
$buyHref   = $reelProdiId > 0 ? url('/beli-paket?prodi=' . $reelProdiId) : url('/beli-paket');
$currLang  = \App\Core\Lang::current();

$headlineCopy = match ($currLang) {
    'en' => [
        'pre' => 'Start with a',
        'pill' => 'free trial lesson',
        'post' => 'to see how it works',
        'cta' => 'Try now — Free Trial',
        'sub_cta' => 'Or grab Christmas Promo up to 35% OFF',
        'steps' => [
            [
                'label' => 'STEP 1 / 3',
                'tag' => 'Online 1-on-1 Live',
                'title' => 'Explore UP SKILLING through live practice',
                'desc' => 'Your tutor explains practical UP SKILLING topics while screen-sharing live code, workflows, or case studies. Two-way webcam interaction helps you practice step-by-step and master every skill with confidence.',
            ],
            [
                'label' => 'STEP 2 / 3',
                'tag' => 'Offline Classroom',
                'title' => 'Experience interactive face-to-face classes',
                'desc' => 'Prefer learning in person? Join our engaging offline classroom sessions with industry practitioners — practice hands-on, discuss real cases, and build job-ready competence together.',
            ],
            [
                'label' => 'STEP 3 / 3',
                'tag' => 'Hybrid Project & LMS',
                'title' => 'Complete Practical Tasks & Unlock Digital Certificate',
                'desc' => 'Work on Practical Assignments and your Final Project directly alongside your tutor. Enroll to instantly unlock 8–12 session LMS modules, 24/7 recorded replays, portfolio showcase, and verified PDF certificates.',
            ],
        ],
    ],
    'ja' => [
        'pre' => 'まずは',
        'pill' => '無料体験レッスン',
        'post' => 'で学習の流れを体験しよう',
        'cta' => '今すぐ無料体験を予約',
        'sub_cta' => 'クリスマス限定35%OFFプランを見る',
        'steps' => [
            [
                'label' => 'STEP 1 / 3',
                'tag' => 'オンライン実践指導',
                'title' => '画面共有と実践でスキルを分かりやすく学ぶ',
                'desc' => '専任チューターがコードや実務演習を画面共有しながらリアルタイムで解説。双方向ウェブカメラで疑問点をその場で解消できます。',
            ],
            [
                'label' => 'STEP 2 / 3',
                'tag' => '対面ワークショップ授業',
                'title' => '教室での活気ある対面レッスンも選択可能',
                'desc' => 'ホワイトボードを使った実践演習や活発なディスカッションを通じて、現場で使える実践スキルを仲間・講師と徹底強化できます。',
            ],
            [
                'label' => 'STEP 3 / 3',
                'tag' => '最終プロジェクト＆LMS',
                'title' => '実践課題・最終プロジェクトとデジタル修了証',
                'desc' => '毎回の実践課題やポートフォリオ制作に加え、8〜12回分のLMS教材・録画アーカイブ・デジタルPDF修了証がすべて利用可能になります。',
            ],
        ],
    ],
    'ms' => [
        'pre' => 'Mulakan dengan',
        'pill' => 'sesi percubaan percuma',
        'post' => 'untuk lihat cara belajarnya',
        'cta' => 'Cuba Percuma Sekarang',
        'sub_cta' => 'Atau rebut Promosi Krismas jimat 35%',
        'steps' => [
            [
                'label' => 'STEP 1 / 3',
                'tag' => 'Kelas Dalam Talian',
                'title' => 'Kuasai kemahiran melalui latihan secara langsung',
                'desc' => 'Tutor menerangkan kemahiran UP SKILLING sambil berkongsi skrin kod, analisis dan kajian kes secara langsung dengan interaksi kamera 2 hala.',
            ],
            [
                'label' => 'STEP 2 / 3',
                'tag' => 'Kelas Bersemuka',
                'title' => 'Alami suasana pembelajaran dalam kelas (Offline)',
                'desc' => 'Sertai sesi bersemuka yang aktif bersama tutor praktisi industri — latihan praktikal, perbincangan kes sebenar dan bimbingan terus.',
            ],
            [
                'label' => 'STEP 3 / 3',
                'tag' => 'Projek Akhir & Portal LMS',
                'title' => 'Tugasan praktikal, Projek Akhir & Sijil Digital',
                'desc' => 'Bimbingan tugasan praktikal hingga projek akhir portfolio, lengkap dengan akses 8–12 modul LMS, rakaman sesi 24/7 dan sijil digital PDF rasmi.',
            ],
        ],
    ],
    default => [
        'pre' => 'Mulai dengan',
        'pill' => 'coba gratis 1 sesi',
        'post' => 'untuk melihat cara kerjanya',
        'cta' => 'Coba Gratis Sekarang',
        'sub_cta' => 'Atau klaim Promo Natal Hemat s.d. 35%',
        'steps' => [
            [
                'label' => 'STEP 1 / 3',
                'tag' => 'Online 1-on-1 Live',
                'title' => 'Eksplorasi materi lewat praktik langsung',
                'desc' => 'Tutor menjelaskan materi UP SKILLING sambil langsung berbagi layar (screen-share) dan mempraktikkan kode, analisis, atau studi kasus bersama kamu. Interaksi 2 arah lewat webcam bikin skill langsung dikuasai.',
            ],
            [
                'label' => 'STEP 2 / 3',
                'tag' => 'Offline Ruang Kelas',
                'title' => 'Rasakan serunya belajar tatap muka di kelas',
                'desc' => 'Lebih suka belajar langsung? Ikuti sesi tatap muka (offline) di ruang kelas bersama tutor & mentor praktisi — praktik langsung, diskusi interaktif, dan bedah studi kasus dunia kerja secara nyata.',
            ],
            [
                'label' => 'STEP 3 / 3',
                'tag' => 'Hybrid Proyek & LMS',
                'title' => 'Kerjakan Tugas Mandiri, Proyek Akhir & Raih Sertifikat',
                'desc' => 'Dampingi langsung pengerjaan Tugas Mandiri per pertemuan hingga Proyek Akhir portofolio. Aktifkan kursus untuk membuka modul 8–12 sesi LMS, rekaman kelas 24/7, dan Sertifikat Digital PDF resmi.',
            ],
        ],
    ],
};
?>

<style>
.rb-kodland-step-box {
    position: relative;
    background: transparent;
    border: 0;
    border-radius: 0;
    padding: 16px 0 8px;
    box-shadow: none;
    overflow: visible;
}
/* Subtle festive decorative 3D-feel star in top-right (Kodland signature!) */
.rb-step-star-decor {
    position: absolute;
    top: -6px;
    right: 6px;
    width: 68px;
    height: 68px;
    pointer-events: none;
    filter: drop-shadow(0 12px 18px rgba(220, 38, 38, 0.28));
    animation: rbFloatSlow 5.4s ease-in-out infinite;
    z-index: 1;
}
.rb-step-pine-decor {
    display: none;
}

.rb-kodland-headline {
    position: relative;
    z-index: 2;
    font-family: "DM Sans", system-ui, sans-serif !important;
    font-size: clamp(1.85rem, 3.6vw, 2.85rem);
    font-weight: 800;
    line-height: 1.24;
    color: #18181b;
    letter-spacing: -0.02em;
    max-width: 780px;
    margin: 0 auto 42px;
    text-align: center;
}
.rb-script-pill {
    display: inline-block;
    background: linear-gradient(135deg, #ec4899 0%, #dc2626 100%);
    color: #ffffff;
    font-family: "Playfair Display", Georgia, serif;
    font-style: italic;
    font-weight: 800;
    padding: 2px 20px 6px;
    border-radius: 14px;
    margin: 0 4px;
    box-shadow: 0 10px 24px rgba(220, 38, 38, 0.26);
    transform: rotate(-1.2deg);
}

/* Left Video Stage Frame (Kodland Clean Rounded Frame + Outside Arrows) */
.rb-reel-outer {
    position: relative;
    padding: 0 18px;
}
.rb-reel-stage {
    position: relative;
    border-radius: 24px;
    overflow: hidden;
    border: 2px solid #e2e8f0;
    background: #060c24;
    box-shadow: 0 22px 50px rgba(15, 23, 42, 0.16);
    aspect-ratio: 16 / 10;
    user-select: none;
}
.rb-reel-scene {
    position: absolute;
    inset: 0;
    opacity: 0;
    pointer-events: none;
    transition: opacity 0.65s cubic-bezier(0.22, 1, 0.36, 1);
    z-index: 1;
}
.rb-reel-scene.is-active {
    opacity: 1;
    pointer-events: auto;
    z-index: 2;
}
.rb-reel-bg-video {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
}

/* POV 1: Online Screen-Share Studio Bar + Kodland PiP Webcam Overlay */
.rb-studio-topbar {
    position: absolute;
    top: 0; left: 0; right: 0;
    height: 30px;
    background: rgba(15, 23, 42, 0.9);
    backdrop-filter: blur(8px);
    border-bottom: 1px solid rgba(255, 255, 255, 0.12);
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 0 12px;
    z-index: 4;
    font-size: 0.68rem;
    color: rgba(255, 255, 255, 0.9);
    font-weight: 700;
}
.rb-mac-dots {
    display: inline-flex;
    gap: 5px;
    align-items: center;
}
.rb-mac-dots span {
    width: 8px; height: 8px;
    border-radius: 50%;
    display: inline-block;
}
.rb-pip-stack {
    position: absolute;
    top: 38px;
    right: 12px;
    width: 30%;
    min-width: 122px;
    max-width: 205px;
    background: rgba(15, 23, 42, 0.8);
    backdrop-filter: blur(12px);
    border: 1px solid rgba(255, 255, 255, 0.24);
    border-radius: 16px;
    padding: 7px;
    display: flex;
    flex-direction: column;
    gap: 6px;
    box-shadow: 0 16px 34px rgba(0, 0, 0, 0.48);
    z-index: 5;
}
.rb-pip-cam {
    position: relative;
    border-radius: 11px;
    overflow: hidden;
    aspect-ratio: 16 / 10;
    background: #0f172a;
    border: 1.5px solid rgba(255, 255, 255, 0.18);
}
.rb-pip-cam.is-speaking {
    border-color: #22c55e;
    box-shadow: 0 0 0 2px rgba(34, 197, 94, 0.3);
}
.rb-pip-cam video {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
}
.rb-pip-label {
    position: absolute;
    left: 6px;
    bottom: 5px;
    background: rgba(7, 14, 51, 0.82);
    color: #fff;
    font-size: 0.6rem;
    font-weight: 700;
    padding: 2px 7px;
    border-radius: 999px;
    display: inline-flex;
    align-items: center;
    gap: 4px;
}
.rb-pip-toolbar {
    display: flex;
    justify-content: space-around;
    align-items: center;
    padding: 3px 2px 1px;
    color: rgba(255, 255, 255, 0.92);
    font-size: 0.74rem;
}
.rb-pip-tool-ic {
    width: 24px;
    height: 24px;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.14);
    display: inline-grid;
    place-items: center;
}
.rb-pip-tool-ic.is-on {
    background: rgba(34, 197, 94, 0.28);
    color: #4ade80;
}

.rb-scene-hud-top {
    position: absolute;
    top: 14px;
    left: 14px;
    z-index: 6;
    display: flex;
    align-items: center;
    gap: 8px;
    pointer-events: none;
}
.rb-scene-hud-top.under-bar { top: 40px; }
.rb-reel-badge {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    background: rgba(7, 14, 51, 0.78);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 255, 255, 0.26);
    color: #fff;
    border-radius: 999px;
    padding: 5px 12px;
    font-size: 0.7rem;
    font-weight: 800;
    letter-spacing: 0.4px;
}
.rb-scene-bottom-grad {
    position: absolute;
    left: 0; right: 0; bottom: 0;
    padding: 30px 16px 14px;
    background: linear-gradient(180deg, rgba(4,9,30,0) 0%, rgba(4,9,30,0.82) 100%);
    z-index: 6;
    pointer-events: none;
}
.rb-scene-caption {
    color: #fff;
    font-size: 0.8rem;
    font-weight: 700;
    text-shadow: 0 2px 8px rgba(0, 0, 0, 0.7);
}

/* Circular White Arrows Straddling the Frame Edges (EXACT Kodland Style!) */
.rb-reel-arrow {
    position: absolute;
    top: 50%;
    transform: translateY(-50%);
    z-index: 10;
    width: 42px;
    height: 42px;
    border-radius: 50%;
    border: 1px solid #e2e8f0;
    background: #ffffff;
    color: #18181b;
    display: grid;
    place-items: center;
    font-size: 1.05rem;
    font-weight: 800;
    box-shadow: 0 10px 24px rgba(15, 23, 42, 0.14);
    cursor: pointer;
    transition: 0.2s ease;
}
.rb-reel-arrow:hover {
    background: #1d4ed8;
    color: #ffffff;
    border-color: #1d4ed8;
    transform: translateY(-50%) scale(1.08);
}
.rb-reel-arrow.prev { left: 0; }
.rb-reel-arrow.next { right: 0; }

/* Bottom Pill Progress Bars (EXACT Kodland Style!) */
.rb-kodland-dots {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    margin-top: 18px;
}
.rb-kdot {
    width: 56px;
    height: 7px;
    border-radius: 999px;
    background: #e2e8f0;
    overflow: hidden;
    cursor: pointer;
    position: relative;
    transition: background 0.2s;
}
.rb-kdot:hover { background: #cbd5e1; }
.rb-kdot-fill {
    height: 100%;
    width: 0%;
    border-radius: 999px;
    background: linear-gradient(90deg, #2563eb 0%, #3b82f6 100%);
    transition: width 0.12s linear;
}
.rb-kdot.is-done .rb-kdot-fill { width: 100% !important; }
.rb-kplay-mini {
    border: 1px solid #cbd5e1;
    background: #fff;
    color: #334155;
    width: 30px;
    height: 30px;
    border-radius: 50%;
    display: inline-grid;
    place-items: center;
    font-size: 0.85rem;
    cursor: pointer;
    transition: 0.2s;
    margin-left: 6px;
}
.rb-kplay-mini:hover {
    background: #0c1f5c;
    color: #fff;
    border-color: #0c1f5c;
}

/* Right Column: Synchronized Step-by-Step Story Copy (EXACT Kodland Style!) */
.rb-step-panel {
    position: relative;
    min-height: 290px;
    display: flex;
    flex-direction: column;
    justify-content: center;
}
.rb-step-slide {
    display: none;
    animation: rbStepFadeIn 0.42s cubic-bezier(0.22, 1, 0.36, 1);
}
.rb-step-slide.is-active {
    display: block;
}
@keyframes rbStepFadeIn {
    from { opacity: 0; transform: translateY(12px); }
    to   { opacity: 1; transform: translateY(0); }
}
.rb-step-counter {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    font-size: 0.78rem;
    font-weight: 800;
    letter-spacing: 1.2px;
    text-transform: uppercase;
    color: #64748b;
    margin-bottom: 14px;
}
.rb-step-tag {
    background: #eff6ff;
    color: #1d4ed8;
    border: 1px solid #bfdbfe;
    border-radius: 999px;
    padding: 3px 11px;
    font-size: 0.72rem;
    font-weight: 700;
    letter-spacing: 0.2px;
    text-transform: none;
}
.rb-step-title {
    font-family: "DM Sans", system-ui, sans-serif !important;
    font-size: clamp(1.55rem, 2.5vw, 2.15rem);
    font-weight: 800;
    line-height: 1.22;
    color: #18181b;
    margin-bottom: 16px;
    letter-spacing: -0.02em;
}
.rb-step-desc {
    color: #475569;
    font-size: 0.96rem;
    line-height: 1.7;
    margin-bottom: 26px;
}
.rb-btn-try-dark {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    width: 100%;
    background: #18181b;
    color: #ffffff !important;
    border: 0;
    border-radius: 999px;
    padding: 15px 28px;
    font-size: 0.98rem;
    font-weight: 800;
    box-shadow: 0 14px 30px rgba(24, 24, 27, 0.2);
    transition: 0.25s ease;
}
.rb-btn-try-dark:hover {
    background: linear-gradient(135deg, #dc2626 0%, #b91c1c 100%);
    transform: translateY(-2px);
    box-shadow: 0 16px 34px rgba(220, 38, 38, 0.32);
}

@media (max-width: 991.98px) {
    .rb-kodland-step-box { padding: 34px 20px 32px; border-radius: 22px; }
    .rb-step-panel { min-height: auto; text-align: left; margin-top: 8px; }
    .rb-step-star-decor { width: 46px; height: 46px; top: 14px; right: 14px; }
}
@media (max-width: 575.98px) {
    .rb-reel-outer { padding: 0 8px; }
    .rb-pip-stack { width: 35%; min-width: 100px; padding: 5px; gap: 4px; top: 32px; right: 8px; }
    .rb-pip-toolbar { display: none; }
    .rb-studio-topbar { height: 24px; font-size: 0.58rem; }
    .rb-reel-arrow { width: 34px; height: 34px; font-size: 0.85rem; }
}
</style>

<div class="rb-kodland-step-box" data-rb-reel id="<?= e($reelId) ?>">
    <!-- Glossy Festive 3D Star Ornament (Kodland + Christmas Blend!) -->
    <svg class="rb-step-star-decor" viewBox="0 0 80 80" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
        <defs>
            <linearGradient id="rbFestStar<?= e($reelId) ?>" x1="10" y1="6" x2="70" y2="74" gradientUnits="userSpaceOnUse">
                <stop offset="0%" stop-color="#FDE047"/>
                <stop offset="48%" stop-color="#FB7185"/>
                <stop offset="100%" stop-color="#DC2626"/>
            </linearGradient>
        </defs>
        <path d="M40 5L49.4 25.2L71.5 28L55.2 43.3L59.4 65.2L40 54.4L20.6 65.2L24.8 43.3L8.5 28L30.6 25.2L40 5Z"
              fill="url(#rbFestStar<?= e($reelId) ?>)" stroke="#FEF08A" stroke-width="2" stroke-linejoin="round"/>
        <ellipse cx="33" cy="27" rx="6" ry="3.2" transform="rotate(-28 33 27)" fill="rgba(255,255,255,0.45)"/>
    </svg>

    <!-- Subtle Christmas Pine Silhouette -->
    <svg class="rb-step-pine-decor" viewBox="0 0 64 76" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
        <path d="M32 4L14 30H22L10 50H20L6 68H58L44 50H54L42 30H50L32 4Z" fill="#059669"/>
        <rect x="27" y="68" width="10" height="8" rx="2" fill="#78350F"/>
    </svg>

    <!-- Kodland-style Centered Display Headline with Highlighted Script Pill -->
    <h2 class="rb-kodland-headline" data-reveal="up">
        <?= e($headlineCopy['pre']) ?>
        <span class="rb-script-pill"><?= e($headlineCopy['pill']) ?></span>
        <br class="d-none d-md-inline">
        <?= e($headlineCopy['post']) ?>
    </h2>

    <div class="row g-4 g-lg-5 align-items-center position-relative" style="z-index:2;">
        <!-- LEFT COLUMN: MULTI-POV AUTOPLAY VIDEO FRAME + ARROWS + PILL DOTS -->
        <div class="col-lg-7" data-reveal="left">
            <div class="rb-reel-outer">
                <div class="rb-reel-stage">

                    <!-- POV 1: ONLINE SCREEN-SHARE + LIVE WEBCAM PIP -->
                    <div class="rb-reel-scene is-active" data-scene="0">
                        <div class="rb-studio-topbar">
                            <div class="d-flex align-items-center gap-2">
                                <span class="rb-mac-dots">
                                    <span style="background:#ef4444;"></span>
                                    <span style="background:#f59e0b;"></span>
                                    <span style="background:#22c55e;"></span>
                                </span>
                                <span class="d-none d-sm-inline">Live Screen Share &bull; <?= e($reelContext) ?></span>
                            </div>
                            <span style="color:#4ade80;"><i class="bi bi-broadcast me-1"></i>HD LIVE</span>
                        </div>

                        <video class="rb-reel-bg-video" autoplay muted loop playsinline preload="auto" poster="<?= e(asset($reelPoster)) ?>">
                            <source src="<?= e(asset('videos/online_screen.mp4')) ?>" type="video/mp4">
                        </video>

                        <div class="rb-scene-hud-top under-bar">
                            <span class="rb-reel-badge"><span class="rb-live-dot"></span>POV 1 &bull; KELAS ONLINE 1-ON-1</span>
                        </div>

                        <div class="rb-pip-stack">
                            <div class="rb-pip-cam is-speaking">
                                <video autoplay muted loop playsinline preload="auto">
                                    <source src="<?= e(asset('videos/cam_mentor.mp4')) ?>" type="video/mp4">
                                </video>
                                <span class="rb-pip-label"><i class="bi bi-mic-fill text-success"></i>Mentor</span>
                            </div>
                            <div class="rb-pip-cam">
                                <video autoplay muted loop playsinline preload="auto">
                                    <source src="<?= e(asset('videos/cam_student.mp4')) ?>" type="video/mp4">
                                </video>
                                <span class="rb-pip-label"><i class="bi bi-headphones text-info"></i>Peserta</span>
                            </div>
                            <div class="rb-pip-toolbar" aria-hidden="true">
                                <span class="rb-pip-tool-ic is-on"><i class="bi bi-mic-fill"></i></span>
                                <span class="rb-pip-tool-ic"><i class="bi bi-camera-video-fill"></i></span>
                                <span class="rb-pip-tool-ic"><i class="bi bi-people-fill"></i></span>
                                <span class="rb-pip-tool-ic" style="color:#fcd34d;"><i class="bi bi-emoji-smile-fill"></i></span>
                            </div>
                        </div>

                        <div class="rb-scene-bottom-grad">
                            <div class="rb-scene-caption">
                                <i class="bi bi-display-fill text-warning me-1"></i>Mengajar Online: Penjelasan + Praktik Screen-Share Real-Time
                            </div>
                        </div>
                    </div>

                    <!-- POV 2: OFFLINE CLASSROOM (TATAP MUKA DI DALAM KELAS) -->
                    <div class="rb-reel-scene" data-scene="1">
                        <video class="rb-reel-bg-video" autoplay muted loop playsinline preload="auto" poster="<?= e(asset($reelPoster)) ?>">
                            <source src="<?= e(asset('videos/learning_session_class.mp4')) ?>" type="video/mp4">
                        </video>

                        <div class="rb-scene-hud-top">
                            <span class="rb-reel-badge">
                                <span class="rb-live-dot" style="background:#38bdf8;"></span>POV 2 &bull; KELAS OFFLINE (TATAP MUKA)
                            </span>
                        </div>

                        <div class="rb-scene-bottom-grad">
                            <div class="rb-scene-caption">
                                <i class="bi bi-easel2-fill text-warning me-1"></i>Suasana Mengajar Langsung di Dalam Ruang Kelas (Offline)
                            </div>
                        </div>
                    </div>

                    <!-- POV 3: HYBRID PROJECT MENTORING & LAB -->
                    <div class="rb-reel-scene" data-scene="2">
                        <video class="rb-reel-bg-video" autoplay muted loop playsinline preload="auto" poster="<?= e(asset($reelPoster)) ?>">
                            <source src="<?= e(asset('videos/learning_session.mp4')) ?>" type="video/mp4">
                        </video>

                        <div class="rb-scene-hud-top">
                            <span class="rb-reel-badge">
                                <span class="rb-live-dot" style="background:#fbbf24;"></span>POV 3 &bull; MENTORING PROYEK HYBRID
                            </span>
                        </div>

                        <div class="rb-scene-bottom-grad">
                            <div class="rb-scene-caption">
                                <i class="bi bi-laptop-fill text-warning me-1"></i>Bedah Proyek Akhir, Praktik &amp; Tugas Mandiri Bersama Tutor
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Circular Left/Right Arrows (EXACT Kodland Style!) -->
                <button type="button" class="rb-reel-arrow prev" data-reel-prev aria-label="Step Sebelumnya">
                    <i class="bi bi-chevron-left"></i>
                </button>
                <button type="button" class="rb-reel-arrow next" data-reel-next aria-label="Step Berikutnya">
                    <i class="bi bi-chevron-right"></i>
                </button>
            </div>

            <!-- Horizontal Pill Pagination Bars Under Video -->
            <div class="rb-kodland-dots" role="tablist" aria-label="Navigasi Step Pembelajaran">
                <div class="rb-kdot" data-seg="0" title="Step 1: Online Live Screen-Share"><div class="rb-kdot-fill"></div></div>
                <div class="rb-kdot" data-seg="1" title="Step 2: Offline Ruang Kelas"><div class="rb-kdot-fill"></div></div>
                <div class="rb-kdot" data-seg="2" title="Step 3: Hybrid Proyek & LMS"><div class="rb-kdot-fill"></div></div>
                <button type="button" class="rb-kplay-mini" data-reel-toggle title="Pause / Putar" aria-label="Pause atau Putar Video">
                    <i class="bi bi-pause-fill"></i>
                </button>
            </div>
        </div>

        <!-- RIGHT COLUMN: SYNCHRONIZED STEP 1/3 -> 2/3 -> 3/3 COPY & CTA -->
        <div class="col-lg-5" data-reveal="right">
            <div class="rb-step-panel">
                <?php foreach ($headlineCopy['steps'] as $sIdx => $step): ?>
                    <div class="rb-step-slide <?= $sIdx === 0 ? 'is-active' : '' ?>" data-step-copy="<?= $sIdx ?>">
                        <div class="rb-step-counter">
                            <span><?= e($step['label']) ?></span>
                            <span class="rb-step-tag"><?= e($step['tag']) ?></span>
                        </div>
                        <h3 class="rb-step-title"><?= e($step['title']) ?></h3>
                        <p class="rb-step-desc"><?= e($step['desc']) ?></p>
                    </div>
                <?php endforeach; ?>

                <a href="<?= e($trialHref) ?>" class="rb-btn-try-dark btn-shimmer">
                    <i class="bi bi-gift-fill text-warning"></i>
                    <span><?= e($headlineCopy['cta']) ?></span>
                </a>
                <div class="text-center mt-3">
                    <a href="<?= e($buyHref) ?>" class="small fw-bold text-danger text-decoration-none">
                        🎄 <?= e($headlineCopy['sub_cta']) ?> &rarr;
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
(function () {
    const root = document.getElementById(<?= json_encode($reelId) ?>);
    if (!root || root.dataset.initialized === '1') return;
    root.dataset.initialized = '1';

    const scenes   = Array.from(root.querySelectorAll('.rb-reel-scene'));
    const stepCopy = Array.from(root.querySelectorAll('[data-step-copy]'));
    const segs     = Array.from(root.querySelectorAll('.rb-kdot'));
    const prevBtn  = root.querySelector('[data-reel-prev]');
    const nextBtn  = root.querySelector('[data-reel-next]');
    const toggleBtn = root.querySelector('[data-reel-toggle]');

    const SCENE_DURATION = 8000; // 8 detik per step -> 1 reel utuh 24 detik loop mulus!
    let idx = 0;
    let paused = false;
    let elapsed = 0;
    let lastTs = performance.now();

    function playActiveVideos() {
        scenes.forEach((sc, i) => {
            sc.querySelectorAll('video').forEach((v) => {
                if (i === idx && !paused) {
                    v.play().catch(() => {});
                } else {
                    v.pause();
                }
            });
        });
    }

    function goTo(newIdx) {
        idx = (newIdx + scenes.length) % scenes.length;
        elapsed = 0;
        lastTs = performance.now();

        scenes.forEach((sc, i) => sc.classList.toggle('is-active', i === idx));
        stepCopy.forEach((cp, i) => cp.classList.toggle('is-active', i === idx));
        segs.forEach((sg, i) => {
            sg.classList.toggle('is-done', i < idx);
            const fill = sg.querySelector('.rb-kdot-fill');
            if (fill) fill.style.width = i < idx ? '100%' : '0%';
        });
        playActiveVideos();
    }

    function tick(now) {
        const dt = now - lastTs;
        lastTs = now;
        if (!paused) {
            elapsed += dt;
            const pct = Math.min(100, (elapsed / SCENE_DURATION) * 100);
            const activeFill = segs[idx]?.querySelector('.rb-kdot-fill');
            if (activeFill) activeFill.style.width = pct.toFixed(1) + '%';
            if (elapsed >= SCENE_DURATION) {
                goTo(idx + 1);
            }
        }
        requestAnimationFrame(tick);
    }

    prevBtn?.addEventListener('click', () => goTo(idx - 1));
    nextBtn?.addEventListener('click', () => goTo(idx + 1));
    segs.forEach((sg) => sg.addEventListener('click', () => goTo(parseInt(sg.dataset.seg || '0', 10))));

    toggleBtn?.addEventListener('click', () => {
        paused = !paused;
        lastTs = performance.now();
        toggleBtn.innerHTML = paused
            ? '<i class="bi bi-play-fill"></i>'
            : '<i class="bi bi-pause-fill"></i>';
        playActiveVideos();
    });

    goTo(0);
    requestAnimationFrame(tick);
})();
</script>
