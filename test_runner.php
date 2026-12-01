<?php
$_SERVER['HTTP_HOST'] = 'localhost';
require_once 'db.php';

$stmt = $pdo->query("SELECT id, ref_no, client_name, proposal_date FROM proposals ORDER BY id DESC LIMIT 5");
$rows = $stmt->fetchAll();
print_r($rows);
