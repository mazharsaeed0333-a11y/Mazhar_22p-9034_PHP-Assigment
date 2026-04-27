<?php
error_reporting(E_ALL & ~E_NOTICE & ~E_WARNING);
ini_set('display_errors', 0);
ini_set('log_errors', 1);
require __DIR__ . '/../includes/auth.php';
requireRole(['user']);
require __DIR__ . '/../config/db.php';

$id = (int)($_GET['id'] ?? 0);
if ($id > 0) {
    try {
        $stmt = $pdo->prepare('DELETE FROM book_requests WHERE id = ? AND user_id = ? AND status = "pending"');
        $stmt->execute([$id, $_SESSION['user_id']]);
    } catch (Throwable $e) {
    }
}
header('Location: /user/dashboard.php');
exit;
