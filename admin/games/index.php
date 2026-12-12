<?php
/**
 * Admin: Game Management (Kelola Game)
 * RUANG PERADABAN
 */

require_once __DIR__ . '/../../includes/auth.php';
require_admin_login();

$pdo = get_db_connection();

// Handle Edit Game (Proses sebelum output HTML)
if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update') {
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
        $_SESSION['flash_error'] = 'Token keamanan tidak valid.';
    } else {
        $id = (int)$_POST['game_id'];
        $desc = trim($_POST['description'] ?? '');
        $status = in_array($_POST['status'] ?? '', ['active', 'inactive']) ? $_POST['status'] : 'active';

        $stmt = $pdo->prepare("UPDATE games SET description = ?, status = ? WHERE id = ?");
        $stmt->execute([$desc, $status, $id]);
        $_SESSION['flash_success'] = 'Pengaturan permainan berhasil diperbarui.';
    }
    header('Location: ' . base_url('admin/games/index.php'));
    exit;
}

$pageTitle = 'Kelola Permainan';
$activePage = 'games';
require_once __DIR__ . '/../includes/header.php';

$games = $pdo->query("
    SELECT g.*, 
           (SELECT COUNT(*) FROM questions q WHERE q.game_id = g.id) as question_count,
           (SELECT COUNT(*) FROM game_sessions gs WHERE gs.game_id = g.id) as session_count
    FROM games g 
    ORDER BY g.id ASC
")->fetchAll();
?>

<div class="card border-0 shadow-sm rounded-4 mb-4">
    <div class="card-body p-4">
        
        <div class="mb-4">
            <h5 class="fw-bold text-dark mb-1"><i class="fa-solid fa-gamepad text-success me-2"></i>Daftar Jenis Permainan</h5>
            <p class="text-muted small mb-0">Platform Ruang Peradaban memiliki 3 kategori permainan edukasi interaktif.</p>
        </div>

        <div class="row g-4">
            <?php foreach ($games as $g): ?>
                <div class="col-lg-4">
                    <div class="card border border-2 rounded-4 h-100 p-3 shadow-sm">
                        <div class="d-flex align-items-center justify-content-between mb-3">
                            <?php
                            $badgeColors = [
                                'tebak-kata' => '#198754',
                                'menghitung' => '#FF9800',
                                'tebak-gambar' => '#2196F3'
                            ];
                            $gameBadgeColor = $badgeColors[$g['slug']] ?? '#198754';
                            ?>
                            <span class="badge rounded-pill px-3 py-2 fw-bold text-white" style="background-color: <?= $gameBadgeColor ?>;">
                                <?= clean($g['name']) ?>
                            </span>
                            <span class="badge <?= $g['status'] === 'active' ? 'bg-success' : 'bg-danger' ?> rounded-pill">
                                <?= strtoupper($g['status']) ?>
                            </span>
                        </div>

                        <p class="text-muted small flex-grow-1"><?= clean($g['description']) ?></p>

                        <div class="bg-light p-2 rounded-3 small mb-3 border">
                            <div class="d-flex justify-content-between mb-1">
                                <span class="text-muted">Slug URL:</span>
                                <code><?= clean($g['slug']) ?></code>
                            </div>
                            <div class="d-flex justify-content-between mb-1">
                                <span class="text-muted">Jumlah Soal:</span>
                                <strong><?= $g['question_count'] ?> Soal</strong>
                            </div>
                            <div class="d-flex justify-content-between">
                                <span class="text-muted">Dimainkan:</span>
                                <strong><?= $g['session_count'] ?> kali</strong>
                            </div>
                        </div>

                        <button class="btn btn-sm btn-outline-success rounded-pill w-100" data-bs-toggle="modal" data-bs-target="#editGameModal<?= $g['id'] ?>">
                            <i class="fa-solid fa-pen-to-square me-1"></i> Ubah Pengaturan Game
                        </button>
                    </div>
                </div>

                <!-- Modal Edit Game -->
                <div class="modal fade" id="editGameModal<?= $g['id'] ?>" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog">
                        <form method="POST" action="" class="modal-content rounded-4">
                            <input type="hidden" name="csrf_token" value="<?= generate_csrf_token() ?>">
                            <input type="hidden" name="action" value="update">
                            <input type="hidden" name="game_id" value="<?= $g['id'] ?>">

                            <div class="modal-header border-0 pb-0">
                                <h5 class="modal-title fw-bold">Ubah: <?= clean($g['name']) ?></h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                <div class="mb-3">
                                    <label class="form-label small fw-bold">Deskripsi Game</label>
                                    <textarea name="description" class="form-control" rows="3" required><?= clean($g['description']) ?></textarea>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label small fw-bold">Status Permainan</label>
                                    <select name="status" class="form-select">
                                        <option value="active" <?= $g['status'] === 'active' ? 'selected' : '' ?>>Aktif (Dapat Dimainkan)</option>
                                        <option value="inactive" <?= $g['status'] === 'inactive' ? 'selected' : '' ?>>Nonaktif (Disembunyikan)</option>
                                    </select>
                                </div>
                            </div>
                            <div class="modal-footer border-0 pt-0">
                                <button type="button" class="btn btn-light rounded-pill" data-bs-dismiss="modal">Batal</button>
                                <button type="submit" class="btn btn-success rounded-pill px-4">Simpan Perubahan</button>
                            </div>
                        </form>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
