<?php
/**
 * Admin: Game Session Answers Detail (Detail Jawaban Pemain)
 * RUANG PERADABAN
 */

require_once __DIR__ . '/../../includes/auth.php';
require_admin_login();

$pdo = get_db_connection();
$sessionId = (int)($_GET['session_id'] ?? $_GET['id'] ?? 0);

$stmt = $pdo->prepare("
    SELECT gs.*, p.name as player_name, p.avatar as player_avatar, g.name as game_name, l.level_number, l.passing_score
    FROM game_sessions gs
    JOIN players p ON gs.player_id = p.id
    JOIN games g ON gs.game_id = g.id
    JOIN levels l ON gs.level_id = l.id
    WHERE gs.id = ?
");
$stmt->execute([$sessionId]);
$session = $stmt->fetch();

if (!$session) {
    $_SESSION['flash_error'] = 'Sesi permainan tidak ditemukan.';
    header('Location: ' . base_url('admin/results/index.php'));
    exit;
}

$pageTitle = 'Rincian Jawaban Sesi';
$activePage = 'results';
require_once __DIR__ . '/../includes/header.php';

// Ambil semua jawaban per soal
$stmt = $pdo->prepare("
    SELECT sa.*, q.question_text, q.question_image, q.explanation
    FROM session_answers sa
    JOIN questions q ON sa.question_id = q.id
    WHERE sa.session_id = ?
    ORDER BY sa.id ASC
");
$stmt->execute([$sessionId]);
$answers = $stmt->fetchAll();
?>

<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <a href="<?= base_url('admin/results/index.php') ?>" class="btn btn-sm btn-outline-secondary rounded-pill px-3 mb-2">
            <i class="fa-solid fa-arrow-left me-1"></i> Kembali ke Hasil Permainan
        </a>
        <h4 class="fw-bold mb-0 text-dark">Rincian Jawaban Soal &mdash; Sesi #<?= $session['id'] ?></h4>
    </div>
</div>

<!-- Kartu Ringkasan Sesi -->
<div class="card border-0 shadow-sm rounded-4 p-4 mb-4">
    <div class="row g-3 align-items-center">
        <div class="col-md-3 border-end">
            <div class="d-flex align-items-center gap-3">
                <img src="<?= base_url('assets/img/avatars/' . ($session['player_avatar'] ?: 'bear') . '.svg') ?>" width="52" height="52" class="rounded-circle border border-warning" alt="Avatar">
                <div>
                    <h5 class="fw-bold mb-0 text-dark"><?= clean($session['player_name']) ?></h5>
                    <div class="text-muted small">Pemain Anak</div>
                </div>
            </div>
        </div>
        <div class="col-md-3 border-end">
            <div class="text-muted small">Permainan &amp; Level:</div>
            <div class="fw-bold text-dark fs-6"><?= clean($session['game_name']) ?> (Level <?= $session['level_number'] ?>)</div>
            <div class="text-muted small">Percobaan Ke-<?= $session['attempt_number'] ?></div>
        </div>
        <div class="col-md-3 border-end">
            <div class="text-muted small">Hasil &amp; Skor:</div>
            <div class="fs-5">
                <span class="text-success fw-bold"><?= $session['correct_answers'] ?> Benar</span> &bull; 
                <span class="text-danger fw-bold"><?= $session['wrong_answers'] ?> Salah</span>
            </div>
            <div class="fw-bold text-primary">Total Skor: <?= $session['score'] ?> Poin (<?= $session['stars'] ?> Bintang)</div>
        </div>
        <div class="col-md-3 text-center">
            <?php if ($session['is_passed']): ?>
                <div class="badge bg-success-subtle text-success border border-success p-3 rounded-4 fs-6 w-100">
                    <i class="fa-solid fa-circle-check fa-lg me-1"></i> LULUS LEVEL
                </div>
            <?php else: ?>
                <div class="badge bg-danger-subtle text-danger border border-danger p-3 rounded-4 fs-6 w-100">
                    <i class="fa-solid fa-circle-xmark fa-lg me-1"></i> BELUM LULUS
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Daftar Rincian Soal dan Jawaban -->
<div class="card border-0 shadow-sm rounded-4">
    <div class="card-header bg-white border-0 py-3">
        <h6 class="fw-bold text-dark mb-0"><i class="fa-solid fa-list-check text-success me-2"></i>Daftar Jawaban Setiap Soal</h6>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th class="ps-4" style="width: 50px;">No.</th>
                    <th style="width: 80px;">Gambar</th>
                    <th>Pertanyaan Soal</th>
                    <th>Jawaban Pemain</th>
                    <th>Jawaban Seharusnya</th>
                    <th>Status</th>
                    <th class="pe-4">Penjelasan Edukasi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($answers)): ?>
                    <tr>
                        <td colspan="7" class="text-center py-4 text-muted">Belum ada jawaban tersimpan untuk sesi ini.</td>
                    </tr>
                <?php else: ?>
                    <?php $no = 1; foreach ($answers as $ans): ?>
                        <tr class="<?= $ans['is_correct'] ? '' : 'table-danger-subtle' ?>">
                            <td class="ps-4 fw-bold text-muted"><?= $no++ ?></td>
                            <td>
                                <?php if (!empty($ans['question_image'])): ?>
                                    <img src="<?= resolve_image_url($ans['question_image']) ?>" width="44" height="44" class="rounded border p-1" style="object-fit: contain; background: #FFF;">
                                <?php else: ?>
                                    <span class="badge bg-light text-muted border">-</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div class="fw-semibold text-dark small" style="max-width: 280px;"><?= clean($ans['question_text']) ?></div>
                            </td>
                            <td>
                                <span class="badge <?= $ans['is_correct'] ? 'bg-success' : 'bg-danger' ?> fs-6 px-3 py-1 rounded-pill">
                                    <?= clean($ans['player_answer']) ?>
                                </span>
                            </td>
                            <td>
                                <span class="badge bg-light text-success border border-success fw-bold fs-6 px-3 py-1 rounded-pill">
                                    <?= clean($ans['correct_answer']) ?>
                                </span>
                            </td>
                            <td>
                                <?php if ($ans['is_correct']): ?>
                                    <span class="badge bg-success-subtle text-success border border-success rounded-pill px-2 py-1">
                                        <i class="fa-solid fa-check"></i> Benar
                                    </span>
                                <?php else: ?>
                                    <span class="badge bg-danger-subtle text-danger border border-danger rounded-pill px-2 py-1">
                                        <i class="fa-solid fa-xmark"></i> Salah
                                    </span>
                                <?php endif; ?>
                            </td>
                            <td class="pe-4 text-muted small" style="max-width: 220px;">
                                <?= clean($ans['explanation'] ?: '-') ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
