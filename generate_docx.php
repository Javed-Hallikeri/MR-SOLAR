<?php
// Enable error reporting for debugging during development
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

$db_connected = false;
$pdo = null;
try {
    require_once 'db.php';
    $db_connected = true;
} catch (Exception $e) {
    $db_connected = false;
}

// Check if proposal ID is provided via GET or POST
$proposal_id = isset($_GET['id']) ? (int)$_GET['id'] : (isset($_POST['id']) ? (int)$_POST['id'] : null);

if ($proposal_id && $db_connected) {
    // Fetch main proposal record
    $stmt = $pdo->prepare("SELECT * FROM proposals WHERE id = ?");
    $stmt->execute([$proposal_id]);
    $proposal = $stmt->fetch();

    if (!$proposal) {
        die("Proposal not found.");
    }

    $ref_no = $proposal['ref_no'];
    $proposal_date = $proposal['proposal_date'];
    $consumer_no = $proposal['consumer_no'];
    $client_name = $proposal['client_name'];
    $proprietor = $proposal['proprietor'];
    $address_1 = $proposal['address_1'];
    $address_2 = $proposal['address_2'];
    $taluka_dist = $proposal['taluka_dist'];

    // Fetch capacities
    $stmt = $pdo->prepare("SELECT * FROM proposal_capacities WHERE proposal_id = ?");
    $stmt->execute([$proposal_id]);
    $capacities = $stmt->fetchAll();

    // Fetch materials
    $stmt = $pdo->prepare("SELECT * FROM proposal_materials WHERE proposal_id = ? ORDER BY id ASC");
    $stmt->execute([$proposal_id]);
    $materials_raw = $stmt->fetchAll();
    $materials = [];
    foreach ($materials_raw as $m) {
        $materials[] = [
            'sr' => $m['sr_no'],
            'eq' => $m['equipment'],
            'desc' => $m['description'],
            'qty' => $m['qty'],
            'unit' => $m['unit'],
            'make' => $m['make'],
            'included' => true
        ];
    }

    // Fetch scope items
    $stmt = $pdo->prepare("SELECT * FROM proposal_scopes WHERE proposal_id = ? AND scope_type = 'mr_solar'");
    $stmt->execute([$proposal_id]);
    $scope_mr_solar = array_column($stmt->fetchAll(), 'description');

    $stmt = $pdo->prepare("SELECT * FROM proposal_scopes WHERE proposal_id = ? AND scope_type = 'client'");
    $stmt->execute([$proposal_id]);
    $scope_client = array_column($stmt->fetchAll(), 'description');

    // Terms
    $payment_terms = array_filter(explode("\n", str_replace("\r", "", $proposal['payment_terms'])));
    $warranty_terms = array_filter(explode("\n", str_replace("\r", "", $proposal['warranty_terms'])));
    $delivery_period = $proposal['delivery_period'];
    $commissioning_terms = $proposal['commissioning_terms'];
    $validity_terms = $proposal['validity_terms'];
    $general_terms = array_filter(explode("\n", str_replace("\r", "", $proposal['general_terms'])));
    
    $default_commitments = [
        "1. Standard Engineering: All structural & electrical works conform strictly to IS/IEC solar PV installation standards.",
        "2. Safety Compliance: Integrated AC/DC Surge Protection, UV-resistant cables & dual-grounding protection.",
        "3. Net Metering Coordination: End-to-end liaison with MSEDCL officers for smooth meter testing & grid synchronization.",
        "4. Free Service Support: 5 years of comprehensive technical support and periodic maintenance inspection."
    ];
    $default_tech_features = [
        ['title' => 'Solar PV Modules', 'desc' => 'High-efficiency Mono PERC Half-Cut DCR Modules with positive power tolerance, PID resistant cells, and IP68 weatherproof junction box.'],
        ['title' => 'Grid Tie Inverter', 'desc' => 'Advanced string inverter with >98.5% efficiency, real-time Wi-Fi remote performance monitoring, MPPT tracking & built-in safety disconnect.'],
        ['title' => 'Mounting Structure', 'desc' => 'Heavy-duty Hot-Dip Galvanized Iron (GI) structure engineered to withstand wind speeds up to 150 km/hr with stainless steel hardware.'],
        ['title' => 'Safety & Protection', 'desc' => 'Dedicated ACDB & DCDB boxes with Type-II Surge Protection Devices (SPD), MCBs, fuses, and chemical gel grounding pits for zero leakage.']
    ];

    if (!empty($proposal['commitments'])) {
        $commitments = array_filter(explode("\n", str_replace("\r", "", $proposal['commitments'])));
    } else {
        $commitments = $default_commitments;
    }

    if (!empty($proposal['tech_features'])) {
        $decoded_tf = json_decode($proposal['tech_features'], true);
        $tech_features = is_array($decoded_tf) && !empty($decoded_tf) ? $decoded_tf : $default_tech_features;
    } else {
        $tech_features = $default_tech_features;
    }
} else {
    // Retrieve form values from POST or fallback defaults
    $ref_no = $_POST['ref_no'] ?? 'MRS/2026-27/101';
    $proposal_date = $_POST['proposal_date'] ?? date('d/m/Y');
    $consumer_no = $_POST['consumer_no'] ?? '';
    $client_name = $_POST['client_name'] ?? 'VALUED CLIENT';
    $proprietor = $_POST['proprietor'] ?? '';
    $address_1 = $_POST['address_1'] ?? '';
    $address_2 = $_POST['address_2'] ?? '';
    $taluka_dist = $_POST['taluka_dist'] ?? '';

    $capacities = $_POST['capacities'] ?? [
        ['label' => '3.0 KW', 'price' => '1,65,000/-', 'desc' => 'Supply, Installation & Commissioning of 3.0 KW Grid Tie Solar PV System', 'subsidy_label' => 'PM Surya Ghar Subsidy', 'subsidy_amount' => '78,000/-']
    ];
    $materials = $_POST['materials'] ?? [];
    $scope_mr_solar = $_POST['scope_mr_solar'] ?? ["Supply of all equipment as per BOM", "Installation & Commissioning"];
    $scope_client = $_POST['scope_client'] ?? ["Shadow free rooftop area", "Water and power supply"];

    $payment_terms = array_filter(explode("\n", str_replace("\r", "", $_POST['payment_terms'] ?? '70% Advance along with PO.')));
    $warranty_terms = array_filter(explode("\n", str_replace("\r", "", $_POST['warranty_terms'] ?? '10 years warranty on inverter.')));
    $delivery_period = $_POST['delivery_period'] ?? 'Within 45 days.';
    $commissioning_terms = $_POST['commissioning_terms'] ?? 'Within 30 days after delivery.';
    $validity_terms = $_POST['validity_terms'] ?? '15 Days.';
    $general_terms = array_filter(explode("\n", str_replace("\r", "", $_POST['general_terms'] ?? 'All taxes extra if applicable.')));

    $default_commitments = [
        "1. Standard Engineering: All structural & electrical works conform strictly to IS/IEC solar PV installation standards.",
        "2. Safety Compliance: Integrated AC/DC Surge Protection, UV-resistant cables & dual-grounding protection.",
        "3. Net Metering Coordination: End-to-end liaison with MSEDCL officers for smooth meter testing & grid synchronization.",
        "4. Free Service Support: 5 years of comprehensive technical support and periodic maintenance inspection."
    ];
    $default_tech_features = [
        ['title' => 'Solar PV Modules', 'desc' => 'High-efficiency Mono PERC Half-Cut DCR Modules with positive power tolerance, PID resistant cells, and IP68 weatherproof junction box.'],
        ['title' => 'Grid Tie Inverter', 'desc' => 'Advanced string inverter with >98.5% efficiency, real-time Wi-Fi remote performance monitoring, MPPT tracking & built-in safety disconnect.'],
        ['title' => 'Mounting Structure', 'desc' => 'Heavy-duty Hot-Dip Galvanized Iron (GI) structure engineered to withstand wind speeds up to 150 km/hr with stainless steel hardware.'],
        ['title' => 'Safety & Protection', 'desc' => 'Dedicated ACDB & DCDB boxes with Type-II Surge Protection Devices (SPD), MCBs, fuses, and chemical gel grounding pits for zero leakage.']
    ];

    if (!empty($_POST['commitments'])) {
        if (is_array($_POST['commitments'])) {
            $commitments = array_filter(array_map('trim', $_POST['commitments']));
        } else {
            $commitments = array_filter(explode("\n", str_replace("\r", "", $_POST['commitments'])));
        }
    } else {
        $commitments = $default_commitments;
    }

    if (!empty($_POST['tech_features'])) {
        if (is_array($_POST['tech_features'])) {
            $tech_features = [];
            foreach ($_POST['tech_features'] as $tf) {
                if (is_array($tf) && (!empty($tf['title']) || !empty($tf['desc']))) {
                    $tech_features[] = [
                        'title' => trim($tf['title'] ?? ''),
                        'desc'  => trim($tf['desc'] ?? '')
                    ];
                }
            }
            if (empty($tech_features)) $tech_features = $default_tech_features;
        } else {
            $decoded_tf = json_decode($_POST['tech_features'], true);
            $tech_features = is_array($decoded_tf) && !empty($decoded_tf) ? $decoded_tf : $default_tech_features;
        }
    } else {
        $tech_features = $default_tech_features;
    }
}

