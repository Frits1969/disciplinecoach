-- =========================================================================
-- DisciplineCoach
-- Joomla 6 Component
-- =========================================================================
--
-- File        : 0.1.6.sql
-- Path        : administrator/sql/updates/mysql/0.1.6.sql
-- Purpose     : Creates the discipline requests table.
--
-- Author      : Frits van Leeuwen
-- Created     : 2026-11-28
-- Modified    : 2026-11-28
-- Version     : 0.1.6
--
-- Copyright   : Copyright (C) 2026 Frits van Leeuwen
-- License     : GNU General Public License version 2 or later
--
-- =========================================================================

CREATE TABLE IF NOT EXISTS `#__dc_discipline_requests`
(
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,

    `user_id` INT UNSIGNED NOT NULL,

    `discipline_name` VARCHAR(255) NOT NULL,

    `discipline_id` INT UNSIGNED NULL,

    `request_text` TEXT NULL,

    `wants_moderator` TINYINT(1) NOT NULL DEFAULT 0,

    `status` VARCHAR(20) NOT NULL DEFAULT 'pending',

    `requested` DATETIME NOT NULL,

    `processed` DATETIME NULL,

    `processed_by` INT UNSIGNED NULL,

    `remarks` TEXT NULL,

    PRIMARY KEY (`id`),

    KEY `idx_user_id` (`user_id`),

    KEY `idx_status` (`status`),

    KEY `idx_discipline_id` (`discipline_id`)
)
ENGINE=InnoDB
DEFAULT CHARSET=utf8mb4
DEFAULT COLLATE=utf8mb4_unicode_ci;
