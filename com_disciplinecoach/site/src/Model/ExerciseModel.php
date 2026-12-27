<?php

/**
 * ========================================================================
 * DisciplineCoach
 * Joomla 6 Component
 * ========================================================================
 *
 * File        : ExerciseModel.php
 * Path        : site/src/Model/ExerciseModel.php
 * Purpose     : Loads, validates, saves and deletes a multilingual exercise
 *               with transactional image upload and cleanup.
 *
 * Author      : Frits van Leeuwen
 * Created     : 2026-12-06
 * Modified    : 2026-12-26
 * Version     : 0.2.3
 *
 * Copyright   : Copyright (C) 2026 Frits van Leeuwen
 * License     : GNU General Public License version 2 or later
 *
 * ========================================================================
 */

namespace Fvl\Component\DisciplineCoach\Site\Model;

defined('_JEXEC') or die;

use Exception;
use Fvl\Component\DisciplineCoach\Site\Helper\ExerciseMetadataHelper;
use Fvl\Component\DisciplineCoach\Site\Service\ExerciseImageService;
use Fvl\Component\DisciplineCoach\Site\Service\MaterialImageService;
use Joomla\CMS\Factory;
use Joomla\CMS\Filter\OutputFilter;
use Joomla\CMS\Form\Form;
use Joomla\CMS\Language\LanguageHelper;
use Joomla\CMS\Language\Text;
use Joomla\CMS\MVC\Model\FormModel;
use Joomla\Database\ParameterType;
use RuntimeException;
use Throwable;

/**
 * Model for creating, editing, viewing and deleting a frontend exercise.
 */
class ExerciseModel extends FormModel
{
    /** @var string Default fallback language when active language has no translation. */
    protected string $fallbackLanguage = 'nl-NL';

    /** @var object|null Cached exercise item. */
    protected ?object $item = null;

    /** @var object|null Cached discipline item. */
    protected ?object $discipline = null;

    /** @var ExerciseImageService|null Lazy-loaded image service. */
    private ?ExerciseImageService $imageService = null;

    /** @var MaterialImageService|null Lazy-loaded material image service. */
    private ?MaterialImageService $materialImageService = null;

    /** @var ExerciseMetadataHelper|null Lazy-loaded metadata helper. */
    private ?ExerciseMetadataHelper $metadataHelper = null;

