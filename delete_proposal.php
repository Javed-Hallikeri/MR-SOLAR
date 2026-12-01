<?php
require_once 'db.php';

if (empty($_SESSION['logged_in'])) {
    header('Location: login.php');
    exit;
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : null;

if ($id) {
    try {
        $stmt = $pdo->prepare("DELETE FROM proposals WHERE id = ?");
        $stmt->execute([$id]);
    } catch (Exception $e) {
        // Silently fail or handle error (could log it)
    }
}

header('Location: dashboard.php');
exit;
