<?php
/**
 * ========================================================================
 * DisciplineCoach
 * Joomla 6 Component
 * ========================================================================
 *
 * File        : RequestsModel.php
 * Path        : administrator/src/Model/RequestsModel.php
 * Purpose     : Provides the administrator overview of discipline requests.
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
namespace Fvl\Component\DisciplineCoach\Administrator\Model;

defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\CMS\MVC\Model\ListModel;

class RequestsModel extends ListModel
{
    public function getItems(): array
    {
        $database = Factory::getContainer()->get('DatabaseDriver');

        $query = $database->getQuery(true)
            ->select('*')
            ->from(
                $database->quoteName(
                    '#__dc_discipline_requests'
                )
            );

        $database->setQuery($query);

        return (array) $database->loadObjectList();
    }
}
