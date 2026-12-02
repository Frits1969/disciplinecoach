<?php
/**
 * ========================================================================
 * DisciplineCoach
 * Joomla 6 Component
 * ========================================================================
 *
 * File        : HtmlView.php
 * Path        : administrator/src/View/Requests/HtmlView.php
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

namespace Fvl\Component\DisciplineCoach\Administrator\View\Requests;

defined('_JEXEC') or die;

use Joomla\CMS\Language\Text;
use Joomla\CMS\MVC\View\HtmlView as BaseHtmlView;
use Joomla\CMS\Toolbar\ToolbarHelper;
use Joomla\CMS\Factory;
use Joomla\CMS\Uri\Uri;

/**
 * Requests administrator overview.
 */
class HtmlView extends BaseHtmlView
{
    /**
     * Requests displayed in the overview.
     *
     * @var array
     */
    protected array $items = [];

    /**
     * Displays the requests overview.
     *
     * @param string|null $tpl Optional template name.
     *
     * @return void
     */
    public function display($tpl = null): void
    {
        $this->items = $this->get('Items');

        Factory::getApplication()
            ->getDocument()
            ->addStyleSheet(
                Uri::root(true)
                . '/media/com_disciplinecoach/css/requests.css'
            );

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
            Text::_('COM_DISCIPLINECOACH_COMPONENT_TITLE'),
            'users'
        );
    }
}
