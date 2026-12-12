<?php
/**
 * Admin: Delete Question
 * RUANG PERADABAN
 */

require_once __DIR__ . '/../../includes/auth.php';
require_admin_login();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
        $_SESSION['flash_error'] = 'Token CSRF tidak valid.';
    } else {
        $id = (int)($_POST['question_id'] ?? 0);
        $pdo = get_db_connection();

        $stmt = $pdo->prepare("DELETE FROM questions WHERE id = ?");
        $stmt->execute([$id]);
        $_SESSION['flash_success'] = 'Soal berhasil dihapus.';
    }
}

$referer = $_SERVER['HTTP_REFERER'] ?? base_url('admin/questions/index.php');
header('Location: ' . $referer);
exit;
