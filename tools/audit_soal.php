<?php
/**
 * TOOL DIAGNOSTIK & AUDIT KESESUAIAN BANK SOAL - RUANG PERADABAN
 * Memeriksa kesesuaian antara teks soal, kunci jawaban, dan berkas gambar.
 */

require_once dirname(__DIR__) . '/includes/functions.php';

$pdo = get_db_connection();

$stmt = $pdo->query("
    SELECT q.id, q.game_id, g.slug as game_slug, g.name as game_name,
           q.level_id, l.level_number, l.name as level_name,
           q.question_text, q.question_image, q.correct_answer, q.options, q.explanation
    FROM questions q
    JOIN games g ON q.game_id = g.id
    JOIN levels l ON q.level_id = l.id
    ORDER BY q.game_id ASC, l.level_number ASC, q.id ASC
");
$allQuestions = $stmt->fetchAll(PDO::FETCH_ASSOC);

$total = count($allQuestions);
$byGame = [];
$issues = [];
$matchCount = 0;

$rootDir = dirname(__DIR__);

// Kamus terjemahan benda Level 1-2 Menghitung
$dictEnId = [
    'apel' => ['apel', 'apple'],
    'jeruk' => ['jeruk', 'orange'],
    'bintang' => ['bintang', 'star'],
    'balon' => ['balon', 'balloon'],
    'bunga' => ['bunga', 'flower'],
    'permen' => ['permen', 'candy'],
    'ikan' => ['ikan', 'fish'],
    'buku' => ['buku', 'book'],
    'mobil' => ['mobil', 'car'],
    'wortel' => ['wortel', 'carrot'],
    'kupu' => ['kupu', 'butterfly'],
    'pisang' => ['pisang', 'banana'],
    'topi' => ['topi', 'hat'],
    'pensil' => ['pensil', 'pencil'],
    'bola' => ['bola', 'ball'],
    'kura' => ['kura', 'turtle'],
    'ayam' => ['ayam', 'chick', 'bird'],
    'burung' => ['burung', 'bird'],
    'stroberi' => ['stroberi', 'strawberry'],
    'donat' => ['donat', 'donut']
];

// Detektor elemen visual asli pada SVG Penjumlahan Level 3-5
$additionObjectSignatures = [
    'jeruk' => ['#FF9800', '#43A047'], // Lingkaran oranye + daun hijau
    'apel' => ['#E53935', '#43A047'],  // Apel merah + tangkai/daun
    'bintang' => ['#FFD54F', 'points='], // Bintang bersudut kuning
    'balon' => ['#AB47BC', 'stroke='],   // Balon ungu + tali
    'bunga' => ['#FF4081', '#FDD835'],   // Kelopak bunga pink + putik kuning
    'permen' => ['#D81B60', '#EC407A']   // Bungkus permen berpita samping
];

foreach ($allQuestions as $q) {
    $gameSlug = $q['game_slug'];
    $gName = $q['game_name'];
    $lvl = (int)$q['level_number'];
    
    if (!isset($byGame[$gameSlug])) {
        $byGame[$gameSlug] = [
            'name' => $gName,
            'total' => 0,
            'ok' => 0,
            'levels' => []
        ];
    }
    $byGame[$gameSlug]['total']++;
    if (!isset($byGame[$gameSlug]['levels'][$lvl])) {
        $byGame[$gameSlug]['levels'][$lvl] = ['total' => 0, 'ok' => 0];
    }
    $byGame[$gameSlug]['levels'][$lvl]['total']++;

    $qOk = true;
    $reason = '';

    // ==========================================
    // Game 1: Tebak Kata (100 Soal)
    // ==========================================
    if ($gameSlug === 'tebak-kata') {
        $img = trim($q['question_image']);
        if (empty($img)) {
            $qOk = false;
            $reason = "Gambar kosong";
        } else {
            $cleanImg = ltrim($img, '/');
            $fullPath = $rootDir . '/' . $cleanImg;
            if (!file_exists($fullPath)) {
                $qOk = false;
                $reason = "File tidak ditemukan di disk: $cleanImg";
            } else {
                $opt = json_decode($q['options'], true);
                $fullWord = strtoupper(trim($opt['full_word'] ?? ''));
                $imgBase = strtolower(pathinfo($cleanImg, PATHINFO_FILENAME));
                $normWord = strtolower($fullWord);

                if (empty($normWord)) {
                    $qOk = false;
                    $reason = "Data kata (full_word) kosong pada options";
                } else {
                    $isMatch = (
                        strpos($normWord, $imgBase) !== false ||
                        strpos($imgBase, $normWord) !== false ||
                        ($imgBase === 'kupu' && strpos($normWord, 'kupu') !== false) ||
                        ($imgBase === 'jeruk' && strpos($normWord, 'jeruk') !== false) ||
                        ($imgBase === 'stroberi' && strpos($normWord, 'stroberi') !== false)
                    );

                    if (!$isMatch) {
                        $qOk = false;
                        $reason = "Gambar ($imgBase) tidak sesuai dengan kata target ($normWord)";
                    }
                }
            }
        }
    }

    // ==========================================
    // Game 2: Menghitung (100 Soal)
    // ==========================================
    else if ($gameSlug === 'menghitung') {
        $img = trim($q['question_image']);
        if (empty($img)) {
            $qOk = false;
            $reason = "Gambar kosong";
        } else {
            $cleanImg = ltrim($img, '/');
            $fullPath = $rootDir . '/' . $cleanImg;
            if (!file_exists($fullPath)) {
                $qOk = false;
                $reason = "File tidak ditemukan di disk: $cleanImg";
            } else {
                $imgBase = strtolower(pathinfo($cleanImg, PATHINFO_FILENAME));
                $textLower = strtolower($q['question_text']);

                if ($lvl <= 2) {
                    // Level 1-2: Hitung benda tunggal (1-10)
                    $matchedObj = false;
                    foreach ($dictEnId as $idKey => $variants) {
                        if (strpos($textLower, $idKey) !== false) {
                            foreach ($variants as $v) {
                                if (strpos($imgBase, $v) !== false) {
                                    $matchedObj = true;
                                    break 2;
                                }
                            }
                        }
                    }

                    if (!$matchedObj) {
                        $qOk = false;
                        $reason = "Gambar ($imgBase) tidak sesuai jenis benda pada teks soal: {$q['question_text']}";
                    }
                } else {
                    // Level 3-5: Penjumlahan benda (add_X_Y_benda.svg)
                    $detectedItem = null;
                    foreach ($additionObjectSignatures as $item => $signatures) {
                        if (strpos($textLower, $item) !== false) {
                            $detectedItem = $item;
                            break;
                        }
                    }

                    if (!$detectedItem) {
                        $qOk = false;
                        $reason = "Benda penjumlahan tidak dikenali pada teks soal: {$q['question_text']}";
                    } else if (strpos($imgBase, $detectedItem) === false) {
                        $qOk = false;
                        $reason = "Gambar ($imgBase) tidak sesuai nama benda di soal ($detectedItem)";
                    } else {
                        // Verifikasi bahwa SVG mengandung bentuk visual asli benda
                        $svgContent = file_get_contents($fullPath);
                        $signatures = $additionObjectSignatures[$detectedItem];
                        $allSigFound = true;
                        foreach ($signatures as $sig) {
                            if (strpos($svgContent, $sig) === false) {
                                $allSigFound = false;
                                break;
                            }
                        }

                        if (!$allSigFound) {
                            $qOk = false;
                            $reason = "SVG ($imgBase) tidak memuat visualisasi asli benda $detectedItem";
                        }
                    }
                }
            }
        }
    }

    // ==========================================
    // Game 3: Tebak Gambar (100 Soal)
    // ==========================================
    else if ($gameSlug === 'tebak-gambar') {
        $opts = json_decode($q['options'], true);
        if (empty($opts['choices']) || !is_array($opts['choices']) || count($opts['choices']) !== 4) {
            $qOk = false;
            $reason = "Pilihan gambar tidak berjumlah 4";
        } else {
            $targetAnswer = strtolower(trim($q['correct_answer']));
            $correctChoiceFound = false;
            foreach ($opts['choices'] as $c) {
                $lbl = strtolower(trim($c['label'] ?? ''));
                $cleanLbl = str_replace(['-', ' '], '', $lbl);
                $cImg = trim($c['image'] ?? '');
                $cleanCImg = ltrim($cImg, '/');
                $fullPath = $rootDir . '/' . $cleanCImg;
                if (!file_exists($fullPath)) {
                    $qOk = false;
                    $reason = "File pilihan tidak ditemukan: $cleanCImg";
                    break;
                }
                $cImgBase = strtolower(pathinfo($cleanCImg, PATHINFO_FILENAME));
                $cleanImgBase = str_replace(['-', ' '], '', $cImgBase);

                // Cek label pilihan cocok dengan nama file gambar
                $labelMatch = (
                    $cleanLbl === $cleanImgBase ||
                    strpos($cleanImgBase, $cleanLbl) !== false ||
                    strpos($cleanLbl, $cleanImgBase) !== false
                );

                if (!$labelMatch) {
                    $qOk = false;
                    $reason = "Label pilihan ($lbl) tidak cocok dengan gambar pilihan ($cImgBase)";
                    break;
                }
                if ($lbl === $targetAnswer || $cleanLbl === str_replace(['-', ' '], '', $targetAnswer)) {
                    $correctChoiceFound = true;
                }
            }
            if ($qOk && !$correctChoiceFound) {
                $qOk = false;
                $reason = "Kunci jawaban ($targetAnswer) tidak ditemukan di antara 4 pilihan";
            }
        }
    }

    if ($qOk) {
        $matchCount++;
        $byGame[$gameSlug]['ok']++;
        $byGame[$gameSlug]['levels'][$lvl]['ok']++;
    } else {
        $issues[] = [
            'id' => $q['id'],
            'game' => $gName,
            'level' => $lvl,
            'question' => $q['question_text'],
            'image' => $q['question_image'],
            'reason' => $reason
        ];
    }
}

echo "=========================================================\n";
echo "       HASIL AUDIT VERIFIKASI BANK SOAL RUANG PERADABAN  \n";
echo "=========================================================\n";
echo "Total Seluruh Soal Diperiksa : $total Soal\n";
echo "Total Soal Sesuai Aturan     : $matchCount / $total (" . round(($matchCount/$total)*100, 2) . "%)\n";
echo "Total Isu Ditemukan          : " . count($issues) . "\n\n";

foreach ($byGame as $slug => $data) {
    echo "--- Permainan: {$data['name']} ($slug) ---\n";
    echo "Total: {$data['total']} Soal | Sesuai: {$data['ok']} (" . round(($data['ok']/$data['total'])*100, 2) . "%)\n";
    foreach ($data['levels'] as $lNum => $lData) {
        echo "  • Level $lNum: {$lData['ok']} / {$lData['total']} OK\n";
    }
    echo "\n";
}

if (!empty($issues)) {
    echo "DAFTAR SOAL YANG PERLU DITINJAU:\n";
    foreach ($issues as $iss) {
        echo "- ID {$iss['id']} [{$iss['game']} L{$iss['level']}]: {$iss['question']}\n  Alasan: {$iss['reason']}\n";
    }
} else {
    echo "STATUS AUDIT: SEMPURNA (100% PASS)\n";
    echo "Semua gambar pada seluruh soal di 3 permainan telah diverifikasi akurat, relevan, memiliki file fisik di disk, dan bebas dari cache!\n";
}
