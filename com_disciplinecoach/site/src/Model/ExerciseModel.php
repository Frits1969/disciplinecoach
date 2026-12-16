<?php

/**
 * ========================================================================
 * DisciplineCoach
 * Joomla 6 Component
 * ========================================================================
 *
 * File        : ExerciseModel.php
 * Path        : site/src/Model/ExerciseModel.php
 * Purpose     : Loads, validates and saves a multilingual exercise created
 *               by the current trainer, including custom tags and materials
 *               with strict per-language separation, removing only
 *               exercise links when materials are detached.
 *
 * Author      : Frits van Leeuwen
 * Created     : 2026-12-06
 * Modified    : 2026-12-14
 * Version     : 0.2.0
 *
 * Copyright   : Copyright (C) 2026 Frits van Leeuwen
 * License     : GNU General Public License version 2 or later
 *
 * ========================================================================
 */

namespace Fvl\Component\DisciplineCoach\Site\Model;

defined('_JEXEC') or die;

use Exception;
use Joomla\CMS\Factory;
use Joomla\CMS\Filter\OutputFilter;
use Joomla\CMS\Form\Form;
use Joomla\CMS\Language\LanguageHelper;
use Joomla\CMS\Language\Text;
use Joomla\CMS\MVC\Model\FormModel;
use Joomla\Database\ParameterType;
use RuntimeException;
use stdClass;
use Throwable;

/**
 * Model for creating and editing a frontend exercise.
 */
class ExerciseModel extends FormModel
{
    /**
     * Default fallback language when active site language has no translation.
     *
     * @var string
     */
    protected string $fallbackLanguage = 'nl-NL';

    /**
     * Cached exercise item.
     *
     * @var object|null
     */
    protected ?object $item = null;

    /**
     * Cached discipline item.
     *
     * @var object|null
     */
    protected ?object $discipline = null;

    /**
     * Returns available frontend content languages (tag => title).
     *
     * @return array<string, string>
     */
    public function getAvailableLanguages(): array
    {
        $languages = LanguageHelper::getLanguages('lang_code');
        $result    = [];

        if (is_array($languages) && $languages !== []) {
            foreach ($languages as $tag => $langObj) {
                $cleanTag = trim((string) $tag);

                if ($cleanTag === '') {
                    continue;
                }

                $title = trim((string) ($langObj->title_native ?? $langObj->title ?? $cleanTag));
                $result[$cleanTag] = $title !== '' ? $title : $cleanTag;
            }
        }

        $activeTag = Factory::getApplication()->getLanguage()->getTag();

        if ($activeTag !== '' && !isset($result[$activeTag])) {
            $result[$activeTag] = $activeTag;
        }

        if (!isset($result[$this->fallbackLanguage])) {
            $result[$this->fallbackLanguage] = $this->fallbackLanguage;
        }

        return $result;
    }

    /**
     * Returns available custom tags for a discipline with their exact
     * per-language translations from #__dc_tags_lang (no cross-language fallback).
     *
     * @param int $disciplineId Discipline ID.
     *
     * @return array<int, array<string, mixed>>
     */
    public function getAvailableTags(int $disciplineId): array
    {
        if ($disciplineId <= 0) {
            return [];
        }

        $published = 1;
        $database  = $this->getDatabase();

        $query = $database->createQuery()
            ->select(
                [
                    $database->quoteName('t.id'),
                    $database->quoteName('t.alias'),
                ]
            )
            ->from($database->quoteName('#__dc_tags', 't'))
            ->where($database->quoteName('t.discipline_id') . ' = :discipline_id')
            ->where($database->quoteName('t.published') . ' = :published')
            ->bind(':discipline_id', $disciplineId, ParameterType::INTEGER)
            ->bind(':published', $published, ParameterType::INTEGER);

        $database->setQuery($query);
        $rows = $database->loadObjectList() ?: [];

        $tagIds = array_values(
            array_filter(
                array_map(static fn ($row): int => (int) ($row->id ?? 0), $rows),
                static fn (int $id): bool => $id > 0
            )
        );

        $translationsByTag = [];

        if ($tagIds !== []) {
            $langQuery = $database->createQuery()
                ->select(
                    [
                        $database->quoteName('tag_id'),
                        $database->quoteName('language'),
                        $database->quoteName('title'),
                    ]
                )
                ->from($database->quoteName('#__dc_tags_lang'))
                ->where($database->quoteName('tag_id') . ' IN (' . implode(',', $tagIds) . ')');

            $database->setQuery($langQuery);
            $langRows = $database->loadObjectList() ?: [];

            foreach ($langRows as $lRow) {
                $tId   = (int) ($lRow->tag_id ?? 0);
                $lang  = trim((string) ($lRow->language ?? ''));
                $title = trim((string) ($lRow->title ?? ''));

                if ($tId > 0 && $lang !== '' && $title !== '') {
                    $translationsByTag[$tId][$lang] = $title;
                }
            }
        }

        $tags = [];

        foreach ($rows as $row) {
            $id    = (int) ($row->id ?? 0);
            $trans = $translationsByTag[$id] ?? [];

            if ($id > 0 && $trans !== []) {
                $tags[] = [
                    'id'           => $id,
                    'title'        => (string) reset($trans),
                    'translations' => $trans,
                ];
            }
        }

        usort(
            $tags,
            static fn (array $a, array $b): int => strnatcasecmp((string) $a['title'], (string) $b['title'])
        );

        return $tags;
    }

/**
     * Returns available materials for a discipline grouped by language tag
     * and title, based on exercises belonging to that discipline.
     *
     * @param int $disciplineId Discipline ID.
     *
     * @return array<int, array<string, string>>
     */
    public function getAvailableMaterials(int $disciplineId = 0): array
    {
        if ($disciplineId <= 0) {
            $discipline = $this->getDiscipline();
            $disciplineId = (int) ($discipline->id ?? 0);
        }

        if ($disciplineId <= 0) {
            return [];
        }

        $database = $this->getDatabase();
        $query    = $database->createQuery()
            ->select(
                [
                    $database->quoteName('m.id', 'material_id'),
                    $database->quoteName('ml.language'),
                    $database->quoteName('ml.title'),
                ]
            )
            ->from($database->quoteName('#__dc_exercise_materials', 'm'))
            ->innerJoin(
                $database->quoteName('#__dc_exercises', 'e')
                . ' ON ' . $database->quoteName('e.id') . ' = ' . $database->quoteName('m.exercise_id')
            )
            ->innerJoin(
                $database->quoteName('#__dc_exercise_materials_lang', 'ml')
                . ' ON ' . $database->quoteName('ml.material_id') . ' = ' . $database->quoteName('m.id')
            )
            ->where($database->quoteName('e.discipline_id') . ' = :discipline_id')
            ->bind(':discipline_id', $disciplineId, ParameterType::INTEGER);

        $database->setQuery($query);
        $rows = $database->loadObjectList() ?: [];

        $grouped = [];

        foreach ($rows as $row) {
            $lang  = trim((string) ($row->language ?? ''));
            $title = trim((string) ($row->title ?? ''));

            if ($lang === '' || $title === '') {
                continue;
            }

            $key = $lang . '||' . mb_strtolower($title);

            if (!isset($grouped[$key])) {
                $grouped[$key] = [
                    'language' => $lang,
                    'title'    => $title,
                ];
            }
        }

        $result = array_values($grouped);

        usort(
            $result,
            static fn (array $a, array $b): int => strnatcasecmp((string) $a['title'], (string) $b['title'])
        );

        return $result;
    }