// Helper to format date
function formatCoverDateDoc($dateStr) {
    $date = DateTime::createFromFormat('d/m/Y', $dateStr);
    if ($date) return $date->format('jS F Y');
    $date = DateTime::createFromFormat('Y-m-d', $dateStr);
    if ($date) return $date->format('jS F Y');
    return $dateStr;
}
$cover_date = formatCoverDateDoc($proposal_date);

// Capacity labels string
$capacity_labels = [];
foreach ($capacities as $cap) {
    if (!empty($cap['label'])) {
        $capacity_labels[] = $cap['label'];
    }
}
$capacity_string = implode(" & ", $capacity_labels);

// Encode stamp image to base64 if present
$stamp_src = '';
if (file_exists('assets/stamp.png')) {
    $stamp_data = base64_encode(file_get_contents('assets/stamp.png'));
    $stamp_src = 'data:image/png;base64,' . $stamp_data;
} elseif (file_exists('stamp.png')) {
    $stamp_data = base64_encode(file_get_contents('stamp.png'));
    $stamp_src = 'data:image/png;base64,' . $stamp_data;
}

// Encode logo image to base64 if present
$logo_src = '';
if (file_exists('assets/logo.jpg')) {
    $logo_data = base64_encode(file_get_contents('assets/logo.jpg'));
    $logo_src = 'data:image/jpeg;base64,' . $logo_data;
}

