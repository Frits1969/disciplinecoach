<?php
/**
 * ========================================================================
 * DisciplineCoach
 * Joomla 6 Component
 * ========================================================================
 *
 * File        : default.php
 * Path        : site/tmpl/exercise/default.php
 * Purpose     : Displays an exercise in detail view, with an edit action
 *               for the exercise owner and read-only view for others,
 *               rendering custom multilingual tags and materials in the
 *               exercise's active language.
 *
 * Author      : Frits van Leeuwen
 * Created     : 2026-12-10
 * Modified    : 2026-12-12
 * Version     : 0.2.0
 *
 * Copyright   : Copyright (C) 2026 Frits van Leeuwen
 * License     : GNU General Public License version 2 or later
 *
 * ========================================================================
 */

defined('_JEXEC') or die;

use Joomla\CMS\Factory;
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

$isOwner = (bool) ($this->isOwner ?? false);

$effectiveLanguage = trim(
    (string) (
        $this->item->language
        ?? $application->getLanguage()->getTag()
    )
);

if ($effectiveLanguage === '') {
    $effectiveLanguage = 'nl-NL';
}

$fallbackLanguage = 'nl-NL';

$exerciseTitle = trim(
    (string) ($this->item->title ?? '')
);

$goal = trim(
    (string) ($this->item->goal ?? '')
);

$materialsText = trim(
    (string) ($this->item->materials ?? '')
);

$execution = trim(
    (string) ($this->item->execution ?? '')
);

$attentionPoints = trim(
    (string) ($this->item->attention_points ?? '')
);

/**
 * Picks the best single-language string from a [language => title] map.
 *
 * @param array<string, string> $translations Language map.
 * @param string                $preferred    Preferred language tag.
 * @param string                $fallback     Fallback language tag.
 *
 * @return string
 */
$resolveSingleLanguageTitle = static function (
    array $translations,
    string $preferred,
    string $fallback
): string {
    $preferredVal = trim((string) ($translations[$preferred] ?? ''));

    if ($preferredVal !== '') {
        return $preferredVal;
    }

    $fallbackVal = trim((string) ($translations[$fallback] ?? ''));

    if ($fallbackVal !== '') {
        return $fallbackVal;
    }

    foreach ($translations as $candidate) {
        $clean = trim((string) $candidate);

        if ($clean !== '') {
            return $clean;
        }
    }

    return '';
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
 * Resolve materials for the effective language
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

        $matDefaultLang = trim((string) ($matItem['default_language'] ?? $fallbackLanguage));
        $resolvedTitle  = $resolveSingleLanguageTitle(
            $matTrans,
            $effectiveLanguage,
            $matDefaultLang !== '' ? $matDefaultLang : $fallbackLanguage
        );

        if ($resolvedTitle !== '') {
            $materialList[] = $resolvedTitle;
        }
    }
} elseif ($exerciseId > 0) {
    $database = Factory::getContainer()->get(DatabaseInterface::class);
    $matQuery = $database->createQuery()
        ->select(
            [
                $database->quoteName('m.id'),
                $database->quoteName('m.default_language'),
                $database->quoteName('ml.language'),
                $database->quoteName('ml.title'),
            ]
        )
        ->from($database->quoteName('#__dc_exercise_materials', 'm'))
        ->innerJoin(
            $database->quoteName('#__dc_exercise_materials_lang', 'ml')
            . ' ON ' . $database->quoteName('ml.material_id') . ' = ' . $database->quoteName('m.id')
        )
        ->where($database->quoteName('m.exercise_id') . ' = :exercise_id')
        ->order($database->quoteName('m.ordering') . ' ASC, ' . $database->quoteName('m.id') . ' ASC')
        ->bind(':exercise_id', $exerciseId, ParameterType::INTEGER);

    $database->setQuery($matQuery);
    $matRows = $database->loadObjectList() ?: [];

    $groupedMaterials = [];

    foreach ($matRows as $mRow) {
        $mId   = (int) ($mRow->id ?? 0);
        $mLang = trim((string) ($mRow->language ?? ''));
        $mTit  = trim((string) ($mRow->title ?? ''));

        if ($mId <= 0 || $mLang === '' || $mTit === '') {
            continue;
        }

        if (!isset($groupedMaterials[$mId])) {
            $groupedMaterials[$mId] = [
                'default_language' => trim((string) ($mRow->default_language ?? $fallbackLanguage)),
                'translations'     => [],
            ];
        }

        $groupedMaterials[$mId]['translations'][$mLang] = $mTit;
    }

    foreach ($groupedMaterials as $matGroup) {
        $resolvedTitle = $resolveSingleLanguageTitle(
            $matGroup['translations'],
            $effectiveLanguage,
            $matGroup['default_language'] !== '' ? $matGroup['default_language'] : $fallbackLanguage
        );

        if ($resolvedTitle !== '') {
            $materialList[] = $resolvedTitle;
        }
    }
}