    /**
     * Returns the exercise form.
     *
     * @param array $data     Data used to populate the form.
     * @param bool  $loadData Whether stored data should be loaded.
     *
     * @return Form|false
     *
     * @throws Exception
     */
    public function getForm(
        $data = [],
        $loadData = true
    ): Form|false {
        Form::addFormPath(
            JPATH_COMPONENT_SITE . '/forms'
        );

        $form = $this->loadForm(
            'com_disciplinecoach.exercise',
            'exercise',
            [
                'control'   => 'jform',
                'load_data' => $loadData,
            ]
        );

        if (!$form) {
            return false;
        }

        return $form;
    }

    /**
     * Loads the data used to populate the exercise form.
     *
     * @return array
     */
    protected function loadFormData(): array
    {
        $application = Factory::getApplication();

        $data = $application->getUserState(
            'com_disciplinecoach.edit.exercise.data',
            []
        );

        if (!empty($data)) {
            return $data;
        }

        $item = $this->getItem();

        if ($item !== null) {
            return (array) $item;
        }

        return [
            'id'               => 0,
            'discipline_id'    => $application
                ->getInput()
                ->getInt('discipline_id', 0),
            'language'         => $application
                ->getLanguage()
                ->getTag(),
            'title'            => '',
            'alias'            => '',
            'tags'             => [],
            'tag_translations' => [],
            'goal'             => '',
            'materials'        => '',
            'material_items'   => [],
            'execution'        => '',
            'attention_points' => '',
            'image'            => '',
            'published'        => 0,
            'translations'     => [],
        ];
    }

    /**
     * Returns an existing exercise that belongs to the current trainer
     * or is published by another trainer.
     *
     * @param int|null $exerciseId Exercise ID or null to use request.
     *
     * @return object|null
     */
    public function getItem(
        ?int $exerciseId = null
    ): ?object {
        if (
            $exerciseId === null
            && $this->item !== null
        ) {
            return $this->item;
        }

        $application = Factory::getApplication();
        $identity    = $application->getIdentity();
        $userId      = (int) ($identity->id ?? 0);

        if ($userId === 0) {
            return null;
        }

        if ($exerciseId === null) {
            $exerciseId = $application
                ->getInput()
                ->getInt('id', 0);
        }

        if ($exerciseId <= 0) {
            return null;
        }

        $language        = $application->getLanguage()->getTag();
        $fallbackDefault = $this->fallbackLanguage;
        $trashed         = -2;
        $published       = 1;

        $langCol            = $this->getDatabase()->quoteName('translation.language');
        $fallbackLangCol    = $this->getDatabase()->quoteName('fallback_lang.language');
        $titleCol           = $this->getDatabase()->quoteName('translation.title');
        $fallbackTitleCol   = $this->getDatabase()->quoteName('fallback_lang.title');
        $aliasCol           = $this->getDatabase()->quoteName('translation.alias');
        $fallbackAliasCol   = $this->getDatabase()->quoteName('fallback_lang.alias');
        $summaryCol         = $this->getDatabase()->quoteName('translation.summary');
        $fallbackSummaryCol = $this->getDatabase()->quoteName('fallback_lang.summary');
        $goalCol            = $this->getDatabase()->quoteName('translation.goal');
        $fallbackGoalCol    = $this->getDatabase()->quoteName('fallback_lang.goal');
        $materialsCol       = $this->getDatabase()->quoteName('translation.materials');
        $fallbackMatCol     = $this->getDatabase()->quoteName('fallback_lang.materials');
        $executionCol       = $this->getDatabase()->quoteName('translation.execution');
        $fallbackExecCol    = $this->getDatabase()->quoteName('fallback_lang.execution');
        $attentionCol       = $this->getDatabase()->quoteName('translation.attention_points');
        $fallbackAttnCol    = $this->getDatabase()->quoteName('fallback_lang.attention_points');

        $database = $this->getDatabase();
        $query    = $database->createQuery();

        $query
            ->select(
                [
                    $database->quoteName('exercise.id'),
                    $database->quoteName('exercise.discipline_id'),
                    $database->quoteName('exercise.created_by'),
                    $database->quoteName('exercise.image'),
                    $database->quoteName('exercise.duration'),
                    $database->quoteName('exercise.published'),
                    $database->quoteName('exercise.created'),
                    $database->quoteName('exercise.modified'),
                    $database->quoteName('exercise.modified_by'),
                    $database->quoteName('exercise.checked_out'),
                    $database->quoteName('exercise.checked_out_time'),
                    'COALESCE(' . $langCol . ', ' . $fallbackLangCol . ') AS ' . $database->quoteName('language'),
                    'COALESCE(' . $titleCol . ', ' . $fallbackTitleCol . ') AS ' . $database->quoteName('title'),
                    'COALESCE(' . $aliasCol . ', ' . $fallbackAliasCol . ') AS ' . $database->quoteName('alias'),
                    'COALESCE(' . $summaryCol . ', ' . $fallbackSummaryCol . ') AS ' . $database->quoteName('summary'),
                    'COALESCE(' . $goalCol . ', ' . $fallbackGoalCol . ') AS ' . $database->quoteName('goal'),
                    'COALESCE(' . $materialsCol . ', ' . $fallbackMatCol . ') AS ' . $database->quoteName('materials'),
                    'COALESCE(' . $executionCol . ', ' . $fallbackExecCol . ') AS ' . $database->quoteName('execution'),
                    'COALESCE(' . $attentionCol . ', ' . $fallbackAttnCol . ') AS ' . $database->quoteName('attention_points'),
                ]
            )
            ->from(
                $database->quoteName('#__dc_exercises', 'exercise')
            )
            ->leftJoin(
                $database->quoteName('#__dc_exercises_lang', 'translation')
                . ' ON ' . $database->quoteName('translation.exercise_id') . ' = ' . $database->quoteName('exercise.id')
                . ' AND ' . $langCol . ' = :language'
            )
            ->leftJoin(
                $database->quoteName('#__dc_exercises_lang', 'fallback_lang')
                . ' ON ' . $database->quoteName('fallback_lang.exercise_id') . ' = ' . $database->quoteName('exercise.id')
                . ' AND ' . $database->quoteName('fallback_lang.id') . ' = ('
                    . 'SELECT ' . $database->quoteName('sub.id')
                    . ' FROM ' . $database->quoteName('#__dc_exercises_lang', 'sub')
                    . ' WHERE ' . $database->quoteName('sub.exercise_id') . ' = ' . $database->quoteName('exercise.id')
                    . ' ORDER BY CASE WHEN ' . $database->quoteName('sub.language') . ' = :fallback_default THEN 0 ELSE 1 END, '
                    . $database->quoteName('sub.id') . ' ASC'
                    . ' LIMIT 1'
                . ')'
            )
            ->where(
                $database->quoteName('exercise.id') . ' = :exercise_id'
            )
            ->where(
                $database->quoteName('exercise.published') . ' <> :trashed'
            )
            ->extendWhere(
                'AND',
                [
                    $database->quoteName('exercise.created_by') . ' = :created_by',
                    $database->quoteName('exercise.published') . ' = :published',
                ],
                'OR'
            )
            ->bind(':language', $language, ParameterType::STRING)
            ->bind(':fallback_default', $fallbackDefault, ParameterType::STRING)
            ->bind(':exercise_id', $exerciseId, ParameterType::INTEGER)
            ->bind(':trashed', $trashed, ParameterType::INTEGER)
            ->bind(':created_by', $userId, ParameterType::INTEGER)
            ->bind(':published', $published, ParameterType::INTEGER);

        $database->setQuery($query);

        $item = $database->loadObject();

        if ($item !== null) {
            $effectiveLanguage = (string) ($item->language ?: $language);

            $item->translations     = $this->loadExerciseTranslations($exerciseId);
            $item->tags             = $this->loadExerciseTagIds($exerciseId);
            $item->tag_translations = $this->loadTagTranslationsForExercise($exerciseId);
            $item->material_items   = $this->loadExerciseMaterialsWithTranslations($exerciseId);

            if (trim((string) ($item->materials ?? '')) === '' && !empty($item->material_items)) {
                $item->materials = $this->formatMaterialsTextFromItems(
                    $item->material_items,
                    $effectiveLanguage
                );
            }
        }

        $requestedExerciseId = $application
            ->getInput()
            ->getInt('id', 0);

        if ($exerciseId === $requestedExerciseId) {
            $this->item = $item ?: null;
        }

        return $item ?: null;
    }

