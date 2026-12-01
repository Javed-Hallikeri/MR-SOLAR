<?php
// Test full session login flow
session_start();

$_SERVER['REQUEST_METHOD'] = 'POST';
$_POST['username'] = 'admin';
$_POST['password'] = 'mrsolar123';

require_once __DIR__ . '/../config.php';

$username = trim($_POST['username'] ?? '');
$password = trim($_POST['password'] ?? '');

if (strtolower($username) === strtolower(ADMIN_USERNAME) && $password === ADMIN_PASSWORD) {
    $_SESSION['logged_in'] = true;
    echo "LOGIN SUCCESS: Session logged_in = true\n";
} else {
    echo "LOGIN FAILED: Invalid username or password\n";
}

// Now test requiring db.php
try {
    require_once __DIR__ . '/../db.php';
    echo "DB CONNECTION SUCCESS!\n";
    $stmt = $pdo->query("SELECT COUNT(*) FROM proposals");
    echo "Proposals count: " . $stmt->fetchColumn() . "\n";
} catch (Exception $e) {
    echo "DB CONNECTION ERROR: " . $e->getMessage() . "\n";
}
