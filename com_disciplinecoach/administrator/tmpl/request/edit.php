<?php
/**
 * DisciplineCoach
 *
 * File        : edit.php
 * Path        : administrator/tmpl/request/edit.php
 * Purpose     : Displays the administrator details of a discipline request.
 *
 * Author      : Frits van Leeuwen
 * Created     : 2026-11-30
 * Modified    : 2026-12-01
 * Version     : 0.1.6
 *
 * Copyright   : Copyright (C) 2026 Frits van Leeuwen
 * License     : GNU General Public License version 2 or later
 */

defined('_JEXEC') or die;

use Joomla\CMS\Language\Text;

?>

<form action="index.php?option=com_disciplinecoach" method="post" name="adminForm" id="adminForm">

    <div class="container-fluid">

        <div class="card mb-3">

            <div class="card-header">

                <h2>
                    <?php echo Text::_('COM_DISCIPLINECOACH_REQUEST'); ?>
                </h2>

            </div>

            <div class="card-body">

                <div class="row mb-3">

                    <div class="col-md-3">
                        <strong>
                            <?php echo Text::_('COM_DISCIPLINECOACH_DISCIPLINE'); ?>
                        </strong>
                    </div>

                    <div class="col-md-9">
                        <?php
                    echo htmlspecialchars(
                        (string) ($this->item->discipline_name ?? ''),
                        ENT_QUOTES,
                        'UTF-8'
                    );
                    ?>
                    </div>

                </div>

                <div class="row mb-3">

                    <div class="col-md-3">
                        <strong>
                            <?php echo Text::_('COM_DISCIPLINECOACH_TRAINER_ID'); ?>
                        </strong>
                    </div>

                    <div class="col-md-9">
                        <?php echo (int) ($this->item->user_id ?? 0); ?>
                    </div>

                </div>

                <div class="row mb-3">

                    <div class="col-md-3">
                        <strong>
                            <?php echo Text::_('COM_DISCIPLINECOACH_USERNAME'); ?>
                        </strong>
                    </div>

                    <div class="col-md-9">
                        <?php
                    echo htmlspecialchars(
                        (string) ($this->item->username ?? ''),
                        ENT_QUOTES,
                        'UTF-8'
                    );
                    ?>
                    </div>

                </div>

                <div class="row mb-3">

                    <div class="col-md-3">
                        <strong>
                            <?php echo Text::_('COM_DISCIPLINECOACH_NAME'); ?>
                        </strong>
                    </div>

                    <div class="col-md-9">
                        <?php
                    echo htmlspecialchars(
                        (string) ($this->item->name ?? ''),
                        ENT_QUOTES,
                        'UTF-8'
                    );
                    ?>
                    </div>

                </div>

                <div class="row mb-3">

                    <div class="col-md-3">
                        <strong>
                            <?php echo Text::_('COM_DISCIPLINECOACH_STATUS'); ?>
                        </strong>
                    </div>

                    <div class="col-md-9">
                        <?php
                        $status = match ($this->item->status ?? '')
                        {
                            'pending'  => Text::_('COM_DISCIPLINECOACH_STATUS_PENDING'),
                            'approved' => Text::_('COM_DISCIPLINECOACH_STATUS_APPROVED'),
                            'rejected' => Text::_('COM_DISCIPLINECOACH_STATUS_REJECTED'),
                            default    => (string) ($this->item->status ?? ''),
                        };

                        echo $status;
                    ?>

                    </div>

                </div>

                <div class="row mb-3">

                    <div class="col-md-3">
                        <strong>
                            <?php echo Text::_('COM_DISCIPLINECOACH_REQUESTED'); ?>
                        </strong>
                    </div>

                    <div class="col-md-9">
                        <?php
                    echo htmlspecialchars(
                        (string) ($this->item->requested ?? ''),
                        ENT_QUOTES,
                        'UTF-8'
                    );
                    ?>
                    </div>

                </div>

                <div class="row mb-3">

                    <div class="col-md-3">
                        <strong>
                            <?php echo Text::_('COM_DISCIPLINECOACH_WANTS_MODERATOR'); ?>
                        </strong>
                    </div>

                    <div class="col-md-9">
                        <?php
                    echo ((int) ($this->item->wants_moderator ?? 0) === 1)
                        ? Text::_('JYES')
                        : Text::_('JNO');
                    ?>
                    </div>

                </div>

                <div class="row">

                    <div class="col-md-3">
                        <strong>
                            <?php echo Text::_('COM_DISCIPLINECOACH_REQUEST_TEXT'); ?>
                        </strong>
                    </div>

                    <div class="col-md-9">
                        <?php
                    echo nl2br(
                        htmlspecialchars(
                            (string) ($this->item->request_text ?? ''),
                            ENT_QUOTES,
                            'UTF-8'
                        )
                    );
                    ?>
                    </div>

                </div>

            </div>

        </div>

    </div>
    <input type="hidden" name="id" value="<?php echo (int) ($this->item->id ?? 0); ?>">

    <input type="hidden" name="task" value="">

    <?php echo \Joomla\CMS\HTML\HTMLHelper::_('form.token'); ?>

</form>