    /**
     * Returns a discipline when the current trainer has a membership.
     *
     * @param int|null $disciplineId Discipline ID or null to use request.
     *
     * @return object|null
     */
    public function getDiscipline(
        ?int $disciplineId = null
    ): ?object {
        if (
            $disciplineId === null
            && $this->discipline !== null
        ) {
            return $this->discipline;
        }

        $application = Factory::getApplication();
        $identity    = $application->getIdentity();
        $userId      = (int) ($identity->id ?? 0);

        if ($userId === 0) {
            return null;
        }

        if ($disciplineId === null) {
            $item = $this->getItem();

            if ($item !== null) {
                $disciplineId = (int) $item->discipline_id;
            } else {
                $disciplineId = $application
                    ->getInput()
                    ->getInt('discipline_id', 0);
            }
        }

        if ($disciplineId <= 0) {
            return null;
        }

        $language        = $application->getLanguage()->getTag();
        $fallbackDefault = $this->fallbackLanguage;
        $published       = 1;

        $langCol          = $this->getDatabase()->quoteName('translation.language');
        $fallbackLangCol  = $this->getDatabase()->quoteName('fallback_lang.language');
        $titleCol         = $this->getDatabase()->quoteName('translation.title');
        $fallbackTitleCol = $this->getDatabase()->quoteName('fallback_lang.title');
        $aliasCol         = $this->getDatabase()->quoteName('translation.alias');
        $fallbackAliasCol = $this->getDatabase()->quoteName('fallback_lang.alias');

        $database = $this->getDatabase();
        $query    = $database->createQuery();

        $query
            ->select(
                [
                    $database->quoteName('discipline.id'),
                    $database->quoteName('discipline.image'),
                    'COALESCE(' . $langCol . ', ' . $fallbackLangCol . ') AS ' . $database->quoteName('language'),
                    'COALESCE(' . $titleCol . ', ' . $fallbackTitleCol . ') AS ' . $database->quoteName('title'),
                    'COALESCE(' . $aliasCol . ', ' . $fallbackAliasCol . ') AS ' . $database->quoteName('alias'),
                    $database->quoteName('membership.id', 'membership_id'),
                    $database->quoteName('membership.is_moderator', 'is_moderator'),
                ]
            )
            ->from(
                $database->quoteName('#__dc_disciplines', 'discipline')
            )
            ->leftJoin(
                $database->quoteName('#__dc_disciplines_lang', 'translation')
                . ' ON ' . $database->quoteName('translation.discipline_id') . ' = ' . $database->quoteName('discipline.id')
                . ' AND ' . $langCol . ' = :language'
            )
            ->leftJoin(
                $database->quoteName('#__dc_disciplines_lang', 'fallback_lang')
                . ' ON ' . $database->quoteName('fallback_lang.discipline_id') . ' = ' . $database->quoteName('discipline.id')
                . ' AND ' . $database->quoteName('fallback_lang.id') . ' = ('
                    . 'SELECT ' . $database->quoteName('sub.id')
                    . ' FROM ' . $database->quoteName('#__dc_disciplines_lang', 'sub')
                    . ' WHERE ' . $database->quoteName('sub.discipline_id') . ' = ' . $database->quoteName('discipline.id')
                    . ' ORDER BY CASE WHEN ' . $database->quoteName('sub.language') . ' = :fallback_default THEN 0 ELSE 1 END, '
                    . $database->quoteName('sub.id') . ' ASC'
                    . ' LIMIT 1'
                . ')'
            )
            ->innerJoin(
                $database->quoteName('#__dc_discipline_memberships', 'membership')
                . ' ON ' . $database->quoteName('membership.discipline_id') . ' = ' . $database->quoteName('discipline.id')
                . ' AND ' . $database->quoteName('membership.user_id') . ' = :user_id'
            )
            ->where(
                $database->quoteName('discipline.id') . ' = :discipline_id'
            )
            ->where(
                $database->quoteName('discipline.published') . ' = :published'
            )
            ->bind(':language', $language, ParameterType::STRING)
            ->bind(':fallback_default', $fallbackDefault, ParameterType::STRING)
            ->bind(':user_id', $userId, ParameterType::INTEGER)
            ->bind(':discipline_id', $disciplineId, ParameterType::INTEGER)
            ->bind(':published', $published, ParameterType::INTEGER);

        $database->setQuery($query);

        $discipline = $database->loadObject();

        if (
            $discipline !== null
            && $disciplineId === $application
            ->getInput()
            ->getInt('discipline_id', 0)
        ) {
            $this->discipline = $discipline;
        }

        return $discipline ?: null;
    }

