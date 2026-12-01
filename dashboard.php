<?php
// Enable error reporting
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once 'config.php';
if (empty($_SESSION['logged_in'])) {
    header('Location: login.php');
    exit;
}

$db_connected = false;
$db_error = null;
$proposals = [];
$editing_proposal = null;

// Calculate current financial year (e.g. 2026-27)
$current_month = (int)date('m');
$current_year = (int)date('Y');
$fy = ($current_month >= 4) 
    ? $current_year . '-' . (($current_year + 1) % 100) 
    : ($current_year - 1) . '-' . ($current_year % 100);

// Initializing variables (empty by default for new proposals, using placeholders for demo values)
$ref_no = "MR/SRPTV/600/" . $fy;
$proposal_date = date('d/m/Y');
$consumer_no = "";
$client_name = "";
$proprietor = "";
$address_1 = "";
$address_2 = "";
$taluka_dist = "";

$capacities = [
    ['label' => '3.0 KW', 'price' => '1,65,000-00', 'desc' => 'Design, Supply, Installation & Commissioning of 3.0 KW Grid Tie Roof Top Solar PV Generating System with Net Meter arrangement and Inverter.']
];

$materials = [
    ['sr' => '1', 'eq' => 'Solar Modules', 'desc' => '545 / 595 WP TOP CON - BIFICIAL NON DCR PV MODULE', 'qty' => 'As Req.', 'unit' => 'Nos.', 'make' => 'RENEW SYS / VIKRAM /ADANI'],
    ['sr' => '2', 'eq' => 'Grid Tie Inverter', 'desc' => '3.0 / 5.0 KW Inverter with Remote Monitoring System.', 'qty' => 'As Req.', 'unit' => 'No.', 'make' => 'EVVO / SUN GROW'],
    ['sr' => '3', 'eq' => 'Structure', 'desc' => "Module mounting GPS structure with appropriate Analysis for load\nIF ELEVATED STRUCTURE REQUIRED EXTRA COST AS PER ACTUAL)", 'qty' => '1', 'unit' => 'Set.', 'make' => 'ISI Standard'],
    ['sr' => '4', 'eq' => 'DC Cables', 'desc' => '4 Sq. mm. Solar Grade, UV', 'qty' => 'As Req.', 'unit' => 'Mtr.', 'make' => 'POLYCAB'],
    ['sr' => '5', 'eq' => 'AC Cable', 'desc' => 'Conforming to electrical standards and sizes as per requirement of the system.', 'qty' => 'As Req.', 'unit' => 'Mtr.', 'make' => 'POLYCAB'],
    ['sr' => '6', 'eq' => 'Earthing', 'desc' => 'Bentonite Earthing with 25 Sq.mm copper Cuflex wire.(1 Mtr. Copper Bonded Rod With Earthing Pit)', 'qty' => '2', 'unit' => 'Nos.', 'make' => 'Reputed.'],
    ['sr' => '7', 'eq' => 'LA', 'desc' => 'Copper bonded With Bentonite Earthing', 'qty' => '1', 'unit' => 'No.', 'make' => 'IE Standard.'],
    ['sr' => '9', 'eq' => 'ACDB', 'desc' => 'As per Standards', 'qty' => '1', 'unit' => 'Nos.', 'make' => 'Shree Electrical'],
    ['sr' => '10', 'eq' => 'DCDB', 'desc' => 'As per Standards', 'qty' => '1', 'unit' => 'Nos.', 'make' => 'Shree Electrical'],
    ['sr' => '11', 'eq' => 'Net Meter and Gen Meter', 'desc' => 'As per MSEDCL Requirement', 'qty' => '1', 'unit' => 'Set.', 'make' => 'IE Standard']
];

foreach ($materials as &$mat) {
    $mat['included'] = true;
}
unset($mat);

$scope_mr_solar = [
    'Design of Solar Power Plant.',
    'Shadow Analysis.',
    'Supply of all Equipments as per BOM.',
    'Installation & Monitoring of Solar PV Modules on Roof Top.',
    'Installation & Commissioning of Inverters, RMS, DCDB, ACDB, Earthing System & All Other Items Associated With Subject Solar System BOM.',
    'Associated Cabling and Electrical Works of Solar Plants.',
    'Installation and Commissioning of Net Meter, including MSEDCL liasoning.',
    'ONE Year Annual Maintenance excluding washing.'
];

$scope_client = [
    'Shadow free & south facing area.',
    'Computer & Internet connectivity for Remote Monitoring System.',
    'Customer shall provide roof access with proper Lift/Ladder/Staircase.',
    'Water and power during commissioning.',
    'Area for stocking the material as per the phase wise installation.'
];

$commitments = [
    '1. Standard Engineering: All structural & electrical works conform strictly to IS/IEC solar PV installation standards.',
    '2. Safety Compliance: Integrated AC/DC Surge Protection, UV-resistant cables & dual-grounding protection.',
    '3. Net Metering Coordination: End-to-end liaison with MSEDCL officers for smooth meter testing & grid synchronization.',
    '4. Free Service Support: 5 years of comprehensive technical support and periodic maintenance inspection.'
];

$tech_features = [
    ['title' => 'Solar PV Modules', 'desc' => 'High-efficiency Mono PERC Half-Cut DCR Modules with positive power tolerance, PID resistant cells, and IP68 weatherproof junction box.'],
    ['title' => 'Grid Tie Inverter', 'desc' => 'Advanced string inverter with >98.5% efficiency, real-time Wi-Fi remote performance monitoring, MPPT tracking & built-in safety disconnect.'],
    ['title' => 'Mounting Structure', 'desc' => 'Heavy-duty Hot-Dip Galvanized Iron (GI) structure engineered to withstand wind speeds up to 150 km/hr with stainless steel hardware.'],
    ['title' => 'Safety & Protection', 'desc' => 'Dedicated ACDB & DCDB boxes with Type-II Surge Protection Devices (SPD), MCBs, fuses, and chemical gel grounding pits for zero leakage.']
];

$payment_terms = "70% Advance along with Purchase Order.\n25% Against Proforma Invoice before Delivery of Material.\n5% After Installation of System.\nOnline application fee & Meter Testing Charges should be paid by consumer.";
$warranty_terms = "Inverter Manufacturing warranty for 10 years from the date of commissioning.\nManufacturer warranty 30 Years for performance of TOP CON Solar PV modules is 90% power efficiency for 10 years and 80% Power Efficiency for next 20 years.";
$delivery_period = "Within 45-90 Days from the Receipt of P.O. & advance payment.";
$commissioning_terms = "Commissioning of the system will be done within 30 days after the delivery of all components.";
$validity_terms = "The price quoted us along with this proposal is valid till 15 Days from the date of quotation.";
$general_terms = "All the expenses and charges are included for installation, such as transport, toll, lifting, and labor charges including MSEDCL liasoning.\nWe will take precaution to stop and protect present water proof conditions of roof.\nPerformance Life of project will be up to 25 years.\nQuotation can be used for bank loan.\n1 Year AMC Free available excluding washing.";

