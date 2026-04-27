<?php
error_reporting(E_ALL & ~E_NOTICE & ~E_WARNING);
ini_set('display_errors', 0);
ini_set('log_errors', 1);
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Request Management</title>
    <style>
        body{font-family:Arial,sans-serif;max-width:1000px;margin:20px auto;padding:0 12px}
        nav a{margin-right:8px}
        table{width:100%;border-collapse:collapse;margin-top:12px}
        th,td{border:1px solid #ddd;padding:8px;text-align:left}
        .msg{padding:10px;background:#e8f5e9;margin:10px 0}
        .err{padding:10px;background:#ffebee;margin:10px 0}
        .cards{display:grid;grid-template-columns:repeat(2,1fr);gap:12px}
        .card{border:1px solid #ddd;padding:10px}
    </style>
</head>
<body>
