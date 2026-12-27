--
-- ========================================================================
-- DisciplineCoach
-- Joomla 6 Component
-- ========================================================================
--
-- File        : install.sql
-- Path        : administrator/sql/install/mysql/install.sql
-- Purpose     : Initial database schema for DisciplineCoach.
--
-- Author      : Frits van Leeuwen
-- Created     : 2026-09-16
-- Modified    : 2026-12-20
-- Version     : 0.2.2
--
-- Copyright   : Copyright (C) 2026 Frits van Leeuwen
-- License     : GNU General Public License version 2 or later
--
-- ========================================================================
--

CREATE TABLE IF NOT EXISTS `#__dc_disciplines`
(
    `id`            INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `image`         VARCHAR(255) NULL,
    `tags_parent_id` INT UNSIGNED NOT NULL DEFAULT 0,
    `published`     TINYINT(1) NOT NULL DEFAULT 1,
    `created`       DATETIME NOT NULL,
    `created_by`    INT UNSIGNED NOT NULL,
    `modified`      DATETIME NULL,
    `modified_by`   INT UNSIGNED NULL,

    PRIMARY KEY (`id`),

    KEY `idx_published`
    (
        `published`
    ),
    KEY `idx_tags_parent_id`
    (
        `tags_parent_id`
    )

)
ENGINE=InnoDB
DEFAULT CHARSET=utf8mb4
DEFAULT COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------------------

CREATE TABLE IF NOT EXISTS `#__dc_disciplines_lang`
(
    `id`             INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `discipline_id`  INT UNSIGNED NOT NULL,
    `language`       VARCHAR(7) NOT NULL,
    `title`          VARCHAR(100) NOT NULL,
    `alias`          VARCHAR(100) NOT NULL,

    PRIMARY KEY (`id`),

    UNIQUE KEY `idx_discipline_language`
    (
        `discipline_id`,
        `language`
    ),

    UNIQUE KEY `idx_alias_language`
    (
        `alias`,
        `language`
    ),

    KEY `idx_title`
    (
        `title`
    ),

    CONSTRAINT `fk_disciplines_lang_discipline`
        FOREIGN KEY (`discipline_id`)
        REFERENCES `#__dc_disciplines` (`id`)
        ON DELETE CASCADE

)
ENGINE=InnoDB
DEFAULT CHARSET=utf8mb4
DEFAULT COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------------------

CREATE TABLE IF NOT EXISTS `#__dc_discipline_memberships`
(
    `id`              INT UNSIGNED NOT NULL AUTO_INCREMENT,

    `user_id`         INT NOT NULL,
    `discipline_id`   INT UNSIGNED NOT NULL,
    `is_moderator`    TINYINT(1) NOT NULL DEFAULT 0,

    `created`         DATETIME NOT NULL,

    PRIMARY KEY (`id`),

    UNIQUE KEY `idx_user_discipline`
    (
        `user_id`,
        `discipline_id`
    ),

    KEY `idx_user_id`
    (
        `user_id`
    ),

    KEY `idx_discipline_id`
    (
        `discipline_id`
    ),

    KEY `idx_created`
    (
        `created`
    ),

    CONSTRAINT `fk_memberships_user`
        FOREIGN KEY (`user_id`)
        REFERENCES `#__users` (`id`)
        ON DELETE CASCADE,

    CONSTRAINT `fk_memberships_discipline`
        FOREIGN KEY (`discipline_id`)
        REFERENCES `#__dc_disciplines` (`id`)
        ON DELETE CASCADE

)
ENGINE=InnoDB
DEFAULT CHARSET=utf8mb4
DEFAULT COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------------------

