<?php
/**
 * ========================================================================
 * DisciplineCoach
 * Joomla 6 Component
 * ========================================================================
 *
 * File        : DisciplineCoachComponent.php
 * Path        : administartor/src/Extension
 * Purpose     : Main component class.
 *               Connects DisciplineCoach with the Joomla application
 *               and provides component initialization.
 *
 * Author      : Frits van Leeuwen
 * Created     : 2026-10-28
 * Modified    : 2026-10-31
 * Version     : 0.1.2
 *
 * Copyright   : Copyright (C) 2026 Frits van Leeuwen
 * License     : GNU General Public License version 2 or later
 *
 * ========================================================================
 */

namespace Fvl\Component\DisciplineCoach\Administrator\Extension;

defined('_JEXEC') or die;

use Joomla\CMS\Association\AssociationServiceInterface;
use Joomla\CMS\Association\AssociationServiceTrait;
use Joomla\CMS\Component\Router\RouterServiceInterface;
use Joomla\CMS\Component\Router\RouterServiceTrait;
use Joomla\CMS\Extension\MVCComponent;

/**
 * DisciplineCoach component class.
 * Extends MVCComponent, implementing AssociationServiceInterface and
 * RouterServiceInterface for frontend multilingual routing.
 */
final class DisciplineCoachComponent extends MVCComponent implements
    AssociationServiceInterface,
    RouterServiceInterface
{
    use AssociationServiceTrait;
    use RouterServiceTrait;
}
