<?php
/**
 * Admin Logout
 * RUANG PERADABAN
 */

require_once __DIR__ . '/../includes/auth.php';

logout_admin();
$_SESSION['flash_success'] = 'Anda telah berhasil logout.';
header('Location: ' . base_url('admin/login.php'));
exit;
