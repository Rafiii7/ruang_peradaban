<?php
/**
 * Answer Submission API Endpoint
 * Verifies child answers server-side with PDO, records history, and calculates score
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
$questionId = (int)($input['question_id'] ?? 0);
$playerAnswer = trim((string)($input['player_answer'] ?? ''));

if ($sessionId <= 0 || $questionId <= 0) {
    json_response(['success' => false, 'message' => 'Session ID dan Question ID wajib diisi.'], 400);
}

// 1. Ambil Sesi Permainan
$stmt = $pdo->prepare("SELECT * FROM game_sessions WHERE id = ?");
$stmt->execute([$sessionId]);
$session = $stmt->fetch();

if (!$session) {
    json_response(['success' => false, 'message' => 'Sesi permainan tidak ditemukan.'], 404);
}

if ($session['status'] !== 'in_progress') {
    json_response(['success' => false, 'message' => 'Sesi permainan ini sudah selesai.'], 400);
}

// 2. Ambil Data Soal Asli dari Database
$stmt = $pdo->prepare("SELECT * FROM questions WHERE id = ? AND game_id = ?");
$stmt->execute([$questionId, $session['game_id']]);
$question = $stmt->fetch();

if (!$question) {
    json_response(['success' => false, 'message' => 'Soal tidak ditemukan dalam permainan ini.'], 404);
}

// 3. Periksa apakah soal ini sudah dijawab dalam sesi ini
$stmt = $pdo->prepare("SELECT id FROM session_answers WHERE session_id = ? AND question_id = ?");
$stmt->execute([$sessionId, $questionId]);
$existingAnswer = $stmt->fetch();

if ($existingAnswer) {
    json_response(['success' => false, 'message' => 'Soal ini sudah pernah dijawab pada sesi ini.'], 400);
}

// 4. Bandingkan Jawaban Pemain dengan Jawaban Benar (Case-insensitive)
$correctAnswer = trim((string)$question['correct_answer']);
$isCorrect = (strcasecmp($playerAnswer, $correctAnswer) === 0);

$pointsPerCorrect = (int)get_setting('points_per_correct', 10);
$addedScore = $isCorrect ? $pointsPerCorrect : 0;

// 5. Catat jawaban ke session_answers
$stmt = $pdo->prepare("
    INSERT INTO session_answers (session_id, question_id, player_answer, correct_answer, is_correct, answered_at)
    VALUES (?, ?, ?, ?, ?, NOW())
");
$stmt->execute([
    $sessionId,
    $questionId,
    $playerAnswer,
    $correctAnswer,
    $isCorrect ? 1 : 0
]);

// 6. Update ringkasan game_sessions (skor, benar/salah, indeks soal terakhir, waktu aktif)
$stmt = $pdo->prepare("
    UPDATE game_sessions 
    SET correct_answers = correct_answers + ?,
        wrong_answers = wrong_answers + ?,
        score = score + ?,
        current_question_index = current_question_index + 1,
        last_played_at = NOW()
    WHERE id = ?
");
$stmt->execute([
    $isCorrect ? 1 : 0,
    $isCorrect ? 0 : 1,
    $addedScore,
    $sessionId
]);

// Ambil status terbaru dari sesi
$stmt = $pdo->prepare("SELECT current_question_index, correct_answers, wrong_answers, score, total_questions FROM game_sessions WHERE id = ?");
$stmt->execute([$sessionId]);
$updatedSession = $stmt->fetch();

json_response([
    'success' => true,
    'is_correct' => $isCorrect,
    'correct_answer' => $correctAnswer,
    'explanation' => $question['explanation'] ?: ($isCorrect ? 'Jawaban kamu sangat tepat!' : 'Jawaban yang benar adalah ' . $correctAnswer),
    'current_stats' => [
        'current_question_index' => (int)$updatedSession['current_question_index'],
        'correct_answers' => (int)$updatedSession['correct_answers'],
        'wrong_answers' => (int)$updatedSession['wrong_answers'],
        'score' => (int)$updatedSession['score'],
        'total_questions' => (int)$updatedSession['total_questions']
    ]
]);
