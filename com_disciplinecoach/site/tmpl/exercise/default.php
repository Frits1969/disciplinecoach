<?php

/**
 * ========================================================================
 * DisciplineCoach
 * Joomla 6 Component
 * ========================================================================
 *
 * File        : default.php
 * Path        : site/tmpl/exercise/default.php
 * Purpose     : Displays an exercise in detail view, with edit and delete
 *               actions for the exercise owner or discipline moderator and
 *               read-only view for others, rendering custom multilingual tags
 *               and materials strictly in the exercise's active language.
 *
 * Author      : Frits van Leeuwen
 * Created     : 2026-12-10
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
use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Router\Route;
use Joomla\CMS\Uri\Uri;
use Joomla\Database\DatabaseInterface;
use Joomla\Database\ParameterType;

$application = Factory::getApplication();
$document    = $application->getDocument();

$document->addStyleSheet(
    Uri::root(true) . '/media/com_disciplinecoach/css/exercise-form.css',
    [],
    ['rel' => 'stylesheet']
);

$disciplineId = (int) (
    $this->discipline->id
    ?? $this->item->discipline_id
    ?? 0
);

$disciplineTitle = trim(
    (string) ($this->discipline->title ?? '')
);

$exerciseId = (int) (
    $this->item->id ?? 0
);

$isOwner   = (bool) ($this->isOwner ?? false);
$canEdit   = (bool) ($this->canEdit ?? $isOwner);
$canDelete = (bool) ($this->canDelete ?? $isOwner);

$effectiveLanguage = trim(
    (string) (
        $this->item->language
        ?? $application->getLanguage()->getTag()
    )
);

if ($effectiveLanguage === '') {
    $effectiveLanguage = 'nl-NL';
}

$activeLangTranslations = (
    is_array($this->item->translations ?? null)
    && isset($this->item->translations[$effectiveLanguage])
    && is_array($this->item->translations[$effectiveLanguage])
) ? $this->item->translations[$effectiveLanguage] : [];

$exerciseTitle = trim(
    (string) ($activeLangTranslations['title'] ?? $this->item->title ?? '')
);

$goal = trim(
    (string) ($activeLangTranslations['goal'] ?? $this->item->goal ?? '')
);

$materialsText = trim(
    (string) ($activeLangTranslations['materials'] ?? $this->item->materials ?? '')
);

$execution = trim(
    (string) ($activeLangTranslations['execution'] ?? $this->item->execution ?? '')
);

$attentionPoints = trim(
    (string) ($activeLangTranslations['attention_points'] ?? $this->item->attention_points ?? '')
);

/**
 * Returns the title strictly for the requested language tag, or an empty
 * string if no translation exists in that language.
 *
 * @param array<string, string> $translations Language map.
 * @param string                $language     Target language tag.
 *
 * @return string
 */
$getStrictLanguageTitle = static function (
    array $translations,
    string $language
): string {
    if ($language === '' || !isset($translations[$language])) {
        return '';
    }

    return trim((string) $translations[$language]);
};

/**
 * Builds a usable image URL from a Joomla Media Manager value.
 *
 * @param string $storedImage Stored database value.
 *
 * @return string
 */
$getImageUrl = static function (string $storedImage): string {
    $imagePath = trim($storedImage);

    if ($imagePath === '') {
        return '';
    }

    $imagePath = explode('#', $imagePath, 2)[0];
    $imagePath = str_replace('\\', '/', $imagePath);
    $imagePath = ltrim($imagePath, '/');

    if ($imagePath === '') {
        return '';
    }

    if (str_starts_with($imagePath, 'images/')) {
        return Uri::root(true) . '/' . $imagePath;
    }

    return Uri::root(true) . '/images/' . $imagePath;
};

$disciplineImageUrl = $getImageUrl(
    (string) ($this->discipline->image ?? '')
);

$exerciseImageUrl = $getImageUrl(
    (string) ($this->item->image ?? '')
);

/*
 * Resolve materials strictly for the effective language
 */
$materialList = [];
$materialItems = is_array($this->item->material_items ?? null)
    ? $this->item->material_items
    : [];

