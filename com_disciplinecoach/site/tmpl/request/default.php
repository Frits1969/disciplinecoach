<?php
/**
 * ========================================================================
 * DisciplineCoach
 * Joomla 6 Component
 * ========================================================================
 *
 * File        : default.php
 * Path        : site/tmpl/request/default.php
 * Purpose     : Displays the frontend discipline request form.
 *
 * Author      : Frits van Leeuwen
 * Created     : 2026-11-29
 * Modified    : 2026-11-29
 * Version     : 0.1.6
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

$input     = Factory::getApplication()->getInput();
$itemId    = $input->getInt('Itemid', 0);
$actionUrl = 'index.php?option=com_disciplinecoach&task=request.save';
$cancelUrl = 'index.php?option=com_disciplinecoach&view=disciplines';

if ($itemId > 0) {
    $actionUrl .= '&Itemid=' . $itemId;
    $cancelUrl .= '&Itemid=' . $itemId;
}
?>

<div class="container">

    <div class="card">

        <div class="card-header">

            <h1>
                <?php echo Text::_('COM_DISCIPLINECOACH_REQUEST_DISCIPLINE'); ?>
            </h1>

        </div>

        <div class="card-body">

            <form id="discipline-request-form" action="<?php echo Route::_($actionUrl); ?>" method="post">

                <div class="mb-3">

                    <label class="form-label" for="discipline_name">
                        <?php echo Text::_('COM_DISCIPLINECOACH_DISCIPLINE_NAME'); ?>
                    </label>

                    <input type="text" id="discipline_name" name="discipline_name" class="form-control" required>

                </div>

                <div class="mb-3">

                    <label class="form-label" for="request_text">
                        <?php echo Text::_('COM_DISCIPLINECOACH_REQUEST_TEXT'); ?>
                    </label>

                    <textarea id="request_text" name="request_text" class="form-control" rows="5"></textarea>

                </div>

                <div class="mb-3 form-check">

                    <input type="checkbox" id="wants_moderator" name="wants_moderator" value="1"
                        class="form-check-input">

                    <label class="form-check-label" for="wants_moderator">
                        <?php echo Text::_('COM_DISCIPLINECOACH_WANTS_MODERATOR'); ?>
                    </label>

                </div>

                <input type="hidden" name="task" value="request.save">

                <?php if ($itemId > 0) : ?>
                    <input type="hidden" name="Itemid" value="<?php echo $itemId; ?>">
                <?php endif; ?>

                <?php echo HTMLHelper::_('form.token'); ?>

                <button type="submit" class="btn btn-primary">
                    <?php echo Text::_('COM_DISCIPLINECOACH_SUBMIT_REQUEST'); ?>
                </button>

                <a href="<?php echo Route::_($cancelUrl); ?>" class="btn btn-secondary ms-2">
                    <?php echo Text::_('JCANCEL'); ?>
                </a>

            </form>

        </div>

    </div>

</div>
