<?php
require_once __DIR__ . '/../db.php';

try {
    // Check if commitments column exists in proposals table
    $cols = $pdo->query("SHOW COLUMNS FROM `proposals` LIKE 'commitments'")->fetchAll();
    if (empty($cols)) {
        $pdo->exec("ALTER TABLE `proposals` ADD COLUMN `commitments` TEXT DEFAULT NULL AFTER `general_terms`");
        echo "Added 'commitments' column to 'proposals' table successfully.\n";
    } else {
        echo "'commitments' column already exists in 'proposals' table.\n";
    }

    // Check default_terms seed for commitments
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM `default_terms` WHERE `key_name` = 'commitments'");
    $stmt->execute();
    if ($stmt->fetchColumn() == 0) {
        $default_comm = "1. Standard Engineering: All structural & electrical works conform strictly to IS/IEC solar PV installation standards.\r\n2. Safety Compliance: Integrated AC/DC Surge Protection, UV-resistant cables & dual-grounding protection.\r\n3. Net Metering Coordination: End-to-end liaison with MSEDCL officers for smooth meter testing & grid synchronization.\r\n4. Free Service Support: 5 years of comprehensive technical support and periodic maintenance inspection.";
        $stmt_ins = $pdo->prepare("INSERT INTO `default_terms` (`key_name`, `content`) VALUES ('commitments', ?)");
        $stmt_ins->execute([$default_comm]);
        echo "Added default commitments to 'default_terms' table.\n";
    } else {
        echo "Default commitments already exist in 'default_terms'.\n";
    }

} catch (Exception $e) {
    echo "Migration error: " . $e->getMessage() . "\n";
}
