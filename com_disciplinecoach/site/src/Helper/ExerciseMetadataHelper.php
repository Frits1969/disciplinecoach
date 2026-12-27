<?php

/**
 * ========================================================================
 * DisciplineCoach
 * Joomla 6 Component
 * ========================================================================
 *
 * File        : ExerciseMetadataHelper.php
 * Path        : site/src/Helper/ExerciseMetadataHelper.php
 * Purpose     : Loads and normalizes exercise translations, tags and
 *               materials with strict per-language separation.
 *
 * Author      : Frits van Leeuwen
 * Created     : 2026-12-18
 * Modified    : 2026-12-26
 * Version     : 0.2.3
 *
 * Copyright   : Copyright (C) 2026 Frits van Leeuwen
 * License     : GNU General Public License version 2 or later
 *
 * ========================================================================
 */

namespace Fvl\Component\DisciplineCoach\Site\Helper;

defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\CMS\Filter\OutputFilter;
use Joomla\CMS\Language\Text;
use Joomla\Database\DatabaseInterface;
use Joomla\Database\ParameterType;
use RuntimeException;
use stdClass;

/**
 * Shared metadata queries and preparation helpers for exercises.
 */
class ExerciseMetadataHelper
{
    public function __construct(
        private readonly DatabaseInterface $db,
        private readonly string $fallbackLanguage = 'nl-NL'
    ) {
    }

    /**
     * Fetches language rows by foreign key IDs.
     *
     * @param string   $table     Table name.
     * @param string   $fkCol     Foreign key column.
     * @param int[]    $ids       IDs to filter on.
     * @param string[] $extraCols Additional columns to select.
     *
     * @return array<int, object>
     */
    public function fetchLangRows(string $table, string $fkCol, array $ids, array $extraCols): array
    {
        $cleanIds = array_values(array_filter(array_map('intval', $ids)));
        if ($cleanIds === []) {
            return [];
        }

        $cols = array_merge([$fkCol, 'language'], $extraCols);

        return $this->db->setQuery(
            $this->db->createQuery()
                ->select($cols)
                ->from($this->db->quoteName($table))
                ->where($fkCol . ' IN (' . implode(',', $cleanIds) . ')')
        )->loadObjectList() ?: [];
    }

    /** Loads all stored translations for an exercise keyed by language tag. */
    public function loadExerciseTranslations(int $exerciseId): array
    {
        $fields = ['title', 'alias', 'summary', 'goal', 'materials', 'execution', 'attention_points'];
        $result = [];

        foreach ($this->fetchLangRows('#__dc_exercises_lang', 'exercise_id', [$exerciseId], $fields) as $row) {
            $lang = trim((string) $row->language);
            if ($lang === '') {
                continue;
            }
            foreach ($fields as $f) {
                $result[$lang][$f] = (string) ($row->$f ?? '');
            }
        }

        return $result;
    }

    /** Loads unique tag IDs attached to an exercise. */
    public function loadExerciseTagIds(int $exerciseId): array
    {
        $ids = $this->db->setQuery(
            $this->db->createQuery()
                ->select('tag_id')
                ->from($this->db->quoteName('#__dc_exercise_tag_map'))
                ->where('exercise_id = :eid')
                ->bind(':eid', $exerciseId, ParameterType::INTEGER)
        )->loadColumn() ?: [];

        return array_values(array_unique(array_filter(array_map('intval', $ids))));
    }

    /** Loads tag translations keyed by [tag_id][language] => title. */
    public function loadTagTranslationsForExercise(int $exerciseId): array
    {
        if ($this->loadExerciseTagIds($exerciseId) === []) {
            return [];
        }

        $rows = $this->db->setQuery(
            $this->db->createQuery()
                ->select(['tl.tag_id', 'tl.language', 'tl.title'])
                ->from($this->db->quoteName('#__dc_tags_lang', 'tl'))
                ->innerJoin($this->db->quoteName('#__dc_exercise_tag_map', 'm') . ' ON m.tag_id = tl.tag_id')
                ->where('m.exercise_id = :eid')
                ->bind(':eid', $exerciseId, ParameterType::INTEGER)
        )->loadObjectList() ?: [];

        $result = [];
        foreach ($rows as $row) {
            $tId  = (int) $row->tag_id;
            $lang = trim((string) $row->language);
            if ($tId > 0 && $lang !== '') {
                $result[$tId][$lang] = (string) $row->title;
            }
        }

        return $result;
    }

