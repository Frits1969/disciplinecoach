<?php
/**
 * ========================================================================
 * DisciplineCoach
 * Joomla 6 Component
 * ========================================================================
 *
 * File        : ExerciseController.php
 * Path        : site/src/Controller/ExerciseController.php
 * Purpose     : Handles saving, deleting and cancelling exercises entered by
 *               trainers or discipline moderators through the frontend
 *               exercise views.
 *
 * Author      : Frits van Leeuwen
 * Created     : 2026-12-06
 * Modified    : 2026-12-17
 * Version     : 0.2.1
 *
 * Copyright   : Copyright (C) 2026 Frits van Leeuwen
 * License     : GNU General Public License version 2 or later
 *
 * ========================================================================
 */

namespace Fvl\Component\DisciplineCoach\Site\Controller;

defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\CMS\Language\Text;
use Joomla\CMS\MVC\Controller\BaseController;
use Joomla\CMS\Router\Route;
use RuntimeException;
use Throwable;

/**
 * Controller for creating, editing, deleting and cancelling frontend exercises.
 *
 * The controller processes submitted exercise forms and delete requests,
 * delegates validation, persistence and deletion to ExerciseModel and
 * redirects the user to the appropriate view.
 */
class ExerciseController extends BaseController
{
    /**
     * User-state key for temporarily storing submitted form data.
     *
     * @var string
     */
    protected string $formDataContext =
        'com_disciplinecoach.edit.exercise.data';

    /**
     * Saves an exercise submitted through the frontend form.
     *
     * Delegates validation and saving directly to ExerciseModel so
     * multi-language translations, tags and materials are preserved.
     *
     * @param bool $stayOnForm Whether to stay on the edit form after saving.
     *
     * @return void
     */
    public function save(
        bool $stayOnForm = false
    ): void {
        $this->checkToken();

        $application = Factory::getApplication();
        $identity    = $application->getIdentity();

        if ((int) ($identity->id ?? 0) === 0) {
            throw new RuntimeException(
                Text::_('COM_DISCIPLINECOACH_LOGIN_REQUIRED'),
                403
            );
        }

        $input = $application->getInput();

        $submittedData = $input->post->get(
            'jform',
            [],
            'array'
        );

        $disciplineId = (int) (
            $submittedData['discipline_id']
            ?? $input->getInt('discipline_id', 0)
        );

        $exerciseId = (int) (
            $submittedData['id']
            ?? $input->getInt('id', 0)
        );

        $model = $this->getModel(
            'Exercise',
            'Site'
        );

        if ($model === null) {
            throw new RuntimeException(
                Text::_('COM_DISCIPLINECOACH_MODEL_NOT_FOUND'),
                500
            );
        }

        try {
            $savedExerciseId = $model->save(
                $submittedData
            );

            $application->setUserState(
                $this->formDataContext,
                null
            );

            $savedExercise = $model->getItem(
                $savedExerciseId
            );

            if ($savedExercise !== null && (int) ($savedExercise->discipline_id ?? 0) > 0) {
                $disciplineId = (int) $savedExercise->discipline_id;
            }

            if ($stayOnForm) {
                $this->setRedirect(
                    $this->getEditUrl(
                        $disciplineId,
                        $savedExerciseId
                    ),
                    Text::_(
                        'COM_DISCIPLINECOACH_EXERCISE_SAVED'
                    ),
                    'message'
                );

                return;
            }

            $this->setRedirect(
                $this->getExercisesUrl(
                    $disciplineId
                ),
                Text::_(
                    'COM_DISCIPLINECOACH_EXERCISE_SAVED'
                ),
                'message'
            );
        } catch (Throwable $exception) {
            $application->setUserState(
                $this->formDataContext,
                $submittedData
            );

            $message = trim(
                $exception->getMessage()
            );

            if ($message === '') {
                $message = Text::_(
                    'COM_DISCIPLINECOACH_EXERCISE_SAVE_FAILED'
                );
            }

            $application->enqueueMessage(
                $message,
                'error'
            );

            $this->setRedirect(
                $this->getEditUrl(
                    $disciplineId,
                    $exerciseId
                )
            );
        }
    }

    /**
     * Saves an exercise and keeps the trainer on the edit form.
     *
     * @return void
     */
    public function apply(): void
    {
        $this->save(true);
    }

