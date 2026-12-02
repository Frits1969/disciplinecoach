<?php
/**
 * ========================================================================
 * DisciplineCoach
 * Joomla 6 Component
 * ========================================================================
 *
 * File        : HtmlView.php
 * Path        : administrator/src/View/Request/HtmlView.php
 * Purpose     : Displays a single discipline request in the administrator
 *               application.
 *
 * Author      : Frits van Leeuwen
 * Created     : 2026-11-30
 * Modified    : 2026-12-01
 * Version     : 0.1.6
 *
 * Copyright   : Copyright (C) 2026 Frits van Leeuwen
 * License     : GNU General Public License version 2 or later
 *
 * ========================================================================
 */

namespace Fvl\Component\DisciplineCoach\Administrator\View\Request;

defined('_JEXEC') or die;

use Joomla\CMS\Language\Text;
use Joomla\CMS\MVC\View\HtmlView as BaseHtmlView;
use Joomla\CMS\Toolbar\ToolbarHelper;
use RuntimeException;

/**
 * Administrator view for a single discipline request.
 */
class HtmlView extends BaseHtmlView
{
    /**
     * Request record.
     *
     * @var object|null
     */
    protected ?object $item = null;

    /**
     * Displays the request details page.
     *
     * @param string|null $tpl Optional template name.
     *
     * @return void
     *
     * @throws RuntimeException
     */
    public function display($tpl = null): void
    {
        $this->item = $this->get('Item');

        $errors = $this->get('Errors');

        if (!empty($errors))
        {
            throw new RuntimeException(
                implode(PHP_EOL, $errors)
            );
        }

        $this->addToolbar();

        parent::display($tpl);
    }

    /**
     * Builds the administrator toolbar.
     *
     * @return void
     */
    protected function addToolbar(): void
    {
        ToolbarHelper::title(
            Text::_('COM_DISCIPLINECOACH_REQUEST'),
            'comments'
        );

        if (($this->item->status ?? '') === 'pending')
        {
            ToolbarHelper::custom(
                'request.approve',
                'publish',
                '',
                'COM_DISCIPLINECOACH_APPROVE',
                false
            );

            ToolbarHelper::custom(
                'request.reject',
                'unpublish',
                '',
                'COM_DISCIPLINECOACH_REJECT',
                false
            );
        }
        else
        {
            ToolbarHelper::custom(
                'request.pending',
                'refresh',
                '',
                'COM_DISCIPLINECOACH_RETURN_TO_PENDING',
                false
            );
        }

        ToolbarHelper::back(
            'JTOOLBAR_BACK',
            'index.php?option=com_disciplinecoach&view=requests'
        );


    }
}
