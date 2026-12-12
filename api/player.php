<?php
/**
 * Player API Endpoint
 * Handles device registration (1 Perangkat = 1 Anak), player profile, stats, and auto resume
 * RUANG PERADABAN
 */

require_once __DIR__ . '/../includes/functions.php';

header('Content-Type: application/json; charset=utf-8');

$action = $_GET['action'] ?? '';
$pdo = get_db_connection();

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    $rawInput = file_get_contents('php://input');
    $input = json_decode($rawInput, true) ?? $_POST;
} else {
    $input = $_GET;
}

switch ($action) {
    // 1. Ambil Profil Pemain Aktif Saat Ini
    case 'get_my_profile':
    case 'get_device_player':
        $player = get_current_player();
        if ($player) {
            $activeSession = get_active_game_session($player['id']);
            json_response([
                'success' => true,
                'bound' => true,
                'player' => $player,
                'active_session' => $activeSession
            ]);
        } else {
            json_response([
                'success' => true,
                'bound' => false,
                'message' => 'Belum ada profil adik yang masuk.'
            ]);
        }
        break;

    // Ambil Sesi Permainan Aktif / Tertunda (Auto Resume)
    case 'get_active_session':
        $player = get_current_player();
        $playerId = $player ? (int)$player['id'] : (int)($input['player_id'] ?? ($_SESSION['player_id'] ?? 0));
        if ($playerId <= 0) {
            json_response(['success' => false, 'message' => 'Profil anak tidak ditemukan.'], 404);
        }
        $activeSession = get_active_game_session($playerId);
        json_response([
            'success' => true,
            'data' => $activeSession
        ]);
        break;

    // Ambil daftar pemain yang tersimpan (Kompatibilitas)
    case 'get_device_players':
        $player = get_current_player();
        if ($player) {
            json_response(['success' => true, 'players' => [$player]]);
        }
        json_response(['success' => true, 'players' => []]);
        break;

    // 2. Daftar atau Masuk Profil Anak
    case 'register_or_login':
    case 'register_first_time':
        $name = trim($input['name'] ?? '');
        $avatar = trim($input['avatar'] ?? 'bear');
        $passedToken = trim($input['device_token'] ?? ($_SERVER['HTTP_X_DEVICE_TOKEN'] ?? ''));

        if (empty($name)) {
            json_response(['success' => false, 'message' => 'Nama adik wajib diisi ya!'], 400);
        }

        if (mb_strlen($name) < 2 || mb_strlen($name) > 30) {
            json_response(['success' => false, 'message' => 'Nama adik antara 2 sampai 30 huruf.'], 400);
        }

        try {
            $res = register_device_and_player($name, $avatar, $passedToken);
            if (empty($res['success']) || empty($res['player'])) {
                $errMsg = $res['message'] ?? 'Gagal menyimpan profil pemain ke database.';
                json_response([
                    'success' => false,
                    'message' => $errMsg
                ], 500);
            }

            json_response([
                'success' => true,
                'already_bound' => !empty($res['already_bound']),
                'device_token' => $res['device_token'] ?? '',
                'message' => $res['message'] ?? 'Profil adik berhasil masuk.',
                'player' => $res['player']
            ]);
        } catch (Throwable $e) {
            error_log('[RUANG_PERADABAN] Exception register_first_time: ' . $e->getMessage() . ' in ' . $e->getFile() . ':' . $e->getLine());
            json_response([
                'success' => false,
                'message' => 'Terjadi kesalahan sistem saat mendaftarkan profil (' . clean($e->getMessage()) . '). Silakan coba lagi.'
            ], 500);
        }
        break;

    // 3. Ambil Detail Progres & Statistik Pemain
    case 'get_player_details':
        $player = get_current_player();
        $playerId = (int)($input['player_id'] ?? ($player['id'] ?? ($_SESSION['player_id'] ?? 0)));
        if ($playerId <= 0) {
            json_response(['success' => false, 'message' => 'Pemain tidak ditemukan.'], 404);
        }

        $stmt = $pdo->prepare("SELECT * FROM players WHERE id = ?");
        $stmt->execute([$playerId]);
        $playerRow = $stmt->fetch();

        if (!$playerRow) {
            json_response(['success' => false, 'message' => 'Pemain tidak ditemukan di database.'], 404);
        }

        // Progres per game
        $stmt = $pdo->prepare("
            SELECT g.id as game_id, g.name as game_name, g.slug, g.description, g.image, g.badge_color,
                   COALESCE(pp.current_level, 1) as current_level,
                   COALESCE(pp.highest_unlocked_level, 1) as highest_unlocked_level,
                   COALESCE(pp.total_score, 0) as total_score,
                   COALESCE(pp.total_stars, 0) as total_stars
            FROM games g
            LEFT JOIN player_progress pp ON g.id = pp.game_id AND pp.player_id = ?
            WHERE g.status = 'active'
            ORDER BY g.id ASC
        ");
        $stmt->execute([$playerId]);
        $gameProgress = $stmt->fetchAll();

        // Hitung total skor dan total bintang akumulasi
        $totalScore = 0;
        $totalStars = 0;
        $highestLevelOverall = 1;
        foreach ($gameProgress as $gp) {
            $totalScore += (int)$gp['total_score'];
            $totalStars += (int)$gp['total_stars'];
            if ((int)$gp['highest_unlocked_level'] > $highestLevelOverall) {
                $highestLevelOverall = (int)$gp['highest_unlocked_level'];
            }
        }

        // Achievements yang didapat
        $stmt = $pdo->prepare("
            SELECT a.id, a.name, a.description, a.icon, pa.earned_at
            FROM achievements a
            INNER JOIN player_achievements pa ON a.id = pa.achievement_id
            WHERE pa.player_id = ?
            ORDER BY pa.earned_at DESC
        ");
        $stmt->execute([$playerId]);
        $earnedAchievements = $stmt->fetchAll();

        // Semua achievements yang ada untuk perbandingan
        $allAchievements = $pdo->query("SELECT * FROM achievements ORDER BY id ASC")->fetchAll();

        // Ambil sesi aktif yang tertunda
        $activeSession = get_active_game_session($playerId);

        json_response([
            'success' => true,
            'player' => $playerRow,
            'stats' => [
                'total_score' => $totalScore,
                'total_stars' => $totalStars,
                'highest_level' => $highestLevelOverall
            ],
            'games' => $gameProgress,
            'earned_achievements' => $earnedAchievements,
            'all_achievements' => $allAchievements,
            'active_session' => $activeSession
        ]);
        break;

    // 4. Update Avatar Pemain
    case 'update_avatar':
        $player = get_current_player();
        $playerId = (int)($player['id'] ?? ($input['player_id'] ?? ($_SESSION['player_id'] ?? 0)));
        $avatar = trim($input['avatar'] ?? 'bear');
        $allowedAvatars = ['bear', 'cat', 'rabbit', 'panda', 'lion', 'star'];
        if (!in_array($avatar, $allowedAvatars)) {
            $avatar = 'bear';
        }

        if ($playerId > 0) {
            $stmt = $pdo->prepare("UPDATE players SET avatar = ? WHERE id = ?");
            $stmt->execute([$avatar, $playerId]);
            $_SESSION['player_avatar'] = $avatar;
            json_response(['success' => true, 'avatar' => $avatar]);
        }
        json_response(['success' => false, 'message' => 'Pemain tidak valid.'], 400);
        break;

    default:
        json_response(['success' => false, 'message' => 'Aksi tidak dikenali.'], 400);
}