if ($materialItems !== []) {
    foreach ($materialItems as $matItem) {
        if (!is_array($matItem)) {
            continue;
        }

        $matTrans = is_array($matItem['translations'] ?? null)
            ? $matItem['translations']
            : [];

        $resolvedTitle = $getStrictLanguageTitle(
            $matTrans,
            $effectiveLanguage
        );

        if ($resolvedTitle !== '') {
            $materialList[] = [
                'title'    => $resolvedTitle,
                'image'    => trim((string) ($matItem['image'] ?? '')),
                'quantity' => $matItem['quantity'] ?? null,
            ];
        }
    }
} elseif ($exerciseId > 0) {
    $database = Factory::getContainer()->get(DatabaseInterface::class);
    $matQuery = $database->createQuery()
        ->select(
            [
                $database->quoteName('m.id'),
                $database->quoteName('ml.title'),
                $database->quoteName('m.image'),
                $database->quoteName('material_map.quantity'),
            ]
        )
        ->from($database->quoteName('#__dc_exercise_material_map', 'material_map'))
        ->innerJoin(
            $database->quoteName('#__dc_exercise_materials', 'm')
            . ' ON ' . $database->quoteName('m.id') . ' = ' . $database->quoteName('material_map.material_id')
        )
        ->innerJoin(
            $database->quoteName('#__dc_exercise_materials_lang', 'ml')
            . ' ON ' . $database->quoteName('ml.material_id') . ' = ' . $database->quoteName('m.id')
        )
        ->where($database->quoteName('material_map.exercise_id') . ' = :exercise_id')
        ->where($database->quoteName('ml.language') . ' = :language')
        ->order($database->quoteName('material_map.ordering') . ' ASC, ' . $database->quoteName('m.id') . ' ASC')
        ->bind(':exercise_id', $exerciseId, ParameterType::INTEGER)
        ->bind(':language', $effectiveLanguage, ParameterType::STRING);

    $database->setQuery($matQuery);
    $matRows = $database->loadObjectList() ?: [];

    foreach ($matRows as $mRow) {
        $mTit = trim((string) ($mRow->title ?? ''));

        if ($mTit !== '') {
            $materialList[] = [
                'title'    => $mTit,
                'image'    => trim((string) ($mRow->image ?? '')),
                'quantity' => $mRow->quantity === null ? null : (int) $mRow->quantity,
            ];
        }
    }
}

/*
 * Resolve custom tags strictly for the effective language
 */
$tags = [];

if ($exerciseId > 0) {
    $tagTranslationsMap = is_array($this->item->tag_translations ?? null)
        ? $this->item->tag_translations
        : [];

    $tagIds = array_values(
        array_filter(
            array_map('intval', (array) ($this->item->tags ?? [])),
            static fn (int $id): bool => $id > 0
        )
    );

    if ($tagIds !== [] && $tagTranslationsMap !== []) {
        foreach ($tagIds as $tId) {
            $tMap = is_array($tagTranslationsMap[$tId] ?? null)
                ? $tagTranslationsMap[$tId]
                : [];

            $resolvedTag = $getStrictLanguageTitle(
                $tMap,
                $effectiveLanguage
            );

            if ($resolvedTag !== '') {
                $tags[] = $resolvedTag;
            }
        }
    } else {
        $database = Factory::getContainer()->get(DatabaseInterface::class);
        $tagQuery = $database->createQuery()
            ->select(
                [
                    $database->quoteName('t.id'),
                    $database->quoteName('tl.title'),
                ]
            )
            ->from($database->quoteName('#__dc_tags', 't'))
            ->innerJoin(
                $database->quoteName('#__dc_exercise_tag_map', 'tm')
                . ' ON ' . $database->quoteName('tm.tag_id') . ' = ' . $database->quoteName('t.id')
            )
            ->innerJoin(
                $database->quoteName('#__dc_tags_lang', 'tl')
                . ' ON ' . $database->quoteName('tl.tag_id') . ' = ' . $database->quoteName('t.id')
            )
            ->where($database->quoteName('tm.exercise_id') . ' = :exercise_id')
            ->where($database->quoteName('tl.language') . ' = :language')
            ->where($database->quoteName('t.published') . ' = 1')
            ->order($database->quoteName('t.id') . ' ASC')
            ->bind(':exercise_id', $exerciseId, ParameterType::INTEGER)
            ->bind(':language', $effectiveLanguage, ParameterType::STRING);

        $database->setQuery($tagQuery);
        $tagRows = $database->loadObjectList() ?: [];

        foreach ($tagRows as $tRow) {
            $tTit = trim((string) ($tRow->title ?? ''));

            if ($tTit !== '') {
                $tags[] = $tTit;
            }
        }
    }
}

