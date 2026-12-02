<?php
/**
 * ========================================================================
 * DisciplineCoach
 * Joomla 6 Component
 * ========================================================================
 *
 * File        : default.php
 * Path        : administrator/tmpl/requests/default.php
 * Purpose     : Displays the administrator overview of discipline requests.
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

use Joomla\CMS\Language\Text;

?>

<div class="container-fluid">

    <div class="dc-requests-header">

        <h1>
            <?php echo Text::_('COM_DISCIPLINECOACH_REQUESTS'); ?>
        </h1>

        <p>
            <?php echo Text::_('COM_DISCIPLINECOACH_REQUESTS_DESC'); ?>
        </p>

    </div>

    <div class="card">

        <div class="card-body">

            <?php if (empty($this->items)) : ?>

            <p>
                <?php echo Text::_('COM_DISCIPLINECOACH_NO_REQUESTS_FOUND'); ?>
            </p>

            <?php else : ?>

            <table class="table table-striped">

                <thead>

                    <tr>
                        <th>ID</th>
                        <th><?php echo Text::_('COM_DISCIPLINECOACH_DISCIPLINE'); ?></th>
                        <th><?php echo Text::_('COM_DISCIPLINECOACH_MODERATOR'); ?></th>
                        <th><?php echo Text::_('COM_DISCIPLINECOACH_STATUS'); ?></th>
                        <th><?php echo Text::_('COM_DISCIPLINECOACH_REQUESTED'); ?></th>
                    </tr>

                </thead>

                <tbody>

                    <?php foreach ($this->items as $item) : ?>

                    <?php
                    $rowClass = 'dc-row-clickable';

                    if (($item->status ?? '') === 'rejected')
                    {
                        $rowClass .= ' dc-request-rejected';
                    }

                    if (($item->status ?? '') === 'approved')
                    {
                        $rowClass .= ' dc-request-approved';
                    }
                    ?>
                    <tr class="<?php echo $rowClass; ?>"
                        onclick="window.location='index.php?option=com_disciplinecoach&view=request&layout=edit&id=<?php echo (int) $item->id; ?>';">

                        <td>
                            <?php echo (int) $item->id; ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($item->discipline_name); ?>
                        </td>

                        <td>
                            <?php echo (int) $item->wants_moderator === 1 ? 'Ja' : 'Nee'; ?>
                        </td>

                        <td>
                            <?php

                            $status = match ($item->status)
                            {
                                'pending'  => Text::_('COM_DISCIPLINECOACH_STATUS_PENDING'),
                                'approved' => Text::_('COM_DISCIPLINECOACH_STATUS_APPROVED'),
                                'rejected' => Text::_('COM_DISCIPLINECOACH_STATUS_REJECTED'),
                                default    => $item->status,
                            };

                            echo htmlspecialchars($status);

                            ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($item->requested); ?>
                        </td>

                    </tr>

                    <?php endforeach; ?>

                </tbody>

            </table>

            <?php endif; ?>

        </div>

    </div>

</div>