    /**
     * Deletes an exercise when permitted for the current user.
     *
     * @return void
     */
    public function delete(): void
    {
        $this->checkToken();

        $application = Factory::getApplication();
        $identity    = $application->getIdentity();

        if ((int) ($identity->id ?? 0) === 0) {
            throw new RuntimeException(
                Text::_('COM_DISCIPLINECOACH_LOGIN_REQUIRED'),
                403
            );
        }

        $input = $application->getInput();

        $submittedData = $input->post->get(
            'jform',
            [],
            'array'
        );

        $cid = $input->post->get(
            'cid',
            [],
            'array'
        );

        $cidExerciseId = 0;

        if (!empty($cid)) {
            $cidExerciseId = (int) reset($cid);
        }

        $exerciseId = (int) (
            $submittedData['id']
            ?? $input->getInt('id', 0)
            ?: $cidExerciseId
        );

        $disciplineId = (int) (
            $submittedData['discipline_id']
            ?? $input->getInt('discipline_id', 0)
        );

        $model = $this->getModel(
            'Exercise',
            'Site'
        );

        if ($model === null) {
            throw new RuntimeException(
                Text::_('COM_DISCIPLINECOACH_MODEL_NOT_FOUND'),
                500
            );
        }

        if ($disciplineId <= 0 && $exerciseId > 0) {
            $existingItem = $model->getItem($exerciseId);

            if ($existingItem !== null) {
                $disciplineId = (int) ($existingItem->discipline_id ?? 0);
            }
        }

        try {
            $model->delete($exerciseId);

            $application->setUserState(
                $this->formDataContext,
                null
            );

            $this->setRedirect(
                $this->getExercisesUrl($disciplineId),
                Text::_('COM_DISCIPLINECOACH_EXERCISE_DELETED'),
                'message'
            );
        } catch (Throwable $exception) {
            $message = trim($exception->getMessage());

            if ($message === '') {
                $message = Text::_('COM_DISCIPLINECOACH_EXERCISE_DELETE_FAILED');
            }

            $application->enqueueMessage(
                $message,
                'error'
            );

            if ($exerciseId > 0) {
                $this->setRedirect(
                    $this->getDetailUrl($disciplineId, $exerciseId)
                );

                return;
            }

            $this->setRedirect(
                $this->getExercisesUrl($disciplineId)
            );
        }
    }

    /**
     * Cancels editing an exercise.
     *
     * Unsaved form data is removed from the session and the trainer
     * is redirected to the exercises overview for the discipline.
     *
     * @return void
     */
    public function cancel(): void
    {
        $this->checkToken();

        $application = Factory::getApplication();
        $input       = $application->getInput();

        $submittedData = $input->post->get(
            'jform',
            [],
            'array'
        );

        $disciplineId = (int) (
            $submittedData['discipline_id']
            ?? $input->getInt('discipline_id', 0)
        );

        $exerciseId = (int) (
            $submittedData['id']
            ?? $input->getInt('id', 0)
        );

        if (
            $disciplineId <= 0
            && $exerciseId > 0
        ) {
            $model = $this->getModel(
                'Exercise',
                'Site'
            );

            if ($model !== null) {
                $item = $model->getItem(
                    $exerciseId
                );

                if ($item !== null) {
                    $disciplineId = (int) $item->discipline_id;
                }
            }
        }

        $application->setUserState(
            $this->formDataContext,
            null
        );

        $this->setRedirect(
            $this->getExercisesUrl(
                $disciplineId
            )
        );
    }

    /**
     * Builds the URL for the exercise edit form.
     *
     * @param int $disciplineId Discipline ID.
     * @param int $exerciseId   Exercise ID.
     *
     * @return string
     */
    protected function getEditUrl(
        int $disciplineId,
        int $exerciseId = 0
    ): string {
        $url = 'index.php?option=com_disciplinecoach'
            . '&view=exercise'
            . '&layout=edit';

        if ($exerciseId > 0) {
            $url .= '&id=' . $exerciseId;
        }

        if ($disciplineId > 0) {
            $url .= '&discipline_id=' . $disciplineId;
        }

        return Route::_(
            $url,
            false
        );
    }

    /**
     * Builds the URL for the read-only exercise detail view.
     *
     * @param int $disciplineId Discipline ID.
     * @param int $exerciseId   Exercise ID.
     *
     * @return string
     */
    protected function getDetailUrl(
        int $disciplineId,
        int $exerciseId
    ): string {
        $url = 'index.php?option=com_disciplinecoach'
            . '&view=exercise'
            . '&id=' . $exerciseId;

        if ($disciplineId > 0) {
            $url .= '&discipline_id=' . $disciplineId;
        }

        return Route::_(
            $url,
            false
        );
    }

    /**
     * Builds the URL for the exercises overview.
     *
     * @param int $disciplineId Discipline ID.
     *
     * @return string
     */
    protected function getExercisesUrl(
        int $disciplineId
    ): string {
        $url = 'index.php?option=com_disciplinecoach'
            . '&view=exercises';

        if ($disciplineId > 0) {
            $url .= '&discipline_id=' . $disciplineId;
        }

        return Route::_(
            $url,
            false
        );
    }
}