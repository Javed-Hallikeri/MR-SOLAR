<?php
// Script to test generating PDF and saving proposal with editable commitments
require_once __DIR__ . '/../db.php';

$_POST = [
    'ref_no' => 'MRS/TEST/2026',
    'proposal_date' => '29/09/2026',
    'consumer_no' => '123456789',
    'client_name' => 'TEST CLIENT COMMITMENT',
    'proprietor' => 'MR. TEST',
    'address_1' => 'Test Address line 1',
    'address_2' => 'Test Address line 2',
    'taluka_dist' => 'Sangli',
    'capacities' => [
        ['label' => '3.0 KW', 'price' => '1,65,000-00', 'desc' => '3.0 KW Solar system']
    ],
    'materials' => [],
    'scope_mr_solar' => ['Scope item 1'],
    'scope_client' => ['Client item 1'],
    'commitments' => [
        "1. Standard Engineering: All structural & electrical works conform strictly to IS/IEC solar PV installation standards.",
        "2. Safety Compliance: Integrated AC/DC Surge Protection, UV-resistant cables & dual-grounding protection.",
        "3. Net Metering Coordination: End-to-end liaison with MSEDCL officers for smooth meter testing & grid synchronization.",
        "4. Free Service Support: 5 years of comprehensive technical support and periodic maintenance inspection."
    ],
    'payment_terms' => 'Advance 70%',
    'warranty_terms' => '10 years',
    'delivery_period' => '30 days',
    'commissioning_terms' => '15 days',
    'validity_terms' => '15 days',
    'general_terms' => 'AMC included'
];

// Test generate.php buffer without throwing errors
ob_start();
include __DIR__ . '/../generate.php';
$pdf_output = ob_get_clean();

echo "PDF Generation Test Completed. Output length: " . strlen($pdf_output) . " bytes.\n";

// Test generate_docx.php buffer
ob_start();
include __DIR__ . '/../generate_docx.php';
$docx_output = ob_get_clean();

echo "DOCX Generation Test Completed. Output length: " . strlen($docx_output) . " bytes.\n";