    /**
     * Loads all stored translations for an exercise keyed by language tag.
     *
     * @param int $exerciseId Exercise ID.
     *
     * @return array<string, array<string, string>>
     */
    protected function loadExerciseTranslations(int $exerciseId): array
    {
        $database = $this->getDatabase();
        $query    = $database->createQuery()
            ->select(
                [
                    $database->quoteName('language'),
                    $database->quoteName('title'),
                    $database->quoteName('alias'),
                    $database->quoteName('summary'),
                    $database->quoteName('goal'),
                    $database->quoteName('materials'),
                    $database->quoteName('execution'),
                    $database->quoteName('attention_points'),
                ]
            )
            ->from($database->quoteName('#__dc_exercises_lang'))
            ->where($database->quoteName('exercise_id') . ' = :exercise_id')
            ->bind(':exercise_id', $exerciseId, ParameterType::INTEGER);

        $database->setQuery($query);
        $rows = $database->loadObjectList() ?: [];

        $result = [];

        foreach ($rows as $row) {
            $lang = trim((string) ($row->language ?? ''));

            if ($lang === '') {
                continue;
            }

            $result[$lang] = [
                'title'            => (string) ($row->title ?? ''),
                'alias'            => (string) ($row->alias ?? ''),
                'summary'          => (string) ($row->summary ?? ''),
                'goal'             => (string) ($row->goal ?? ''),
                'materials'        => (string) ($row->materials ?? ''),
                'execution'        => (string) ($row->execution ?? ''),
                'attention_points' => (string) ($row->attention_points ?? ''),
            ];
        }

        return $result;
    }

    /**
     * Loads custom tag IDs linked to an exercise.
     *
     * @param int $exerciseId Exercise ID.
     *
     * @return int[]
     */
    protected function loadExerciseTagIds(int $exerciseId): array
    {
        $database = $this->getDatabase();
        $query    = $database->createQuery()
            ->select($database->quoteName('tag_id'))
            ->from($database->quoteName('#__dc_exercise_tag_map'))
            ->where($database->quoteName('exercise_id') . ' = :exercise_id')
            ->bind(':exercise_id', $exerciseId, ParameterType::INTEGER);

        $database->setQuery($query);
        $ids = $database->loadColumn() ?: [];

        return array_values(
            array_unique(
                array_filter(
                    array_map('intval', $ids),
                    static fn (int $id): bool => $id > 0
                )
            )
        );
    }

    /**
     * Loads tag translations keyed by [tag_id][language] => title for an exercise's tags.
     *
     * @param int $exerciseId Exercise ID.
     *
     * @return array<int, array<string, string>>
     */
    protected function loadTagTranslationsForExercise(int $exerciseId): array
    {
        $tagIds = $this->loadExerciseTagIds($exerciseId);

        if ($tagIds === []) {
            return [];
        }

        $database = $this->getDatabase();
        $query    = $database->createQuery()
            ->select(
                [
                    $database->quoteName('tl.tag_id'),
                    $database->quoteName('tl.language'),
                    $database->quoteName('tl.title'),
                ]
            )
            ->from($database->quoteName('#__dc_tags_lang', 'tl'))
            ->innerJoin(
                $database->quoteName('#__dc_exercise_tag_map', 'm')
                . ' ON ' . $database->quoteName('m.tag_id') . ' = ' . $database->quoteName('tl.tag_id')
            )
            ->where($database->quoteName('m.exercise_id') . ' = :exercise_id')
            ->bind(':exercise_id', $exerciseId, ParameterType::INTEGER);

        $database->setQuery($query);
        $rows = $database->loadObjectList() ?: [];

        $result = [];

        foreach ($rows as $row) {
            $tId  = (int) ($row->tag_id ?? 0);
            $lang = trim((string) ($row->language ?? ''));

            if ($tId <= 0 || $lang === '') {
                continue;
            }

            $result[$tId][$lang] = (string) ($row->title ?? '');
        }

        return $result;
    }

    /**
     * Loads material items linked to an exercise and their per-language translations.
     *
     * @param int $exerciseId Exercise ID.
     *
     * @return array<int, array<string, mixed>>
     */
    protected function loadExerciseMaterialsWithTranslations(int $exerciseId): array
    {
        $database = $this->getDatabase();
        $query    = $database->createQuery()
            ->select(
                [
                    $database->quoteName('m.id'),
                    $database->quoteName('m.default_language'),
                    $database->quoteName('m.ordering'),
                ]
            )
            ->from($database->quoteName('#__dc_exercise_materials', 'm'))
            ->where($database->quoteName('m.exercise_id') . ' = :exercise_id')
            ->order($database->quoteName('m.ordering') . ' ASC, ' . $database->quoteName('m.id') . ' ASC')
            ->bind(':exercise_id', $exerciseId, ParameterType::INTEGER);

        $database->setQuery($query);
        $materials = $database->loadObjectList() ?: [];

        if ($materials === []) {
            return [];
        }

        $materialIds = array_values(
            array_filter(
                array_map(static fn ($row): int => (int) ($row->id ?? 0), $materials),
                static fn (int $id): bool => $id > 0
            )
        );

        $translationsByMaterial = [];

        if ($materialIds !== []) {
            $langQuery = $database->createQuery()
                ->select(
                    [
                        $database->quoteName('material_id'),
                        $database->quoteName('language'),
                        $database->quoteName('title'),
                    ]
                )
                ->from($database->quoteName('#__dc_exercise_materials_lang'))
                ->where($database->quoteName('material_id') . ' IN (' . implode(',', $materialIds) . ')');

            $database->setQuery($langQuery);
            $langRows = $database->loadObjectList() ?: [];

            foreach ($langRows as $lRow) {
                $mId  = (int) ($lRow->material_id ?? 0);
                $lang = trim((string) ($lRow->language ?? ''));

                if ($mId <= 0 || $lang === '') {
                    continue;
                }

                $translationsByMaterial[$mId][$lang] = (string) ($lRow->title ?? '');
            }
        }

        $result = [];

        foreach ($materials as $mat) {
            $mId = (int) ($mat->id ?? 0);

            if ($mId <= 0) {
                continue;
            }

            $result[] = [
                'id'               => $mId,
                'default_language' => (string) ($mat->default_language ?? $this->fallbackLanguage),
                'ordering'         => (int) ($mat->ordering ?? 0),
                'translations'     => $translationsByMaterial[$mId] ?? [],
            ];
        }

        return $result;
    }

    /**
     * Formats material rows into a plain text summary for a given language.
     *
     * @param array<int, array<string, mixed>> $materialItems Material rows.
     * @param string                           $language      Preferred language tag.
     *
     * @return string
     */
    protected function formatMaterialsTextFromItems(array $materialItems, string $language): string
    {
        $lines = [];

        foreach ($materialItems as $mat) {
            $trans = is_array($mat['translations'] ?? null) ? $mat['translations'] : [];
            $title = trim((string) ($trans[$language] ?? ''));

            if ($title === '' && isset($trans[$this->fallbackLanguage])) {
                $title = trim((string) $trans[$this->fallbackLanguage]);
            }

            if ($title === '') {
                foreach ($trans as $candidate) {
                    $clean = trim((string) $candidate);

                    if ($clean !== '') {
                        $title = $clean;
                        break;
                    }
                }
            }

            if ($title !== '') {
                $lines[] = $title;
            }
        }

        return implode("\n", $lines);
    }

