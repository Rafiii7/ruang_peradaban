<?php
/**
 * Application Configuration & Settings
 * RUANG PERADABAN
 */

if (session_status() === PHP_SESSION_NONE && !headers_sent()) {
    session_start();
}

define('APP_NAME', 'Ruang Peradaban');
define('APP_VERSION', '1.0.3');

// Deteksi otomatis base URL
function base_url($path = '') {
    $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' || (isset($_SERVER['SERVER_PORT']) && $_SERVER['SERVER_PORT'] == 443)) ? "https://" : "http://";
    $host = isset($_SERVER['HTTP_HOST']) ? $_SERVER['HTTP_HOST'] : 'localhost';
    
    // Deteksi sub-direktori project
    $script_name = str_replace('\\', '/', isset($_SERVER['SCRIPT_NAME']) ? $_SERVER['SCRIPT_NAME'] : '');
    $doc_root = str_replace('\\', '/', isset($_SERVER['DOCUMENT_ROOT']) ? $_SERVER['DOCUMENT_ROOT'] : '');
    
    // Cari letak folder project relatif terhadap htdocs
    $app_dir = '/Ruang Peradaban';
    if (strpos($script_name, '/Ruang Peradaban') !== false) {
        $app_dir = '/Ruang Peradaban';
    } elseif (strpos($script_name, '/ruang-peradaban') !== false) {
        $app_dir = '/ruang-peradaban';
    } else {
        // Ambil segmen pertama jika script berjalan di subfolder
        $parts = explode('/', trim($script_name, '/'));
        if (count($parts) > 1 && $parts[0] !== 'admin' && $parts[0] !== 'api' && $parts[0] !== 'games') {
            $app_dir = '/' . $parts[0];
        } else {
            $app_dir = '';
        }
    }
    
    $clean_path = ltrim($path, '/');
    return rtrim($protocol . $host . $app_dir, '/') . ($clean_path !== '' ? '/' . $clean_path : '');
}

// Upload directory path
define('UPLOAD_DIR', dirname(__DIR__) . '/uploads/');
define('QUESTIONS_UPLOAD_DIR', UPLOAD_DIR . 'questions/');
define('CHOICES_UPLOAD_DIR', UPLOAD_DIR . 'choices/');
define('IMAGES_UPLOAD_DIR', UPLOAD_DIR . 'images/');
