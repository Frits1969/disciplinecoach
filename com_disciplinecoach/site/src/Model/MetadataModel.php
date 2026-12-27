<?php
/**
 * DisciplineCoach — moderator metadata management model.
 *
 * @version 0.2.3
 * @modified 2026-12-26
 * @copyright Copyright (C) 2026 Frits van Leeuwen
 * @license GNU General Public License version 2 or later
 */

namespace Fvl\Component\DisciplineCoach\Site\Model;

defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\CMS\Language\LanguageHelper;
use Joomla\CMS\Language\Text;
use Joomla\CMS\MVC\Model\BaseDatabaseModel;
use Joomla\Database\ParameterType;
use Fvl\Component\DisciplineCoach\Site\Service\MaterialImageService;
use RuntimeException;

class MetadataModel extends BaseDatabaseModel
{
    public function getDiscipline(int $disciplineId): object
    {
        $userId = (int) (Factory::getApplication()->getIdentity()->id ?? 0);
        if ($userId <= 0 || $disciplineId <= 0) {
            throw new RuntimeException(Text::_('COM_DISCIPLINECOACH_METADATA_ACCESS_DENIED'), 403);
        }

        $db = $this->getDatabase();
        $moderator = 1;
        $published = 1;
        $language = Factory::getApplication()->getLanguage()->getTag();
        $fallbackLanguage = 'nl-NL';
        $row = $db->setQuery(
            $db->createQuery()
                ->select(['d.id', 'COALESCE(dl.title, fallback.title) AS title'])
                ->from($db->quoteName('#__dc_disciplines', 'd'))
                ->leftJoin(
                    $db->quoteName('#__dc_disciplines_lang', 'dl')
                    . ' ON dl.discipline_id = d.id AND dl.language = :language'
                )
                ->leftJoin(
                    $db->quoteName('#__dc_disciplines_lang', 'fallback')
                    . ' ON fallback.discipline_id = d.id AND fallback.id = ('
                    . 'SELECT sub.id FROM ' . $db->quoteName('#__dc_disciplines_lang', 'sub')
                    . ' WHERE sub.discipline_id = d.id ORDER BY CASE WHEN sub.language = :fallback_lang'
                    . ' THEN 0 ELSE 1 END, sub.id ASC LIMIT 1)'
                )
                ->innerJoin(
                    $db->quoteName('#__dc_discipline_memberships', 'membership')
                    . ' ON membership.discipline_id = d.id AND membership.user_id = :user_id'
                )
                ->where('d.id = :discipline_id')
                ->where('d.published = :published')
                ->where('membership.is_moderator = :moderator')
                ->bind(':language', $language, ParameterType::STRING)
                ->bind(':fallback_lang', $fallbackLanguage, ParameterType::STRING)
                ->bind(':user_id', $userId, ParameterType::INTEGER)
                ->bind(':discipline_id', $disciplineId, ParameterType::INTEGER)
                ->bind(':published', $published, ParameterType::INTEGER)
                ->bind(':moderator', $moderator, ParameterType::INTEGER)
        )->loadObject();

        if (!$row) {
            throw new RuntimeException(Text::_('COM_DISCIPLINECOACH_METADATA_ACCESS_DENIED'), 403);
        }

        return $row;
    }

    public function getLanguages(): array
    {
        $languages = [];
        foreach (LanguageHelper::getLanguages('lang_code') as $tag => $language) {
            $languages[(string) $tag] = (string) ($language->title_native ?? $language->title ?? $tag);
        }

        return $languages;
    }