$backUrl = (string) ($this->exercisesUrl ?? '');

if ($backUrl === '') {
    $backUrl = Route::_(
        'index.php?option=com_disciplinecoach'
        . '&view=exercises'
        . '&discipline_id=' . $disciplineId,
        false
    );
}

$editUrl = (string) ($this->editUrl ?? '');

if ($editUrl === '' && $canEdit && $exerciseId > 0) {
    $editUrl = Route::_(
        'index.php?option=com_disciplinecoach'
        . '&view=exercise'
        . '&layout=edit'
        . '&id=' . $exerciseId
        . '&discipline_id=' . $disciplineId,
        false
    );
}

$deleteUrl = (string) ($this->deleteUrl ?? '');

if ($deleteUrl === '' && $canDelete && $exerciseId > 0) {
    $deleteUrl = Route::_(
        'index.php?option=com_disciplinecoach'
        . '&task=exercise.delete'
        . '&id=' . $exerciseId
        . '&discipline_id=' . $disciplineId,
        false
    );
}

$confirmDeleteText = htmlspecialchars(
    Text::_('COM_DISCIPLINECOACH_EXERCISE_DELETE_CONFIRM'),
    ENT_QUOTES,
    'UTF-8'
);

$pageTitle = $exerciseTitle !== ''
    ? $exerciseTitle
    : Text::_('COM_DISCIPLINECOACH_EXERCISE_VIEW_TITLE');
?>

