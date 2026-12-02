<?php
/**
 * ========================================================================
 * DisciplineCoach
 * Joomla 6 Component
 * ========================================================================
 *
 * File        : RequestTable.php
 * Path        : administrator/src/Table/RequestTable.php
 * Purpose     : Provides access to discipline request records in the
 *               discipline requests table.
 *
 * Author      : Frits van Leeuwen
 * Created     : 2026-11-30
 * Modified    : 2026-11-30
 * Version     : 0.1.6
 *
 * Copyright   : Copyright (C) 2026 Frits van Leeuwen
 * License     : GNU General Public License version 2 or later
 *
 * ========================================================================
 */

namespace Fvl\Component\DisciplineCoach\Administrator\Table;

defined('_JEXEC') or die;

use Joomla\CMS\Table\Table;
use Joomla\Database\DatabaseDriver;

/**
 * Table class for discipline requests.
 */
class RequestTable extends Table
{
    /**
     * Constructor.
     *
     * @param DatabaseDriver $db Database connector object.
     */
    public function __construct(DatabaseDriver $db)
    {
        parent::__construct(
            '#__dc_discipline_requests',
            'id',
            $db
        );
    }
}
