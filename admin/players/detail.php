<?php
/**
 * Admin: Player Detail & Progress History
 * RUANG PERADABAN
 */

require_once __DIR__ . '/../../includes/auth.php';
require_admin_login();

$pdo = get_db_connection();
$playerId = (int)($_GET['id'] ?? 0);

$stmt = $pdo->prepare("SELECT p.*, d.device_code, d.created_at as dev_created, d.last_seen as dev_last_seen FROM players p LEFT JOIN devices d ON p.device_id = d.id WHERE p.id = ?");
$stmt->execute([$playerId]);
$player = $stmt->fetch();

if (!$player) {
    $_SESSION['flash_error'] = 'Pemain tidak ditemukan.';
    header('Location: ' . base_url('admin/players/index.php'));
    exit;
}

$pageTitle = 'Detail Profil Pemain';
$activePage = 'players';
require_once __DIR__ . '/../includes/header.php';

// Progres Per Game
$stmt = $pdo->prepare("
    SELECT g.name as game_name, g.slug, pp.*
    FROM games g
    LEFT JOIN player_progress pp ON g.id = pp.game_id AND pp.player_id = ?
    ORDER BY g.id ASC
");
$stmt->execute([$playerId]);
$progresses = $stmt->fetchAll();

// Pencapaian (Achievements) Pemain
$stmt = $pdo->prepare("
    SELECT a.*, pa.earned_at
    FROM achievements a
    JOIN player_achievements pa ON a.id = pa.achievement_id
    WHERE pa.player_id = ?
    ORDER BY pa.earned_at DESC
");
$stmt->execute([$playerId]);
$achievements = $stmt->fetchAll();

// Riwayat Sesi Permainan
$stmt = $pdo->prepare("
    SELECT gs.*, g.name as game_name, l.level_number
    FROM game_sessions gs
    JOIN games g ON gs.game_id = g.id
    JOIN levels l ON gs.level_id = l.id
    WHERE gs.player_id = ?
    ORDER BY gs.started_at DESC
    LIMIT 30
");
$stmt->execute([$playerId]);
$sessions = $stmt->fetchAll();
?>

<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <a href="<?= base_url('admin/players/index.php') ?>" class="btn btn-sm btn-outline-secondary rounded-pill px-3 mb-2">
            <i class="fa-solid fa-arrow-left me-1"></i> Kembali ke Daftar Pemain
        </a>
        <h4 class="fw-bold mb-0 text-dark">Profil &amp; Riwayat: <?= clean($player['name']) ?></h4>
    </div>
</div>

<div class="row g-4 mb-4">
    <!-- Info Ringkas -->
    <div class="col-md-4">
        <div class="card border-0 shadow-sm rounded-4 p-4 text-center h-100">
            <img src="<?= base_url('assets/img/avatars/' . ($player['avatar'] ?: 'bear') . '.svg') ?>" width="100" height="100" class="rounded-circle border border-4 border-warning mx-auto mb-3 shadow-sm" alt="Avatar">
            <h4 class="fw-bold text-dark mb-1"><?= clean($player['name']) ?></h4>
            <div class="text-muted small mb-3">ID Pemain: #<?= $player['id'] ?></div>
            
            <div class="list-group list-group-flush text-start small border-top pt-2">
                <?php if (!empty($player['device_code'])): ?>
                <div class="list-group-item px-0 d-flex justify-content-between">
                    <span class="text-muted">Kode Perangkat:</span>
                    <span class="fw-bold font-monospace text-primary"><?= clean($player['device_code']) ?></span>
                </div>
                <?php endif; ?>
                <div class="list-group-item px-0 d-flex justify-content-between">
                    <span class="text-muted">Bergabung:</span>
                    <span class="fw-bold"><?= date('d M Y, H:i', strtotime($player['created_at'])) ?></span>
                </div>
                <div class="list-group-item px-0 d-flex justify-content-between">
                    <span class="text-muted">Terakhir Diperbarui:</span>
                    <span class="fw-bold"><?= date('d M Y, H:i', strtotime($player['updated_at'])) ?></span>
                </div>
            </div>
        </div>
    </div>

    <!-- Progres Tiap Permainan -->
    <div class="col-md-8">
        <div class="card border-0 shadow-sm rounded-4 p-4 h-100">
            <h5 class="fw-bold text-dark mb-3"><i class="fa-solid fa-trophy text-warning me-2"></i>Status Level Setiap Permainan</h5>
            <div class="row g-3">
                <?php foreach ($progresses as $prog): ?>
                    <div class="col-md-4">
                        <div class="p-3 rounded-4 bg-light border border-success-subtle h-100">
                            <h6 class="fw-bold text-success mb-2"><?= clean($prog['game_name']) ?></h6>
                            <div class="d-flex justify-content-between mb-1 small">
                                <span class="text-muted">Level Terbuka:</span>
                                <span class="badge bg-success"><?= $prog['highest_unlocked_level'] ?? 1 ?> / 5</span>
                            </div>
                            <div class="d-flex justify-content-between mb-1 small">
                                <span class="text-muted">Total Skor:</span>
                                <strong><?= $prog['total_score'] ?? 0 ?></strong>
                            </div>
                            <div class="d-flex justify-content-between small">
                                <span class="text-muted">Bintang:</span>
                                <span class="text-warning fw-bold"><i class="fa-solid fa-star"></i> <?= $prog['total_stars'] ?? 0 ?></span>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <!-- Pencapaian -->
            <h6 class="fw-bold text-dark mt-4 mb-2"><i class="fa-solid fa-award text-primary me-2"></i>Lencana yang Diperoleh (<?= count($achievements) ?>)</h6>
            <div class="d-flex flex-wrap gap-2">
                <?php if (empty($achievements)): ?>
                    <span class="text-muted small">Belum ada lencana yang terbuka.</span>
                <?php else: ?>
                    <?php foreach ($achievements as $ach): ?>
                        <span class="badge bg-warning-subtle text-dark border border-warning px-3 py-2 rounded-pill">
                            <i class="fa-solid <?= $ach['icon'] ?: 'fa-star' ?> text-warning me-1"></i> <?= clean($ach['name']) ?>
                        </span>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Riwayat Sesi -->
<div class="card border-0 shadow-sm rounded-4">
    <div class="card-header bg-white border-0 py-3">
        <h6 class="fw-bold text-dark mb-0"><i class="fa-solid fa-history text-muted me-2"></i>Riwayat Percobaan Permainan (Maks 30 Terakhir)</h6>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th class="ps-4">Permainan</th>
                    <th>Level</th>
                    <th>Percobaan Ke-</th>
                    <th>Benar / Salah</th>
                    <th>Skor</th>
                    <th>Bintang</th>
                    <th>Status</th>
                    <th class="pe-4 text-end">Waktu</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($sessions)): ?>
                    <tr>
                        <td colspan="8" class="text-center py-4 text-muted">Belum ada sesi permainan yang dimainkan.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($sessions as $s): ?>
                        <tr>
                            <td class="ps-4 fw-bold text-dark"><?= clean($s['game_name']) ?></td>
                            <td><span class="badge bg-info-subtle text-info">Level <?= $s['level_number'] ?></span></td>
                            <td>Ke-<?= $s['attempt_number'] ?></td>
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

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
