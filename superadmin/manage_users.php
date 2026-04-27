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
            $pdo->prepare('DELETE FROM users WHERE id = ?')->execute([$id]);
        }
        if (isset($_POST['reset'])) {
            $newPlain = 'User@' . rand(1000, 9999);
            $hash = password_hash($newPlain, PASSWORD_DEFAULT);
            $pdo->prepare('UPDATE users SET password_hash = ? WHERE id = ?')->execute([$hash, $id]);
            $resetMsg = 'New password for user #' . $id . ': ' . $newPlain;
        }
    } catch (Throwable $e) {
    }
}
$users = [];
try {
    $users = $pdo->query('SELECT id, username, email, created_at FROM users ORDER BY id DESC')->fetchAll();
} catch (Throwable $e) {
}
?>
<nav><a href="/superadmin/dashboard.php">Back</a> <a href="/logout.php">Logout</a></nav>
<h2>Manage Users</h2>
<?php if (!empty($resetMsg)): ?><div class="msg"><?= esc($resetMsg) ?></div><?php endif; ?>
<table><tr><th>ID</th><th>Username</th><th>Email</th><th>Actions</th></tr>
<?php foreach ($users as $u): ?>
<tr>
    <td><?= (int)$u['id'] ?></td><td><?= esc($u['username']) ?></td><td><?= esc($u['email']) ?></td>
    <td>
        <form method="post" style="display:inline"><input type="hidden" name="id" value="<?= (int)$u['id'] ?>"><button name="reset" value="1">Reset Password</button></form>
        <form method="post" style="display:inline"><input type="hidden" name="id" value="<?= (int)$u['id'] ?>"><button name="delete" value="1">Delete</button></form>
    </td>
</tr>
<?php endforeach; ?>
</table>
<?php require __DIR__ . '/../includes/footer.php'; ?>