    public function getTags(int $disciplineId): array
    {
        $this->getDiscipline($disciplineId);
        $db = $this->getDatabase();
        $tags = $db->setQuery(
            $db->createQuery()
                ->select(['id', 'alias'])
                ->from($db->quoteName('#__dc_tags'))
                ->where('discipline_id = :discipline_id')
                ->order('id ASC')
                ->bind(':discipline_id', $disciplineId, ParameterType::INTEGER)
        )->loadObjectList() ?: [];

        foreach ($tags as $tag) {
            $tag->translations = [];
            $tagId = (int) $tag->id;
            $rows = $db->setQuery(
                $db->createQuery()
                    ->select(['language', 'title'])
                    ->from($db->quoteName('#__dc_tags_lang'))
                    ->where('tag_id = :tag_id')
                    ->bind(':tag_id', $tagId, ParameterType::INTEGER)
            )->loadObjectList() ?: [];
            foreach ($rows as $translation) {
                $tag->translations[(string) $translation->language] = (string) $translation->title;
            }
        }

        $sortLanguage = Factory::getApplication()->getLanguage()->getTag();
        $languageOrder = array_keys($this->getLanguages());
        $sortTitle = static function (object $tag) use ($sortLanguage, $languageOrder): string {
            $title = trim((string) ($tag->translations[$sortLanguage] ?? ''));
            if ($title !== '') {
                return $title;
            }

            foreach ($languageOrder as $language) {
                $title = trim((string) ($tag->translations[$language] ?? ''));
                if ($title !== '') {
                    return $title;
                }
            }

            return '';
        };
        usort($tags, static function (object $left, object $right) use ($sortTitle): int {
            $comparison = strnatcasecmp($sortTitle($left), $sortTitle($right));

            return $comparison !== 0 ? $comparison : ((int) $left->id <=> (int) $right->id);
        });

        return $tags;
    }

    public function getMaterials(int $disciplineId): array
    {
        $this->getDiscipline($disciplineId);
        $db = $this->getDatabase();
        $rows = $db->setQuery(
            $db->createQuery()
                ->select(['m.id', 'm.image', 'ml.language', 'ml.title'])
                ->from($db->quoteName('#__dc_exercise_materials', 'm'))
                ->innerJoin($db->quoteName('#__dc_exercise_materials_lang', 'ml') . ' ON ml.material_id = m.id')
                ->where('m.discipline_id = :discipline_id')
                ->order('m.id ASC')
                ->bind(':discipline_id', $disciplineId, ParameterType::INTEGER)
        )->loadObjectList() ?: [];

        $groups = [];
        foreach ($rows as $row) {
            $id = (int) $row->id;
            $groups[$id]['image'] = trim((string) ($row->image ?? ''));
            $groups[$id]['translations'][(string) $row->language] = (string) $row->title;
        }

        $materialGroups = [];
        foreach ($groups as $id => $material) {
            $translations = $material['translations'] ?? [];
            $image = (string) ($material['image'] ?? '');
            $normalized = $translations;
            ksort($normalized);
            $signature = json_encode(
                ['translations' => array_map('mb_strtolower', $normalized), 'image' => $image],
                JSON_UNESCAPED_UNICODE
            );
            if (!isset($materialGroups[$signature])) {
                $materialGroups[$signature] = [
                    'ids' => [],
                    'translations' => $translations,
                    'image' => $image,
                ];
            }
            $materialGroups[$signature]['ids'][] = $id;
        }

        $materialGroups = array_values($materialGroups);
        $sortLanguage = Factory::getApplication()->getLanguage()->getTag();
        $languageOrder = array_keys($this->getLanguages());
        $sortTitle = static function (array $material) use ($sortLanguage, $languageOrder): string {
            $title = trim((string) ($material['translations'][$sortLanguage] ?? ''));
            if ($title !== '') {
                return $title;
            }

            foreach ($languageOrder as $language) {
                $title = trim((string) ($material['translations'][$language] ?? ''));
                if ($title !== '') {
                    return $title;
                }
            }

            return '';
        };
        usort($materialGroups, static function (array $left, array $right) use ($sortTitle): int {
            $comparison = strnatcasecmp($sortTitle($left), $sortTitle($right));
            if ($comparison !== 0) {
                return $comparison;
            }

            return (int) ($left['ids'][0] ?? 0) <=> (int) ($right['ids'][0] ?? 0);
        });

        return $materialGroups;
    }

