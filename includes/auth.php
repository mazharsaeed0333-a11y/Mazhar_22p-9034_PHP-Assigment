<?php
error_reporting(E_ALL & ~E_NOTICE & ~E_WARNING);
ini_set('display_errors', 0);
ini_set('log_errors', 1);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function requireRole(array $roles): void
{
    if (!isset($_SESSION['user_id'], $_SESSION['role']) || !in_array($_SESSION['role'], $roles, true)) {
        header('Location: /index.php');
        exit;
    }
}

function esc(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}