// Filename for DOCX download
$clean_ref = preg_replace('/[^a-zA-Z0-9_\-]/', '_', $ref_no ?: 'Mr_Solar');
$filename = "Proposal_" . $clean_ref . ".docx";

if (php_sapi_name() !== 'cli') {
    header("Content-Type: application/vnd.ms-word");
    header("Content-Disposition: attachment; filename=\"" . $filename . "\"");
    header("Cache-Control: max-age=0");
}
?>
<html xmlns:o='urn:schemas-microsoft-microsoft-com:office:office' 
      xmlns:w='urn:schemas-microsoft-microsoft-com:office:word' 
      xmlns='http://www.w3.org/TR/REC-html40'>
<head>
<meta charset="utf-8">
<title>M R SOLAR Proposal - <?php echo htmlspecialchars($ref_no); ?></title>
<!--[if gte mso 9]>
<xml>
 <w:WordDocument>
  <w:View>Print</w:View>
  <w:Zoom>100</w:Zoom>
  <w:DoNotOptimizeForCustomXSL/>
 </w:WordDocument>
</xml>
<![endif]-->
<style>
@page {
    size: 21cm 29.7cm;
    margin: 2cm 2cm 2cm 2cm;
    mso-page-orientation: portrait;
}
body {
    font-family: 'Calibri', 'Times New Roman', serif;
    font-size: 11pt;
    color: #141414;
    line-height: 1.4;
}
h1, h2, h3 {
    color: #226b27;
    font-family: 'Calibri', 'Times New Roman', serif;
    margin-top: 12pt;
    margin-bottom: 6pt;
}
.brand-title {
    color: #226b27;
    font-size: 24pt;
    font-weight: bold;
    text-align: center;
    letter-spacing: 2px;
}
.brand-tagline {
    color: #646464;
    font-size: 9pt;
    font-weight: bold;
    text-align: center;
}
.section-banner {
    background-color: #226b27;
    color: #ffffff;
    font-weight: bold;
    font-size: 12pt;
    padding: 6pt 10pt;
    margin-top: 18pt;
    margin-bottom: 12pt;
    text-align: center;
}
.subsection-title {
    color: #226b27;
    font-size: 11pt;
    font-weight: bold;
    margin-top: 10pt;
    margin-bottom: 6pt;
}
table {
    border-collapse: collapse;
    width: 100%;
    margin-bottom: 12pt;
}
th {
    background-color: #226b27;
    color: #ffffff;
    padding: 6pt 8pt;
    border: 1pt solid #164b1a;
    font-size: 10pt;
    text-align: left;
}
td {
    padding: 5pt 8pt;
    border: 1pt solid #cccccc;
    font-size: 10pt;
    vertical-align: top;
}
.box-panel {
    border: 1.5pt solid #226b27;
    background-color: #f5faf5;
    padding: 10pt 14pt;
    margin-bottom: 14pt;
}
.page-break {
    page-break-before: always;
}
.footer-text {
    font-size: 8.5pt;
    color: #646464;
    text-align: center;
    border-top: 1pt solid #226b27;
    padding-top: 6pt;
    margin-top: 20pt;
}
.stamp-img {
    max-width: 110px;
    height: auto;
}
</style>
</head>
<body>

