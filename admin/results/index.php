<?php
/**
 * Admin: Game Results & Reports (Hasil Permainan)
 * RUANG PERADABAN
 */

require_once __DIR__ . '/../../includes/auth.php';
require_admin_login();

$pdo = get_db_connection();

// Filters
$playerName = trim($_GET['player_name'] ?? '');
$gameId = (int)($_GET['game_id'] ?? 0);
$levelNumber = (int)($_GET['level_number'] ?? 0);
$statusFilter = trim($_GET['status'] ?? '');
$dateFrom = trim($_GET['date_from'] ?? '');
$dateTo = trim($_GET['date_to'] ?? '');

$page = max(1, (int)($_GET['p'] ?? 1));
$limit = 15;
$offset = ($page - 1) * $limit;

// Dropdown Games
$games = $pdo->query("SELECT * FROM games ORDER BY id ASC")->fetchAll();

// Build WHERE Clause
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
if (!empty($dateFrom)) {
    $where[] = "DATE(gs.started_at) >= ?";
    $params[] = $dateFrom;
}
if (!empty($dateTo)) {
    $where[] = "DATE(gs.started_at) <= ?";
    $params[] = $dateTo;
}

$whereSql = !empty($where) ? "WHERE " . implode(" AND ", $where) : "";

// Count Total
$stmt = $pdo->prepare("
    SELECT COUNT(*) 
    FROM game_sessions gs
    JOIN players p ON gs.player_id = p.id
    JOIN levels l ON gs.level_id = l.id
    $whereSql
");
$stmt->execute($params);
$totalRows = (int)$stmt->fetchColumn();
$totalPages = ceil($totalRows / $limit);

// Fetch Sessions
$sql = "
    SELECT gs.*, p.name as player_name, p.avatar as player_avatar, g.name as game_name, l.level_number, l.passing_score
    FROM game_sessions gs
    JOIN players p ON gs.player_id = p.id
    JOIN games g ON gs.game_id = g.id
    JOIN levels l ON gs.level_id = l.id
    $whereSql
    ORDER BY gs.started_at DESC
    LIMIT $limit OFFSET $offset
";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$sessions = $stmt->fetchAll();

$pageTitle = 'Hasil & Riwayat Permainan';
$activePage = 'results';
require_once __DIR__ . '/../includes/header.php';
?>

<div class="card border-0 shadow-sm rounded-4 mb-4">
    <div class="card-body p-4">
        
        <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3 mb-4">
            <div>
                <h5 class="fw-bold text-dark mb-1"><i class="fa-solid fa-square-poll-vertical text-success me-2"></i>Laporan Hasil Permainan</h5>
                <p class="text-muted small mb-0">Total <strong><?= number_format($totalRows) ?></strong> percobaan permainan yang tercatat.</p>
            </div>
        </div>

        <!-- Filter Bar -->
        <form method="GET" action="" class="p-3 bg-light rounded-4 border mb-4">
            <div class="row g-2">
                <div class="col-md-3">
                    <label class="form-label small fw-bold text-muted">Nama Pemain</label>
                    <input type="text" name="player_name" class="form-control form-control-sm" placeholder="Nama anak..." value="<?= clean($playerName) ?>">
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-bold text-muted">Permainan</label>
                    <select name="game_id" class="form-select form-select-sm">
                        <option value="">-- Semua Game --</option>
                        <?php foreach ($games as $g): ?>
                            <option value="<?= $g['id'] ?>" <?= $g['id'] == $gameId ? 'selected' : '' ?>><?= clean($g['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-bold text-muted">Level</label>
                    <select name="level_number" class="form-select form-select-sm">
                        <option value="">-- Semua Level --</option>
                        <?php for ($i = 1; $i <= 5; $i++): ?>
                            <option value="<?= $i ?>" <?= $levelNumber == $i ? 'selected' : '' ?>>Level <?= $i ?></option>
                        <?php endfor; ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-bold text-muted">Status Kelulusan</label>
                    <select name="status" class="form-select form-select-sm">
                        <option value="">-- Semua Status --</option>
                        <option value="passed" <?= $statusFilter === 'passed' ? 'selected' : '' ?>>Lulus</option>
                        <option value="failed" <?= $statusFilter === 'failed' ? 'selected' : '' ?>>Belum Lulus</option>
                    </select>
                </div>
                <div class="col-md-3 d-flex align-items-end gap-1">
                    <button type="submit" class="btn btn-sm btn-primary rounded-pill w-100 fw-bold">Terapkan Filter</button>
                    <a href="<?= base_url('admin/results/index.php') ?>" class="btn btn-sm btn-outline-secondary rounded-pill">Reset</a>
                </div>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-3">Pemain</th>
                        <th>Permainan &amp; Level</th>
                        <th>Percobaan</th>
                        <th>Soal</th>
                        <th>Benar / Salah</th>
                        <th>Skor</th>
                        <th>Bintang</th>
                        <th>Status</th>
                        <th>Waktu Main</th>
                        <th class="pe-3 text-end">Detail</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($sessions)): ?>
                        <tr>
                            <td colspan="10" class="text-center py-5 text-muted">
                                Tidak ada data hasil permainan yang sesuai dengan filter.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($sessions as $s): ?>
                            <tr>
                                <td class="ps-3">
                                    <div class="d-flex align-items-center gap-2">
                                        <img src="<?= base_url('assets/img/avatars/' . ($s['player_avatar'] ?: 'bear') . '.svg') ?>" width="32" height="32" class="rounded-circle border" alt="Avatar">
                                        <span class="fw-bold text-dark"><?= clean($s['player_name']) ?></span>
                                    </div>
                                </td>
                                <td>
                                    <div class="fw-semibold small text-dark"><?= clean($s['game_name']) ?></div>
                                    <span class="badge bg-light text-dark border">Level <?= $s['level_number'] ?></span>
                                </td>
                                <td>Ke-<?= $s['attempt_number'] ?></td>
                                <td><?= $s['total_questions'] ?></td>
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
                                        <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1 rounded-pill">LULUS</span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary-subtle text-secondary px-2 py-1 rounded-pill">BELUM LULUS</span>
                                    <?php endif; ?>
                                </td>
                                <td class="small text-muted">
                                    <?= date('d M Y, H:i', strtotime($s['started_at'])) ?>
                                </td>
                                <td class="pe-3 text-end">
                                    <a href="<?= base_url('admin/results/detail.php?session_id=' . $s['id']) ?>" class="btn btn-sm btn-outline-info rounded-pill px-3">
                                        <i class="fa-solid fa-list-check me-1"></i> Rincian Jawaban
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <?php if ($totalPages > 1): ?>
            <div class="d-flex justify-content-center mt-4">
                <nav>
                    <ul class="pagination pagination-sm mb-0">
                        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                            <li class="page-item <?= $i == $page ? 'active' : '' ?>">
                                <a class="page-link" href="?p=<?= $i ?>&player_name=<?= urlencode($playerName) ?>&game_id=<?= $gameId ?>&level_number=<?= $levelNumber ?>&status=<?= urlencode($statusFilter) ?>"><?= $i ?></a>
                            </li>
                        <?php endfor; ?>
                    </ul>
                </nav>
            </div>
        <?php endif; ?>

    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
