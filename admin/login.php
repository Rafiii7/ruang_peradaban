<?php
/**
 * Admin Login Page
 * RUANG PERADABAN
 */

require_once __DIR__ . '/../includes/auth.php';
$appName = get_setting('app_name', 'Ruang Peradaban');

// Jika sudah login, redirect langsung ke dashboard
if (is_admin_logged_in()) {
    redirect(base_url('admin/dashboard.php'));
}

$error = '';

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    $csrfToken = $_POST['csrf_token'] ?? '';
    if (!verify_csrf_token($csrfToken)) {
        $error = 'Validasi sesi keamanan (CSRF) gagal. Silakan muat ulang halaman.';
    } else {
        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';

        if (empty($username) || empty($password)) {
            $error = 'Username dan password wajib diisi.';
        } else {
            if (login_admin($username, $password)) {
                $_SESSION['flash_success'] = 'Selamat datang kembali di Dashboard Admin ' . $appName . '!';
                header('Location: ' . base_url('admin/dashboard.php'));
                exit;
            } else {
                $error = 'Username atau password salah. Silakan periksa kembali.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Administrator &mdash; <?= clean($appName) ?></title>
    
    <link rel="icon" type="image/png" href="<?= base_url('assets/img/logo.png') ?>">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <style>
        body {
            background: linear-gradient(135deg, #1B5E20 0%, #388E3C 50%, #81C784 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            font-family: system-ui, -apple-system, sans-serif;
        }
        .login-card {
            background: #FFFFFF;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
            width: 100%;
            max-width: 420px;
            overflow: hidden;
        }
        .login-header {
            background: #F1F8E9;
            padding: 30px 20px 20px;
            text-align: center;
            border-bottom: 2px solid #C8E6C9;
        }
    </style>
</head>
<body>

<div class="login-card">
    <div class="login-header">
        <a href="<?= base_url('index.php') ?>" title="Kembali ke Website Anak" class="d-inline-block text-decoration-none">
            <?php 
            $logoPath = file_exists(__DIR__ . '/../assets/img/logo.png') ? 'assets/img/logo.png' : 'assets/img/logo.svg';
            ?>
            <img src="<?= base_url($logoPath) ?>" alt="Logo Ruang Peradaban" style="height: 80px; width: 80px; object-fit: contain;" class="shadow-sm rounded-circle p-1 bg-white border border-2 border-success-subtle">
            <h4 class="fw-bold text-success mt-3 mb-1"><?= strtoupper(clean($appName)) ?></h4>
        </a>
        <div>
            <span class="badge bg-success-subtle text-success border border-success-subtle px-3 py-1 fw-bold">Panel Administrator</span>
        </div>
        <small class="text-muted d-block mt-2">Kelola Soal, Pemain, Level &amp; Hasil Game</small>
    </div>

    <div class="p-4 p-md-4">
        
        <?php if (!empty($error)): ?>
            <div class="alert alert-danger py-2 small mb-3">
                <i class="fa-solid fa-circle-exclamation me-1"></i> <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($_SESSION['flash_error'])): ?>
            <div class="alert alert-warning py-2 small mb-3">
                <i class="fa-solid fa-triangle-exclamation me-1"></i> <?= htmlspecialchars($_SESSION['flash_error']) ?>
            </div>
            <?php unset($_SESSION['flash_error']); ?>
        <?php endif; ?>

        <form method="POST" action="">
            <input type="hidden" name="csrf_token" value="<?= generate_csrf_token() ?>">

            <div class="mb-3">
                <label for="username" class="form-label fw-bold small text-muted">Username Admin</label>
                <div class="input-group">
                    <span class="input-group-text bg-light"><i class="fa-solid fa-user text-success"></i></span>
                    <input type="text" class="form-control" id="username" name="username" placeholder="Masukkan username" required autofocus value="<?= clean($_POST['username'] ?? '') ?>">
                </div>
            </div>

            <div class="mb-4">
                <label for="password" class="form-label fw-bold small text-muted">Password</label>
                <div class="input-group">
                    <span class="input-group-text bg-light"><i class="fa-solid fa-lock text-success"></i></span>
                    <input type="password" class="form-control" id="password" name="password" placeholder="Masukkan password" required>
                </div>
            </div>

            <button type="submit" class="btn btn-success w-100 py-2 fw-bold shadow-sm">
                <i class="fa-solid fa-right-to-bracket me-1"></i> Masuk ke Dashboard
            </button>
        </form>

        <div class="mt-4 pt-3 border-top text-center">
            <a href="<?= base_url('index.php') ?>" class="text-decoration-none small text-muted">
                <i class="fa-solid fa-arrow-left me-1"></i> Kembali ke Halaman Anak
            </a>
        </div>

    </div>
</div>

</body>
</html>
