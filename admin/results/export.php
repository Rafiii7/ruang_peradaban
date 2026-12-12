<?php
/**
 * Admin: Export Game Results to Excel / CSV
 * RUANG PERADABAN
 */

require_once __DIR__ . '/../../includes/auth.php';
require_admin_login();

$pdo = get_db_connection();

$playerName = trim($_GET['player_name'] ?? '');
$gameId = (int)($_GET['game_id'] ?? 0);
$levelNumber = (int)($_GET['level_number'] ?? 0);
$statusFilter = trim($_GET['status'] ?? '');
$format = trim($_GET['format'] ?? 'excel'); // 'excel' (default) or 'csv'

$where = [];
$params = [];

if (!empty($playerName)) {
    $where[] = "p.name LIKE ?";
    $params[] = '%' . $playerName . '%';
}
if ($gameId > 0) {
    $where[] = "gs.game_id = ?";
    $params[] = $gameId;
}
if ($levelNumber > 0) {
    $where[] = "l.level_number = ?";
    $params[] = $levelNumber;
}
if ($statusFilter === 'passed') {
    $where[] = "gs.is_passed = 1";
} elseif ($statusFilter === 'failed') {
    $where[] = "gs.is_passed = 0 AND gs.status = 'completed'";
}

$whereSql = !empty($where) ? "WHERE " . implode(" AND ", $where) : "";

$sql = "
    SELECT gs.id, p.name as player_name, g.name as game_name, l.level_number, gs.attempt_number,
           gs.total_questions, gs.correct_answers, gs.wrong_answers, gs.score, gs.stars,
           gs.is_passed, gs.started_at, gs.completed_at
    FROM game_sessions gs
    JOIN players p ON gs.player_id = p.id
    JOIN games g ON gs.game_id = g.id
    JOIN levels l ON gs.level_id = l.id
    $whereSql
    ORDER BY gs.started_at DESC
";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$rows = $stmt->fetchAll();

if ($format === 'csv') {
    // Export CSV Standar (Menggunakan pemisah koma standar internasional agar Excel otomatis memisah kolom)
    $filename = 'Laporan_Hasil_Ruang_Peradaban_' . date('Ymd_His') . '.csv';
    header('Content-Type: text/csv; charset=UTF-8');
    header('Content-Disposition: attachment; filename="' . $filename . '"');
    header('Pragma: no-cache');
    header('Expires: 0');

    $output = fopen('php://output', 'w');
    // UTF-8 BOM agar aksen dan karakter khusus terbaca sempurna
    fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));

    // Header Baris
    fputcsv($output, [
        'ID Sesi',
        'Nama Pemain',
        'Permainan',
        'Level',
        'Percobaan Ke',
        'Total Soal',
        'Jawaban Benar',
        'Jawaban Salah',
        'Skor Poin',
        'Bintang',
        'Status Kelulusan',
        'Waktu Mulai',
        'Waktu Selesai'
    ]);

    foreach ($rows as $r) {
        fputcsv($output, [
            $r['id'],
            $r['player_name'],
            $r['game_name'],
            'Level ' . $r['level_number'],
            $r['attempt_number'],
            $r['total_questions'],
            $r['correct_answers'],
            $r['wrong_answers'],
            $r['score'],
            $r['stars'],
            $r['is_passed'] ? 'LULUS' : 'BELUM LULUS',
            $r['started_at'],
            $r['completed_at'] ?: '-'
        ]);
    }

    fclose($output);
    exit;
}

// Default: Export ke Excel (.xls) dengan format tabel rapi, berwarna, bergaris, dan berkolom terpisah
$filename = 'Laporan_Hasil_Ruang_Peradaban_' . date('Ymd_His') . '.xls';
header('Content-Type: application/vnd.ms-excel; charset=UTF-8');
header('Content-Disposition: attachment; filename="' . $filename . '"');
header('Pragma: no-cache');
header('Expires: 0');

