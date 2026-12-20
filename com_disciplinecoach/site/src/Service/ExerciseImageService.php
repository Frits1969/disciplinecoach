<?php

/**
 * ========================================================================
 * DisciplineCoach
 * Joomla 6 Component
 * ========================================================================
 *
 * File        : ExerciseImageService.php
 * Path        : site/src/Service/ExerciseImageService.php
 * Purpose     : Validates, stores, reads and safely deletes exercise images.
 *
 * Author      : Frits van Leeuwen
 * Created     : 2026-12-18
 * Modified    : 2026-12-19
 * Version     : 0.2.2
 *
 * Copyright   : Copyright (C) 2026 Frits van Leeuwen
 * License     : GNU General Public License version 2 or later
 *
 * ========================================================================
 */

namespace Fvl\Component\DisciplineCoach\Site\Service;

defined('_JEXEC') or die;

use Joomla\CMS\Language\Text;
use Joomla\Database\DatabaseInterface;
use Joomla\Database\ParameterType;
use Joomla\Filesystem\File;
use Joomla\Filesystem\Folder;
use RuntimeException;

/**
 * Handles exercise image upload, validation, lookup and guarded deletion.
 */
class ExerciseImageService
{
    /** @var int Maximum allowed upload size in bytes (5 MB). */
    private const MAX_BYTES = 5 * 1024 * 1024;

    /** @var string Managed relative directory prefix. */
    private const BASE_PREFIX = 'images/disciplinecoach/exercises/';

    /** @var array<string, string> Allowed MIME types mapped to normalized extensions. */
    private const MIME_TO_EXT = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp',
        'image/gif'  => 'gif',
    ];

    /**
     * Validates and stores an uploaded image under images/disciplinecoach/exercises/<id>/.
     *
     * @param array<string, mixed> $fileData     Uploaded file entry from Input::files.
     * @param int                  $disciplineId Discipline ID.
     *
     * @return string Relative image path, or empty string when no file was uploaded.
     */
    public function upload(array $fileData, int $disciplineId): string
    {
        $error   = (int) ($fileData['error'] ?? UPLOAD_ERR_NO_FILE);
        $tmpName = (string) ($fileData['tmp_name'] ?? '');
        $size    = (int) ($fileData['size'] ?? 0);

        if ($error === UPLOAD_ERR_NO_FILE || $tmpName === '') {
            return '';
        }

        if ($error !== UPLOAD_ERR_OK) {
            throw new RuntimeException(Text::_('COM_DISCIPLINECOACH_EXERCISE_IMAGE_UPLOAD_FAILED'));
        }

        if ($size <= 0 || $size > self::MAX_BYTES) {
            throw new RuntimeException(Text::_('COM_DISCIPLINECOACH_EXERCISE_IMAGE_TOO_LARGE'));
        }

        $mimeType = (string) (@getimagesize($tmpName)['mime'] ?? '');

        if (!isset(self::MIME_TO_EXT[$mimeType])) {
            throw new RuntimeException(Text::_('COM_DISCIPLINECOACH_EXERCISE_IMAGE_INVALID_TYPE'));
        }

        $relativeDir = self::BASE_PREFIX . max(0, $disciplineId);
        $absoluteDir = JPATH_ROOT . '/' . $relativeDir;

        if (!is_dir($absoluteDir) && !Folder::create($absoluteDir)) {
            throw new RuntimeException(Text::_('COM_DISCIPLINECOACH_EXERCISE_IMAGE_UPLOAD_FAILED'));
        }

        $relativePath = $relativeDir . '/' . bin2hex(random_bytes(8)) . '.' . self::MIME_TO_EXT[$mimeType];

        if (!File::upload($tmpName, JPATH_ROOT . '/' . $relativePath)) {
            throw new RuntimeException(Text::_('COM_DISCIPLINECOACH_EXERCISE_IMAGE_UPLOAD_FAILED'));
        }

        return $relativePath;
    }

    /**
     * Deletes an exercise image only if it stays strictly inside the managed directory.
     */
    public function deleteIfManaged(string $relativePath): void
    {
        $normalized = ltrim(str_replace('\\', '/', trim($relativePath)), '/');

        if ($normalized === '' || !str_starts_with($normalized, self::BASE_PREFIX) || str_contains($normalized, '..')) {
            return;
        }

        $fullPath = JPATH_ROOT . '/' . $normalized;

        if (is_file($fullPath)) {
            File::delete($fullPath);
        }
    }

    /**
     * Reads the currently stored relative image path from #__dc_exercises.
     */
    public function getStoredPath(DatabaseInterface $db, int $exerciseId): string
    {
        if ($exerciseId <= 0) {
            return '';
        }

        return trim((string) $db->setQuery(
            $db->createQuery()
                ->select('image')
                ->from($db->quoteName('#__dc_exercises'))
                ->where('id = :id')
                ->bind(':id', $exerciseId, ParameterType::INTEGER)
        )->loadResult());
    }
}