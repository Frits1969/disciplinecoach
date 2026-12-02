<?php
/**
 * ========================================================================
 * DisciplineCoach
 * Joomla 6 Component
 * ========================================================================
 *
 * File        : DisciplineModel.php
 * Path        : administrator/src/Model/DisciplineModel.php
 * Purpose     : Handles data operations for a single discipline.
 *               Supports loading, saving and validating discipline data.
 *
 * Author      : Frits van Leeuwen
 * Created     : 2026-11-05
 * Modified    : 2026-12-01
 * Version     : 0.1.6
 *
 * Copyright   : Copyright (C) 2026 Frits van Leeuwen
 * License     : GNU General Public License version 2 or later
 *
 * ========================================================================
 */

namespace Fvl\Component\DisciplineCoach\Administrator\Model;

defined('_JEXEC') or die;

use Joomla\CMS\MVC\Model\FormModel;
use Joomla\CMS\Factory;
use Joomla\Database\DatabaseInterface;
use Joomla\Database\ParameterType;

class DisciplineModel extends FormModel
{
    public function getForm($data = [], $loadData = true)
    {
        return $this->loadForm(
            'com_disciplinecoach.discipline',
            'discipline',
            [
                'control' => 'jform',
                'load_data' => $loadData
            ]
        );
    }

protected function loadFormData()
{
    $requestId = Factory::getApplication()
        ->getInput()
        ->getInt('request_id', 0);

    if ($requestId > 0)
    {
        $db = Factory::getContainer()
            ->get(\Joomla\Database\DatabaseInterface::class);

        $query = $db->createQuery()
            ->select('*')
            ->from(
                $db->quoteName(
                    '#__dc_discipline_requests'
                )
            )
            ->where(
                $db->quoteName('id')
                . ' = :id'
            )
            ->bind(
                ':id',
                $requestId,
                ParameterType::INTEGER
            );

        $db->setQuery($query);

        $request = $db->loadObject();

        if ($request)
        {
            return [
                'id' => 0,
                'title' => $request->discipline_name,
            ];
        }
    }

    return [];
}
}
