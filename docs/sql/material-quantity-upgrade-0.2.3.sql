-- DisciplineCoach 0.2.3
-- Replace `#__` with the Joomla database table prefix before running in phpMyAdmin.
ALTER TABLE `#__dc_exercise_material_map`
    ADD COLUMN `quantity` INT UNSIGNED NULL DEFAULT NULL AFTER `ordering`;