/*
 * Resolve custom tags for the effective language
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

            $resolvedTag = $resolveSingleLanguageTitle(
                $tMap,
                $effectiveLanguage,
                $fallbackLanguage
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
                    $database->quoteName('t.default_language'),
                    $database->quoteName('tl.language'),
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
            ->where($database->quoteName('t.published') . ' = 1')
            ->order($database->quoteName('t.id') . ' ASC')
            ->bind(':exercise_id', $exerciseId, ParameterType::INTEGER);

        $database->setQuery($tagQuery);
        $tagRows = $database->loadObjectList() ?: [];

        $groupedTags = [];

        foreach ($tagRows as $tRow) {
            $tId   = (int) ($tRow->id ?? 0);
            $tLang = trim((string) ($tRow->language ?? ''));
            $tTit  = trim((string) ($tRow->title ?? ''));

            if ($tId <= 0 || $tLang === '' || $tTit === '') {
                continue;
            }

            if (!isset($groupedTags[$tId])) {
                $groupedTags[$tId] = [
                    'default_language' => trim((string) ($tRow->default_language ?? $fallbackLanguage)),
                    'translations'     => [],
                ];
            }

            $groupedTags[$tId]['translations'][$tLang] = $tTit;
        }

        foreach ($groupedTags as $tagGroup) {
            $resolvedTag = $resolveSingleLanguageTitle(
                $tagGroup['translations'],
                $effectiveLanguage,
                $tagGroup['default_language'] !== '' ? $tagGroup['default_language'] : $fallbackLanguage
            );

            if ($resolvedTag !== '') {
                $tags[] = $resolvedTag;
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

if ($editUrl === '' && $isOwner && $exerciseId > 0) {
    $editUrl = Route::_(
        'index.php?option=com_disciplinecoach'
        . '&view=exercise'
        . '&layout=edit'
        . '&id=' . $exerciseId
        . '&discipline_id=' . $disciplineId,
        false
    );
}

$pageTitle = $exerciseTitle !== ''
    ? $exerciseTitle
    : Text::_('COM_DISCIPLINECOACH_EXERCISE_VIEW_TITLE');
?>

<div class="dc-exercise-view-page<?php echo $isOwner ? ' dc-exercise-owner' : ' dc-exercise-readonly'; ?>">
    <header class="dc-exercise-form-header">
        <div class="dc-exercise-form-heading">
            <div class="dc-exercise-form-heading-text">
                <h1 class="dc-exercise-form-title">
                    <?php echo htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8'); ?>
                </h1>

                <?php if (!$isOwner) : ?>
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
                    <?php foreach ($materialList as $materialLabel) : ?>
                    <li><?php echo htmlspecialchars($materialLabel, ENT_QUOTES, 'UTF-8'); ?></li>
                    <?php endforeach; ?>
                </ul>
                <?php else : ?>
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
                <?php foreach ($tags as $tagTitle) : ?>
                <span class="dc-tag-pill">
                    <?php echo htmlspecialchars($tagTitle, ENT_QUOTES, 'UTF-8'); ?>
                </span>
                <?php endforeach; ?>
            </div>
        </section>
        <?php endif; ?>
    </div>

    <div class="dc-exercise-form-actions">
        <?php if ($isOwner && $editUrl !== '') : ?>
        <a class="btn btn-primary" href="<?php echo htmlspecialchars($editUrl, ENT_QUOTES, 'UTF-8'); ?>">
            <?php echo Text::_('COM_DISCIPLINECOACH_EDIT_EXERCISE'); ?>
        </a>
        <?php endif; ?>

        <a class="btn btn-secondary" href="<?php echo htmlspecialchars($backUrl, ENT_QUOTES, 'UTF-8'); ?>">
            <?php echo Text::_('COM_DISCIPLINECOACH_BACK_TO_EXERCISES'); ?>
        </a>
    </div>
</div>
