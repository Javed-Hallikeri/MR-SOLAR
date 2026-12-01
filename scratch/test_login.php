<?php
// Test login.php
$_SERVER['REQUEST_METHOD'] = 'POST';
$_POST['username'] = 'admin';
$_POST['password'] = 'mrsolar123';

ob_start();
include __DIR__ . '/../login.php';
$output = ob_get_clean();

echo "Session logged_in status: " . var_export($_SESSION['logged_in'] ?? false, true) . "\n";
