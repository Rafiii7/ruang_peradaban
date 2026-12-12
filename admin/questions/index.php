<?php
/**
 * Admin: Question Management (Kelola Soal)
 * RUANG PERADABAN
 */

require_once __DIR__ . '/../../includes/auth.php';
require_admin_login();

$pdo = get_db_connection();

// Toggle Status Soal (Proses sebelum output HTML)
if (isset($_GET['toggle_id'])) {
    $toggleId = (int)$_GET['toggle_id'];
    $stmt = $pdo->prepare("UPDATE questions SET status = IF(status='active', 'inactive', 'active') WHERE id = ?");
    $stmt->execute([$toggleId]);
    $_SESSION['flash_success'] = 'Status soal berhasil diubah.';
    header('Location: ' . base_url('admin/questions/index.php?' . http_build_query(array_diff_key($_GET, ['toggle_id' => '']))));
    exit;
}

$pageTitle = 'Kelola Soal Permainan';
$activePage = 'questions';
require_once __DIR__ . '/../includes/header.php';

// Filter Variables
$gameId = (int)($_GET['game_id'] ?? 0);
$levelId = (int)($_GET['level_id'] ?? 0);
$search = trim($_GET['q'] ?? '');
$sort = in_array($_GET['sort'] ?? '', ['newest', 'oldest', 'game']) ? $_GET['sort'] : 'game';
$page = max(1, (int)($_GET['p'] ?? 1));
$limit = 25; // 25 soal per halaman agar 1 level penuh langsung tampil tanpa terpotong
$offset = ($page - 1) * $limit;

// Ambil list games & levels untuk dropdown filter
$games = $pdo->query("SELECT * FROM games ORDER BY id ASC")->fetchAll();
$levels = [];
if ($gameId > 0) {
    $stmt = $pdo->prepare("SELECT * FROM levels WHERE game_id = ? ORDER BY level_number ASC");
    $stmt->execute([$gameId]);
    $levels = $stmt->fetchAll();
} else {
    $levels = $pdo->query("SELECT * FROM levels ORDER BY game_id ASC, level_number ASC")->fetchAll();
}

// Build query
$where = [];
$params = [];
if ($gameId > 0) {
    $where[] = "q.game_id = ?";
    $params[] = $gameId;
}
if ($levelId > 0) {
    $where[] = "q.level_id = ?";
    $params[] = $levelId;
}
if (!empty($search)) {
    $where[] = "(q.question_text LIKE ? OR q.correct_answer LIKE ?)";
    $params[] = '%' . $search . '%';
    $params[] = '%' . $search . '%';
}

$whereSql = !empty($where) ? "WHERE " . implode(" AND ", $where) : "";

// Count Total
$stmt = $pdo->prepare("SELECT COUNT(*) FROM questions q $whereSql");
$stmt->execute($params);
$totalRows = (int)$stmt->fetchColumn();
$totalPages = ceil($totalRows / $limit);

// Fetch Data
$orderBy = 'ORDER BY q.game_id ASC, l.level_number ASC, q.id ASC';
if ($sort === 'newest') {
    $orderBy = 'ORDER BY q.id DESC';
} elseif ($sort === 'oldest') {
    $orderBy = 'ORDER BY q.id ASC';
}

$sql = "
    SELECT q.*, g.name as game_name, l.level_number, l.name as level_name
    FROM questions q
    JOIN games g ON q.game_id = g.id
    JOIN levels l ON q.level_id = l.id
    $whereSql
    $orderBy
    LIMIT $limit OFFSET $offset
";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$questions = $stmt->fetchAll();
?>

