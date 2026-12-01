<?php
// Enable error reporting for debugging during development
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require('fpdf.php');

class MrSolarPDF extends FPDF {
    // Brand Colors
    public $greenColor = [34, 107, 39]; // M R Solar signature green
    public $lightGreen = [245, 250, 245]; // Background accent fill
    public $darkGreen  = [22, 75, 26];   // Border green
    public $blackColor = [20, 20, 20];   // Dark text
    public $grayColor  = [100, 100, 100]; // Secondary text

    // Font family configuration
    public $fontFamily = 'Times';
    
    // Table width and alignment properties
    private $widths;
    private $aligns;

    function __construct($orientation='P', $unit='mm', $size='A4') {
        parent::__construct($orientation, $unit, $size);
    }

    function GetPageBreakTrigger() {
        return $this->PageBreakTrigger;
    }

    function SetFont($family, $style='', $size=0) {
        // Map all standard font requests to the configured fontFamily (Times)
        $family = $this->fontFamily;
        parent::SetFont($family, $style, $size);
    }


    // Header function
    function Header() {
        if ($this->PageNo() == 1) {
            // Draw decorative page border on Cover Page
            $this->SetDrawColor($this->greenColor[0], $this->greenColor[1], $this->greenColor[2]);
            $this->SetLineWidth(0.6);
            $this->Rect(6, 6, 198, 285);
            $this->SetLineWidth(0.2);
            $this->Rect(7.5, 7.5, 195, 282);
            return;
        }
        
        // Header for Pages 2+
        $this->SetY(7);
        if (file_exists('assets/logo.jpg')) {
            $this->Image('assets/logo.jpg', 10, 7, 12);
            $this->SetXY(24, 7);
            $this->SetFont('Arial', 'B', 14);
            $this->SetTextColor($this->greenColor[0], $this->greenColor[1], $this->greenColor[2]);
            $this->Cell(0, 5, 'M R   S O L A R', 0, 1, 'L');
            
            $this->SetXY(24, 12);
            $this->SetFont('Arial', 'B', 7);
            $this->SetTextColor(110, 110, 110);
            $this->Cell(0, 4, 'SOLAR ENERGY - A STEP TOWARDS YOUR BETTERMENT', 0, 1, 'L');
        } else {
            $this->SetXY(10, 7);
            $this->SetFont('Arial', 'B', 15);
            $this->SetTextColor($this->greenColor[0], $this->greenColor[1], $this->greenColor[2]);
            $this->Cell(0, 5, 'M R   S O L A R', 0, 1, 'L');
        }
        
        // Green header rule
        $lineY = 18;
        $this->SetDrawColor($this->greenColor[0], $this->greenColor[1], $this->greenColor[2]);
        $this->SetLineWidth(0.5);
        $this->Line(10, $lineY, 200, $lineY);
        $this->SetLineWidth(0.2);
        
        // Header Contact Tagline on Right
        $this->SetXY(100, 10);
        $this->SetFont('Arial', '', 7.5);
        $this->SetTextColor(100, 100, 100);
        $this->Cell(100, 4, 'Sangli | Ph: 94226 16067 | mrsolar1413@gmail.com', 0, 1, 'R');
        
        $this->SetTextColor($this->blackColor[0], $this->blackColor[1], $this->blackColor[2]);
        $this->SetY($lineY + 3);
    }

    // Footer function
    function Footer() {
        $this->SetY(-13);
        $this->SetFont('Arial', '', 8);
        $this->SetDrawColor(210, 215, 210);
        $this->SetLineWidth(0.3);
        $this->Line(10, $this->GetY() - 2, 200, $this->GetY() - 2);
        
        $this->SetTextColor(100, 100, 100);
        $this->Cell(145, 5, 'Plot No. 9, Shri Ekata Colony, Market Yard, Sangli - 416416 | Contact: 94226 16067 | Email: mrsolar1413@gmail.com', 0, 0, 'L');
        $this->SetFont('Arial', 'B', 8);
        $this->Cell(45, 5, 'Page ' . $this->PageNo(), 0, 0, 'R');
    }

    // Section Banner Header Helper
    function SectionBanner($title, $iconText = '') {
        $this->Ln(2);
        $y = $this->GetY();
        $this->SetFillColor($this->greenColor[0], $this->greenColor[1], $this->greenColor[2]);
        $this->Rect(10, $y, 190, 9, 'F');
        
        $this->SetXY(14, $y + 1.8);
        $this->SetFont('Arial', 'B', 12);
        $this->SetTextColor(255, 255, 255);
        $this->Cell(180, 5, strtoupper($title), 0, 1, 'L');
        $this->SetTextColor($this->blackColor[0], $this->blackColor[1], $this->blackColor[2]);
        $this->Ln(4);
    }

    // Sub-Section Title Bar
    function SubSectionTitle($title, $bgColor = [235, 242, 235], $textColor = [34, 107, 39]) {
        $y = $this->GetY();
        $this->SetFillColor($bgColor[0], $bgColor[1], $bgColor[2]);
        $this->Rect(10, $y, 190, 7.5, 'F');
        
        $this->SetDrawColor($this->greenColor[0], $this->greenColor[1], $this->greenColor[2]);
        $this->SetLineWidth(0.4);
        $this->Line(10, $y, 10, $y + 7.5);
        $this->SetLineWidth(0.2);

        $this->SetXY(14, $y + 1.2);
        $this->SetFont('Arial', 'B', 10.5);
        $this->SetTextColor($textColor[0], $textColor[1], $textColor[2]);
        $this->Cell(180, 5, $title, 0, 1, 'L');
        $this->SetTextColor(0, 0, 0);
        $this->Ln(2.5);
    }

