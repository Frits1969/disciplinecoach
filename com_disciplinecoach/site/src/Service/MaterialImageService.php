<?php

/**
 * ========================================================================
 * DisciplineCoach
 * Joomla 6 Component
 * ========================================================================
 *
 * File        : MaterialImageService.php
 * Path        : site/src/Service/MaterialImageService.php
 * Purpose     : Validates, stores and safely removes small material images.
 *
 * Author      : Frits van Leeuwen
 * Created     : 2026-12-26
 * Version     : 0.2.3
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
 * Manages small uploaded images shared by a discipline's material catalog.
 */
class MaterialImageService
{
    private const MAX_BYTES = 512 * 1024;
    private const MAX_DIMENSION = 400;
    private const BASE_PREFIX = 'images/disciplinecoach/materials/';

    private const MIME_TO_EXT = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp',
    ];

    /**
     * Validates and stores an uploaded material image.
     *
     * @param array<string, mixed> $fileData
     */
    public function upload(array $fileData, int $disciplineId): string
    {
        $error = (int) ($fileData['error'] ?? UPLOAD_ERR_NO_FILE);
        $tmpName = (string) ($fileData['tmp_name'] ?? '');

        if ($error === UPLOAD_ERR_NO_FILE) {
            return '';
        }

        if ($error === UPLOAD_ERR_INI_SIZE || $error === UPLOAD_ERR_FORM_SIZE) {
            throw new RuntimeException(Text::_('COM_DISCIPLINECOACH_MATERIAL_IMAGE_TOO_LARGE'));
        }

        if ($error !== UPLOAD_ERR_OK) {
            throw new RuntimeException(Text::_('COM_DISCIPLINECOACH_MATERIAL_IMAGE_UPLOAD_FAILED'));
        }

        if ($tmpName === '') {
            throw new RuntimeException(Text::_('COM_DISCIPLINECOACH_MATERIAL_IMAGE_UPLOAD_FAILED'));
        }

        $size = (int) ($fileData['size'] ?? 0);
        if ($size <= 0 || $size > self::MAX_BYTES) {
            throw new RuntimeException(Text::_('COM_DISCIPLINECOACH_MATERIAL_IMAGE_TOO_LARGE'));
        }

        $imageInfo = @getimagesize($tmpName);
        $mimeType = (string) ($imageInfo['mime'] ?? '');
        if (!isset(self::MIME_TO_EXT[$mimeType])) {
            throw new RuntimeException(Text::_('COM_DISCIPLINECOACH_MATERIAL_IMAGE_INVALID_TYPE'));
        }

        if (
            (int) ($imageInfo[0] ?? 0) > self::MAX_DIMENSION
            || (int) ($imageInfo[1] ?? 0) > self::MAX_DIMENSION
        ) {
            throw new RuntimeException(Text::_('COM_DISCIPLINECOACH_MATERIAL_IMAGE_DIMENSIONS_TOO_LARGE'));
        }

        $relativeDir = self::BASE_PREFIX . max(0, $disciplineId);
        $absoluteDir = JPATH_ROOT . '/' . $relativeDir;
        if (!is_dir($absoluteDir) && !Folder::create($absoluteDir)) {
            throw new RuntimeException(Text::_('COM_DISCIPLINECOACH_MATERIAL_IMAGE_UPLOAD_FAILED'));
        }

        $indexFile = $absoluteDir . '/index.html';
        if (!is_file($indexFile) && !File::write($indexFile, '<!DOCTYPE html><html><body></body></html>')) {
            throw new RuntimeException(Text::_('COM_DISCIPLINECOACH_MATERIAL_IMAGE_UPLOAD_FAILED'));
        }

        $relativePath = $relativeDir . '/' . bin2hex(random_bytes(8)) . '.' . self::MIME_TO_EXT[$mimeType];
        if (!File::upload($tmpName, JPATH_ROOT . '/' . $relativePath)) {
            throw new RuntimeException(Text::_('COM_DISCIPLINECOACH_MATERIAL_IMAGE_UPLOAD_FAILED'));
        }

        return $relativePath;
    }

    public function getStoredPath(DatabaseInterface $db, int $materialId): string
    {
        if ($materialId <= 0) {
            return '';
        }

        return trim((string) $db->setQuery(
            $db->createQuery()
                ->select('image')
                ->from($db->quoteName('#__dc_exercise_materials'))
                ->where('id = :id')
                ->bind(':id', $materialId, ParameterType::INTEGER)
        )->loadResult());
    }

    public function deleteIfUnreferenced(DatabaseInterface $db, string $relativePath): void
    {
        $path = $this->normalizeManagedPath($relativePath);
        if ($path === '') {
            return;
        }

        $references = (int) $db->setQuery(
            $db->createQuery()
                ->select('COUNT(*)')
                ->from($db->quoteName('#__dc_exercise_materials'))
                ->where('image = :image')
                ->bind(':image', $path, ParameterType::STRING)
        )->loadResult();

        if ($references === 0) {
            File::delete(JPATH_ROOT . '/' . $path);
        }
    }

    private function normalizeManagedPath(string $relativePath): string
    {
        $path = ltrim(str_replace('\\', '/', trim($relativePath)), '/');

        if ($path === '' || !str_starts_with($path, self::BASE_PREFIX) || str_contains($path, '..')) {
            return '';
        }

        return $path;
    }
}
