<?php
/**
 * Game Level Result Page
 * RUANG PERADABAN
 */

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';

$sessionId = isset($_GET['session_id']) ? (int)$_GET['session_id'] : 0;
$pdo = get_db_connection();

$stmt = $pdo->prepare("
    SELECT gs.*, l.level_number, l.name as level_name, l.passing_score, g.name as game_name, g.slug as game_slug, p.name as player_name, p.avatar as player_avatar
    FROM game_sessions gs
    JOIN levels l ON gs.level_id = l.id
    JOIN games g ON gs.game_id = g.id
    JOIN players p ON gs.player_id = p.id
    WHERE gs.id = ?
");
$stmt->execute([$sessionId]);
$session = $stmt->fetch();

if (!$session) {
    header('Location: ' . base_url('home.php'));
    exit;
}

$pageTitle = 'Hasil Permainan';
require_once __DIR__ . '/includes/header.php';

$isPassed = (bool)$session['is_passed'];
$correct = (int)$session['correct_answers'];
$wrong = (int)$session['wrong_answers'];
$total = (int)$session['total_questions'];
$score = (int)$session['score'];
$stars = (int)$session['stars'];
$levelNumber = (int)$session['level_number'];
$hasNextLevel = ($isPassed && $levelNumber < 5);
$nextLevelNum = $levelNumber + 1;

// Persentase Nilai (Skala 100)
$gradePercent = $total > 0 ? round(($correct / $total) * 100) : 0;
?>

<div class="container py-4 py-md-5">
    <div class="row justify-content-center">
        <div class="col-lg-8 col-xl-7">
            
            <div class="rp-card p-4 p-md-5 text-center position-relative">
                
                <?php if ($isPassed): ?>
                    <!-- Kartun Maskot Juara & Bintang -->
                    <div class="mb-3">
                        <span class="badge bg-warning text-dark px-4 py-2 rounded-pill fw-bold fs-6 shadow-sm mb-3">
                            <i class="fa-solid fa-trophy text-danger me-1"></i> <?= htmlspecialchars($session['game_name']) ?> &bull; Level <?= $levelNumber ?>
                        </span>
                        <h1 class="display-5 fw-bold text-success mb-2">SELAMAT! KAMU HEBAT! 🎉</h1>
                        <p class="text-secondary lead fw-semibold">
                            Luar biasa, Adik <strong><?= htmlspecialchars($session['player_name']) ?></strong>! Kamu berhasil menyelesaikan tantangan level ini!
                        </p>
                    </div>

                    <!-- Bintang Emas Berkilau -->
                    <div class="d-flex justify-content-center gap-3 my-4">
                        <?php for ($s = 1; $s <= 3; $s++): ?>
                            <div class="floating-icon" style="animation-delay: <?= ($s * 0.2) ?>s;">
                                <?php if ($s <= $stars): ?>
                                    <i class="fa-solid fa-star fa-3x text-warning" style="filter: drop-shadow(0 4px 6px rgba(255, 193, 7, 0.4));"></i>
                                <?php else: ?>
                                    <i class="fa-solid fa-star fa-3x text-muted opacity-25"></i>
                                <?php endif; ?>
                            </div>
                        <?php endfor; ?>
                    </div>

                    <div class="alert alert-success border-2 border-success rounded-4 d-inline-block px-4 py-2 mb-4">
                        <h4 class="mb-0 fw-bold text-success">
                            <i class="fa-solid fa-circle-check me-2"></i> STATUS: LULUS LEVEL <?= $levelNumber ?>!
                        </h4>
                    </div>

                <?php else: ?>
                    <!-- Tampilan Belum Lulus / Coba Lagi -->
                    <div class="mb-3">
                        <span class="badge bg-secondary-subtle text-dark px-4 py-2 rounded-pill fw-bold fs-6 shadow-sm mb-3">
                            <?= htmlspecialchars($session['game_name']) ?> &bull; Level <?= $levelNumber ?>
                        </span>
                        <h1 class="display-5 fw-bold text-warning mb-2">YUK, COBA LAGI! 💪</h1>
                        <p class="text-secondary lead fw-semibold">
                            Jangan menyerah, Adik <strong><?= htmlspecialchars($session['player_name']) ?></strong>! Sedikit lagi kamu pasti bisa lulus!
                        </p>
                    </div>

                    <div class="my-4">
                        <i class="fa-solid fa-heart fa-3x text-danger floating-icon"></i>
                    </div>

                    <div class="alert alert-warning border-2 border-warning rounded-4 d-inline-block px-4 py-2 mb-4">
                        <h5 class="mb-0 fw-bold text-dark">
                            Target kelulusan: minimal <?= $session['passing_score'] ?> jawaban benar.
                        </h5>
                    </div>
                <?php endif; ?>

                <!-- Rincian Hasil Soal -->
                <div class="row g-3 justify-content-center mb-4">
                    <div class="col-6 col-sm-3">
                        <div class="p-3 rounded-4 bg-light border border-success-subtle">
                            <div class="text-success fw-bold fs-2"><?= $correct ?></div>
                            <div class="small text-muted fw-bold">Jawaban Benar</div>
                        </div>
                    </div>
                    <div class="col-6 col-sm-3">
                        <div class="p-3 rounded-4 bg-light border border-danger-subtle">
                            <div class="text-danger fw-bold fs-2"><?= $wrong ?></div>
                            <div class="small text-muted fw-bold">Jawaban Salah</div>
                        </div>
                    </div>
                    <div class="col-6 col-sm-3">
                        <div class="p-3 rounded-4 bg-light border border-primary-subtle">
                            <div class="text-primary fw-bold fs-2"><?= $score ?></div>
                            <div class="small text-muted fw-bold">Total Poin</div>
                        </div>
                    </div>
                    <div class="col-6 col-sm-3">
                        <div class="p-3 rounded-4 bg-light border border-warning-subtle">
                            <div class="text-warning fw-bold fs-2"><?= $gradePercent ?>%</div>
                            <div class="small text-muted fw-bold">Nilai Akhir</div>
                        </div>
                    </div>
                </div>

                <!-- Tombol Aksi -->
                <div class="d-flex flex-column flex-sm-row justify-content-center gap-3 pt-2">
                    <?php if ($hasNextLevel): ?>
                        <a href="<?= base_url('games/' . $session['game_slug'] . '.php?level=' . $nextLevelNum) ?>" class="btn btn-rp btn-rp-green py-3 px-4 fs-5" onclick="Sounds.playClick()">
                            <i class="fa-solid fa-forward me-2"></i> Lanjut Level <?= $nextLevelNum ?>!
                        </a>
                    <?php endif; ?>

                    <a href="<?= base_url('games/' . $session['game_slug'] . '.php?level=' . $levelNumber) ?>" class="btn btn-rp btn-rp-yellow py-3 px-4 fs-5" onclick="Sounds.playClick()">
                        <i class="fa-solid fa-rotate-right me-2"></i> Mainkan Lagi Level <?= $levelNumber ?>
                    </a>

                    <a href="<?= base_url('home.php') ?>" class="btn btn-rp btn-rp-white py-3 px-4 fs-5" onclick="Sounds.playClick()">
                        <i class="fa-solid fa-house me-2"></i> Menu Utama
                    </a>
                </div>

            </div>

        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    <?php if ($isPassed): ?>
        // Efek Confetti & Fanfare Musik Kemenangan
        Sounds.playFanfare();
        launchConfetti(4500);
    <?php else: ?>
        // Efek Nada Penyemangat
        Sounds.playEncouragement();
    <?php endif; ?>
});
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