    /**
     * Validates and prepares exercise data before it is saved.
     *
     * @param array $data Submitted form data.
     *
     * @return array
     */
    public function prepareData(array $data): array
    {
        $application = Factory::getApplication();
        $identity    = $application->getIdentity();
        $userId      = (int) ($identity->id ?? 0);

        if ($userId === 0) {
            throw new RuntimeException(
                Text::_('COM_DISCIPLINECOACH_LOGIN_REQUIRED'),
                403
            );
        }

        $exerciseId = (int) ($data['id'] ?? 0);

        if ($exerciseId > 0) {
            $item = $this->getItem($exerciseId);

            if ($item === null) {
                throw new RuntimeException(
                    Text::_('COM_DISCIPLINECOACH_EXERCISE_ACCESS_DENIED'),
                    403
                );
            }

            if ((int) ($item->created_by ?? 0) !== $userId) {
                throw new RuntimeException(
                    Text::_('COM_DISCIPLINECOACH_EXERCISE_ACCESS_DENIED'),
                    403
                );
            }

            $disciplineId = (int) $item->discipline_id;
        } else {
            $disciplineId = (int) (
                $data['discipline_id']
                ?? $application->getInput()->getInt('discipline_id', 0)
            );
        }

        if ($this->getDiscipline($disciplineId) === null) {
            throw new RuntimeException(
                Text::_('COM_DISCIPLINECOACH_DISCIPLINE_ACCESS_DENIED'),
                403
            );
        }

        $activeLanguage = trim((string) ($data['language'] ?? '')) ?: $application->getLanguage()->getTag();
        $translations   = $this->prepareExerciseTranslations($data, $activeLanguage);

        $completeLang = null;

        foreach ([$activeLanguage, $this->fallbackLanguage] as $candidateLang) {
            if (
                isset($translations[$candidateLang])
                && trim((string) ($translations[$candidateLang]['title'] ?? '')) !== ''
                && trim((string) ($translations[$candidateLang]['execution'] ?? '')) !== ''
            ) {
                $completeLang = $candidateLang;
                break;
            }
        }

        if ($completeLang === null) {
            foreach ($translations as $langKey => $langEntry) {
                if (
                    trim((string) ($langEntry['title'] ?? '')) !== ''
                    && trim((string) ($langEntry['execution'] ?? '')) !== ''
                ) {
                    $completeLang = (string) $langKey;
                    break;
                }
            }
        }

        $primaryLang  = $completeLang ?? $activeLanguage;
        $primaryTrans = $translations[$primaryLang] ?? [
            'title'            => '',
            'alias'            => '',
            'summary'          => '',
            'goal'             => '',
            'materials'        => '',
            'execution'        => '',
            'attention_points' => '',
        ];

        $title = trim((string) ($primaryTrans['title'] ?? $data['title'] ?? ''));

        if ($title === '') {
            throw new RuntimeException(
                Text::_('COM_DISCIPLINECOACH_EXERCISE_TITLE_REQUIRED'),
                400
            );
        }

        $execution = trim((string) ($primaryTrans['execution'] ?? $data['execution'] ?? ''));

        if ($execution === '') {
            throw new RuntimeException(
                Text::_('COM_DISCIPLINECOACH_EXERCISE_EXECUTION_REQUIRED'),
                400
            );
        }

        $alias = OutputFilter::stringURLSafe($title);

        if ($alias === '') {
            $alias = 'exercise-' . Factory::getDate()->format('Ymd-His');
        }

        if (!isset($translations[$primaryLang])) {
            $translations[$primaryLang] = [];
        }

        $translations[$primaryLang]['title']     = $title;
        $translations[$primaryLang]['alias']     = $alias;
        $translations[$primaryLang]['execution'] = $execution;

        $published = (int) ($data['published'] ?? 0);

        if (!in_array($published, [0, 1], true)) {
            $published = 0;
        }

        $materialItems = $this->prepareMaterialItems(
            is_array($data['material_items'] ?? null) ? $data['material_items'] : [],
            $activeLanguage,
            trim((string) ($data['materials'] ?? ''))
        );

        foreach ($translations as $langKey => &$langEntry) {
            $langMatText = $this->formatMaterialsTextFromItems($materialItems, (string) $langKey);

            if ($langMatText !== '') {
                $langEntry['materials'] = $langMatText;
            }
        }
        unset($langEntry);

        $computedMaterialsText = $this->formatMaterialsTextFromItems($materialItems, $activeLanguage);
        $rawMaterialsText      = trim((string) ($data['materials'] ?? ''));
        $finalMaterialsText    = $computedMaterialsText !== '' ? $computedMaterialsText : $rawMaterialsText;

        $tagTranslationsInput = is_array($data['tag_translations'] ?? null) ? $data['tag_translations'] : [];
        $submittedTags        = is_array($data['tags'] ?? null) ? $data['tags'] : [];

        $preparedTags = $this->prepareDisciplineTags(
            $submittedTags,
            $tagTranslationsInput,
            $disciplineId,
            $activeLanguage,
            $userId
        );

        return [
            'id'               => $exerciseId,
            'discipline_id'    => $disciplineId,
            'created_by'       => $userId,
            'language'         => $activeLanguage,
            'title'            => $title,
            'alias'            => $alias,
            'tags'             => $preparedTags['ids'],
            'tag_translations' => $preparedTags['translations'],
            'goal'             => (string) ($primaryTrans['goal'] ?? ''),
            'materials'        => $finalMaterialsText,
            'material_items'   => $materialItems,
            'execution'        => $execution,
            'attention_points' => (string) ($primaryTrans['attention_points'] ?? ''),
            'image'            => trim((string) ($data['image'] ?? '')),
            'published'        => $published,
            'translations'     => $translations,
        ];
    }

    /**
     * Prepares per-language exercise translation entries.
     *
     * @param array  $data           Submitted form data.
     * @param string $activeLanguage Active form language tag.
     *
     * @return array<string, array<string, string>>
     */
    protected function prepareExerciseTranslations(array $data, string $activeLanguage): array
    {
        $result = [];

        $rawTranslations = is_array($data['translations'] ?? null) ? $data['translations'] : [];

        foreach ($rawTranslations as $langTag => $fields) {
            $lang = trim((string) $langTag);

            if ($lang === '' || !is_array($fields)) {
                continue;
            }

            $tTitle     = trim((string) ($fields['title'] ?? ''));
            $tGoal      = trim((string) ($fields['goal'] ?? ''));
            $tMaterials = trim((string) ($fields['materials'] ?? ''));
            $tExec      = trim((string) ($fields['execution'] ?? ''));
            $tAttn      = trim((string) ($fields['attention_points'] ?? ''));
            $tSummary   = trim((string) ($fields['summary'] ?? ''));

            $hasAnyContent = ($tTitle !== '' || $tGoal !== '' || $tMaterials !== '' || $tExec !== '' || $tAttn !== '');

            if (!$hasAnyContent && $lang !== $activeLanguage) {
                continue;
            }

            $tAlias = $tTitle !== '' ? OutputFilter::stringURLSafe($tTitle) : '';

            if ($tAlias === '' && $tTitle !== '') {
                $tAlias = 'exercise-' . strtolower($lang) . '-' . Factory::getDate()->format('Ymd-His');
            }

            $result[$lang] = [
                'title'            => $tTitle,
                'alias'            => $tAlias,
                'summary'          => $tSummary,
                'goal'             => $tGoal,
                'materials'        => $tMaterials,
                'execution'        => $tExec,
                'attention_points' => $tAttn,
            ];
        }

        return $result;
    }