<!-- PAGE 1: COVER PAGE -->
<div style="text-align: center; margin-bottom: 15pt;">
    <?php if ($logo_src): ?>
        <img src="<?php echo $logo_src; ?>" style="max-height: 60px; margin-bottom: 6pt;"><br>
    <?php endif; ?>
    <div class="brand-title">M R SOLAR</div>
    <div class="brand-tagline">SOLAR ENERGY - A STEP TOWARDS YOUR BETTERMENT</div>
</div>

<hr style="border: 0; border-top: 2pt solid #226b27; margin-bottom: 20pt;">

<div style="text-align: center; margin-top: 30pt; margin-bottom: 30pt;">
    <h2 style="font-size: 18pt; margin-bottom: 8pt;">COMMERCIAL CUM TECHNICAL PROPOSAL</h2>
    <p style="font-size: 12pt; font-weight: bold; color: #226b27;">
        FOR SUPPLY, INSTALLATION & COMMISSIONING OF ON-GRID ROOFTOP SOLAR PV SYSTEM
    </p>
    <?php if ($capacity_string): ?>
        <p style="font-size: 14pt; font-weight: bold; color: #141414; margin-top: 10pt;">
            SYSTEM CAPACITY: <?php echo htmlspecialchars($capacity_string); ?>
        </p>
    <?php endif; ?>
</div>

<br><br>

