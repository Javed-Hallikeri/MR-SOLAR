<?php
require_once __DIR__ . '/../db.php';

try {
    // Check if tech_features column exists in proposals table
    $cols = $pdo->query("SHOW COLUMNS FROM `proposals` LIKE 'tech_features'")->fetchAll();
    if (empty($cols)) {
        $pdo->exec("ALTER TABLE `proposals` ADD COLUMN `tech_features` TEXT DEFAULT NULL AFTER `commitments`");
        echo "Added 'tech_features' column to 'proposals' table successfully.\n";
    } else {
        echo "'tech_features' column already exists in 'proposals' table.\n";
    }

    // Check default_terms seed for tech_features
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM `default_terms` WHERE `key_name` = 'tech_features'");
    $stmt->execute();
    if ($stmt->fetchColumn() == 0) {
        $default_features = [
            ['title' => 'Solar PV Modules', 'desc' => 'High-efficiency Mono PERC Half-Cut DCR Modules with positive power tolerance, PID resistant cells, and IP68 weatherproof junction box.'],
            ['title' => 'Grid Tie Inverter', 'desc' => 'Advanced string inverter with >98.5% efficiency, real-time Wi-Fi remote performance monitoring, MPPT tracking & built-in safety disconnect.'],
            ['title' => 'Mounting Structure', 'desc' => 'Heavy-duty Hot-Dip Galvanized Iron (GI) structure engineered to withstand wind speeds up to 150 km/hr with stainless steel hardware.'],
            ['title' => 'Safety & Protection', 'desc' => 'Dedicated ACDB & DCDB boxes with Type-II Surge Protection Devices (SPD), MCBs, fuses, and chemical gel grounding pits for zero leakage.']
        ];
        $json_features = json_encode($default_features, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
        
        $stmt_ins = $pdo->prepare("INSERT INTO `default_terms` (`key_name`, `content`) VALUES ('tech_features', ?)");
        $stmt_ins->execute([$json_features]);
        echo "Added default tech_features to 'default_terms' table.\n";
    } else {
        echo "Default tech_features already exist in 'default_terms'.\n";
    }

} catch (Exception $e) {
    echo "Migration error: " . $e->getMessage() . "\n";
}
