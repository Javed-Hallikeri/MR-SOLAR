-- Create Database
-- Note: On shared hosting (like InfinityFree), you cannot create databases via SQL.
-- Create the database via your hosting control panel first, then import this file.
-- CREATE DATABASE IF NOT EXISTS `mrsolar_db` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
-- USE `mrsolar_db`;


-- 1. Proposals Table
CREATE TABLE IF NOT EXISTS `proposals` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `ref_no` VARCHAR(100) NOT NULL,
  `proposal_date` VARCHAR(50) NOT NULL,
  `consumer_no` VARCHAR(100) NOT NULL,
  `client_name` VARCHAR(255) NOT NULL,
  `proprietor` VARCHAR(255) DEFAULT NULL,
  `address_1` VARCHAR(255) NOT NULL,
  `address_2` VARCHAR(255) NOT NULL,
  `taluka_dist` VARCHAR(255) NOT NULL,
  `payment_terms` TEXT NOT NULL,
  `warranty_terms` TEXT NOT NULL,
  `delivery_period` VARCHAR(255) NOT NULL,
  `commissioning_terms` VARCHAR(255) NOT NULL,
  `validity_terms` VARCHAR(255) NOT NULL,
  `general_terms` TEXT NOT NULL,
  `commitments` TEXT DEFAULT NULL,
  `tech_features` TEXT DEFAULT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- 2. Proposal Capacities Table
CREATE TABLE IF NOT EXISTS `proposal_capacities` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `proposal_id` INT NOT NULL,
  `label` VARCHAR(50) NOT NULL,
  `price` VARCHAR(50) NOT NULL,
  `description` TEXT NOT NULL,
  `subsidy_label` VARCHAR(255) DEFAULT NULL,
  `subsidy_amount` VARCHAR(100) DEFAULT NULL,
  FOREIGN KEY (`proposal_id`) REFERENCES `proposals`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB;

-- 3. Proposal Materials Table
CREATE TABLE IF NOT EXISTS `proposal_materials` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `proposal_id` INT NOT NULL,
  `sr_no` VARCHAR(10) NOT NULL,
  `equipment` VARCHAR(255) NOT NULL,
  `description` TEXT NOT NULL,
  `qty` VARCHAR(50) NOT NULL,
  `unit` VARCHAR(50) NOT NULL,
  `make` VARCHAR(255) NOT NULL,
  FOREIGN KEY (`proposal_id`) REFERENCES `proposals`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB;

-- 4. Proposal Scopes Table
CREATE TABLE IF NOT EXISTS `proposal_scopes` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `proposal_id` INT NOT NULL,
  `scope_type` ENUM('mr_solar', 'client') NOT NULL,
  `description` TEXT NOT NULL,
  FOREIGN KEY (`proposal_id`) REFERENCES `proposals`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB;

-- 5. Default Materials Table
CREATE TABLE IF NOT EXISTS `default_materials` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `sr_no` VARCHAR(10) NOT NULL,
  `equipment` VARCHAR(255) NOT NULL,
  `description` TEXT NOT NULL,
  `qty` VARCHAR(50) NOT NULL,
  `unit` VARCHAR(50) NOT NULL,
  `make` VARCHAR(255) NOT NULL
) ENGINE=InnoDB;

-- 6. Default Scopes Table
CREATE TABLE IF NOT EXISTS `default_scopes` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `scope_type` ENUM('mr_solar', 'client') NOT NULL,
  `description` TEXT NOT NULL
) ENGINE=InnoDB;

-- 7. Default Terms Table
CREATE TABLE IF NOT EXISTS `default_terms` (
  `key_name` VARCHAR(50) PRIMARY KEY,
  `content` TEXT NOT NULL
) ENGINE=InnoDB;

-- ================= SEED DATA =================

