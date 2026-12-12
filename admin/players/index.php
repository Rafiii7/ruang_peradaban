<?php
/**
 * Admin: Player Management (Data Pemain)
 * RUANG PERADABAN
 */

require_once __DIR__ . '/../../includes/auth.php';
require_admin_login();

$pdo = get_db_connection();

// Handle Delete Player (Proses sebelum output HTML)
if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST' && isset($_POST['action']) && $_POST['action'] === 'delete') {
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
        $_SESSION['flash_error'] = 'Token keamanan tidak valid.';
    } else {
        $delId = (int)$_POST['player_id'];
        $stmt = $pdo->prepare("DELETE FROM players WHERE id = ?");
        $stmt->execute([$delId]);
        $_SESSION['flash_success'] = 'Data pemain berhasil dihapus.';
    }
    header('Location: ' . base_url('admin/players/index.php'));
    exit;
}

$pageTitle = 'Data Pemain';
$activePage = 'players';
require_once __DIR__ . '/../includes/header.php';

// Search & Pagination
$search = trim($_GET['q'] ?? '');
$page = max(1, (int)($_GET['p'] ?? 1));
$limit = 10;
$offset = ($page - 1) * $limit;

$whereClause = "";
$params = [];
if (!empty($search)) {
    $whereClause = "WHERE p.name LIKE ?";
    $params[] = '%' . $search . '%';
}

// Total Count
$countSql = "SELECT COUNT(*) FROM players p $whereClause";
$stmt = $pdo->prepare($countSql);
$stmt->execute($params);
$totalRows = (int)$stmt->fetchColumn();
$totalPages = ceil($totalRows / $limit);

// Fetch Data
$sql = "
    SELECT p.*,
           COALESCE(SUM(pp.total_score), 0) as total_score,
           COALESCE(SUM(pp.total_stars), 0) as total_stars,
           COUNT(gs.id) as sessions_count
    FROM players p
    LEFT JOIN player_progress pp ON p.id = pp.player_id
    LEFT JOIN game_sessions gs ON p.id = gs.player_id
    $whereClause
    GROUP BY p.id
    ORDER BY p.updated_at DESC
    LIMIT $limit OFFSET $offset
";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$players = $stmt->fetchAll();
?>

<div class="card border-0 shadow-sm rounded-4 mb-4">
    <div class="card-body p-4">
        
        <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3 mb-4">
            <div>
                <h5 class="fw-bold text-dark mb-1"><i class="fa-solid fa-users text-success me-2"></i>Daftar Pemain Anak</h5>
                <p class="text-muted small mb-0">Total <strong><?= number_format($totalRows) ?></strong> profil pemain tersimpan di database.</p>
            </div>
            
            <!-- Search Form -->
            <form method="GET" action="" class="d-flex gap-2">
                <input type="text" name="q" class="form-control rounded-pill px-3" placeholder="Cari nama pemain..." value="<?= clean($search) ?>">
                <button type="submit" class="btn btn-success rounded-pill px-3"><i class="fa-solid fa-search"></i></button>
                <?php if (!empty($search)): ?>
                    <a href="<?= base_url('admin/players/index.php') ?>" class="btn btn-outline-secondary rounded-pill px-3">Reset</a>
                <?php endif; ?>
            </form>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-3">Avatar &amp; Nama</th>
                        <th>Tanggal Terdaftar</th>
                        <th>Total Skor</th>
                        <th>Total Bintang</th>
                        <th>Percobaan Main</th>
                        <th class="pe-3 text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($players)): ?>
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">
                                Tidak ditemukan data pemain.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($players as $p): ?>
                            <tr>
                                <td class="ps-3">
                                    <div class="d-flex align-items-center gap-2">
                                        <img src="<?= base_url('assets/img/avatars/' . ($p['avatar'] ?: 'bear') . '.svg') ?>" width="38" height="38" class="rounded-circle border" alt="Avatar">
                                        <div>
                                            <a href="<?= base_url('admin/players/detail.php?id=' . $p['id']) ?>" class="fw-bold text-decoration-none text-dark">
                                                <?= clean($p['name']) ?>
                                            </a>
                                        </div>
                                    </div>
                                </td>
                                <td><?= date('d M Y, H:i', strtotime($p['created_at'])) ?></td>
                                <td><strong class="text-success"><?= number_format($p['total_score']) ?></strong></td>
                                <td>
                                    <span class="badge bg-warning-subtle text-dark border border-warning px-2 py-1 rounded-pill">
                                        <i class="fa-solid fa-star text-warning"></i> <?= $p['total_stars'] ?>
                                    </span>
                                </td>
                                <td><?= $p['sessions_count'] ?> kali</td>
                                <td class="pe-3 text-end">
                                    <a href="<?= base_url('admin/players/detail.php?id=' . $p['id']) ?>" class="btn btn-sm btn-outline-primary rounded-pill px-3">
                                        <i class="fa-solid fa-chart-simple me-1"></i> Detail
                                    </a>
                                    
                                    <form method="POST" action="" class="d-inline" onsubmit="return confirm('Hapus profil anak ini beserta seluruh progres dan riwayat bermainnya?');">
                                        <input type="hidden" name="csrf_token" value="<?= generate_csrf_token() ?>">
                                        <input type="hidden" name="action" value="delete">
                                        <input type="hidden" name="player_id" value="<?= $p['id'] ?>">
                                        <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-2">
                                            <i class="fa-solid fa-trash"></i>
                                        </button>
                                    </form>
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
                                <a class="page-link" href="?p=<?= $i ?>&q=<?= urlencode($search) ?>"><?= $i ?></a>
                            </li>
                        <?php endfor; ?>
                    </ul>
                </nav>
            </div>
        <?php endif; ?>

    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