    /** Loads exercise material items together with their per-language titles. */
    public function loadExerciseMaterialsWithTranslations(int $exerciseId): array
    {
        $materials = $this->db->setQuery(
            $this->db->createQuery()
                ->select([
                    $this->db->quoteName('m.id'),
                    $this->db->quoteName('m.default_language'),
                    $this->db->quoteName('m.image'),
                    $this->db->quoteName('material_map.quantity'),
                    $this->db->quoteName('material_map.ordering'),
                ])
                ->from($this->db->quoteName('#__dc_exercise_material_map', 'material_map'))
                ->innerJoin(
                    $this->db->quoteName('#__dc_exercise_materials', 'm')
                    . ' ON ' . $this->db->quoteName('m.id')
                    . ' = ' . $this->db->quoteName('material_map.material_id')
                )
                ->where($this->db->quoteName('material_map.exercise_id') . ' = :eid')
                ->order($this->db->quoteName('material_map.ordering') . ' ASC, ' . $this->db->quoteName('m.id') . ' ASC')
                ->bind(':eid', $exerciseId, ParameterType::INTEGER)
        )->loadObjectList() ?: [];

        $ids = array_values(array_filter(array_map(static fn ($r): int => (int) $r->id, $materials)));
        if ($ids === []) {
            return [];
        }

        $byMat = [];
        foreach ($this->fetchLangRows('#__dc_exercise_materials_lang', 'material_id', $ids, ['title']) as $row) {
            $byMat[(int) $row->material_id][trim((string) $row->language)] = (string) $row->title;
        }

        return array_map(
            static fn ($m): array => [
                'id'               => (int) $m->id,
                'default_language' => (string) ($m->default_language ?: 'nl-NL'),
                'ordering'         => (int) $m->ordering,
                'image'            => (string) ($m->image ?? ''),
                'quantity'         => $m->quantity === null ? null : (int) $m->quantity,
                'translations'     => $byMat[(int) $m->id] ?? [],
            ],
            $materials
        );
    }

