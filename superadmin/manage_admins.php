<?php
error_reporting(E_ALL & ~E_NOTICE & ~E_WARNING);
ini_set('display_errors', 0);
ini_set('log_errors', 1);
require __DIR__ . '/../includes/auth.php';
requireRole(['superadmin']);
require __DIR__ . '/../config/db.php';
require __DIR__ . '/../includes/header.php';

$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        if (isset($_POST['add'])) {
            $username = trim($_POST['username'] ?? '');
            $password = $_POST['password'] ?? '';
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $pdo->prepare('INSERT INTO admins (username, password_hash, role) VALUES (?, ?, "admin")')->execute([$username, $hash]);
            $msg = 'Admin added.';
        }
        if (isset($_POST['delete'])) {
            $id = (int)($_POST['id'] ?? 0);
            $pdo->prepare('DELETE FROM admins WHERE id = ? AND role <> "superadmin"')->execute([$id]);
            $msg = 'Admin deleted.';
        }
    } catch (Throwable $e) {
        $msg = 'Operation failed.';
    }
}
$admins = [];
try {
    $admins = $pdo->query('SELECT id, username, role FROM admins ORDER BY id DESC')->fetchAll();
} catch (Throwable $e) {
}
?>
<nav><a href="/superadmin/dashboard.php">Back</a> <a href="/logout.php">Logout</a></nav>
<h2>Manage Admins</h2>
<?php if ($msg): ?><div class="msg"><?= esc($msg) ?></div><?php endif; ?>
<form method="post">
    <input type="hidden" name="add" value="1">
    <input name="username" placeholder="New admin username" required>
    <input name="password" type="password" placeholder="Password" required>
    <button type="submit">Add Admin</button>
</form>
<table><tr><th>ID</th><th>Username</th><th>Role</th><th>Action</th></tr>
<?php foreach ($admins as $a): ?>
<tr>
    <td><?= (int)$a['id'] ?></td><td><?= esc($a['username']) ?></td><td><?= esc($a['role']) ?></td>
    <td>
        <?php if ($a['role'] !== 'superadmin'): ?>
        <form method="post" style="display:inline">
            <input type="hidden" name="id" value="<?= (int)$a['id'] ?>">
            <button name="delete" value="1">Delete</button>
        </form>
        <?php else: ?>Not allowed<?php endif; ?>
    </td>
</tr>
<?php endforeach; ?>
</table>
<?php require __DIR__ . '/../includes/footer.php'; ?>
