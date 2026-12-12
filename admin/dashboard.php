<?php
/**
 * Admin Dashboard
 * RUANG PERADABAN
 */

require_once __DIR__ . '/../includes/auth.php';
require_admin_login();

$pageTitle = 'Dashboard Statistik';
$activePage = 'dashboard';
require_once __DIR__ . '/includes/header.php';

$pdo = get_db_connection();

// 1. Statistik Kartu Utama
$totalPlayers = (int)$pdo->query("SELECT COUNT(*) FROM players")->fetchColumn();
$totalGames = (int)$pdo->query("SELECT COUNT(*) FROM games")->fetchColumn();
$totalQuestions = (int)$pdo->query("SELECT COUNT(*) FROM questions")->fetchColumn();
$totalLevels = (int)$pdo->query("SELECT COUNT(*) FROM levels")->fetchColumn();
$totalSessions = (int)$pdo->query("SELECT COUNT(*) FROM game_sessions")->fetchColumn();

// Rata-rata Nilai Pemain (dalam persentase)
$stmt = $pdo->query("
    SELECT AVG(CASE WHEN total_questions > 0 THEN (correct_answers / total_questions) * 100 ELSE 0 END) 
    FROM game_sessions WHERE status = 'completed'
");
$avgScore = round((float)($stmt->fetchColumn() ?: 0), 1);

// 2. Data Grafik: Sesi per Game
$stmt = $pdo->query("
    SELECT g.name, COUNT(gs.id) as session_count
    FROM games g
    LEFT JOIN game_sessions gs ON g.id = gs.game_id
    GROUP BY g.id
");
$gameSessionStats = $stmt->fetchAll();
$gameLabels = array_column($gameSessionStats, 'name');
$gameCounts = array_column($gameSessionStats, 'session_count');

// 3. Data Grafik: Aktivitas Percobaan 7 Hari Terakhir
$stmt = $pdo->query("
    SELECT DATE_FORMAT(MIN(started_at), '%d %b') as play_date, COUNT(*) as cnt
    FROM game_sessions
    WHERE started_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)
    GROUP BY DATE(started_at)
    ORDER BY DATE(started_at) ASC
");
$dailyStats = $stmt->fetchAll();
$dateLabels = array_column($dailyStats, 'play_date');
$dateCounts = array_column($dailyStats, 'cnt');
if (empty($dateLabels)) {
    $dateLabels = [date('d M')];
    $dateCounts = [0];
}

// 4. Data Tabel: Aktivitas Sesi Permainan Terbaru
$stmt = $pdo->query("
    SELECT gs.*, p.name as player_name, p.avatar as player_avatar, g.name as game_name, l.level_number
    FROM game_sessions gs
    JOIN players p ON gs.player_id = p.id
    JOIN games g ON gs.game_id = g.id
    JOIN levels l ON gs.level_id = l.id
    ORDER BY gs.started_at DESC
    LIMIT 10
");
$recentSessions = $stmt->fetchAll();
?>

<!-- Baris Kartu Statistik -->
<div class="row g-3 mb-4">
    <div class="col-6 col-md-4 col-xl-2">
        <div class="stat-card">
            <div class="d-flex align-items-center justify-content-between mb-2">
                <span class="text-muted small fw-bold">TOTAL PEMAIN</span>
                <span class="badge bg-success-subtle text-success p-2 rounded-circle"><i class="fa-solid fa-users"></i></span>
            </div>
            <h3 class="fw-bold mb-0 text-success"><?= number_format($totalPlayers) ?></h3>
            <small class="text-muted">Anak Terdaftar</small>
        </div>
    </div>

    <div class="col-6 col-md-4 col-xl-2">
        <div class="stat-card">
            <div class="d-flex align-items-center justify-content-between mb-2">
                <span class="text-muted small fw-bold">PERMAINAN</span>
                <span class="badge bg-primary-subtle text-primary p-2 rounded-circle"><i class="fa-solid fa-gamepad"></i></span>
            </div>
            <h3 class="fw-bold mb-0 text-primary"><?= number_format($totalGames) ?></h3>
            <small class="text-muted">Game Aktif</small>
        </div>
    </div>

    <div class="col-6 col-md-4 col-xl-2">
        <div class="stat-card">
            <div class="d-flex align-items-center justify-content-between mb-2">
                <span class="text-muted small fw-bold">TOTAL SOAL</span>
                <span class="badge bg-warning-subtle text-warning p-2 rounded-circle"><i class="fa-solid fa-circle-question"></i></span>
            </div>
            <h3 class="fw-bold mb-0 text-warning"><?= number_format($totalQuestions) ?></h3>
            <small class="text-muted">Di Database</small>
        </div>
    </div>

    <div class="col-6 col-md-4 col-xl-2">
        <div class="stat-card">
            <div class="d-flex align-items-center justify-content-between mb-2">
                <span class="text-muted small fw-bold">TOTAL LEVEL</span>
                <span class="badge bg-info-subtle text-info p-2 rounded-circle"><i class="fa-solid fa-layer-group"></i></span>
            </div>
            <h3 class="fw-bold mb-0 text-info"><?= number_format($totalLevels) ?></h3>
            <small class="text-muted">5 Tiap Game</small>
        </div>
    </div>

    <div class="col-6 col-md-4 col-xl-2">
        <div class="stat-card">
            <div class="d-flex align-items-center justify-content-between mb-2">
                <span class="text-muted small fw-bold">TOTAL MAIN</span>
                <span class="badge bg-danger-subtle text-danger p-2 rounded-circle"><i class="fa-solid fa-play"></i></span>
            </div>
            <h3 class="fw-bold mb-0 text-danger"><?= number_format($totalSessions) ?></h3>
            <small class="text-muted">Sesi Permainan</small>
        </div>
    </div>

    <div class="col-6 col-md-4 col-xl-2">
        <div class="stat-card">
            <div class="d-flex align-items-center justify-content-between mb-2">
                <span class="text-muted small fw-bold">RATA NILAI</span>
                <span class="badge bg-secondary-subtle text-dark p-2 rounded-circle"><i class="fa-solid fa-chart-pie"></i></span>
            </div>
            <h3 class="fw-bold mb-0 text-dark"><?= $avgScore ?>%</h3>
            <small class="text-muted">Kelulusan Anak</small>
        </div>
    </div>
</div>

<!-- Grafik Statistik -->
<div class="row g-4 mb-4">
    <!-- Grafik 1: Aktivitas Bermain -->
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm rounded-4 p-4 h-100">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <h6 class="fw-bold text-dark mb-0"><i class="fa-solid fa-chart-area text-success me-2"></i>Tren Aktivitas Bermain Anak (7 Hari Terakhir)</h6>
                <span class="badge bg-light text-muted border">Frekuensi Bermain</span>
            </div>
            <div style="height: 280px;">
                <canvas id="chartActivity"></canvas>
            </div>
        </div>
    </div>

    <!-- Grafik 2: Distribusi Game -->
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm rounded-4 p-4 h-100">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <h6 class="fw-bold text-dark mb-0"><i class="fa-solid fa-pie-chart text-primary me-2"></i>Distribusi Permainan</h6>
                <span class="badge bg-light text-muted border">Per Game</span>
            </div>
            <div style="height: 280px; position: relative;">
                <canvas id="chartGameDistribution"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- Tabel Sesi Permainan Terbaru -->
<div class="card border-0 shadow-sm rounded-4">
    <div class="card-header bg-white border-0 py-3 d-flex align-items-center justify-content-between">
        <h6 class="fw-bold text-dark mb-0"><i class="fa-solid fa-clock-rotate-left text-warning me-2"></i>Sesi Permainan Terbaru</h6>
        <a href="<?= base_url('admin/results/index.php') ?>" class="btn btn-sm btn-outline-success rounded-pill px-3">
            Lihat Semua Riwayat <i class="fa-solid fa-arrow-right ms-1"></i>
        </a>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th class="ps-4">Pemain</th>
                    <th>Permainan</th>
                    <th>Level</th>
                    <th>Benar / Salah</th>
                    <th>Skor</th>
                    <th>Bintang</th>
                    <th>Status</th>
                    <th class="pe-4 text-end">Waktu</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($recentSessions)): ?>
                    <tr>
                        <td colspan="8" class="text-center py-4 text-muted">Belum ada aktivitas permainan yang tercatat.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($recentSessions as $s): ?>
                        <tr>
                            <td class="ps-4">
                                <div class="d-flex align-items-center gap-2">
                                    <img src="<?= base_url('assets/img/avatars/' . ($s['player_avatar'] ?: 'bear') . '.svg') ?>" width="32" height="32" class="rounded-circle" alt="Avatar">
                                    <span class="fw-bold"><?= clean($s['player_name']) ?></span>
                                </div>
                            </td>
                            <td><?= clean($s['game_name']) ?></td>
                            <td><span class="badge bg-info-subtle text-info fw-bold">Level <?= $s['level_number'] ?></span></td>
                            <td>
                                <span class="text-success fw-bold"><?= $s['correct_answers'] ?></span> / 
                                <span class="text-danger fw-bold"><?= $s['wrong_answers'] ?></span>
                            </td>
                            <td><strong class="text-primary"><?= $s['score'] ?></strong></td>
                            <td>
                                <?php for ($i = 0; $i < $s['stars']; $i++): ?>
                                    <i class="fa-solid fa-star text-warning" style="font-size: 11px;"></i>
                                <?php endfor; ?>
                                <?php if ($s['stars'] == 0): ?><span class="text-muted small">-</span><?php endif; ?>
                            </td>
                            <td>
                                <?php if ($s['is_passed']): ?>
                                    <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1 rounded-pill">Lulus</span>
                                <?php else: ?>
                                    <span class="badge bg-secondary-subtle text-secondary px-2 py-1 rounded-pill">Belum Lulus</span>
                                <?php endif; ?>
                            </td>
                            <td class="pe-4 text-end text-muted small">
                                <?= date('d M Y, H:i', strtotime($s['started_at'])) ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // 1. Chart Aktivitas Tren
    const ctxAct = document.getElementById('chartActivity').getContext('2d');
    new Chart(ctxAct, {
        type: 'line',
        data: {
            labels: <?= json_encode($dateLabels) ?>,
            datasets: [{
                label: 'Jumlah Percobaan Bermain',
                data: <?= json_encode($dateCounts) ?>,
                borderColor: '#2E7D32',
                backgroundColor: 'rgba(76, 175, 80, 0.15)',
                fill: true,
                tension: 0.35,
                borderWidth: 3,
                pointBackgroundColor: '#FF9800',
                pointRadius: 5
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                y: { beginAtZero: true, ticks: { precision: 0 } }
            }
        }
    });

    // 2. Chart Distribusi Permainan
    const ctxDist = document.getElementById('chartGameDistribution').getContext('2d');
    new Chart(ctxDist, {
        type: 'doughnut',
        data: {
            labels: <?= json_encode($gameLabels) ?>,
            datasets: [{
                data: <?= json_encode($gameCounts) ?>,
                backgroundColor: ['#4CAF50', '#FF9800', '#2196F3', '#9C27B0'],
                borderWidth: 2
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { position: 'bottom' }
            }
        }
    });
});
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