    // Checkbox Helper with Box
    function Checkbox($label, $fillRow = false) {
        $x = $this->GetX();
        $y = $this->GetY();
        
        $lines = $this->NbLines(178, $label);
        $h = max(7, ($lines * 5) + 2.5);
        
        if ($y + $h > $this->PageBreakTrigger) {
            $this->AddPage($this->CurOrientation);
            $x = $this->GetX();
            $y = $this->GetY();
        }

        if ($fillRow) {
            $this->SetFillColor(248, 252, 248);
            $this->Rect($x, $y, 190, $h, 'F');
            $this->SetDrawColor(220, 230, 220);
            $this->Rect($x, $y, 190, $h);
        }

        // Draw checkbox square
        $this->SetDrawColor($this->greenColor[0], $this->greenColor[1], $this->greenColor[2]);
        $this->SetLineWidth(0.35);
        $this->Rect($x + 3, $y + 2, 3.5, 3.5);
        
        // Green Checkmark
        $this->Line($x + 3.7, $y + 3.7, $x + 4.5, $y + 4.7);
        $this->Line($x + 4.5, $y + 4.7, $x + 6.0, $y + 2.5);
        $this->SetLineWidth(0.2);
        
        // Text
        $this->SetXY($x + 9, $y + 1.2);
        $this->SetFont('Arial', '', 10);
        $this->SetTextColor(30, 30, 30);
        $this->MultiCell(178, 4.8, $label, 0, 'L');
        
        $this->SetY($y + $h + 1.5);
    }

    // Bullet Point Helper
    function Bullet($text, $bulletChar = 'square') {
        $x = $this->GetX();
        $y = $this->GetY();
        
        $lines = $this->NbLines(178, $text);
        $h = ($lines * 5.2) + 2;

        if ($y + $h > $this->PageBreakTrigger) {
            $this->AddPage($this->CurOrientation);
            $x = $this->GetX();
            $y = $this->GetY();
        }

        // Green Bullet Dot/Square
        $this->SetFillColor($this->greenColor[0], $this->greenColor[1], $this->greenColor[2]);
        $this->Rect($x + 3, $y + 2, 2, 2, 'F');
        $this->SetFillColor(0, 0, 0);

        $this->SetXY($x + 8, $y);
        $this->SetFont('Arial', '', 10.5);
        $this->SetTextColor(30, 30, 30);
        $this->MultiCell(178, 5.2, $text, 0, 'L');
        $this->Ln(1.8);
    }

    // Table Helpers
    function SetWidths($w) {
        $this->widths = $w;
    }

    public $tableHeaderData = null;

    function SetAligns($a) {
        $this->aligns = $a;
    }

    function Row($data, $borders = [], $aligns = [], $isHeader = false, $fill = false) {
        $nb = 0;
        for ($i = 0; $i < count($data); $i++) {
            $nb = max($nb, $this->NbLines($this->widths[$i] - 2, $data[$i]));
        }
        
        $lineHeight = 4.5;
        $h = max(7, $lineHeight * $nb + 3);
        
        if ($this->GetY() + $h > $this->PageBreakTrigger) {
            $this->AddPage($this->CurOrientation);
            if ($this->tableHeaderData && !$isHeader) {
                $this->Row(
                    $this->tableHeaderData['data'],
                    $this->tableHeaderData['borders'] ?? [],
                    $this->tableHeaderData['aligns'] ?? [],
                    true
                );
            }
        }
        
        $startY = $this->GetY();
        $oldLMargin = $this->lMargin;
        $oldRMargin = $this->rMargin;
        
        for ($i = 0; $i < count($data); $i++) {
            $w = $this->widths[$i];
            $a = isset($aligns[$i]) ? $aligns[$i] : (isset($this->aligns[$i]) ? $this->aligns[$i] : 'L');
            
            $x = $this->GetX();
            $y = $startY;
            
            if ($isHeader) {
                $this->SetFillColor($this->greenColor[0], $this->greenColor[1], $this->greenColor[2]);
                $this->Rect($x, $y, $w, $h, 'F');
                $this->SetTextColor(255, 255, 255);
                $this->SetFont('Arial', 'B', 9.5);
            } elseif ($fill) {
                if (is_array($fill)) {
                    $this->SetFillColor($fill[0], $fill[1], $fill[2]);
                } else {
                    $this->SetFillColor(248, 252, 248);
                }
                $this->Rect($x, $y, $w, $h, 'F');
                $this->SetTextColor($this->blackColor[0], $this->blackColor[1], $this->blackColor[2]);
            } else {
                $this->SetTextColor($this->blackColor[0], $this->blackColor[1], $this->blackColor[2]);
            }
            
            if (isset($borders[$i]) && $borders[$i] === 0) {
                // No border
            } else {
                if ($isHeader) {
                    $this->SetDrawColor($this->greenColor[0], $this->greenColor[1], $this->greenColor[2]);
                } else {
                    $this->SetDrawColor(210, 215, 210);
                }
                $this->Rect($x, $y, $w, $h);
            }
            
            $cellLines = $this->NbLines($w - 2, $data[$i]);
            if ($cellLines == 1) {
                $textY = $y + (($h - $lineHeight) / 2);
            } else {
                $textY = $y + 1.5;
            }
            
            // Isolate cell margins so wrapped lines stay strictly inside column X
            $this->lMargin = $x + 1;
            $this->rMargin = $this->w - ($x + $w - 1);
            
            $this->SetXY($x + 1, $textY);
            $this->MultiCell($w - 2, $lineHeight, $data[$i], 0, $a);
            
            // Restore margins
            $this->lMargin = $oldLMargin;
            $this->rMargin = $oldRMargin;
            
            $this->SetXY($x + $w, $y);
        }
        
        $this->SetTextColor($this->blackColor[0], $this->blackColor[1], $this->blackColor[2]);
        $this->SetDrawColor(0, 0, 0);
        $this->SetY($startY + $h);
    }

    function NbLines($w, $txt) {
        $cw = &$this->CurrentFont['cw'];
        if ($w == 0) {
            $w = $this->w - $this->lMargin - $this->rMargin;
        }
        $wmax = ($w - 2 * $this->cMargin) * 1000 / $this->FontSize;
        $s = str_replace("\r", '', $txt);
        $nb = strlen($s);
        if ($nb > 0 && $s[$nb - 1] == "\n") {
            $nb--;
        }
        $sep = -1;
        $i = 0;
        $j = 0;
        $l = 0;
        $nl = 1;
        while ($i < $nb) {
            $c = $s[$i];
            if ($c == "\n") {
                $i++;
                $sep = -1;
                $j = $i;
                $l = 0;
                $nl++;
                continue;
            }
            if ($c == ' ') {
                $sep = $i;
            }
            $l += isset($cw[$c]) ? $cw[$c] : 500;
            if ($l > $wmax) {
                if ($sep == -1) {
                    if ($i == $j) {
                        $i++;
                    }
                } else {
                    $i = $sep + 1;
                }
                $sep = -1;
                $j = $i;
                $l = 0;
                $nl++;
            } else {
                $i++;
            }
        }
        return $nl;
    }
}

