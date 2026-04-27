<?php
error_reporting(E_ALL & ~E_NOTICE & ~E_WARNING);
ini_set('display_errors', 0);
ini_set('log_errors', 1);
session_start();
$_SESSION = [];
session_destroy();
header('Location: /user/login.php');
exit;
