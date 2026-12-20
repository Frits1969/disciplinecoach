--
-- ========================================================================
-- DisciplineCoach
-- Joomla 6 Component
-- ========================================================================
--
-- File        : uninstall.sql
-- Path        : administrator/sql/uninstall/mysql/uninstall.sql
-- Purpose     : Removes all DisciplineCoach database tables during
--               component removal.
--
-- Author      : Frits van Leeuwen
-- Created     : 2026-11-01
-- Modified    : 2026-12-12
-- Version     : 0.2.0
--
-- Copyright   : Copyright (C) 2026 Frits van Leeuwen
-- License     : GNU General Public License version 2 or later
--
-- ========================================================================
--

DROP TABLE IF EXISTS `#__dc_exercise_material_map`;
DROP TABLE IF EXISTS `#__dc_exercise_materials_lang`;
DROP TABLE IF EXISTS `#__dc_exercise_materials`;
DROP TABLE IF EXISTS `#__dc_exercise_tag_map`;
DROP TABLE IF EXISTS `#__dc_tags_lang`;
DROP TABLE IF EXISTS `#__dc_tags`;
DELETE FROM `#__content_types`
WHERE `type_alias` = 'com_disciplinecoach.exercise';
DROP TABLE IF EXISTS `#__dc_exercises_lang`;
DROP TABLE IF EXISTS `#__dc_exercises`;
DROP TABLE IF EXISTS `#__dc_discipline_requests`;
DROP TABLE IF EXISTS `#__dc_discipline_memberships`;
DROP TABLE IF EXISTS `#__dc_disciplines_lang`;
DROP TABLE IF EXISTS `#__dc_disciplines`;