// Retrieve form values (either from DB if ID is provided, or POST fallback)
if (php_sapi_name() !== 'cli') {
    require_once 'db.php';
    if (empty($_SESSION['logged_in'])) {
        header('Location: login.php');
        exit;
    }
}

$proposal_id = isset($_GET['id']) ? (int)$_GET['id'] : null;

if ($proposal_id) {
    // Load from database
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
    
    // Load capacities
    $stmt = $pdo->prepare("SELECT label, price, description as `desc`, subsidy_label, subsidy_amount FROM proposal_capacities WHERE proposal_id = ?");
    $stmt->execute([$proposal_id]);
    $capacities = $stmt->fetchAll();
    
    // Load materials
    $stmt = $pdo->prepare("SELECT sr_no as sr, equipment as eq, description as `desc`, qty, unit, make FROM proposal_materials WHERE proposal_id = ? ORDER BY id ASC");
    $stmt->execute([$proposal_id]);
    $materials = $stmt->fetchAll();
    
    // Load scopes
    $stmt = $pdo->prepare("SELECT * FROM proposal_scopes WHERE proposal_id = ?");
    $stmt->execute([$proposal_id]);
    $scopes = $stmt->fetchAll();
    
    $scope_mr_solar = [];
    $scope_client = [];
    foreach ($scopes as $s) {
        if ($s['scope_type'] === 'mr_solar') {
            $scope_mr_solar[] = $s['description'];
        } else {
            $scope_client[] = $s['description'];
        }
    }
    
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
    // Retrieve form values
    $ref_no = $_POST['ref_no'] ?? '';
    $proposal_date = $_POST['proposal_date'] ?? '';
    $consumer_no = $_POST['consumer_no'] ?? '';
    $client_name = $_POST['client_name'] ?? '';
    $proprietor = $_POST['proprietor'] ?? '';
    $address_1 = $_POST['address_1'] ?? '';
    $address_2 = $_POST['address_2'] ?? '';
    $taluka_dist = $_POST['taluka_dist'] ?? '';

    $capacities = $_POST['capacities'] ?? [];
    $materials = $_POST['materials'] ?? [];
    $scope_mr_solar = $_POST['scope_mr_solar'] ?? [];
    $scope_client = $_POST['scope_client'] ?? [];

    $payment_terms = array_filter(explode("\n", str_replace("\r", "", $_POST['payment_terms'] ?? '')));
    $warranty_terms = array_filter(explode("\n", str_replace("\r", "", $_POST['warranty_terms'] ?? '')));
    $delivery_period = $_POST['delivery_period'] ?? '';
    $commissioning_terms = $_POST['commissioning_terms'] ?? '';
    $validity_terms = $_POST['validity_terms'] ?? '';
    $general_terms = array_filter(explode("\n", str_replace("\r", "", $_POST['general_terms'] ?? '')));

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

// Compile capacity label string
$capacity_labels = [];
foreach ($capacities as $cap) {
    if (!empty($cap['label'])) {
        $capacity_labels[] = $cap['label'];
    }
}
$capacity_string = implode(" & ", $capacity_labels);

// Format date helper
function formatCoverDate($dateStr) {
    $date = DateTime::createFromFormat('d/m/Y', $dateStr);
    if ($date) {
        return $date->format('jS F Y');
    }
    $date = DateTime::createFromFormat('Y-m-d', $dateStr);
    if ($date) {
        return $date->format('jS F Y');
    }
    return $dateStr;
}
$cover_date = formatCoverDate($proposal_date);


// --- START PDF GENERATION ---
$pdf = new MrSolarPDF('P', 'mm', 'A4');
$pdf->SetMargins(10, 10, 10);
$pdf->SetAutoPageBreak(true, 15);

// Check stamp asset
$stamp_path = '';
if (file_exists('assets/stamp.png')) {
    $stamp_path = 'assets/stamp.png';
} elseif (file_exists('stamp.png')) {
    $stamp_path = 'stamp.png';
}

// ================= PAGE 1: FULL COVER PAGE =================
$pdf->AddPage();

// Company Top Branding Header
$pdf->SetY(14);
if (file_exists('assets/logo.jpg')) {
    $pdf->Image('assets/logo.jpg', 88, 14, 34);
    $pdf->Ln(38);
} else {
    $pdf->Ln(12);
}

$pdf->SetFont('Arial', 'B', 26);
$pdf->SetTextColor(34, 107, 39);
$pdf->Cell(0, 9, 'M R   S O L A R', 0, 1, 'C');

$pdf->SetFont('Arial', 'B', 8.5);
$pdf->SetTextColor(100, 100, 100);
$pdf->Cell(0, 4, 'SOLAR ENERGY - A STEP TOWARDS YOUR BETTERMENT', 0, 1, 'C');
$pdf->Ln(4);

// Green Divider Line
$pdf->SetDrawColor(34, 107, 39);
$pdf->SetLineWidth(0.6);
$pdf->Line(20, $pdf->GetY(), 190, $pdf->GetY());
$pdf->SetLineWidth(0.2);
$pdf->Ln(6);

// Main Offer Banner Title Box
$pdf->SetFillColor(34, 107, 39);
$pdf->Rect(15, $pdf->GetY(), 180, 14, 'F');
$pdf->SetXY(15, $pdf->GetY() + 3);
$pdf->SetFont('Arial', 'B', 15);
$pdf->SetTextColor(255, 255, 255);
$pdf->Cell(180, 8, 'OFFER FOR CAPX SOLAR PV POWER PROJECT', 0, 1, 'C');
$pdf->SetTextColor(0, 0, 0);
$pdf->Ln(8);

// Prepared For Client Details Box
$y_client = $pdf->GetY();
$pdf->SetFillColor(245, 250, 245);
$pdf->Rect(15, $y_client, 180, 42, 'F');
$pdf->SetDrawColor(34, 107, 39);
$pdf->SetLineWidth(0.4);
$pdf->Rect(15, $y_client, 180, 42);
$pdf->SetLineWidth(0.2);

$pdf->SetXY(20, $y_client + 3);
$pdf->SetFont('Arial', 'B', 10);
$pdf->SetTextColor(34, 107, 39);
$pdf->Cell(170, 5, 'PREPARED FOR:', 0, 1, 'L');

$pdf->SetX(20);
$pdf->SetFont('Arial', 'B', 14);
$pdf->SetTextColor(20, 20, 20);
$pdf->Cell(170, 6, strtoupper($client_name), 0, 1, 'L');

$pdf->SetX(20);
$pdf->SetFont('Arial', '', 10.5);
$pdf->SetTextColor(60, 60, 60);
$addr_parts = array_filter([$address_1, $address_2, $taluka_dist]);
$pdf->MultiCell(170, 5, strtoupper(implode(", ", $addr_parts)), 0, 'L');

if (!empty($consumer_no)) {
    $pdf->SetX(20);
    $pdf->SetFont('Arial', 'B', 10);
    $pdf->SetTextColor(34, 107, 39);
    $pdf->Cell(170, 5, 'MSEDCL CONSUMER NO: ' . $consumer_no, 0, 1, 'L');
}

$pdf->SetY($y_client + 47);

// Proposed Capacity Badge
$y_cap = $pdf->GetY();
$pdf->SetFillColor(34, 107, 39);
$pdf->Rect(15, $y_cap, 180, 11, 'F');
$pdf->SetXY(15, $y_cap + 2);
$pdf->SetFont('Arial', 'B', 13);
$pdf->SetTextColor(255, 255, 255);
$pdf->Cell(180, 7, 'PROPOSED SYSTEM CAPACITY: ' . $capacity_string, 0, 1, 'C');
$pdf->SetTextColor(0, 0, 0);
$pdf->Ln(7);

// Cover Photo Container
if (file_exists('assets/cover.jpg')) {
    $y_img = $pdf->GetY();
    $pdf->Image('assets/cover.jpg', 20, $y_img, 170, 92);
    $pdf->SetDrawColor(34, 107, 39);
    $pdf->SetLineWidth(0.4);
    $pdf->Rect(20, $y_img, 170, 92);
    $pdf->SetLineWidth(0.2);
    $pdf->Ln(97);
} else {
    $pdf->Ln(45);
}

// Bottom Date & Reference Footer Bar
$pdf->SetY(-32);
$pdf->SetFillColor(245, 250, 245);
$pdf->Rect(15, $pdf->GetY(), 180, 16, 'F');
$pdf->SetDrawColor(34, 107, 39);
$pdf->SetLineWidth(0.4);
$pdf->Rect(15, $pdf->GetY(), 180, 16);
$pdf->SetLineWidth(0.2);

$y_foot = $pdf->GetY() + 3;
$pdf->SetXY(20, $y_foot);
$pdf->SetFont('Arial', 'B', 10.5);
$pdf->SetTextColor(34, 107, 39);
$pdf->Cell(85, 5, 'REF NO: ' . $ref_no, 0, 0, 'L');
$pdf->Cell(85, 5, 'DATE: ' . $cover_date, 0, 1, 'R');

$pdf->SetXY(20, $y_foot + 6);
$pdf->SetFont('Arial', '', 9.5);
$pdf->SetTextColor(80, 80, 80);
$pdf->Cell(85, 5, 'ISSUED BY: M R SOLAR, SANGLI', 0, 0, 'L');
$pdf->Cell(85, 5, 'CONTACT: 94226 16067 / 94226 16067', 0, 1, 'R');



// ================= PAGE 2: FULL COVER LETTER =================
$pdf->AddPage();

// Banner
$pdf->SectionBanner('COVER LETTER & PROPOSAL OVERVIEW');

// Ref No & Date Header Card
$y_ref = $pdf->GetY();
$pdf->SetFillColor(248, 252, 248);
$pdf->Rect(10, $y_ref, 190, 8, 'F');
$pdf->SetDrawColor(220, 230, 220);
$pdf->Rect(10, $y_ref, 190, 8);

$pdf->SetXY(14, $y_ref + 1.8);
$pdf->SetFont('Arial', 'B', 10);
$pdf->SetTextColor(34, 107, 39);
$pdf->Cell(90, 5, 'REF. NO: ' . $ref_no, 0, 0, 'L');
$pdf->Cell(90, 5, 'DATE: ' . $proposal_date, 0, 1, 'R');
$pdf->SetTextColor(0, 0, 0);
$pdf->Ln(4);

// To Recipient Box
$y_to = $pdf->GetY();
$pdf->SetFillColor(250, 252, 250);
$pdf->Rect(10, $y_to, 190, 28, 'F');
$pdf->SetDrawColor(210, 220, 210);
$pdf->Rect(10, $y_to, 190, 28);

$pdf->SetXY(14, $y_to + 2);
$pdf->SetFont('Arial', 'B', 10.5);
$pdf->SetTextColor(34, 107, 39);
$pdf->Cell(180, 4.5, 'TO,', 0, 1, 'L');

$pdf->SetX(14);
$pdf->SetFont('Arial', 'B', 11);
$pdf->SetTextColor(20, 20, 20);
$pdf->Cell(180, 5, strtoupper($client_name), 0, 1, 'L');

$pdf->SetX(14);
$pdf->SetFont('Arial', '', 10);
$pdf->SetTextColor(60, 60, 60);
$pdf->Cell(180, 4.5, strtoupper($address_1), 0, 1, 'L');
$pdf->SetX(14);
$pdf->Cell(180, 4.5, strtoupper($address_2 . ($taluka_dist ? ', ' . $taluka_dist : '')), 0, 1, 'L');

$pdf->SetY($y_to + 32);

// Subject Callout Box
$y_sub = $pdf->GetY();
$subject_text = "Subject: Offer for Supply, Installation and Commissioning of " . $capacity_string . " Grid-Tie Solar PV Power Generating System (SRTPV) under MSEDCL Net Metering Framework.";
if (!empty($consumer_no)) {
    $subject_text .= "\n(Consumer No. " . $consumer_no . ")";
}

$lines = $pdf->NbLines(178, $subject_text);
$sub_h = ($lines * 5) + 6;

$pdf->SetFillColor(242, 248, 242);
$pdf->Rect(10, $y_sub, 190, $sub_h, 'F');
$pdf->SetDrawColor(34, 107, 39);
$pdf->SetLineWidth(0.8);
$pdf->Line(10, $y_sub, 10, $y_sub + $sub_h); // Left thick green accent bar
$pdf->SetLineWidth(0.2);
$pdf->Rect(10, $y_sub, 190, $sub_h);

$pdf->SetXY(15, $y_sub + 3);
$pdf->SetFont('Arial', 'B', 10.5);
$pdf->SetTextColor(20, 80, 25);
$pdf->MultiCell(178, 5, $subject_text, 0, 'L');
$pdf->SetTextColor(0, 0, 0);

$pdf->SetY($y_sub + $sub_h + 5);

// Respected Sir
$pdf->SetFont('Arial', 'B', 11);
$pdf->Cell(190, 5, 'Respected Sir / Madam,', 0, 1, 'L');
$pdf->Ln(2);

// Body Paragraph 1
$pdf->SetFont('Arial', '', 10.5);
$pdf->SetTextColor(30, 30, 30);
$body1 = "With reference to the above subject and our subsequent technical discussions, we are pleased to submit our comprehensive techno-commercial offer for the design, engineering, supply, installation, testing and commissioning of " . $capacity_string . " Grid Connected Rooftop Solar PV System along with Net Metering arrangement as per prevailing MSEDCL guidelines.";
$pdf->MultiCell(190, 6, $body1, 0, 'L');
$pdf->Ln(4);

// Proposal Inclusions Block
$pdf->SubSectionTitle('PROPOSAL STRUCTURE & KEY HIGHLIGHTS');
$pdf->Bullet('Technical Proposal & Comprehensive Bill of Materials (Tier-1 PV Modules & Grid Inverter)');
$pdf->Bullet('Commercial Offer with PM Surya Ghar Muft Bijli Subsidy Breakdown');
$pdf->Bullet('Clear Scope of Work & Responsibility Matrix (M R Solar vs Client Scope)');
$pdf->Bullet('Standard Terms, Performance Warranty (25 Years) & Service Commitment');
$pdf->Ln(4);

// Body Paragraph 2 & 3
$body2 = "Kindly review the proposal parameters enclosed herein. Should you require any further technical clarification or customized financial breakdown, we shall be glad to provide the necessary support.";
$pdf->MultiCell(190, 6, $body2, 0, 'L');
$pdf->Ln(3);

$body3 = "We assure you of our best engineering standards, premium equipment selection, and prompt local after-sales maintenance services at all times. We look forward to receiving your valued confirmation.";
$pdf->MultiCell(190, 6, $body3, 0, 'L');
$pdf->Ln(6);

// Closing & Signature Block (Placed cleanly towards the bottom)
$y_sig = $pdf->GetY();
if ($y_sig + 40 > $pdf->GetPageBreakTrigger()) {
    $pdf->AddPage();
    $y_sig = $pdf->GetY();
}

$pdf->SetXY(10, $y_sig);
$pdf->SetFont('Arial', '', 10.5);
$pdf->Cell(90, 5, 'Thanking you,', 0, 1, 'L');
$pdf->SetFont('Arial', 'B', 11);
$pdf->Cell(90, 5, 'Yours faithfully,', 0, 1, 'L');
$pdf->Ln(1);

$pdf->SetFont('Arial', 'B', 11);
$pdf->SetTextColor(34, 107, 39);
$pdf->Cell(90, 5, 'For M R SOLAR, SANGLI', 0, 1, 'L');
$pdf->SetTextColor(0, 0, 0);

$y_sign_img = $pdf->GetY() + 1;
if (file_exists('assets/sign.png')) {
    $pdf->Image('assets/sign.png', 14, $y_sign_img, 38, 0);
    $pdf->Ln(18);
} elseif (file_exists('assets/signature.jpg')) {
    $pdf->Image('assets/signature.jpg', 14, $y_sign_img, 38, 14);
    $pdf->Ln(18);
} else {
    $pdf->Ln(14);
}

if (!empty($stamp_path)) {
    $pdf->Image($stamp_path, 54, $y_sign_img - 2, 26, 0);
}

$pdf->SetFont('Arial', 'B', 10.5);
$pdf->Cell(90, 5, 'Authorized Signatory', 0, 1, 'L');



// ================= PAGE 3: FULL SCOPE OF WORK =================
$pdf->AddPage();

$pdf->SectionBanner('SCOPE OF WORK & RESPONSIBILITY MATRIX');

// Section A: M R Solar Scope
$pdf->SubSectionTitle('A) M R SOLAR - SCOPE OF WORK (SUPPLY, INSTALLATION & COMMISSIONING)');

if (!empty($scope_mr_solar)) {
    foreach ($scope_mr_solar as $item) {
        if (!empty(trim($item))) {
            $pdf->Checkbox(trim($item), true);
        }
    }
} else {
    // Default MR Solar Scope Items if empty
    $default_mr = [
        "Complete design, engineering, supply & transportation of Solar PV modules & Inverter",
        "Fabrication and installation of Hot-Dip Galvanized Iron Module Mounting Structure",
        "Complete AC & DC cabling, conduits, trunking and electrical interconnections",
        "Supply and installation of ACDB, DCDB boxes with Type II Surge Protection Devices",
        "Dedicated Chemical Gel Earthing system for DC side, AC side and Lightning Protection",
        "Installation of ESE / Conventional Lightning Arrester with mast and earthing",
        "Assistance in MSEDCL online application, documentation, inspection & Net Metering approval",
        "System testing, commissioning and operational hand-over to client"
    ];
    foreach ($default_mr as $item) {
        $pdf->Checkbox($item, true);
    }
}

$pdf->Ln(4);

// Section B: Client Scope
$pdf->SubSectionTitle('B) CLIENT - SCOPE OF WORK & SITE READINESS', [240, 240, 240], [60, 60, 60]);

if (!empty($scope_client)) {
    foreach ($scope_client as $item) {
        if (!empty(trim($item))) {
            $pdf->Checkbox(trim($item), true);
        }
    }
} else {
    $default_client = [
        "Provision of shadow-free rooftop / ground space for solar PV module installation",
        "Single-Phase / Three-Phase grid connectivity point near inverter / LT panel",
        "Continuous water supply connection at rooftop for periodic solar panel cleaning",
        "Safe and secure storage space for materials during site execution",
        "Timely payment release as per agreed commercial milestones"
    ];
    foreach ($default_client as $item) {
        $pdf->Checkbox($item, true);
    }
}

$pdf->Ln(4);

// Section C: Quality & Execution Commitment Box
$y_comm = $pdf->GetY();
if ($y_comm + 30 < $pdf->GetPageBreakTrigger()) {
    $pdf->SetFont('Arial', '', 9.5);
    $total_item_height = 0;
    foreach ($commitments as $c_text) {
        $lines = $pdf->NbLines(180, $c_text);
        $total_item_height += max(7.5, $lines * 4.5 + 2);
    }
    $box_height = max(42, 9 + $total_item_height + 4);

    $pdf->SetFillColor(245, 250, 245);
    $pdf->Rect(10, $y_comm, 190, $box_height, 'F');
    $pdf->SetDrawColor(34, 107, 39);
    $pdf->SetLineWidth(0.4);
    $pdf->Rect(10, $y_comm, 190, $box_height);
    $pdf->SetLineWidth(0.2);

    $pdf->SetXY(14, $y_comm + 3);
    $pdf->SetFont('Arial', 'B', 10.5);
    $pdf->SetTextColor(34, 107, 39);
    $pdf->Cell(180, 5, 'C) QUALITY ASSURANCE & SYSTEM EXECUTION COMMITMENT', 0, 1, 'L');

    $pdf->SetFont('Arial', '', 9.5);
    $pdf->SetTextColor(40, 40, 40);
    
    $c_y = $y_comm + 9;
    foreach ($commitments as $c_text) {
        $pdf->SetXY(14, $c_y);
        $lines = $pdf->NbLines(180, $c_text);
        $pdf->MultiCell(180, 4.5, $c_text, 0, 'L');
        $c_y += max(7.5, $lines * 4.5 + 2);
    }
}


// ================= PAGE 4: TECHNICAL PROPOSAL =================
$pdf->AddPage();

$pdf->SectionBanner('TECHNICAL PROPOSAL & BILL OF MATERIALS');

$pdf->SubSectionTitle('A) TECHNICAL SPECIFICATIONS & MATERIAL BREAKDOWN');

// Setup Table Widths & Auto-Repeat Header Data
$pdf->SetWidths([12, 38, 70, 16, 16, 38]);
$pdf->SetAligns(['C', 'L', 'L', 'C', 'C', 'C']);

$headerData = ['SR.', 'EQUIPMENT', 'SPECIFICATION & DESCRIPTION', 'QTY', 'UNIT', 'APPROVED MAKE'];
$headerBorders = [1, 1, 1, 1, 1, 1];
$headerAligns = ['C', 'C', 'C', 'C', 'C', 'C'];

$pdf->tableHeaderData = [
    'data'    => $headerData,
    'borders' => $headerBorders,
    'aligns'  => $headerAligns
];

// Table Header
$pdf->Row($headerData, $headerBorders, $headerAligns, true);

// Table Rows
$pdf->SetFont('Arial', '', 9.5);
foreach ($materials as $index => $row) {
    $sr = $row['sr'] ?? ($index + 1);
    $eq = $row['eq'] ?? '';
    $desc = str_replace('\n', "\n", $row['desc'] ?? '');
    $qty = $row['qty'] ?? '';
    $unit = $row['unit'] ?? '';
    $make = $row['make'] ?? '';
    
    $fill = ($index % 2 === 1);
    $pdf->Row([$sr, $eq, $desc, $qty, $unit, $make], [1, 1, 1, 1, 1, 1], [], false, $fill);
}

// Clear repeat header after materials table finishes
$pdf->tableHeaderData = null;

$pdf->Ln(5);

// Section B: Key Technical Features & Compliance Standards (Responsive & Dynamic Height)
$feature_heights = [];
$total_feature_height = 0;
foreach ($tech_features as $f) {
    $title = $f['title'] ?? '';
    $desc  = $f['desc'] ?? '';
    $lines = $pdf->NbLines(127, $desc);
    $h = max(7, $lines * 4.5 + 2);
    $feature_heights[] = $h;
    $total_feature_height += $h;
}
$tech_box_h = $total_feature_height + 6;

$y_tech = $pdf->GetY();
// Check if Section B title + box fits on current page; if not, move cleanly to next page
if ($y_tech + $tech_box_h + 15 > $pdf->GetPageBreakTrigger()) {
    $pdf->AddPage();
}

$pdf->SubSectionTitle('B) KEY TECHNICAL FEATURES & COMPLIANCE STANDARDS');

$tech_box_y = $pdf->GetY();
$pdf->SetFillColor(248, 252, 248);
$pdf->Rect(10, $tech_box_y, 190, $tech_box_h, 'F');
$pdf->SetDrawColor(210, 225, 210);
$pdf->Rect(10, $tech_box_y, 190, $tech_box_h);

$fy = $tech_box_y + 3;
foreach ($tech_features as $idx => $f) {
    $title = $f['title'] ?? '';
    $desc  = $f['desc'] ?? '';
    
    $pdf->SetXY(14, $fy);
    $pdf->SetFont('Arial', 'B', 9.5);
    $pdf->SetTextColor(34, 107, 39);
    $pdf->Cell(45, 5, $title . ':', 0, 0, 'L');
    
    $pdf->SetFont('Arial', '', 9);
    $pdf->SetTextColor(40, 40, 40);
    $pdf->MultiCell(127, 4.5, $desc, 0, 'L');
    $fy += $feature_heights[$idx];
}


// ================= PAGE 5: COMMERCIAL OFFER & DETAILS =================
$pdf->AddPage();

$pdf->SectionBanner('COMMERCIAL OFFER & PAYMENT PARTICULARS');

$pdf->SubSectionTitle('A) COMMERCIAL PRICE SUMMARY');

foreach ($capacities as $index => $cap) {
    if (empty($cap['label'])) continue;
    
    $pdf->SetFont('Arial', 'B', 10);
    $pdf->SetTextColor(34, 107, 39);
    $pdf->Cell(190, 5, 'OPTION ' . ($index + 1) . ': SOLAR PV SYSTEM CAPACITY - ' . $cap['label'], 0, 1, 'L');
    $pdf->SetTextColor(0, 0, 0);
    $pdf->Ln(1);

    $pdf->SetWidths([15, 125, 50]);
    $pdf->SetAligns(['C', 'L', 'R']);
    
    // Header
    $pdf->Row(['SR.', 'DESCRIPTION / PARTICULARS', 'AMOUNT (INR)'], [1, 1, 1], ['C', 'C', 'C'], true);
    
    // Line Item
    $pdf->SetFont('Arial', '', 10);
    $pdf->Row(['1', $cap['desc'] ?? $cap['description'] ?? ('Supply, Installation & Commissioning of ' . $cap['label'] . ' Grid Tie Solar System'), $cap['price']], [1, 1, 1], ['C', 'L', 'R']);
    
    // Total Row
    $pdf->SetFont('Arial', 'B', 10);
    $pdf->Row(['', 'TOTAL SYSTEM COST (INCLUSIVE OF GST)', $cap['price']], [1, 1, 1], ['C', 'L', 'R'], false, [235, 245, 235]);
    
    // Subsidy Row (if available)
    if (!empty($cap['subsidy_amount'])) {
        $pdf->SetFont('Arial', 'B', 10);
        $subsidy_label = $cap['subsidy_label'] ?: 'LESS: PM Surya Ghar Muft Bijli Yojana Subsidy Benefit:';
        $pdf->Row(['', $subsidy_label, '-' . $cap['subsidy_amount']], [1, 1, 1], ['C', 'L', 'R'], false, [215, 240, 215]);
    }
    
    $pdf->Ln(5);
}

// Section B: Documents Required & Bank Details (Two-Column Cards filling the page)
$y_grid = $pdf->GetY();

if ($y_grid + 75 > $pdf->GetPageBreakTrigger()) {
    $pdf->AddPage();
    $y_grid = $pdf->GetY();
}

// Left Card: Required Documents
$pdf->SetFillColor(248, 252, 248);
$pdf->Rect(10, $y_grid, 92, 78, 'F');
$pdf->SetDrawColor(34, 107, 39);
$pdf->SetLineWidth(0.4);
$pdf->Rect(10, $y_grid, 92, 78);
$pdf->SetLineWidth(0.2);

$pdf->SetXY(13, $y_grid + 3);
$pdf->SetFont('Arial', 'B', 10);
$pdf->SetTextColor(34, 107, 39);
$pdf->Cell(86, 5, 'DOCUMENTS REQUIRED FOR NET METERING', 0, 1, 'L');
$pdf->SetTextColor(0, 0, 0);
$pdf->Ln(1);

$docs = [
    'Rs. 500/- Bond paper (1 no.) for Agreement.',
    'Aadhaar Card & PAN Card Xerox.',
    'Latest MSEDCL Electricity Bill Xerox.',
    'Bank Passbook Xerox / Cancelled Cheque.',
    'Exact Google Maps Site Location Pin.'
];

$dy = $y_grid + 11;
foreach ($docs as $d) {
    $pdf->SetFillColor(34, 107, 39);
    $pdf->Rect(14, $dy + 1.8, 1.8, 1.8, 'F');
    $pdf->SetXY(18, $dy);
    $pdf->SetFont('Arial', '', 9);
    $pdf->MultiCell(82, 4.2, $d, 0, 'L');
    $dy += ($pdf->NbLines(82, $d) * 4.2) + 2.5;
}

// Right Card: Bank Details
$pdf->SetFillColor(248, 252, 248);
$pdf->Rect(108, $y_grid, 92, 78, 'F');
$pdf->SetDrawColor(34, 107, 39);
$pdf->SetLineWidth(0.4);
$pdf->Rect(108, $y_grid, 92, 78);
$pdf->SetLineWidth(0.2);

$pdf->SetXY(111, $y_grid + 3);
$pdf->SetFont('Arial', 'B', 10);
$pdf->SetTextColor(34, 107, 39);
$pdf->Cell(86, 5, 'BANK DETAILS FOR REMITTANCE', 0, 1, 'L');
$pdf->SetTextColor(0, 0, 0);

$bank_fields = [
    ['Account Name:', 'M R SOLAR SANGLI'],
    ['Bank Name:', 'ICICI BANK'],
    ['Account No:', '653505055150'],
    ['IFSC Code:', 'ICIC0006535'],
    ['Account Type:', 'CURRENT ACCOUNT'],
    ['GSTIN NO:', '27ABZFM2379J1ZC']
];

$by = $y_grid + 11;
foreach ($bank_fields as $b) {
    $pdf->SetXY(112, $by);
    $pdf->SetFont('Arial', 'B', 9);
    $pdf->SetTextColor(60, 60, 60);
    $pdf->Cell(28, 4.5, $b[0], 0, 0, 'L');
    
    $pdf->SetFont('Arial', 'B', 9);
    if ($b[0] === 'GSTIN NO:') {
        $pdf->SetTextColor(34, 107, 39);
    } else {
        $pdf->SetTextColor(20, 20, 20);
    }
    $pdf->Cell(58, 4.5, $b[1], 0, 1, 'L');
    $by += 7.5;
}

$pdf->SetY($y_grid + 82);

// Payment Note Banner
$pdf->SetFillColor(240, 248, 240);
$pdf->Rect(10, $pdf->GetY(), 190, 8, 'F');
$pdf->SetDrawColor(210, 225, 210);
$pdf->Rect(10, $pdf->GetY(), 190, 8);
$pdf->SetXY(14, $pdf->GetY() + 1.8);
$pdf->SetFont('Arial', 'B', 9);
$pdf->SetTextColor(34, 107, 39);
$pdf->Cell(180, 4.5, 'Mode of Payment: Cheque / NEFT / RTGS / Online Transfer in favor of "M R SOLAR SANGLI"', 0, 1, 'C');


// ================= PAGE 6: TERMS & CONDITIONS =================
$pdf->AddPage();

$pdf->SectionBanner('TERMS & CONDITIONS OF CONTRACT');

// Terms Sections
$sections = [
    ['1. PAYMENT TERMS', $payment_terms, 'Default terms: 20% Advance along with order, 70% against material delivery at site, 10% post commissioning.'],
    ['2. WARRANTY & PERFORMANCE GUARANTEE', $warranty_terms, 'Default terms: 25 Years linear performance warranty on PV modules (80%), 5 Years warranty on Inverter, 5 Years free maintenance service.'],
    ['3. DELIVERY PERIOD', [$delivery_period ?: '2 to 3 weeks from the date of advance payment and clear site handover.']],
    ['4. COMMISSIONING & NET METERING', [$commissioning_terms ?: 'Within 7 working days from MSEDCL approval and net meter installation.']],
    ['5. VALIDITY OF OFFER', [$validity_terms ?: 'This commercial proposal remains valid for 15 days from the date of issue.']],
    ['6. GENERAL TERMS & CONDITIONS', $general_terms, 'Default terms: Statutory taxes / MSEDCL net metering fees extra if applicable. Civil work modifications charged extra. Force majeure clause applies.']
];

foreach ($sections as $sec) {
    $title = $sec[0];
    $items = $sec[1];

    $pdf->SetFont('Arial', 'B', 10);
    $pdf->SetTextColor(34, 107, 39);
    $pdf->Cell(190, 5, $title, 0, 1, 'L');
    $pdf->SetTextColor(0, 0, 0);
    $pdf->Ln(1);

    if (!empty($items) && is_array($items)) {
        foreach ($items as $it) {
            if (!empty(trim($it))) {
                $pdf->Bullet(trim($it));
            }
        }
    } elseif (!empty($sec[2])) {
        $pdf->Bullet($sec[2]);
    }
    $pdf->Ln(2);
}

// Dual Sign-off & Acceptance Container (Fills the lower portion of Page 6)
$y_signbox = $pdf->GetY();
if ($y_signbox + 48 > $pdf->GetPageBreakTrigger()) {
    $pdf->AddPage();
    $y_signbox = $pdf->GetY();
}

$pdf->SetFillColor(248, 252, 248);
$pdf->Rect(10, $y_signbox, 190, 48, 'F');
$pdf->SetDrawColor(34, 107, 39);
$pdf->SetLineWidth(0.4);
$pdf->Rect(10, $y_signbox, 190, 48);
$pdf->SetLineWidth(0.2);

// Center Divider
$pdf->SetDrawColor(210, 225, 210);
$pdf->Line(105, $y_signbox, 105, $y_signbox + 48);

// Left Box: Client Acceptance
$pdf->SetXY(14, $y_signbox + 3);
$pdf->SetFont('Arial', 'B', 10);
$pdf->SetTextColor(34, 107, 39);
$pdf->Cell(85, 5, 'CLIENT ACCEPTANCE & CONFIRMATION', 0, 1, 'L');

$pdf->SetXY(14, $y_signbox + 9);
$pdf->SetFont('Arial', '', 9);
$pdf->SetTextColor(60, 60, 60);
$pdf->Cell(85, 4.5, 'Accepted & Confirmed By:', 0, 1, 'L');

$pdf->SetXY(14, $y_signbox + 14);
$pdf->SetFont('Arial', 'B', 9.5);
$pdf->SetTextColor(20, 20, 20);
$pdf->Cell(85, 4.5, strtoupper($client_name), 0, 1, 'L');

$pdf->SetXY(14, $y_signbox + 26);
$pdf->SetFont('Arial', '', 9);
$pdf->Cell(85, 4.5, 'Signature: _______________________', 0, 1, 'L');

$pdf->SetXY(14, $y_signbox + 34);
$pdf->Cell(85, 4.5, 'Date & Seal: _____________________', 0, 1, 'L');

// Right Box: M R Solar Authorization
$pdf->SetXY(110, $y_signbox + 3);
$pdf->SetFont('Arial', 'B', 10);
$pdf->SetTextColor(34, 107, 39);
$pdf->Cell(85, 5, 'FOR M R SOLAR, SANGLI', 0, 1, 'L');

if (file_exists('assets/sign.png')) {
    $pdf->Image('assets/sign.png', 110, $y_signbox + 10, 36, 0);
} elseif (file_exists('assets/signature.jpg')) {
    $pdf->Image('assets/signature.jpg', 110, $y_signbox + 10, 36, 13);
}

if (!empty($stamp_path)) {
    $pdf->Image($stamp_path, 150, $y_signbox + 8, 25, 0);
}


$pdf->SetXY(110, $y_signbox + 32);
$pdf->SetFont('Arial', 'B', 9.5);
$pdf->SetTextColor(20, 20, 20);
$pdf->Cell(85, 4.5, 'Authorized Signatory', 0, 1, 'L');

$pdf->SetXY(110, $y_signbox + 38);
$pdf->SetFont('Arial', '', 8.5);
$pdf->SetTextColor(100, 100, 100);
$pdf->Cell(85, 4, 'Contact: 94226 16067 | Email: mrsolar1413@gmail.com', 0, 1, 'L');


// Output the PDF to the browser or file if CLI
if (php_sapi_name() === 'cli') {
    $pdf->Output('F', __DIR__ . '/scratch/test_proposal.pdf');
    echo "PDF generated successfully to scratch/test_proposal.pdf\n";
} else {
    $pdf->Output('I', 'Mr_Solar_Proposal.pdf');
}
?>
