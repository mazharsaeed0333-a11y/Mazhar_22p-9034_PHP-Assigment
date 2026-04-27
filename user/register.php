<?php
error_reporting(E_ALL & ~E_NOTICE & ~E_WARNING);
ini_set('display_errors', 0);
ini_set('log_errors', 1);
require __DIR__ . '/../config/db.php';
require __DIR__ . '/../includes/header.php';

$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    try {
        if (!$username || !$email || !$password) {
            throw new RuntimeException('All fields are required.');
        }
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare('INSERT INTO users (username, email, password_hash, role) VALUES (?, ?, ?, "user")');
        $stmt->execute([$username, $email, $hash]);
        $message = 'Registration successful. Please login.';
    } catch (Throwable $e) {
        $message = 'Registration failed. Email may already exist.';
    }
}
?>
<h2>User Registration</h2>
<?php if ($message): ?><div class="msg"><?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?></div><?php endif; ?>
<form method="post">
    <input name="username" placeholder="Username" required><br><br>
    <input name="email" type="email" placeholder="Email" required><br><br>
    <input name="password" type="password" placeholder="Password" required><br><br>
    <button type="submit">Register</button>
</form>
<p><a href="/user/login.php">Login</a></p>
<?php require __DIR__ . '/../includes/footer.php'; ?>