    public function saveTag(int $disciplineId, int $tagId, array $rawTranslations): void
    {
        $this->getDiscipline($disciplineId);
        $allowedLanguages = $this->getLanguages();
        $translations = $this->cleanTranslations($rawTranslations, 255);
        if ($translations === []) {
            throw new RuntimeException(Text::_('COM_DISCIPLINECOACH_METADATA_TRANSLATION_REQUIRED'), 400);
        }

        $db = $this->getDatabase();
        $db->transactionStart();
        try {
            if ($tagId > 0) {
                $query = $db->createQuery()
                    ->select('COUNT(*)')
                    ->from($db->quoteName('#__dc_tags'))
                    ->where('id = :tag_id')
                    ->where('discipline_id = :discipline_id')
                    ->bind(':tag_id', $tagId, ParameterType::INTEGER)
                    ->bind(':discipline_id', $disciplineId, ParameterType::INTEGER);
                if ((int) $db->setQuery($query)->loadResult() === 0) {
                    throw new RuntimeException(Text::_('COM_DISCIPLINECOACH_METADATA_ITEM_NOT_FOUND'), 404);
                }
            } else {
                $tag = (object) [
                    'discipline_id' => $disciplineId,
                    'alias' => 'tag-' . bin2hex(random_bytes(5)),
                    'default_language' => (string) array_key_first($translations),
                    'published' => 1,
                    'created' => Factory::getDate()->toSql(),
                    'created_by' => (int) Factory::getApplication()->getIdentity()->id,
                ];
                $db->insertObject('#__dc_tags', $tag);
                $tagId = (int) $db->insertid();
            }

            foreach ($translations as $language => $title) {
                $translationId = (int) $db->setQuery(
                    $db->createQuery()
                        ->select('id')
                        ->from($db->quoteName('#__dc_tags_lang'))
                        ->where('tag_id = :tag_id')
                        ->where('language = :language')
                        ->bind(':tag_id', $tagId, ParameterType::INTEGER)
                        ->bind(':language', $language, ParameterType::STRING)
                )->loadResult();
                $row = (object) ['tag_id' => $tagId, 'language' => $language, 'title' => $title];
                if ($translationId > 0) {
                    $row->id = $translationId;
                    $db->updateObject('#__dc_tags_lang', $row, 'id');
                } else {
                    $db->insertObject('#__dc_tags_lang', $row);
                }
            }

            foreach ($rawTranslations as $language => $title) {
                $language = trim((string) $language);
                if ($language !== '' && isset($allowedLanguages[$language]) && trim((string) $title) === '') {
                    $db->setQuery(
                        $db->createQuery()
                            ->delete($db->quoteName('#__dc_tags_lang'))
                            ->where('tag_id = :tag_id')
                            ->where('language = :language')
                            ->bind(':tag_id', $tagId, ParameterType::INTEGER)
                            ->bind(':language', $language, ParameterType::STRING)
                    )->execute();
                }
            }
            $db->transactionCommit();
        } catch (\Throwable $exception) {
            $db->transactionRollback();
            throw $exception;
        }
    }

    public function deleteTag(int $disciplineId, int $tagId): void
    {
        $this->getDiscipline($disciplineId);
        $db = $this->getDatabase();
        $db->transactionStart();
        try {
            $query = $db->createQuery()
                ->delete($db->quoteName('#__dc_tags'))
                ->where('id = :tag_id')
                ->where('discipline_id = :discipline_id')
                ->bind(':tag_id', $tagId, ParameterType::INTEGER)
                ->bind(':discipline_id', $disciplineId, ParameterType::INTEGER);
            $db->setQuery($query)->execute();
            if ($db->getAffectedRows() === 0) {
                throw new RuntimeException(Text::_('COM_DISCIPLINECOACH_METADATA_ITEM_NOT_FOUND'), 404);
            }
            $db->transactionCommit();
        } catch (\Throwable $exception) {
            $db->transactionRollback();
            throw $exception;
        }
    }

