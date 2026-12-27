<?php
/**
 * DisciplineCoach — moderator material management template.
 *
 * @version 0.2.3
 * @copyright Copyright (C) 2026 Frits van Leeuwen
 * @license GNU General Public License version 2 or later
 */

defined('_JEXEC') or die;

use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Router\Route;
use Joomla\CMS\Uri\Uri;

$disciplineId = (int) $this->discipline->id;
$createAction = Route::_('index.php?option=com_disciplinecoach&task=metadata.createMaterial', false);
$getMaterialImageUrl = static function (string $storedPath): string {
    $path = ltrim(str_replace('\\', '/', trim($storedPath)), '/');
    if ($path === '' || !str_starts_with($path, 'images/disciplinecoach/materials/') || str_contains($path, '..')) {
        return '';
    }

    return Uri::root(true) . '/' . $path;
};
?>
<div class="dc-metadata-page">
    <a class="btn btn-link" href="<?php echo htmlspecialchars($this->backUrl, ENT_QUOTES, 'UTF-8'); ?>">
        <?php echo Text::_('COM_DISCIPLINECOACH_METADATA_BACK'); ?>
    </a>
    <h1><?php echo Text::sprintf('COM_DISCIPLINECOACH_METADATA_MATERIALS_TITLE', htmlspecialchars($this->discipline->title, ENT_QUOTES, 'UTF-8')); ?></h1>
    <p><?php echo Text::_('COM_DISCIPLINECOACH_METADATA_MATERIALS_INTRO'); ?></p>

    <?php if ($this->items === []) : ?>
    <p class="alert alert-info"><?php echo Text::_('COM_DISCIPLINECOACH_METADATA_MATERIALS_EMPTY'); ?></p>
    <?php else : ?>
    <div class="table-responsive">
        <table class="table table-striped table-hover table-bordered align-middle dc-metadata-table">
            <thead>
                <tr>
                    <?php foreach ($this->languages as $language => $languageTitle) : ?>
                    <th scope="col"><?php echo htmlspecialchars($languageTitle . ' (' . $language . ')', ENT_QUOTES, 'UTF-8'); ?></th>
                    <?php endforeach; ?>
                    <th scope="col"><?php echo Text::_('COM_DISCIPLINECOACH_MATERIAL_IMAGE_LABEL'); ?></th>
                    <th scope="col"><?php echo Text::_('COM_DISCIPLINECOACH_METADATA_ACTIONS'); ?></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($this->items as $index => $material) : ?>
                <?php $formId = 'material-form-' . $index; ?>
                <tr>
                    <?php foreach ($this->languages as $language => $languageTitle) : ?>
                    <?php $inputId = 'material-' . $index . '-' . htmlspecialchars($language, ENT_QUOTES, 'UTF-8'); ?>
                    <td>
                        <label class="visually-hidden" for="<?php echo $inputId; ?>">
                            <?php echo htmlspecialchars($languageTitle . ' (' . $language . ')', ENT_QUOTES, 'UTF-8'); ?>
                        </label>
                        <input class="form-control" form="<?php echo $formId; ?>" type="text" maxlength="255"
                            id="<?php echo $inputId; ?>"
                            name="translations[<?php echo htmlspecialchars($language, ENT_QUOTES, 'UTF-8'); ?>]"
                            value="<?php echo htmlspecialchars((string) ($material['translations'][$language] ?? ''), ENT_QUOTES, 'UTF-8'); ?>">
                    </td>
                    <?php endforeach; ?>
                    <td>
                        <?php $materialImageUrl = $getMaterialImageUrl((string) ($material['image'] ?? '')); ?>
                        <?php if ($materialImageUrl !== '') : ?>
                        <img class="dc-material-image-preview" src="<?php echo htmlspecialchars($materialImageUrl, ENT_QUOTES, 'UTF-8'); ?>"
                            alt="" loading="lazy">
                        <?php endif; ?>
                        <label class="form-label" for="material-image-<?php echo $index; ?>">
                            <?php echo Text::_('COM_DISCIPLINECOACH_MATERIAL_IMAGE_CHANGE'); ?>
                        </label>
                        <input class="form-control" form="<?php echo $formId; ?>" type="file"
                            id="material-image-<?php echo $index; ?>" name="material_image"
                            accept="image/jpeg,image/png,image/webp">
                    </td>
                    <td class="dc-metadata-table-actions">
                        <form id="<?php echo $formId; ?>" action="<?php echo htmlspecialchars(Route::_('index.php?option=com_disciplinecoach&task=metadata.saveMaterial', false), ENT_QUOTES, 'UTF-8'); ?>" method="post" enctype="multipart/form-data">
                            <input type="hidden" name="discipline_id" value="<?php echo $disciplineId; ?>">
                            <?php foreach ($material['ids'] as $materialId) : ?>
                            <input type="hidden" name="material_ids[]" value="<?php echo (int) $materialId; ?>">
                            <?php endforeach; ?>
                            <?php echo HTMLHelper::_('form.token'); ?>
                        </form>
                        <button class="btn btn-primary" form="<?php echo $formId; ?>" type="submit"
                            title="<?php echo htmlspecialchars(Text::_('COM_DISCIPLINECOACH_METADATA_SAVE'), ENT_QUOTES, 'UTF-8'); ?>">
                            <span class="icon-save" aria-hidden="true"></span>
                            <span class="visually-hidden"><?php echo Text::_('COM_DISCIPLINECOACH_METADATA_SAVE'); ?></span>
                        </button>
                        <form action="<?php echo htmlspecialchars(Route::_('index.php?option=com_disciplinecoach&task=metadata.deleteMaterial', false), ENT_QUOTES, 'UTF-8'); ?>"
                            method="post" onsubmit="return confirm(<?php echo htmlspecialchars(json_encode(Text::_('COM_DISCIPLINECOACH_METADATA_MATERIAL_DELETE_CONFIRM'), JSON_HEX_APOS | JSON_HEX_QUOT), ENT_QUOTES, 'UTF-8'); ?>);">
                            <input type="hidden" name="discipline_id" value="<?php echo $disciplineId; ?>">
                            <?php foreach ($material['ids'] as $materialId) : ?>
                            <input type="hidden" name="material_ids[]" value="<?php echo (int) $materialId; ?>">
                            <?php endforeach; ?>
                            <button class="btn btn-outline-danger" type="submit"
                                title="<?php echo htmlspecialchars(Text::_('COM_DISCIPLINECOACH_METADATA_DELETE'), ENT_QUOTES, 'UTF-8'); ?>">
                                <span class="icon-trash" aria-hidden="true"></span>
                                <span class="visually-hidden"><?php echo Text::_('COM_DISCIPLINECOACH_METADATA_DELETE'); ?></span>
                            </button>
                            <?php echo HTMLHelper::_('form.token'); ?>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php endif; ?>

    <section class="dc-metadata-item">
        <h2><?php echo Text::_('COM_DISCIPLINECOACH_METADATA_MATERIAL_ADD'); ?></h2>
        <form action="<?php echo htmlspecialchars($createAction, ENT_QUOTES, 'UTF-8'); ?>" method="post" enctype="multipart/form-data">
            <input type="hidden" name="discipline_id" value="<?php echo $disciplineId; ?>">
            <?php foreach ($this->languages as $language => $languageTitle) : ?>
            <label class="form-label" for="new-material-<?php echo htmlspecialchars($language, ENT_QUOTES, 'UTF-8'); ?>">
                <?php echo htmlspecialchars($languageTitle . ' (' . $language . ')', ENT_QUOTES, 'UTF-8'); ?>
            </label>
            <input class="form-control mb-2" type="text" maxlength="255"
                id="new-material-<?php echo htmlspecialchars($language, ENT_QUOTES, 'UTF-8'); ?>"
                name="translations[<?php echo htmlspecialchars($language, ENT_QUOTES, 'UTF-8'); ?>]">
            <?php endforeach; ?>
            <label class="form-label" for="new-material-image">
                <?php echo Text::_('COM_DISCIPLINECOACH_MATERIAL_IMAGE_UPLOAD'); ?>
            </label>
            <input class="form-control mb-2" type="file" id="new-material-image" name="material_image"
                accept="image/jpeg,image/png,image/webp">
            <p class="form-text"><?php echo Text::_('COM_DISCIPLINECOACH_MATERIAL_IMAGE_DESCRIPTION'); ?></p>
            <button class="btn btn-primary" type="submit"><?php echo Text::_('COM_DISCIPLINECOACH_METADATA_MATERIAL_CREATE'); ?></button>
            <?php echo HTMLHelper::_('form.token'); ?>
        </form>
    </section>
</div>
