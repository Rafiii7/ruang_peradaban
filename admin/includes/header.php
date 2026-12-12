<?php
/**
 * Admin Layout Header
 * RUANG PERADABAN
 */

require_once __DIR__ . '/../../includes/auth.php';
require_admin_login();

$activePage = $activePage ?? 'dashboard';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php $appName = get_setting('app_name', 'Ruang Peradaban'); ?>
<title><?= isset($pageTitle) ? clean($pageTitle) . ' &mdash; ' : '' ?>Admin <?= clean($appName) ?></title>
    
    <!-- Favicon -->
    <link rel="icon" type="image/png" href="<?= base_url('assets/img/logo.png') ?>">

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome 6 Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>

    <style>
        :root {
            --sidebar-width: 260px;
            --admin-primary: #2E7D32;
            --admin-primary-light: #4CAF50;
            --admin-bg: #F4F6F9;
        }
        body {
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            background-color: var(--admin-bg);
            min-height: 100vh;
        }
        .admin-sidebar {
            width: var(--sidebar-width);
            background: #1B5E20;
            color: #FFFFFF;
            position: fixed;
            top: 0;
            bottom: 0;
            left: 0;
            z-index: 1000;
            overflow-y: auto;
            transition: all 0.3s ease;
        }
        .admin-sidebar .nav-link {
            color: rgba(255, 255, 255, 0.85);
            font-weight: 500;
            padding: 11px 20px;
            border-radius: 8px;
            margin: 2px 14px;
            display: flex;
            align-items: center;
            gap: 12px;
            transition: all 0.2s ease;
        }
        .admin-sidebar .nav-link:hover {
            color: #FFFFFF;
            background: rgba(255, 255, 255, 0.12);
        }
        .admin-sidebar .nav-link.active {
            color: #FFFFFF;
            background: #43A047;
            font-weight: 600;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.15);
        }
        .admin-main-wrapper {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        .admin-navbar {
            background: #FFFFFF;
            border-bottom: 1px solid #E0E0E0;
            padding: 12px 24px;
        }
        .admin-content {
            padding: 24px;
            flex-grow: 1;
        }
        .stat-card {
            background: #FFFFFF;
            border-radius: 12px;
            border: 1px solid #E5E7EB;
            box-shadow: 0 2px 8px rgba(0,0,0,0.04);
            padding: 20px;
            transition: transform 0.2s;
        }
        .stat-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 15px rgba(0,0,0,0.08);
        }
        @media (max-width: 991.98px) {
            .admin-sidebar {
                margin-left: calc(-1 * var(--sidebar-width));
            }
            .admin-sidebar.show {
                margin-left: 0;
            }
            .admin-main-wrapper {
                margin-left: 0;
            }
        }
    </style>
</head>
<body>