-- Seed Default Materials
INSERT INTO `default_materials` (`sr_no`, `equipment`, `description`, `qty`, `unit`, `make`) VALUES
('1', 'Solar Modules', '545 / 595 WP TOP CON - BIFICIAL NON DCR PV MODULE', 'As Req.', 'Nos.', 'RENEW SYS / VIKRAM /ADANI'),
('2', 'Grid Tie Inverter', '3.0 / 5.0 KW Inverter with Remote Monitoring System.', 'As Req.', 'No.', 'EVVO / SUN GROW'),
('3', 'Structure', 'Module mounting GPS structure with appropriate Analysis for load\r\nIF ELEVATED STRUCTURE REQUIRED EXTRA COST AS PER ACTUAL)', '1', 'Set.', 'ISI Standard'),
('4', 'DC Cables', '4 Sq. mm. Solar Grade, UV', 'As Req.', 'Mtr.', 'POLYCAB'),
('5', 'AC Cable', 'Conforming to electrical standards and sizes as per requirement of the system.', 'As Req.', 'Mtr.', 'POLYCAB'),
('6', 'Earthing', 'Bentonite Earthing with 25 Sq.mm copper Cuflex wire.(1 Mtr. Copper Bonded Rod With Earthing Pit)', '2', 'Nos.', 'Reputed.'),
('7', 'LA', 'Copper bonded With Bentonite Earthing', '1', 'No.', 'IE Standard.'),
('9', 'ACDB', 'As per Standards', '1', 'Nos.', 'Shree Electrical'),
('10', 'DCDB', 'As per Standards', '1', 'Nos.', 'Shree Electrical'),
('11', 'Net Meter and Gen Meter', 'As per MSEDCL Requirement', '1', 'Set.', 'IE Standard');

-- Seed Default Scopes
INSERT INTO `default_scopes` (`scope_type`, `description`) VALUES
('mr_solar', 'Design of Solar Power Plant.'),
('mr_solar', 'Shadow Analysis.'),
('mr_solar', 'Supply of all Equipments as per BOM.'),
('mr_solar', 'Installation & Monitoring of Solar PV Modules on Roof Top.'),
('mr_solar', 'Installation & Commissioning of Inverters, RMS, DCDB, ACDB, Earthing System & All Other Items Associated With Subject Solar System BOM.'),
('mr_solar', 'Associated Cabling and Electrical Works of Solar Plants.'),
('mr_solar', 'Installation and Commissioning of Net Meter, including MSEDCL liasoning.'),
('mr_solar', 'ONE Year Annual Maintenance excluding washing.'),
('client', 'Shadow free & south facing area.'),
('client', 'Computer & Internet connectivity for Remote Monitoring System.'),
('client', 'Customer shall provide roof access with proper Lift/Ladder/Staircase.'),
('client', 'Water and power during commissioning.'),
('client', 'Area for stocking the material as per the phase wise installation.');

-- Seed Default Terms
INSERT INTO `default_terms` (`key_name`, `content`) VALUES
('payment_terms', '70% Advance along with Purchase Order.\r\n25% Against Proforma Invoice before Delivery of Material.\r\n5% After Installation of System.\r\nOnline application fee & Meter Testing Charges should be paid by consumer.'),
('warranty_terms', 'Inverter Manufacturing warranty for 10 years from the date of commissioning.\r\nManufacturer warranty 30 Years for performance of TOP CON Solar PV modules is 90% power efficiency for 10 years and 80% Power Efficiency for next 20 years.'),
('delivery_period', 'Within 45-90 Days from the Receipt of P.O. & advance payment.'),
('commissioning_terms', 'Commissioning of the system will be done within 30 days after the delivery of all components.'),
('validity_terms', 'The price quoted us along with this proposal is valid till 15 Days from the date of quotation.'),
('general_terms', 'All the expenses and charges are included for installation, such as transport, toll, lifting, and labor charges including MSEDCL liasoning.\r\nWe will take precaution to stop and protect present water proof conditions of roof.\r\nPerformance Life of project will be up to 25 years.\r\nQuotation can be used for bank loan.\r\n1 Year AMC Free available excluding washing.'),
('commitments', '1. Standard Engineering: All structural & electrical works conform strictly to IS/IEC solar PV installation standards.\r\n2. Safety Compliance: Integrated AC/DC Surge Protection, UV-resistant cables & dual-grounding protection.\r\n3. Net Metering Coordination: End-to-end liaison with MSEDCL officers for smooth meter testing & grid synchronization.\r\n4. Free Service Support: 5 years of comprehensive technical support and periodic maintenance inspection.'),
('tech_features', '[{"title":"Solar PV Modules","desc":"High-efficiency Mono PERC Half-Cut DCR Modules with positive power tolerance, PID resistant cells, and IP68 weatherproof junction box."},{"title":"Grid Tie Inverter","desc":"Advanced string inverter with >98.5% efficiency, real-time Wi-Fi remote performance monitoring, MPPT tracking & built-in safety disconnect."},{"title":"Mounting Structure","desc":"Heavy-duty Hot-Dip Galvanized Iron (GI) structure engineered to withstand wind speeds up to 150 km/hr with stainless steel hardware."},{"title":"Safety & Protection","desc":"Dedicated ACDB & DCDB boxes with Type-II Surge Protection Devices (SPD), MCBs, fuses, and chemical gel grounding pits for zero leakage."}]');
