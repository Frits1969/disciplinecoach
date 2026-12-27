<?php
/**
 * ========================================================================
 * DisciplineCoach
 * Joomla Component
 * ========================================================================
 *
 * File        : script.php
 * Path        : script.php
 * Purpose     : Installation and update script.
 *               Ensures required media folders and default assets
 *               are deployed automatically during install and update.
 *
 * Author      : Frits van Leeuwen
 * Created     : 2026-11-07
 * Modified    : 2026-12-26
 * Version     : 0.2.3
 *
 * Copyright   : Copyright (C) 2026 Frits van Leeuwen
 * License     : GNU General Public License version 2 or later
 *
 * ========================================================================
 */

defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\CMS\Installer\InstallerAdapter;
use Joomla\CMS\Installer\InstallerScriptInterface;
use Joomla\Database\DatabaseInterface;
use Joomla\Database\ParameterType;
use Joomla\Filesystem\File;
use Joomla\Filesystem\Folder;

return new class () implements InstallerScriptInterface
{
    public function preflight(string $type, InstallerAdapter $parent): bool
    {
        return true;
    }

    public function install(InstallerAdapter $parent): bool
    {
        return true;
    }

    public function update(InstallerAdapter $parent): bool
    {
        return true;
    }

    public function uninstall(InstallerAdapter $parent): bool
    {
        // Best practice: Do NOT delete user media on uninstall to prevent data loss.
        return true;
    }

    public function postflight(string $type, InstallerAdapter $parent): bool
    {
        if ($type !== 'uninstall') {
            $this->setupDisciplineMedia();
            $this->setupExerciseMedia();
            $this->setupMaterialMedia();
            $this->ensureMaterialImageColumn();
            $this->ensureMaterialQuantityColumn();
            $this->ensureExerciseContentType();
        }

        return true;
    }

    protected function ensureExerciseContentType(): void
    {
        /** @var DatabaseInterface $database */
        $database  = Factory::getContainer()->get(DatabaseInterface::class);
        $typeAlias = 'com_disciplinecoach.exercise';
        $typeTitle = 'DisciplineCoach Exercise';

        $tableConfig = json_encode(
            [
                'special' => [
                    'dbtable' => '#__dc_exercises',
                    'key'     => 'id',
                    'type'    => 'Exercise',
                    'prefix'  => 'Fvl\\Component\\DisciplineCoach\\Site\\Table\\',
                    'config'  => 'array()',
                ],
                'common'  => [
                    'dbtable' => '#__ucm_content',
                    'key'     => 'ucm_id',
                    'type'    => 'Corecontent',
                    'prefix'  => 'Joomla\\CMS\\Table\\',
                    'config'  => 'array()',
                ],
            ],
            JSON_UNESCAPED_SLASHES
        );

        $fieldMappings = json_encode(
            [
                'common'  => [
                    'core_content_item_id'  => 'id',
                    'core_title'            => 'title',
                    'core_state'            => 'state',
                    'core_alias'            => 'alias',
                    'core_created_time'     => 'created',
                    'core_modified_time'    => 'modified',
                    'core_created_user_id'  => 'created_by',
                    'core_modified_user_id' => 'modified_by',
                    'core_language'         => 'language',
                    'core_access'           => 'access',
                    'core_publish_up'       => 'null',
                    'core_publish_down'     => 'null',
                    'core_body'             => 'null',
                    'core_params'           => 'null',
                    'core_featured'         => 'null',
                    'core_ordering'         => 'null',
                    'core_catid'            => 'null',
                    'asset_id'              => 'null',
                ],
                'special' => (object) [],
            ],
            JSON_UNESCAPED_SLASHES
        );

        if ($tableConfig === false || $fieldMappings === false) {
            return;
        }

        $query = $database->createQuery()
            ->select($database->quoteName(['type_id', 'table', 'field_mappings']))
            ->from($database->quoteName('#__content_types'))
            ->where($database->quoteName('type_alias') . ' = :type_alias')
            ->bind(':type_alias', $typeAlias, ParameterType::STRING);

        $database->setQuery($query);
        $existing = $database->loadObject();

        if ($existing === null) {
            $rules       = '';
            $router      = '';
            $history     = '';
            $insertQuery = $database->createQuery()
                ->insert($database->quoteName('#__content_types'))
                ->columns(
                    $database->quoteName(
                        [
                            'type_title',
                            'type_alias',
                            'table',
                            'rules',
                            'field_mappings',
                            'router',
                            'content_history_options',
                        ]
                    )
                )
                ->values(':type_title, :type_alias, :table, :rules, :field_mappings, :router, :history')
                ->bind(':type_title', $typeTitle, ParameterType::STRING)
                ->bind(':type_alias', $typeAlias, ParameterType::STRING)
                ->bind(':table', $tableConfig, ParameterType::STRING)
                ->bind(':rules', $rules, ParameterType::STRING)
                ->bind(':field_mappings', $fieldMappings, ParameterType::STRING)
                ->bind(':router', $router, ParameterType::STRING)
                ->bind(':history', $history, ParameterType::STRING);

            $database->setQuery($insertQuery);
            $database->execute();

            return;
        }

        $existingTable    = json_decode((string) ($existing->table ?? ''), true);
        $existingMappings = json_decode((string) ($existing->field_mappings ?? ''), true);

        $hasValidTable = is_array($existingTable)
            && ($existingTable['special']['type'] ?? '') === 'Exercise'
            && isset($existingTable['common']['dbtable']);

        $hasValidMappings = is_array($existingMappings)
            && isset($existingMappings['common']['core_title'], $existingMappings['common']['core_content_item_id']);

        if (!$hasValidTable || !$hasValidMappings) {
            $typeId      = (int) $existing->type_id;
            $updateQuery = $database->createQuery()
                ->update($database->quoteName('#__content_types'))
                ->set(
                    [
                        $database->quoteName('table') . ' = :table',
                        $database->quoteName('field_mappings') . ' = :field_mappings',
                    ]
                )
                ->where($database->quoteName('type_id') . ' = :type_id')
                ->bind(':table', $tableConfig, ParameterType::STRING)
                ->bind(':field_mappings', $fieldMappings, ParameterType::STRING)
                ->bind(':type_id', $typeId, ParameterType::INTEGER);

            $database->setQuery($updateQuery);
            $database->execute();
        }
    }

    protected function setupDisciplineMedia(): void
    {
        $this->ensureMediaDirectory(JPATH_ROOT . '/images/disciplines');
    }

    protected function setupExerciseMedia(): void
    {
        $this->ensureMediaDirectory(JPATH_ROOT . '/images/disciplinecoach');
        $this->ensureMediaDirectory(JPATH_ROOT . '/images/disciplinecoach/exercises');
    }

    protected function setupMaterialMedia(): void
    {
        $this->ensureMediaDirectory(JPATH_ROOT . '/images/disciplinecoach/materials');
    }

    protected function ensureMaterialImageColumn(): void
    {
        /** @var DatabaseInterface $database */
        $database = Factory::getContainer()->get(DatabaseInterface::class);
        $table = $database->replacePrefix('#__dc_exercise_materials');
        $columns = $database->getTableColumns($table, false);

        if (isset($columns['image'])) {
            return;
        }

        $database->setQuery(
            'ALTER TABLE ' . $database->quoteName('#__dc_exercise_materials')
            . ' ADD COLUMN ' . $database->quoteName('image')
            . ' VARCHAR(255) NOT NULL DEFAULT \'\' AFTER '
            . $database->quoteName('default_language')
        )->execute();
    }

    protected function ensureMaterialQuantityColumn(): void
    {
        /** @var DatabaseInterface $database */
        $database = Factory::getContainer()->get(DatabaseInterface::class);
        $table = $database->replacePrefix('#__dc_exercise_material_map');
        $columns = $database->getTableColumns($table, false);

        if (isset($columns['quantity'])) {
            return;
        }

        $database->setQuery(
            'ALTER TABLE ' . $database->quoteName('#__dc_exercise_material_map')
            . ' ADD COLUMN ' . $database->quoteName('quantity')
            . ' INT UNSIGNED NULL DEFAULT NULL AFTER '
            . $database->quoteName('ordering')
        )->execute();
    }

    private function ensureMediaDirectory(string $targetDir): void
    {
        if (!is_dir($targetDir)) {
            Folder::create($targetDir);
        }

        $indexFile = $targetDir . '/index.html';

        if (is_dir($targetDir) && !is_file($indexFile)) {
            File::write($indexFile, '<!DOCTYPE html><html><body></body></html>');
        }
    }
};