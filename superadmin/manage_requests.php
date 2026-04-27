<?php
error_reporting(E_ALL & ~E_NOTICE & ~E_WARNING);
ini_set('display_errors', 0);
ini_set('log_errors', 1);
require __DIR__ . '/../includes/auth.php';
requireRole(['superadmin']);
require __DIR__ . '/../config/db.php';
require __DIR__ . '/../includes/header.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_POST['id'] ?? 0);
    try {
        if (isset($_POST['delete'])) {
            $d = $pdo->prepare('DELETE FROM book_requests WHERE id = ?');
            $d->execute([$id]);
        } else {
            $status = $_POST['status'] ?? 'pending';
            $u = $pdo->prepare('UPDATE book_requests SET status = ?, notification_seen = 0 WHERE id = ?');
            $u->execute([$status, $id]);
        }
    } catch (Throwable $e) {
    }
}
$rows = [];
try {
    $rows = $pdo->query('SELECT br.id, u.username, b.title, br.category, br.status FROM book_requests br JOIN users u ON u.id = br.user_id JOIN books b ON b.id = br.book_id ORDER BY br.id DESC')->fetchAll();
} catch (Throwable $e) {
}
?>
<nav><a href="/superadmin/dashboard.php">Back</a> <a href="/logout.php">Logout</a></nav>
<h2>Manage Requests</h2>
<table><tr><th>User</th><th>Book</th><th>Category</th><th>Status</th><th>Actions</th></tr>
<?php foreach ($rows as $r): ?>
<tr>
    <td><?= esc($r['username']) ?></td>
    <td><?= esc($r['title']) ?></td>
    <td><?= esc($r['category']) ?></td>
    <td><?= esc($r['status']) ?></td>
    <td>
        <form method="post" style="display:inline">
            <input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
            <select name="status"><option>pending</option><option>in_progress</option><option>completed</option></select>
            <button type="submit">Update</button>
        </form>
        <form method="post" style="display:inline">
            <input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
            <button type="submit" name="delete" value="1">Delete</button>
        </form>
    </td>
</tr>
<?php endforeach; ?>
</table>
<?php require __DIR__ . '/../includes/footer.php'; ?>
