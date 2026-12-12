<?php
/**
 * Admin: System Settings & Admin Profile (Pengaturan Sistem)
 * RUANG PERADABAN
 */
require_once __DIR__ . '/../../includes/auth.php';
require_admin_login();

$pdo = get_db_connection();
$error = '';
// Handle Settings Update (Proses sebelum output HTML)
if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
        $error = 'Validasi keamanan CSRF gagal.';
    } else {
        $action = $_POST['form_type'] ?? '';

        if ($action === 'system_settings') {
            $appName = trim($_POST['app_name'] ?? 'Ruang Peradaban');
            $ptsCorrect = max(1, (int)($_POST['points_per_correct'] ?? 10));
            $tier3 = max(1, (int)($_POST['stars_tier_3'] ?? 18));
            $tier2 = max(1, (int)($_POST['stars_tier_2'] ?? 15));
            $tier1 = max(1, (int)($_POST['stars_tier_1'] ?? 10));

            set_setting('app_name', $appName);
            set_setting('points_per_correct', (string)$ptsCorrect);
            set_setting('stars_tier_3', (string)$tier3);
            set_setting('stars_tier_2', (string)$tier2);
            set_setting('stars_tier_1', (string)$tier1);

            $_SESSION['flash_success'] = 'Pengaturan sistem berhasil disimpan!';
            header('Location: ' . base_url('admin/settings/index.php'));
            exit;

        } elseif ($action === 'change_password') {
            $currentPass = $_POST['current_password'] ?? '';
            $newPass = $_POST['new_password'] ?? '';
            $confirmPass = $_POST['confirm_password'] ?? '';

            $stmt = $pdo->prepare("SELECT * FROM admins WHERE id = ?");
            $stmt->execute([$_SESSION['admin_id']]);
            $admin = $stmt->fetch();

            if (!password_verify($currentPass, $admin['password'])) {
                $error = 'Password saat ini salah.';
            } elseif (strlen($newPass) < 6) {
                $error = 'Password baru minimal 6 karakter.';
            } elseif ($newPass !== $confirmPass) {
                $error = 'Konfirmasi password baru tidak cocok.';
            } else {
                $newHash = password_hash($newPass, PASSWORD_BCRYPT);
                $up = $pdo->prepare("UPDATE admins SET password = ? WHERE id = ?");
                $up->execute([$newHash, $_SESSION['admin_id']]);

                $_SESSION['flash_success'] = 'Password admin berhasil diubah!';
                header('Location: ' . base_url('admin/settings/index.php'));
                exit;
            }
        }
    }
}

$pageTitle = 'Pengaturan Sistem';
$activePage = 'settings';
require_once __DIR__ . '/../includes/header.php';

// Load Current Settings
$appName = get_setting('app_name', 'Ruang Peradaban');
$pointsPerCorrect = get_setting('points_per_correct', '10');
$starsTier3 = get_setting('stars_tier_3', '18');
$starsTier2 = get_setting('stars_tier_2', '15');
$starsTier1 = get_setting('stars_tier_1', '10');
?>

<div class="row g-4">
    
    <!-- Kolom Kiri: Pengaturan Game & Scoring -->
    <div class="col-lg-7">
        <div class="card border-0 shadow-sm rounded-4 p-4 mb-4">
            <h5 class="fw-bold text-dark mb-1"><i class="fa-solid fa-sliders text-success me-2"></i>Pengaturan Game &amp; Penilaian</h5>
            <p class="text-muted small mb-4">Atur nama platform, poin jawaban benar, dan ambang batas pemberian bintang pada permainan.</p>

            <?php if (!empty($error)): ?>
                <div class="alert alert-danger rounded-4 mb-3"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <form method="POST" action="">
                <input type="hidden" name="csrf_token" value="<?= generate_csrf_token() ?>">
                <input type="hidden" name="form_type" value="system_settings">

                <div class="mb-3">
                    <label class="form-label small fw-bold">Nama Platform Edukasi</label>
                    <input type="text" name="app_name" class="form-control" value="<?= clean($appName) ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-bold">Poin per Jawaban Benar</label>
                    <div class="input-group">
                        <input type="number" name="points_per_correct" class="form-control" min="1" max="100" value="<?= clean($pointsPerCorrect) ?>" required>
                        <span class="input-group-text bg-light text-muted small">Poin</span>
                    </div>
                    <div class="form-text small">Poin yang diperoleh anak setiap menjawab satu soal dengan benar (default 10 poin). Batas kelulusan permainan diatur mandiri pada menu <strong>Kelola Level</strong>.</div>
                </div>

                <h6 class="fw-bold text-dark mt-4 mb-2"><i class="fa-solid fa-star text-warning me-1"></i>Ambang Batas Bintang Emas (Dari 20 Soal)</h6>
                <div class="row g-3 mb-4">
                    <div class="col-4">
                        <label class="form-label small fw-bold">⭐⭐⭐ 3 Bintang</label>
                        <input type="number" name="stars_tier_3" class="form-control" min="1" max="20" value="<?= clean($starsTier3) ?>" required>
                        <div class="form-text small">Min. benar (default 18)</div>
                    </div>
                    <div class="col-4">
                        <label class="form-label small fw-bold">⭐⭐ 2 Bintang</label>
                        <input type="number" name="stars_tier_2" class="form-control" min="1" max="20" value="<?= clean($starsTier2) ?>" required>
                        <div class="form-text small">Min. benar (default 15)</div>
                    </div>
                    <div class="col-4">
                        <label class="form-label small fw-bold">⭐ 1 Bintang</label>
                        <input type="number" name="stars_tier_1" class="form-control" min="1" max="20" value="<?= clean($starsTier1) ?>" required>
                        <div class="form-text small">Min. benar (default 10)</div>
                    </div>
                </div>

                <button type="submit" class="btn btn-success rounded-pill px-4 fw-bold shadow-sm">
                    <i class="fa-solid fa-save me-1"></i> Simpan Pengaturan
                </button>
            </form>
        </div>
    </div>

    <!-- Kolom Kanan: Ubah Password Admin -->
    <div class="col-lg-5">
        <div class="card border-0 shadow-sm rounded-4 p-4 mb-4">
            <h5 class="fw-bold text-dark mb-1"><i class="fa-solid fa-shield-halved text-primary me-2"></i>Keamanan Akun Admin</h5>
            <p class="text-muted small mb-4">Ganti kata sandi login admin untuk menjaga keamanan data.</p>

            <form method="POST" action="">
                <input type="hidden" name="csrf_token" value="<?= generate_csrf_token() ?>">
                <input type="hidden" name="form_type" value="change_password">

                <div class="mb-3">
                    <label class="form-label small fw-bold">Password Saat Ini</label>
                    <input type="password" name="current_password" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-bold">Password Baru (Min. 6 Karakter)</label>
                    <input type="password" name="new_password" class="form-control" required minlength="6">
                </div>

                <div class="mb-4">
                    <label class="form-label small fw-bold">Konfirmasi Password Baru</label>
                    <input type="password" name="confirm_password" class="form-control" required minlength="6">
                </div>

                <button type="submit" class="btn btn-primary rounded-pill px-4 fw-bold shadow-sm">
                    <i class="fa-solid fa-key me-1"></i> Perbarui Password
                </button>
            </form>
        </div>
    </div>

</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
