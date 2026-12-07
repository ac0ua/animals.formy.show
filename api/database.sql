-- Starter MySQL Schema for animals.formy.show
-- Exhibitor animal & herd management linked to central formy.show accounts and shows.

CREATE TABLE IF NOT EXISTS `afs_animals` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `fms_account_id` INT NOT NULL COMMENT 'Owner account ID from formy.show fms_show_accounts',
  `call_name` VARCHAR(120) NOT NULL,
  `registered_name` VARCHAR(180) DEFAULT NULL,
  `species` VARCHAR(60) NOT NULL COMMENT 'rabbit, cavy, poultry, goat, sheep, cattle, swine, dog, horse, pocket_pet',
  `breed` VARCHAR(120) DEFAULT NULL,
  `variety` VARCHAR(120) DEFAULT NULL,
  `sex` ENUM('male', 'female', 'neutered', 'spayed', 'unknown') NOT NULL DEFAULT 'unknown',
  `identifier_tattoo` VARCHAR(80) DEFAULT NULL COMMENT 'Ear tattoo, leg band, microchip, or tag ID',
  `registration_number` VARCHAR(80) DEFAULT NULL,
  `birth_date` DATE DEFAULT NULL,
  `status` ENUM('active', 'sold', 'retired', 'deceased') NOT NULL DEFAULT 'active',
  `photo_url` VARCHAR(500) DEFAULT NULL,
  `notes` TEXT DEFAULT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  KEY `idx_afs_animals_account` (`fms_account_id`),
  KEY `idx_afs_animals_species` (`species`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `afs_pedigree_links` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `animal_id` INT NOT NULL,
  `sire_animal_id` INT DEFAULT NULL,
  `dam_animal_id` INT DEFAULT NULL,
  `sire_external_name` VARCHAR(180) DEFAULT NULL,
  `sire_external_reg` VARCHAR(80) DEFAULT NULL,
  `dam_external_name` VARCHAR(180) DEFAULT NULL,
  `dam_external_reg` VARCHAR(80) DEFAULT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY `uniq_afs_pedigree_animal` (`animal_id`),
  CONSTRAINT `fk_afs_pedigree_animal` FOREIGN KEY (`animal_id`) REFERENCES `afs_animals` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `afs_health_logs` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `animal_id` INT NOT NULL,
  `log_type` ENUM('weight', 'vaccination', 'treatment', 'breeding', 'note') NOT NULL DEFAULT 'note',
  `recorded_at` DATETIME NOT NULL,
  `weight_value` DECIMAL(8,2) DEFAULT NULL,
  `weight_unit` VARCHAR(16) DEFAULT 'lb',
  `summary` VARCHAR(255) NOT NULL,
  `details` TEXT DEFAULT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  KEY `idx_afs_health_animal` (`animal_id`, `recorded_at`),
  CONSTRAINT `fk_afs_health_animal` FOREIGN KEY (`animal_id`) REFERENCES `afs_animals` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `afs_show_entries` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `fms_account_id` INT NOT NULL,
  `animal_id` INT NOT NULL,
  `formy_show_id` INT NOT NULL COMMENT 'Show ID from formy.show fms_shows',
  `show_name_snapshot` VARCHAR(200) DEFAULT NULL,
  `division_name` VARCHAR(120) DEFAULT NULL,
  `class_name` VARCHAR(120) DEFAULT NULL,
  `entry_status` ENUM('planned', 'entered', 'checked_in', 'scratched', 'completed') NOT NULL DEFAULT 'planned',
  `placement` VARCHAR(80) DEFAULT NULL,
  `leg_awarded` TINYINT(1) NOT NULL DEFAULT 0,
  `notes` TEXT DEFAULT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  KEY `idx_afs_entries_account` (`fms_account_id`),
  KEY `idx_afs_entries_show` (`formy_show_id`),
  CONSTRAINT `fk_afs_entries_animal` FOREIGN KEY (`animal_id`) REFERENCES `afs_animals` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
