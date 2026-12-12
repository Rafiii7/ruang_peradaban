<?php
/**
 * Game Progress & Session Completion API
 * Finalizes game results, computes stars, unlocks levels, and awards achievements
 */

require_once __DIR__ . '/../includes/functions.php';

header('Content-Type: application/json; charset=utf-8');

$pdo = get_db_connection();

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    json_response(['success' => false, 'message' => 'Hanya metode POST yang diizinkan.'], 405);
}

$rawInput = file_get_contents('php://input');
$input = json_decode($rawInput, true) ?? $_POST;

$sessionId = (int)($input['session_id'] ?? 0);
if ($sessionId <= 0) {
    json_response(['success' => false, 'message' => 'Session ID tidak valid.'], 400);
}

// 1. Ambil Data Sesi dan Level
$stmt = $pdo->prepare("
    SELECT gs.*, l.level_number, l.passing_score, l.total_questions as level_total_q, g.slug as game_slug, g.name as game_name
    FROM game_sessions gs
    JOIN levels l ON gs.level_id = l.id
    JOIN games g ON gs.game_id = g.id
    WHERE gs.id = ?
");
$stmt->execute([$sessionId]);
$session = $stmt->fetch();

if (!$session) {
    json_response(['success' => false, 'message' => 'Sesi tidak ditemukan.'], 404);
}

$playerId = (int)$session['player_id'];
$gameId = (int)$session['game_id'];
$levelId = (int)$session['level_id'];
$levelNumber = (int)$session['level_number'];
$passingScore = (int)$session['passing_score'];
$correctAnswers = (int)$session['correct_answers'];
$wrongAnswers = (int)$session['wrong_answers'];
$totalQuestions = (int)$session['total_questions'];
$score = (int)$session['score'];

// 2. Evaluasi Kelulusan & Bintang
$isPassed = ($correctAnswers >= $passingScore) ? 1 : 0;
$stars = calculate_stars($correctAnswers, $totalQuestions);

// 3. Update Status Game Session
$stmt = $pdo->prepare("
    UPDATE game_sessions 
    SET stars = ?,
        is_passed = ?,
        status = 'completed',
        completed_at = NOW()
    WHERE id = ?
");
$stmt->execute([$stars, $isPassed, $sessionId]);

// 4. Update Player Progress
// Cek progres saat ini
$stmt = $pdo->prepare("SELECT * FROM player_progress WHERE player_id = ? AND game_id = ?");
$stmt->execute([$playerId, $gameId]);
$prog = $stmt->fetch();

$currentHighest = $prog ? (int)$prog['highest_unlocked_level'] : 1;
$nextLevelToUnlock = $currentHighest;

if ($isPassed && $levelNumber >= $currentHighest && $levelNumber < 5) {
    $nextLevelToUnlock = $levelNumber + 1;
}

// Hitung total skor dan bintang pemain untuk game ini (akumulasi skor sesi)
$stmt = $pdo->prepare("
    SELECT COALESCE(SUM(score), 0) as cum_score, 
           COALESCE(SUM(stars), 0) as cum_stars
    FROM game_sessions 
    WHERE player_id = ? AND game_id = ? AND status = 'completed'
");
$stmt->execute([$playerId, $gameId]);
$cumStats = $stmt->fetch();
$cumScore = (int)$cumStats['cum_score'];
$cumStars = (int)$cumStats['cum_stars'];

if ($prog) {
    $stmt = $pdo->prepare("
        UPDATE player_progress 
        SET highest_unlocked_level = ?,
            current_level = ?,
            total_score = ?,
            total_stars = ?,
            updated_at = NOW()
        WHERE id = ?
    ");
    $stmt->execute([$nextLevelToUnlock, $levelNumber, $cumScore, $cumStars, $prog['id']]);
} else {
    $stmt = $pdo->prepare("
        INSERT INTO player_progress (player_id, game_id, current_level, highest_unlocked_level, total_score, total_stars)
        VALUES (?, ?, ?, ?, ?, ?)
    ");
    $stmt->execute([$playerId, $gameId, $levelNumber, $nextLevelToUnlock, $cumScore, $cumStars]);
}

// 5. Cek & Berikan Pencapaian (Achievements)
$newAchievements = check_and_award_achievements($playerId);

// 6. Cek apakah ada level berikutnya
$hasNextLevel = ($isPassed && $levelNumber < 5);
$nextLevelNum = $hasNextLevel ? ($levelNumber + 1) : null;

json_response([
    'success' => true,
    'session_id' => $sessionId,
    'game_name' => $session['game_name'],
    'game_slug' => $session['game_slug'],
    'level_number' => $levelNumber,
    'correct_answers' => $correctAnswers,
    'wrong_answers' => $wrongAnswers,
    'total_questions' => $totalQuestions,
    'score' => $score,
    'stars' => $stars,
    'is_passed' => (bool)$isPassed,
    'passing_score' => $passingScore,
    'has_next_level' => $hasNextLevel,
    'next_level' => $nextLevelNum,
    'new_achievements' => $newAchievements
]);
