-- DisciplineCoach 0.2.2 material catalog upgrade for Joomla prefix moofe_.
-- Back up the database before running this script.
-- Run this script once in phpMyAdmin before using the updated component.
-- The existing material translations and exercise assignments are preserved.

ALTER TABLE `moofe_dc_exercise_materials`
    ADD COLUMN `discipline_id` INT UNSIGNED NULL AFTER `id`;

UPDATE `moofe_dc_exercise_materials` AS `m`
INNER JOIN `moofe_dc_exercises` AS `e`
    ON `e`.`id` = `m`.`exercise_id`
SET `m`.`discipline_id` = `e`.`discipline_id`;

CREATE TABLE `moofe_dc_exercise_material_map`
(
    `exercise_id` INT UNSIGNED NOT NULL,
    `material_id` INT UNSIGNED NOT NULL,
    `ordering`    INT UNSIGNED NOT NULL DEFAULT 0,

    PRIMARY KEY (`exercise_id`, `material_id`),
    KEY `idx_dc_exercise_material_map_material_id` (`material_id`),
    KEY `idx_dc_exercise_material_map_ordering` (`exercise_id`, `ordering`),
    CONSTRAINT `fk_dc_exercise_material_map_exercise`
        FOREIGN KEY (`exercise_id`)
        REFERENCES `moofe_dc_exercises` (`id`)
        ON DELETE CASCADE,
    CONSTRAINT `fk_dc_exercise_material_map_material`
        FOREIGN KEY (`material_id`)
        REFERENCES `moofe_dc_exercise_materials` (`id`)
        ON DELETE CASCADE
)
ENGINE=InnoDB
DEFAULT CHARSET=utf8mb4
DEFAULT COLLATE=utf8mb4_unicode_ci;

INSERT INTO `moofe_dc_exercise_material_map` (`exercise_id`, `material_id`, `ordering`)
SELECT `exercise_id`, `id`, `ordering`
FROM `moofe_dc_exercise_materials`;

ALTER TABLE `moofe_dc_exercise_materials`
    DROP FOREIGN KEY `fk_dc_exercise_materials_exercise`,
    DROP INDEX `idx_dc_exercise_materials_exercise_id`,
    DROP INDEX `idx_dc_exercise_materials_ordering`,
    DROP COLUMN `exercise_id`,
    DROP COLUMN `ordering`,
    MODIFY COLUMN `discipline_id` INT UNSIGNED NOT NULL,
    ADD KEY `idx_dc_exercise_materials_discipline_id` (`discipline_id`),
    ADD CONSTRAINT `fk_dc_exercise_materials_discipline`
        FOREIGN KEY (`discipline_id`)
        REFERENCES `moofe_dc_disciplines` (`id`)
        ON DELETE CASCADE;

SELECT COUNT(*) AS `migrated_exercise_material_links`
FROM `moofe_dc_exercise_material_map`;