    /**
     * Prepares material rows with per-language titles.
     *
     * @param array  $rawItems       Submitted material rows.
     * @param string $activeLanguage Active form language tag.
     * @param string $fallbackText   Optional textarea fallback if no rows submitted.
     *
     * @return array<int, array<string, mixed>>
     */
    protected function prepareMaterialItems(
        array $rawItems,
        string $activeLanguage,
        string $fallbackText = ''
    ): array {
        $items = [];

        foreach ($rawItems as $index => $row) {
            if (!is_array($row)) {
                continue;
            }

            $rawTrans   = is_array($row['translations'] ?? null) ? $row['translations'] : [];
            $cleanTrans = [];

            foreach ($rawTrans as $langTag => $val) {
                $lang  = trim((string) $langTag);
                $title = trim((string) $val);

                if ($lang !== '' && $title !== '') {
                    $cleanTrans[$lang] = $title;
                }
            }

            $flatTitle = trim((string) ($row['title'] ?? ''));

            if ($flatTitle !== '' && !isset($cleanTrans[$activeLanguage])) {
                $cleanTrans[$activeLanguage] = $flatTitle;
            }

            if ($cleanTrans === []) {
                continue;
            }

            $defaultLang = trim((string) ($row['default_language'] ?? ''));

            if ($defaultLang === '' || !isset($cleanTrans[$defaultLang])) {
                if (isset($cleanTrans[$activeLanguage])) {
                    $defaultLang = $activeLanguage;
                } elseif (isset($cleanTrans[$this->fallbackLanguage])) {
                    $defaultLang = $this->fallbackLanguage;
                } else {
                    $defaultLang = (string) array_key_first($cleanTrans);
                }
            }

            $items[] = [
                'id'               => (int) ($row['id'] ?? 0),
                'default_language' => $defaultLang,
                'ordering'         => (int) ($row['ordering'] ?? $index),
                'translations'     => $cleanTrans,
            ];
        }

        if ($items === [] && $fallbackText !== '') {
            $lines = preg_split('/\r\n|\r|\n/', $fallbackText) ?: [];
            $ord   = 0;

            foreach ($lines as $line) {
                $cleanLine = trim((string) $line);

                if ($cleanLine === '') {
                    continue;
                }

                $items[] = [
                    'id'               => 0,
                    'default_language' => $activeLanguage,
                    'ordering'         => $ord++,
                    'translations'     => [$activeLanguage => $cleanLine],
                ];
            }
        }

        return $items;
    }

    /**
     * Validates and prepares custom tags and their per-language translations
     * strictly for the languages explicitly provided for each tag entry.
     *
     * @param array  $submittedTags        Selected tag IDs or 'new:Name' entries.
     * @param array  $tagTranslationsInput Optional translations [key][lang] => title.
     * @param int    $disciplineId         Discipline ID.
     * @param string $activeLanguage       Active form language tag.
     * @param int    $userId               Current trainer ID.
     *
     * @return array{ids: int[], translations: array<int, array<string, string>>}
     */
    protected function prepareDisciplineTags(
        array $submittedTags,
        array $tagTranslationsInput,
        int $disciplineId,
        string $activeLanguage,
        int $userId
    ): array {
        $cleanSubmitted = array_values(
            array_unique(
                array_filter(
                    array_map(static fn ($t): string => trim((string) $t), $submittedTags),
                    static fn (string $t): bool => $t !== ''
                )
            )
        );

        if ($cleanSubmitted === []) {
            return ['ids' => [], 'translations' => []];
        }

        $tagIds       = [];
        $translations = [];

        foreach ($cleanSubmitted as $rawEntry) {
            $transForEntry = $this->sanitizeLanguageTitleMap(
                is_array($tagTranslationsInput[$rawEntry] ?? null) ? $tagTranslationsInput[$rawEntry] : []
            );

            if (str_starts_with($rawEntry, 'new:')) {
                $newTagName = trim(substr($rawEntry, 4));

                if ($newTagName === '') {
                    continue;
                }

                $tagLang = $transForEntry !== []
                    ? (string) array_key_first($transForEntry)
                    : $activeLanguage;

                $tagTitle = $transForEntry[$tagLang] ?? $newTagName;

                $tagId = $this->findOrCreateCustomTag(
                    $tagTitle,
                    $disciplineId,
                    $tagLang,
                    $userId
                );

                $tagIds[] = $tagId;

                $existingTrans = $translations[$tagId] ?? [];
                $existingTrans[$tagLang] = $tagTitle;
                $translations[$tagId] = $existingTrans;
                continue;
            }

            $tagId = (int) $rawEntry;

            if ($tagId <= 0 || !$this->customTagBelongsToDiscipline($tagId, $disciplineId)) {
                throw new RuntimeException(
                    Text::_('COM_DISCIPLINECOACH_EXERCISE_TAG_INVALID'),
                    400
                );
            }

            $tagIds[] = $tagId;

            if ($transForEntry !== []) {
                $existingTrans = $translations[$tagId] ?? [];

                foreach ($transForEntry as $langKey => $titleVal) {
                    $existingTrans[$langKey] = $titleVal;
                }

                $translations[$tagId] = $existingTrans;
            }
        }

        $uniqueIds = array_values(
            array_unique(
                array_filter(
                    array_map('intval', $tagIds),
                    static fn (int $id): bool => $id > 0
                )
            )
        );

        return [
            'ids'          => $uniqueIds,
            'translations' => $translations,
        ];
    }

    /**
     * Sanitizes a [language => title] map, removing blank titles.
     *
     * @param array $rawMap Raw language => title array.
     *
     * @return array<string, string>
     */
    protected function sanitizeLanguageTitleMap(array $rawMap): array
    {
        $clean = [];

        foreach ($rawMap as $lang => $title) {
            $cleanLang  = trim((string) $lang);
            $cleanTitle = trim(preg_replace('/\s+/u', ' ', (string) $title) ?? '');

            if ($cleanLang !== '' && $cleanTitle !== '') {
                $clean[$cleanLang] = $cleanTitle;
            }
        }

        return $clean;
    }