    public function createMaterial(int $disciplineId, array $rawTranslations, array $imageFile = []): void
    {
        $this->getDiscipline($disciplineId);
        $translations = $this->cleanTranslations($rawTranslations, 255);
        if ($translations === []) {
            throw new RuntimeException(Text::_('COM_DISCIPLINECOACH_METADATA_TRANSLATION_REQUIRED'), 400);
        }

        $db = $this->getDatabase();
        $images = $this->materialImages();
        $uploadedPath = $images->upload($imageFile, $disciplineId);
        $oldImage = '';
        $db->transactionStart();
        try {
            $materialId = 0;
            foreach ($translations as $language => $title) {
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

            if ($materialId <= 0) {
                $material = (object) [
                    'discipline_id' => $disciplineId,
                    'default_language' => (string) array_key_first($translations),
                    'image' => $uploadedPath,
                ];
                $db->insertObject('#__dc_exercise_materials', $material);
                $materialId = (int) $db->insertid();
                if ($materialId <= 0) {
                    throw new RuntimeException(Text::_('COM_DISCIPLINECOACH_METADATA_SAVE_FAILED'), 500);
                }
            } elseif ($uploadedPath !== '') {
                $oldImage = $images->getStoredPath($db, $materialId);
                $imageRow = (object) ['id' => $materialId, 'image' => $uploadedPath];
                $db->updateObject(
                    '#__dc_exercise_materials',
                    $imageRow,
                    'id'
                );
            }

            foreach ($translations as $language => $title) {
                $translationId = (int) $db->setQuery(
                    $db->createQuery()
                        ->select('id')
                        ->from($db->quoteName('#__dc_exercise_materials_lang'))
                        ->where('material_id = :material_id')
                        ->where('language = :language')
                        ->bind(':material_id', $materialId, ParameterType::INTEGER)
                        ->bind(':language', $language, ParameterType::STRING)
                )->loadResult();
                $row = (object) ['material_id' => $materialId, 'language' => $language, 'title' => $title];
                if ($translationId > 0) {
                    $row->id = $translationId;
                    $db->updateObject('#__dc_exercise_materials_lang', $row, 'id');
                } else {
                    $db->insertObject('#__dc_exercise_materials_lang', $row);
                }
            }

            $exerciseIds = array_map('intval', $db->setQuery(
                $db->createQuery()
                    ->select('exercise_id')
                    ->from($db->quoteName('#__dc_exercise_material_map'))
                    ->where('material_id = :material_id')
                    ->bind(':material_id', $materialId, ParameterType::INTEGER)
            )->loadColumn() ?: []);
            $this->refreshExerciseMaterialText($exerciseIds);
            $db->transactionCommit();
        } catch (\Throwable $exception) {
            $db->transactionRollback();
            $images->deleteIfUnreferenced($db, $uploadedPath);
            throw $exception;
        }

        if ($oldImage !== '' && $oldImage !== $uploadedPath) {
            $images->deleteIfUnreferenced($db, $oldImage);
        }
    }

    public function saveMaterial(
        int $disciplineId,
        array $materialIds,
        array $rawTranslations,
        array $imageFile = []
    ): void
    {
        $this->getDiscipline($disciplineId);
        $allowedLanguages = $this->getLanguages();
        $translations = $this->cleanTranslations($rawTranslations, 255);
        $ids = array_values(array_unique(array_filter(array_map('intval', $materialIds))));
        if ($translations === [] || $ids === []) {
            throw new RuntimeException(Text::_('COM_DISCIPLINECOACH_METADATA_ITEM_NOT_FOUND'), 400);
        }

        $db = $this->getDatabase();
        $images = $this->materialImages();
        $exerciseIds = [];
        foreach ($ids as $materialId) {
            $valid = (int) $db->setQuery(
                $db->createQuery()
                    ->select('COUNT(*)')
                    ->from($db->quoteName('#__dc_exercise_materials', 'm'))
                    ->where('m.id = :material_id')
                    ->where('m.discipline_id = :discipline_id')
                    ->bind(':material_id', $materialId, ParameterType::INTEGER)
                    ->bind(':discipline_id', $disciplineId, ParameterType::INTEGER)
            )->loadResult();
            if ($valid === 0) {
                throw new RuntimeException(Text::_('COM_DISCIPLINECOACH_METADATA_ITEM_NOT_FOUND'), 404);
            }
            $exerciseIds = array_merge(
                $exerciseIds,
                array_map('intval', $db->setQuery(
                    $db->createQuery()
                        ->select('exercise_id')
                        ->from($db->quoteName('#__dc_exercise_material_map'))
                        ->where('material_id = :material_id')
                        ->bind(':material_id', $materialId, ParameterType::INTEGER)
                )->loadColumn() ?: [])
            );
        }

        $uploadedPath = $images->upload($imageFile, $disciplineId);
        $oldImages = [];
        $db->transactionStart();
        try {
            foreach ($ids as $materialId) {
                if ($uploadedPath !== '') {
                    $oldImage = $images->getStoredPath($db, $materialId);
                    if ($oldImage !== '' && $oldImage !== $uploadedPath) {
                        $oldImages[] = $oldImage;
                    }
                    $imageRow = (object) ['id' => $materialId, 'image' => $uploadedPath];
                    $db->updateObject(
                        '#__dc_exercise_materials',
                        $imageRow,
                        'id'
                    );
                }

                foreach ($translations as $language => $title) {
                    $translationId = (int) $db->setQuery(
                        $db->createQuery()
                            ->select('id')
                            ->from($db->quoteName('#__dc_exercise_materials_lang'))
                            ->where('material_id = :material_id')
                            ->where('language = :language')
                            ->bind(':material_id', $materialId, ParameterType::INTEGER)
                            ->bind(':language', $language, ParameterType::STRING)
                    )->loadResult();
                    $row = (object) ['material_id' => $materialId, 'language' => $language, 'title' => $title];
                    if ($translationId > 0) {
                        $row->id = $translationId;
                        $db->updateObject('#__dc_exercise_materials_lang', $row, 'id');
                    } else {
                        $db->insertObject('#__dc_exercise_materials_lang', $row);
                    }
                }
                foreach ($rawTranslations as $language => $title) {
                    $language = trim((string) $language);
                    if ($language !== '' && isset($allowedLanguages[$language]) && trim((string) $title) === '') {
                        $db->setQuery(
                            $db->createQuery()
                                ->delete($db->quoteName('#__dc_exercise_materials_lang'))
                                ->where('material_id = :material_id')
                                ->where('language = :language')
                                ->bind(':material_id', $materialId, ParameterType::INTEGER)
                                ->bind(':language', $language, ParameterType::STRING)
                        )->execute();
                    }
                }
            }
            $this->refreshExerciseMaterialText($exerciseIds);
            $db->transactionCommit();
        } catch (\Throwable $exception) {
            $db->transactionRollback();
            $images->deleteIfUnreferenced($db, $uploadedPath);
            throw $exception;
        }

        foreach (array_unique($oldImages) as $oldImage) {
            $images->deleteIfUnreferenced($db, $oldImage);
        }
    }

    public function deleteMaterial(int $disciplineId, array $materialIds): void
    {
        $this->getDiscipline($disciplineId);
        $ids = array_values(array_unique(array_filter(array_map('intval', $materialIds))));
        if ($ids === []) {
            throw new RuntimeException(Text::_('COM_DISCIPLINECOACH_METADATA_ITEM_NOT_FOUND'), 400);
        }

        $db = $this->getDatabase();
        $images = $this->materialImages();
        $exerciseIds = [];
        $oldImages = [];
        foreach ($ids as $materialId) {
            $query = $db->createQuery()
                ->select('COUNT(*)')
                ->from($db->quoteName('#__dc_exercise_materials', 'm'))
                ->where('m.id = :material_id')
                ->where('m.discipline_id = :discipline_id')
                ->bind(':material_id', $materialId, ParameterType::INTEGER)
                ->bind(':discipline_id', $disciplineId, ParameterType::INTEGER);
            if ((int) $db->setQuery($query)->loadResult() === 0) {
                throw new RuntimeException(Text::_('COM_DISCIPLINECOACH_METADATA_ITEM_NOT_FOUND'), 404);
            }
            $oldImages[] = $images->getStoredPath($db, $materialId);
            $exerciseIds = array_merge(
                $exerciseIds,
                array_map('intval', $db->setQuery(
                    $db->createQuery()
                        ->select('exercise_id')
                        ->from($db->quoteName('#__dc_exercise_material_map'))
                        ->where('material_id = :material_id')
                        ->bind(':material_id', $materialId, ParameterType::INTEGER)
                )->loadColumn() ?: [])
            );
        }

        $db->transactionStart();
        try {
            foreach ($ids as $materialId) {
                $db->setQuery(
                    $db->createQuery()
                        ->delete($db->quoteName('#__dc_exercise_materials'))
                        ->where('id = :material_id')
                        ->where('discipline_id = :discipline_id')
                        ->bind(':material_id', $materialId, ParameterType::INTEGER)
                        ->bind(':discipline_id', $disciplineId, ParameterType::INTEGER)
                )->execute();
            }
            $this->refreshExerciseMaterialText($exerciseIds);
            $db->transactionCommit();
        } catch (\Throwable $exception) {
            $db->transactionRollback();
            throw $exception;
        }

        foreach (array_unique($oldImages) as $oldImage) {
            $images->deleteIfUnreferenced($db, $oldImage);
        }
    }

    private function refreshExerciseMaterialText(array $exerciseIds): void
    {
        $exerciseIds = array_values(array_unique(array_filter(array_map('intval', $exerciseIds))));
        if ($exerciseIds === []) {
            return;
        }

        $db = $this->getDatabase();
        foreach ($exerciseIds as $exerciseId) {
            $languages = $db->setQuery(
                $db->createQuery()
                    ->select(['id', 'language'])
                    ->from($db->quoteName('#__dc_exercises_lang'))
                    ->where('exercise_id = :exercise_id')
                    ->bind(':exercise_id', $exerciseId, ParameterType::INTEGER)
            )->loadObjectList() ?: [];

            foreach ($languages as $exerciseLanguage) {
                $language = (string) $exerciseLanguage->language;
                $titles = $db->setQuery(
                    $db->createQuery()
                        ->select('ml.title')
                        ->from($db->quoteName('#__dc_exercise_material_map', 'material_map'))
                        ->innerJoin(
                            $db->quoteName('#__dc_exercise_materials', 'm')
                            . ' ON m.id = material_map.material_id'
                        )
                        ->innerJoin($db->quoteName('#__dc_exercise_materials_lang', 'ml') . ' ON ml.material_id = m.id')
                        ->where('material_map.exercise_id = :exercise_id')
                        ->where('ml.language = :language')
                        ->order('material_map.ordering ASC, m.id ASC')
                        ->bind(':exercise_id', $exerciseId, ParameterType::INTEGER)
                        ->bind(':language', $language, ParameterType::STRING)
                )->loadColumn() ?: [];
                $row = (object) [
                    'id' => (int) $exerciseLanguage->id,
                    'materials' => implode("\n", array_map('strval', $titles)),
                ];
                $db->updateObject('#__dc_exercises_lang', $row, 'id');
            }
        }
    }

    private function cleanTranslations(array $rawTranslations, int $maxLength): array
    {
        $allowedLanguages = $this->getLanguages();
        $translations = [];
        foreach ($rawTranslations as $language => $title) {
            $language = trim((string) $language);
            $title = trim(preg_replace('/\s+/u', ' ', strip_tags((string) $title)) ?? '');
            if ($language !== '' && isset($allowedLanguages[$language]) && $title !== '') {
                $translations[$language] = mb_substr($title, 0, $maxLength);
            }
        }

        return $translations;
    }

    private function materialImages(): MaterialImageService
    {
        return new MaterialImageService();
    }
}
