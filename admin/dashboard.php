<?php
error_reporting(E_ALL & ~E_NOTICE & ~E_WARNING);
ini_set('display_errors', 0);
ini_set('log_errors', 1);
require __DIR__ . '/../includes/auth.php';
requireRole(['admin', 'superadmin']);
require __DIR__ . '/../config/db.php';
require __DIR__ . '/../includes/header.php';

$stats = ['users' => 0, 'requests' => 0, 'progress' => 0, 'done' => 0];
try {
    $stats['users'] = (int)$pdo->query('SELECT COUNT(DISTINCT user_id) FROM book_requests')->fetchColumn();
    $stats['requests'] = (int)$pdo->query('SELECT COUNT(*) FROM book_requests')->fetchColumn();
    $stats['progress'] = (int)$pdo->query('SELECT COUNT(*) FROM book_requests WHERE status = "in_progress"')->fetchColumn();
    $stats['done'] = (int)$pdo->query('SELECT COUNT(*) FROM book_requests WHERE status = "completed"')->fetchColumn();
} catch (Throwable $e) {
}
?>
<nav><a href="/logout.php">Logout</a><?php if ($_SESSION['role'] === 'superadmin'): ?> <a href="/superadmin/dashboard.php">Super Admin</a><?php endif; ?></nav>
<h2>Admin Dashboard</h2>
<div class="cards">
    <div class="card"><strong>Total Unique Users</strong><br><?= $stats['users'] ?></div>
    <div class="card"><strong>Total Book Requests</strong><br><?= $stats['requests'] ?></div>
    <div class="card"><strong>Requests In Progress</strong><br><?= $stats['progress'] ?></div>
    <div class="card"><strong>Completed Requests</strong><br><?= $stats['done'] ?></div>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
