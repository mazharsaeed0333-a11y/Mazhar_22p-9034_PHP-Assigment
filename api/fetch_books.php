<?php
error_reporting(E_ALL & ~E_NOTICE & ~E_WARNING);
ini_set('display_errors', 0);
ini_set('log_errors', 1);
require __DIR__ . '/../includes/auth.php';
requireRole(['user']);
require __DIR__ . '/../config/db.php';
header('Content-Type: application/json');

$category = $_POST['category'] ?? '';
$queryMap = [
    'App Development' => 'web+development',
    'Mobile Development' => 'mobile+development',
    'AI' => 'artificial+intelligence'
];
if (!isset($queryMap[$category])) {
    echo json_encode(['success' => false, 'message' => 'Invalid category']); exit;
}

try {
    $limit = $pdo->prepare('SELECT COUNT(*) FROM api_calls WHERE user_id = ? AND called_at > (NOW() - INTERVAL 1 DAY)');
    $limit->execute([$_SESSION['user_id']]);
    if ((int)$limit->fetchColumn() >= 5) {
        echo json_encode(['success' => false, 'message' => 'API limit reached (5/24h).']); exit;
    }
    $pdo->prepare('INSERT INTO api_calls (user_id) VALUES (?)')->execute([$_SESSION['user_id']]);
    $url = 'https://www.googleapis.com/books/v1/volumes?q=' . $queryMap[$category];
    $json = @file_get_contents($url);
    if (!$json) {
        echo json_encode(['success' => false, 'message' => 'Unable to fetch books right now.']); exit;
    }
    $data = json_decode($json, true);
    foreach (($data['items'] ?? []) as $item) {
        $title = trim($item['volumeInfo']['title'] ?? '');
        $author = trim(($item['volumeInfo']['authors'][0] ?? 'Unknown'));
        if ($title) {
            $pdo->prepare('INSERT IGNORE INTO books (title, author, category) VALUES (?, ?, ?)')->execute([$title, $author, $category]);
        }
    }
    $s = $pdo->prepare('SELECT id, title, author FROM books WHERE category = ? ORDER BY id DESC LIMIT 50');
    $s->execute([$category]);
    echo json_encode(['success' => true, 'books' => $s->fetchAll()]);
} catch (Throwable $e) {
    echo json_encode(['success' => false, 'message' => 'Something went wrong.']);
}
