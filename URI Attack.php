<?php
session_start();

if (!isset($_SESSION['role'])) {
    http_response_code(403);
    exit("Access Denied");
}

$type = $_GET['type'] ?? 'user';

if ($type === 'admin' && $_SESSION['role'] !== 'admin') {
    http_response_code(403);
    exit("Unauthorized Access");
}

echo ($type === 'admin') ? "Admin Report" : "User Report";
?>