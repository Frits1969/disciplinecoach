<?php
/**
 * ========================================================================
 * DisciplineCoach
 * Joomla 6 Component
 * ========================================================================
 *
 * File        : ExercisesModel.php
 * Path        : site/src/Model/ExercisesModel.php
 * Purpose     : Loads the selected discipline and the exercises available
 *               to the current trainer for that discipline with language
 *               fallback support.
 *
 * Author      : Frits van Leeuwen
 * Created     : 2026-12-04
 * Modified    : 2026-12-12
 * Version     : 0.2.0
 *
 * Copyright   : Copyright (C) 2026 Frits van Leeuwen
 * License     : GNU General Public License version 2 or later
 *
 * ========================================================================
 */

namespace Fvl\Component\DisciplineCoach\Site\Model;

defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\CMS\MVC\Model\ListModel;
use Joomla\Database\DatabaseQuery;
use Joomla\Database\ParameterType;

/**
 * Model for the frontend exercises overview.
 *
 * Loads exercises and the selected discipline with active-language
 * priority and fallback to an available translation so switching
 * site language does not hide untranslated items.
 */
class ExercisesModel extends ListModel
{
    /**
     * Prepares the model state.
     *
     * The selected discipline is obtained from the discipline_id
     * request parameter.
     *
     * @param string $ordering  Default ordering.
     * @param string $direction Default ordering direction.
     *
     * @return void
     */
    protected function populateState(
        $ordering = 'exercise.created',
        $direction = 'DESC'
    ): void {
        $application  = Factory::getApplication();
        $disciplineId = $application
            ->getInput()
            ->getInt('discipline_id', 0);

        $this->setState(
            'filter.discipline_id',
            $disciplineId
        );

        parent::populateState(
            $ordering,
            $direction
        );
    }