    /** Returns available frontend content languages (tag => title). */
    public function getAvailableLanguages(): array
    {
        $result = [];

        foreach (LanguageHelper::getLanguages('lang_code') as $tag => $langObj) {
            $cleanTag = trim((string) $tag);
            if ($cleanTag !== '') {
                $result[$cleanTag] = trim((string) ($langObj->title_native ?? $langObj->title ?? $cleanTag)) ?: $cleanTag;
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

    /** Returns available discipline tags with exact per-language translations (no fallback). */
    public function getAvailableTags(int $disciplineId): array
    {
        if ($disciplineId <= 0) {
            return [];
        }

        $db        = $this->getDatabase();
        $published = 1;

        $rows = $db->setQuery(
            $db->createQuery()
                ->select([$db->quoteName('id'), $db->quoteName('alias')])
                ->from($db->quoteName('#__dc_tags'))
                ->where($db->quoteName('discipline_id') . ' = :did')
                ->where($db->quoteName('published') . ' = :pub')
                ->bind(':did', $disciplineId, ParameterType::INTEGER)
                ->bind(':pub', $published, ParameterType::INTEGER)
        )->loadObjectList() ?: [];

        $tagIds = array_values(array_filter(array_map(static fn ($r): int => (int) $r->id, $rows)));
        $byTag  = [];

        foreach ($this->metadata()->fetchLangRows('#__dc_tags_lang', 'tag_id', $tagIds, ['title']) as $row) {
            $title = trim((string) $row->title);
            if ($title !== '') {
                $byTag[(int) $row->tag_id][trim((string) $row->language)] = $title;
            }
        }

        $tags = [];
        foreach ($rows as $row) {
            $id    = (int) $row->id;
            $trans = $byTag[$id] ?? [];
            if ($id > 0 && $trans !== []) {
                $tags[] = ['id' => $id, 'title' => (string) reset($trans), 'translations' => $trans];
            }
        }

        usort($tags, static fn (array $a, array $b): int => strnatcasecmp($a['title'], $b['title']));

        return $tags;
    }

    /** Returns reusable materials for a discipline with their per-language translations. */
    public function getAvailableMaterials(int $disciplineId = 0): array
    {
        $disciplineId = $disciplineId > 0 ? $disciplineId : (int) ($this->getDiscipline()->id ?? 0);
        if ($disciplineId <= 0) {
            return [];
        }

        $db   = $this->getDatabase();
        $rows = $db->setQuery(
            $db->createQuery()
                ->select([
                    $db->quoteName('m.id'),
                    $db->quoteName('m.image'),
                    $db->quoteName('ml.language'),
                    $db->quoteName('ml.title'),
                ])
                ->from($db->quoteName('#__dc_exercise_materials', 'm'))
                ->innerJoin($db->quoteName('#__dc_exercise_materials_lang', 'ml') . ' ON ' . $db->quoteName('ml.material_id') . ' = ' . $db->quoteName('m.id'))
                ->where($db->quoteName('m.discipline_id') . ' = :did')
                ->bind(':did', $disciplineId, ParameterType::INTEGER)
        )->loadObjectList() ?: [];

        $byMaterial = [];
        foreach ($rows as $row) {
            $materialId = (int) $row->id;
            $lang  = trim((string) $row->language);
            $title = trim((string) $row->title);
            if ($lang !== '' && $title !== '') {
                $byMaterial[$materialId]['translations'][$lang] = $title;
            }
            $byMaterial[$materialId]['image'] = trim((string) ($row->image ?? ''));
        }

        $result = [];
        $seen = [];
        foreach ($byMaterial as $materialId => $material) {
            $translations = $material['translations'] ?? [];
            $normalized = $translations;
            ksort($normalized);
            $image = (string) ($material['image'] ?? '');
            $signature = json_encode(
                ['translations' => array_map('mb_strtolower', $normalized), 'image' => $image],
                JSON_UNESCAPED_UNICODE
            );
            if (isset($seen[$signature])) {
                continue;
            }
            $seen[$signature] = true;
            $result[] = [
                'id'           => $materialId,
                'translations' => $translations,
                'image'        => $image,
            ];
        }

        usort(
            $result,
            static function (array $a, array $b): int {
                $titleA = (string) reset($a['translations']);
                $titleB = (string) reset($b['translations']);
                return strnatcasecmp($titleA, $titleB);
            }
        );

        return $result;
    }

    /** Returns the exercise JForm instance. */
    public function getForm($data = [], $loadData = true): Form|false
    {
        Form::addFormPath(JPATH_COMPONENT_SITE . '/forms');

        return $this->loadForm('com_disciplinecoach.exercise', 'exercise', ['control' => 'jform', 'load_data' => $loadData]) ?: false;
    }

    /** Loads form data from user state, existing item, or empty defaults. */
    protected function loadFormData(): array
    {
        $app  = Factory::getApplication();
        $data = $app->getUserState('com_disciplinecoach.edit.exercise.data', []);
        if (!empty($data)) {
            return $data;
        }
        if ($this->getItem() !== null) {
            return (array) $this->item;
        }

        return [
            'id' => 0, 'discipline_id' => $app->getInput()->getInt('discipline_id', 0),
            'language' => $app->getLanguage()->getTag(), 'title' => '', 'alias' => '',
            'tags' => [], 'tag_translations' => [], 'goal' => '', 'materials' => '',
            'material_items' => [], 'execution' => '', 'attention_points' => '',
            'image' => '', 'remove_image' => 0, 'published' => 0, 'translations' => [],
        ];
    }

    /** Loads an exercise visible to the current trainer (own drafts or published items). */
    public function getItem(?int $exerciseId = null): ?object
    {
        if ($exerciseId === null && $this->item !== null) {
            return $this->item;
        }

        $app    = Factory::getApplication();
        $userId = (int) ($app->getIdentity()->id ?? 0);
        if ($userId === 0) {
            return null;
        }

        $exerciseId = $exerciseId ?? $app->getInput()->getInt('id', 0);
        if ($exerciseId <= 0) {
            return null;
        }

        $db       = $this->getDatabase();
        $lang     = $app->getLanguage()->getTag();
        $fallback = $this->fallbackLanguage;
        $trashed  = -2;
        $pub      = 1;

        $item = $db->setQuery(
            $db->createQuery()
                ->select([
                    'exercise.id', 'exercise.discipline_id', 'exercise.created_by', 'exercise.image',
                    'exercise.duration', 'exercise.published', 'exercise.created', 'exercise.modified',
                    'exercise.modified_by', 'exercise.checked_out', 'exercise.checked_out_time',
                    'COALESCE(translation.language, fallback_lang.language) AS language',
                    'COALESCE(translation.title, fallback_lang.title) AS title',
                    'COALESCE(translation.alias, fallback_lang.alias) AS alias',
                    'COALESCE(translation.summary, fallback_lang.summary) AS summary',
                    'COALESCE(translation.goal, fallback_lang.goal) AS goal',
                    'COALESCE(translation.materials, fallback_lang.materials) AS materials',
                    'COALESCE(translation.execution, fallback_lang.execution) AS execution',
                    'COALESCE(translation.attention_points, fallback_lang.attention_points) AS attention_points',
                ])
                ->from($db->quoteName('#__dc_exercises', 'exercise'))
                ->leftJoin($db->quoteName('#__dc_exercises_lang', 'translation') . ' ON translation.exercise_id = exercise.id AND translation.language = :lang')
                ->leftJoin(
                    $db->quoteName('#__dc_exercises_lang', 'fallback_lang')
                    . ' ON fallback_lang.exercise_id = exercise.id AND fallback_lang.id = ('
                    . 'SELECT sub.id FROM ' . $db->quoteName('#__dc_exercises_lang', 'sub')
                    . ' WHERE sub.exercise_id = exercise.id ORDER BY CASE WHEN sub.language = :fb THEN 0 ELSE 1 END, sub.id ASC LIMIT 1)'
                )
                ->where('exercise.id = :id')
                ->where('exercise.published <> :trashed')
                ->extendWhere('AND', ['exercise.created_by = :uid', 'exercise.published = :pub'], 'OR')
                ->bind(':lang', $lang, ParameterType::STRING)
                ->bind(':fb', $fallback, ParameterType::STRING)
                ->bind(':id', $exerciseId, ParameterType::INTEGER)
                ->bind(':trashed', $trashed, ParameterType::INTEGER)
                ->bind(':uid', $userId, ParameterType::INTEGER)
                ->bind(':pub', $pub, ParameterType::INTEGER)
        )->loadObject();

        if ($item !== null) {
            $meta                   = $this->metadata();
            $item->translations     = $meta->loadExerciseTranslations($exerciseId);
            $item->tags             = $meta->loadExerciseTagIds($exerciseId);
            $item->tag_translations = $meta->loadTagTranslationsForExercise($exerciseId);
            $item->material_items   = $meta->loadExerciseMaterialsWithTranslations($exerciseId);

            if (trim((string) ($item->materials ?? '')) === '' && !empty($item->material_items)) {
                $item->materials = $meta->formatMaterialsTextFromItems($item->material_items, (string) ($item->language ?: $lang));
            }
        }

        if ($exerciseId === $app->getInput()->getInt('id', 0)) {
            $this->item = $item ?: null;
        }

        return $item ?: null;
    }

    /** Returns a discipline when the current trainer has an active membership. */
    public function getDiscipline(?int $disciplineId = null): ?object
    {
        if ($disciplineId === null && $this->discipline !== null) {
            return $this->discipline;
        }

        $app    = Factory::getApplication();
        $userId = (int) ($app->getIdentity()->id ?? 0);
        if ($userId === 0) {
            return null;
        }

        if ($disciplineId === null) {
            $item         = $this->getItem();
            $disciplineId = $item !== null ? (int) $item->discipline_id : $app->getInput()->getInt('discipline_id', 0);
        }
        if ($disciplineId <= 0) {
            return null;
        }

        $db       = $this->getDatabase();
        $lang     = $app->getLanguage()->getTag();
        $fallback = $this->fallbackLanguage;
        $pub      = 1;

        $discipline = $db->setQuery(
            $db->createQuery()
                ->select([
                    'discipline.id', 'discipline.image',
                    'COALESCE(translation.language, fallback_lang.language) AS language',
                    'COALESCE(translation.title, fallback_lang.title) AS title',
                    'COALESCE(translation.alias, fallback_lang.alias) AS alias',
                    'membership.id AS membership_id', 'membership.is_moderator AS is_moderator',
                ])
                ->from($db->quoteName('#__dc_disciplines', 'discipline'))
                ->leftJoin($db->quoteName('#__dc_disciplines_lang', 'translation') . ' ON translation.discipline_id = discipline.id AND translation.language = :lang')
                ->leftJoin(
                    $db->quoteName('#__dc_disciplines_lang', 'fallback_lang')
                    . ' ON fallback_lang.discipline_id = discipline.id AND fallback_lang.id = ('
                    . 'SELECT sub.id FROM ' . $db->quoteName('#__dc_disciplines_lang', 'sub')
                    . ' WHERE sub.discipline_id = discipline.id ORDER BY CASE WHEN sub.language = :fb THEN 0 ELSE 1 END, sub.id ASC LIMIT 1)'
                )
                ->innerJoin($db->quoteName('#__dc_discipline_memberships', 'membership') . ' ON membership.discipline_id = discipline.id AND membership.user_id = :uid')
                ->where('discipline.id = :did')
                ->where('discipline.published = :pub')
                ->bind(':lang', $lang, ParameterType::STRING)
                ->bind(':fb', $fallback, ParameterType::STRING)
                ->bind(':uid', $userId, ParameterType::INTEGER)
                ->bind(':did', $disciplineId, ParameterType::INTEGER)
                ->bind(':pub', $pub, ParameterType::INTEGER)
        )->loadObject();

        if ($discipline !== null && $disciplineId === $app->getInput()->getInt('discipline_id', 0)) {
            $this->discipline = $discipline;
        }

        return $discipline ?: null;
    }

    /** Checks moderator status via #__dc_discipline_memberships.is_moderator. */
    public function isDisciplineModerator(int $disciplineId, int $userId = 0): bool
    {
        $userId = $userId > 0 ? $userId : (int) (Factory::getApplication()->getIdentity()->id ?? 0);
        if ($userId <= 0 || $disciplineId <= 0) {
            return false;
        }

        $db    = $this->getDatabase();
        $isMod = 1;

        return (int) $db->setQuery(
            $db->createQuery()
                ->select('COUNT(*)')
                ->from($db->quoteName('#__dc_discipline_memberships'))
                ->where('discipline_id = :did')
                ->where('user_id = :uid')
                ->where('is_moderator = :mod')
                ->bind(':did', $disciplineId, ParameterType::INTEGER)
                ->bind(':uid', $userId, ParameterType::INTEGER)
                ->bind(':mod', $isMod, ParameterType::INTEGER)
        )->loadResult() > 0;
    }

    /** Checks edit rights (owner or moderator on published exercises within discipline). */
    public function canEditExercise(object $item, int $userId = 0): bool
    {
        $userId       = $userId > 0 ? $userId : (int) (Factory::getApplication()->getIdentity()->id ?? 0);
        $exerciseId   = (int) ($item->id ?? 0);
        $disciplineId = (int) ($item->discipline_id ?? 0);
        $createdBy    = (int) ($item->created_by ?? 0);
        $published    = (int) ($item->published ?? 0);

        if ($userId <= 0 || $exerciseId <= 0 || $disciplineId <= 0 || $this->getDiscipline($disciplineId) === null) {
            return false;
        }
        if ($createdBy === $userId) {
            return true;
        }

        return $published === 1 && $this->isDisciplineModerator($disciplineId, $userId);
    }

    /** Checks delete rights (delegates to canEditExercise). */
    public function canDeleteExercise(object $item, int $userId = 0): bool
    {
        return $this->canEditExercise($item, $userId);
    }

    /** Validates permissions, required fields, translations, materials, tags, and image flags. */
    public function prepareData(array $data): array
    {
        $app    = Factory::getApplication();
        $userId = (int) ($app->getIdentity()->id ?? 0);
        if ($userId === 0) {
            throw new RuntimeException(Text::_('COM_DISCIPLINECOACH_LOGIN_REQUIRED'), 403);
        }

        $exerciseId = (int) ($data['id'] ?? 0);
        $authorId   = $userId;

        if ($exerciseId > 0) {
            $item = $this->getItem($exerciseId);
            if ($item === null || !$this->canEditExercise($item, $userId)) {
                throw new RuntimeException(Text::_('COM_DISCIPLINECOACH_EXERCISE_ACCESS_DENIED'), 403);
            }
            $disciplineId = (int) $item->discipline_id;
            $authorId     = (int) ($item->created_by ?? $userId);
        } else {
            $disciplineId = (int) ($data['discipline_id'] ?? $app->getInput()->getInt('discipline_id', 0));
        }

        if ($this->getDiscipline($disciplineId) === null) {
            throw new RuntimeException(Text::_('COM_DISCIPLINECOACH_DISCIPLINE_ACCESS_DENIED'), 403);
        }

        $meta         = $this->metadata();
        $activeLang   = trim((string) ($data['language'] ?? '')) ?: $app->getLanguage()->getTag();
        $translations = $meta->prepareExerciseTranslations($data, $activeLang);

        $primaryLang = $activeLang;
        foreach ([$activeLang, $this->fallbackLanguage] as $candidate) {
            if (trim((string) ($translations[$candidate]['title'] ?? '')) !== '' && trim((string) ($translations[$candidate]['execution'] ?? '')) !== '') {
                $primaryLang = $candidate;
                break;
            }
        }
        if (trim((string) ($translations[$primaryLang]['title'] ?? '')) === '') {
            foreach ($translations as $k => $entry) {
                if (trim((string) ($entry['title'] ?? '')) !== '' && trim((string) ($entry['execution'] ?? '')) !== '') {
                    $primaryLang = (string) $k;
                    break;
                }
            }
        }

        $primary   = $translations[$primaryLang] ?? [];
        $title     = trim((string) ($primary['title'] ?? $data['title'] ?? ''));
        $execution = trim((string) ($primary['execution'] ?? $data['execution'] ?? ''));

        if ($title === '') {
            throw new RuntimeException(Text::_('COM_DISCIPLINECOACH_EXERCISE_TITLE_REQUIRED'), 400);
        }
        if ($execution === '') {
            throw new RuntimeException(Text::_('COM_DISCIPLINECOACH_EXERCISE_EXECUTION_REQUIRED'), 400);
        }

        $alias = OutputFilter::stringURLSafe($title) ?: 'exercise-' . Factory::getDate()->format('Ymd-His');
        $translations[$primaryLang]['title']     = $title;
        $translations[$primaryLang]['alias']     = $alias;
        $translations[$primaryLang]['execution'] = $execution;

        $materialItems = $meta->prepareMaterialItems(
            is_array($data['material_items'] ?? null) ? $data['material_items'] : [],
            $activeLang,
            trim((string) ($data['materials'] ?? '')),
            $disciplineId
        );

        foreach ($translations as $langKey => &$entry) {
            $matText = $meta->formatMaterialsTextFromItems($materialItems, (string) $langKey);
            if ($matText !== '') {
                $entry['materials'] = $matText;
            }
        }
        unset($entry);

        $preparedTags = $meta->prepareDisciplineTags(
            is_array($data['tags'] ?? null) ? $data['tags'] : [],
            is_array($data['tag_translations'] ?? null) ? $data['tag_translations'] : [],
            $disciplineId,
            $activeLang,
            $userId
        );

        $published = in_array((int) ($data['published'] ?? 0), [0, 1], true) ? (int) $data['published'] : 0;

        return [
            'id'               => $exerciseId,
            'discipline_id'    => $disciplineId,
            'created_by'       => $authorId,
            'modified_by'      => $userId,
            'language'         => $activeLang,
            'title'            => $title,
            'alias'            => $alias,
            'tags'             => $preparedTags['ids'],
            'tag_translations' => $preparedTags['translations'],
            'goal'             => (string) ($primary['goal'] ?? ''),
            'materials'        => $meta->formatMaterialsTextFromItems($materialItems, $activeLang) ?: trim((string) ($data['materials'] ?? '')),
            'material_items'   => $materialItems,
            'execution'        => $execution,
            'attention_points' => (string) ($primary['attention_points'] ?? ''),
            'image'            => trim((string) ($data['image'] ?? '')),
            'remove_image'     => !empty($data['remove_image']) ? 1 : 0,
            'published'        => $published,
            'translations'     => $translations,
        ];
    }

    /** Saves exercise, translations, tags, and materials atomically with image rollback/cleanup. */
    public function save(array $data): int
    {
        $preparedData = $this->prepareData($data);
        $exerciseId   = (int) $preparedData['id'];
        $db           = $this->getDatabase();
        $images       = $this->images();
        $materialImages = $this->materialImages();
        $existingImg  = $exerciseId > 0 ? $images->getStoredPath($db, $exerciseId) : '';

        $files     = Factory::getApplication()->getInput()->files->get('jform', [], 'array');
        $imageFile = is_array($files['image_file'] ?? null) ? $files['image_file'] : [];
        $hasUpload = !empty($imageFile['tmp_name']) && (int) ($imageFile['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE;
        $materialFiles = is_array($files['material_images'] ?? null) ? $files['material_images'] : [];

        $uploadedNewPath = '';
        $uploadedMaterialPaths = [];
        try {
            if ($hasUpload) {
                $uploadedNewPath       = $images->upload($imageFile, (int) $preparedData['discipline_id']);
                $preparedData['image'] = $uploadedNewPath;
            } elseif (!empty($preparedData['remove_image'])) {
                $preparedData['image'] = '';
            } else {
                $preparedData['image'] = $existingImg;
            }

            foreach ($preparedData['material_items'] as &$materialItem) {
                $formKey = (string) ($materialItem['form_key'] ?? '');
                $fileData = is_array($materialFiles[$formKey] ?? null) ? $materialFiles[$formKey] : [];
                $uploadedPath = $materialImages->upload($fileData, (int) $preparedData['discipline_id']);
                if ($uploadedPath !== '') {
                    $materialItem['image_path'] = $uploadedPath;
                    $uploadedMaterialPaths[] = $uploadedPath;
                }
            }
            unset($materialItem);
        } catch (Throwable $exception) {
            $images->deleteIfManaged($uploadedNewPath);
            foreach ($uploadedMaterialPaths as $path) {
                $materialImages->deleteIfUnreferenced($db, $path);
            }
            throw $exception;
        }

        $date = Factory::getDate()->toSql();
        $db->transactionStart();

        try {
            if ($exerciseId > 0) {
                $this->updateExercise($exerciseId, $preparedData, $date);
            } else {
                $exerciseId = $this->insertExercise($preparedData, $date);
            }
            $this->saveTranslations($exerciseId, $preparedData);
            $this->saveCustomTags($exerciseId, $preparedData);
            $oldMaterialImages = $this->saveExerciseMaterials($exerciseId, $preparedData);
            $db->transactionCommit();
        } catch (Throwable $exception) {
            $db->transactionRollback();
            // Roll back a newly uploaded file so failed saves leave no orphans.
            $images->deleteIfManaged($uploadedNewPath);
            foreach ($uploadedMaterialPaths as $path) {
                $materialImages->deleteIfUnreferenced($db, $path);
            }
            throw $exception;
        }

        // Remove the previous file only after the DB transaction commits.
        if ($existingImg !== '' && $existingImg !== (string) $preparedData['image']) {
            $images->deleteIfManaged($existingImg);
        }
        foreach (array_unique($oldMaterialImages) as $path) {
            $materialImages->deleteIfUnreferenced($db, $path);
        }

        $this->item = $this->discipline = null;

        return $exerciseId;
    }

    /** Permanently deletes an exercise and its child records, then cleans up its image. */
    public function delete(int $exerciseId): bool
    {
        $userId = (int) (Factory::getApplication()->getIdentity()->id ?? 0);
        if ($userId === 0) {
            throw new RuntimeException(Text::_('COM_DISCIPLINECOACH_LOGIN_REQUIRED'), 403);
        }
        if ($exerciseId <= 0) {
            throw new RuntimeException(Text::_('COM_DISCIPLINECOACH_EXERCISE_NOT_FOUND'), 404);
        }

        $item = $this->getItem($exerciseId);
        if ($item === null || !$this->canDeleteExercise($item, $userId)) {
            throw new RuntimeException(Text::_('COM_DISCIPLINECOACH_EXERCISE_ACCESS_DENIED'), 403);
        }

        $db            = $this->getDatabase();
        $existingImage = $this->images()->getStoredPath($db, $exerciseId);
        $db->transactionStart();

        try {
            foreach (['#__dc_exercise_material_map', '#__dc_exercise_tag_map', '#__dc_exercises_lang'] as $table) {
                $db->setQuery($db->createQuery()->delete($db->quoteName($table))->where('exercise_id = :eid')->bind(':eid', $exerciseId, ParameterType::INTEGER))->execute();
            }
            $db->setQuery($db->createQuery()->delete($db->quoteName('#__dc_exercises'))->where('id = :eid')->bind(':eid', $exerciseId, ParameterType::INTEGER))->execute();
            $db->transactionCommit();
        } catch (Throwable $exception) {
            $db->transactionRollback();
            throw $exception;
        }

        $this->images()->deleteIfManaged($existingImage);
        $this->item = $this->discipline = null;

        return true;
    }

    /** Inserts the language-neutral exercise record and returns its new ID. */
    protected function insertExercise(array $data, string $date): int
    {
        $db       = $this->getDatabase();
        $exercise = (object) [
            'discipline_id' => (int) $data['discipline_id'], 'created_by' => (int) $data['created_by'],
            'image' => (string) $data['image'], 'duration' => null, 'published' => (int) $data['published'],
            'created' => $date, 'modified' => null, 'modified_by' => 0, 'checked_out' => 0, 'checked_out_time' => null,
        ];
        $db->insertObject('#__dc_exercises', $exercise);
        $id = (int) $db->insertid();
        if ($id <= 0) {
            throw new RuntimeException(Text::_('COM_DISCIPLINECOACH_EXERCISE_SAVE_FAILED'), 500);
        }

        return $id;
    }

/** Updates image, publish state, and modification metadata on #__dc_exercises. */
    protected function updateExercise(int $exerciseId, array $data, string $date): void
    {
        $row = (object) [
            'id'          => $exerciseId,
            'image'       => (string) $data['image'],
            'published'   => (int) $data['published'],
            'modified'    => $date,
            'modified_by' => (int) ($data['modified_by'] ?? $data['created_by']),
        ];

        $this->getDatabase()->updateObject('#__dc_exercises', $row, 'id');
    }

    /** Upserts non-empty exercise translation rows into #__dc_exercises_lang. */
    protected function saveTranslations(int $exerciseId, array $data): void
    {
        $db = $this->getDatabase();
        foreach ((array) ($data['translations'] ?? []) as $lang => $fields) {
            $cleanLang = trim((string) $lang);
            if ($cleanLang === '' || !is_array($fields)) {
                continue;
            }
            $title = trim((string) ($fields['title'] ?? ''));
            $exec  = trim((string) ($fields['execution'] ?? ''));
            $goal  = (string) ($fields['goal'] ?? '');
            $attn  = (string) ($fields['attention_points'] ?? '');
            $mats  = (string) ($fields['materials'] ?? '');
            if ($title === '' && $exec === '' && trim($goal) === '' && trim($attn) === '' && trim($mats) === '') {
                continue;
            }

            $row = (object) [
                'exercise_id' => $exerciseId, 'language' => $cleanLang, 'title' => $title,
                'alias' => trim((string) ($fields['alias'] ?? '')) ?: ($title !== '' ? OutputFilter::stringURLSafe($title) : ''),
                'summary' => (string) ($fields['summary'] ?? ''), 'goal' => $goal,
                'materials' => $mats, 'execution' => $exec, 'attention_points' => $attn,
            ];
            $translationId = $this->getTranslationId($exerciseId, $cleanLang);
            if ($translationId > 0) {
                $row->id = $translationId;
                $db->updateObject('#__dc_exercises_lang', $row, 'id');
            } else {
                $db->insertObject('#__dc_exercises_lang', $row);
            }
        }
    }

    /** Replaces tag mappings for an exercise and upserts supplied tag translations. */
    protected function saveCustomTags(int $exerciseId, array $data): void
    {
        $db       = $this->getDatabase();
        $tagTrans = is_array($data['tag_translations'] ?? null) ? $data['tag_translations'] : [];
        $db->setQuery($db->createQuery()->delete($db->quoteName('#__dc_exercise_tag_map'))->where('exercise_id = :eid')->bind(':eid', $exerciseId, ParameterType::INTEGER))->execute();

        foreach (array_unique(array_map('intval', (array) ($data['tags'] ?? []))) as $tagId) {
            if ($tagId <= 0) {
                continue;
            }
            $mapRow = (object) ['exercise_id' => $exerciseId, 'tag_id' => $tagId];
            $db->insertObject('#__dc_exercise_tag_map', $mapRow);
            if (isset($tagTrans[$tagId]) && is_array($tagTrans[$tagId])) {
                $this->metadata()->upsertTagTranslations($tagId, $tagTrans[$tagId]);
            }
        }
    }

    /** Saves exercise links and submitted translations to discipline-scoped materials. */
    protected function saveExerciseMaterials(int $exerciseId, array $data): array
    {
        $db   = $this->getDatabase();
        $meta = $this->metadata();
        $images = $this->materialImages();
        $disciplineId = (int) ($data['discipline_id'] ?? 0);
        $replacedImages = [];
        $db->setQuery(
            $db->createQuery()
                ->delete($db->quoteName('#__dc_exercise_material_map'))
                ->where('exercise_id = :eid')
                ->bind(':eid', $exerciseId, ParameterType::INTEGER)
        )->execute();

        $ordering = 0;
        foreach ((array) ($data['material_items'] ?? []) as $item) {
            if (!is_array($item)) {
                continue;
            }
            $cleanTrans = $meta->sanitizeLanguageTitleMap((array) ($item['translations'] ?? []));
            if ($cleanTrans === []) {
                continue;
            }
            $defaultLang = trim((string) ($item['default_language'] ?? ''));
            if ($defaultLang === '' || !isset($cleanTrans[$defaultLang])) {
                $defaultLang = (string) array_key_first($cleanTrans);
            }

            $materialId = (int) ($item['id'] ?? 0);
            $wasExplicitlySelected = $materialId > 0;
            $createdMaterial = false;

            if ($materialId > 0) {
                $belongsToDiscipline = (int) $db->setQuery(
                    $db->createQuery()
                        ->select('COUNT(*)')
                        ->from($db->quoteName('#__dc_exercise_materials'))
                        ->where('id = :material_id')
                        ->where('discipline_id = :discipline_id')
                        ->bind(':material_id', $materialId, ParameterType::INTEGER)
                        ->bind(':discipline_id', $disciplineId, ParameterType::INTEGER)
                )->loadResult() > 0;

                if (!$belongsToDiscipline) {
                    throw new RuntimeException(Text::_('COM_DISCIPLINECOACH_EXERCISE_MATERIAL_INVALID'), 400);
                }
            } else {
                foreach ($cleanTrans as $language => $title) {
                    $materialId = (int) $db->setQuery(
                        $db->createQuery()
                            ->select('m.id')
                            ->from($db->quoteName('#__dc_exercise_materials', 'm'))
                            ->innerJoin(
                                $db->quoteName('#__dc_exercise_materials_lang', 'ml')
                                . ' ON ml.material_id = m.id'
                            )
                            ->where('m.discipline_id = :discipline_id')
                            ->where('ml.language = :language')
                            ->where('LOWER(ml.title) = LOWER(:title)')
                            ->order('m.id ASC')
                            ->bind(':discipline_id', $disciplineId, ParameterType::INTEGER)
                            ->bind(':language', $language, ParameterType::STRING)
                            ->bind(':title', $title, ParameterType::STRING)
                    )->loadResult();
                    if ($materialId > 0) {
                        break;
                    }
                }
            }

            if ($materialId <= 0) {
                $materialRow = (object) [
                    'discipline_id'    => $disciplineId,
                    'default_language' => $defaultLang,
                    'image'            => trim((string) ($item['image_path'] ?? '')),
                ];
                $db->insertObject('#__dc_exercise_materials', $materialRow);
                $materialId = (int) $db->insertid();
                if ($materialId <= 0) {
                    throw new RuntimeException(Text::_('COM_DISCIPLINECOACH_EXERCISE_SAVE_FAILED'), 500);
                }
                $createdMaterial = true;
            }

            $uploadedImagePath = trim((string) ($item['image_path'] ?? ''));
            if ($uploadedImagePath !== '') {
                $existingImagePath = $images->getStoredPath($db, $materialId);
                if ($existingImagePath !== '' && $existingImagePath !== $uploadedImagePath) {
                    $replacedImages[] = $existingImagePath;
                }
                if ($existingImagePath !== $uploadedImagePath) {
                    $materialRow = (object) ['id' => $materialId, 'image' => $uploadedImagePath];
                    $db->updateObject('#__dc_exercise_materials', $materialRow, 'id');
                }
            }

            if ($wasExplicitlySelected || $createdMaterial) {
                foreach ($cleanTrans as $language => $title) {
                    $translationId = (int) $db->setQuery(
                        $db->createQuery()
                            ->select('id')
                            ->from($db->quoteName('#__dc_exercise_materials_lang'))
                            ->where('material_id = :material_id')
                            ->where('language = :language')
                            ->bind(':material_id', $materialId, ParameterType::INTEGER)
                            ->bind(':language', $language, ParameterType::STRING)
                    )->loadResult();
                    $langRow = (object) [
                        'material_id' => $materialId,
                        'language'    => $language,
                        'title'       => $title,
                    ];

                    if ($translationId > 0) {
                        $langRow->id = $translationId;
                        $db->updateObject('#__dc_exercise_materials_lang', $langRow, 'id');
                    } else {
                        $db->insertObject('#__dc_exercise_materials_lang', $langRow);
                    }
                }
            }

            $mapRow = (object) [
                'exercise_id' => $exerciseId,
                'material_id' => $materialId,
                'quantity'    => (int) ($item['quantity'] ?? 0),
                'ordering'    => $ordering++,
            ];
            $db->insertObject('#__dc_exercise_material_map', $mapRow);
        }

        return $replacedImages;
    }

    /** Returns the primary key of an existing exercise translation row, or 0. */
    protected function getTranslationId(int $exerciseId, string $language): int
    {
        $db = $this->getDatabase();

        return (int) $db->setQuery(
            $db->createQuery()->select('id')->from($db->quoteName('#__dc_exercises_lang'))->where('exercise_id = :eid')->where('language = :lang')->bind(':eid', $exerciseId, ParameterType::INTEGER)->bind(':lang', $language, ParameterType::STRING)
        )->loadResult();
    }

    /** Returns the lazy-loaded exercise image service. */
    private function images(): ExerciseImageService
    {
        return $this->imageService ??= new ExerciseImageService();
    }

    /** Returns the lazy-loaded material image service. */
    private function materialImages(): MaterialImageService
    {
        return $this->materialImageService ??= new MaterialImageService();
    }

    /** Returns the lazy-loaded metadata helper bound to the current database. */
    private function metadata(): ExerciseMetadataHelper
    {
        return $this->metadataHelper ??= new ExerciseMetadataHelper($this->getDatabase(), $this->fallbackLanguage);
    }
}