    /**
     * Checks whether a tag in #__dc_tags belongs to the given discipline.
     *
     * @param int $tagId        Tag ID.
     * @param int $disciplineId Discipline ID.
     *
     * @return bool
     */
    protected function customTagBelongsToDiscipline(int $tagId, int $disciplineId): bool
    {
        if ($tagId <= 0 || $disciplineId <= 0) {
            return false;
        }

        $database = $this->getDatabase();
        $query    = $database->createQuery()
            ->select('COUNT(*)')
            ->from($database->quoteName('#__dc_tags'))
            ->where($database->quoteName('id') . ' = :tag_id')
            ->where($database->quoteName('discipline_id') . ' = :discipline_id')
            ->bind(':tag_id', $tagId, ParameterType::INTEGER)
            ->bind(':discipline_id', $disciplineId, ParameterType::INTEGER);

        $database->setQuery($query);

        return (int) $database->loadResult() > 0;
    }

    /**
     * Finds an existing custom tag in #__dc_tags / #__dc_tags_lang for the given
     * language and title, or creates a new tag with only that language entry.
     *
     * @param string $tagName        Tag title.
     * @param int    $disciplineId     Discipline ID.
     * @param string $activeLanguage Language tag for this tag.
     * @param int    $userId         Creator user ID.
     *
     * @return int Tag ID.
     */
    protected function findOrCreateCustomTag(
        string $tagName,
        int $disciplineId,
        string $activeLanguage,
        int $userId
    ): int {
        $cleanName = trim(preg_replace('/\s+/u', ' ', $tagName) ?? '');
        $cleanLang = trim($activeLanguage);

        if ($cleanName === '' || $cleanLang === '') {
            throw new RuntimeException(
                Text::_('COM_DISCIPLINECOACH_EXERCISE_TAG_CREATE_FAILED'),
                400
            );
        }

        $database = $this->getDatabase();
        $query    = $database->createQuery()
            ->select($database->quoteName('t.id'))
            ->from($database->quoteName('#__dc_tags', 't'))
            ->innerJoin(
                $database->quoteName('#__dc_tags_lang', 'tl')
                . ' ON ' . $database->quoteName('tl.tag_id') . ' = ' . $database->quoteName('t.id')
            )
            ->where($database->quoteName('t.discipline_id') . ' = :discipline_id')
            ->where($database->quoteName('tl.language') . ' = :language')
            ->where('LOWER(' . $database->quoteName('tl.title') . ') = LOWER(:title)')
            ->bind(':discipline_id', $disciplineId, ParameterType::INTEGER)
            ->bind(':language', $cleanLang, ParameterType::STRING)
            ->bind(':title', $cleanName, ParameterType::STRING);

        $database->setQuery($query);
        $existingId = (int) $database->loadResult();

        if ($existingId > 0) {
            return $existingId;
        }

        $alias = OutputFilter::stringURLSafe($cleanName);

        if ($alias === '') {
            $alias = 'tag-' . Factory::getDate()->format('Ymd-His') . '-' . bin2hex(random_bytes(3));
        }

        $date = Factory::getDate()->toSql();

        $tagRow = new stdClass();
        $tagRow->discipline_id    = $disciplineId;
        $tagRow->alias            = $alias;
        $tagRow->default_language = $cleanLang;
        $tagRow->published        = 1;
        $tagRow->created          = $date;
        $tagRow->created_by       = $userId;

        $database->insertObject('#__dc_tags', $tagRow);
        $newTagId = (int) $database->insertid();

        if ($newTagId <= 0) {
            throw new RuntimeException(
                Text::_('COM_DISCIPLINECOACH_EXERCISE_TAG_CREATE_FAILED'),
                500
            );
        }

        $this->upsertTagTranslations($newTagId, [$cleanLang => $cleanName]);

        return $newTagId;
    }

    /**
     * Saves an exercise, its translations, custom tags, and custom materials
     * inside a single database transaction.
     *
     * @param array $data Form data.
     *
     * @return int Saved exercise ID.
     *
     * @throws Throwable
     */
    public function save(array $data): int
    {
        $preparedData = $this->prepareData($data);

        $database   = $this->getDatabase();
        $date       = Factory::getDate()->toSql();
        $exerciseId = (int) $preparedData['id'];

        $database->transactionStart();

        try {
            if ($exerciseId > 0) {
                $this->updateExercise($exerciseId, $preparedData, $date);
            } else {
                $exerciseId = $this->insertExercise($preparedData, $date);
            }

            $this->saveTranslations($exerciseId, $preparedData);
            $this->saveCustomTags($exerciseId, $preparedData);
            $this->saveExerciseMaterials($exerciseId, $preparedData);

            $database->transactionCommit();
        } catch (Throwable $exception) {
            $database->transactionRollback();

            throw $exception;
        }

        $this->item       = null;
        $this->discipline = null;

        return $exerciseId;
    }

    /**
     * Inserts the language-neutral exercise record.
     *
     * @param array  $data Prepared exercise data.
     * @param string $date Current SQL date.
     *
     * @return int New exercise ID.
     */
    protected function insertExercise(
        array $data,
        string $date
    ): int {
        $database = $this->getDatabase();

        $exercise = new stdClass();
        $exercise->discipline_id    = (int) $data['discipline_id'];
        $exercise->created_by       = (int) $data['created_by'];
        $exercise->image            = (string) $data['image'];
        $exercise->duration         = null;
        $exercise->published        = (int) $data['published'];
        $exercise->created          = $date;
        $exercise->modified         = null;
        $exercise->modified_by      = 0;
        $exercise->checked_out      = 0;
        $exercise->checked_out_time = null;

        $database->insertObject('#__dc_exercises', $exercise);

        $exerciseId = (int) $database->insertid();

        if ($exerciseId <= 0) {
            throw new RuntimeException(
                Text::_('COM_DISCIPLINECOACH_EXERCISE_SAVE_FAILED'),
                500
            );
        }

        return $exerciseId;
    }

    /**
     * Updates the language-neutral exercise record.
     *
     * @param int    $exerciseId Exercise ID.
     * @param array  $data       Prepared exercise data.
     * @param string $date       Current SQL date.
     *
     * @return void
     */
    protected function updateExercise(
        int $exerciseId,
        array $data,
        string $date
    ): void {
        $database = $this->getDatabase();

        $exercise = new stdClass();
        $exercise->id          = $exerciseId;
        $exercise->image       = (string) $data['image'];
        $exercise->published   = (int) $data['published'];
        $exercise->modified    = $date;
        $exercise->modified_by = (int) $data['created_by'];

        $database->updateObject('#__dc_exercises', $exercise, 'id');
    }

