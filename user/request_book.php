<?php
error_reporting(E_ALL & ~E_NOTICE & ~E_WARNING);
ini_set('display_errors', 0);
ini_set('log_errors', 1);
require __DIR__ . '/../includes/auth.php';
requireRole(['user']);
require __DIR__ . '/../config/db.php';
require __DIR__ . '/../includes/header.php';

$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $category = trim($_POST['category'] ?? '');
    $bookId = (int)($_POST['book_id'] ?? 0);
    try {
        $b = $pdo->prepare('SELECT id, title FROM books WHERE id = ? AND category = ?');
        $b->execute([$bookId, $category]);
        $book = $b->fetch();
        if (!$book) {
            throw new RuntimeException('Invalid book selection.');
        }
        $i = $pdo->prepare('INSERT INTO book_requests (user_id, book_id, category, status, notification_seen) VALUES (?, ?, ?, "pending", 0)');
        $i->execute([$_SESSION['user_id'], $book['id'], $category]);
        $msg = 'Book request submitted.';
    } catch (Throwable $e) {
        $msg = 'Unable to submit request.';
    }
}
?>
<nav><a href="/user/dashboard.php">Dashboard</a> <a href="/logout.php">Logout</a></nav>
<h2>Request a Book</h2>
<?php if ($msg): ?><div class="msg"><?= esc($msg) ?></div><?php endif; ?>
<form id="apiForm">
    <label>Category</label><br>
    <select id="category">
        <option value="">Select</option>
        <option>App Development</option>
        <option>Mobile Development</option>
        <option>AI</option>
    </select>
</form><br>
<form method="post">
    <label>Username</label><br><input value="<?= esc($_SESSION['username']) ?>" readonly><br><br>
    <label>Email</label><br><input value="<?= esc($_SESSION['email']) ?>" readonly><br><br>
    <input type="hidden" name="category" id="categoryValue">
    <label>Book Title</label><br>
    <select id="bookSelect" name="book_id" required><option value="">Load category first</option></select><br><br>
    <button type="submit">Submit Request</button>
</form>
<script>
document.getElementById('category').addEventListener('change', async function () {
  const category = this.value;
  document.getElementById('categoryValue').value = category;
  if (!category) return;
  const data = new FormData();
  data.append('category', category);
  const res = await fetch('/api/fetch_books.php', { method: 'POST', body: data });
  const json = await res.json();
  const select = document.getElementById('bookSelect');
  select.innerHTML = '';
  if (!json.success) { select.innerHTML = '<option value="">'+json.message+'</option>'; return; }
  json.books.forEach(b => {
    const opt = document.createElement('option');
    opt.value = b.id;
    opt.textContent = b.title + ' - ' + b.author;
    select.appendChild(opt);
  });
});
</script>
<?php require __DIR__ . '/../includes/footer.php'; ?>