try {
    if (file_exists('db.php')) {
        require_once 'db.php';
        $db_connected = true;
        
        // Fetch proposals list
        $stmt = $pdo->query("SELECT id, ref_no, client_name, proposal_date FROM proposals ORDER BY id DESC");
        $proposals = $stmt->fetchAll();
        
        // Auto-increment Reference Number for new proposals
        if (!empty($proposals)) {
            $latest_ref = $proposals[0]['ref_no'];
            // Match MR/SRPTV/<number>/<financial_year>
            if (preg_match('/MR\/SRPTV\/(\d+)(?:\/(\d{4}-\d{2}))?/i', $latest_ref, $matches)) {
                $latest_num = (int)$matches[1];
                $latest_fy = !empty($matches[2]) ? $matches[2] : '';
                
                if ($latest_fy === $fy) {
                    // Same financial year, increment the number
                    $next_num = max(600, $latest_num + 1);
                    $ref_no = "MR/SRPTV/" . $next_num . "/" . $fy;
                } else {
                    // New financial year, start fresh from 600
                    $ref_no = "MR/SRPTV/600/" . $fy;
                }
            } else if (preg_match('/(\d+)/', $latest_ref, $matches)) {
                $next_num = max(600, (int)$matches[1] + 1);
                $ref_no = "MR/SRPTV/" . $next_num . "/" . $fy;
            }
        }
        
        // Check if editing a specific proposal
        $edit_id = isset($_GET['id']) ? (int)$_GET['id'] : null;
        if ($edit_id) {
            $stmt = $pdo->prepare("SELECT * FROM proposals WHERE id = ?");
            $stmt->execute([$edit_id]);
            $editing_proposal = $stmt->fetch();
            
            if ($editing_proposal) {
                // Populate variables with DB values
                $ref_no = $editing_proposal['ref_no'];
                $proposal_date = $editing_proposal['proposal_date'];
                $consumer_no = $editing_proposal['consumer_no'];
                $client_name = $editing_proposal['client_name'];
                $proprietor = $editing_proposal['proprietor'];
                $address_1 = $editing_proposal['address_1'];
                $address_2 = $editing_proposal['address_2'];
                $taluka_dist = $editing_proposal['taluka_dist'];
                $payment_terms = $editing_proposal['payment_terms'];
                $warranty_terms = $editing_proposal['warranty_terms'];
                $delivery_period = $editing_proposal['delivery_period'];
                $commissioning_terms = $editing_proposal['commissioning_terms'];
                $validity_terms = $editing_proposal['validity_terms'];
                $general_terms = $editing_proposal['general_terms'];
                if (!empty($editing_proposal['commitments'])) {
                    $commitments = array_filter(explode("\n", str_replace("\r", "", $editing_proposal['commitments'])));
                }
                if (!empty($editing_proposal['tech_features'])) {
                    $decoded_tf = json_decode($editing_proposal['tech_features'], true);
                    if (is_array($decoded_tf) && !empty($decoded_tf)) {
                        $tech_features = $decoded_tf;
                    }
                }
                
                // Fetch capacities
                $stmt = $pdo->prepare("SELECT label, price, description as `desc`, subsidy_label, subsidy_amount FROM proposal_capacities WHERE proposal_id = ?");
                $stmt->execute([$edit_id]);
                $capacities = $stmt->fetchAll();
                
                // Fetch saved materials
                $stmt = $pdo->prepare("SELECT sr_no as sr, equipment as eq, description as `desc`, qty, unit, make FROM proposal_materials WHERE proposal_id = ? ORDER BY id ASC");
                $stmt->execute([$edit_id]);
                $saved_materials = $stmt->fetchAll();
                
                // Fetch default materials
                $stmt = $pdo->query("SELECT sr_no as sr, equipment as eq, description as `desc`, qty, unit, make FROM default_materials ORDER BY id ASC");
                $default_materials = $stmt->fetchAll();
                
                // Merge default and saved materials
                $materials = [];
                $matched_saved_indices = [];
                
                foreach ($default_materials as $def) {
                    $found = false;
                    foreach ($saved_materials as $saved_idx => $saved) {
                        if ($saved['eq'] === $def['eq']) {
                            $saved['included'] = true;
                            $materials[] = $saved;
                            $matched_saved_indices[] = $saved_idx;
                            $found = true;
                            break;
                        }
                    }
                    if (!$found) {
                        $def['included'] = false;
                        $materials[] = $def;
                    }
                }
                
                foreach ($saved_materials as $saved_idx => $saved) {
                    if (!in_array($saved_idx, $matched_saved_indices)) {
                        $saved['included'] = true;
                        $materials[] = $saved;
                    }
                }
                
                // Fetch scopes
                $stmt = $pdo->prepare("SELECT scope_type, description FROM proposal_scopes WHERE proposal_id = ?");
                $stmt->execute([$edit_id]);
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
            }
        } else {
            // Load default values from DB if available
            // Check if default_materials table exists and has rows
            $stmt = $pdo->query("SELECT count(*) FROM default_materials");
            if ($stmt->fetchColumn() > 0) {
                $stmt = $pdo->query("SELECT sr_no as sr, equipment as eq, description as `desc`, qty, unit, make FROM default_materials ORDER BY id ASC");
                $materials = $stmt->fetchAll();
                foreach ($materials as &$mat) {
                    $mat['included'] = true;
                }
                unset($mat);
                
                $stmt = $pdo->query("SELECT scope_type, description FROM default_scopes");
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
                
                $stmt = $pdo->query("SELECT key_name, content FROM default_terms");
                $terms = $stmt->fetchAll(PDO::FETCH_KEY_PAIR);
                if (isset($terms['payment_terms'])) $payment_terms = $terms['payment_terms'];
                if (isset($terms['warranty_terms'])) $warranty_terms = $terms['warranty_terms'];
                if (isset($terms['delivery_period'])) $delivery_period = $terms['delivery_period'];
                if (isset($terms['commissioning_terms'])) $commissioning_terms = $terms['commissioning_terms'];
                if (isset($terms['validity_terms'])) $validity_terms = $terms['validity_terms'];
                if (isset($terms['general_terms'])) $general_terms = $terms['general_terms'];
                if (isset($terms['commitments']) && !empty($terms['commitments'])) {
                    $commitments = array_filter(explode("\n", str_replace("\r", "", $terms['commitments'])));
                }
                if (isset($terms['tech_features']) && !empty($terms['tech_features'])) {
                    $decoded_tf = json_decode($terms['tech_features'], true);
                    if (is_array($decoded_tf) && !empty($decoded_tf)) {
                        $tech_features = $decoded_tf;
                    }
                }
            }
        }
    }
} catch (Exception $e) {
    $db_error = $e->getMessage();
    // Keep using the fallback hardcoded values initialized above
}

// Determine if we should show the proposal editor form or the dashboard list
$is_editor_mode = $editing_proposal || (isset($_GET['action']) && $_GET['action'] === 'new');
?>
<!DOCTYPE html>
<html class="dark" lang="en">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>Mr Solar - Command Center Dashboard</title>
    <link rel="icon" type="image/png" href="assets/1.png"/>
    
    <!-- Tailwind CSS & plugins -->
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    
    <!-- Google Fonts & Icons -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&amp;display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
    
    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        background: "#020202",
                        surface: "#131313",
                        "surface-container": "#201f1f",
                        "surface-container-high": "#2a2a2a",
                        "surface-container-highest": "#353534",
                        primary: "#10b981", // Emerald Accent
                        "primary-container": "#0b513d",
                        "on-surface": "#e5e2e1",
                        "on-surface-variant": "#bbcabf",
                        outline: "#86948a",
                        "outline-variant": "#3c4a42",
                        error: "#ef4444",
                    },
                    borderRadius: {
                        DEFAULT: "0.25rem",
                        lg: "0.5rem",
                        xl: "0.75rem",
                        full: "9999px"
                    },
                    spacing: {
                        xl: "48px",
                        lg: "32px",
                        md: "24px",
                        sm: "12px",
                        xs: "6px",
                        gutter: "24px",
                        "container-max": "1440px"
                    }
                }
            }
        }
    </script>
    
    <style>
        body {
            background-color: #020202; /* Pure obsidian foundation */
            font-family: 'Inter', sans-serif;
        }
        .glass-panel {
            background-color: rgba(18, 18, 18, 0.7); /* Surface charcoal at 70% opacity */
            backdrop-filter: blur(24px);
            -webkit-backdrop-filter: blur(24px);
            border: 1px solid rgba(255, 255, 255, 0.08);
            transition: all 0.3s ease;
        }
        .glass-panel:hover {
            border-color: rgba(255, 255, 255, 0.18);
        }
        .glass-panel-active {
            border-color: rgba(16, 185, 129, 0.3);
            box-shadow: inset 0 0 15px rgba(16, 185, 129, 0.05);
        }
        .glass-input {
            background-color: rgba(10, 10, 10, 0.8) !important;
            border: 1px solid rgba(255, 255, 255, 0.08) !important;
            color: #e5e2e1 !important;
            transition: all 0.3s ease;
        }
        .glass-input:focus {
            outline: none !important;
            border-color: #10b981 !important;
            box-shadow: 0 0 10px rgba(16, 185, 129, 0.2) !important;
        }
        .btn-primary {
            background-color: #10b981;
            color: #020202;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        .btn-primary:hover {
            background-color: #34d399;
            box-shadow: 0 0 20px rgba(16, 185, 129, 0.4);
        }
        .btn-secondary {
            background-color: transparent;
            border: 1px solid rgba(255, 255, 255, 0.1);
            color: #10b981;
            transition: all 0.3s ease;
        }
        .btn-secondary:hover {
            border-color: #10b981;
            background-color: rgba(16, 185, 129, 0.1);
        }
        .row-inactive {
            opacity: 0.45;
            background-color: rgba(0, 0, 0, 0.2) !important;
        }
        .row-inactive input, 
        .row-inactive textarea {
            color: #6b7280 !important;
            border-color: rgba(255, 255, 255, 0.03) !important;
            cursor: not-allowed;
            background-color: rgba(0, 0, 0, 0.3) !important;
        }
        .row-inactive input[type="checkbox"] {
            opacity: 1 !important;
            cursor: pointer;
        }
        ::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }
        ::-webkit-scrollbar-track {
            background: rgba(18, 18, 18, 0.5); 
        }
        ::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, 0.08); 
            border-radius: 4px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: rgba(16, 185, 129, 0.3); 
        }
    </style>
