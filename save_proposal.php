<?php
// Enable error reporting for debugging
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once 'db.php';

if (empty($_SESSION['logged_in'])) {
    header('Location: login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: dashboard.php');
    exit;
}

// Retrieve form values
$id = !empty($_POST['id']) ? (int)$_POST['id'] : null;
$ref_no = $_POST['ref_no'] ?? '';
$proposal_date = $_POST['proposal_date'] ?? '';
$consumer_no = $_POST['consumer_no'] ?? '';
$client_name = $_POST['client_name'] ?? '';
$proprietor = $_POST['proprietor'] ?? null;
$address_1 = $_POST['address_1'] ?? '';
$address_2 = $_POST['address_2'] ?? '';
$taluka_dist = $_POST['taluka_dist'] ?? '';

$capacities = $_POST['capacities'] ?? [];
$materials = $_POST['materials'] ?? [];
$scope_mr_solar = $_POST['scope_mr_solar'] ?? [];
$scope_client = $_POST['scope_client'] ?? [];

$payment_terms = $_POST['payment_terms'] ?? '';
$warranty_terms = $_POST['warranty_terms'] ?? '';
$delivery_period = $_POST['delivery_period'] ?? '';
$commissioning_terms = $_POST['commissioning_terms'] ?? '';
$validity_terms = $_POST['validity_terms'] ?? '';
$general_terms = $_POST['general_terms'] ?? '';

$raw_commitments = $_POST['commitments'] ?? [];
if (is_array($raw_commitments)) {
    $commitments = implode("\n", array_filter(array_map('trim', $raw_commitments)));
} else {
    $commitments = trim($raw_commitments);
}

$raw_tech_features = $_POST['tech_features'] ?? [];
$tech_features_list = [];
if (is_array($raw_tech_features)) {
    foreach ($raw_tech_features as $tf) {
        if (is_array($tf) && (!empty(trim($tf['title'] ?? '')) || !empty(trim($tf['desc'] ?? '')))) {
            $tech_features_list[] = [
                'title' => trim($tf['title'] ?? ''),
                'desc'  => trim($tf['desc'] ?? '')
            ];
        }
    }
}
$tech_features_json = !empty($tech_features_list) ? json_encode($tech_features_list, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) : null;

try {
    // Ensure commitments and tech_features columns exist
    try {
        $pdo->exec("ALTER TABLE proposals ADD COLUMN commitments TEXT DEFAULT NULL AFTER general_terms");
    } catch (Exception $e_col) {}
    try {
        $pdo->exec("ALTER TABLE proposals ADD COLUMN tech_features TEXT DEFAULT NULL AFTER commitments");
    } catch (Exception $e_col2) {}

    $pdo->beginTransaction();

    if ($id) {
        // Update existing proposal
        $stmt = $pdo->prepare("UPDATE proposals SET 
            ref_no = ?, 
            proposal_date = ?, 
            consumer_no = ?, 
            client_name = ?, 
            proprietor = ?, 
            address_1 = ?, 
            address_2 = ?, 
            taluka_dist = ?, 
            payment_terms = ?, 
            warranty_terms = ?, 
            delivery_period = ?, 
            commissioning_terms = ?, 
            validity_terms = ?, 
            general_terms = ?, 
            commitments = ?, 
            tech_features = ? 
            WHERE id = ?");
        
        $stmt->execute([
            $ref_no, $proposal_date, $consumer_no, $client_name, $proprietor,
            $address_1, $address_2, $taluka_dist, $payment_terms, $warranty_terms,
            $delivery_period, $commissioning_terms, $validity_terms, $general_terms,
            $commitments, $tech_features_json,
            $id
        ]);

        // Delete old capacities, materials, and scopes
        $pdo->prepare("DELETE FROM proposal_capacities WHERE proposal_id = ?")->execute([$id]);
        $pdo->prepare("DELETE FROM proposal_materials WHERE proposal_id = ?")->execute([$id]);
        $pdo->prepare("DELETE FROM proposal_scopes WHERE proposal_id = ?")->execute([$id]);
        
        $proposal_id = $id;
    } else {
        // Insert new proposal
        $stmt = $pdo->prepare("INSERT INTO proposals (
            ref_no, proposal_date, consumer_no, client_name, proprietor, 
            address_1, address_2, taluka_dist, payment_terms, warranty_terms, 
            delivery_period, commissioning_terms, validity_terms, general_terms, commitments, tech_features
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        
        $stmt->execute([
            $ref_no, $proposal_date, $consumer_no, $client_name, $proprietor,
            $address_1, $address_2, $taluka_dist, $payment_terms, $warranty_terms,
            $delivery_period, $commissioning_terms, $validity_terms, $general_terms, $commitments, $tech_features_json
        ]);
        
        $proposal_id = (int)$pdo->lastInsertId();
    }

    // Insert capacities
    if (!empty($capacities)) {
        $stmt = $pdo->prepare("INSERT INTO proposal_capacities (proposal_id, label, price, description, subsidy_label, subsidy_amount) VALUES (?, ?, ?, ?, ?, ?)");
        foreach ($capacities as $cap) {
            if (!empty($cap['label'])) {
                $subsidy_label = isset($cap['subsidy_label']) && trim($cap['subsidy_label']) !== '' ? trim($cap['subsidy_label']) : null;
                $subsidy_amount = isset($cap['subsidy_amount']) && trim($cap['subsidy_amount']) !== '' ? trim($cap['subsidy_amount']) : null;
                $stmt->execute([$proposal_id, $cap['label'], $cap['price'], $cap['desc'], $subsidy_label, $subsidy_amount]);
            }
        }
    }

    // Insert materials
    if (!empty($materials)) {
        $stmt = $pdo->prepare("INSERT INTO proposal_materials (proposal_id, sr_no, equipment, description, qty, unit, make) VALUES (?, ?, ?, ?, ?, ?, ?)");
        foreach ($materials as $mat) {
            if (!empty($mat['eq'])) {
                $stmt->execute([$proposal_id, $mat['sr'], $mat['eq'], $mat['desc'], $mat['qty'], $mat['unit'], $mat['make']]);
            }
        }
    }

    // Insert MR Solar scope items
    if (!empty($scope_mr_solar)) {
        $stmt = $pdo->prepare("INSERT INTO proposal_scopes (proposal_id, scope_type, description) VALUES (?, 'mr_solar', ?)");
        foreach ($scope_mr_solar as $item) {
            if (!empty(trim($item))) {
                $stmt->execute([$proposal_id, trim($item)]);
            }
        }
    }

    // Insert Client scope items
    if (!empty($scope_client)) {
        $stmt = $pdo->prepare("INSERT INTO proposal_scopes (proposal_id, scope_type, description) VALUES (?, 'client', ?)");
        foreach ($scope_client as $item) {
            if (!empty(trim($item))) {
                $stmt->execute([$proposal_id, trim($item)]);
            }
        }
    }

    $pdo->commit();

    // Redirect to generate PDF
    header("Location: generate.php?id=" . $proposal_id);
    exit;

} catch (Exception $e) {
    $pdo->rollBack();
    echo "Error saving proposal: " . $e->getMessage();
    exit;
}