<div class="box-panel">
    <h3 style="margin-top: 0; font-size: 12pt;">PREPARED FOR:</h3>
    <table style="border: none; margin-bottom: 0;">
        <tr style="border: none;">
            <td style="border: none; padding: 3pt 0; font-weight: bold; width: 130pt;">CLIENT NAME:</td>
            <td style="border: none; padding: 3pt 0;"><?php echo htmlspecialchars($client_name); ?></td>
        </tr>
        <?php if (!empty($proprietor)): ?>
        <tr style="border: none;">
            <td style="border: none; padding: 3pt 0; font-weight: bold;">PROPRIETOR:</td>
            <td style="border: none; padding: 3pt 0;"><?php echo htmlspecialchars($proprietor); ?></td>
        </tr>
        <?php endif; ?>
        <?php if (!empty($address_1) || !empty($address_2)): ?>
        <tr style="border: none;">
            <td style="border: none; padding: 3pt 0; font-weight: bold;">ADDRESS:</td>
            <td style="border: none; padding: 3pt 0;">
                <?php echo htmlspecialchars($address_1); ?><?php echo !empty($address_2) ? ', ' . htmlspecialchars($address_2) : ''; ?>
            </td>
        </tr>
        <?php endif; ?>
        <?php if (!empty($taluka_dist)): ?>
        <tr style="border: none;">
            <td style="border: none; padding: 3pt 0; font-weight: bold;">TALUKA & DIST:</td>
            <td style="border: none; padding: 3pt 0;"><?php echo htmlspecialchars($taluka_dist); ?></td>
        </tr>
        <?php endif; ?>
        <?php if (!empty($consumer_no)): ?>
        <tr style="border: none;">
            <td style="border: none; padding: 3pt 0; font-weight: bold;">CONSUMER NO:</td>
            <td style="border: none; padding: 3pt 0;"><?php echo htmlspecialchars($consumer_no); ?></td>
        </tr>
        <?php endif; ?>
    </table>
</div>

<div class="box-panel" style="margin-top: 20pt;">
    <table style="border: none; margin-bottom: 0;">
        <tr style="border: none;">
            <td style="border: none; padding: 3pt 0; font-weight: bold; color: #226b27;">REF NO: <?php echo htmlspecialchars($ref_no); ?></td>
            <td style="border: none; padding: 3pt 0; font-weight: bold; text-align: right; color: #226b27;">DATE: <?php echo htmlspecialchars($cover_date); ?></td>
        </tr>
        <tr style="border: none;">
            <td style="border: none; padding: 3pt 0; color: #505050;">ISSUED BY: M R SOLAR, SANGLI</td>
            <td style="border: none; padding: 3pt 0; text-align: right; color: #505050;">CONTACT: 94226 16067 / 94226 16067</td>
        </tr>
    </table>
</div>

<div class="page-break"></div>

<!-- PAGE 2: COVER LETTER & OVERVIEW -->
<div class="section-banner">COVER LETTER & PROPOSAL OVERVIEW</div>

<p>To,</p>
<p><strong><?php echo htmlspecialchars($client_name); ?></strong><br>
<?php if ($address_1) echo htmlspecialchars($address_1) . '<br>'; ?>
<?php if ($address_2) echo htmlspecialchars($address_2) . '<br>'; ?>
<?php if ($taluka_dist) echo htmlspecialchars($taluka_dist) . '<br>'; ?>
</p>

<p><strong>Sub: Commercial & Technical Proposal for Grid Tie Rooftop Solar PV System.</strong></p>

<p>Dear Sir/Madam,</p>
<p>We thank you for giving us the opportunity to submit our proposal for the installation of an On-Grid Rooftop Solar PV Generating System for your premises. M R Solar is dedicated to delivering high-efficiency, reliable, and turnkey solar energy solutions tailored to reduce your electricity bills significantly while promoting clean green energy.</p>

<p>Below is our techno-commercial offer for your kind consideration:</p>

