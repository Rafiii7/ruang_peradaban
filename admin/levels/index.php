<?php
/**
 * Admin: Level Management (Kelola Level)
 * RUANG PERADABAN
 */

require_once __DIR__ . '/../../includes/auth.php';
require_admin_login();

$pdo = get_db_connection();

// Handle Update Level (Proses sebelum output HTML)
if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update_level') {
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
        $_SESSION['flash_error'] = 'Token keamanan CSRF tidak valid.';
    } else {
        $levelId = (int)$_POST['level_id'];
        $name = trim($_POST['name'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $totalQuestions = max(1, (int)($_POST['total_questions'] ?? 20));
        $passingScore = max(1, (int)($_POST['passing_score'] ?? 15));
        $status = in_array($_POST['status'] ?? '', ['active', 'inactive']) ? $_POST['status'] : 'active';

        $stmt = $pdo->prepare("
            UPDATE levels 
            SET name = ?, description = ?, total_questions = ?, passing_score = ?, status = ?
            WHERE id = ?
        ");
        $stmt->execute([$name, $description, $totalQuestions, $passingScore, $status, $levelId]);

        $_SESSION['flash_success'] = 'Konfigurasi level berhasil diperbarui!';
    }
    header('Location: ' . base_url('admin/levels/index.php'));
    exit;
}

$pageTitle = 'Kelola Level Permainan';
$activePage = 'levels';
require_once __DIR__ . '/../includes/header.php';

$games = $pdo->query("SELECT * FROM games ORDER BY id ASC")->fetchAll();
?>

<div class="card border-0 shadow-sm rounded-4 mb-4">
    <div class="card-body p-4">
        
        <div class="mb-4">
            <h5 class="fw-bold text-dark mb-1"><i class="fa-solid fa-layer-group text-success me-2"></i>Konfigurasi 5 Level Permainan</h5>
            <p class="text-muted small mb-0">Setiap permainan memiliki 5 tingkatan level dengan pengaturan batas kelulusan masing-masing.</p>
        </div>

        <?php 
        $allModalLevels = [];
        foreach ($games as $g): 
            $stmt = $pdo->prepare("
                SELECT l.*, 
                       (SELECT COUNT(*) FROM questions q WHERE q.level_id = l.id) as question_count
                FROM levels l 
                WHERE l.game_id = ? 
                ORDER BY l.level_number ASC
            ");
            $stmt->execute([$g['id']]);
            $levels = $stmt->fetchAll();
            foreach ($levels as $lItem) {
                $allModalLevels[] = ['level' => $lItem, 'game' => $g];
            }
        ?>
            <div class="card border border-2 rounded-4 p-3 mb-4 shadow-sm">
                <div class="d-flex align-items-center justify-content-between mb-3 border-bottom pb-2">
                    <h5 class="fw-bold mb-0 text-success">
                        <i class="fa-solid fa-gamepad me-2"></i><?= clean($g['name']) ?>
                    </h5>
                    <span class="badge bg-light text-dark border">5 Level Tersedia</span>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0" style="table-layout: fixed; width: 100%; min-width: 960px;">
                        <colgroup>
                            <col style="width: 70px;">
                            <col style="width: auto;">
                            <col style="width: 140px;">
                            <col style="width: 160px;">
                            <col style="width: 165px;">
                            <col style="width: 105px;">
                            <col style="width: 110px;">
                        </colgroup>
                        <thead class="table-light">
                            <tr>
                                <th class="text-center">Level</th>
                                <th>Nama Level &amp; Deskripsi</th>
                                <th class="text-center"><i class="fa-solid fa-database text-success me-1"></i>Soal di DB</th>
                                <th class="text-center"><i class="fa-solid fa-bullseye text-primary me-1"></i>Target Main / Sesi</th>
                                <th class="text-center">Batas Lulus (Min. Benar)</th>
                                <th class="text-center">Status</th>
                                <th class="text-end pe-3">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($levels as $lvl): ?>
                                <tr>
                                    <td class="text-center">
                                        <span class="badge bg-success rounded-circle p-2 fs-6" style="width: 36px; height: 36px; display:inline-flex; align-items:center; justify-content:center;">
                                            <?= $lvl['level_number'] ?>
                                        </span>
                                    </td>
                                    <td>
                                        <div class="fw-bold text-dark"><?= clean($lvl['name']) ?></div>
                                        <div class="text-muted small"><?= clean($lvl['description']) ?></div>
                                    </td>
                                    <td class="text-center">
                                        <a href="<?= base_url('admin/questions/index.php?game_id=' . $g['id'] . '&level_id=' . $lvl['id']) ?>" class="badge bg-light text-dark border fw-bold text-decoration-none py-2 px-3" title="Klik untuk melihat seluruh soal di level ini">
                                            <i class="fa-solid fa-layer-group text-success me-1"></i><?= $lvl['question_count'] ?> Soal
                                        </a>
                                    </td>
                                    <td class="text-center">
                                        <strong class="text-primary fs-6"><?= $lvl['total_questions'] ?></strong> Soal
                                    </td>
                                    <td class="text-center">
                                        <span class="badge bg-warning-subtle text-dark border border-warning px-2 py-1">
                                            Min. <?= $lvl['passing_score'] ?> Benar
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge <?= $lvl['status'] === 'active' ? 'bg-success' : 'bg-secondary' ?> rounded-pill px-3 py-1">
                                            <?= $lvl['status'] === 'active' ? 'Aktif' : 'Nonaktif' ?>
                                        </span>
                                    </td>
                                    <td class="text-end pe-3">
                                        <button class="btn btn-sm btn-outline-success rounded-pill px-3 py-1 fw-semibold" data-bs-toggle="modal" data-bs-target="#editLevelModal<?= $lvl['id'] ?>">
                                            <i class="fa-solid fa-pen-to-square me-1"></i> Edit
                                        </button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        <?php endforeach; ?>

    </div>
</div>

<!-- Seluruh Modal Edit Level (Ditempatkan di Luar Tabel agar Rendering Bersih dan Solid) -->
<?php foreach ($allModalLevels as $item): 
    $lvl = $item['level'];
    $g = $item['game'];
?>
    <div class="modal fade" id="editLevelModal<?= $lvl['id'] ?>" tabindex="-1" aria-hidden="true" style="z-index: 1055;">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content bg-white border-0 shadow-lg rounded-4 overflow-hidden" style="background-color: #ffffff !important;">
                <form method="POST" action="">
                    <input type="hidden" name="csrf_token" value="<?= generate_csrf_token() ?>">
                    <input type="hidden" name="action" value="update_level">
                    <input type="hidden" name="level_id" value="<?= $lvl['id'] ?>">

                    <!-- Header Modal -->
                    <div class="modal-header border-bottom py-3 px-4 bg-light">
                        <div class="d-flex align-items-center gap-2">
                            <span class="badge bg-success-subtle text-success p-2 rounded-circle fs-6">
                                <i class="fa-solid fa-layer-group"></i>
                            </span>
                            <div>
                                <h5 class="modal-title fw-bold text-dark mb-0">Edit Level <?= $lvl['level_number'] ?> &mdash; <?= clean($g['name']) ?></h5>
                                <small class="text-muted">Perbarui pengaturan level dan syarat kelulusan</small>
                            </div>
                        </div>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>

                    <!-- Body Modal -->
                    <div class="modal-body p-4 bg-white" style="background-color: #ffffff !important;">
                        <div class="mb-3">
                            <label class="form-label small fw-bold text-dark">Nama Level <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control" required value="<?= clean($lvl['name']) ?>" placeholder="Misal: Huruf Vokal Ceria">
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-bold text-dark">Deskripsi Level</label>
                            <textarea name="description" class="form-control" rows="2" placeholder="Deskripsi materi pembelajaran level ini"><?= clean($lvl['description']) ?></textarea>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-6">
                                <label class="form-label small fw-bold text-dark">Target Soal / Sesi Main <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <input type="number" name="total_questions" class="form-control" min="5" max="50" required value="<?= $lvl['total_questions'] ?>">
                                    <span class="input-group-text bg-light text-muted small">Soal</span>
                                </div>
                                <div class="form-text text-muted" style="font-size: 11px;">
                                    <i class="fa-solid fa-circle-info text-primary me-1"></i>Berapa butir soal yang dimainkan anak per sesi. <em>(Diambil dari Bank Soal di DB, bukan menambah butir soal baru).</em>
                                </div>
                            </div>
                            <div class="col-6">
                                <label class="form-label small fw-bold text-dark">Minimal Benar (Lulus) <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <input type="number" name="passing_score" class="form-control" min="1" max="50" required value="<?= $lvl['passing_score'] ?>">
                                    <span class="input-group-text bg-light text-muted small">Benar</span>
                                </div>
                                <div class="form-text" style="font-size: 11px;">Syarat kelulusan membuka level berikutnya</div>
                            </div>
                        </div>

                        <div class="mb-2">
                            <label class="form-label small fw-bold text-dark">Status Level</label>
                            <select name="status" class="form-select">
                                <option value="active" <?= $lvl['status'] === 'active' ? 'selected' : '' ?>>Aktif (Dapat Dimainkan)</option>
                                <option value="inactive" <?= $lvl['status'] === 'inactive' ? 'selected' : '' ?>>Nonaktif (Terkunci)</option>
                            </select>
                        </div>
                    </div>

                    <!-- Footer Modal -->
                    <div class="modal-footer border-top py-3 px-4 bg-light d-flex justify-content-end gap-2">
                        <button type="button" class="btn btn-light border rounded-pill px-4 fw-semibold" data-bs-dismiss="modal">
                            Batal
                        </button>
                        <button type="submit" class="btn btn-success rounded-pill px-4 fw-bold shadow-sm">
                            <i class="fa-solid fa-save me-1"></i> Simpan Level
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
<?php endforeach; ?>

    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
