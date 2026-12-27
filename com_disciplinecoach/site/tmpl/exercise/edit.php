<?php
/**
 * ========================================================================
 * DisciplineCoach
 * Joomla 6 Component
 * ========================================================================
 *
 * File        : edit.php
 * Path        : site/tmpl/exercise/edit.php
 * Purpose     : Displays the frontend form used by trainers or discipline
 *               moderators to create or edit an exercise for a selected
 *               discipline, with language tabs defaulting to the user's
 *               active language, strictly language-separated tag dropdowns,
 *               direct material input with dropdown & stacked list,
 *               confirm-on-blur, light-green pill chips for selected tags,
 *               and exercise image upload/removal support.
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

defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Router\Route;
use Joomla\CMS\Uri\Uri;

HTMLHelper::_('behavior.keepalive');

$application = Factory::getApplication();
$document    = $application->getDocument();
$exerciseFormCssPath = JPATH_ROOT . '/media/com_disciplinecoach/css/exercise-form.css';
$exerciseTagsScriptPath = JPATH_ROOT . '/media/com_disciplinecoach/js/exercise-tags.js';

$document->addStyleSheet(
    Uri::root(true)
    . '/media/com_disciplinecoach/css/exercise-form.css?v='
    . filemtime($exerciseFormCssPath)
);

$document->addScript(
    Uri::root(true)
    . '/media/com_disciplinecoach/js/exercise-tags.js?v='
    . filemtime($exerciseTagsScriptPath),
    [],
    ['defer' => true]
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

$isNewExercise = ($exerciseId <= 0) || !empty($this->isNew);

$userActiveLanguage = trim(
    (string) ($application->getLanguage()->getTag() ?? '')
);

if ($userActiveLanguage === '') {
    $userActiveLanguage = 'nl-NL';
}

$activeLanguage = trim(
    (string) (
        $this->form->getValue('language')
        ?? $this->item->language
        ?? $userActiveLanguage
    )
);

if ($activeLanguage === '') {
    $activeLanguage = $userActiveLanguage;
}

$availableLanguages = is_array($this->availableLanguages ?? null) && $this->availableLanguages !== []
    ? $this->availableLanguages
    : [
        'nl-NL' => 'Nederlands',
        'en-GB' => 'English',
    ];

if (!isset($availableLanguages[$userActiveLanguage])) {
    $availableLanguages = [$userActiveLanguage => $userActiveLanguage] + $availableLanguages;
}

$defaultTabLanguage = isset($availableLanguages[$userActiveLanguage])
    ? $userActiveLanguage
    : (string) array_key_first($availableLanguages);

$storedTranslations = (!$isNewExercise && is_array($this->item->translations ?? null))
    ? $this->item->translations
    : [];

$loadedFormData   = $this->form->getData();
$formTranslations = null;

if (is_object($loadedFormData) && isset($loadedFormData->translations)) {
    $formTranslations = $loadedFormData->translations;
} elseif (is_array($loadedFormData) && isset($loadedFormData['translations'])) {
    $formTranslations = $loadedFormData['translations'];
}

if (!is_array($formTranslations)) {
    $formTranslations = $this->form->getValue('translations');
}

if (is_array($formTranslations)) {
    foreach ($formTranslations as $langKey => $langFields) {
        if (!is_array($langFields)) {
            continue;
        }

        if (!isset($storedTranslations[$langKey]) || !is_array($storedTranslations[$langKey])) {
            $storedTranslations[$langKey] = [];
        }

        foreach (['title', 'goal', 'execution', 'attention_points', 'materials'] as $fieldName) {
            if (array_key_exists($fieldName, $langFields)) {
                $storedTranslations[$langKey][$fieldName] = (string) $langFields[$fieldName];
            }
        }
    }
}

$currentStatus = $isNewExercise
    ? 0
    : (int) ($this->form->getValue('published') ?? $this->item->published ?? 0);

$currentImageValue = trim(
    (string) (
        $this->form->getValue('image')
        ?? ($isNewExercise ? '' : ($this->item->image ?? ''))
    )
);

$removeImageChecked = !empty($this->form->getValue('remove_image'));

$storedTagIds = $isNewExercise
    ? []
    : array_values(
        array_filter(
            array_map('intval', (array) ($this->item->tags ?? [])),
            static fn (int $id): bool => $id > 0
        )
    );

$storedTagTranslations = (!$isNewExercise && is_array($this->item->tag_translations ?? null))
    ? $this->item->tag_translations
    : [];

$availableDisciplineTags = is_array($this->availableTags ?? null)
    ? $this->availableTags
    : [];

$availableMaterials = is_array($this->availableMaterials ?? null)
    ? $this->availableMaterials
    : [];

$materialItems = $isNewExercise
    ? []
    : (is_array($this->item->material_items ?? null) ? $this->item->material_items : []);

if (!$isNewExercise && $materialItems === []) {
    $legacyMaterialsByRow = [];

    foreach ($storedTranslations as $language => $translation) {
        if (!is_array($translation)) {
            continue;
        }

        $lines = preg_split('/\r\n|\r|\n/', (string) ($translation['materials'] ?? '')) ?: [];

        foreach ($lines as $rowIdx => $line) {
            $title = trim((string) $line);
            if ($title !== '') {
                $legacyMaterialsByRow[$rowIdx]['translations'][$language] = $title;
            }
        }
    }

    foreach ($legacyMaterialsByRow as $rowIdx => $legacyMaterial) {
        $materialItems[] = [
            'id'           => 0,
            'quantity'     => null,
            'image'        => '',
            'ordering'     => $rowIdx,
            'translations' => $legacyMaterial['translations'],
        ];
    }
}

$totalMaterialRows   = count($materialItems);
$alignedMaterialRows = [];

for ($rowIdx = 0; $rowIdx < $totalMaterialRows; $rowIdx++) {
    $matItem   = is_array($materialItems[$rowIdx] ?? null) ? $materialItems[$rowIdx] : [];
    $matTrans  = is_array($matItem['translations'] ?? null) ? $matItem['translations'] : [];
    $rowByLang = [];

    foreach (array_keys($availableLanguages) as $langKey) {
        $rowByLang[$langKey] = (string) ($matTrans[$langKey] ?? '');
    }

    $alignedMaterialRows[] = $rowByLang;
}

$getImageUrl = static function (
    string $storedImage
): string {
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

$exerciseImageUrl = $getImageUrl($currentImageValue);

$formAction = 'index.php?option=com_disciplinecoach'
    . '&view=exercise'
    . '&layout=edit'
    . '&discipline_id='
    . $disciplineId;

if (!$isNewExercise && $exerciseId > 0) {
    $formAction .= '&id=' . $exerciseId;
}

$formAction = Route::_(
    $formAction,
    false
);

if ($isNewExercise) {
    $pageTitle = Text::sprintf(
        'COM_DISCIPLINECOACH_NEW_EXERCISE_FOR_DISCIPLINE',
        $disciplineTitle
    );
} else {
    $exerciseTitle = trim(
        (string) ($this->item->title ?? '')
    );

    $pageTitle = Text::sprintf(
        'COM_DISCIPLINECOACH_EDIT_EXERCISE_TITLE',
        $exerciseTitle
    );
}
?>

<div class="dc-exercise-form-page">
    <header class="dc-exercise-form-header">
        <div class="dc-exercise-form-heading">
            <div class="dc-exercise-form-heading-text">
                <h1 class="dc-exercise-form-title">
                    <?php
                    echo htmlspecialchars(
                        $pageTitle,
                        ENT_QUOTES,
                        'UTF-8'
                    );
                    ?>
                </h1>

                <p class="dc-exercise-form-introduction">
                    <?php
                    echo Text::_(
                        $isNewExercise
                            ? 'COM_DISCIPLINECOACH_NEW_EXERCISE_INTRODUCTION'
                            : 'COM_DISCIPLINECOACH_EDIT_EXERCISE_INTRODUCTION'
                    );
                    ?>
                </p>
            </div>

            <?php if ($disciplineImageUrl !== '') : ?>
            <div class="dc-exercise-form-discipline-image-wrapper">
                <img class="dc-exercise-form-discipline-image img-thumbnail" src="<?php
                        echo htmlspecialchars(
                            $disciplineImageUrl,
                            ENT_QUOTES,
                            'UTF-8'
                        );
                        ?>" alt="<?php
                        echo htmlspecialchars(
                            $disciplineTitle,
                            ENT_QUOTES,
                            'UTF-8'
                        );
                        ?>" width="120" height="120">
            </div>
            <?php endif; ?>
        </div>
    </header>

    <form action="<?php
        echo htmlspecialchars(
            $formAction,
            ENT_QUOTES,
            'UTF-8'
        );
        ?>" method="post" name="adminForm" id="dc-exercise-form" enctype="multipart/form-data" novalidate>

        <input type="hidden" name="jform[id]" value="<?php echo $isNewExercise ? 0 : $exerciseId; ?>">
        <input type="hidden" name="jform[discipline_id]" value="<?php echo $disciplineId; ?>">
        <input type="hidden" name="jform[language]"
            value="<?php echo htmlspecialchars($activeLanguage, ENT_QUOTES, 'UTF-8'); ?>" data-active-language-input>
        <input type="hidden" name="jform[image]"
            value="<?php echo htmlspecialchars($currentImageValue, ENT_QUOTES, 'UTF-8'); ?>">
        <div data-material-image-inputs hidden></div>

        <div class="dc-exercise-form-section" data-exercise-lang-tabs
            data-default-tab="<?php echo htmlspecialchars($defaultTabLanguage, ENT_QUOTES, 'UTF-8'); ?>">
            <fieldset class="dc-exercise-form-fieldset">
                <legend>
                    <?php
                    echo Text::_(
                        'COM_DISCIPLINECOACH_EXERCISE_FIELDSET_BASIC'
                    );
                    ?>
                </legend>

                <div class="dc-lang-tabs-bar" role="tablist"
                    aria-label="<?php echo htmlspecialchars(Text::_('JGRID_HEADING_LANGUAGE'), ENT_QUOTES, 'UTF-8'); ?>">
                    <?php foreach ($availableLanguages as $langTag => $langLabel) : ?>
                    <?php $isTabActive = ($langTag === $defaultTabLanguage); ?>
                    <button type="button" role="tab"
                        class="dc-lang-tab-btn<?php echo $isTabActive ? ' is-active' : ''; ?>"
                        data-lang-tab="<?php echo htmlspecialchars($langTag, ENT_QUOTES, 'UTF-8'); ?>"
                        aria-selected="<?php echo $isTabActive ? 'true' : 'false'; ?>">
                        <span
                            class="dc-lang-tab-label"><?php echo htmlspecialchars($langLabel, ENT_QUOTES, 'UTF-8'); ?></span>
                        <span
                            class="dc-lang-tab-code"><?php echo htmlspecialchars($langTag, ENT_QUOTES, 'UTF-8'); ?></span>
                    </button>
                    <?php endforeach; ?>
                </div>

                <?php foreach ($availableLanguages as $langTag => $langLabel) : ?>
                <?php
                    $isTabActive = ($langTag === $defaultTabLanguage);
                    $langRow     = is_array($storedTranslations[$langTag] ?? null) ? $storedTranslations[$langTag] : [];

                    $titleName = 'jform[translations][' . $langTag . '][title]';
                    $goalName  = 'jform[translations][' . $langTag . '][goal]';
                    $execName  = 'jform[translations][' . $langTag . '][execution]';
                    $attnName  = 'jform[translations][' . $langTag . '][attention_points]';

                    $valTitle = (string) ($langRow['title'] ?? '');
                    $valGoal  = (string) ($langRow['goal'] ?? '');
                    $valExec  = (string) ($langRow['execution'] ?? '');
                    $valAttn  = (string) ($langRow['attention_points'] ?? '');

                    $langMaterials = [];

                    foreach ($alignedMaterialRows as $rowIdx => $rowByLang) {
                        $matVal = trim((string) ($rowByLang[$langTag] ?? ''));
                        if ($matVal !== '') {
                            $langMaterials[] = [
                                'key'      => 'exercise-row-' . $rowIdx,
                                'title'    => $matVal,
                                'id'       => (int) ($materialItems[$rowIdx]['id'] ?? 0),
                                'image'    => (string) ($materialItems[$rowIdx]['image'] ?? ''),
                                'quantity' => $materialItems[$rowIdx]['quantity'] ?? null,
                            ];
                        }
                    }

                    $langAvailableMaterialsList = [];
                    foreach ($availableMaterials as $avMat) {
                        if (is_array($avMat)) {
                            $matId = (int) ($avMat['id'] ?? 0);
                            $translations = is_array($avMat['translations'] ?? null)
                                ? $avMat['translations']
                                : [];
                            $titleInLang = trim((string) ($translations[$langTag] ?? ''));
                            if ($titleInLang !== '') {
                                $langAvailableMaterialsList[] = [
                                    'id'           => $matId,
                                    'translations' => $translations,
                                    'title'        => $titleInLang,
                                    'image'        => (string) ($avMat['image'] ?? ''),
                                ];
                            }
                        }
                    }
                    usort($langAvailableMaterialsList, static fn (array $a, array $b): int =>
                        strnatcasecmp($a['title'], $b['title'])
                    );

                    // Strict per taal: alleen tags tonen die een titel hebben in exact $langTag
                    $langSelectedTagIds     = [];
                    $langTagTranslationsMap = [];
                    $langAvailableTagsList  = [];

                    foreach ($availableDisciplineTags as $avTag) {
                        $tId         = (string) ($avTag['id'] ?? '');
                        $byLangMap   = is_array($avTag['translations'] ?? null) ? $avTag['translations'] : [];
                        $titleInLang = trim((string) ($byLangMap[$langTag] ?? ''));

                        if ($tId !== '' && $titleInLang !== '') {
                            $langAvailableTagsList[] = [
                                'id'           => $tId,
                                'title'        => $titleInLang,
                                'translations' => $byLangMap,
                            ];
                        }
                    }

                    foreach ($storedTagIds as $tId) {
                        $tMap = is_array($storedTagTranslations[$tId] ?? null) ? $storedTagTranslations[$tId] : [];
                        $tVal = trim((string) ($tMap[$langTag] ?? ''));

                        if ($tVal !== '') {
                            $langSelectedTagIds[]             = (string) $tId;
                            $langTagTranslationsMap[(string) $tId] = $tVal;
                        }
                    }

                    $langMaterialsJson          = json_encode($langMaterials, JSON_UNESCAPED_UNICODE);
                    $langAvailableMaterialsJson = json_encode($langAvailableMaterialsList, JSON_UNESCAPED_UNICODE);
                    $langAvailableTagsJson      = json_encode($langAvailableTagsList, JSON_UNESCAPED_UNICODE);
                    $langSelectedValuesJson     = json_encode($langSelectedTagIds, JSON_UNESCAPED_UNICODE);
                    $langTagTransJson           = json_encode($langTagTranslationsMap, JSON_UNESCAPED_UNICODE);
                    ?>
                <div class="dc-lang-tab-panel<?php echo $isTabActive ? ' is-active' : ''; ?>" role="tabpanel"
                    data-lang-panel="<?php echo htmlspecialchars($langTag, ENT_QUOTES, 'UTF-8'); ?>"
                    <?php echo $isTabActive ? '' : 'hidden'; ?>>

                    <div class="control-group">
                        <div class="control-label">
                            <label for="dc-title-<?php echo htmlspecialchars($langTag, ENT_QUOTES, 'UTF-8'); ?>">
                                <?php echo Text::_('COM_DISCIPLINECOACH_EXERCISE_TITLE_LABEL'); ?>
                            </label>
                        </div>
                        <div class="controls">
                            <input type="text"
                                id="dc-title-<?php echo htmlspecialchars($langTag, ENT_QUOTES, 'UTF-8'); ?>"
                                name="<?php echo htmlspecialchars($titleName, ENT_QUOTES, 'UTF-8'); ?>"
                                class="form-control" maxlength="255"
                                value="<?php echo htmlspecialchars($valTitle, ENT_QUOTES, 'UTF-8'); ?>">
                            <div class="form-text">
                                <?php echo Text::_('COM_DISCIPLINECOACH_EXERCISE_TITLE_DESCRIPTION'); ?>
                            </div>
                        </div>
                    </div>

                    <div class="control-group">
                        <div class="control-label">
                            <label for="dc-goal-<?php echo htmlspecialchars($langTag, ENT_QUOTES, 'UTF-8'); ?>">
                                <?php echo Text::_('COM_DISCIPLINECOACH_EXERCISE_GOAL_LABEL'); ?>
                            </label>
                        </div>
                        <div class="controls">
                            <textarea id="dc-goal-<?php echo htmlspecialchars($langTag, ENT_QUOTES, 'UTF-8'); ?>"
                                name="<?php echo htmlspecialchars($goalName, ENT_QUOTES, 'UTF-8'); ?>"
                                class="form-control" rows="5"
                                cols="60"><?php echo htmlspecialchars($valGoal, ENT_QUOTES, 'UTF-8'); ?></textarea>
                            <div class="form-text">
                                <?php echo Text::_('COM_DISCIPLINECOACH_EXERCISE_GOAL_DESCRIPTION'); ?>
                            </div>
                        </div>
                    </div>

                    <div class="control-group">
                        <div class="control-label">
                            <label for="dc-execution-<?php echo htmlspecialchars($langTag, ENT_QUOTES, 'UTF-8'); ?>">
                                <?php echo Text::_('COM_DISCIPLINECOACH_EXERCISE_EXECUTION_LABEL'); ?>
                            </label>
                        </div>
                        <div class="controls">
                            <textarea id="dc-execution-<?php echo htmlspecialchars($langTag, ENT_QUOTES, 'UTF-8'); ?>"
                                name="<?php echo htmlspecialchars($execName, ENT_QUOTES, 'UTF-8'); ?>"
                                class="form-control" rows="8"
                                cols="60"><?php echo htmlspecialchars($valExec, ENT_QUOTES, 'UTF-8'); ?></textarea>
                            <div class="form-text">
                                <?php echo Text::_('COM_DISCIPLINECOACH_EXERCISE_EXECUTION_DESCRIPTION'); ?>
                            </div>
                        </div>
                    </div>

                    <div class="control-group">
                        <div class="control-label">
                            <label for="dc-attention-<?php echo htmlspecialchars($langTag, ENT_QUOTES, 'UTF-8'); ?>">
                                <?php echo Text::_('COM_DISCIPLINECOACH_EXERCISE_ATTENTION_POINTS_LABEL'); ?>
                            </label>
                        </div>
                        <div class="controls">
                            <textarea id="dc-attention-<?php echo htmlspecialchars($langTag, ENT_QUOTES, 'UTF-8'); ?>"
                                name="<?php echo htmlspecialchars($attnName, ENT_QUOTES, 'UTF-8'); ?>"
                                class="form-control" rows="6"
                                cols="60"><?php echo htmlspecialchars($valAttn, ENT_QUOTES, 'UTF-8'); ?></textarea>
                            <div class="form-text">
                                <?php echo Text::_('COM_DISCIPLINECOACH_EXERCISE_ATTENTION_POINTS_DESCRIPTION'); ?>
                            </div>
                        </div>
                    </div>

                    <div class="control-group" data-lang-materials
                        data-lang="<?php echo htmlspecialchars($langTag, ENT_QUOTES, 'UTF-8'); ?>"
                        data-language-label="<?php echo htmlspecialchars($langLabel, ENT_QUOTES, 'UTF-8'); ?>"
                        data-new-material-proposal="<?php echo htmlspecialchars(Text::_('COM_DISCIPLINECOACH_EXERCISE_NEW_MATERIAL_TRANSLATION_PROMPT'), ENT_QUOTES, 'UTF-8'); ?>"
                        data-edit-material-label="<?php echo htmlspecialchars(Text::_('COM_DISCIPLINECOACH_EXERCISE_EDIT_MATERIAL_TRANSLATIONS'), ENT_QUOTES, 'UTF-8'); ?>"
                        data-material-quantity-label="<?php echo htmlspecialchars(Text::_('COM_DISCIPLINECOACH_EXERCISE_MATERIAL_QUANTITY_LABEL'), ENT_QUOTES, 'UTF-8'); ?>"
                        data-initial-items="<?php echo htmlspecialchars((string) $langMaterialsJson, ENT_QUOTES, 'UTF-8'); ?>"
                        data-available-materials="<?php echo htmlspecialchars((string) $langAvailableMaterialsJson, ENT_QUOTES, 'UTF-8'); ?>">
                        <div class="control-label">
                            <label
                                for="dc-material-input-<?php echo htmlspecialchars($langTag, ENT_QUOTES, 'UTF-8'); ?>">
                                <?php echo Text::_('COM_DISCIPLINECOACH_EXERCISE_MATERIALS_LABEL'); ?>
                            </label>
                        </div>
                        <div class="controls">
                            <div class="dc-material-entry-wrapper">
                                <input type="text"
                                    id="dc-material-input-<?php echo htmlspecialchars($langTag, ENT_QUOTES, 'UTF-8'); ?>"
                                    class="form-control" data-material-input
                                    placeholder="<?php echo htmlspecialchars(Text::_('COM_DISCIPLINECOACH_EXERCISE_ADD_MATERIAL'), ENT_QUOTES, 'UTF-8'); ?>"
                                    autocomplete="off">
                                <div class="dc-material-suggestions" data-material-suggestions hidden></div>
                            </div>

                            <ul class="dc-lang-materials-list" data-lang-materials-list hidden></ul>
                            <div data-material-hidden-inputs></div>

                            <div class="form-text">
                                <?php echo Text::_('COM_DISCIPLINECOACH_EXERCISE_MATERIALS_DESCRIPTION'); ?>
                            </div>
                        </div>
                    </div>

                    <div class="control-group">
                        <div class="control-label">
                            <label for="dc-tags-input-<?php echo htmlspecialchars($langTag, ENT_QUOTES, 'UTF-8'); ?>">
                                <?php echo Text::_('COM_DISCIPLINECOACH_EXERCISE_TAGS_LABEL'); ?>
                            </label>
                        </div>
                        <div class="controls">
                            <div class="dc-discipline-tags" data-discipline-tags
                                data-lang="<?php echo htmlspecialchars($langTag, ENT_QUOTES, 'UTF-8'); ?>"
                                data-language-label="<?php echo htmlspecialchars($langLabel, ENT_QUOTES, 'UTF-8'); ?>"
                                data-new-tag-proposal="<?php echo htmlspecialchars(Text::_('COM_DISCIPLINECOACH_EXERCISE_NEW_TAG_TRANSLATION_PROMPT'), ENT_QUOTES, 'UTF-8'); ?>"
                                data-edit-tag-label="<?php echo htmlspecialchars(Text::_('COM_DISCIPLINECOACH_EXERCISE_EDIT_TAG_TRANSLATIONS'), ENT_QUOTES, 'UTF-8'); ?>"
                                data-field-name="jform[tags]" data-lang-label-field-name="jform[tag_translations]"
                                data-available-tags="<?php echo htmlspecialchars((string) $langAvailableTagsJson, ENT_QUOTES, 'UTF-8'); ?>"
                                data-selected-values="<?php echo htmlspecialchars((string) $langSelectedValuesJson, ENT_QUOTES, 'UTF-8'); ?>"
                                data-lang-tag-labels="<?php echo htmlspecialchars((string) $langTagTransJson, ENT_QUOTES, 'UTF-8'); ?>">

                                <div class="dc-discipline-tags-selected" data-tags-selected hidden></div>

                                <div class="dc-discipline-tags-entry-wrapper">
                                    <div class="dc-discipline-tags-entry">
                                        <input type="text"
                                            id="dc-tags-input-<?php echo htmlspecialchars($langTag, ENT_QUOTES, 'UTF-8'); ?>"
                                            class="form-control" data-tags-input
                                            placeholder="<?php echo htmlspecialchars(Text::_('COM_DISCIPLINECOACH_EXERCISE_TAGS_PLACEHOLDER'), ENT_QUOTES, 'UTF-8'); ?>"
                                            autocomplete="off">
                                    </div>

                                    <div class="dc-discipline-tags-suggestions" data-tags-suggestions hidden></div>
                                </div>

                                <div data-tags-hidden-inputs></div>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>

                <div class="control-group dc-common-image-group">
                    <div class="control-label">
                        <label for="dc-exercise-image-file">
                            <?php echo Text::_('COM_DISCIPLINECOACH_EXERCISE_IMAGE_LABEL'); ?>
                        </label>
                    </div>
                    <div class="controls">
                        <?php if ($exerciseImageUrl !== '') : ?>
                        <div class="dc-exercise-current-image mb-2">
                            <img class="img-fluid img-thumbnail"
                                src="<?php echo htmlspecialchars($exerciseImageUrl, ENT_QUOTES, 'UTF-8'); ?>"
                                alt="<?php echo htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8'); ?>">
                            <div class="form-check mt-2">
                                <input type="checkbox" class="form-check-input" id="dc-remove-image"
                                    name="jform[remove_image]" value="1"
                                    <?php echo $removeImageChecked ? ' checked' : ''; ?>>
                                <label class="form-check-label" for="dc-remove-image">
                                    <?php echo Text::_('COM_DISCIPLINECOACH_EXERCISE_REMOVE_IMAGE'); ?>
                                </label>
                            </div>
                        </div>
                        <?php endif; ?>

                        <input type="file" id="dc-exercise-image-file" name="jform[image_file]" class="form-control"
                            accept="image/jpeg,image/png,image/webp,image/gif">
                        <div class="form-text">
                            <?php echo Text::_('COM_DISCIPLINECOACH_EXERCISE_IMAGE_DESCRIPTION'); ?>
                        </div>
                    </div>
                </div>

                <div class="control-group dc-common-status-group">
                    <div class="control-label">
                        <label for="dc-published">
                            <?php echo Text::_('COM_DISCIPLINECOACH_EXERCISE_STATUS_LABEL'); ?>
                        </label>
                    </div>
                    <div class="controls">
                        <select id="dc-published" name="jform[published]" class="form-select">
                            <option value="0" <?php echo $currentStatus === 0 ? ' selected' : ''; ?>>
                                <?php echo Text::_('COM_DISCIPLINECOACH_DRAFT'); ?>
                            </option>
                            <option value="1" <?php echo $currentStatus === 1 ? ' selected' : ''; ?>>
                                <?php echo Text::_('COM_DISCIPLINECOACH_PUBLISHED'); ?>
                            </option>
                        </select>
                        <div class="form-text">
                            <?php echo Text::_('COM_DISCIPLINECOACH_EXERCISE_STATUS_DESCRIPTION'); ?>
                        </div>
                    </div>
                </div>
            </fieldset>
        </div>

        <div class="dc-exercise-form-actions">
            <button type="submit" class="btn btn-primary" name="task" value="exercise.apply">
                <?php echo Text::_('JSAVE'); ?>
            </button>

            <button type="submit" class="btn btn-success" name="task" value="exercise.save">
                <?php
                echo Text::_(
                    'COM_DISCIPLINECOACH_SAVE_AND_CLOSE'
                );
                ?>
            </button>

            <button type="submit" class="btn btn-secondary" name="task" value="exercise.cancel">
                <?php echo Text::_('JCANCEL'); ?>
            </button>
        </div>

        <?php echo HTMLHelper::_('form.token'); ?>
    </form>

    <dialog class="dc-metadata-translation-dialog" data-tag-translation-dialog
        aria-labelledby="dc-tag-translation-dialog-title"
        aria-describedby="dc-tag-translation-name dc-tag-translation-instructions">
        <div class="dc-metadata-translation-dialog-content">
            <h2 id="dc-tag-translation-dialog-title">
                <?php echo Text::_('COM_DISCIPLINECOACH_EXERCISE_EDIT_TAG_TRANSLATIONS'); ?>
            </h2>
            <p class="dc-metadata-translation-dialog-name" id="dc-tag-translation-name" data-tag-translation-name></p>
            <p class="form-text" id="dc-tag-translation-instructions">
                <?php echo Text::_('COM_DISCIPLINECOACH_EXERCISE_EDIT_TAG_TRANSLATION_PROMPT'); ?>
            </p>
            <div class="dc-metadata-translation-fields" data-tag-translation-fields></div>
            <div class="dc-metadata-translation-dialog-actions">
                <button class="btn btn-secondary" type="button" data-tag-translation-cancel>
                    <?php echo Text::_('JCANCEL'); ?>
                </button>
                <button class="btn btn-primary" type="button" data-tag-translation-save>
                    <?php echo Text::_('JSAVE'); ?>
                </button>
            </div>
        </div>
    </dialog>

    <dialog class="dc-metadata-translation-dialog" data-material-translation-dialog
        aria-labelledby="dc-material-translation-dialog-title"
        aria-describedby="dc-material-translation-name dc-material-translation-instructions"
        data-image-root="<?php echo htmlspecialchars(Uri::root(true), ENT_QUOTES, 'UTF-8'); ?>">
        <div class="dc-metadata-translation-dialog-content">
            <h2 id="dc-material-translation-dialog-title">
                <?php echo Text::_('COM_DISCIPLINECOACH_EXERCISE_EDIT_MATERIAL_TRANSLATIONS'); ?>
            </h2>
            <p class="dc-metadata-translation-dialog-name" id="dc-material-translation-name"
                data-material-translation-name></p>
            <p class="form-text" id="dc-material-translation-instructions">
                <?php echo Text::_('COM_DISCIPLINECOACH_EXERCISE_EDIT_MATERIAL_TRANSLATION_PROMPT'); ?>
            </p>
            <div class="dc-metadata-translation-fields" data-material-translation-fields></div>
            <div class="dc-material-image-editor">
                <label class="form-label" data-material-image-label>
                    <?php echo Text::_('COM_DISCIPLINECOACH_MATERIAL_IMAGE_UPLOAD'); ?>
                </label>
                <img class="dc-material-image-preview" data-material-image-preview hidden alt="">
                <div data-material-image-input-container></div>
                <p class="form-text"><?php echo Text::_('COM_DISCIPLINECOACH_MATERIAL_IMAGE_DESCRIPTION'); ?></p>
            </div>
            <div class="dc-metadata-translation-dialog-actions">
                <button class="btn btn-secondary" type="button" data-material-translation-cancel>
                    <?php echo Text::_('JCANCEL'); ?>
                </button>
                <button class="btn btn-primary" type="button" data-material-translation-save>
                    <?php echo Text::_('JSAVE'); ?>
                </button>
            </div>
        </div>
    </dialog>
</div>