<!-- Sidebar Admin -->
<aside class="admin-sidebar shadow" id="adminSidebar">
    <div class="p-3 text-center border-bottom border-success border-opacity-25">
        <a href="<?= base_url('admin/dashboard.php') ?>" class="text-decoration-none text-white d-flex align-items-center justify-content-center gap-2">
            <img src="<?= base_url('assets/img/logo.png') ?>" alt="Logo Ruang Peradaban" class="rounded-circle bg-white p-1 shadow-sm" style="width: 42px; height: 42px; object-fit: contain;">
            <div class="text-start">
                <div class="fs-6 fw-bold lh-1 text-white"><?= strtoupper(clean($appName)) ?></div>
                <div class="text-warning fw-semibold lh-1 mt-1" style="font-size: 10px; letter-spacing: 0.5px;">ADMIN PANEL</div>
            </div>
        </a>
    </div>

    <nav class="nav flex-column py-3">
        <div class="px-4 py-1 text-uppercase text-white-50 small fw-bold" style="font-size: 11px;">Menu Utama</div>
        <a class="nav-link <?= $activePage === 'dashboard' ? 'active' : '' ?>" href="<?= base_url('admin/dashboard.php') ?>">
            <i class="fa-solid fa-chart-line fa-fw"></i> Dashboard
        </a>
        <a class="nav-link <?= $activePage === 'players' ? 'active' : '' ?>" href="<?= base_url('admin/players/index.php') ?>">
            <i class="fa-solid fa-users fa-fw"></i> Data Pemain
        </a>

        <div class="px-4 pt-3 pb-1 text-uppercase text-white-50 small fw-bold" style="font-size: 11px;">Kelola Edukasi</div>
        <a class="nav-link <?= $activePage === 'games' ? 'active' : '' ?>" href="<?= base_url('admin/games/index.php') ?>">
            <i class="fa-solid fa-gamepad fa-fw"></i> Kelola Game
        </a>
        <a class="nav-link <?= $activePage === 'questions' ? 'active' : '' ?>" href="<?= base_url('admin/questions/index.php') ?>">
            <i class="fa-solid fa-circle-question fa-fw"></i> Kelola Soal
        </a>
        <a class="nav-link <?= $activePage === 'images' ? 'active' : '' ?>" href="<?= base_url('admin/images/index.php') ?>">
            <i class="fa-solid fa-images fa-fw"></i> Kelola Gambar
        </a>
        <a class="nav-link <?= $activePage === 'levels' ? 'active' : '' ?>" href="<?= base_url('admin/levels/index.php') ?>">
            <i class="fa-solid fa-layer-group fa-fw"></i> Kelola Level
        </a>

        <div class="px-4 pt-3 pb-1 text-uppercase text-white-50 small fw-bold" style="font-size: 11px;">Laporan & Sistem</div>
        <a class="nav-link <?= $activePage === 'results' ? 'active' : '' ?>" href="<?= base_url('admin/results/index.php') ?>">
            <i class="fa-solid fa-square-poll-vertical fa-fw"></i> Hasil Permainan
        </a>
        <a class="nav-link <?= $activePage === 'settings' ? 'active' : '' ?>" href="<?= base_url('admin/settings/index.php') ?>">
            <i class="fa-solid fa-sliders fa-fw"></i> Pengaturan
        </a>
        
        <hr class="border-secondary mx-3 my-2">
        <a class="nav-link text-warning" href="<?= base_url('home.php') ?>" target="_blank">
            <i class="fa-solid fa-arrow-up-right-from-square fa-fw"></i> Buka Website Anak
        </a>
        <a class="nav-link text-danger" href="<?= base_url('admin/logout.php') ?>" onclick="return confirm('Apakah Anda yakin ingin logout?');">
            <i class="fa-solid fa-right-from-bracket fa-fw"></i> Logout
        </a>
    </nav>
</aside>

<!-- Main Wrapper -->
<div class="admin-main-wrapper">
    
    <!-- Top Navbar -->
    <header class="admin-navbar d-flex align-items-center justify-content-between sticky-top shadow-sm">
        <div class="d-flex align-items-center gap-3">
            <button class="btn btn-outline-secondary btn-sm d-lg-none" type="button" onclick="document.getElementById('adminSidebar').classList.toggle('show')">
                <i class="fa-solid fa-bars"></i>
            </button>
            <h5 class="mb-0 fw-bold text-dark"><?= $pageTitle ?? 'Dashboard' ?></h5>
        </div>

        <div class="d-flex align-items-center gap-3">
            <div class="d-flex align-items-center gap-2">
                <div class="bg-success text-white rounded-circle d-flex align-items-center justify-content-center fw-bold" style="width: 36px; height: 36px;">
                    <?= strtoupper(substr($_SESSION['admin_username'] ?? 'A', 0, 1)) ?>
                </div>
                <div class="d-none d-md-block text-start">
                    <div class="fw-bold small text-dark"><?= clean($_SESSION['admin_name'] ?? 'Administrator') ?></div>
                </div>
            </div>
        </div>
    </header>

    <!-- Main Content Area -->
    <main class="admin-content">
        <?php if (!empty($_SESSION['flash_success'])): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fa-solid fa-circle-check me-2"></i> <?= $_SESSION['flash_success'] ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            <?php unset($_SESSION['flash_success']); ?>
        <?php endif; ?>

        <?php if (!empty($_SESSION['flash_error'])): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fa-solid fa-circle-exclamation me-2"></i> <?= $_SESSION['flash_error'] ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            <?php unset($_SESSION['flash_error']); ?>
        <?php endif; ?>