CREATE TABLE IF NOT EXISTS `#__dc_discipline_requests`
(
    `id`                INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `user_id`           INT UNSIGNED NOT NULL,
    `discipline_name`   VARCHAR(255) NOT NULL,
    `discipline_id`     INT UNSIGNED NULL,
    `request_text`      TEXT NULL,
    `wants_moderator`   TINYINT(1) NOT NULL DEFAULT 0,
    `status`            VARCHAR(20) NOT NULL DEFAULT 'pending',
    `requested`         DATETIME NOT NULL,
    `processed`         DATETIME NULL,
    `processed_by`      INT UNSIGNED NULL,
    `remarks`           TEXT NULL,

    PRIMARY KEY (`id`),
    KEY `idx_user_id`
    (
        `user_id`
    ),

    KEY `idx_status`
    (
        `status`
    ),

    KEY `idx_discipline_id`
    (
        `discipline_id`
    )
)
ENGINE=InnoDB
DEFAULT CHARSET=utf8mb4
DEFAULT COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `#__dc_exercises` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `discipline_id` INT UNSIGNED NOT NULL,
    `created_by` INT UNSIGNED NOT NULL,
    `image` VARCHAR(255) NOT NULL DEFAULT '',
    `duration` SMALLINT UNSIGNED DEFAULT NULL,
    `published` TINYINT NOT NULL DEFAULT 0,
    `created` DATETIME NOT NULL,
    `modified` DATETIME DEFAULT NULL,
    `modified_by` INT UNSIGNED NOT NULL DEFAULT 0,
    `checked_out` INT UNSIGNED NOT NULL DEFAULT 0,
    `checked_out_time` DATETIME DEFAULT NULL,

    PRIMARY KEY (`id`),
    KEY `idx_dc_exercises_discipline_id` (`discipline_id`),
    KEY `idx_dc_exercises_created_by` (`created_by`),
    KEY `idx_dc_exercises_published` (`published`),
    KEY `idx_dc_exercises_checked_out` (`checked_out`)
)
ENGINE=InnoDB
DEFAULT CHARSET=utf8mb4
DEFAULT COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `#__dc_exercises_lang` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `exercise_id` INT UNSIGNED NOT NULL,
    `language` VARCHAR(10) NOT NULL,
    `title` VARCHAR(255) NOT NULL,
    `alias` VARCHAR(255) NOT NULL DEFAULT '',
    `summary` TEXT DEFAULT NULL,
    `goal` TEXT DEFAULT NULL,
    `materials` TEXT DEFAULT NULL,
    `execution` MEDIUMTEXT DEFAULT NULL,
    `attention_points` TEXT DEFAULT NULL,

    PRIMARY KEY (`id`),
    UNIQUE KEY `idx_dc_exercises_lang_unique` (
        `exercise_id`,
        `language`
    ),
    KEY `idx_dc_exercises_lang_exercise_id` (`exercise_id`),
    KEY `idx_dc_exercises_lang_language` (`language`),
    KEY `idx_dc_exercises_lang_title` (`title`)
)
ENGINE=InnoDB
DEFAULT CHARSET=utf8mb4
DEFAULT COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------------------
-- Register the exercise content type for Joomla tags.
-- ------------------------------------------------------------------------

INSERT INTO `#__content_types`
(
    `type_title`,
    `type_alias`,
    `table`,
    `rules`,
    `field_mappings`,
    `router`,
    `content_history_options`
)
SELECT
    'DisciplineCoach Exercise',
    'com_disciplinecoach.exercise',
    JSON_OBJECT(
        'special',
        JSON_OBJECT(
            'dbtable', '#__dc_exercises',
            'key', 'id',
            'type', 'Exercise',
            'prefix', 'Fvl\\Component\\DisciplineCoach\\Site\\Table\\',
            'config', 'array()'
        ),
        'common',
        JSON_OBJECT(
            'dbtable', '#__ucm_content',
            'key', 'ucm_id',
            'type', 'Corecontent',
            'prefix', 'Joomla\\CMS\\Table\\',
            'config', 'array()'
        )
    ),
    '',
    JSON_OBJECT(
        'common',
        JSON_OBJECT(
            'core_content_item_id', 'id',
            'core_title', 'title',
            'core_state', 'state',
            'core_alias', 'alias',
            'core_created_time', 'created',
            'core_modified_time', 'modified',
            'core_created_user_id', 'created_by',
            'core_modified_user_id', 'modified_by',
            'core_language', 'language',
            'core_access', 'access',
            'core_publish_up', 'null',
            'core_publish_down', 'null',
            'core_body', 'null',
            'core_params', 'null',
            'core_featured', 'null',
            'core_ordering', 'null',
            'core_catid', 'null',
            'asset_id', 'null'
        ),
        'special',
        JSON_OBJECT()
    ),
    '',
    ''
WHERE NOT EXISTS
(
    SELECT 1
    FROM `#__content_types`
    WHERE `type_alias` = 'com_disciplinecoach.exercise'
);

