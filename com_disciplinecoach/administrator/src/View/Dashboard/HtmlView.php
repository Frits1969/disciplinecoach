<?php
/**
 * ========================================================================
 * DisciplineCoach
 * Joomla 6 Component
 * ========================================================================
 *
 * File        : HtmlView.php
 * Path        : administrator/src/View/Dashboard/HtmlView.php
 * Purpose     : Dashboard view for the admin side of the component.
 *
 * Author      : Frits van Leeuwen
 * Created     : 2026-10-29
 * Modified    : 2026-12-02
 * Version     : 0.1.7
 *
 * Copyright   : Copyright (C) 2026 Frits van Leeuwen
 * License     : GNU General Public License version 2 or later
 *
 * ========================================================================
 */

namespace Fvl\Component\DisciplineCoach\Administrator\View\Dashboard;

defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\CMS\MVC\View\HtmlView as BaseHtmlView;
use Joomla\CMS\Toolbar\ToolbarHelper;
use Joomla\CMS\Language\Text;

/**
 * Dashboard HTML View.
 */
class HtmlView extends BaseHtmlView
{
    protected int $disciplineCount = 0;
    protected int $membershipCount = 0;
    protected int $requestCount = 0;

    protected function addToolbar(): void
    {
        ToolbarHelper::title(
            Text::_('COM_DISCIPLINECOACH_COMPONENT_TITLE'),
            'users'
        );
    }

    /**
     * Displays the view.
     *
     * @param string|null $tpl Optional template name.
     */
    public function display($tpl = null): void
    {
        $document = Factory::getApplication()->getDocument();
        $db = Factory::getContainer()->get( \Joomla\Database\DatabaseInterface::class );

        $query = $db->createQuery()
            ->select('COUNT(*)')
            ->from(
                $db->quoteName('#__dc_disciplines')
            );

        $db->setQuery($query);

        $this->disciplineCount = (int) $db->loadResult();

        $query = $db->createQuery()
            ->select('COUNT(*)')
            ->from(
                $db->quoteName('#__dc_discipline_memberships')
            );

        $db->setQuery($query);

        $this->membershipCount = (int) $db->loadResult();

        $statusValue = 'pending';

        $query = $db->createQuery()
            ->select('COUNT(*)')
            ->from(
                $db->quoteName('#__dc_discipline_requests')
            )
            ->where(
                $db->quoteName('status')
                . ' = :status'
            );

        $query->bind(
            ':status',
            $statusValue
        );

        $db->setQuery($query);

        $this->requestCount = (int) $db->loadResult();

        $document->addStyleSheet(
            '/media/com_disciplinecoach/css/dashboard.css'
        );

        $this->addToolbar();

        parent::display($tpl);
    }
}