</head>
<body class="bg-background text-on-surface antialiased overflow-x-hidden min-h-screen">

    <!-- Mobile Header -->
    <header class="md:hidden fixed top-0 w-full z-50 flex justify-between items-center px-6 h-16 bg-surface/80 backdrop-blur-xl border-b border-white/10">
        <div class="flex items-center gap-3">
            <button onclick="toggleSidebar()" class="text-on-surface-variant hover:text-primary transition-colors">
                <span class="material-symbols-outlined" style="font-size: 28px;">menu</span>
            </button>
            <span class="font-bold text-primary tracking-tighter text-lg">MR SOLAR</span>
        </div>
        <div class="w-8 h-8 rounded-full bg-surface-container border border-outline-variant overflow-hidden">
            <img src="assets/logo.jpg" alt="Logo" class="w-full h-full object-cover">
        </div>
    </header>

    <!-- Sidebar Overlay for Mobile -->
    <div id="sidebar-overlay" onclick="toggleSidebar()" class="fixed inset-0 bg-black/60 z-30 hidden transition-opacity duration-300"></div>

    <!-- Sidebar Navigation -->
    <aside id="sidebar" class="fixed left-0 top-0 h-full w-64 bg-surface-container/70 backdrop-blur-2xl flex-col pt-8 pb-8 z-40 hidden md:flex border-r border-white/10 shadow-none transition-all duration-300">
        <!-- Close Button (Mobile Only) -->
        <button onclick="toggleSidebar()" class="absolute top-4 right-4 text-on-surface-variant hover:text-primary md:hidden">
            <span class="material-symbols-outlined" style="font-size: 28px;">close</span>
        </button>

        <!-- Logo Header -->
        <div class="flex items-center gap-3 px-6 mb-10 mt-4 md:mt-0">
            <img src="assets/logo.jpg" alt="Mr Solar Logo" class="h-10 w-10 rounded-lg bg-white p-0.5">
            <div>
                <h1 class="font-bold text-primary text-xl tracking-tighter leading-none">MR SOLAR</h1>
                <p class="text-[9px] text-on-surface-variant uppercase tracking-widest mt-1">Command Center</p>
            </div>
        </div>

        <!-- Quick Action -->
        <div class="px-4 mb-8">
            <a href="dashboard.php?action=new" class="w-full btn-primary font-medium text-sm py-3 rounded-lg flex items-center justify-center gap-2 transition-all active:scale-95 text-center">
                <span class="material-symbols-outlined" style="font-size: 20px;">add</span>
                New Proposal
            </a>
        </div>

        <!-- Navigation Menu -->
        <nav class="flex-1 flex flex-col gap-1 px-2">
            <a class="flex items-center gap-3 px-4 py-3 rounded-lg font-medium text-sm transition-all duration-200 text-on-surface-variant hover:bg-white/5 hover:text-on-surface" href="index.php">
                <span class="material-symbols-outlined" style="font-size: 20px;">home</span>
                View Website
            </a>
            <a class="flex items-center gap-3 px-4 py-3 rounded-lg font-medium text-sm transition-all duration-200 <?php echo !$is_editor_mode ? 'bg-primary/10 text-primary border-l-4 border-primary' : 'text-on-surface-variant hover:bg-white/5 hover:text-on-surface'; ?>" href="dashboard.php">
                <span class="material-symbols-outlined" style="font-size: 20px;">dashboard</span>
                Dashboard
            </a>
            <a class="flex items-center gap-3 px-4 py-3 rounded-lg font-medium text-sm transition-all duration-200 <?php echo $is_editor_mode ? 'bg-primary/10 text-primary border-l-4 border-primary' : 'text-on-surface-variant hover:bg-white/5 hover:text-on-surface'; ?>" href="dashboard.php?action=new">
                <span class="material-symbols-outlined" style="font-size: 20px;">description</span>
                Proposal Editor
            </a>
            <a class="flex items-center gap-3 px-4 py-3 rounded-lg font-medium text-sm transition-all duration-200 text-on-surface-variant hover:bg-red-500/10 hover:text-error" href="logout.php">
                <span class="material-symbols-outlined" style="font-size: 20px;">logout</span>
                Sign Out
            </a>
        </nav>

        <!-- Sidebar Footer Info -->
        <div class="px-6 mt-auto">
            <div class="flex items-center gap-3 p-3 bg-white/5 rounded-lg">
                <div class="w-8 h-8 rounded-full overflow-hidden bg-primary/10 flex items-center justify-center">
                    <span class="material-symbols-outlined text-primary" style="font-size: 18px;">cloud</span>
                </div>
                <div class="text-xs">
                    <p class="font-medium text-on-surface">Database Status</p>
                    <p class="<?php echo $db_connected ? 'text-primary' : 'text-error'; ?> font-bold">
                        <?php echo $db_connected ? 'Connected' : 'Offline Mode'; ?>
                    </p>
                </div>
            </div>
        </div>
    </aside>

    <!-- Main Content Canvas -->
    <main class="md:ml-64 pt-20 md:pt-8 min-h-screen p-6 md:p-8 flex flex-col gap-8 max-w-container-max mx-auto">
        
        <!-- Database Connection Warning Banner -->
        <?php if (!$db_connected || $db_error): ?>
            <div class="glass-panel border-amber-500/30 bg-amber-500/5 p-5 rounded-xl flex flex-col md:flex-row gap-4 items-start md:items-center justify-between">
                <div class="flex gap-3 items-start">
                    <span class="material-symbols-outlined text-amber-500 mt-0.5" style="font-size: 24px;">warning</span>
                    <div>
                        <h4 class="font-bold text-amber-500">Database Connection Offline</h4>
                        <p class="text-sm text-on-surface-variant mt-0.5">
                            The application is currently running in <strong>offline fallback mode</strong> using local default values.
                        </p>
                        <?php if ($db_error): ?>
                            <code class="block bg-black/40 px-3 py-1.5 rounded-lg font-mono text-xs text-red-400 mt-2 border border-white/5">
                                Error: <?php echo htmlspecialchars($db_error); ?>
                            </code>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="text-xs text-on-surface-variant max-w-md bg-black/20 p-3 rounded-lg border border-white/5">
                    <strong>To enable database features:</strong> Make sure MySQL is running in XAMPP and import <a href="schema.sql" class="text-amber-500 underline hover:text-amber-400">schema.sql</a> to create the <code>mrsolar_db</code> database.
                </div>
            </div>
        <?php endif; ?>

        <?php if (!$is_editor_mode): ?>
            <!-- ========================================================================= -->
            <!-- VIEW 1: DASHBOARD OVERVIEW -->
            <!-- ========================================================================= -->
            <section class="flex flex-col gap-6">
                <!-- Title Block -->
                <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                    <div>
                        <h1 class="text-2xl md:text-3xl font-bold text-on-surface">Overview</h1>
                        <p class="text-sm text-on-surface-variant mt-1">Performance metrics and recent activity.</p>
                    </div>
                    <a href="dashboard.php?action=new" class="btn-primary px-5 py-2.5 rounded-lg flex items-center gap-2 text-sm transition-all active:scale-95">
                        <span class="material-symbols-outlined" style="font-size: 18px;">add</span>
                        Create Proposal
                    </a>
                </div>

                <!-- Stats Bento Grid -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="glass-panel p-6 rounded-xl relative overflow-hidden group">
                        <div class="absolute -right-10 -top-10 w-32 h-32 bg-primary/5 rounded-full blur-2xl group-hover:bg-primary/10 transition-colors duration-500"></div>
                        <div class="flex justify-between items-start mb-4 relative z-10">
                            <span class="text-sm text-on-surface-variant font-medium">Total Proposals</span>
                            <span class="material-symbols-outlined text-primary">description</span>
                        </div>
                        <h3 class="text-3xl font-bold text-on-surface mb-1"><?php echo count($proposals); ?></h3>
                        <p class="text-xs text-on-surface-variant">Saved in local database</p>
                    </div>
                    <div class="glass-panel p-6 rounded-xl relative overflow-hidden group">
                        <div class="absolute -right-10 -top-10 w-32 h-32 bg-primary/5 rounded-full blur-2xl group-hover:bg-primary/10 transition-colors duration-500"></div>
                        <div class="flex justify-between items-start mb-4 relative z-10">
                            <span class="text-sm text-on-surface-variant font-medium">Latest Activity</span>
                            <span class="material-symbols-outlined text-primary">pending_actions</span>
                        </div>
                        <h3 class="text-lg font-bold text-on-surface mb-2 truncate">
                            <?php echo !empty($proposals) ? htmlspecialchars($proposals[0]['client_name']) : 'No proposals yet'; ?>
                        </h3>
                        <p class="text-xs text-on-surface-variant">
                            <?php echo !empty($proposals) ? 'Created on ' . htmlspecialchars($proposals[0]['proposal_date']) : 'Create a proposal to start'; ?>
                        </p>
                    </div>
                    <div class="glass-panel p-6 rounded-xl relative overflow-hidden group">
                        <div class="absolute -right-10 -top-10 w-32 h-32 bg-primary/5 rounded-full blur-2xl group-hover:bg-primary/10 transition-colors duration-500"></div>
                        <div class="flex justify-between items-start mb-4 relative z-10">
                            <span class="text-sm text-on-surface-variant font-medium">Database Node</span>
                            <span class="material-symbols-outlined text-primary">dns</span>
                        </div>
                        <h3 class="text-2xl font-bold text-on-surface mb-1"><?php echo $db_connected ? 'ACTIVE' : 'OFFLINE'; ?></h3>
                        <p class="text-xs text-on-surface-variant truncate"><?php echo DB_HOST; ?></p>
                    </div>
                </div>

                <!-- Proposals List -->
                <div class="glass-panel rounded-xl p-6">
                    <div class="flex items-center gap-3 mb-6 border-b border-white/10 pb-4">
                        <span class="material-symbols-outlined text-primary" style="font-size: 22px;">folder_open</span>
                        <h3 class="text-lg font-bold text-on-surface">Saved Proposals</h3>
                    </div>

                    <?php if ($db_connected && !empty($proposals)): ?>
                        <div class="overflow-x-auto">
                            <table class="w-full text-left border-collapse">
                                <thead>
                                    <tr class="border-b border-white/10 text-on-surface-variant text-sm font-medium">
                                        <th class="py-3 px-4 font-semibold">Ref. Number</th>
                                        <th class="py-3 px-4 font-semibold">Client / Company</th>
                                        <th class="py-3 px-4 font-semibold">Date</th>
                                        <th class="py-3 px-4 font-semibold text-center w-40">Actions</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-white/5 text-sm text-on-surface">
                                    <?php foreach ($proposals as $prop): ?>
                                        <tr class="hover:bg-white/5 transition-colors">
                                            <td class="py-3.5 px-4 font-medium text-primary"><?php echo htmlspecialchars($prop['ref_no']); ?></td>
                                            <td class="py-3.5 px-4"><?php echo htmlspecialchars($prop['client_name']); ?></td>
                                            <td class="py-3.5 px-4 text-on-surface-variant"><?php echo htmlspecialchars($prop['proposal_date']); ?></td>
                                            <td class="py-3.5 px-4 text-center">
                                                <div class="inline-flex gap-2">
                                                    <a href="dashboard.php?id=<?php echo $prop['id']; ?>" class="p-2 text-on-surface-variant hover:text-primary hover:bg-primary/10 rounded-lg transition-all" title="Edit Proposal">
                                                        <span class="material-symbols-outlined" style="font-size: 18px;">edit</span>
                                                    </a>
                                                    <a href="generate.php?id=<?php echo $prop['id']; ?>" target="_blank" class="p-2 text-on-surface-variant hover:text-primary hover:bg-primary/10 rounded-lg transition-all" title="View PDF">
                                                        <span class="material-symbols-outlined text-primary" style="font-size: 18px;">picture_as_pdf</span>
                                                    </a>
                                                    <a href="delete_proposal.php?id=<?php echo $prop['id']; ?>" class="p-2 text-on-surface-variant hover:text-error hover:bg-red-500/10 rounded-lg transition-all" title="Delete" onclick="return confirm('Are you sure you want to delete this proposal?');">
                                                        <span class="material-symbols-outlined" style="font-size: 18px;">delete</span>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <!-- Empty State -->
                        <div class="flex flex-col items-center justify-center py-12 text-center">
                            <span class="material-symbols-outlined text-on-surface-variant mb-4" style="font-size: 48px; font-variation-settings: 'FILL' 0;">folder_open</span>
                            <h4 class="text-base font-bold text-on-surface">No Proposals Found</h4>
                            <p class="text-sm text-on-surface-variant mt-1 max-w-sm">
                                <?php echo $db_connected ? "Start by creating a new proposal. They will be saved here for easy editing." : "Database is offline. In offline mode, you can only generate temporary PDFs."; ?>
                            </p>
                            <a href="dashboard.php?action=new" class="btn-primary px-4 py-2 rounded-lg mt-4 text-sm flex items-center gap-2">
                                <span class="material-symbols-outlined" style="font-size: 16px;">add</span>
                                Create First Proposal
                            </a>
                        </div>
                    <?php endif; ?>
                </div>
            </section>
        <?php else: ?>
            <!-- ========================================================================= -->
            <!-- VIEW 2: PROPOSAL EDITOR -->
            <!-- ========================================================================= -->
            <form id="proposalForm" action="save_proposal.php" method="POST" class="flex flex-col gap-8">
                <?php if ($editing_proposal): ?>
                    <input type="hidden" name="id" value="<?php echo (int)$editing_proposal['id']; ?>">
                <?php endif; ?>

                <!-- Header Actions -->
                <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 pb-4 border-b border-white/10">
                    <div>
                        <p class="text-xs font-semibold text-primary uppercase tracking-widest">
                            <?php echo $editing_proposal ? 'Editing Proposal' : 'New Installation Proposal'; ?>
                        </p>
                        <h1 class="text-2xl md:text-3xl font-bold text-on-surface mt-1">
                            <?php echo $editing_proposal ? htmlspecialchars($ref_no) : 'Proposal Builder'; ?>
                        </h1>
                    </div>
                    <div class="flex gap-3 w-full sm:w-auto">
                        <a href="dashboard.php" class="btn-secondary px-5 py-2.5 rounded-lg flex-1 sm:flex-none flex items-center justify-center gap-2 text-sm text-center">
                            <span class="material-symbols-outlined" style="font-size: 18px;">close</span>
                            Cancel
                        </a>
                        <button type="submit" class="btn-primary px-5 py-2.5 rounded-lg flex-1 sm:flex-none flex items-center justify-center gap-2 text-sm">
                            <span class="material-symbols-outlined" style="font-size: 18px;">save</span>
                            <?php echo $editing_proposal ? 'Update & Generate' : 'Save & Generate'; ?>
                        </button>
                    </div>
                </div>

                <!-- 1. Metadata and Client Details -->
                <section class="glass-panel rounded-xl p-6">
                    <div class="flex items-center gap-3 mb-6 border-b border-white/10 pb-4">
                        <span class="material-symbols-outlined text-primary" style="font-size: 22px;">person</span>
                        <h3 class="text-lg font-bold text-on-surface">Proposal Metadata & Client Details</h3>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div class="space-y-2">
                            <label for="ref_no" class="text-xs font-semibold text-on-surface-variant uppercase tracking-wider block">Reference Number</label>
                            <input class="w-full glass-input rounded-lg px-4 py-3 text-sm" type="text" id="ref_no" name="ref_no" value="<?php echo htmlspecialchars($ref_no); ?>">
                        </div>
                        <div class="space-y-2">
                            <label for="proposal_date" class="text-xs font-semibold text-on-surface-variant uppercase tracking-wider block">Proposal Date</label>
                            <input class="w-full glass-input rounded-lg px-4 py-3 text-sm" type="text" id="proposal_date" name="proposal_date" value="<?php echo htmlspecialchars($proposal_date); ?>">
                        </div>
                        <div class="space-y-2">
                            <label for="consumer_no" class="text-xs font-semibold text-on-surface-variant uppercase tracking-wider block">Consumer Number</label>
                            <input class="w-full glass-input rounded-lg px-4 py-3 text-sm" type="text" id="consumer_no" name="consumer_no" value="<?php echo htmlspecialchars($consumer_no); ?>" placeholder="e.g. 279940495151">
                        </div>
                    </div>

                    <div class="mt-6 space-y-2">
                        <label for="client_name" class="text-xs font-semibold text-on-surface-variant uppercase tracking-wider block">Client Name (e.g. Type)</label>
                        <input class="w-full glass-input rounded-lg px-4 py-3 text-sm" type="text" id="client_name" name="client_name" value="<?php echo htmlspecialchars($client_name); ?>" placeholder="e.g. John Doe">
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-6">
                        <div class="space-y-2">
                            <label for="address_1" class="text-xs font-semibold text-on-surface-variant uppercase tracking-wider block">Address Line 1</label>
                            <input class="w-full glass-input rounded-lg px-4 py-3 text-sm" type="text" id="address_1" name="address_1" value="<?php echo htmlspecialchars($address_1); ?>" placeholder="e.g. TRADERS COMPLEX, MARKET YARD,">
                        </div>
                        <div class="space-y-2">
                            <label for="address_2" class="text-xs font-semibold text-on-surface-variant uppercase tracking-wider block">Address Line 2</label>
                            <input class="w-full glass-input rounded-lg px-4 py-3 text-sm" type="text" id="address_2" name="address_2" value="<?php echo htmlspecialchars($address_2); ?>" placeholder="e.g. OPP. HAMAL PANCHAYAT, SANGLI -416416">
                        </div>
                        <div class="space-y-2">
                            <label for="taluka_dist" class="text-xs font-semibold text-on-surface-variant uppercase tracking-wider block">Taluka & District</label>
                            <input class="w-full glass-input rounded-lg px-4 py-3 text-sm" type="text" id="taluka_dist" name="taluka_dist" value="<?php echo htmlspecialchars($taluka_dist); ?>" placeholder="e.g. TAL. -MIRAJ, DIST. -SANGLI">
                        </div>
                    </div>
                </section>

                <!-- 2. System Capacities & Prices -->
                <section class="glass-panel rounded-xl p-6">
                    <div class="flex items-center justify-between mb-6 border-b border-white/10 pb-4">
                        <div class="flex items-center gap-3">
                            <span class="material-symbols-outlined text-primary" style="font-size: 22px;">solar_power</span>
                            <h3 class="text-lg font-bold text-on-surface">System Capacities & Commercial Offers</h3>
                        </div>
                        <button type="button" class="btn-secondary px-3 py-1.5 rounded-lg flex items-center gap-2 text-xs" onclick="addCapacity()">
                            <span class="material-symbols-outlined" style="font-size: 16px;">add</span>
                            Add Capacity
                        </button>
                    </div>
                    
                    <div id="capacityContainer" class="flex flex-col gap-6">
                        <?php foreach ($capacities as $index => $cap): ?>
                            <div class="glass-panel rounded-lg p-6 relative group" id="capacity_row_<?php echo $index; ?>">
                                <button type="button" class="absolute top-4 right-4 text-error hover:text-red-500 transition-colors" onclick="removeCapacity(<?php echo $index; ?>)">
                                    <span class="material-symbols-outlined" style="font-size: 20px;">delete</span>
                                </button>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-4">
                                    <div class="space-y-2">
                                        <label class="text-xs font-semibold text-on-surface-variant uppercase tracking-wider block">Capacity Label (e.g. 3.0 KW)</label>
                                        <input class="w-full glass-input rounded-lg px-4 py-3 text-sm" type="text" name="capacities[<?php echo $index; ?>][label]" value="<?php echo htmlspecialchars($cap['label']); ?>" oninput="updateDescription(this)">
                                    </div>
                                    <div class="space-y-2">
                                        <label class="text-xs font-semibold text-on-surface-variant uppercase tracking-wider block">Price (INR, e.g. 1,65,000-00)</label>
                                        <input class="w-full glass-input rounded-lg px-4 py-3 text-sm" type="text" name="capacities[<?php echo $index; ?>][price]" value="<?php echo htmlspecialchars($cap['price']); ?>">
                                    </div>
                                </div>
                                <div class="flex items-center gap-3 mb-4 bg-primary/10 p-3 rounded-lg border border-primary/20">
                                    <input type="checkbox" id="pm_suryaghar_<?php echo $index; ?>" 
                                           onchange="togglePmSuryaghar(this, <?php echo $index; ?>)" 
                                           class="w-4 h-4 rounded border-white/20 bg-background text-primary focus:ring-primary cursor-pointer"
                                           <?php echo (!empty($cap['subsidy_amount']) && strpos($cap['subsidy_amount'], '78,000') !== false) ? 'checked' : ''; ?>>
                                    <label for="pm_suryaghar_<?php echo $index; ?>" class="text-xs font-semibold text-on-surface cursor-pointer select-none flex items-center gap-2">
                                        <span class="material-symbols-outlined text-primary" style="font-size: 18px;">auto_awesome</span>
                                        <span>PM Surya Ghar Muft Bijli Yojana (-₹78,000 Subsidy)</span>
                                    </label>
                                </div>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-4">
                                    <div class="space-y-2">
                                        <label class="text-xs font-semibold text-on-surface-variant uppercase tracking-wider block">Subsidy Label / Name (Optional)</label>
                                        <input class="w-full glass-input rounded-lg px-4 py-3 text-sm" type="text" id="subsidy_label_<?php echo $index; ?>" name="capacities[<?php echo $index; ?>][subsidy_label]" value="<?php echo htmlspecialchars($cap['subsidy_label'] ?? ''); ?>" placeholder="e.g. LESS: PM Surya Ghar Muft Bijli Yojana Subsidy Benefit:">
                                    </div>
                                    <div class="space-y-2">
                                        <label class="text-xs font-semibold text-on-surface-variant uppercase tracking-wider block">Subsidy Amount (Optional)</label>
                                        <input class="w-full glass-input rounded-lg px-4 py-3 text-sm" type="text" id="subsidy_amount_<?php echo $index; ?>" name="capacities[<?php echo $index; ?>][subsidy_amount]" value="<?php echo htmlspecialchars($cap['subsidy_amount'] ?? ''); ?>" placeholder="e.g. 78,000.00">
                                    </div>
                                </div>
                                <div class="space-y-2">
                                    <label class="text-xs font-semibold text-on-surface-variant uppercase tracking-wider block">Commercial Activity Description</label>
                                    <textarea class="w-full glass-input rounded-lg px-4 py-3 text-sm" name="capacities[<?php echo $index; ?>][desc]" rows="3"><?php echo htmlspecialchars($cap['desc']); ?></textarea>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </section>

                <!-- 3. Technical Proposal (Material List) -->
                <section class="glass-panel rounded-xl p-6">
                    <div class="flex items-center justify-between mb-6 border-b border-white/10 pb-4">
                        <div class="flex items-center gap-3">
                            <span class="material-symbols-outlined text-primary" style="font-size: 22px;">precision_manufacturing</span>
                            <h3 class="text-lg font-bold text-on-surface">Technical Proposal (List of Materials)</h3>
                        </div>
                        <button type="button" class="btn-secondary px-3 py-1.5 rounded-lg flex items-center gap-2 text-xs" onclick="addMaterialRow()">
                            <span class="material-symbols-outlined" style="font-size: 16px;">add</span>
                            Add Material
                        </button>
                    </div>
                    
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="border-b border-white/10 text-on-surface-variant text-xs font-medium">
                                    <th class="py-3 px-4 text-center font-semibold w-16">Include</th>
                                    <th class="py-3 px-4 text-center font-semibold w-20">Sr. No.</th>
                                    <th class="py-3 px-4 font-semibold">Equipment</th>
                                    <th class="py-3 px-4 font-semibold">Description / Specifications</th>
                                    <th class="py-3 px-4 font-semibold w-24">Qty</th>
                                    <th class="py-3 px-4 font-semibold w-24">Unit</th>
                                    <th class="py-3 px-4 font-semibold">Make / Brand</th>
                                    <th class="py-3 px-4 text-center font-semibold w-16">Action</th>
                                </tr>
                            </thead>
                            <tbody id="materialsTableBody" class="divide-y divide-white/5">
                                <?php foreach ($materials as $index => $mat): ?>
                                    <tr id="material_row_<?php echo $index; ?>" class="hover:bg-white/5 transition-colors <?php echo empty($mat['included']) ? 'row-inactive' : ''; ?>">
                                        <td class="py-3 px-4 text-center">
                                            <input type="checkbox" name="materials[<?php echo $index; ?>][included]" value="1" <?php echo !empty($mat['included']) ? 'checked' : ''; ?> onchange="toggleRowActive(this)" class="rounded border-white/20 bg-background text-primary focus:ring-primary focus:ring-offset-background">
                                        </td>
                                        <td class="py-3 px-4">
                                            <input class="w-12 text-center glass-input rounded px-2 py-1 text-sm" type="text" name="materials[<?php echo $index; ?>][sr]" value="<?php echo htmlspecialchars($mat['sr']); ?>" <?php echo empty($mat['included']) ? 'disabled' : ''; ?>>
                                        </td>
                                        <td class="py-3 px-4">
                                            <textarea class="w-full min-w-[150px] glass-input rounded px-3 py-1.5 text-sm" name="materials[<?php echo $index; ?>][eq]" rows="2" <?php echo empty($mat['included']) ? 'disabled' : ''; ?>><?php echo htmlspecialchars($mat['eq']); ?></textarea>
                                        </td>
                                        <td class="py-3 px-4">
                                            <textarea class="w-full min-w-[250px] glass-input rounded px-3 py-1.5 text-sm" name="materials[<?php echo $index; ?>][desc]" rows="2" <?php echo empty($mat['included']) ? 'disabled' : ''; ?>><?php echo htmlspecialchars($mat['desc']); ?></textarea>
                                        </td>
                                        <td class="py-3 px-4">
                                            <input class="w-20 glass-input rounded px-3 py-1.5 text-sm" type="text" name="materials[<?php echo $index; ?>][qty]" value="<?php echo htmlspecialchars($mat['qty']); ?>" <?php echo empty($mat['included']) ? 'disabled' : ''; ?>>
                                        </td>
                                        <td class="py-3 px-4">
                                            <input class="w-20 glass-input rounded px-3 py-1.5 text-sm" type="text" name="materials[<?php echo $index; ?>][unit]" value="<?php echo htmlspecialchars($mat['unit']); ?>" <?php echo empty($mat['included']) ? 'disabled' : ''; ?>>
                                        </td>
                                        <td class="py-3 px-4">
                                            <textarea class="w-full min-w-[150px] glass-input rounded px-3 py-1.5 text-sm" name="materials[<?php echo $index; ?>][make]" rows="2" <?php echo empty($mat['included']) ? 'disabled' : ''; ?>><?php echo htmlspecialchars($mat['make']); ?></textarea>
                                        </td>
                                        <td class="py-3 px-4 text-center">
                                            <button type="button" class="text-error hover:text-red-500 transition-colors" onclick="removeMaterialRow(<?php echo $index; ?>)">
                                                <span class="material-symbols-outlined" style="font-size: 20px;">delete</span>
                                            </button>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </section>

                <!-- B) Key Technical Features & Compliance Standards -->
                <section class="glass-panel rounded-xl p-6">
                    <div class="flex items-center justify-between mb-6 border-b border-white/10 pb-4">
                        <div class="flex items-center gap-3">
                            <span class="material-symbols-outlined text-primary" style="font-size: 22px;">verified_user</span>
                            <div>
                                <h3 class="text-lg font-bold text-on-surface">B) Key Technical Features & Compliance Standards</h3>
                                <p class="text-xs text-on-surface-variant mt-0.5">Editable technical features, standards & compliance highlights</p>
                            </div>
                        </div>
                        <button type="button" class="btn-secondary px-3 py-1.5 rounded-lg flex items-center gap-2 text-xs" onclick="addTechFeature()">
                            <span class="material-symbols-outlined" style="font-size: 16px;">add</span>
                            Add Feature
                        </button>
                    </div>
                    <div id="techFeaturesContainer" class="flex flex-col gap-4">
                        <?php foreach ($tech_features as $index => $tf): ?>
                            <div class="glass-panel rounded-lg p-4 relative group border border-white/5" id="tech_feature_row_<?php echo $index; ?>">
                                <button type="button" class="absolute top-3 right-3 text-error hover:text-red-500 transition-colors" onclick="removeTechFeature('tech_feature_row_<?php echo $index; ?>')">
                                    <span class="material-symbols-outlined" style="font-size: 20px;">delete</span>
                                </button>
                                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                    <div class="space-y-1 md:col-span-1">
                                        <label class="text-xs font-semibold text-on-surface-variant uppercase tracking-wider block">Feature Title</label>
                                        <input class="w-full glass-input rounded-lg px-3 py-2 text-sm font-semibold" type="text" name="tech_features[<?php echo $index; ?>][title]" value="<?php echo htmlspecialchars($tf['title'] ?? ''); ?>" placeholder="e.g. Solar PV Modules" required>
                                    </div>
                                    <div class="space-y-1 md:col-span-2">
                                        <label class="text-xs font-semibold text-on-surface-variant uppercase tracking-wider block">Description & Specifications</label>
                                        <textarea class="w-full glass-input rounded-lg px-3 py-2 text-sm" name="tech_features[<?php echo $index; ?>][desc]" rows="2" placeholder="Feature details..." required><?php echo htmlspecialchars($tf['desc'] ?? ''); ?></textarea>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </section>

                <!-- 4. Scope of Work (MR Solar & Client) -->
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                    <!-- MR Solar Scope -->
                    <section class="glass-panel rounded-xl p-6">
                        <div class="flex items-center justify-between mb-6 border-b border-white/10 pb-4">
                            <div class="flex items-center gap-3">
                                <span class="material-symbols-outlined text-primary" style="font-size: 22px;">engineering</span>
                                <h3 class="text-lg font-bold text-on-surface">M R Solar Scope of Work</h3>
                            </div>
                            <button type="button" class="btn-secondary px-3 py-1.5 rounded-lg flex items-center gap-2 text-xs" onclick="addScopeItem('mr_solar')">
                                <span class="material-symbols-outlined" style="font-size: 16px;">add</span>
                                Add
                            </button>
                        </div>
                        <div id="mrSolarScopeContainer" class="flex flex-col gap-3">
                            <?php foreach ($scope_mr_solar as $index => $item): ?>
                                <div class="flex items-center gap-3" id="mr_solar_item_<?php echo $index; ?>">
                                    <input class="flex-1 glass-input rounded-lg px-4 py-2.5 text-sm" type="text" name="scope_mr_solar[]" value="<?php echo htmlspecialchars($item); ?>">
                                    <button type="button" class="text-error hover:text-red-500 transition-colors" onclick="removeScopeItem('mr_solar_item_<?php echo $index; ?>')">
                                        <span class="material-symbols-outlined" style="font-size: 20px;">delete</span>
                                    </button>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </section>

                    <!-- Client Scope -->
                    <section class="glass-panel rounded-xl p-6">
                        <div class="flex items-center justify-between mb-6 border-b border-white/10 pb-4">
                            <div class="flex items-center gap-3">
                                <span class="material-symbols-outlined text-primary" style="font-size: 22px;">assignment_ind</span>
                                <h3 class="text-lg font-bold text-on-surface">Client Scope of Work</h3>
                            </div>
                            <button type="button" class="btn-secondary px-3 py-1.5 rounded-lg flex items-center gap-2 text-xs" onclick="addScopeItem('client')">
                                <span class="material-symbols-outlined" style="font-size: 16px;">add</span>
                                Add
                            </button>
                        </div>
                        <div id="clientScopeContainer" class="flex flex-col gap-3">
                            <?php foreach ($scope_client as $index => $item): ?>
                                <div class="flex items-center gap-3" id="client_item_<?php echo $index; ?>">
                                    <input class="flex-1 glass-input rounded-lg px-4 py-2.5 text-sm" type="text" name="scope_client[]" value="<?php echo htmlspecialchars($item); ?>">
                                    <button type="button" class="text-error hover:text-red-500 transition-colors" onclick="removeScopeItem('client_item_<?php echo $index; ?>')">
                                        <span class="material-symbols-outlined" style="font-size: 20px;">delete</span>
                                    </button>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </section>
                </div>

                <!-- C) Quality Assurance & System Execution Commitment -->
                <section class="glass-panel rounded-xl p-6">
                    <div class="flex items-center justify-between mb-6 border-b border-white/10 pb-4">
                        <div class="flex items-center gap-3">
                            <span class="material-symbols-outlined text-primary" style="font-size: 22px;">verified</span>
                            <div>
                                <h3 class="text-lg font-bold text-on-surface">C) Quality Assurance & System Execution Commitment</h3>
                                <p class="text-xs text-on-surface-variant mt-0.5">Editable quality, safety standards & service commitments</p>
                            </div>
                        </div>
                        <button type="button" class="btn-secondary px-3 py-1.5 rounded-lg flex items-center gap-2 text-xs" onclick="addCommitmentItem()">
                            <span class="material-symbols-outlined" style="font-size: 16px;">add</span>
                            Add Commitment
                        </button>
                    </div>
                    <div id="commitmentContainer" class="flex flex-col gap-3">
                        <?php foreach ($commitments as $index => $item): ?>
                            <div class="flex items-center gap-3" id="commitment_item_<?php echo $index; ?>">
                                <input class="flex-1 glass-input rounded-lg px-4 py-2.5 text-sm" type="text" name="commitments[]" value="<?php echo htmlspecialchars($item); ?>" required>
                                <button type="button" class="text-error hover:text-red-500 transition-colors" onclick="removeScopeItem('commitment_item_<?php echo $index; ?>')">
                                    <span class="material-symbols-outlined" style="font-size: 20px;">delete</span>
                                </button>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </section>

                <!-- 5. Terms & Conditions -->
                <section class="glass-panel rounded-xl p-6">
                    <div class="flex items-center gap-3 mb-6 border-b border-white/10 pb-4">
                        <span class="material-symbols-outlined text-primary" style="font-size: 22px;">gavel</span>
                        <h3 class="text-lg font-bold text-on-surface">Terms & Conditions</h3>
                    </div>
                    
                    <div class="space-y-6">
                        <div class="space-y-2">
                            <label class="text-xs font-semibold text-on-surface-variant uppercase tracking-wider block">I] Payment Terms (One item per line)</label>
                            <textarea class="w-full glass-input rounded-lg px-4 py-3 text-sm" name="payment_terms" rows="4"><?php echo htmlspecialchars($payment_terms); ?></textarea>
                        </div>

                        <div class="space-y-2">
                            <label class="text-xs font-semibold text-on-surface-variant uppercase tracking-wider block">I] Warranty Terms (One item per line)</label>
                            <textarea class="w-full glass-input rounded-lg px-4 py-3 text-sm" name="warranty_terms" rows="3"><?php echo htmlspecialchars($warranty_terms); ?></textarea>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                            <div class="space-y-2">
                                <label for="delivery_period" class="text-xs font-semibold text-on-surface-variant uppercase tracking-wider block">II] Delivery Period</label>
                                <input class="w-full glass-input rounded-lg px-4 py-3 text-sm" type="text" id="delivery_period" name="delivery_period" value="<?php echo htmlspecialchars($delivery_period); ?>">
                            </div>
                            <div class="space-y-2">
                                <label for="commissioning_terms" class="text-xs font-semibold text-on-surface-variant uppercase tracking-wider block">III] Commissioning</label>
                                <input class="w-full glass-input rounded-lg px-4 py-3 text-sm" type="text" id="commissioning_terms" name="commissioning_terms" value="<?php echo htmlspecialchars($commissioning_terms); ?>">
                            </div>
                            <div class="space-y-2">
                                <label for="validity_terms" class="text-xs font-semibold text-on-surface-variant uppercase tracking-wider block">IV] Validity of Offer</label>
                                <input class="w-full glass-input rounded-lg px-4 py-3 text-sm" type="text" id="validity_terms" name="validity_terms" value="<?php echo htmlspecialchars($validity_terms); ?>">
                            </div>
                        </div>

                        <div class="space-y-2">
                            <label class="text-xs font-semibold text-on-surface-variant uppercase tracking-wider block">V] General Terms & Conditions (One item per line)</label>
                            <textarea class="w-full glass-input rounded-lg px-4 py-3 text-sm" name="general_terms" rows="5"><?php echo htmlspecialchars($general_terms); ?></textarea>
                        </div>
                    </div>
                </section>

                <!-- Final Submit Button -->
                <div class="flex flex-wrap justify-end gap-4 pb-12">
                    <a href="dashboard.php" class="btn-secondary px-6 py-3 rounded-lg text-sm text-center">
                        Cancel
                    </a>
                    <button type="submit" name="export_format" value="pdf" class="btn-primary px-8 py-3 rounded-lg text-sm flex items-center gap-2">
                        <span class="material-symbols-outlined" style="font-size: 18px;">picture_as_pdf</span>
                        <?php echo $editing_proposal ? 'Update & Download PDF' : 'Save & Download PDF'; ?>
                    </button>
                </div>
            </form>
        <?php endif; ?>

        <!-- Footer -->
        <footer class="mt-auto border-t border-white/5 pt-6 pb-6 text-center text-xs text-on-surface-variant">
            <p>&copy; 2026 Mr Solar. All rights reserved. Powered by Mr Solar.</p>
        </footer>
    </main>

    <!-- Scripts -->
    <script>
        let capacityCount = <?php echo count($capacities); ?>;
        let materialCount = <?php echo count($materials); ?>;
        let mrSolarScopeCount = <?php echo count($scope_mr_solar); ?>;
        let clientScopeCount = <?php echo count($scope_client); ?>;
        let commitmentCount = <?php echo count($commitments); ?>;
        let techFeatureCount = <?php echo count($tech_features); ?>;

        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebar-overlay');
            
            sidebar.classList.toggle('hidden');
            sidebar.classList.toggle('flex');
            overlay.classList.toggle('hidden');
        }

        function addCapacity() {
            const container = document.getElementById('capacityContainer');
            const newDiv = document.createElement('div');
            newDiv.className = 'glass-panel rounded-lg p-6 relative group mb-4';
            newDiv.id = `capacity_row_${capacityCount}`;
            
            newDiv.innerHTML = `
                <button type="button" class="absolute top-4 right-4 text-error hover:text-red-500 transition-colors" onclick="removeCapacity(${capacityCount})">
                    <span class="material-symbols-outlined" style="font-size: 20px;">delete</span>
                </button>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-4">
                    <div class="space-y-2">
                        <label class="text-xs font-semibold text-on-surface-variant uppercase tracking-wider block">Capacity Label (e.g. 10.0 KW)</label>
                        <input class="w-full glass-input rounded-lg px-4 py-3 text-sm" type="text" name="capacities[${capacityCount}][label]" placeholder="e.g. 10.0 KW" oninput="updateDescription(this)" required>
                    </div>
                    <div class="space-y-2">
                        <label class="text-xs font-semibold text-on-surface-variant uppercase tracking-wider block">Price (INR, e.g. 5,50,000-00)</label>
                        <input class="w-full glass-input rounded-lg px-4 py-3 text-sm" type="text" name="capacities[${capacityCount}][price]" placeholder="e.g. 5,50,000-00" required>
                    </div>
                </div>
                <div class="flex items-center gap-3 mb-4 bg-primary/10 p-3 rounded-lg border border-primary/20">
                    <input type="checkbox" id="pm_suryaghar_${capacityCount}" 
                           onchange="togglePmSuryaghar(this, ${capacityCount})" 
                           class="w-4 h-4 rounded border-white/20 bg-background text-primary focus:ring-primary cursor-pointer">
                    <label for="pm_suryaghar_${capacityCount}" class="text-xs font-semibold text-on-surface cursor-pointer select-none flex items-center gap-2">
                        <span class="material-symbols-outlined text-primary" style="font-size: 18px;">auto_awesome</span>
                        <span>PM Surya Ghar Muft Bijli Yojana (-₹78,000 Subsidy)</span>
                    </label>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-4">
                    <div class="space-y-2">
                        <label class="text-xs font-semibold text-on-surface-variant uppercase tracking-wider block">Subsidy Label / Name (Optional)</label>
                        <input class="w-full glass-input rounded-lg px-4 py-3 text-sm" type="text" id="subsidy_label_${capacityCount}" name="capacities[${capacityCount}][subsidy_label]" placeholder="e.g. LESS: PM Surya Ghar Muft Bijli Yojana Subsidy Benefit:">
                    </div>
                    <div class="space-y-2">
                        <label class="text-xs font-semibold text-on-surface-variant uppercase tracking-wider block">Subsidy Amount (Optional)</label>
                        <input class="w-full glass-input rounded-lg px-4 py-3 text-sm" type="text" id="subsidy_amount_${capacityCount}" name="capacities[${capacityCount}][subsidy_amount]" placeholder="e.g. 78,000.00">
                    </div>
                </div>
                <div class="space-y-2">
                    <label class="text-xs font-semibold text-on-surface-variant uppercase tracking-wider block">Commercial Activity Description</label>
                    <textarea class="w-full glass-input rounded-lg px-4 py-3 text-sm" name="capacities[${capacityCount}][desc]" rows="3" required>Design, Supply, Installation & Commissioning of [Capacity] Grid Tie Roof Top Solar PV Generating System with Net Meter arrangement and Inverter.</textarea>
                </div>
            `;
            container.appendChild(newDiv);
            capacityCount++;
        }

        function togglePmSuryaghar(checkbox, index) {
            const labelInput = document.getElementById(`subsidy_label_${index}`);
            const amountInput = document.getElementById(`subsidy_amount_${index}`);
            if (checkbox.checked) {
                if (labelInput && !labelInput.value) {
                    labelInput.value = "LESS: PM Surya Ghar Muft Bijli Yojana Subsidy Benefit:";
                }
                if (amountInput && !amountInput.value) {
                    amountInput.value = "78,000.00";
                }
            } else {
                if (labelInput && labelInput.value.includes("PM Surya Ghar")) {
                    labelInput.value = "";
                }
                if (amountInput && (amountInput.value.includes("78,000") || amountInput.value.includes("78000"))) {
                    amountInput.value = "";
                }
            }
        }

        function removeCapacity(id) {
            const el = document.getElementById(`capacity_row_${id}`);
            if (el) el.remove();
        }

        function addMaterialRow() {
            const tbody = document.getElementById('materialsTableBody');
            const newTr = document.createElement('tr');
            newTr.id = `material_row_${materialCount}`;
            newTr.className = 'border-b border-white/5 hover:bg-white/5 transition-colors';
            
            newTr.innerHTML = `
                <td class="py-3 px-4 text-center">
                    <input type="checkbox" name="materials[${materialCount}][included]" value="1" checked onchange="toggleRowActive(this)" class="rounded border-white/20 bg-background text-primary focus:ring-primary focus:ring-offset-background">
                </td>
                <td class="py-3 px-4"><input class="w-12 text-center glass-input rounded px-2 py-1 text-sm" type="text" name="materials[${materialCount}][sr]" value="${materialCount + 1}"></td>
                <td class="py-3 px-4"><textarea class="w-full min-w-[150px] glass-input rounded px-3 py-1.5 text-sm" name="materials[${materialCount}][eq]" rows="2" placeholder="Equipment Name" required></textarea></td>
                <td class="py-3 px-4"><textarea class="w-full min-w-[250px] glass-input rounded px-3 py-1.5 text-sm" name="materials[${materialCount}][desc]" rows="2" placeholder="Specifications" required></textarea></td>
                <td class="py-3 px-4"><input class="w-20 glass-input rounded px-3 py-1.5 text-sm" type="text" name="materials[${materialCount}][qty]" placeholder="Qty" required></td>
                <td class="py-3 px-4"><input class="w-20 glass-input rounded px-3 py-1.5 text-sm" type="text" name="materials[${materialCount}][unit]" placeholder="Unit" required></td>
                <td class="py-3 px-4"><textarea class="w-full min-w-[150px] glass-input rounded px-3 py-1.5 text-sm" name="materials[${materialCount}][make]" rows="2" placeholder="Make / Brand" required></textarea></td>
                <td class="py-3 px-4 text-center">
                    <button type="button" class="text-error hover:text-red-500 transition-colors" onclick="removeMaterialRow(${materialCount})">
                        <span class="material-symbols-outlined" style="font-size: 20px;">delete</span>
                    </button>
                </td>
            `;
            tbody.appendChild(newTr);
            materialCount++;
        }

        function removeMaterialRow(id) {
            const el = document.getElementById(`material_row_${id}`);
            if (el) el.remove();
        }

        function toggleRowActive(checkbox) {
            const row = checkbox.closest('tr');
            const inputs = row.querySelectorAll('input:not([type="checkbox"]), textarea');
            if (checkbox.checked) {
                row.classList.remove('row-inactive');
                row.classList.remove('opacity-45');
                inputs.forEach(input => input.disabled = false);
            } else {
                row.classList.add('row-inactive');
                row.classList.add('opacity-45');
                inputs.forEach(input => input.disabled = true);
            }
        }

        function updateDescription(input) {
            const card = input.closest('.glass-panel');
            const textarea = card.querySelector('textarea');
            const val = input.value.trim() || '[Capacity]';
            
            // Matches any text starting with "Design, Supply..." up to "...arrangement and Inverter."
            const defaultPattern = /^Design,\s*Supply,\s*Installation\s*&\s*Commissioning\s*of\s*.*?\s*Grid\s*Tie\s*Roof\s*Top\s*Solar\s*PV\s*Generating\s*System\s*with\s*Net\s*Meter\s*arrangement\s*and\s*Inverter\.?$/i;
            
            const newText = `Design, Supply, Installation & Commissioning of ${val} Grid Tie Roof Top Solar PV Generating System with Net Meter arrangement and Inverter.`;
            
            if (!textarea.value || defaultPattern.test(textarea.value.trim())) {
                textarea.value = newText;
            }
        }

        function addScopeItem(type) {
            const container = type === 'mr_solar' 
                ? document.getElementById('mrSolarScopeContainer') 
                : document.getElementById('clientScopeContainer');
            
            const count = type === 'mr_solar' ? mrSolarScopeCount : clientScopeCount;
            const itemId = `${type}_item_${count}`;
            
            const newDiv = document.createElement('div');
            newDiv.className = 'flex items-center gap-3';
            newDiv.id = itemId;
            
            newDiv.innerHTML = `
                <input class="flex-1 glass-input rounded-lg px-4 py-2.5 text-sm" type="text" name="scope_${type}[]" placeholder="Scope item description" required>
                <button type="button" class="text-error hover:text-red-500 transition-colors" onclick="removeScopeItem('${itemId}')">
                    <span class="material-symbols-outlined" style="font-size: 20px;">delete</span>
                </button>
            `;
            container.appendChild(newDiv);
            
            if (type === 'mr_solar') mrSolarScopeCount++;
            else clientScopeCount++;
        }

        function removeScopeItem(id) {
            const el = document.getElementById(id);
            if (el) el.remove();
        }

        function addCommitmentItem() {
            const container = document.getElementById('commitmentContainer');
            const itemId = `commitment_item_${commitmentCount}`;
            
            const newDiv = document.createElement('div');
            newDiv.className = 'flex items-center gap-3';
            newDiv.id = itemId;
            
            newDiv.innerHTML = `
                <input class="flex-1 glass-input rounded-lg px-4 py-2.5 text-sm" type="text" name="commitments[]" placeholder="Commitment item description" required>
                <button type="button" class="text-error hover:text-red-500 transition-colors" onclick="removeScopeItem('${itemId}')">
                    <span class="material-symbols-outlined" style="font-size: 20px;">delete</span>
                </button>
            `;
            container.appendChild(newDiv);
            commitmentCount++;
        }

        function addTechFeature() {
            const container = document.getElementById('techFeaturesContainer');
            const rowId = `tech_feature_row_${techFeatureCount}`;
            
            const newDiv = document.createElement('div');
            newDiv.className = 'glass-panel rounded-lg p-4 relative group border border-white/5';
            newDiv.id = rowId;
            
            newDiv.innerHTML = `
                <button type="button" class="absolute top-3 right-3 text-error hover:text-red-500 transition-colors" onclick="removeTechFeature('${rowId}')">
                    <span class="material-symbols-outlined" style="font-size: 20px;">delete</span>
                </button>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div class="space-y-1 md:col-span-1">
                        <label class="text-xs font-semibold text-on-surface-variant uppercase tracking-wider block">Feature Title</label>
                        <input class="w-full glass-input rounded-lg px-3 py-2 text-sm font-semibold" type="text" name="tech_features[${techFeatureCount}][title]" placeholder="e.g. Solar PV Modules" required>
                    </div>
                    <div class="space-y-1 md:col-span-2">
                        <label class="text-xs font-semibold text-on-surface-variant uppercase tracking-wider block">Description & Specifications</label>
                        <textarea class="w-full glass-input rounded-lg px-3 py-2 text-sm" name="tech_features[${techFeatureCount}][desc]" rows="2" placeholder="Feature details..." required></textarea>
                    </div>
                </div>
            `;
            container.appendChild(newDiv);
            techFeatureCount++;
        }

        function removeTechFeature(id) {
            const el = document.getElementById(id);
            if (el) el.remove();
        }
    </script>
</body>
</html>
