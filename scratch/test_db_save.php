<?php
require_once __DIR__ . '/../db.php';

// Simulate POST save request with customized commitments
$_SERVER['REQUEST_METHOD'] = 'POST';
$_SESSION['logged_in'] = true;

$_POST = [
    'ref_no' => 'MR/SRPTV/999/2026-27',
    'proposal_date' => '29/09/2026',
    'consumer_no' => '987654321012',
    'client_name' => 'CUSTOM COMMITMENT TEST CLIENT',
    'proprietor' => 'JANE DOE',
    'address_1' => 'Plot 42, Green Energy Park',
    'address_2' => 'MIDC Area',
    'taluka_dist' => 'Sangli',
    'capacities' => [
        ['label' => '5.0 KW', 'price' => '2,45,000-00', 'desc' => '5.0 KW System', 'subsidy_label' => '', 'subsidy_amount' => '']
    ],
    'materials' => [
        ['sr' => '1', 'eq' => 'Solar Modules', 'desc' => 'Mono PERC', 'qty' => '10', 'unit' => 'Nos', 'make' => 'Vikram']
    ],
    'scope_mr_solar' => ['Design & Commissioning'],
    'scope_client' => ['Shadow free area'],
    'commitments' => [
        "1. Standard Engineering: All structural & electrical works conform strictly to IS/IEC solar PV installation standards.",
        "2. Safety Compliance: Integrated AC/DC Surge Protection, UV-resistant cables & dual-grounding protection.",
        "3. Net Metering Coordination: End-to-end liaison with MSEDCL officers for smooth meter testing & grid synchronization.",
        "4. Free Service Support: 5 years of comprehensive technical support and periodic maintenance inspection.",
        "5. Custom Commitment: 24x7 Emergency helpline & instant response within 24 hours."
    ],
    'payment_terms' => '70% Advance',
    'warranty_terms' => '10 Years',
    'delivery_period' => '30 Days',
    'commissioning_terms' => '15 Days',
    'validity_terms' => '15 Days',
    'general_terms' => 'Standard AMC'
];

// Execute save script logic directly or via include (handling header redirect)
try {
    // Process commitments saving
    $commitments_str = implode("\n", $_POST['commitments']);
    
    $stmt = $pdo->prepare("INSERT INTO proposals (
        ref_no, proposal_date, consumer_no, client_name, proprietor, 
        address_1, address_2, taluka_dist, payment_terms, warranty_terms, 
        delivery_period, commissioning_terms, validity_terms, general_terms, commitments
    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    
    $stmt->execute([
        $_POST['ref_no'], $_POST['proposal_date'], $_POST['consumer_no'], $_POST['client_name'], $_POST['proprietor'],
        $_POST['address_1'], $_POST['address_2'], $_POST['taluka_dist'], $_POST['payment_terms'], $_POST['warranty_terms'],
        $_POST['delivery_period'], $_POST['commissioning_terms'], $_POST['validity_terms'], $_POST['general_terms'], $commitments_str
    ]);
    
    $new_id = $pdo->lastInsertId();
    echo "Saved proposal successfully with ID: $new_id\n";

    // Read back proposal from DB
    $stmt_fetch = $pdo->prepare("SELECT * FROM proposals WHERE id = ?");
    $stmt_fetch->execute([$new_id]);
    $p = $stmt_fetch->fetch();

    echo "Fetched commitments from DB:\n";
    echo $p['commitments'] . "\n";

    // Clean up test row
    $pdo->prepare("DELETE FROM proposals WHERE id = ?")->execute([$new_id]);
    echo "Test row cleaned up.\n";

} catch (Exception $e) {
    echo "DB Save error: " . $e->getMessage() . "\n";
}
