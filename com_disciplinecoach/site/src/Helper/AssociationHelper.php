<?php
/**
 * ========================================================================
 * DisciplineCoach
 * Joomla 6 Component
 * ========================================================================
 *
 * File        : AssociationHelper.php
 * Path        : site/src/Helper/AssociationHelper.php
 * Purpose     : Provides language-switch association URLs and menu item
 *               resolution for frontend DisciplineCoach views, keeping
 *               exercise and moderator metadata context across languages.
 *
 * Author      : Frits van Leeuwen
 * Created     : 2026-12-16
 * Modified    : 2026-12-20
 * Version     : 0.2.2
 *
 * Copyright   : Copyright (C) 2026 Frits van Leeuwen
 * License     : GNU General Public License version 2 or later
 *
 * ========================================================================
 */

namespace Fvl\Component\DisciplineCoach\Site\Helper;

defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\CMS\Language\Associations;
use Joomla\CMS\Language\LanguageHelper;
use Joomla\CMS\Language\Multilanguage;
use Joomla\Component\Menus\Administrator\Helper\MenusHelper;
use Joomla\Database\DatabaseInterface;
use Joomla\Database\ParameterType;

/**
 * Site association and route helper for DisciplineCoach.
 */
abstract class AssociationHelper
{
    /**
     * Returns language association URLs for the current or specified item/view.
     *
     * Used by Joomla's mod_languages switcher via AssociationServiceInterface.
     *
     * @param int         $id     Item ID (0 to read from request input).
     * @param string|null $view   View name (null to read from request input).
     * @param string|null $layout Layout name (null to read from request input).
     *
     * @return array<string, string> Map of language tag => raw route URL.
     */
    public static function getAssociations(
        int $id = 0,
        ?string $view = null,
        ?string $layout = null
    ): array {
        $application = Factory::getApplication();
        $input       = $application->getInput();
        $option      = $input->getCmd('option', '');

        if ($view === null && $option !== 'com_disciplinecoach') {
            return [];
        }

        $activeView = $view ?? $input->getCmd('view', '');

        if ($layout === null && $option === 'com_disciplinecoach' && $input->getCmd('view', '') === $activeView) {
            $layout = $input->getCmd('layout', '');
        }

        $layout = trim((string) $layout);

        if ($activeView === 'exercise') {
            return self::getExerciseAssociations($id, $layout);
        }

        if ($activeView === 'exercises') {
            $disciplineId = $input->getInt('discipline_id', 0);

            if ($disciplineId <= 0) {
                return [];
            }

            return self::buildSimpleViewAssociations(
                'exercises',
                ['discipline_id' => $disciplineId],
                ['disciplines']
            );
        }

        if ($activeView === 'request') {
            return self::buildSimpleViewAssociations(
                'request',
                [],
                ['disciplines']
            );
        }

        if ($activeView === 'metadata') {
            $disciplineId   = $input->getInt('discipline_id', 0);
            $metadataLayout = $layout !== '' ? $layout : 'tags';

            if (
                $disciplineId <= 0
                || !in_array($metadataLayout, ['tags', 'materials'], true)
                || !self::disciplineExists($disciplineId)
            ) {
                return [];
            }

            return self::buildSimpleViewAssociations(
                'metadata',
                [
                    'layout' => $metadataLayout,
                    'discipline_id' => $disciplineId,
                ],
                ['disciplines']
            );
        }

        return [];
    }

    /**
     * Builds per-language routes for view=exercise (both edit and detail view).
     *
     * Exercises share one language-neutral ID in #__dc_exercises with
     * translations stored in #__dc_exercises_lang, so every active frontend
     * content language points to the same exercise ID and discipline ID.
     *
     * @param int    $id     Exercise ID (0 to read from request).
     * @param string $layout Active layout (e.g. 'edit' or '').
     *
     * @return array<string, string>
     */
    protected static function getExerciseAssociations(
        int $id = 0,
        string $layout = ''
    ): array {
        $application  = Factory::getApplication();
        $input        = $application->getInput();
        $identity     = $application->getIdentity();
        $userId       = (int) ($identity->id ?? 0);
        $exerciseId   = $id > 0 ? $id : $input->getInt('id', 0);
        $disciplineId = $input->getInt('discipline_id', 0);

        if ($exerciseId > 0) {
            $exercise = self::loadExerciseRecord($exerciseId);

            if ($exercise === null) {
                return [];
            }

            $isOwner     = ($userId > 0 && (int) $exercise->created_by === $userId);
            $isPublished = ((int) $exercise->published === 1);

            if (!$isOwner && !$isPublished) {
                return [];
            }

            if ($layout === 'edit' && $userId > 0 && !$isOwner) {
                $layout = '';
            }

            $recordDisciplineId = (int) ($exercise->discipline_id ?? 0);

            if ($recordDisciplineId > 0) {
                $disciplineId = $recordDisciplineId;
            }
        } else {
            if ($disciplineId <= 0 || !self::disciplineExists($disciplineId)) {
                return [];
            }
        }

        $params = [];

        if ($layout !== '' && $layout !== 'default') {
            $params['layout'] = $layout;
        }

        if ($exerciseId > 0) {
            $params['id'] = $exerciseId;
        }

        if ($disciplineId > 0) {
            $params['discipline_id'] = $disciplineId;
        }

        return self::buildSimpleViewAssociations(
            'exercise',
            $params,
            ['exercises', 'disciplines']
        );
    }

