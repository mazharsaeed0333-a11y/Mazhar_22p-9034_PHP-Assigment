<?php
error_reporting(E_ALL & ~E_NOTICE & ~E_WARNING);
ini_set('display_errors', 0);
ini_set('log_errors', 1);
require __DIR__ . '/config/db.php';

try {
    $check = $pdo->query('SELECT COUNT(*) FROM admins')->fetchColumn();
    if ((int)$check === 0) {
        $a = password_hash('admin123', PASSWORD_DEFAULT);
        $s = password_hash('super123', PASSWORD_DEFAULT);
        $pdo->prepare('INSERT INTO admins (username, password_hash, role) VALUES (?, ?, "admin"), (?, ?, "superadmin")')
            ->execute(['admin', $a, 'superadmin', $s]);
        echo 'Seeded: admin/admin123 and superadmin/super123';
    } else {
        echo 'Admins already exist. No changes made.';
    }
} catch (Throwable $e) {
    echo 'Unable to seed admins.';
}
