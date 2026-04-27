<?php
error_reporting(E_ALL & ~E_NOTICE & ~E_WARNING);
ini_set('display_errors', 0);
ini_set('log_errors', 1);
require __DIR__ . '/../includes/auth.php';
requireRole(['superadmin']);
require __DIR__ . '/../includes/header.php';
?>
<nav>
    <a href="/superadmin/manage_requests.php">Manage Requests</a>
    <a href="/superadmin/manage_users.php">Manage Users</a>
    <a href="/superadmin/manage_admins.php">Manage Admins</a>
    <a href="/logout.php">Logout</a>
</nav>
<h2>Super Admin Dashboard</h2>
<p>Use the links above to manage requests, users, and admins.</p>
<?php require __DIR__ . '/../includes/footer.php'; ?>