<div
    class="dc-exercise-view-page<?php echo $canEdit ? ' dc-exercise-editable' : ' dc-exercise-readonly'; ?><?php echo $isOwner ? ' dc-exercise-owner' : ''; ?>">
    <header class="dc-exercise-form-header">
        <div class="dc-exercise-form-heading">
            <div class="dc-exercise-form-heading-text">
                <h1 class="dc-exercise-form-title">
                    <?php echo htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8'); ?>
                </h1>

                <?php if (!$canEdit) : ?>
                <p class="dc-exercise-form-introduction">
                    <?php echo Text::_('COM_DISCIPLINECOACH_EXERCISE_READONLY_INTRODUCTION'); ?>
                </p>
                <?php endif; ?>

                <?php if ($disciplineTitle !== '') : ?>
                <p class="dc-exercise-discipline-meta">
                    <strong><?php echo Text::_('COM_DISCIPLINECOACH_DISCIPLINE'); ?>:</strong>
                    <?php echo htmlspecialchars($disciplineTitle, ENT_QUOTES, 'UTF-8'); ?>
                </p>
                <?php endif; ?>
            </div>

            <?php if ($disciplineImageUrl !== '') : ?>
            <div class="dc-exercise-form-discipline-image-wrapper">
                <img class="dc-exercise-form-discipline-image img-thumbnail"
                    src="<?php echo htmlspecialchars($disciplineImageUrl, ENT_QUOTES, 'UTF-8'); ?>"
                    alt="<?php echo htmlspecialchars($disciplineTitle, ENT_QUOTES, 'UTF-8'); ?>" width="120"
                    height="120">
            </div>
            <?php endif; ?>
        </div>
    </header>

    <div class="dc-exercise-readonly-body">
        <?php if ($exerciseImageUrl !== '') : ?>
        <section class="dc-exercise-readonly-section dc-exercise-readonly-image">
            <h2><?php echo Text::_('COM_DISCIPLINECOACH_EXERCISE_IMAGE_LABEL'); ?></h2>
            <img class="img-fluid img-thumbnail"
                src="<?php echo htmlspecialchars($exerciseImageUrl, ENT_QUOTES, 'UTF-8'); ?>"
                alt="<?php echo htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8'); ?>">
        </section>
        <?php endif; ?>

        <?php if ($goal !== '') : ?>
        <section class="dc-exercise-readonly-section">
            <h2><?php echo Text::_('COM_DISCIPLINECOACH_EXERCISE_GOAL_LABEL'); ?></h2>
            <div class="dc-exercise-readonly-content">
                <?php echo nl2br(htmlspecialchars($goal, ENT_QUOTES, 'UTF-8')); ?>
            </div>
        </section>
        <?php endif; ?>

        <?php if (!empty($materialList) || $materialsText !== '') : ?>
        <section class="dc-exercise-readonly-section">
            <h2><?php echo Text::_('COM_DISCIPLINECOACH_EXERCISE_MATERIALS_LABEL'); ?></h2>
            <div class="dc-exercise-readonly-content">
                <?php if (!empty($materialList)) : ?>
                <ul class="dc-exercise-materials-list">
                    <?php foreach ($materialList as $material) : ?>
                    <li>
                        <?php $materialImageUrl = $getImageUrl((string) ($material['image'] ?? '')); ?>
                        <?php $materialQuantity = (int) ($material['quantity'] ?? 0); ?>
                        <?php if ($materialImageUrl !== '') : ?>
                        <img src="<?php echo htmlspecialchars($materialImageUrl, ENT_QUOTES, 'UTF-8'); ?>"
                            alt="" class="dc-exercise-material-image" loading="lazy">
                        <?php endif; ?>
                        <?php if ($materialQuantity > 0) : ?>
                        <span><?php echo $materialQuantity; ?> ×</span>
                        <?php endif; ?>
                        <?php echo htmlspecialchars((string) ($material['title'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>
                    </li>
                    <?php endforeach; ?>
                </ul>
                <?php elseif ($materialsText !== '') : ?>
                <?php echo nl2br(htmlspecialchars($materialsText, ENT_QUOTES, 'UTF-8')); ?>
                <?php endif; ?>
            </div>
        </section>
        <?php endif; ?>

        <?php if ($execution !== '') : ?>
        <section class="dc-exercise-readonly-section">
            <h2><?php echo Text::_('COM_DISCIPLINECOACH_EXERCISE_EXECUTION_LABEL'); ?></h2>
            <div class="dc-exercise-readonly-content">
                <?php echo $execution; ?>
            </div>
        </section>
        <?php endif; ?>

        <?php if ($attentionPoints !== '') : ?>
        <section class="dc-exercise-readonly-section">
            <h2><?php echo Text::_('COM_DISCIPLINECOACH_EXERCISE_ATTENTION_POINTS_LABEL'); ?></h2>
            <div class="dc-exercise-readonly-content">
                <?php echo nl2br(htmlspecialchars($attentionPoints, ENT_QUOTES, 'UTF-8')); ?>
            </div>
        </section>
        <?php endif; ?>

        <?php if (!empty($tags)) : ?>
        <section class="dc-exercise-readonly-section">
            <h2><?php echo Text::_('COM_DISCIPLINECOACH_EXERCISE_TAGS_LABEL'); ?></h2>
            <div class="dc-exercise-readonly-tags">
                <?php echo htmlspecialchars(implode(', ', $tags), ENT_QUOTES, 'UTF-8'); ?>
            </div>
        </section>
        <?php endif; ?>
    </div>

    <div class="dc-exercise-form-actions">
        <?php if ($canEdit && $editUrl !== '') : ?>
        <a class="btn btn-primary" href="<?php echo htmlspecialchars($editUrl, ENT_QUOTES, 'UTF-8'); ?>">
            <?php echo Text::_('COM_DISCIPLINECOACH_EDIT_EXERCISE'); ?>
        </a>
        <?php endif; ?>

        <?php if ($canDelete && $deleteUrl !== '' && $exerciseId > 0) : ?>
        <form action="<?php echo htmlspecialchars($deleteUrl, ENT_QUOTES, 'UTF-8'); ?>" method="post"
            class="d-inline dc-exercise-delete-form" onsubmit="return confirm('<?php echo $confirmDeleteText; ?>');">
            <input type="hidden" name="jform[id]" value="<?php echo $exerciseId; ?>">
            <input type="hidden" name="jform[discipline_id]" value="<?php echo $disciplineId; ?>">
            <button type="submit" class="btn btn-danger" name="task" value="exercise.delete">
                <?php echo Text::_('COM_DISCIPLINECOACH_DELETE_EXERCISE'); ?>
            </button>
            <?php echo HTMLHelper::_('form.token'); ?>
        </form>
        <?php endif; ?>

        <a class="btn btn-secondary" href="<?php echo htmlspecialchars($backUrl, ENT_QUOTES, 'UTF-8'); ?>">
            <?php echo Text::_('COM_DISCIPLINECOACH_BACK_TO_EXERCISES'); ?>
        </a>
    </div>
</div>
