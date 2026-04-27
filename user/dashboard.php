<?php
error_reporting(E_ALL & ~E_NOTICE & ~E_WARNING);
ini_set('display_errors', 0);
ini_set('log_errors', 1);
require __DIR__ . '/../includes/auth.php';
requireRole(['user']);
require __DIR__ . '/../config/db.php';
require __DIR__ . '/../includes/header.php';

$rows = [];
try {
    $stmt = $pdo->prepare('SELECT br.id, b.title, br.category, br.status, br.updated_at, br.notification_seen FROM book_requests br JOIN books b ON b.id = br.book_id WHERE br.user_id = ? ORDER BY br.id DESC');
    $stmt->execute([$_SESSION['user_id']]);
    $rows = $stmt->fetchAll();
} catch (Throwable $e) {
}
?>
<nav><a href="/user/request_book.php">Request Book</a> <a href="/logout.php">Logout</a></nav>
<h2>User Dashboard</h2>
<table>
    <tr><th>Book</th><th>Category</th><th>Status</th><th>Notification</th><th>Action</th></tr>
    <?php foreach ($rows as $r): ?>
    <tr>
        <td><?= esc($r['title']) ?></td>
        <td><?= esc($r['category']) ?></td>
        <td><?= esc($r['status']) ?></td>
        <td><?= $r['status'] !== 'pending' && !$r['notification_seen'] ? esc('Your request for ' . $r['title'] . ' is now ' . $r['status'] . '.') : '-' ?></td>
        <td><?= $r['status'] === 'pending' ? '<a href="/user/cancel_request.php?id=' . (int)$r['id'] . '">Cancel</a>' : '-' ?></td>
    </tr>
    <?php endforeach; ?>
</table>
<?php
try {
    $seen = $pdo->prepare('UPDATE book_requests SET notification_seen = 1 WHERE user_id = ? AND status <> "pending"');
    $seen->execute([$_SESSION['user_id']]);
} catch (Throwable $e) {
}
require __DIR__ . '/../includes/footer.php';
?>