    /** Formats material rows into a newline-separated summary for the given language. */
    public function formatMaterialsTextFromItems(array $materialItems, string $language): string
    {
        $lines = [];
        foreach ($materialItems as $mat) {
            $trans = is_array($mat['translations'] ?? null) ? $mat['translations'] : [];
            $title = trim((string) ($trans[$language] ?? $trans[$this->fallbackLanguage] ?? ''));
            if ($title === '') {
                foreach ($trans as $candidate) {
                    if (trim((string) $candidate) !== '') {
                        $title = trim((string) $candidate);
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

    /** Sanitizes per-language exercise translation entries. */
    public function prepareExerciseTranslations(array $data, string $activeLanguage): array
    {
        $result = [];
        foreach ((array) ($data['translations'] ?? []) as $langTag => $fields) {
            $lang = trim((string) $langTag);
            if ($lang === '' || !is_array($fields)) {
                continue;
            }

            $tTitle = trim((string) ($fields['title'] ?? ''));
            $tGoal  = trim((string) ($fields['goal'] ?? ''));
            $tMats  = trim((string) ($fields['materials'] ?? ''));
            $tExec  = trim((string) ($fields['execution'] ?? ''));
            $tAttn  = trim((string) ($fields['attention_points'] ?? ''));

            if ($tTitle === '' && $tGoal === '' && $tMats === '' && $tExec === '' && $tAttn === '' && $lang !== $activeLanguage) {
                continue;
            }

            $result[$lang] = [
                'title'            => $tTitle,
                'alias'            => $tTitle !== '' ? (OutputFilter::stringURLSafe($tTitle) ?: 'exercise-' . strtolower($lang) . '-' . Factory::getDate()->format('Ymd-His')) : '',
                'summary'          => trim((string) ($fields['summary'] ?? '')),
                'goal'             => $tGoal,
                'materials'        => $tMats,
                'execution'        => $tExec,
                'attention_points' => $tAttn,
            ];
        }

        return $result;
    }

    /** Normalizes submitted material rows, with textarea fallback and reusable translations. */
    public function prepareMaterialItems(array $rawItems, string $activeLanguage, string $fallbackText = '', int $disciplineId = 0): array
    {
        $items = [];
        foreach ($rawItems as $index => $row) {
            if (!is_array($row)) {
                continue;
            }
            $cleanTrans = $this->sanitizeLanguageTitleMap((array) ($row['translations'] ?? []));
            $flatTitle  = trim((string) ($row['title'] ?? ''));
            if ($flatTitle !== '' && !isset($cleanTrans[$activeLanguage])) {
                $cleanTrans[$activeLanguage] = $flatTitle;
            }
            if ($cleanTrans !== [] && $disciplineId > 0 && (int) ($row['id'] ?? 0) <= 0) {
                $cleanTrans = $this->mergeReusableMaterialTranslations(
                    $cleanTrans,
                    $disciplineId
                );
            }
            if ($cleanTrans === []) {
                continue;
            }
            $defaultLang = trim((string) ($row['default_language'] ?? ''));
            if ($defaultLang === '' || !isset($cleanTrans[$defaultLang])) {
                $defaultLang = isset($cleanTrans[$activeLanguage])
                    ? $activeLanguage
                    : (isset($cleanTrans[$this->fallbackLanguage]) ? $this->fallbackLanguage : (string) array_key_first($cleanTrans));
            }
            $items[] = [
                'id'               => (int) ($row['id'] ?? 0),
                'quantity'         => $row['quantity'] ?? null,
                'form_key'         => (string) $index,
                'default_language' => $defaultLang,
                'ordering'         => (int) ($row['ordering'] ?? $index),
                'translations'     => $cleanTrans,
            ];
        }

        if ($items === [] && $fallbackText !== '') {
            $ord = 0;
            foreach (preg_split('/\r\n|\r|\n/', $fallbackText) ?: [] as $line) {
                $clean = trim((string) $line);
                if ($clean !== '') {
                    $translations = [$activeLanguage => $clean];
                    if ($disciplineId > 0) {
                        $translations = $this->mergeReusableMaterialTranslations(
                            $translations,
                            $disciplineId
                        );
                    }
                    $items[] = [
                        'id'               => 0,
                        'quantity'         => null,
                        'default_language' => $activeLanguage,
                        'ordering'         => $ord++,
                        'translations'     => $translations,
                    ];
                }
            }
        }

        foreach ($items as &$item) {
            $quantity = filter_var(
                $item['quantity'] ?? null,
                FILTER_VALIDATE_INT,
                ['options' => ['min_range' => 1, 'max_range' => 4294967295]]
            );

            if ($quantity === false) {
                throw new RuntimeException(
                    Text::_('COM_DISCIPLINECOACH_EXERCISE_MATERIAL_QUANTITY_REQUIRED'),
                    400
                );
            }

            $item['quantity'] = $quantity;
        }
        unset($item);

        return $items;
    }

    /**
     * Adds every stored translation of a recognized reusable material.
     *
     * Recognition is exact and case-insensitive within the requested discipline.
     * It prevents a selected existing material from losing translations in
     * other language tabs because of incomplete browser-side hidden fields.
     */
    public function mergeReusableMaterialTranslations(array $submittedTranslations, int $disciplineId): array
    {
        $matchedMaterialId = 0;

        foreach ($submittedTranslations as $lang => $title) {
            $cleanLang = trim((string) $lang);
            $cleanTitle = trim((string) $title);
            if ($cleanLang === '' || $cleanTitle === '') {
                continue;
            }

            $matchedMaterialId = (int) $this->db->setQuery(
                $this->db->createQuery()
                    ->select('m.id')
                    ->from($this->db->quoteName('#__dc_exercise_materials', 'm'))
                    ->innerJoin(
                        $this->db->quoteName('#__dc_exercise_materials_lang', 'ml')
                        . ' ON ' . $this->db->quoteName('ml.material_id')
                        . ' = ' . $this->db->quoteName('m.id')
                    )
                    ->where($this->db->quoteName('m.discipline_id') . ' = :did')
                    ->where($this->db->quoteName('ml.language') . ' = :lang')
                    ->where('LOWER(' . $this->db->quoteName('ml.title') . ') = LOWER(:title)')
                    ->bind(':did', $disciplineId, ParameterType::INTEGER)
                    ->bind(':lang', $cleanLang, ParameterType::STRING)
                    ->bind(':title', $cleanTitle, ParameterType::STRING)
            )->loadResult();

            if ($matchedMaterialId > 0) {
                break;
            }
        }

        if ($matchedMaterialId <= 0) {
            return $submittedTranslations;
        }

        $rows = $this->db->setQuery(
            $this->db->createQuery()
                ->select([$this->db->quoteName('language'), $this->db->quoteName('title')])
                ->from($this->db->quoteName('#__dc_exercise_materials_lang'))
                ->where($this->db->quoteName('material_id') . ' = :mid')
                ->bind(':mid', $matchedMaterialId, ParameterType::INTEGER)
        )->loadObjectList() ?: [];

        foreach ($rows as $row) {
            $lang = trim((string) $row->language);
            $title = trim((string) $row->title);
            if ($lang !== '' && $title !== '' && !isset($submittedTranslations[$lang])) {
                $submittedTranslations[$lang] = $title;
            }
        }

        return $submittedTranslations;
    }

    /** Validates discipline tags and creates new 'new:<name>' tags strictly per language. */
    public function prepareDisciplineTags(array $submittedTags, array $tagTranslationsInput, int $disciplineId, string $activeLanguage, int $userId): array
    {
        $cleanSubmitted = array_values(array_unique(array_filter(array_map(static fn ($t): string => trim((string) $t), $submittedTags))));
        if ($cleanSubmitted === []) {
            return ['ids' => [], 'translations' => []];
        }

        $tagIds = [];
        $trans  = [];

        foreach ($cleanSubmitted as $rawEntry) {
            $entryTrans = $this->sanitizeLanguageTitleMap((array) ($tagTranslationsInput[$rawEntry] ?? []));

            if (str_starts_with($rawEntry, 'new:')) {
                $name = trim(substr($rawEntry, 4));
                if ($name === '') {
                    continue;
                }
                $lang  = $entryTrans !== [] ? (string) array_key_first($entryTrans) : $activeLanguage;
                $title = $entryTrans[$lang] ?? $name;
                $tagId = $this->findOrCreateCustomTag($title, $disciplineId, $lang, $userId);
                $tagIds[] = $tagId;

                foreach ($entryTrans as $transLang => $transTitle) {
                    $trans[$tagId][$transLang] = $transTitle;
                }
                continue;
            }

            $tagId = (int) $rawEntry;
            if ($tagId <= 0 || !$this->customTagBelongsToDiscipline($tagId, $disciplineId)) {
                throw new RuntimeException(Text::_('COM_DISCIPLINECOACH_EXERCISE_TAG_INVALID'), 400);
            }

            $tagIds[] = $tagId;
            if ($entryTrans !== []) {
                $trans[$tagId] = array_merge($trans[$tagId] ?? [], $entryTrans);
            }
        }

        return ['ids' => array_values(array_unique($tagIds)), 'translations' => $trans];
    }

    /** Removes blank titles and normalizes whitespace in [lang => title] maps. */
    public function sanitizeLanguageTitleMap(array $rawMap): array
    {
        $clean = [];
        foreach ($rawMap as $lang => $title) {
            $k = trim((string) $lang);
            $v = trim(preg_replace('/\s+/u', ' ', (string) $title) ?? '');
            if ($k !== '' && $v !== '') {
                $clean[$k] = $v;
            }
        }

        return $clean;
    }

    /** Confirms a custom tag belongs to the requested discipline. */
    public function customTagBelongsToDiscipline(int $tagId, int $disciplineId): bool
    {
        return (int) $this->db->setQuery(
            $this->db->createQuery()
                ->select('COUNT(*)')
                ->from($this->db->quoteName('#__dc_tags'))
                ->where('id = :tid')
                ->where('discipline_id = :did')
                ->bind(':tid', $tagId, ParameterType::INTEGER)
                ->bind(':did', $disciplineId, ParameterType::INTEGER)
        )->loadResult() > 0;
    }

    /** Finds an existing custom tag for language+title or inserts a new one. */
    public function findOrCreateCustomTag(string $tagName, int $disciplineId, string $activeLanguage, int $userId): int
    {
        $cleanName = trim(preg_replace('/\s+/u', ' ', $tagName) ?? '');
        $cleanLang = trim($activeLanguage);
        if ($cleanName === '' || $cleanLang === '') {
            throw new RuntimeException(Text::_('COM_DISCIPLINECOACH_EXERCISE_TAG_CREATE_FAILED'), 400);
        }

        $existingId = (int) $this->db->setQuery(
            $this->db->createQuery()
                ->select('t.id')
                ->from($this->db->quoteName('#__dc_tags', 't'))
                ->innerJoin($this->db->quoteName('#__dc_tags_lang', 'tl') . ' ON tl.tag_id = t.id')
                ->where('t.discipline_id = :did')
                ->where('tl.language = :lang')
                ->where('LOWER(tl.title) = LOWER(:title)')
                ->bind(':did', $disciplineId, ParameterType::INTEGER)
                ->bind(':lang', $cleanLang, ParameterType::STRING)
                ->bind(':title', $cleanName, ParameterType::STRING)
        )->loadResult();

        if ($existingId > 0) {
            return $existingId;
        }

        $tagRow                   = new stdClass();
        $tagRow->discipline_id    = $disciplineId;
        $tagRow->alias            = OutputFilter::stringURLSafe($cleanName) ?: 'tag-' . bin2hex(random_bytes(3));
        $tagRow->default_language = $cleanLang;
        $tagRow->published        = 1;
        $tagRow->created          = Factory::getDate()->toSql();
        $tagRow->created_by       = $userId;

        $this->db->insertObject('#__dc_tags', $tagRow);
        $newTagId = (int) $this->db->insertid();
        if ($newTagId <= 0) {
            throw new RuntimeException(Text::_('COM_DISCIPLINECOACH_EXERCISE_TAG_CREATE_FAILED'), 500);
        }

        $this->upsertTagTranslations($newTagId, [$cleanLang => $cleanName]);

        return $newTagId;
    }

    /** Upserts per-language tag titles without overwriting unsubmitted languages. */
    public function upsertTagTranslations(int $tagId, array $translations): void
    {
        $cleanMap = $this->sanitizeLanguageTitleMap($translations);
        if ($tagId <= 0 || $cleanMap === []) {
            return;
        }

        foreach ($cleanMap as $lang => $title) {
            $existingId = (int) $this->db->setQuery(
                $this->db->createQuery()
                    ->select('id')
                    ->from($this->db->quoteName('#__dc_tags_lang'))
                    ->where('tag_id = :tid')
                    ->where('language = :lang')
                    ->bind(':tid', $tagId, ParameterType::INTEGER)
                    ->bind(':lang', $lang, ParameterType::STRING)
            )->loadResult();

            $row = (object) ['tag_id' => $tagId, 'language' => $lang, 'title' => $title];
            if ($existingId > 0) {
                $row->id = $existingId;
                $this->db->updateObject('#__dc_tags_lang', $row, 'id');
            } else {
                $this->db->insertObject('#__dc_tags_lang', $row);
            }
        }
    }
}