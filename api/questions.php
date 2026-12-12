<?php
/**
 * Questions API Endpoint
 * Handles starting and resuming game sessions, fetching randomized questions, and level verification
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
    case 'start_session':
        $devPlayer = get_current_device_player();
        $playerId = $devPlayer ? (int)$devPlayer['id'] : (int)($input['player_id'] ?? ($_SESSION['player_id'] ?? 0));
        $gameSlug = trim($input['game_slug'] ?? '');
        $gameId = (int)($input['game_id'] ?? 0);
        $levelNumber = (int)($input['level_number'] ?? 1);

        if ($playerId <= 0) {
            json_response(['success' => false, 'message' => 'Sesi profil adik tidak valid. Silakan buka halaman awal.'], 400);
        }

        // Cari game berdasarkan ID atau slug
        if ($gameId > 0) {
            $stmt = $pdo->prepare("SELECT * FROM games WHERE id = ? AND status = 'active'");
            $stmt->execute([$gameId]);
        } else {
            $stmt = $pdo->prepare("SELECT * FROM games WHERE slug = ? AND status = 'active'");
            $stmt->execute([$gameSlug]);
        }
        $game = $stmt->fetch();
        if (!$game) {
            json_response(['success' => false, 'message' => 'Permainan tidak ditemukan atau tidak aktif.'], 404);
        }
        $gameId = (int)$game['id'];

        // Cari level data
        $stmt = $pdo->prepare("SELECT * FROM levels WHERE game_id = ? AND level_number = ? AND status = 'active'");
        $stmt->execute([$gameId, $levelNumber]);
        $level = $stmt->fetch();
        if (!$level) {
            json_response(['success' => false, 'message' => 'Level permainan tidak ditemukan.'], 404);
        }
        $levelId = (int)$level['id'];

        // Cek progres apakah level ini sudah terbuka untuk pemain
        $stmt = $pdo->prepare("SELECT highest_unlocked_level FROM player_progress WHERE player_id = ? AND game_id = ?");
        $stmt->execute([$playerId, $gameId]);
        $highestUnlocked = (int)($stmt->fetchColumn() ?: 1);

        if ($levelNumber > $highestUnlocked) {
            json_response([
                'success' => false, 
                'message' => 'Level ini masih terkunci! Selesaikan level sebelumnya terlebih dahulu.',
                'highest_unlocked' => $highestUnlocked
            ], 403);
        }

        // -------------------------------------------------------------
        // AUTO RESUME vs FRESH SESSION:
        // -------------------------------------------------------------
        $restart = !empty($input['restart']) || (isset($_GET['restart']) && $_GET['restart'] == '1');

        $stmt = $pdo->prepare("
            SELECT * FROM game_sessions 
            WHERE player_id = ? AND game_id = ? AND level_id = ? AND status = 'in_progress' AND current_question_index < total_questions
            ORDER BY last_played_at DESC 
            LIMIT 1
        ");
        $stmt->execute([$playerId, $gameId, $levelId]);
        $existingSession = $stmt->fetch();

        // Cek apakah ada soal aktif baru yang ditambahkan ke level ini setelah sesi lama dibuat
        $hasNewQuestionsSinceSession = false;
        if ($existingSession && !$restart) {
            $stCheck = $pdo->prepare("SELECT COUNT(*) FROM questions WHERE game_id = ? AND level_id = ? AND status = 'active' AND created_at > ?");
            $stCheck->execute([$gameId, $levelId, $existingSession['started_at']]);
            $newCount = (int)$stCheck->fetchColumn();
            if ($newCount > 0) {
                $hasNewQuestionsSinceSession = true;
            }
        }

        // Jika pemain minta restart atau ada soal baru yang baru ditambahkan admin, mulai sesi segar baru
        if ($existingSession && ($restart || $hasNewQuestionsSinceSession)) {
            $pdo->prepare("UPDATE game_sessions SET status = 'abandoned', last_played_at = NOW() WHERE id = ?")
                ->execute([$existingSession['id']]);
            $existingSession = false;
        }

        $isResumed = false;
        $sessionId = 0;
        $rawQuestions = [];
        $currentIndex = 0;
        $currentScore = 0;
        $correctCount = 0;
        $wrongCount = 0;
        $attemptNumber = 1;

        if ($existingSession) {
            // Pulihkan sesi sebelumnya
            $isResumed = true;
            $sessionId = (int)$existingSession['id'];
            $currentIndex = (int)$existingSession['current_question_index'];
            $currentScore = (int)$existingSession['score'];
            $correctCount = (int)$existingSession['correct_answers'];
            $wrongCount = (int)$existingSession['wrong_answers'];
            $attemptNumber = (int)$existingSession['attempt_number'];

            // Ambil urutan soal yang tersimpan
            $qOrder = !empty($existingSession['questions_order']) ? json_decode($existingSession['questions_order'], true) : [];

            if (!empty($qOrder) && is_array($qOrder)) {
                $placeholders = implode(',', array_fill(0, count($qOrder), '?'));
                $stmt = $pdo->prepare("
                    SELECT id, question_text, question_image, options, explanation
                    FROM questions 
                    WHERE id IN ($placeholders)
                ");
                $stmt->execute($qOrder);
                $qById = [];
                while ($row = $stmt->fetch()) {
                    $qById[$row['id']] = $row;
                }
                // Urutkan persis seperti urutan semula
                foreach ($qOrder as $qid) {
                    if (isset($qById[$qid])) {
                        $rawQuestions[] = $qById[$qid];
                    }
                }
            }

            // Jika urutan soal kosong (sesi lama), ambil soal dan simpan urutannya
            if (empty($rawQuestions)) {
                $stmt = $pdo->prepare("
                    SELECT id, question_text, question_image, options, explanation
                    FROM questions 
                    WHERE game_id = ? AND level_id = ? AND status = 'active'
                    ORDER BY id ASC
                ");
                $stmt->execute([$gameId, $levelId]);
                $rawQuestions = $stmt->fetchAll();

                $qIds = array_column($rawQuestions, 'id');
                $pdo->prepare("UPDATE game_sessions SET questions_order = ?, total_questions = ?, last_played_at = NOW() WHERE id = ?")
                    ->execute([json_encode($qIds), count($rawQuestions), $sessionId]);
            }

            // Update waktu aktif
            $pdo->prepare("UPDATE game_sessions SET last_played_at = NOW() WHERE id = ?")->execute([$sessionId]);

        } else {
            // Buat sesi baru
            $stmt = $pdo->prepare("SELECT COUNT(*) FROM game_sessions WHERE player_id = ? AND game_id = ? AND level_id = ?");
            $stmt->execute([$playerId, $gameId, $levelId]);
            $attemptNumber = ((int)$stmt->fetchColumn()) + 1;

            // Ambil seluruh soal aktif untuk level ini (urutkan soal baru terlebih dahulu)
            $stmtActive = $pdo->prepare("
                SELECT id, question_text, question_image, options, explanation, created_at
                FROM questions 
                WHERE game_id = ? AND level_id = ? AND status = 'active'
                ORDER BY created_at DESC, id DESC
            ");
            $stmtActive->execute([$gameId, $levelId]);
            $allActiveQuestions = $stmtActive->fetchAll();

            if (empty($allActiveQuestions)) {
                json_response(['success' => false, 'message' => 'Belum ada soal aktif yang tersedia untuk level ini.'], 404);
            }

            $totalActive = count($allActiveQuestions);
            $levelDefaultTarget = (int)($level['total_questions'] ?: 20);

            // Jika total soal aktif <= target level (misal 20) atau hingga 30 soal, mainkan SEMUA soal aktif tanpa ada yang terlewat!
            if ($totalActive <= $levelDefaultTarget || $totalActive <= 30) {
                $rawQuestions = $allActiveQuestions;
            } else {
                // Jika soal sangat banyak (>30), prioritaskan 5 soal terbaru + sisa acak
                $latest = array_slice($allActiveQuestions, 0, 5);
                $older = array_slice($allActiveQuestions, 5);
                shuffle($older);
                $needed = max(0, $levelDefaultTarget - count($latest));
                $rawQuestions = array_merge($latest, array_slice($older, 0, $needed));
            }

            // Acak urutan soal agar permainan bervariasi dan seru
            shuffle($rawQuestions);

            $sessionTotalQuestions = count($rawQuestions);
            $qIds = array_column($rawQuestions, 'id');

            // Buat record sesi permainan baru di database dengan urutan soal
            $stmt = $pdo->prepare("
                INSERT INTO game_sessions 
                (player_id, game_id, level_id, attempt_number, total_questions, current_question_index, questions_order, correct_answers, wrong_answers, score, stars, is_passed, status, started_at, last_played_at)
                VALUES (?, ?, ?, ?, ?, 0, ?, 0, 0, 0, 0, 0, 'in_progress', NOW(), NOW())
            ");
            $stmt->execute([$playerId, $gameId, $levelId, $attemptNumber, $sessionTotalQuestions, json_encode($qIds)]);
            $sessionId = (int)$pdo->lastInsertId();
            $currentIndex = 0;
            $currentScore = 0;
            $correctCount = 0;
            $wrongCount = 0;
        }

        $sessionTotalQuestions = count($rawQuestions);

        // Siapkan format soal untuk dikirim ke frontend
        $questionsPayload = [];
        foreach ($rawQuestions as $q) {
            $parsedOptions = json_decode($q['options'], true) ?: [];
            
            // Format URL gambar jika ada
            $imgUrl = !empty($q['question_image']) ? resolve_image_url($q['question_image']) : null;
            
            // Jika ada pilihan gambar di options, sesuaikan URL-nya
            if (isset($parsedOptions['choices']) && is_array($parsedOptions['choices'])) {
                foreach ($parsedOptions['choices'] as &$ch) {
                    if (is_array($ch) && isset($ch['image'])) {
                        $cleanRel = ltrim($ch['image'], '/');
                        // Validasi keberadaan file di disk
                        if (!empty($cleanRel) && file_exists(dirname(__DIR__) . '/' . $cleanRel)) {
                            $ch['image_url'] = resolve_image_url($cleanRel);
                        } else {
                            $ch['image_url'] = resolve_image_url('assets/img/placeholder.svg');
                        }
                        $ch['image'] = $ch['image_url'];
                    }
                }
            }

            $questionsPayload[] = [
                'id' => (int)$q['id'],
                'text' => $q['question_text'],
                'image' => $imgUrl,
                'options' => $parsedOptions
            ];
        }

        json_response([
            'success' => true,
            'resumed' => $isResumed,
            'session_id' => $sessionId,
            'current_index' => $currentIndex,
            'current_score' => $currentScore,
            'correct_count' => $correctCount,
            'wrong_count' => $wrongCount,
            'game' => [
                'id' => $game['id'],
                'name' => $game['name'],
                'slug' => $game['slug']
            ],
            'level' => [
                'id' => $level['id'],
                'number' => (int)$level['level_number'],
                'name' => $level['name'],
                'description' => $level['description'],
                'total_questions' => $sessionTotalQuestions,
                'passing_score' => (int)$level['passing_score']
            ],
            'attempt_number' => $attemptNumber,
            'questions' => $questionsPayload
        ]);
        break;

    default:
        json_response(['success' => false, 'message' => 'Aksi tidak valid.'], 400);
}
