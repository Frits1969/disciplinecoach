<?php
/**
 * ========================================================================
 * DisciplineCoach
 * Joomla 6 Component
 * ========================================================================
 *
 * File        : AssociationsHelper.php
 * Path        : administrator/src/Helper/AssociationsHelper.php
 * Purpose     : Implements Joomla's AssociationExtensionInterface for
 *               DisciplineCoach so frontend language switching preserves
 *               the active exercise route across languages.
 *
 * Author      : Frits van Leeuwen
 * Created     : 2026-12-16
 * Modified    : 2026-12-16
 * Version     : 0.2.0
 *
 * Copyright   : Copyright (C) 2026 Frits van Leeuwen
 * License     : GNU General Public License version 2 or later
 *
 * ========================================================================
 */

namespace Fvl\Component\DisciplineCoach\Administrator\Helper;

defined('_JEXEC') or die;

use Fvl\Component\DisciplineCoach\Site\Helper\AssociationHelper;
use Joomla\CMS\Association\AssociationExtensionHelper;

/**
 * Administrator associations bridge for DisciplineCoach.
 */
class AssociationsHelper extends AssociationExtensionHelper
{
    /**
     * Extension name.
     *
     * @var string
     */
    protected $extension = 'com_disciplinecoach';

    /**
     * Supported item types for backend com_associations UI.
     *
     * Exercises share one ID across languages via #__dc_exercises_lang, so no
     * manual item-to-item mapping in com_associations is needed.
     *
     * @var array
     */
    protected $itemTypes = [];

    /**
     * Whether com_associations backend linking UI should list this component.
     *
     * @var bool
     */
    protected $associationsSupport = false;

    /**
     * Returns frontend association links for the requested or current item.
     *
     * @param int         $id   Item ID.
     * @param string|null $view View name.
     *
     * @return array<string, string>
     */
    public function getAssociationsForItem($id = 0, $view = null): array
    {
        return AssociationHelper::getAssociations((int) $id, $view);
    }
}
