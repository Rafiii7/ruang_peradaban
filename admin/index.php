<?php
/**
 * Admin Index Router
 * RUANG PERADABAN
 * Mengarahkan langsung ke dashboard jika sudah login, atau ke form login admin
 */

require_once __DIR__ . '/../includes/auth.php';

if (is_admin_logged_in()) {
    header('Location: ' . base_url('admin/dashboard.php'));
} else {
    header('Location: ' . base_url('admin/login.php'));
}
exit;
