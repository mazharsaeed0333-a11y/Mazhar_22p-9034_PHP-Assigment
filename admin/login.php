<?php
error_reporting(E_ALL & ~E_NOTICE & ~E_WARNING);
ini_set('display_errors', 0);
ini_set('log_errors', 1);
session_start();
require __DIR__ . '/../config/db.php';
require __DIR__ . '/../includes/header.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    try {
        $stmt = $pdo->prepare('SELECT id, username, password_hash, role FROM admins WHERE username = ?');
        $stmt->execute([$username]);
        $admin = $stmt->fetch();
        if (!$admin || !password_verify($password, $admin['password_hash']) || !in_array($admin['role'], ['admin', 'superadmin'], true)) {
            throw new RuntimeException('Invalid');
        }
        $_SESSION['user_id'] = $admin['id'];
        $_SESSION['username'] = $admin['username'];
        $_SESSION['role'] = $admin['role'] === 'superadmin' ? 'superadmin' : 'admin';
        header('Location: /admin/dashboard.php');
        exit;
    } catch (Throwable $e) {
        $error = 'Admin login failed.';
    }
}
?>
<h2>Admin Login</h2>
<?php if ($error): ?><div class="err"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div><?php endif; ?>
<form method="post">
    <input name="username" placeholder="Username" required><br><br>
    <input name="password" type="password" placeholder="Password" required><br><br>
    <button type="submit">Login</button>
</form>
<p><a href="/user/login.php">User Login</a></p>
<?php require __DIR__ . '/../includes/footer.php'; ?>
