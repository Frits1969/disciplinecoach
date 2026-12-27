<?php
/**
 * ========================================================================
 * DisciplineCoach
 * Joomla 6 Component
 * ========================================================================
 *
 * File        : default.php
 * Path        : site/tmpl/exercises/default.php
 * Purpose     : Displays the frontend exercises overview for the
 *               discipline selected by the current trainer.
 *
 * Author      : Frits van Leeuwen
 * Created     : 2026-12-04
 * Modified    : 2026-12-11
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

$app      = Factory::getApplication();
$document = $app->getDocument();
$user     = $app->getIdentity();
$userId   = (int) ($user->id ?? 0);

$document->addStyleSheet(
    Uri::root(true) . '/media/com_disciplinecoach/css/exercises.css',
    [],
    ['rel' => 'stylesheet']
);

$document->addScript(
    Uri::root(true) . '/media/com_disciplinecoach/js/exercises.js',
    [],
    ['defer' => true]
);

$disciplineId    = (int) ($this->discipline->id ?? 0);
$disciplineTitle = trim((string) ($this->discipline->title ?? ''));

/**
 * Builds a usable image URL from a Joomla Media Manager value.
 *
 * Supported stored values include:
 * - disciplines/badminton.jpg
 * - images/disciplines/badminton.jpg
 * - images/disciplines/badminton.jpg#joomlaImage://...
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

$disciplineImageUrl = $getImageUrl((string) ($this->discipline->image ?? ''));

$newExerciseUrl = Route::_(
    'index.php?option=com_disciplinecoach'
    . '&view=exercise'
    . '&layout=edit'
    . '&discipline_id=' . $disciplineId,
    false
);

$disciplineTags = is_array($this->disciplineTags ?? null) ? $this->disciplineTags : [];
$tagsJson       = htmlspecialchars(
    (string) json_encode(
        $disciplineTags,
        JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT
    ),
    ENT_QUOTES,
    'UTF-8'
);

if ($tagsJson === '') {
    $tagsJson = '[]';
}

$publishedLabel = Text::_('COM_DISCIPLINECOACH_PUBLISHED');
$draftLabel     = Text::_('COM_DISCIPLINECOACH_DRAFT');

$rowsData = [];

foreach (($this->items ?? []) as $item) {
    $exerciseId     = (int) ($item->id ?? 0);
    $exerciseTitle  = trim((string) ($item->title ?? ''));
    $exerciseStatus = (int) ($item->published ?? 0);
    $createdBy      = (int) ($item->created_by ?? 0);
    $isOwner        = ($userId > 0 && $createdBy === $userId);
    $itemTagIds     = array_values(array_unique(array_map('intval', (array) ($item->tagIds ?? []))));
    $statusText     = ($exerciseStatus === 1) ? $publishedLabel : $draftLabel;
    $openInEdit     = ($isOwner && $exerciseStatus !== 1);

    $openUrl = Route::_(
        'index.php?option=com_disciplinecoach'
        . '&view=exercise'
        . ($openInEdit ? '&layout=edit' : '')
        . '&id=' . $exerciseId
        . '&discipline_id=' . $disciplineId,
        false
    );

    $rowsData[] = [
        'id'         => $exerciseId,
        'title'      => $exerciseTitle,
        'search'     => mb_strtolower(
            trim(
                $exerciseTitle . ' '
                . (string) ($item->summary ?? '') . ' '
                . (string) ($item->goal ?? '') . ' '
                . (string) ($item->materials ?? '')
            ),
            'UTF-8'
        ),
        'status'     => $exerciseStatus,
        'statusText' => $statusText,
        'isOwner'    => $isOwner,
        'tagIds'     => $itemTagIds,
        'url'        => $openUrl,
    ];
}

$rowsJson = htmlspecialchars(
    (string) json_encode(
        $rowsData,
        JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT
    ),
    ENT_QUOTES,
    'UTF-8'
);

if ($rowsJson === '') {
    $rowsJson = '[]';
}

$i18nData = [
    'removeFilterAria' => Text::_('COM_DISCIPLINECOACH_EXERCISES_REMOVE_TAG_FILTER_ARIA'),
];

$i18nJson = htmlspecialchars(
    (string) json_encode(
        $i18nData,
        JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT
    ),
    ENT_QUOTES,
    'UTF-8'
);

if ($i18nJson === '') {
    $i18nJson = '{}';
}
?>

<div class="dc-exercises-page" data-exercises-page data-discipline-id="<?php echo $disciplineId; ?>"
    data-discipline-tags="<?php echo $tagsJson; ?>" data-exercises-data="<?php echo $rowsJson; ?>"
    data-i18n="<?php echo $i18nJson; ?>">
    <header class="dc-exercises-header">
        <div class="dc-exercises-heading">
            <div class="dc-exercises-heading-text">
                <h1 class="dc-exercises-title">
                    <?php
                    echo Text::sprintf(
                        'COM_DISCIPLINECOACH_EXERCISES_FOR_DISCIPLINE',
                        htmlspecialchars($disciplineTitle, ENT_QUOTES, 'UTF-8')
                    );
                    ?>
                </h1>

                <p class="dc-exercises-introduction">
                    <?php echo Text::_('COM_DISCIPLINECOACH_EXERCISES_INTRODUCTION'); ?>
                </p>
            </div>

            <?php if ($disciplineImageUrl !== '') : ?>
            <div class="dc-exercises-discipline-image-wrapper">
                <img class="dc-exercises-discipline-image img-thumbnail"
                    src="<?php echo htmlspecialchars($disciplineImageUrl, ENT_QUOTES, 'UTF-8'); ?>"
                    alt="<?php echo htmlspecialchars($disciplineTitle, ENT_QUOTES, 'UTF-8'); ?>" width="120"
                    height="120">
            </div>
            <?php endif; ?>
        </div>

        <div class="dc-exercises-actions">
            <a class="btn btn-primary" href="<?php echo htmlspecialchars($newExerciseUrl, ENT_QUOTES, 'UTF-8'); ?>">
                <?php echo Text::_('COM_DISCIPLINECOACH_NEW_EXERCISE'); ?>
            </a>

            <a class="btn btn-secondary"
                href="<?php echo htmlspecialchars((string) $this->disciplinesUrl, ENT_QUOTES, 'UTF-8'); ?>">
                <?php echo Text::_('COM_DISCIPLINECOACH_BACK_TO_DISCIPLINES'); ?>
            </a>
        </div>
    </header>

    <?php if (empty($this->items)) : ?>
    <div class="alert alert-info dc-exercises-empty">
        <h2 class="h4">
            <?php echo Text::_('COM_DISCIPLINECOACH_NO_EXERCISES'); ?>
        </h2>
        <p class="mb-0">
            <?php echo Text::_('COM_DISCIPLINECOACH_NO_EXERCISES_DESCRIPTION'); ?>
        </p>
    </div>
    <?php else : ?>
    <section class="dc-exercises-filters"
        aria-label="<?php echo htmlspecialchars(Text::_('COM_DISCIPLINECOACH_EXERCISES_FILTERS_LABEL'), ENT_QUOTES, 'UTF-8'); ?>">
        <div class="dc-exercises-filter-row">
            <div class="dc-exercises-filter-search">
                <label for="dc-exercise-search" class="form-label">
                    <?php echo Text::_('COM_DISCIPLINECOACH_EXERCISES_SEARCH_WORDS_LABEL'); ?>
                </label>
                <input type="search" id="dc-exercise-search" class="form-control"
                    placeholder="<?php echo htmlspecialchars(Text::_('COM_DISCIPLINECOACH_EXERCISES_SEARCH_WORDS_PLACEHOLDER'), ENT_QUOTES, 'UTF-8'); ?>"
                    autocomplete="off" data-exercise-search>
            </div>

            <div class="dc-exercises-filter-tags" data-filter-tags-box>
                <label for="dc-exercise-tag-input" class="form-label">
                    <?php echo Text::_('COM_DISCIPLINECOACH_EXERCISES_FILTER_TAGS_LABEL'); ?>
                </label>
                <div class="dc-filter-selected-tags" data-filter-selected-tags hidden></div>
                <div class="dc-filter-tag-entry">
                    <input type="text" id="dc-exercise-tag-input" class="form-control"
                        placeholder="<?php echo htmlspecialchars(Text::_('COM_DISCIPLINECOACH_EXERCISES_FILTER_TAGS_PLACEHOLDER'), ENT_QUOTES, 'UTF-8'); ?>"
                        autocomplete="off" data-filter-tag-input>
                    <div class="dc-filter-tag-suggestions" data-filter-tag-suggestions hidden></div>
                </div>
            </div>

            <div class="dc-exercises-filter-status">
                <label for="dc-exercise-status-filter" class="form-label">
                    <?php echo Text::_('COM_DISCIPLINECOACH_EXERCISES_FILTER_STATUS_LABEL'); ?>
                </label>
                <select id="dc-exercise-status-filter" class="form-select" data-exercise-status-filter>
                    <option value="all">
                        <?php echo Text::_('COM_DISCIPLINECOACH_EXERCISES_STATUS_ALL'); ?>
                    </option>
                    <option value="1">
                        <?php echo htmlspecialchars($publishedLabel, ENT_QUOTES, 'UTF-8'); ?>
                    </option>
                    <option value="0">
                        <?php echo htmlspecialchars($draftLabel, ENT_QUOTES, 'UTF-8'); ?>
                    </option>
                </select>
            </div>
        </div>
    </section>

    <div class="table-responsive dc-exercises-table-wrapper">
        <table class="table table-hover align-middle dc-exercises-table">
            <thead>
                <tr>
                    <th scope="col" class="dc-col-check">
                        <input type="checkbox" class="form-check-input"
                            aria-label="<?php echo htmlspecialchars(Text::_('COM_DISCIPLINECOACH_EXERCISES_SELECT_ALL_ARIA'), ENT_QUOTES, 'UTF-8'); ?>"
                            data-select-all>
                    </th>
                    <th scope="col" class="dc-col-image">
                        <?php echo Text::_('COM_DISCIPLINECOACH_EXERCISE_IMAGE_LABEL'); ?>
                    </th>
                    <th scope="col" class="dc-col-sortable" aria-sort="ascending">
                        <button type="button" class="dc-sort-header-btn" data-sort-col="title" data-sort-dir="asc">
                            <span><?php echo Text::_('COM_DISCIPLINECOACH_EXERCISES_COL_EXERCISE'); ?></span>
                            <span class="dc-sort-arrow" data-sort-arrow="title">↑</span>
                        </button>
                    </th>
                    <th scope="col" class="dc-col-sortable" aria-sort="none">
                        <button type="button" class="dc-sort-header-btn" data-sort-col="status" data-sort-dir="none">
                            <span><?php echo Text::_('COM_DISCIPLINECOACH_EXERCISES_COL_STATUS'); ?></span>
                            <span class="dc-sort-arrow" data-sort-arrow="status">↕</span>
                        </button>
                    </th>
                </tr>
            </thead>
            <tbody data-exercises-tbody>
                <?php foreach ($this->items as $item) : ?>
                <?php
                        $exerciseId     = (int) ($item->id ?? 0);
                        $exerciseTitle  = trim((string) ($item->title ?? ''));
                        $exerciseStatus = (int) ($item->published ?? 0);
                        $createdBy      = (int) ($item->created_by ?? 0);
                        $isOwner        = ($userId > 0 && $createdBy === $userId);
                        $openInEdit     = ($isOwner && $exerciseStatus !== 1);
                        $exerciseImageUrl = $getImageUrl((string) ($item->image ?? ''));

                        $openUrl = Route::_(
                            'index.php?option=com_disciplinecoach'
                            . '&view=exercise'
                            . ($openInEdit ? '&layout=edit' : '')
                            . '&id=' . $exerciseId
                            . '&discipline_id=' . $disciplineId,
                            false
                        );
                        ?>
                <tr class="dc-exercise-row" data-exercise-row data-exercise-id="<?php echo $exerciseId; ?>"
                    data-row-url="<?php echo htmlspecialchars($openUrl, ENT_QUOTES, 'UTF-8'); ?>">
                    <td class="dc-col-check">
                        <input type="checkbox" class="form-check-input" name="cid[]" value="<?php echo $exerciseId; ?>"
                            aria-label="<?php echo htmlspecialchars($exerciseTitle, ENT_QUOTES, 'UTF-8'); ?>"
                            data-row-checkbox>
                    </td>
                    <td class="dc-col-image">
                        <?php if ($exerciseImageUrl !== '') : ?>
                        <img class="dc-exercise-image"
                            src="<?php echo htmlspecialchars($exerciseImageUrl, ENT_QUOTES, 'UTF-8'); ?>"
                            alt="<?php echo htmlspecialchars($exerciseTitle, ENT_QUOTES, 'UTF-8'); ?>" loading="lazy">
                        <?php endif; ?>
                    </td>
                    <td class="dc-col-title">
                        <a class="dc-exercise-title-link"
                            href="<?php echo htmlspecialchars($openUrl, ENT_QUOTES, 'UTF-8'); ?>">
                            <?php echo htmlspecialchars($exerciseTitle, ENT_QUOTES, 'UTF-8'); ?>
                        </a>

                        <?php if ($isOwner) : ?>
                        <span class="dc-exercise-owner-label">
                            <?php echo Text::_('COM_DISCIPLINECOACH_EXERCISES_OWN_EXERCISE'); ?>
                        </span>
                        <?php endif; ?>
                    </td>
                    <td class="dc-col-status">
                        <?php if ($exerciseStatus === 1) : ?>
                        <span class="dc-status-text dc-status-published">
                            <?php echo htmlspecialchars($publishedLabel, ENT_QUOTES, 'UTF-8'); ?>
                        </span>
                        <?php else : ?>
                        <span class="dc-status-text dc-status-draft">
                            <?php echo htmlspecialchars($draftLabel, ENT_QUOTES, 'UTF-8'); ?>
                        </span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <?php if ($this->pagination !== null && $this->pagination->pagesTotal > 1) : ?>
    <nav class="dc-exercises-pagination"
        aria-label="<?php echo htmlspecialchars(Text::_('COM_DISCIPLINECOACH_EXERCISES_PAGINATION'), ENT_QUOTES, 'UTF-8'); ?>">
        <?php
                $this->pagination->setAdditionalUrlParam('option', 'com_disciplinecoach');
                $this->pagination->setAdditionalUrlParam('view', 'exercises');
                $this->pagination->setAdditionalUrlParam('discipline_id', $disciplineId);

                echo $this->pagination->getPagesLinks();
                ?>
    </nav>
    <?php endif; ?>
    <?php endif; ?>
</div>
