<?php
/**
 * ========================================================================
 * DisciplineCoach
 * Joomla 6 Component
 * ========================================================================
 *
 * File        : RequestModel.php
 * Path        : administrator/src/Model/RequestModel.php
 * Purpose     : Model for a single discipline request in the administrator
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

namespace Fvl\Component\DisciplineCoach\Administrator\Model;

defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\CMS\MVC\Model\BaseModel;
use Joomla\Database\DatabaseInterface;
use Joomla\Database\ParameterType;

/**
 * Model for a single discipline request.
 */
class RequestModel extends BaseModel
{
    /**
     * Returns the request record for the given ID.
     *
     * @param int $id Request ID.
     *
     * @return object|null
     */
    public function getItem(int $id = 0): ?object
    {
        if ($id <= 0)
        {
            $id = (int) Factory::getApplication()
                ->getInput()
                ->getInt('id', 0);
        }

        if ($id <= 0) {
            return null;
        }

        /** @var DatabaseInterface $db */
        $db = Factory::getContainer()->get(DatabaseInterface::class);

        $query = $db->createQuery()
            ->select(
                [
                    'request.*',
                    'user.username',
                    'user.name'
                ]
            )
            ->from(
                $db->quoteName(
                    '#__dc_discipline_requests',
                    'request'
                )
           )
           ->leftJoin(
                $db->quoteName(
                    '#__users',
                    'user'
                )
                . ' ON '
                . $db->quoteName('user.id')
                . ' = '
                . $db->quoteName('request.user_id')
            )
            ->where(
                $db->quoteName('request.id')
                . ' = :id'
            )
            ->bind(
                ':id',
                $id,
                ParameterType::INTEGER
            );

        $db->setQuery($query);

        return $db->loadObject() ?: null;
    }

    /**
     * Updates the status of a request.
     *
     * @param int    $id     Request ID.
     * @param string $status New status.
     *
     * @return bool
     */
    public function setStatus(int $id, string $status): bool
    {
        /** @var DatabaseInterface $db */
        $db = Factory::getContainer()->get(DatabaseInterface::class);

        $processedBy = (int) Factory::getApplication()
            ->getIdentity()
            ->id;

        $processed = Factory::getDate()->toSql();

        $query = $db->createQuery()
            ->update(
                $db->quoteName(
                    '#__dc_discipline_requests'
                )
            )
            ->set(
                $db->quoteName('status')
                . ' = :status'
            )
            ->set(
                $db->quoteName('processed')
                . ' = :processed'
            )
            ->set(
                $db->quoteName('processed_by')
                . ' = :processed_by'
            )
            ->where(
                $db->quoteName('id')
                . ' = :id'
            )
            ->bind(
                ':status',
                $status,
                ParameterType::STRING
            )
            ->bind(
                ':processed',
                $processed,
                ParameterType::STRING
            )
            ->bind(
                ':processed_by',
                $processedBy,
                ParameterType::INTEGER
            )
            ->bind(
                ':id',
                $id,
                ParameterType::INTEGER
            );

        $db->setQuery($query);
        $db->execute();

        return true;
    }
}