CREATE TABLE IF NOT EXISTS `#__dc_tags`
(
    `id`               INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `discipline_id`    INT UNSIGNED NOT NULL,
    `alias`            VARCHAR(255) NOT NULL,
    `default_language` VARCHAR(10) NOT NULL DEFAULT 'nl-NL',
    `image`            VARCHAR(255) NOT NULL DEFAULT '',
    `published`        TINYINT(1) NOT NULL DEFAULT 1,
    `created`          DATETIME NOT NULL,
    `created_by`       INT UNSIGNED NOT NULL DEFAULT 0,

    PRIMARY KEY (`id`),
    KEY `idx_dc_tags_discipline_id` (`discipline_id`),
    KEY `idx_dc_tags_alias` (`alias`),
    KEY `idx_dc_tags_published` (`published`),
    CONSTRAINT `fk_dc_tags_discipline`
        FOREIGN KEY (`discipline_id`)
        REFERENCES `#__dc_disciplines` (`id`)
        ON DELETE CASCADE
)
ENGINE=InnoDB
DEFAULT CHARSET=utf8mb4
DEFAULT COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `#__dc_tags_lang`
(
    `id`       INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `tag_id`   INT UNSIGNED NOT NULL,
    `language` VARCHAR(10) NOT NULL,
    `title`    VARCHAR(255) NOT NULL,

    PRIMARY KEY (`id`),
    UNIQUE KEY `idx_dc_tags_lang_tag_language` (`tag_id`, `language`),
    KEY `idx_dc_tags_lang_tag_id` (`tag_id`),
    KEY `idx_dc_tags_lang_language` (`language`),
    KEY `idx_dc_tags_lang_title` (`title`),
    CONSTRAINT `fk_dc_tags_lang_tag`
        FOREIGN KEY (`tag_id`)
        REFERENCES `#__dc_tags` (`id`)
        ON DELETE CASCADE
)
ENGINE=InnoDB
DEFAULT CHARSET=utf8mb4
DEFAULT COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `#__dc_exercise_tag_map`
(
    `exercise_id` INT UNSIGNED NOT NULL,
    `tag_id`      INT UNSIGNED NOT NULL,

    PRIMARY KEY (`exercise_id`, `tag_id`),
    KEY `idx_dc_exercise_tag_map_tag_id` (`tag_id`),
    CONSTRAINT `fk_dc_exercise_tag_map_exercise`
        FOREIGN KEY (`exercise_id`)
        REFERENCES `#__dc_exercises` (`id`)
        ON DELETE CASCADE,
    CONSTRAINT `fk_dc_exercise_tag_map_tag`
        FOREIGN KEY (`tag_id`)
        REFERENCES `#__dc_tags` (`id`)
        ON DELETE CASCADE
)
ENGINE=InnoDB
DEFAULT CHARSET=utf8mb4
DEFAULT COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `#__dc_exercise_materials`
(
    `id`               INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `discipline_id`    INT UNSIGNED NOT NULL,
    `default_language` VARCHAR(10) NOT NULL DEFAULT 'nl-NL',
    `image`            VARCHAR(255) NOT NULL DEFAULT '',

    PRIMARY KEY (`id`),
    KEY `idx_dc_exercise_materials_discipline_id` (`discipline_id`),
    CONSTRAINT `fk_dc_exercise_materials_discipline`
        FOREIGN KEY (`discipline_id`)
        REFERENCES `#__dc_disciplines` (`id`)
        ON DELETE CASCADE
)
ENGINE=InnoDB
DEFAULT CHARSET=utf8mb4
DEFAULT COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `#__dc_exercise_materials_lang`
(
    `id`          INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `material_id` INT UNSIGNED NOT NULL,
    `language`    VARCHAR(10) NOT NULL,
    `title`       VARCHAR(255) NOT NULL,

    PRIMARY KEY (`id`),
    UNIQUE KEY `idx_dc_exercise_materials_lang_unique` (`material_id`, `language`),
    KEY `idx_dc_exercise_materials_lang_material_id` (`material_id`),
    KEY `idx_dc_exercise_materials_lang_language` (`language`),
    CONSTRAINT `fk_dc_exercise_materials_lang_material`
        FOREIGN KEY (`material_id`)
        REFERENCES `#__dc_exercise_materials` (`id`)
        ON DELETE CASCADE
)
ENGINE=InnoDB
DEFAULT CHARSET=utf8mb4
DEFAULT COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `#__dc_exercise_material_map`
(
    `exercise_id` INT UNSIGNED NOT NULL,
    `material_id` INT UNSIGNED NOT NULL,
    `ordering`    INT UNSIGNED NOT NULL DEFAULT 0,
    `quantity`    INT UNSIGNED NULL DEFAULT NULL,

    PRIMARY KEY (`exercise_id`, `material_id`),
    KEY `idx_dc_exercise_material_map_material_id` (`material_id`),
    KEY `idx_dc_exercise_material_map_ordering` (`exercise_id`, `ordering`),
    CONSTRAINT `fk_dc_exercise_material_map_exercise`
        FOREIGN KEY (`exercise_id`)
        REFERENCES `#__dc_exercises` (`id`)
        ON DELETE CASCADE,
    CONSTRAINT `fk_dc_exercise_material_map_material`
        FOREIGN KEY (`material_id`)
        REFERENCES `#__dc_exercise_materials` (`id`)
        ON DELETE CASCADE
)
ENGINE=InnoDB
DEFAULT CHARSET=utf8mb4
DEFAULT COLLATE=utf8mb4_unicode_ci;