    /**
     * Creates the query for the exercises overview.
     *
     * Returns exercises within the selected discipline that were either
     * created by the current trainer or are published, using the active
     * site language with fallback to an available translation.
     *
     * @return DatabaseQuery
     */
    protected function getListQuery(): DatabaseQuery
    {
        $application = Factory::getApplication();
        $identity    = $application->getIdentity();
        $database    = $this->getDatabase();

        $userId = (int) ($identity->id ?? 0);

        $disciplineId = (int) $this->getState(
            'filter.discipline_id',
            0
        );

        $language        = $application->getLanguage()->getTag();
        $fallbackDefault = 'nl-NL';
        $trashed         = -2;
        $published       = 1;

        $langCol            = $database->quoteName('translation.language');
        $fallbackLangCol    = $database->quoteName('fallback_lang.language');
        $titleCol           = $database->quoteName('translation.title');
        $fallbackTitleCol   = $database->quoteName('fallback_lang.title');
        $aliasCol           = $database->quoteName('translation.alias');
        $fallbackAliasCol   = $database->quoteName('fallback_lang.alias');
        $summaryCol         = $database->quoteName('translation.summary');
        $fallbackSummaryCol = $database->quoteName('fallback_lang.summary');
        $goalCol            = $database->quoteName('translation.goal');
        $fallbackGoalCol    = $database->quoteName('fallback_lang.goal');
        $materialsCol       = $database->quoteName('translation.materials');
        $fallbackMatCol     = $database->quoteName('fallback_lang.materials');
        $executionCol       = $database->quoteName('translation.execution');
        $fallbackExecCol    = $database->quoteName('fallback_lang.execution');
        $attentionCol       = $database->quoteName('translation.attention_points');
        $fallbackAttnCol    = $database->quoteName('fallback_lang.attention_points');

        $query = $database->createQuery();

        $query
            ->select(
                [
                    $database->quoteName('exercise.id'),
                    $database->quoteName('exercise.discipline_id'),
                    $database->quoteName('exercise.created_by'),
                    $database->quoteName('exercise.image'),
                    $database->quoteName('exercise.duration'),
                    $database->quoteName('exercise.published'),
                    $database->quoteName('exercise.created'),
                    $database->quoteName('exercise.modified'),
                    $database->quoteName('exercise.modified_by'),
                    $database->quoteName('exercise.checked_out'),
                    $database->quoteName('exercise.checked_out_time'),
                    'COALESCE(' . $langCol . ', ' . $fallbackLangCol . ') AS ' . $database->quoteName('language'),
                    'COALESCE(' . $titleCol . ', ' . $fallbackTitleCol . ') AS ' . $database->quoteName('title'),
                    'COALESCE(' . $aliasCol . ', ' . $fallbackAliasCol . ') AS ' . $database->quoteName('alias'),
                    'COALESCE(' . $summaryCol . ', ' . $fallbackSummaryCol . ') AS ' . $database->quoteName('summary'),
                    'COALESCE(' . $goalCol . ', ' . $fallbackGoalCol . ') AS ' . $database->quoteName('goal'),
                    'COALESCE(' . $materialsCol . ', ' . $fallbackMatCol . ') AS ' . $database->quoteName('materials'),
                    'COALESCE(' . $executionCol . ', ' . $fallbackExecCol . ') AS ' . $database->quoteName('execution'),
                    'COALESCE(' . $attentionCol . ', ' . $fallbackAttnCol . ') AS ' . $database->quoteName('attention_points'),
                ]
            )
            ->from(
                $database->quoteName('#__dc_exercises', 'exercise')
            )
            ->leftJoin(
                $database->quoteName('#__dc_exercises_lang', 'translation')
                . ' ON ' . $database->quoteName('translation.exercise_id') . ' = ' . $database->quoteName('exercise.id')
                . ' AND ' . $langCol . ' = :language'
            )
            ->leftJoin(
                $database->quoteName('#__dc_exercises_lang', 'fallback_lang')
                . ' ON ' . $database->quoteName('fallback_lang.exercise_id') . ' = ' . $database->quoteName('exercise.id')
                . ' AND ' . $database->quoteName('fallback_lang.id') . ' = ('
                    . 'SELECT ' . $database->quoteName('sub.id')
                    . ' FROM ' . $database->quoteName('#__dc_exercises_lang', 'sub')
                    . ' WHERE ' . $database->quoteName('sub.exercise_id') . ' = ' . $database->quoteName('exercise.id')
                    . ' ORDER BY CASE WHEN ' . $database->quoteName('sub.language') . ' = :fallback_default THEN 0 ELSE 1 END, '
                    . $database->quoteName('sub.id') . ' ASC'
                    . ' LIMIT 1'
                . ')'
            )
            ->where(
                $database->quoteName('exercise.discipline_id') . ' = :discipline_id'
            )
            ->where(
                $database->quoteName('exercise.published') . ' <> :trashed'
            )
            ->bind(':language', $language, ParameterType::STRING)
            ->bind(':fallback_default', $fallbackDefault, ParameterType::STRING)
            ->bind(':discipline_id', $disciplineId, ParameterType::INTEGER)
            ->bind(':trashed', $trashed, ParameterType::INTEGER);

        if ($userId > 0) {
            $query
                ->extendWhere(
                    'AND',
                    [
                        $database->quoteName('exercise.created_by') . ' = :created_by',
                        $database->quoteName('exercise.published') . ' = :published',
                    ],
                    'OR'
                )
                ->bind(':created_by', $userId, ParameterType::INTEGER)
                ->bind(':published', $published, ParameterType::INTEGER);
        } else {
            $query
                ->where(
                    $database->quoteName('exercise.published') . ' = :published'
                )
                ->bind(':published', $published, ParameterType::INTEGER);
        }

        $query->order(
            $database->quoteName('exercise.created') . ' DESC'
        );

        return $query;
    }