    /**
     * Builds per-language association links for a component view and query params.
     *
     * @param string               $view          View name.
     * @param array<string, mixed> $params        Additional query parameters.
     * @param array<int, string>   $fallbackViews Menu view fallbacks for Itemid lookup.
     *
     * @return array<string, string>
     */
    protected static function buildSimpleViewAssociations(
        string $view,
        array $params = [],
        array $fallbackViews = []
    ): array {
        $languages = LanguageHelper::getLanguages('lang_code');

        if (!is_array($languages) || $languages === []) {
            return [];
        }

        $associations = [];
        $multilang    = Multilanguage::isEnabled();

        foreach (array_keys($languages) as $langCode) {
            $langCode = trim((string) $langCode);

            if ($langCode === '') {
                continue;
            }

            $targetItemId = self::resolveMenuItemId(
                $langCode,
                $view,
                $fallbackViews
            );

            $query = array_merge(
                [
                    'option' => 'com_disciplinecoach',
                    'view'   => $view,
                ],
                $params
            );

            if ($targetItemId > 0) {
                $query['Itemid'] = $targetItemId;
            }

            if ($multilang) {
                $query['lang'] = $langCode;
            }

            $associations[$langCode] = 'index.php?' . http_build_query($query, '', '&');
        }

        return $associations;
    }

    /**
     * Resolves the most suitable published DisciplineCoach menu Itemid for a
     * target language and view.
     *
     * Checks associated component menu items first, then falls back to published
     * component menu items in the target language or '*' language.
     *
     * @param string             $targetLanguage Target language tag (e.g. 'en-GB').
     * @param string             $view           Preferred view name.
     * @param array<int, string> $fallbackViews  Fallback view names in priority order.
     *
     * @return int Resolved Itemid or 0 when none is available.
     */
    public static function resolveMenuItemId(
        string $targetLanguage,
        string $view = '',
        array $fallbackViews = ['exercises', 'disciplines']
    ): int {
        $application = Factory::getApplication();
        $menu        = $application->getMenu();

        if ($menu === null) {
            return 0;
        }

        $candidateViews = array_values(
            array_unique(
                array_filter(
                    array_merge([$view], $fallbackViews),
                    static fn (string $v): bool => $v !== ''
                )
            )
        );

        $active = $menu->getActive();

        if (
            $active !== null
            && ($active->component ?? '') === 'com_disciplinecoach'
        ) {
            $activeView = (string) ($active->query['view'] ?? '');

            if (
                (string) ($active->language ?? '') === $targetLanguage
                && ($candidateViews === [] || in_array($activeView, $candidateViews, true))
            ) {
                return (int) $active->id;
            }

            if (Associations::isEnabled()) {
                $menuAssociations = MenusHelper::getAssociations((int) $active->id);
                $associatedId     = (int) ($menuAssociations[$targetLanguage] ?? 0);

                if ($associatedId > 0) {
                    $associatedItem = $menu->getItem($associatedId);

                    if (
                        $associatedItem !== null
                        && ($associatedItem->component ?? '') === 'com_disciplinecoach'
                        && (int) ($associatedItem->published ?? 1) === 1
                    ) {
                        return $associatedId;
                    }
                }
            }
        }

        $items = $menu->getItems('component', 'com_disciplinecoach');

        if (!is_array($items) || $items === []) {
            return 0;
        }

        $publishedItems = array_values(
            array_filter(
                $items,
                static fn (object $item): bool => (int) ($item->published ?? 1) === 1
            )
        );

        if ($publishedItems === []) {
            return 0;
        }

        foreach ([$targetLanguage, '*'] as $langMatch) {
            foreach ($candidateViews as $candidateView) {
                foreach ($publishedItems as $item) {
                    if (
                        (string) ($item->language ?? '') === $langMatch
                        && (string) ($item->query['view'] ?? '') === $candidateView
                    ) {
                        return (int) $item->id;
                    }
                }
            }

            foreach ($publishedItems as $item) {
                if ((string) ($item->language ?? '') === $langMatch) {
                    return (int) $item->id;
                }
            }
        }

        return 0;
    }

    /**
     * Loads minimal language-neutral fields of an exercise record.
     *
     * @param int $exerciseId Exercise ID.
     *
     * @return object|null
     */
    protected static function loadExerciseRecord(int $exerciseId): ?object
    {
        if ($exerciseId <= 0) {
            return null;
        }

        /** @var DatabaseInterface $database */
        $database = Factory::getContainer()->get(DatabaseInterface::class);
        $trashed  = -2;

        $query = $database->createQuery()
            ->select(
                $database->quoteName(['id', 'discipline_id', 'created_by', 'published'])
            )
            ->from($database->quoteName('#__dc_exercises'))
            ->where($database->quoteName('id') . ' = :id')
            ->where($database->quoteName('published') . ' <> :trashed')
            ->bind(':id', $exerciseId, ParameterType::INTEGER)
            ->bind(':trashed', $trashed, ParameterType::INTEGER);

        $database->setQuery($query);

        $row = $database->loadObject();

        return is_object($row) ? $row : null;
    }

    /**
     * Checks whether the given discipline ID exists and is published.
     *
     * @param int $disciplineId Discipline ID.
     *
     * @return bool
     */
    protected static function disciplineExists(int $disciplineId): bool
    {
        if ($disciplineId <= 0) {
            return false;
        }

        /** @var DatabaseInterface $database */
        $database  = Factory::getContainer()->get(DatabaseInterface::class);
        $published = 1;

        $query = $database->createQuery()
            ->select('COUNT(*)')
            ->from($database->quoteName('#__dc_disciplines'))
            ->where($database->quoteName('id') . ' = :id')
            ->where($database->quoteName('published') . ' = :published')
            ->bind(':id', $disciplineId, ParameterType::INTEGER)
            ->bind(':published', $published, ParameterType::INTEGER);

        $database->setQuery($query);

        return (int) $database->loadResult() > 0;
    }
}
