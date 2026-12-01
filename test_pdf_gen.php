<?php
// Mock data script to test PDF layout
require_once 'fpdf.php';

// Include the MrSolarPDF class definition from generate.php (or dummy runner)
// Let's create a test harness that mimics generate.php logic
$ref_no = "MRS/2025-26/104";
$proposal_date = "15/11/2025";
$consumer_no = "266010123456";
$client_name = "SHRI RAMESH DATTATRAY PATIL";
$proprietor = "";
$address_1 = "GAT NO. 452, NEAR GRAM PANCHAYAT";
$address_2 = "AT POST PALUS";
$taluka_dist = "TAL - PALUS, DIST - SANGLI";

$capacities = [
    [
        'label' => '3.0 KW',
        'price' => 'Rs. 1,65,000/-',
        'desc' => 'Supply, Installation & Commissioning of 3.0 KW Grid Tie Solar PV System',
        'subsidy_label' => 'PM Surya Ghar Muft Bijli Subsidy:',
        'subsidy_amount' => 'Rs. 78,000/-'
    ],
    [
        'label' => '5.0 KW',
        'price' => 'Rs. 2,45,000/-',
        'desc' => 'Supply, Installation & Commissioning of 5.0 KW Grid Tie Solar PV System',
        'subsidy_label' => 'PM Surya Ghar Muft Bijli Subsidy:',
        'subsidy_amount' => 'Rs. 78,000/-'
    ]
];

$materials = [
    ['sr' => 1, 'eq' => 'Solar PV Modules', 'desc' => '540Wp / 550Wp Mono PERC Half Cut Modules (DCR)', 'qty' => '6', 'unit' => 'Nos', 'make' => 'Waaree / Adani'],
    ['sr' => 2, 'eq' => 'Grid Tie Inverter', 'desc' => '3.0 kW / 5.0 kW On-Grid String Inverter with Wi-Fi Monitoring', 'qty' => '1', 'unit' => 'No', 'make' => 'Growatt / Solis'],
    ['sr' => 3, 'eq' => 'Module Mounting Structure', 'desc' => 'Hot Dip Galvanized Iron Structure for withstand up to 150 km/hr wind speed', 'qty' => '1', 'unit' => 'Set', 'make' => 'Standard GI'],
    ['sr' => 4, 'eq' => 'AC Distribution Box (ACDB)', 'desc' => 'With MCB, SPD (Surge Protection Device) & Enclosure IP65', 'qty' => '1', 'unit' => 'No', 'make' => 'Schneider / L&T'],
    ['sr' => 5, 'eq' => 'DC Distribution Box (DCDB)', 'desc' => 'With DC Fuse, SPD & Enclosure IP65', 'qty' => '1', 'unit' => 'No', 'make' => 'Mersen / Elmex'],
    ['sr' => 6, 'eq' => 'Solar DC Cable', 'desc' => '4 sq.mm UV Resistant Copper DC Cable', 'qty' => '50', 'unit' => 'Mtr', 'make' => 'Polycab / Kei'],
    ['sr' => 7, 'eq' => 'AC Cable', 'desc' => 'Armoured XLPE Aluminium / Copper Cable', 'qty' => '30', 'unit' => 'Mtr', 'make' => 'Polycab / Havells'],
    ['sr' => 8, 'eq' => 'Earthing System', 'desc' => 'Chemical Gel Earthing with GI Electrode (3 Earthing pits)', 'qty' => '3', 'unit' => 'Sets', 'make' => 'Standard'],
    ['sr' => 9, 'eq' => 'Lightning Arrester', 'desc' => 'Conventional / ESE Type Lightning Arrester with Mast', 'qty' => '1', 'unit' => 'Set', 'make' => 'Standard']
];

$scope_mr_solar = [
    "Supply of all equipment as per technical proposal",
    "Complete design, engineering, assembly, testing & commissioning",
    "Fabrication and erection of Module Mounting Structure",
    "Interconnection of Solar Inverter output to ACDB & LT Panel",
    "Earthing system installation for DC, AC & Lightning Arrester",
    "Assistance in MSEDCL Net Metering approval & documentation"
];

$scope_client = [
    "Provision of shadow-free rooftop space",
    "Single-phase / Three-phase power connection at installation site",
    "Water supply connection for module cleaning",
    "Safe storage space for materials during installation",
    "Payment as per agreed commercial terms"
];

$payment_terms = [
    "20% Advance along with Purchase Order / Confirmation",
    "70% Against delivery of material at site",
    "10% After successful installation & commissioning / Net Metering application"
];

$warranty_terms = [
    "25 Years performance warranty on Solar PV Modules (80% power output)",
    "5 Years manufacturer warranty on Grid Tie Inverter",
    "5 Years comprehensive free maintenance service by M R Solar"
];

$delivery_period = "2 to 3 weeks from the date of advance payment & site clearance.";
$commissioning_terms = "Within 7 working days from MSEDCL approval and net meter installation.";
$validity_terms = "This offer is valid for 15 days from the date of issuance.";

$general_terms = [
    "Statutory taxes / MSEDCL net metering fees extra if applicable",
    "Civil work modification if required will be charged extra",
    "Force Majeure clause applicable for unforeseen delays"
];

echo "Test runner configured successfully.\n";
