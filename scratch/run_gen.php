<?php
// Runner to execute generate.php with mock proposal data in CLI mode
$_SERVER['HTTP_HOST'] = 'localhost';
$_POST['ref_no'] = 'MRS/2025-26/104';
$_POST['proposal_date'] = '15/11/2025';
$_POST['consumer_no'] = '266010123456';
$_POST['client_name'] = 'SHRI RAMESH DATTATRAY PATIL';
$_POST['proprietor'] = '';
$_POST['address_1'] = 'GAT NO. 452, NEAR GRAM PANCHAYAT';
$_POST['address_2'] = 'AT POST PALUS';
$_POST['taluka_dist'] = 'TAL - PALUS, DIST - SANGLI';

$_POST['capacities'] = [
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

$_POST['materials'] = [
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

$_POST['scope_mr_solar'] = [
    "Supply of all equipment as per technical proposal",
    "Complete design, engineering, assembly, testing & commissioning",
    "Fabrication and erection of Module Mounting Structure",
    "Interconnection of Solar Inverter output to ACDB & LT Panel",
    "Earthing system installation for DC, AC & Lightning Arrester",
    "Assistance in MSEDCL Net Metering approval & documentation"
];

$_POST['scope_client'] = [
    "Provision of shadow-free rooftop space",
    "Single-phase / Three-phase power connection at installation site",
    "Water supply connection for module cleaning",
    "Safe storage space for materials during installation",
    "Payment as per agreed commercial terms"
];

$_POST['payment_terms'] = "20% Advance along with Purchase Order / Confirmation\n70% Against delivery of material at site\n10% After successful installation & commissioning / Net Metering application";
$_POST['warranty_terms'] = "25 Years performance warranty on Solar PV Modules (80% power output)\n5 Years manufacturer warranty on Grid Tie Inverter\n5 Years comprehensive free maintenance service by M R Solar";
$_POST['delivery_period'] = "2 to 3 weeks from the date of advance payment & site clearance.";
$_POST['commissioning_terms'] = "Within 7 working days from MSEDCL approval and net meter installation.";
$_POST['validity_terms'] = "This offer is valid for 15 days from the date of issuance.";
$_POST['general_terms'] = "Statutory taxes / MSEDCL net metering fees extra if applicable\nCivil work modification if required will be charged extra\nForce Majeure clause applicable for unforeseen delays";

$_SERVER['REQUEST_METHOD'] = 'POST';

require __DIR__ . '/../generate.php';
