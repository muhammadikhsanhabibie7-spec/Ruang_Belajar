<?php
declare(strict_types=1);

$pdo = new PDO(
    'mysql:host=127.0.0.1;dbname=ruangbelajar;charset=utf8mb4',
    'root',
    '',
    [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]
);

$cols = $pdo->query('SHOW COLUMNS FROM student_subscriptions')->fetchAll(PDO::FETCH_COLUMN);
if (!in_array('tier_code', $cols, true)) {
    $pdo->exec("ALTER TABLE student_subscriptions ADD COLUMN tier_code VARCHAR(16) NOT NULL DEFAULT 'T2-STD' AFTER selected_tier");
}
if (!in_array('order_marker', $cols, true)) {
    $pdo->exec("ALTER TABLE student_subscriptions ADD COLUMN order_marker VARCHAR(80) DEFAULT NULL AFTER tier_code");
}

$rows = $pdo->query(
    "SELECT ss.id, ss.selected_tier, ss.upskilling_course_id, uc.code AS uc_code, sp.code AS sp_code
     FROM student_subscriptions ss
     LEFT JOIN upskilling_courses uc ON uc.id = ss.upskilling_course_id
     LEFT JOIN study_programs sp ON sp.id = ss.study_program_id
     ORDER BY ss.id ASC"
)->fetchAll();

$seq = [];
$upd = $pdo->prepare('UPDATE student_subscriptions SET tier_code = :tc, order_marker = :om WHERE id = :id');
foreach ($rows as $r) {
    $st = strtolower((string) ($r['selected_tier'] ?? ''));
    if (str_contains($st, 'self')) {
        $tc = 'T1-SP';
        $tl = 'T1-SELF-PACED';
    } elseif (str_contains($st, 'mentor')) {
        $tc = 'T3-MNT';
        $tl = 'T3-MENTORING';
    } else {
        $tc = 'T2-STD';
        $tl = 'T2-STANDARD';
    }
    $cc = $r['uc_code'] ?: ($r['sp_code'] ?: 'UP');
    $key = $cc . '|' . $tc;
    $seq[$key] = ($seq[$key] ?? 0) + 1;
    $marker = sprintf('[%s | %s #%02d]', $cc, $tl, $seq[$key]);
    $upd->execute([':tc' => $tc, ':om' => $marker, ':id' => (int) $r['id']]);
    echo "Updated #{$r['id']}: {$tc} -> {$marker}\n";
}
echo "MIGRATION_OK\n";