    /**
     * Returns the selected discipline when the current trainer has
     * a membership for that discipline.
     *
     * Loads the discipline title in the active site language with
     * fallback to an available translation.
     *
     * @return object|null
     */
    public function getDiscipline(): ?object
    {
        $application = Factory::getApplication();
        $identity    = $application->getIdentity();

        $userId = (int) ($identity->id ?? 0);

        $disciplineId = (int) $this->getState(
            'filter.discipline_id',
            0
        );

        if (
            $userId === 0
            || $disciplineId === 0
        ) {
            return null;
        }

        $language        = $application->getLanguage()->getTag();
        $fallbackDefault = 'nl-NL';
        $published       = 1;

        $langCol          = $this->getDatabase()->quoteName('translation.language');
        $fallbackLangCol  = $this->getDatabase()->quoteName('fallback_lang.language');
        $titleCol         = $this->getDatabase()->quoteName('translation.title');
        $fallbackTitleCol = $this->getDatabase()->quoteName('fallback_lang.title');
        $aliasCol         = $this->getDatabase()->quoteName('translation.alias');
        $fallbackAliasCol = $this->getDatabase()->quoteName('fallback_lang.alias');

        $database = $this->getDatabase();
        $query    = $database->createQuery();

        $query
            ->select(
                [
                    $database->quoteName('discipline.id'),
                    $database->quoteName('discipline.image'),
                    $database->quoteName('discipline.published'),
                    'COALESCE(' . $langCol . ', ' . $fallbackLangCol . ') AS ' . $database->quoteName('language'),
                    'COALESCE(' . $titleCol . ', ' . $fallbackTitleCol . ') AS ' . $database->quoteName('title'),
                    'COALESCE(' . $aliasCol . ', ' . $fallbackAliasCol . ') AS ' . $database->quoteName('alias'),
                    $database->quoteName('membership.id', 'membership_id'),
                    $database->quoteName('membership.is_moderator', 'is_moderator'),
                ]
            )
            ->from(
                $database->quoteName('#__dc_disciplines', 'discipline')
            )
            ->leftJoin(
                $database->quoteName('#__dc_disciplines_lang', 'translation')
                . ' ON ' . $database->quoteName('translation.discipline_id') . ' = ' . $database->quoteName('discipline.id')
                . ' AND ' . $langCol . ' = :language'
            )
            ->leftJoin(
                $database->quoteName('#__dc_disciplines_lang', 'fallback_lang')
                . ' ON ' . $database->quoteName('fallback_lang.discipline_id') . ' = ' . $database->quoteName('discipline.id')
                . ' AND ' . $database->quoteName('fallback_lang.id') . ' = ('
                    . 'SELECT ' . $database->quoteName('sub.id')
                    . ' FROM ' . $database->quoteName('#__dc_disciplines_lang', 'sub')
                    . ' WHERE ' . $database->quoteName('sub.discipline_id') . ' = ' . $database->quoteName('discipline.id')
                    . ' ORDER BY CASE WHEN ' . $database->quoteName('sub.language') . ' = :fallback_default THEN 0 ELSE 1 END, '
                    . $database->quoteName('sub.id') . ' ASC'
                    . ' LIMIT 1'
                . ')'
            )
            ->innerJoin(
                $database->quoteName('#__dc_discipline_memberships', 'membership')
                . ' ON ' . $database->quoteName('membership.discipline_id') . ' = ' . $database->quoteName('discipline.id')
                . ' AND ' . $database->quoteName('membership.user_id') . ' = :user_id'
            )
            ->where(
                $database->quoteName('discipline.id') . ' = :discipline_id'
            )
            ->where(
                $database->quoteName('discipline.published') . ' = :published'
            )
            ->bind(':language', $language, ParameterType::STRING)
            ->bind(':fallback_default', $fallbackDefault, ParameterType::STRING)
            ->bind(':user_id', $userId, ParameterType::INTEGER)
            ->bind(':discipline_id', $disciplineId, ParameterType::INTEGER)
            ->bind(':published', $published, ParameterType::INTEGER);

        $database->setQuery($query);

        $discipline = $database->loadObject();

        return $discipline ?: null;
    }

    /**
     * Checks whether the current trainer may access the selected
     * discipline.
     *
     * Access is granted only when the trainer is logged in and has
     * a membership for the published discipline.
     *
     * @return bool
     */
    public function canAccessDiscipline(): bool
    {
        return $this->getDiscipline() !== null;
    }
}