    /**
     * Saves all provided language translations for the exercise into #__dc_exercises_lang.
     *
     * @param int   $exerciseId Exercise ID.
     * @param array $data       Prepared exercise data.
     *
     * @return void
     */
    protected function saveTranslations(int $exerciseId, array $data): void
    {
        $translations = is_array($data['translations'] ?? null) ? $data['translations'] : [];
        $database     = $this->getDatabase();

        foreach ($translations as $lang => $fields) {
            $cleanLang = trim((string) $lang);

            if ($cleanLang === '' || !is_array($fields)) {
                continue;
            }

            $title = trim((string) ($fields['title'] ?? ''));
            $exec  = trim((string) ($fields['execution'] ?? ''));
            $goal  = (string) ($fields['goal'] ?? '');
            $attn  = (string) ($fields['attention_points'] ?? '');
            $mats  = (string) ($fields['materials'] ?? '');

            $hasAnyText = ($title !== '' || $exec !== '' || trim($goal) !== '' || trim($attn) !== '' || trim($mats) !== '');

            if (!$hasAnyText) {
                continue;
            }

            $alias = trim((string) ($fields['alias'] ?? ''));

            if ($alias === '' && $title !== '') {
                $alias = OutputFilter::stringURLSafe($title);
            }

            $translationId = $this->getTranslationId($exerciseId, $cleanLang);

            $row = new stdClass();
            $row->exercise_id      = $exerciseId;
            $row->language         = $cleanLang;
            $row->title            = $title;
            $row->alias            = $alias;
            $row->summary          = (string) ($fields['summary'] ?? '');
            $row->goal             = $goal;
            $row->materials        = $mats;
            $row->execution        = $exec;
            $row->attention_points = $attn;

            if ($translationId > 0) {
                $row->id = $translationId;
                $database->updateObject('#__dc_exercises_lang', $row, 'id');
            } else {
                $database->insertObject('#__dc_exercises_lang', $row);
            }
        }
    }

    /**
     * Replaces tag mappings in #__dc_exercise_tag_map and updates #__dc_tags_lang entries
     * strictly for the languages provided for each tag.
     *
     * @param int   $exerciseId Exercise ID.
     * @param array $data       Prepared exercise data.
     *
     * @return void
     */
    protected function saveCustomTags(int $exerciseId, array $data): void
    {
        $database = $this->getDatabase();
        $tagIds   = array_values(array_unique(array_map('intval', (array) ($data['tags'] ?? []))));
        $tagTrans = is_array($data['tag_translations'] ?? null) ? $data['tag_translations'] : [];

        $deleteQuery = $database->createQuery()
            ->delete($database->quoteName('#__dc_exercise_tag_map'))
            ->where($database->quoteName('exercise_id') . ' = :exercise_id')
            ->bind(':exercise_id', $exerciseId, ParameterType::INTEGER);

        $database->setQuery($deleteQuery);
        $database->execute();

        foreach ($tagIds as $tagId) {
            if ($tagId <= 0) {
                continue;
            }

            $mapRow = new stdClass();
            $mapRow->exercise_id = $exerciseId;
            $mapRow->tag_id      = $tagId;

            $database->insertObject('#__dc_exercise_tag_map', $mapRow);

            if (isset($tagTrans[$tagId]) && is_array($tagTrans[$tagId])) {
                $this->upsertTagTranslations($tagId, $tagTrans[$tagId]);
            }
        }
    }

    /**
     * Inserts missing language rows in #__dc_tags_lang for a tag and only updates
     * a language row if it already exists or is explicitly provided for that language.
     *
     * @param int   $tagId        Tag ID.
     * @param array $translations [language => title].
     *
     * @return void
     */
    protected function upsertTagTranslations(int $tagId, array $translations): void
    {
        $cleanMap = $this->sanitizeLanguageTitleMap($translations);

        if ($tagId <= 0 || $cleanMap === []) {
            return;
        }

        $database = $this->getDatabase();

        foreach ($cleanMap as $lang => $title) {
            $checkQuery = $database->createQuery()
                ->select($database->quoteName('id'))
                ->from($database->quoteName('#__dc_tags_lang'))
                ->where($database->quoteName('tag_id') . ' = :tag_id')
                ->where($database->quoteName('language') . ' = :language')
                ->bind(':tag_id', $tagId, ParameterType::INTEGER)
                ->bind(':language', $lang, ParameterType::STRING);

            $database->setQuery($checkQuery);
            $existingId = (int) $database->loadResult();

            $row = new stdClass();
            $row->tag_id   = $tagId;
            $row->language = $lang;
            $row->title    = $title;

            if ($existingId > 0) {
                $row->id = $existingId;
                $database->updateObject('#__dc_tags_lang', $row, 'id');
            } else {
                $database->insertObject('#__dc_tags_lang', $row);
            }
        }
    }

    /**
     * Updates exercise material links for this exercise without deleting
     * reusable material records used by other exercises.
     *
     * @param int   $exerciseId Exercise ID.
     * @param array $data       Prepared exercise data.
     *
     * @return void
     */
    protected function saveExerciseMaterials(int $exerciseId, array $data): void
    {
        $database = $this->getDatabase();
        $items    = is_array($data['material_items'] ?? null) ? $data['material_items'] : [];

        // Remove only this exercise's material rows/links so material records
        // remain available for other exercises.
        $deleteQuery = $database->createQuery()
            ->delete($database->quoteName('#__dc_exercise_materials'))
            ->where($database->quoteName('exercise_id') . ' = :exercise_id')
            ->bind(':exercise_id', $exerciseId, ParameterType::INTEGER);

        $database->setQuery($deleteQuery);
        $database->execute();

        $ordering = 0;

        foreach ($items as $item) {
            if (!is_array($item)) {
                continue;
            }

            $cleanTrans = $this->sanitizeLanguageTitleMap(
                is_array($item['translations'] ?? null) ? $item['translations'] : []
            );

            if ($cleanTrans === []) {
                continue;
            }

            $defaultLang = trim((string) ($item['default_language'] ?? ''));

            if ($defaultLang === '' || !isset($cleanTrans[$defaultLang])) {
                $defaultLang = (string) array_key_first($cleanTrans);
            }

            $matRow = new stdClass();
            $matRow->exercise_id      = $exerciseId;
            $matRow->default_language = $defaultLang;
            $matRow->ordering         = $ordering++;

            $database->insertObject('#__dc_exercise_materials', $matRow);
            $materialId = (int) $database->insertid();

            if ($materialId <= 0) {
                continue;
            }

            foreach ($cleanTrans as $lang => $title) {
                $langRow = new stdClass();
                $langRow->material_id = $materialId;
                $langRow->language    = $lang;
                $langRow->title       = $title;

                $database->insertObject('#__dc_exercise_materials_lang', $langRow);
            }
        }
    }

    /**
     * Returns the translation ID for an exercise and language.
     *
     * @param int    $exerciseId Exercise ID.
     * @param string $language   Joomla language tag.
     *
     * @return int
     */
    protected function getTranslationId(
        int $exerciseId,
        string $language
    ): int {
        $database = $this->getDatabase();
        $query    = $database->createQuery()
            ->select($database->quoteName('id'))
            ->from($database->quoteName('#__dc_exercises_lang'))
            ->where($database->quoteName('exercise_id') . ' = :exercise_id')
            ->where($database->quoteName('language') . ' = :language')
            ->bind(':exercise_id', $exerciseId, ParameterType::INTEGER)
            ->bind(':language', $language, ParameterType::STRING);

        $database->setQuery($query);

        return (int) $database->loadResult();
    }
}
