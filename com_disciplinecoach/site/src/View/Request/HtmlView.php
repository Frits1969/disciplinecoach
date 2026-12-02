<?php
/**
 * ========================================================================
 * DisciplineCoach
 * Joomla 6 Component
 * ========================================================================
 *
 * File        : HtmlView.php
 * Path        : site/src/View/Request/HtmlView.php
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

namespace Fvl\Component\DisciplineCoach\Site\View\Request;

defined('_JEXEC') or die;

use Joomla\CMS\MVC\View\HtmlView as BaseHtmlView;

/**
 * Frontend discipline request view.
 */
class HtmlView extends BaseHtmlView
{
    /**
     * Displays the discipline request form.
     *
     * @param string|null $tpl Optional template name.
     *
     * @return void
     */
    public function display($tpl = null): void
    {
        parent::display($tpl);
    }
}
