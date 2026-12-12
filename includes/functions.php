<?php
/**
 * Global Helper Functions
 * RUANG PERADABAN
 */

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/app.php';

// Sanitasi string untuk output HTML
function clean($data) {
    if (is_array($data)) {
        return array_map('clean', $data);
    }
    return htmlspecialchars(trim((string)$data), ENT_QUOTES, 'UTF-8');
}

// Kirim response JSON
function json_response($data, $statusCode = 200) {
    http_response_code($statusCode);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

// Redirect URL aman (HTTP header atau fallback JS/meta)
function redirect($url) {
    if (!headers_sent()) {
        header('Location: ' . $url);
        exit;
    }
    echo '<script>window.location.href = ' . json_encode($url) . ';</script>';
    echo '<noscript><meta http-equiv="refresh" content="0;url=' . htmlspecialchars($url, ENT_QUOTES, 'UTF-8') . '"></noscript>';
    exit;
}

// Ambil pengaturan sistem dari database
function get_setting($key, $default = '') {
    try {
        $pdo = get_db_connection();
        $stmt = $pdo->prepare("SELECT setting_value FROM settings WHERE setting_key = ?");
        $stmt->execute([$key]);
        $val = $stmt->fetchColumn();
        return $val !== false ? $val : $default;
    } catch (Exception $e) {
        return $default;
    }
}

// Set atau update pengaturan sistem
function set_setting($key, $value) {
    $pdo = get_db_connection();
    $stmt = $pdo->prepare("INSERT INTO settings (setting_key, setting_value) VALUES (?, ?) 
                           ON DUPLICATE KEY UPDATE setting_value = ?");
    return $stmt->execute([$key, $value, $value]);
}

// Hash device token untuk disimpan di database
function hash_device_token($token) {
    return hash('sha256', (string)$token);
}

// Generate & Verify CSRF Token
function generate_csrf_token() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verify_csrf_token($token) {
    if (empty($_SESSION['csrf_token']) || empty($token)) {
        return false;
    }
    return hash_equals($_SESSION['csrf_token'], (string)$token);
}

// Hitung Bintang berdasarkan jumlah jawaban benar
function calculate_stars($correctCount, $totalQuestions = 20) {
    $tier3 = (int)get_setting('stars_tier_3', 18);
    $tier2 = (int)get_setting('stars_tier_2', 15);
    $tier1 = (int)get_setting('stars_tier_1', 10);
    
    if ($correctCount >= $tier3) {
        return 3;
    } elseif ($correctCount >= $tier2) {
        return 2;
    } elseif ($correctCount >= $tier1) {
        return 1;
    }
    return 0;
}

// Periksa dan berikan achievement kepada pemain
function check_and_award_achievements($playerId) {
    $pdo = get_db_connection();
    $awarded = [];

    // Ambil data statistik pemain
    $stmt = $pdo->prepare("SELECT SUM(total_score) as all_score, SUM(total_stars) as all_stars FROM player_progress WHERE player_id = ?");
    $stmt->execute([$playerId]);
    $progStats = $stmt->fetch();
    $totalStars = (int)($progStats['all_stars'] ?? 0);

    // Ambil total benar dari semua sesi
    $stmt = $pdo->prepare("SELECT SUM(correct_answers) as sum_correct, COUNT(DISTINCT game_id) as games_played FROM game_sessions WHERE player_id = ?");
    $stmt->execute([$playerId]);
    $sessionStats = $stmt->fetch();
    $totalCorrect = (int)($sessionStats['sum_correct'] ?? 0);
    $gamesPlayed = (int)($sessionStats['games_played'] ?? 0);

    // Cek apakah ada level 1 yang lulus
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM game_sessions gs 
                           JOIN levels l ON gs.level_id = l.id 
                           WHERE gs.player_id = ? AND l.level_number = 1 AND gs.is_passed = 1");
    $stmt->execute([$playerId]);
    $passedLevel1 = ((int)$stmt->fetchColumn()) > 0;

    // Cek apakah ada level 5 yang lulus sempurna (20/20)
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM game_sessions gs 
                           JOIN levels l ON gs.level_id = l.id 
                           WHERE gs.player_id = ? AND l.level_number = 5 AND gs.is_passed = 1 AND gs.correct_answers = gs.total_questions");
    $stmt->execute([$playerId]);
    $passedLevel5Perfect = ((int)$stmt->fetchColumn()) > 0;

    // Cek semua achievements
    $achievements = $pdo->query("SELECT * FROM achievements")->fetchAll();
    foreach ($achievements as $ach) {
        $qualified = false;
        switch ($ach['condition_type']) {
            case 'first_star':
                if ($totalStars >= 1) $qualified = true;
                break;
            case 'pass_level_1':
                if ($passedLevel1) $qualified = true;
                break;
            case 'correct_10':
                if ($totalCorrect >= 10) $qualified = true;
                break;
            case 'play_all_games':
                if ($gamesPlayed >= 3) $qualified = true;
                break;
            case 'total_stars_15':
                if ($totalStars >= 15) $qualified = true;
                break;
            case 'perfect_level_5':
                if ($passedLevel5Perfect) $qualified = true;
                break;
        }

        if ($qualified) {
            // Masukkan ke player_achievements jika belum ada
            $ins = $pdo->prepare("INSERT IGNORE INTO player_achievements (player_id, achievement_id) VALUES (?, ?)");
            $ins->execute([$playerId, $ach['id']]);
            if ($ins->rowCount() > 0) {
                $awarded[] = $ach;
            }
        }
    }

    return $awarded;
}

// Validasi & Simpan File Upload
function handle_image_upload($file, $targetDir, $prefix = 'img_') {
    if (!isset($file['error']) || is_array($file['error'])) {
        throw new RuntimeException('Parameter file tidak valid.');
    }

    switch ($file['error']) {
        case UPLOAD_ERR_OK:
            break;
        case UPLOAD_ERR_NO_FILE:
            return null;
        case UPLOAD_ERR_INI_SIZE:
        case UPLOAD_ERR_FORM_SIZE:
            throw new RuntimeException('Ukuran file melebihi batas yang diizinkan (maksimal 3MB).');
        default:
            throw new RuntimeException('Terjadi kesalahan saat mengunggah file.');
    }

    if ($file['size'] > 3 * 1024 * 1024) {
        throw new RuntimeException('Ukuran file maksimal adalah 3MB.');
    }

    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mimeType = $finfo->file($file['tmp_name']);
    $allowedMimes = [
        'jpg'  => 'image/jpeg',
        'jpeg' => 'image/jpeg',
        'png'  => 'image/png',
        'webp' => 'image/webp',
        'svg'  => 'image/svg+xml',
        'svg'  => 'image/svg'
    ];

    $ext = array_search($mimeType, $allowedMimes, true);
    if ($ext === false) {
        // Fallback untuk file SVG jika mime terdeteksi sebagai image/svg, text/plain atau xml
        $originalExt = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        if ($originalExt === 'svg' && (strpos($mimeType, 'svg') !== false || strpos($mimeType, 'xml') !== false || strpos($mimeType, 'text') !== false)) {
            $ext = 'svg';
        } else {
            throw new RuntimeException('Format gambar tidak didukung. Gunakan JPG, PNG, WEBP, atau SVG.');
        }
    }

    if (!is_dir($targetDir)) {
        mkdir($targetDir, 0777, true);
    }

    $safeName = sprintf('%s%s_%s.%s', $prefix, date('Ymd_His'), bin2hex(random_bytes(4)), $ext);
    $targetPath = rtrim($targetDir, '/\\') . DIRECTORY_SEPARATOR . $safeName;

    if (!move_uploaded_file($file['tmp_name'], $targetPath)) {
        throw new RuntimeException('Gagal memindahkan file yang diunggah.');
    }

    // Return path relatif untuk database
    $rel = str_replace(str_replace('\\', '/', dirname(__DIR__)) . '/', '', str_replace('\\', '/', $targetPath));
    return $rel;
}

// Helper untuk format URL gambar dengan cache buster otomatis
function resolve_image_url($path) {
    if (empty($path)) {
        return base_url('assets/img/placeholder.svg');
    }
    if (strpos($path, 'http://') === 0 || strpos($path, 'https://') === 0) {
        if (strpos($path, '?') === false) {
            return $path . '?v=' . APP_VERSION;
        }
        return $path;
    }
    $cleanPath = ltrim($path, '/');
    $fullPath = dirname(__DIR__) . '/' . $cleanPath;
    $v = file_exists($fullPath) ? filemtime($fullPath) : APP_VERSION;
    return base_url($cleanPath) . '?v=' . $v;
}

// Rekam gambar ke tabel images secara konsisten
function record_image_to_catalog($filePath, $customName = '', $category = null) {
    if (empty($filePath) || strpos($filePath, 'placeholder') !== false) {
        return 0;
    }

    $pdo = get_db_connection();
    $normPath = str_replace('\\', '/', trim($filePath));

    // Tentukan kategori otomatis jika tidak diberikan
    if ($category === null) {
        if (strpos($normPath, 'choices') !== false) {
            $category = 'choices';
        } elseif (strpos($normPath, 'questions') !== false || strpos($normPath, 'count_') !== false) {
            $category = 'questions';
        } elseif (strpos($normPath, 'avatars') !== false) {
            $category = 'avatars';
        } else {
            $category = 'general';
        }
    }

    // Tentukan nama yang ramah jika belum ada
    if (empty($customName)) {
        $filename = pathinfo($normPath, PATHINFO_FILENAME);
        $name = str_replace(['_', '-'], ' ', $filename);
        $name = ucwords(trim($name));
        if (stripos($name, 'q ') === 0 || stripos($name, 'ch ') === 0 || stripos($name, 'lib ') === 0) {
            $name = 'Gambar ' . substr($name, 0, 20);
        }
        $customName = $name ?: 'Gambar Media';
    }

    $stmt = $pdo->prepare("
        INSERT INTO images (name, file_path, category, created_at)
        VALUES (?, ?, ?, NOW())
        ON DUPLICATE KEY UPDATE 
            name = IF(name = '' OR name IS NULL, VALUES(name), name),
            category = IF(category = 'general' AND VALUES(category) != 'general', VALUES(category), category)
    ");
    $stmt->execute([$customName, $normPath, $category]);

    $idStmt = $pdo->prepare("SELECT id FROM images WHERE file_path = ?");
    $idStmt->execute([$normPath]);
    return (int)$idStmt->fetchColumn();
}

// Periksa apakah sebuah gambar sedang digunakan dalam soal
function get_image_usage($filePathOrId) {
    if (empty($filePathOrId)) return [];
    $pdo = get_db_connection();
    
    if (is_numeric($filePathOrId)) {
        $imgId = (int)$filePathOrId;
        $stmt = $pdo->prepare("
            SELECT q.id, q.question_text, q.game_id, q.level_id, g.name as game_name 
            FROM questions q 
            JOIN games g ON q.game_id = g.id
            WHERE q.image_id = ?
        ");
        $stmt->execute([$imgId]);
        $res = $stmt->fetchAll();
        if (!empty($res)) return $res;
        
        // Ambil file_path untuk pengecekan di question_image dan options
        $stmtImg = $pdo->prepare("SELECT file_path FROM images WHERE id = ?");
        $stmtImg->execute([$imgId]);
        $filePathOrId = $stmtImg->fetchColumn() ?: '';
    }
    
    if (empty($filePathOrId)) return [];
    $normPath = str_replace('\\', '/', trim((string)$filePathOrId));
    
    $stmt = $pdo->prepare("
        SELECT q.id, q.question_text, q.game_id, q.level_id, g.name as game_name 
        FROM questions q 
        JOIN games g ON q.game_id = g.id
        WHERE q.question_image = ? OR q.options LIKE ?
    ");
    $stmt->execute([$normPath, '%' . $normPath . '%']);
    return $stmt->fetchAll();
}

// Sinkronisasi seluruh gambar yang ada pada soal dan direktori ke tabel images
function sync_images_catalog() {
    $pdo = get_db_connection();
    $recorded = 0;

    // 1. Ambil semua question_image dari tabel questions
    $stmt = $pdo->query("SELECT DISTINCT question_image FROM questions WHERE question_image IS NOT NULL AND question_image != ''");
    $questionImgs = $stmt->fetchAll(PDO::FETCH_COLUMN);
    foreach ($questionImgs as $img) {
        if (!empty($img)) {
            $basename = pathinfo($img, PATHINFO_FILENAME);
            $cleanName = ucwords(str_replace(['_', '-'], ' ', $basename));
            if (record_image_to_catalog($img, $cleanName, 'questions')) {
                $recorded++;
            }
        }
    }

    // 2. Ambil semua gambar dari pilihan options (Tebak Gambar)
    $stmt = $pdo->query("SELECT options FROM questions WHERE options IS NOT NULL AND options != ''");
    $allOptions = $stmt->fetchAll(PDO::FETCH_COLUMN);
    foreach ($allOptions as $optStr) {
        $opt = json_decode($optStr, true);
        if (!empty($opt['choices']) && is_array($opt['choices'])) {
            foreach ($opt['choices'] as $ch) {
                if (is_array($ch) && !empty($ch['image'])) {
                    $label = !empty($ch['label']) ? $ch['label'] : pathinfo($ch['image'], PATHINFO_FILENAME);
                    if (record_image_to_catalog($ch['image'], 'Pilihan ' . ucwords($label), 'choices')) {
                        $recorded++;
                    }
                }
            }
        }
    }

    // 3. Scan folder assets/img/questions/
    $baseAppDir = dirname(__DIR__);
    $dirQuestions = $baseAppDir . '/assets/img/questions';
    if (is_dir($dirQuestions)) {
        foreach (scandir($dirQuestions) as $f) {
            if ($f !== '.' && $f !== '..' && preg_match('/\.(svg|png|jpg|jpeg|webp)$/i', $f)) {
                $rel = 'assets/img/questions/' . $f;
                $label = ucwords(str_replace(['_', '-'], ' ', pathinfo($f, PATHINFO_FILENAME)));
                record_image_to_catalog($rel, $label, 'questions');
            }
        }
    }

    // 4. Scan folder assets/img/choices/
    $dirChoices = $baseAppDir . '/assets/img/choices';
    if (is_dir($dirChoices)) {
        foreach (scandir($dirChoices) as $f) {
            if ($f !== '.' && $f !== '..' && preg_match('/\.(svg|png|jpg|jpeg|webp)$/i', $f)) {
                $rel = 'assets/img/choices/' . $f;
                $label = ucwords(str_replace(['_', '-'], ' ', pathinfo($f, PATHINFO_FILENAME)));
                record_image_to_catalog($rel, $label, 'choices');
            }
        }
    }

    // 5. Scan folder assets/img/avatars/
    $dirAvatars = $baseAppDir . '/assets/img/avatars';
    if (is_dir($dirAvatars)) {
        foreach (scandir($dirAvatars) as $f) {
            if ($f !== '.' && $f !== '..' && preg_match('/\.(svg|png|jpg|jpeg|webp)$/i', $f)) {
                $rel = 'assets/img/avatars/' . $f;
                $label = 'Karakter ' . ucwords(str_replace(['_', '-'], ' ', pathinfo($f, PATHINFO_FILENAME)));
                record_image_to_catalog($rel, $label, 'avatars');
            }
        }
    }

    // 6. Scan uploads folders
    $scanUploads = [
        $baseAppDir . '/uploads/questions' => 'questions',
        $baseAppDir . '/uploads/choices' => 'choices',
        $baseAppDir . '/uploads/images' => 'general'
    ];
    foreach ($scanUploads as $dir => $cat) {
        if (is_dir($dir)) {
            $prefix = 'uploads/' . basename($dir) . '/';
            foreach (scandir($dir) as $f) {
                if ($f !== '.' && $f !== '..' && preg_match('/\.(svg|png|jpg|jpeg|webp)$/i', $f)) {
                    $rel = $prefix . $f;
                    $label = 'Unggahan ' . ucwords(str_replace(['_', '-'], ' ', pathinfo($f, PATHINFO_FILENAME)));
                    record_image_to_catalog($rel, $label, $cat);
                }
            }
        }
    }

    return $recorded;
}

// -------------------------------------------------------------
// SISTEM SATU PERANGKAT SATU ANAK (DEVICE LOCK) & AUTO RESUME
// -------------------------------------------------------------

// Dapatkan IP Client
function get_client_ip() {
    if (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
        $ips = explode(',', $_SERVER['HTTP_X_FORWARDED_FOR']);
        return trim($ips[0]);
    }
    return $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';
}

// Dapatkan User Agent Client
function get_client_user_agent() {
    return substr($_SERVER['HTTP_USER_AGENT'] ?? 'Unknown Browser', 0, 500);
}

// Dapatkan Device Token dari HTTP Header, Cookie, Session, atau POST
function get_device_token_from_request() {
    if (!empty($_SERVER['HTTP_X_DEVICE_TOKEN'])) {
        return trim((string)$_SERVER['HTTP_X_DEVICE_TOKEN']);
    }
    if (!empty($_COOKIE['rp_device_token'])) {
        return trim((string)$_COOKIE['rp_device_token']);
    }
    if (!empty($_SESSION['device_token'])) {
        return trim((string)$_SESSION['device_token']);
    }
    if (!empty($_POST['device_token'])) {
        return trim((string)$_POST['device_token']);
    }
    return '';
}


// Pasang Cookie Token Perangkat Persisten (10 Tahun, SameSite Lax)
function set_device_cookie($token) {
    $lifetime = time() + (86400 * 365 * 10);
    $isSecure = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || (isset($_SERVER['SERVER_PORT']) && $_SERVER['SERVER_PORT'] == 443);
    
    if (!headers_sent()) {
        @setcookie('rp_device_token', $token, [
            'expires' => $lifetime,
            'path' => '/',
            'domain' => '',
            'secure' => $isSecure,
            'httponly' => false,
            'samesite' => 'Lax'
        ]);
    }
    $_COOKIE['rp_device_token'] = $token;
}

// Dapatkan Profil Pemain Terikat di Perangkat Ini (Berdasarkan Device Token)
function get_current_device_player() {
    $pdo = get_db_connection();
    $token = get_device_token_from_request();

    if (empty($token)) {
        return null;
    }

    $tokenHash = hash_device_token($token);

    // Cari perangkat aktif berdasarkan token hash
    $stmt = $pdo->prepare("SELECT * FROM devices WHERE device_token_hash = ? AND status = 'active' LIMIT 1");
    $stmt->execute([$tokenHash]);
    $device = $stmt->fetch();

    // Migrasi transisi: jika device belum ada di tabel devices tetapi browser membawa player_id lama (misal Wahyu di Laptop)
    $hintPlayerId = !empty($_SERVER['HTTP_X_PLAYER_ID_HINT']) ? (int)$_SERVER['HTTP_X_PLAYER_ID_HINT'] : 0;
    $fallbackPlayerId = (int)(!empty($_SESSION['player_id']) ? $_SESSION['player_id'] : (!empty($_COOKIE['rp_player_id']) ? $_COOKIE['rp_player_id'] : $hintPlayerId));

    if ((!$device || empty($device['player_id'])) && $fallbackPlayerId > 0) {
        $chk = $pdo->prepare("SELECT id, device_id FROM players WHERE id = ?");
        $chk->execute([$fallbackPlayerId]);
        $targetPlayer = $chk->fetch();
        if ($targetPlayer) {
            $targetDevId = (int)($targetPlayer['device_id'] ?? 0);
            $canBind = ($targetDevId <= 0);
            if (!$canBind && $device && (int)$device['id'] === $targetDevId) {
                $canBind = true;
            }
            if ($canBind) {
                if (!$device) {
                    $ins = $pdo->prepare("INSERT INTO devices (device_token_hash, player_id, ip_address, user_agent, status, created_at, last_seen) VALUES (?, ?, ?, ?, 'active', NOW(), NOW())");
                    $ins->execute([$tokenHash, $fallbackPlayerId, get_client_ip(), get_client_user_agent()]);
                    $devId = (int)$pdo->lastInsertId();
                    $pdo->prepare("UPDATE devices SET device_code = ? WHERE id = ?")->execute([sprintf('DEVICE%03d', $devId), $devId]);
                    $pdo->prepare("UPDATE players SET device_id = ? WHERE id = ?")->execute([$devId, $fallbackPlayerId]);
                } else {
                    $pdo->prepare("UPDATE devices SET player_id = ?, status = 'active', last_seen = NOW() WHERE id = ?")->execute([$fallbackPlayerId, $device['id']]);
                    $pdo->prepare("UPDATE players SET device_id = ? WHERE id = ?")->execute([$device['id'], $fallbackPlayerId]);
                }
                
                $stmt = $pdo->prepare("SELECT * FROM devices WHERE device_token_hash = ? AND status = 'active' LIMIT 1");
                $stmt->execute([$tokenHash]);
                $device = $stmt->fetch();
            }
        }
    }

    if (!$device || empty($device['player_id'])) {
        return null;
    }

    // Ambil data profil anak terikat
    $stmt = $pdo->prepare("
        SELECT p.*,
               COALESCE(SUM(pp.total_score), 0) as total_score,
               COALESCE(SUM(pp.total_stars), 0) as total_stars,
               COALESCE(MAX(pp.highest_unlocked_level), 1) as max_level
        FROM players p
        LEFT JOIN player_progress pp ON p.id = pp.player_id
        WHERE p.id = ?
        GROUP BY p.id
    ");
    $stmt->execute([(int)$device['player_id']]);
    $player = $stmt->fetch();

    if ($player) {
        // Update waktu aktif perangkat
        $up = $pdo->prepare("UPDATE devices SET last_seen = NOW(), ip_address = ?, user_agent = ? WHERE id = ?");
        $up->execute([get_client_ip(), get_client_user_agent(), $device['id']]);

        // Simpan ke session PHP
        $_SESSION['player_id'] = $player['id'];
        $_SESSION['player_name'] = $player['name'];
        $_SESSION['player_avatar'] = $player['avatar'];
        $_SESSION['player_code'] = $player['player_code'];
        $_SESSION['device_id'] = $device['id'];
        $_SESSION['device_token'] = $token;

        return $player;
    }

    return null;
}

// Alias get_current_player
function get_current_player() {
    return get_current_device_player();
}

// Daftarkan Perangkat & Profil Pemain Baru (Strict Perangkat: 1 Perangkat = 1 Player ID Sendiri)
function register_device_and_player($name, $avatar = 'bear', $passedToken = '') {
    $pdo = get_db_connection();
    $token = !empty($passedToken) ? trim($passedToken) : get_device_token_from_request();

    // Buat token unik jika belum ada
    if (empty($token)) {
        $token = bin2hex(random_bytes(32));
    }

    set_device_cookie($token);
    $tokenHash = hash_device_token($token);
    $ip = get_client_ip();
    $ua = get_client_user_agent();

    // 1. Cek apakah perangkat ini sudah terdaftar di tabel devices
    $stmt = $pdo->prepare("SELECT * FROM devices WHERE device_token_hash = ? LIMIT 1");
    $stmt->execute([$tokenHash]);
    $existingDevice = $stmt->fetch();

    // Jika perangkat ini sudah memiliki profil terikat aktif, gunakan profil perangkat ini
    if ($existingDevice && !empty($existingDevice['player_id']) && $existingDevice['status'] === 'active') {
        $chkP = $pdo->prepare("SELECT id FROM players WHERE id = ?");
        $chkP->execute([(int)$existingDevice['player_id']]);
        if ($chkP->fetchColumn()) {
            $player = get_current_device_player();
            if ($player) {
                return [
                    'success' => true,
                    'already_bound' => true,
                    'device_token' => $token,
                    'message' => 'Perangkat ini sudah memiliki profil aktif.',
                    'player' => $player
                ];
            }
        }
    }

    // 2. KARENA PERANGKAT BARU: JANGAN CARI BERDASARKAN NAMA!
    // SELALU BUAT PLAYER ID BARU YANG UNIK UNTUK PERANGKAT INI!
    $cleanName = strtoupper(trim(clean($name)));
    if (empty($cleanName)) {
        $cleanName = 'ADIK HEBAT';
    }

    $stmt = $pdo->prepare("INSERT INTO players (name, avatar, created_at, updated_at) VALUES (?, ?, NOW(), NOW())");
    $stmt->execute([$cleanName, $avatar]);
    $playerId = (int)$pdo->lastInsertId();

    $playerCode = sprintf('PLAYER%03d', $playerId);
    $pdo->prepare("UPDATE players SET player_code = ? WHERE id = ?")->execute([$playerCode, $playerId]);

    // 3. Simpan relasi ke tabel devices
    if ($existingDevice) {
        $deviceId = (int)$existingDevice['id'];
        $pdo->prepare("UPDATE devices SET player_id = ?, status = 'active', ip_address = ?, user_agent = ?, last_seen = NOW() WHERE id = ?")
            ->execute([$playerId, $ip, $ua, $deviceId]);
    } else {
        $stmt = $pdo->prepare("INSERT INTO devices (device_token_hash, player_id, ip_address, user_agent, status, created_at, last_seen) VALUES (?, ?, ?, ?, 'active', NOW(), NOW())");
        $stmt->execute([$tokenHash, $playerId, $ip, $ua]);
        $deviceId = (int)$pdo->lastInsertId();

        $devCode = sprintf('DEVICE%03d', $deviceId);
        $pdo->prepare("UPDATE devices SET device_code = ? WHERE id = ?")->execute([$devCode, $deviceId]);
    }

    $pdo->prepare("UPDATE players SET device_id = ? WHERE id = ?")->execute([$deviceId, $playerId]);

    // 4. Inisialisasi progres permainan KHUSUS untuk PLAYER ID BARU ini (semua mulai dari 0 poin, 0 bintang, level 1)
    $games = $pdo->query("SELECT id FROM games WHERE status = 'active'")->fetchAll();
    $initProg = $pdo->prepare("INSERT IGNORE INTO player_progress (player_id, game_id, current_level, highest_unlocked_level, total_score, total_stars, updated_at) VALUES (?, ?, 1, 1, 0, 0, NOW())");
    foreach ($games as $g) {
        $initProg->execute([$playerId, $g['id']]);
    }

    // 5. Simpan session & cookie khusus perangkat ini
    $_SESSION['player_id'] = $playerId;
    $_SESSION['player_name'] = $cleanName;
    $_SESSION['player_avatar'] = $avatar;
    $_SESSION['player_code'] = $playerCode;
    $_SESSION['device_id'] = $deviceId;
    $_SESSION['device_token'] = $token;

    if (!headers_sent()) {
        $lifetime = time() + (86400 * 365 * 10);
        @setcookie('rp_player_id', (string)$playerId, [
            'expires' => $lifetime,
            'path' => '/',
            'domain' => '',
            'secure' => false,
            'httponly' => true,
            'samesite' => 'Lax'
        ]);
    }

    $player = get_current_device_player();
    if (!$player) {
        $player = [
            'id' => $playerId,
            'player_code' => $playerCode,
            'device_id' => $deviceId,
            'name' => $cleanName,
            'avatar' => $avatar,
            'total_score' => 0,
            'total_stars' => 0,
            'max_level' => 1
        ];
    }

    return [
        'success' => true,
        'already_bound' => false,
        'device_token' => $token,
        'message' => 'Profil adik berhasil didaftarkan khusus untuk perangkat ini.',
        'player' => $player
    ];
}

// Alias register_player
function register_player($name, $avatar = 'bear') {
    return register_device_and_player($name, $avatar);
}

// Ambil Sesi Permainan yang Sedang Berjalan / Terakhir Belum Selesai (Auto Resume)
function get_active_game_session($playerId) {
    $pdo = get_db_connection();
    $stmt = $pdo->prepare("
        SELECT gs.*, g.name as game_name, g.slug as game_slug, g.image as game_image,
               l.level_number, l.name as level_name, l.total_questions as level_total_q
        FROM game_sessions gs
        JOIN games g ON gs.game_id = g.id
        JOIN levels l ON gs.level_id = l.id
        WHERE gs.player_id = ? AND gs.status = 'in_progress' AND gs.current_question_index < gs.total_questions
        ORDER BY gs.last_played_at DESC
        LIMIT 1
    ");
    $stmt->execute([$playerId]);
    $session = $stmt->fetch();

    if (!$session) {
        return ['has_active_session' => false];
    }

    $qIndex = (int)$session['current_question_index'];
    $currentQNumber = min((int)$session['total_questions'], $qIndex + 1);

    return [
        'has_active_session' => true,
        'session_id' => (int)$session['id'],
        'game_id' => (int)$session['game_id'],
        'game_name' => $session['game_name'],
        'game_slug' => $session['game_slug'],
        'level_id' => (int)$session['level_id'],
        'level_number' => (int)$session['level_number'],
        'level_name' => $session['level_name'],
        'current_question_index' => $qIndex,
        'current_question_number' => $currentQNumber,
        'total_questions' => (int)$session['total_questions'],
        'score' => (int)$session['score'],
        'correct_answers' => (int)$session['correct_answers'],
        'wrong_answers' => (int)$session['wrong_answers'],
        'last_played_at' => $session['last_played_at'],
        'resume_url' => base_url('games/' . $session['game_slug'] . '.php?level=' . $session['level_number'])
    ];
}
