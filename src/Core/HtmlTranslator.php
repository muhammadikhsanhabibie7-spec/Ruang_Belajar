<?php

declare(strict_types=1);

/**
 * Ruang Belajar — 100% Full-Page Cached Neural HTML Translator (EN, JA, MS)
 * Translates every visible text node & user-facing attribute (placeholder, title, aria-label,
 * data-suffix, data-name, data-duration) using exact full-node caching in storage/i18n_cache/{lang}.json.
 * Zero partial-word corruption, zero broken tags/JS/CSS, instant <10ms loads once cached!
 *
 * @author    Muhammad Ikhsan Habibie
 * @copyright Copyright (c) 2026 Muhammad Ikhsan Habibie. All Rights Reserved.
 */
namespace App\Core;

class HtmlTranslator
{
    /** @var array<string, array<string, string>> */
    private static array $cache = [];

    /** Brand names, language selector labels, & tokens that must never be altered */
    private const PRESERVE_EXACT = [
        'Ruang Belajar',
        'Ruang Belajar.',
        'Muhammad Ikhsan Habibie',
        'Bahasa Indonesia',
        'English',
        '日本語 (Japanese)',
        'Bahasa Melayu',
        'ID', 'EN', 'JP', 'MY',
        'TI', 'SI', 'MI', 'AK', 'MN', 'HK', 'PS', 'DKV',
        'S1', 'D3', 'FAQ', 'LMS', 'PDF', 'SKS', 'KRS', 'KHS', 'QRIS', 'HD LIVE', 'WIB',
        'Instagram', 'YouTube', 'TikTok', 'LinkedIn', 'WhatsApp', 'Zoom', 'Google Meet', 'Figma', 'SPSS', 'JASP',
        'Politeknik LP3I Jakarta',
        'All Rights Reserved.',
    ];

