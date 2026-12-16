<?php
/**
 * ========================================================================
 * DisciplineCoach
 * Joomla 6 Component
 * ========================================================================
 *
 * File        : ExerciseTable.php
 * Path        : site/src/Table/ExerciseTable.php
 * Purpose     : Represents an exercise database record and provides the
 *               Joomla table integration required for exercise tags.
 *
 * Author      : Frits van Leeuwen
 * Created     : 2026-12-06
 * Modified    : 2026-12-07
 * Version     : 0.2.0
 *
 * Copyright   : Copyright (C) 2026 Frits van Leeuwen
 * License     : GNU General Public License version 2 or later
 *
 * ========================================================================
 */

namespace Fvl\Component\DisciplineCoach\Site\Table;

defined('_JEXEC') or die;

use Joomla\CMS\Tag\TaggableTableInterface;
use Joomla\CMS\Tag\TaggableTableTrait;
use Joomla\CMS\Table\Table;
use Joomla\Database\DatabaseInterface;
use Joomla\Event\DispatcherInterface;

/**
 * Table class for one exercise.
 *
 * The table contains the language-neutral exercise data. Translatable
 * exercise content remains stored separately in #__dc_exercises_lang.
 *
 * Joomla uses the type alias com_disciplinecoach.exercise when linking
 * tags to an exercise.
 */
class ExerciseTable extends Table implements TaggableTableInterface
{
    use TaggableTableTrait;

    /**
     * Joomla content type alias used for tags.
     *
     * The property must remain public and untyped because the parent
     * Joomla Table class declares this property as public and untyped.
     *
     * @var string
     */
    public $typeAlias = 'com_disciplinecoach.exercise';

    /**
     * Creates the exercise table instance.
     *
     * @param DatabaseInterface   $database   Database connector.
     * @param DispatcherInterface $dispatcher Event dispatcher.
     */
    public function __construct(
        DatabaseInterface $database,
        ?DispatcherInterface $dispatcher = null
    ) {
        parent::__construct(
            '#__dc_exercises',
            'id',
            $database,
            $dispatcher
        );
    }

    /**
     * Returns the Joomla content type alias for exercise tags.
     *
     * @return string
     */
    public function getTypeAlias(): string
    {
        return $this->typeAlias;
    }

    /**
     * Checks and normalises the exercise record before storage.
     *
     * @return bool
     */
    public function check(): bool
    {
        $this->id = (int) ($this->id ?? 0);

        $this->discipline_id = (int) (
            $this->discipline_id ?? 0
        );

        $this->created_by = (int) (
            $this->created_by ?? 0
        );

        $this->modified_by = (int) (
            $this->modified_by ?? 0
        );

        $this->checked_out = (int) (
            $this->checked_out ?? 0
        );

        $this->published = (int) (
            $this->published ?? 0
        );

        if ($this->discipline_id <= 0) {
            $this->setError(
                'An exercise must belong to a discipline.'
            );

            return false;
        }

        if ($this->created_by <= 0) {
            $this->setError(
                'An exercise must have a trainer.'
            );

            return false;
        }

        if (!in_array($this->published, [-2, 0, 1], true)) {
            $this->published = 0;
        }

        if (
            $this->duration === ''
            || $this->duration === null
        ) {
            $this->duration = null;
        } else {
            $this->duration = (int) $this->duration;

            if ($this->duration <= 0) {
                $this->duration = null;
            }
        }

        $this->image = trim(
            (string) ($this->image ?? '')
        );

        return parent::check();
    }
}
