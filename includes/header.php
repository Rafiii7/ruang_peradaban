<?php
/**
 * Frontend Header Template
 * RUANG PERADABAN
 */
require_once __DIR__ . '/functions.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($pageTitle) ? clean($pageTitle) . ' - ' : '' ?>Ruang Peradaban</title>
    
    <!-- Favicon -->
    <link rel="icon" type="image/png" href="<?= base_url('assets/img/logo.png') ?>">

    <!-- Google Fonts: Fredoka & Nunito -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@400;500;600;700&family=Nunito:wght@400;600;700;800;900&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome 6 Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- Custom Child-friendly Style -->
    <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>?v=<?= APP_VERSION ?>">

    <!-- Global JS Configurations -->
    <script>
        const BASE_URL = "<?= rtrim(base_url(), '/') ?>";
        function baseUrl(path) {
            if (!path) return BASE_URL;
            if (typeof path === 'string') {
                if (path.indexOf('http://') === 0 || path.indexOf('https://') === 0) {
                    return path;
                }
                path = path.replace(/^\/+/, '');
                return BASE_URL + (path ? '/' + path : '');
            }
            return BASE_URL;
        }
    </script>
    <script src="<?= base_url('assets/js/audio.js') ?>?v=<?= APP_VERSION ?>"></script>
    <script src="<?= base_url('assets/js/bgm.js') ?>?v=<?= APP_VERSION ?>"></script>
    <script src="<?= base_url('assets/js/confetti.js') ?>?v=<?= APP_VERSION ?>"></script>
    <script src="<?= base_url('assets/js/player.js') ?>?v=<?= APP_VERSION ?>"></script>
</head>
<body>

<!-- Navigation Bar -->
<nav class="navbar rp-navbar sticky-top">
    <div class="container d-flex flex-row align-items-center justify-content-between flex-nowrap px-2 px-sm-3 px-md-4">
        <!-- Logo Ruang Peradaban -->
        <a class="navbar-brand d-flex align-items-center gap-2 m-0 p-0 text-decoration-none flex-shrink-0" href="<?= base_url('index.php') ?>" onclick="Sounds.playClick()">
            <?php 
            $logoPath = file_exists(__DIR__ . '/../assets/img/logo.png') ? 'assets/img/logo.png' : 'assets/img/logo.svg';
            ?>
            <img src="<?= base_url($logoPath) ?>" alt="Logo Ruang Peradaban" class="brand-logo-img">
            <div class="d-flex flex-column justify-content-center">
                <span class="brand-title fw-bold lh-1">RUANG PERADABAN</span>
                <span class="brand-subtitle fw-bold lh-1 mt-1 d-none d-sm-block text-uppercase">Media Belajar Ceria</span>
            </div>
        </a>

        <!-- Right Side Nav: Kontrol Musik Latar Ceria & Profil Pemain -->
        <div class="d-flex align-items-center gap-1 gap-sm-2 flex-shrink-0 position-relative">
            
            <!-- Kontrol Musik Latar (BGM) Ceria Anak: Satu Tombol Bulat -->
            <div class="bgm-widget-wrapper">
                <button type="button" id="bgm-main-toggle-btn" class="btn btn-warning rounded-circle d-flex align-items-center justify-content-center shadow-sm" onclick="BGM.togglePanel()" title="Musik Latar Ceria">
                    <i id="bgm-main-icon" class="fa-solid fa-music text-dark"></i>
                    <span id="bgm-eq-anim" class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-success border border-light">
                        ON
                    </span>
                </button>

                <!-- Panel Musik Latar Terpadu -->
                <div id="bgm-popover-panel" class="bgm-popover shadow-lg rounded-4 p-3 bg-white border border-2 border-success border-opacity-50">
                    <!-- Header Panel: Ikon Headphone, Tulisan "Musik Latar", Tombol X -->
                    <div class="d-flex align-items-center justify-content-between mb-3 pb-2 border-bottom border-success-subtle">
                        <div class="d-flex align-items-center gap-2">
                            <span class="badge bg-success-subtle text-success p-2 rounded-circle fs-6">
                                <i class="fa-solid fa-headphones"></i>
                            </span>
                            <span class="fw-bold text-success fs-6">Musik Latar</span>
                        </div>
                        <button type="button" class="btn-close" style="font-size: 11px;" onclick="BGM.closePanel()" aria-label="Tutup"></button>
                    </div>

                    <!-- Baris 1: Tombol Jeda/Putar dan Tombol Speaker (Mute/Unmute) -->
                    <div class="d-flex align-items-center justify-content-between gap-2 mb-3">
                        <button type="button" id="bgm-panel-play-btn" class="btn btn-warning rounded-pill px-3 py-2 fw-bold flex-grow-1 d-flex align-items-center justify-content-center gap-2 shadow-sm" onclick="BGM.togglePlay()">
                            <i id="bgm-panel-play-icon" class="fa-solid fa-pause"></i>
                            <span id="bgm-panel-play-text">Jeda</span>
                        </button>
                        <button type="button" id="bgm-panel-mute-btn" class="btn btn-outline-success rounded-circle d-flex align-items-center justify-content-center shadow-sm" style="width: 42px; height: 42px; min-width: 42px;" onclick="BGM.toggleMute()" title="Matikan / Aktifkan Suara">
                            <i id="bgm-speaker-icon" class="fa-solid fa-volume-high fs-5 text-success"></i>
                        </button>
                    </div>

                    <!-- Baris 2: Label "Volume Suara" & Persentase Volume -->
                    <div class="d-flex justify-content-between align-items-center mb-1 px-1">
                        <span class="text-dark fw-bold small">Volume Suara</span>
                        <span id="bgm-volume-percent" class="badge bg-warning text-dark border border-warning fw-bold fs-6 px-2 py-1">30%</span>
                    </div>

                    <!-- Baris 3: Slider Volume Suara -->
                    <div class="px-1 pt-1">
                        <input type="range" id="bgm-volume-slider" class="form-range custom-range-slider w-100" min="0" max="100" value="30" oninput="BGM.setVolume(this.value)">
                    </div>
                </div>
            </div>

            <?php if (empty($hideNavPlayer)): ?>
            <!-- Profil Pemain Aktif -->
            <div id="nav-player-pill" class="d-none align-items-center gap-1 gap-sm-2 bg-light border border-success border-2 rounded-pill shadow-sm">
                <img id="nav-player-avatar" src="<?= base_url('assets/img/avatars/bear.svg') ?>" class="rounded-circle" width="30" height="30" alt="Avatar">
                <span id="nav-player-name" class="fw-bold text-success text-truncate">Adik</span>
            </div>
            <?php endif; ?>
        </div>
    </div>
</nav>