    public static function translate(string $html, string $lang): string
    {
        if ($lang === 'id' || !in_array($lang, ['en', 'ja', 'ms'], true)) {
            return $html;
        }

        $cache = self::loadCache($lang);
        $overrides = self::curatedOverrides($lang);

        // Split HTML safely preserving <script>, <style>, <!-- comments -->, <code>, <pre>, and <tags>
        $tokens = preg_split(
            '/(<script\b[^>]*>.*?<\/script>|<style\b[^>]*>.*?<\/style>|<!--.*?-->|<code\b[^>]*>.*?<\/code>|<pre\b[^>]*>.*?<\/pre>|<[^>]+>)/is',
            $html,
            -1,
            PREG_SPLIT_DELIM_CAPTURE
        );

        if ($tokens === false) {
            return $html;
        }

        // Pass 1: Collect all unique translatable full strings that are missing from cache
        $missing = [];
        foreach ($tokens as $tok) {
            if ($tok === '') {
                continue;
            }
            if ($tok[0] === '<') {
                if (preg_match('/^<(?:script|style|!--|code|pre)/i', $tok)) {
                    continue;
                }
                if (preg_match_all('/\b(?:placeholder|title|aria-label|data-suffix|data-name|data-duration)="([^"]*)"/i', $tok, $matches)) {
                    foreach ($matches[1] as $rawAttr) {
                        $norm = self::normalize($rawAttr);
                        if (self::shouldTranslate($norm, $lang) && !isset($overrides[$norm]) && !isset($cache[$norm])) {
                            $missing[$norm] = true;
                        }
                    }
                }
            } else {
                $norm = self::normalize($tok);
                if (self::shouldTranslate($norm, $lang) && !isset($overrides[$norm]) && !isset($cache[$norm])) {
                    $missing[$norm] = true;
                }
            }
        }

        // Batch-translate missing strings and persist to local JSON cache
        if ($missing !== []) {
            $translatedBatch = self::fetchTranslations(array_keys($missing), $lang);
            if ($translatedBatch !== []) {
                foreach ($translatedBatch as $src => $dst) {
                    $cache[$src] = $dst;
                }
                self::saveCache($lang, $cache);
            }
        }

        // Pass 2: Replace visible text nodes and attributes cleanly while preserving whitespace
        $out = '';
        foreach ($tokens as $tok) {
            if ($tok === '') {
                continue;
            }
            if ($tok[0] === '<') {
                if (preg_match('/^<(?:script|style|!--|code|pre)/i', $tok)) {
                    $out .= $tok;
                    continue;
                }
                $tok = (string) preg_replace_callback(
                    '/\b(placeholder|title|aria-label|data-suffix|data-name|data-duration)="([^"]*)"/i',
                    static function (array $m) use ($cache, $overrides, $lang): string {
                        $decoded = html_entity_decode($m[2], ENT_QUOTES | ENT_HTML5, 'UTF-8');
                        $lead = '';
                        $trail = '';
                        if (preg_match('/^(\s*)(.*?)(\s*)$/su', $decoded, $sp)) {
                            $lead = $sp[1];
                            $core = $sp[2];
                            $trail = $sp[3];
                        } else {
                            $core = trim($decoded);
                        }
                        $norm = self::normalize($core);
                        if (!self::shouldTranslate($norm, $lang)) {
                            return $m[0];
                        }
                        $res = $overrides[$norm] ?? ($cache[$norm] ?? null);
                        if ($res === null) {
                            return $m[0];
                        }
                        return $m[1] . '="' . htmlspecialchars($lead . $res . $trail, ENT_QUOTES | ENT_HTML5, 'UTF-8') . '"';
                    },
                    $tok
                );
                $out .= $tok;
            } else {
                $decoded = html_entity_decode($tok, ENT_QUOTES | ENT_HTML5, 'UTF-8');
                $lead = '';
                $trail = '';
                if (preg_match('/^(\s*)(.*?)(\s*)$/su', $decoded, $sp)) {
                    $lead = $sp[1];
                    $core = $sp[2];
                    $trail = $sp[3];
                } else {
                    $core = trim($decoded);
                }
                $norm = self::normalize($core);
                if (!self::shouldTranslate($norm, $lang)) {
                    $out .= $tok;
                    continue;
                }
                $res = $overrides[$norm] ?? ($cache[$norm] ?? null);
                if ($res === null) {
                    $out .= $tok;
                    continue;
                }
                $out .= htmlspecialchars($lead . $res . $trail, ENT_NOQUOTES | ENT_HTML5, 'UTF-8');
            }
        }

        return $out;
    }

