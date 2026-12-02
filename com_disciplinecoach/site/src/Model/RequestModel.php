<?php
/**
 * ========================================================================
 * DisciplineCoach
 * Joomla 6 Component
 * ========================================================================
 *
 * File        : RequestModel.php
 * Path        : site/src/Model/RequestModel.php
 * Purpose     : Handles discipline requests submitted by trainers.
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

namespace Fvl\Component\DisciplineCoach\Site\Model;

defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\CMS\MVC\Model\BaseDatabaseModel;
use Joomla\Database\ParameterType;

/**
 * Discipline Request model.
 */
class RequestModel extends BaseDatabaseModel
{
    /**
     * Saves a discipline request.
     *
     * @param array $data Request data.
     *
     * @return bool
     */
    public function saveRequest(array $data): bool
    {
        $database = Factory::getContainer()->get(
            'DatabaseDriver'
        );

        $object = (object) [
            'user_id'         => (int) $data['user_id'],
            'discipline_name' => (string) $data['discipline_name'],
            'request_text'    => (string) $data['request_text'],
            'wants_moderator' => (int) $data['wants_moderator'],
            'status'          => 'pending',
            'requested'       => Factory::getDate()->toSql(),
        ];

        return $database->insertObject(
            '#__dc_discipline_requests',
            $object
        );
    }

    /**
     * Retrieves pending discipline requests for a user.
     *
     * @param int $userId The user ID.
     *
     * @return array
     */
    public function getPendingRequests(int $userId): array
    {
        $database = Factory::getContainer()->get(
            'DatabaseDriver'
        );

        $query = $database->createQuery()
            ->select('*')
            ->from(
                $database->quoteName('#__dc_discipline_requests')
            )
            ->where(
                $database->quoteName('user_id') . ' = :userId'
            )
            ->where(
                $database->quoteName('status') . ' = ' . $database->quote('pending')
            )
            ->bind(':userId', $userId, ParameterType::INTEGER)
            ->order(
                $database->quoteName('requested') . ' DESC'
            );

        return (array) $database->setQuery($query)->loadObjectList();
    }
}