<div class="card border-0 shadow-sm rounded-4 mb-4">
    <div class="card-body p-4">
        
        <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3 mb-4">
            <div>
                <h5 class="fw-bold text-dark mb-1"><i class="fa-solid fa-circle-question text-success me-2"></i>Bank Soal Permainan</h5>
                <p class="text-muted small mb-0">Total <strong><?= number_format($totalRows) ?></strong> soal tersimpan.</p>
            </div>
            
            <a href="<?= base_url('admin/questions/create.php') ?>" class="btn btn-success rounded-pill px-4 fw-bold shadow-sm">
                <i class="fa-solid fa-plus me-1"></i> Tambah Soal Baru
            </a>
        </div>

        <!-- Filter Form -->
        <form method="GET" action="" class="row g-2 mb-4 p-3 bg-light rounded-4 border align-items-end">
            <div class="col-md-3">
                <label class="form-label small fw-bold text-muted mb-1">Filter Permainan</label>
                <select name="game_id" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="">-- Semua Permainan --</option>
                    <?php foreach ($games as $g): ?>
                        <option value="<?= $g['id'] ?>" <?= $g['id'] == $gameId ? 'selected' : '' ?>><?= clean($g['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-bold text-muted mb-1">Filter Level</label>
                <select name="level_id" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="">-- Semua Level --</option>
                    <?php foreach ($levels as $lvl): ?>
                        <option value="<?= $lvl['id'] ?>" <?= $lvl['id'] == $levelId ? 'selected' : '' ?>>
                            Level <?= $lvl['level_number'] ?>: <?= clean($lvl['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-bold text-muted mb-1">Urutan Soal</label>
                <select name="sort" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="game" <?= $sort === 'game' ? 'selected' : '' ?>>Urut Game &amp; Level</option>
                    <option value="newest" <?= $sort === 'newest' ? 'selected' : '' ?>>Terbaru Ditambahkan</option>
                    <option value="oldest" <?= $sort === 'oldest' ? 'selected' : '' ?>>ID Terlama (Awal)</option>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-bold text-muted mb-1">Cari Kata / Kunci</label>
                <input type="text" name="q" class="form-control form-control-sm" placeholder="Misal: dokter..." value="<?= clean($search) ?>">
            </div>
            <div class="col-md-2 d-flex gap-1">
                <button type="submit" class="btn btn-sm btn-primary rounded-pill flex-grow-1 fw-bold">
                    <i class="fa-solid fa-search me-1"></i>Cari
                </button>
                <a href="<?= base_url('admin/questions/index.php') ?>" class="btn btn-sm btn-outline-secondary rounded-pill px-3" title="Reset Filter">
                    <i class="fa-solid fa-rotate-left"></i>
                </a>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-3">ID</th>
                        <th>Game &amp; Level</th>
                        <th>Gambar</th>
                        <th>Pertanyaan / Kata</th>
                        <th>Jawaban Benar</th>
                        <th>Pilihan Opsi</th>
                        <th>Status</th>
                        <th class="pe-3 text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($questions)): ?>
                        <tr>
                            <td colspan="8" class="text-center py-5 text-muted">
                                Tidak ada soal yang sesuai dengan kriteria filter.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($questions as $q): ?>
                            <?php 
                            $parsedOpts = json_decode($q['options'], true) ?: [];
                            ?>
                            <tr>
                                <td class="ps-3 text-muted small">#<?= $q['id'] ?></td>
                                <td>
                                    <div class="fw-bold small text-dark"><?= clean($q['game_name']) ?></div>
                                    <span class="badge bg-secondary-subtle text-dark" style="font-size: 11px;">Level <?= $q['level_number'] ?></span>
                                </td>
                                <td>
                                    <?php if (!empty($q['question_image'])): ?>
                                        <img src="<?= resolve_image_url($q['question_image']) ?>" width="46" height="46" class="rounded border p-1" style="object-fit: contain; background: #FFF;" alt="Soal">
                                    <?php elseif (!empty($parsedOpts['choices']) && is_array($parsedOpts['choices'])): ?>
                                        <?php 
                                        $previewChoiceImg = '';
                                        foreach ($parsedOpts['choices'] as $c) {
                                            if (is_array($c) && !empty($c['image'])) {
                                                // Prioritaskan gambar jawaban benar jika ada
                                                if (!empty($c['label']) && strcasecmp((string)$c['label'], (string)$q['correct_answer']) === 0) {
                                                    $previewChoiceImg = $c['image'];
                                                    break;
                                                }
                                                if (empty($previewChoiceImg)) {
                                                    $previewChoiceImg = $c['image'];
                                                }
                                            }
                                        }
                                        ?>
                                        <?php if (!empty($previewChoiceImg)): ?>
                                            <div class="d-inline-block text-center position-relative">
                                                <img src="<?= resolve_image_url($previewChoiceImg) ?>" width="46" height="46" class="rounded border p-1" style="object-fit: contain; background: #FFF;" alt="Pilihan">
                                                <span class="badge bg-primary text-white" style="font-size: 9px; position: absolute; bottom: -4px; right: -6px;"><?= count($parsedOpts['choices']) ?> Kartu</span>
                                            </div>
                                        <?php else: ?>
                                            <span class="badge bg-light text-muted border">Teks</span>
                                        <?php endif; ?>
                                    <?php else: ?>
                                        <span class="badge bg-light text-muted border">Teks</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="fw-semibold text-dark small" style="max-width: 250px;"><?= clean($q['question_text']) ?></div>
                                    <?php if (isset($parsedOpts['display_word'])): ?>
                                        <code class="fw-bold text-success fs-6"><?= clean($parsedOpts['display_word']) ?></code>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <span class="badge bg-success-subtle text-success border border-success fw-bold px-2 py-1">
                                        <?= clean($q['correct_answer']) ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="small text-muted" style="max-width: 180px;">
                                        <?php if (isset($parsedOpts['choices'])): ?>
                                            <?php 
                                            $choicesSummary = [];
                                            foreach ($parsedOpts['choices'] as $c) {
                                                $choicesSummary[] = is_array($c) ? ($c['label'] ?? '') : $c;
                                            }
                                            echo clean(implode(', ', $choicesSummary));
                                            ?>
                                        <?php else: ?>
                                            -
                                        <?php endif; ?>
                                    </div>
                                </td>
                                <td>
                                    <a href="?toggle_id=<?= $q['id'] ?>" class="badge rounded-pill text-decoration-none <?= $q['status'] === 'active' ? 'bg-success' : 'bg-secondary' ?>" title="Klik untuk mengubah status">
                                        <?= $q['status'] === 'active' ? 'Aktif' : 'Nonaktif' ?>
                                    </a>
                                </td>
                                <td class="pe-3 text-end">
                                    <a href="<?= base_url('admin/questions/edit.php?id=' . $q['id']) ?>" class="btn btn-sm btn-outline-primary rounded-pill px-2" title="Edit Soal">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                    </a>
                                    
                                    <form method="POST" action="<?= base_url('admin/questions/delete.php') ?>" class="d-inline" onsubmit="return confirm('Hapus soal ini secara permanen?');">
                                        <input type="hidden" name="csrf_token" value="<?= generate_csrf_token() ?>">
                                        <input type="hidden" name="question_id" value="<?= $q['id'] ?>">
                                        <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-2" title="Hapus Soal">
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
                                <a class="page-link" href="?p=<?= $i ?>&game_id=<?= $gameId ?>&level_id=<?= $levelId ?>&sort=<?= urlencode($sort) ?>&q=<?= urlencode($search) ?>"><?= $i ?></a>
                            </li>
                        <?php endfor; ?>
                    </ul>
                </nav>
            </div>
        <?php endif; ?>

    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