<div class="subsection-title">SYSTEM CAPACITY & COMMERCIAL SUMMARY</div>
<table>
    <thead>
        <tr>
            <th style="width: 15%;">SR NO</th>
            <th style="width: 25%;">CAPACITY</th>
            <th style="width: 40%;">DESCRIPTION</th>
            <th style="width: 20%;">PRICE (INR)</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($capacities as $i => $cap): ?>
        <tr>
            <td style="text-align: center;"><?php echo $i + 1; ?></td>
            <td><strong><?php echo htmlspecialchars($cap['label']); ?></strong></td>
            <td>
                <?php echo htmlspecialchars($cap['desc']); ?>
                <?php if (!empty($cap['subsidy_label']) || !empty($cap['subsidy_amount'])): ?>
                    <br><em style="color: #226b27;"><?php echo htmlspecialchars($cap['subsidy_label'] ?? 'Subsidy'); ?>: <?php echo htmlspecialchars($cap['subsidy_amount'] ?? ''); ?></em>
                <?php endif; ?>
            </td>
            <td><strong>Rs. <?php echo htmlspecialchars($cap['price']); ?></strong></td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<br>
<p>Yours faithfully,</p>
<p style="color: #226b27; font-weight: bold;">For M R SOLAR, SANGLI</p>
<?php if ($stamp_src): ?>
    <img src="<?php echo $stamp_src; ?>" class="stamp-img"><br>
<?php endif; ?>
<p><strong>Authorized Signatory</strong></p>

<div class="page-break"></div>

<!-- PAGE 3: SCOPE OF WORK -->
<div class="section-banner">SCOPE OF WORK & RESPONSIBILITY MATRIX</div>

<div class="subsection-title">A) M R SOLAR - SCOPE OF WORK</div>
<ul>
    <?php foreach ($scope_mr_solar as $item): ?>
        <li style="margin-bottom: 4pt;"><?php echo htmlspecialchars($item); ?></li>
    <?php endforeach; ?>
</ul>

<br>
<div class="subsection-title">B) CLIENT - SCOPE OF WORK</div>
<ul>
    <?php foreach ($scope_client as $item): ?>
        <li style="margin-bottom: 4pt;"><?php echo htmlspecialchars($item); ?></li>
    <?php endforeach; ?>
</ul>

<br>
<div class="box-panel" style="background-color: #f5faf5; border: 1pt solid #226b27; padding: 10pt; margin-top: 10pt;">
    <h3 style="margin-top: 0; margin-bottom: 8pt; font-size: 11pt; color: #226b27;">C) QUALITY ASSURANCE & SYSTEM EXECUTION COMMITMENT</h3>
    <ul style="margin-bottom: 0; padding-left: 15pt; list-style-type: none;">
        <?php foreach ($commitments as $c_item): ?>
            <li style="margin-bottom: 5pt; font-size: 9.5pt; color: #282828;"><?php echo htmlspecialchars($c_item); ?></li>
        <?php endforeach; ?>
    </ul>
</div>

<div class="page-break"></div>

<!-- PAGE 4: TECHNICAL PROPOSAL (MATERIALS) -->
<div class="section-banner">TECHNICAL PROPOSAL - BILL OF MATERIALS</div>

<table>
    <thead>
        <tr>
            <th style="width: 8%;">SR</th>
            <th style="width: 22%;">EQUIPMENT</th>
            <th style="width: 40%;">SPECIFICATIONS</th>
            <th style="width: 8%;">QTY</th>
            <th style="width: 8%;">UNIT</th>
            <th style="width: 14%;">MAKE</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($materials as $mat): ?>
            <?php if (!isset($mat['included']) || $mat['included']): ?>
            <tr>
                <td style="text-align: center;"><?php echo htmlspecialchars($mat['sr']); ?></td>
                <td><strong><?php echo htmlspecialchars($mat['eq']); ?></strong></td>
                <td><?php echo nl2br(htmlspecialchars($mat['desc'])); ?></td>
                <td style="text-align: center;"><?php echo htmlspecialchars($mat['qty']); ?></td>
                <td style="text-align: center;"><?php echo htmlspecialchars($mat['unit']); ?></td>
                <td><?php echo htmlspecialchars($mat['make']); ?></td>
            </tr>
            <?php endif; ?>
        <?php endforeach; ?>
    </tbody>