    private static function normalize(string $text): string
    {
        $decoded = html_entity_decode($text, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $collapsed = preg_replace('/\s+/u', ' ', trim($decoded));
        return $collapsed ?? trim($decoded);
    }

    private static function shouldTranslate(string $norm, string $lang): bool
    {
        if ($norm === '' || mb_strlen($norm, 'UTF-8') < 2) {
            return false;
        }
        if (in_array($norm, self::PRESERVE_EXACT, true)) {
            return false;
        }
        // Skip strings without any letter
        if (!preg_match('/\p{L}/u', $norm)) {
            return false;
        }
        // Skip emails, URLs, handles, invoices, NIM/NIDN codes
        if (
            str_contains($norm, '@')
            || str_starts_with($norm, 'http://')
            || str_starts_with($norm, 'https://')
            || preg_match('/^(?:Rp\s*[\d.,]+|INV-[\w-]+|CERT-[\w-]+|TRIAL-[\w-]+|[\d.,\s\/:%+\-★•&×x]+)$/u', $norm)
        ) {
            return false;
        }
        // Skip short ALL-CAPS major/course codes like "TI101", "S1 • TI", "D3 • MI"
        if (preg_match('/^(?:[A-Z0-9]{2,8}|(?:S1|D3|S2)\s*[•·-]\s*[A-Z]{2,4})$/u', $norm)) {
            return false;
        }
        // If target is Japanese and text already contains Hiragana/Katakana/Kanji (already translated by lang_t), skip!
        if ($lang === 'ja' && preg_match('/[\x{3040}-\x{30FF}\x{4E00}-\x{9FFF}]/u', $norm)) {
            return false;
        }
        return true;
    }

    /**
     * Batch translate strings via Google Translate GTX POST endpoint with safe fallback.
     * @param list<string> $strings
     * @return array<string, string>
     */
    private static function fetchTranslations(array $strings, string $lang): array
    {
        $results = [];
        $batches = [];
        $current = [];
        $currentLen = 0;

        foreach ($strings as $s) {
            $len = mb_strlen($s, 'UTF-8');
            if ($current !== [] && ($currentLen + $len > 2200 || count($current) >= 25)) {
                $batches[] = $current;
                $current = [];
                $currentLen = 0;
            }
            $current[] = $s;
            $currentLen += $len + 14;
        }
        if ($current !== []) {
            $batches[] = $current;
        }

        // Preserve brand name cleanly during neural translation with opaque alphanumeric token
        $brandToken = 'XRB99X';
        $sep = "\n[[[999]]]\n";

        foreach ($batches as $bIdx => $batch) {
            if ($bIdx > 0) {
                usleep(150000); // Polite pacing to avoid throttling
            }
            $prepared = array_map(
                static fn (string $s): string => str_replace('Ruang Belajar', $brandToken, $s),
                $batch
            );
            $joined = implode($sep, $prepared);
            $translatedJoined = self::callGtx($joined, $lang);

            if ($translatedJoined !== null) {
                $parts = preg_split('/\s*\[\[\[\s*999\s*\]\]\]\s*/u', $translatedJoined);
                if (is_array($parts) && count($parts) === count($batch)) {
                    foreach ($batch as $i => $orig) {
                        $val = trim(str_ireplace($brandToken, 'Ruang Belajar', $parts[$i]));
                        if ($val !== '') {
                            $results[$orig] = $val;
                        }
                    }
                    continue;
                }
            }

            // Fallback: translate items individually if batch delimiter count differed
            foreach ($batch as $orig) {
                usleep(80000);
                $prep = str_replace('Ruang Belajar', $brandToken, $orig);
                $single = self::callGtx($prep, $lang);
                if ($single !== null) {
                    $val = trim(str_ireplace($brandToken, 'Ruang Belajar', $single));
                    if ($val !== '') {
                        $results[$orig] = $val;
                    }
                }
            }
        }

        return $results;
    }

    private static function callGtx(string $text, string $lang): ?string
    {
        if (!function_exists('curl_init')) {
            return null;
        }
        $sl = $lang === 'ja' ? 'auto' : 'id';
        $url = 'https://translate.googleapis.com/translate_a/single?client=gtx&sl=' . $sl . '&tl=' . rawurlencode($lang) . '&dt=t';
        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => http_build_query(['q' => $text]),
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 12,
            CURLOPT_CONNECTTIMEOUT => 5,
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_USERAGENT => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36',
        ]);
        $raw = curl_exec($ch);
        $code = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($code !== 200 || !is_string($raw) || $raw === '') {
            return null;
        }
        $decoded = json_decode($raw, true);
        if (!is_array($decoded) || !isset($decoded[0]) || !is_array($decoded[0])) {
            return null;
        }
        $combined = '';
        foreach ($decoded[0] as $seg) {
            if (is_array($seg) && isset($seg[0]) && is_string($seg[0])) {
                $combined .= $seg[0];
            }
        }
        return $combined !== '' ? $combined : null;
    }

    private static function cacheFile(string $lang): string
    {
        return dirname(__DIR__, 2) . '/storage/i18n_cache/' . $lang . '.json';
    }

    /** @return array<string, string> */
    private static function loadCache(string $lang): array
    {
        if (isset(self::$cache[$lang])) {
            return self::$cache[$lang];
        }
        $file = self::cacheFile($lang);
        if (is_file($file)) {
            $raw = file_get_contents($file);
            $data = is_string($raw) ? json_decode($raw, true) : null;
            if (is_array($data)) {
                self::$cache[$lang] = $data;
                return $data;
            }
        }
        self::$cache[$lang] = [];
        return [];
    }

    /** @param array<string, string> $data */
    private static function saveCache(string $lang, array $data): void
    {
        self::$cache[$lang] = $data;
        $file = self::cacheFile($lang);
        $dir = dirname($file);
        if (!is_dir($dir)) {
            @mkdir($dir, 0775, true);
        }
        @file_put_contents(
            $file,
            json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
            LOCK_EX
        );
    }

    /**
     * Curated high-craft UI overrides for crisp branding & short buttons.
     * @return array<string, string>
     */
    private static function curatedOverrides(string $lang): array
    {
        return match ($lang) {
            'en' => [
                'Beli Paket Belajar' => 'Buy Learning Package',
                'Paling Populer' => 'Most Popular',
                '1-on-1 Eksklusif' => '1-on-1 Exclusive',
                'Tingkat Akhir' => 'Final Year',
                'Paket Starter Semester' => 'Semester Starter Plan',
                'Paket Intensif IPK 3.8+' => 'Intensive 3.8+ GPA Plan',
                'Paket Privat 1-on-1 VIP' => 'VIP 1-on-1 Private Plan',
                'Paket Bimbingan Skripsi & TA' => 'Thesis & Final Project Plan',
                'Online Interaktif' => 'Interactive Online',
                'Tatap Muka' => 'In-Person (Offline)',
                'Coba Gratis' => 'Free Trial',
                'Artikel' => 'Articles',
                'Login' => 'Sign In',
                'Login Mahasiswa' => 'Student Login',
                'Beli Paket' => 'Buy Plan',
                'TANYA KONSULTAN' => 'ASK CONSULTANT',
                '/bln' => '/mo',
                '/bulan' => '/month',
            ],
            'ja' => [
                'Beli Paket Belajar' => '学習プランを購入',
                'Paling Populer' => '一番人気',
                '1-on-1 Eksklusif' => '完全1対1プレミアム',
                'Tingkat Akhir' => '卒論・最終学年向け',
                'Paket Starter Semester' => 'セメスター・スタータープラン',
                'Paket Intensif IPK 3.8+' => 'GPA 3.8+ 集中強化プラン',
                'Paket Privat 1-on-1 VIP' => 'VIP 1対1 専属個別プラン',
                'Paket Bimbingan Skripsi & TA' => '卒業論文・卒業制作サポートプラン',
                'Online Interaktif' => 'オンライン双方向',
                'Tatap Muka' => '対面（オフライン）',
                'Coba Gratis' => '無料体験',
                'Artikel' => '学習記事',
                'Login' => 'ログイン',
                'Login Mahasiswa' => '学生ログイン',
                'Beli Paket' => 'プラン購入',
                'TANYA KONSULTAN' => '学習相談する',
                '/bln' => '/月',
                '/bulan' => '/月',
            ],
            'ms' => [
                'Beli Paket Belajar' => 'Beli Pakej Belajar',
                'Paling Populer' => 'Paling Popular',
                '1-on-1 Eksklusif' => '1-on-1 Eksklusif',
                'Tingkat Akhir' => 'Tahun Akhir',
                'Paket Starter Semester' => 'Pakej Permulaan Semester',
                'Paket Intensif IPK 3.8+' => 'Pakej Intensif PNGK 3.8+',
                'Paket Privat 1-on-1 VIP' => 'Pakej Peribadi 1-on-1 VIP',
                'Paket Bimbingan Skripsi & TA' => 'Pakej Bimbingan Tesis & Projek Akhir',
                'Online Interaktif' => 'Dalam Talian Interaktif',
                'Tatap Muka' => 'Bersemuka',
                'TANYA KONSULTAN' => 'TANYA KONSULTAN',
                '/bln' => '/bln',
                '/bulan' => '/bulan',
            ],
            default => [],
        };
    }
}