echo chr(0xEF).chr(0xBB).chr(0xBF); // UTF-8 BOM
?>
<html xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:x="urn:schemas-microsoft-com:office:excel" xmlns="http://www.w3.org/TR/REC-html40">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <!--[if gte mso 9]>
    <xml>
        <x:ExcelWorkbook>
            <x:ExcelWorksheets>
                <x:ExcelWorksheet>
                    <x:Name>Laporan Hasil Permainan</x:Name>
                    <x:WorksheetOptions>
                        <x:DisplayGridlines/>
                    </x:WorksheetOptions>
                </x:ExcelWorksheet>
            </x:ExcelWorksheets>
        </x:ExcelWorkbook>
    </xml>
    <![endif]-->
    <style>
        body { font-family: Calibri, Arial, sans-serif; }
        .title { font-size: 16pt; font-weight: bold; color: #1B5E20; text-align: center; margin-bottom: 4px; }
        .subtitle { font-size: 10pt; color: #555555; text-align: center; margin-bottom: 16px; }
        table { border-collapse: collapse; width: 100%; }
        th { background-color: #2E7D32; color: #FFFFFF; font-weight: bold; text-align: center; border: 1px solid #1B5E20; padding: 10px; font-size: 11pt; }
        td { border: 1px solid #CCCCCC; padding: 8px 10px; font-size: 10.5pt; vertical-align: middle; }
        .text-center { text-align: center; }
        .text-start { text-align: left; }
        .text-bold { font-weight: bold; }
        .passed { background-color: #D4EDDA; color: #155724; font-weight: bold; text-align: center; }
        .failed { background-color: #F8D7DA; color: #721C24; font-weight: bold; text-align: center; }
        .score { font-weight: bold; color: #2E7D32; text-align: center; }
        .star { color: #E65100; font-weight: bold; text-align: center; }
        .even-row { background-color: #F9FDF9; }
    </style>
</head>
<body>
    <div class="title">LAPORAN HASIL PERMAINAN &mdash; RUANG PERADABAN</div>
    <div class="subtitle">Waktu Unduh: <?= date('d/m/Y H:i:s') ?> WIB | Total Data: <?= count($rows) ?> Percobaan</div>
    
    <table border="1">
        <thead>
            <tr>
                <th style="width: 70px;">ID Sesi</th>
                <th style="width: 150px;">Nama Pemain</th>
                <th style="width: 140px;">Permainan</th>
                <th style="width: 100px;">Level</th>
                <th style="width: 110px;">Percobaan Ke</th>
                <th style="width: 100px;">Total Soal</th>
                <th style="width: 120px;">Jawaban Benar</th>
                <th style="width: 120px;">Jawaban Salah</th>
                <th style="width: 100px;">Skor Poin</th>
                <th style="width: 90px;">Bintang</th>
                <th style="width: 130px;">Status</th>
                <th style="width: 160px;">Waktu Mulai</th>
                <th style="width: 160px;">Waktu Selesai</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($rows)): ?>
                <tr>
                    <td colspan="13" class="text-center" style="padding: 20px; color: #888888;">Tidak ada data riwayat permainan untuk kriteria yang dipilih.</td>
                </tr>
            <?php else: ?>
                <?php foreach ($rows as $idx => $r): ?>
                    <tr class="<?= ($idx % 2 === 1) ? 'even-row' : '' ?>">
                        <td class="text-center">#<?= $r['id'] ?></td>
                        <td class="text-bold"><?= htmlspecialchars($r['player_name'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($r['game_name'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td class="text-center">Level <?= $r['level_number'] ?></td>
                        <td class="text-center">Ke-<?= $r['attempt_number'] ?></td>
                        <td class="text-center"><?= $r['total_questions'] ?></td>
                        <td class="text-center" style="color: #2E7D32; font-weight: bold;"><?= $r['correct_answers'] ?></td>
                        <td class="text-center" style="color: #C62828;"><?= $r['wrong_answers'] ?></td>
                        <td class="score"><?= $r['score'] ?></td>
                        <td class="star"><?= $r['stars'] ?> &#9733;</td>
                        <td class="<?= $r['is_passed'] ? 'passed' : 'failed' ?>">
                            <?= $r['is_passed'] ? 'LULUS' : 'BELUM LULUS' ?>
                        </td>
                        <td class="text-center"><?= $r['started_at'] ?></td>
                        <td class="text-center"><?= $r['completed_at'] ?: '-' ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</body>
</html>
<?php
exit;