</table>

<br>
<div class="box-panel" style="background-color: #f8fcf8; border: 1pt solid #d2e1d2; padding: 10pt; margin-top: 10pt;">
    <h3 style="margin-top: 0; margin-bottom: 8pt; font-size: 11pt; color: #226b27;">B) KEY TECHNICAL FEATURES & COMPLIANCE STANDARDS</h3>
    <table style="border: none; margin-bottom: 0;">
        <?php foreach ($tech_features as $tf): ?>
        <tr style="border: none;">
            <td style="border: none; padding: 4pt 0; font-weight: bold; color: #226b27; width: 140pt; vertical-align: top; font-size: 9.5pt;">
                <?php echo htmlspecialchars($tf['title'] ?? ''); ?>:
            </td>
            <td style="border: none; padding: 4pt 0; color: #282828; font-size: 9.5pt; vertical-align: top;">
                <?php echo htmlspecialchars($tf['desc'] ?? ''); ?>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
</div>

<div class="page-break"></div>

<!-- PAGE 5: TERMS & CONDITIONS -->
<div class="section-banner">TERMS & CONDITIONS</div>

<div class="subsection-title">I] PAYMENT TERMS</div>
<ul>
    <?php foreach ($payment_terms as $term): ?>
        <li style="margin-bottom: 3pt;"><?php echo htmlspecialchars($term); ?></li>
    <?php endforeach; ?>
</ul>

<div class="subsection-title">II] WARRANTY TERMS</div>
<ul>
    <?php foreach ($warranty_terms as $term): ?>
        <li style="margin-bottom: 3pt;"><?php echo htmlspecialchars($term); ?></li>
    <?php endforeach; ?>
</ul>

<div class="subsection-title">III] DELIVERY, COMMISSIONING & VALIDITY</div>
<table>
    <tr>
        <td style="width: 30%;"><strong>Delivery Period:</strong></td>
        <td><?php echo htmlspecialchars($delivery_period); ?></td>
    </tr>
    <tr>
        <td><strong>Commissioning:</strong></td>
        <td><?php echo htmlspecialchars($commissioning_terms); ?></td>
    </tr>
    <tr>
        <td><strong>Validity of Offer:</strong></td>
        <td><?php echo htmlspecialchars($validity_terms); ?></td>
    </tr>
</table>

<div class="subsection-title">IV] GENERAL TERMS & CONDITIONS</div>
<ul>
    <?php foreach ($general_terms as $term): ?>
        <li style="margin-bottom: 3pt;"><?php echo htmlspecialchars($term); ?></li>
    <?php endforeach; ?>
</ul>

<br><br>

<!-- SIGNATURE BOX -->
<table style="border: 1.5pt solid #226b27; background-color: #f5faf5;">
    <tr>
        <td style="width: 50%; border: none; padding: 10pt;">
            <strong>CLIENT ACCEPTANCE</strong><br><br>
            Name: ______________________<br><br>
            Signature: ___________________<br><br>
            Date & Seal: _________________
        </td>
        <td style="width: 50%; border: none; padding: 10pt; vertical-align: top;">
            <strong style="color: #226b27;">FOR M R SOLAR, SANGLI</strong><br><br>
            <?php if ($stamp_src): ?>
                <img src="<?php echo $stamp_src; ?>" class="stamp-img"><br>
            <?php endif; ?>
            <strong>Authorized Signatory</strong><br>
            Contact: 94226 16067 | Email: mrsolar1413@gmail.com
        </td>
    </tr>
</table>

<div class="footer-text">
    Plot No. 9, Shri Ekata Colony, Market Yard, Sangli - 416416 | Contact: 94226 16067 | Email: mrsolar1413@gmail.com
</div>

</body>
</html>
