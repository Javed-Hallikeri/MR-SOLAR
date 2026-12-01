<?php
require_once __DIR__ . '/../db.php';

$_POST = [
    'ref_no' => 'MRS/TEST/OVERFLOW',
    'proposal_date' => '29/09/2026',
    'consumer_no' => '998877665544',
    'client_name' => 'MULTI LINE TEST CLIENT',
    'proprietor' => 'MR. TEST',
    'address_1' => 'Plot 100, Industrial Estate',
    'address_2' => 'Palus Road',
    'taluka_dist' => 'Sangli',
    'capacities' => [
        ['label' => '10.0 KW', 'price' => '4,50,000-00', 'desc' => '10.0 KW System']
    ],
    'materials' => [
        ['sr' => '1', 'eq' => 'Solar PV Modules (High Efficiency Mono PERC DCR)', 'desc' => '545 / 595 WP TOP CON BIFICIAL PV MODULE', 'qty' => '18', 'unit' => 'Nos', 'make' => 'RENEW SYS / VIKRAM / ADANI SOLAR'],
        ['sr' => '2', 'eq' => 'Net Meter and Gen Meter Box Assembly', 'desc' => 'Three phase Net Meter as per MSEDCL Standards & Approvals', 'qty' => '1', 'unit' => 'Set', 'make' => 'HAVELLS / POLYCAB / SECURE METERS']
    ],
    'scope_mr_solar' => ['Turnkey installation'],
    'scope_client' => ['Rooftop access'],
    'commitments' => [
        "1. Standard Engineering: All structural & electrical works conform strictly to IS/IEC solar PV installation standards."
    ],
    'tech_features' => [
        ['title' => 'Solar PV Modules', 'desc' => 'High-efficiency Mono PERC Half-Cut DCR Modules.']
    ],
    'payment_terms' => '70% Advance',
    'warranty_terms' => '10 Years',
    'delivery_period' => '30 Days',
    'commissioning_terms' => '15 Days',
    'validity_terms' => '15 Days',
    'general_terms' => 'Standard AMC'
];

include __DIR__ . '/../generate.php';

// Decompress PDF streams
$pdf_content = file_get_contents(__DIR__ . '/test_proposal.pdf');
preg_match_all('/stream\r?\n(.*?)\r?\nendstream/s', $pdf_content, $matches);

$all_decompressed = '';
foreach ($matches[1] as $stream) {
    $decompressed = @gzuncompress($stream);
    if ($decompressed !== false) {
        $all_decompressed .= $decompressed . "\n";
    }
}

if (strpos($all_decompressed, 'Net Meter and Gen Meter') !== false) {
    echo "SUCCESS: Found 'Net Meter and Gen Meter' in decompressed PDF stream!\n";
}
if (strpos($all_decompressed, 'HAVELLS / POLYCAB / SECURE METERS') !== false) {
    echo "SUCCESS: Found 'HAVELLS / POLYCAB / SECURE METERS' in decompressed PDF stream!\n";
}
