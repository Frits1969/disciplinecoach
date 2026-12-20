<?php
/**
 * ========================================================================
 * DisciplineCoach
 * Joomla 6 Component
 * ========================================================================
 *
 * File        : HtmlView.php
 * Path        : site/src/View/Exercise/HtmlView.php
 * Purpose     : Prepares and displays either the frontend exercise form
 *               or the exercise detail view for trainers and discipline
 *               moderators.
 *
 * Author      : Frits van Leeuwen
 * Created     : 2026-12-06
 * Modified    : 2026-12-17
 * Version     : 0.2.2
 *
 * Copyright   : Copyright (C) 2026 Frits van Leeuwen
 * License     : GNU General Public License version 2 or later
 *
 * ========================================================================
 */

namespace Fvl\Component\DisciplineCoach\Site\View\Exercise;

defined('_JEXEC') or die;

use Exception;
use Joomla\CMS\Factory;
use Joomla\CMS\Form\Form;
use Joomla\CMS\Language\LanguageHelper;
use Joomla\CMS\Language\Text;
use Joomla\CMS\MVC\View\HtmlView as BaseHtmlView;
use Joomla\CMS\Router\Route;
use Joomla\CMS\Uri\Uri;
use Joomla\Component\Users\Site\Helper\RouteHelper;
use RuntimeException;

/**
 * Frontend HTML view for creating, editing and viewing an exercise.
 *
 * The view verifies that the trainer is logged in, loads the requested
 * exercise, checks owner/moderator permissions and confirms that the
 * trainer has access to the selected discipline before displaying either
 * the edit form or the detail view.
 */
class HtmlView extends BaseHtmlView
{
    /**
     * Exercise form (only loaded in edit mode).
     *
     * @var Form|null
     */
    protected ?Form $form = null;

    /**
     * Exercise being edited or viewed.
     *
     * Null when a new exercise is being created.
     *
     * @var object|null
     */
    protected ?object $item = null;

    /**
     * Discipline under which the exercise is created.
     *
     * @var object|null
     */
    protected ?object $discipline = null;

    /**
     * Indicates whether a new exercise is being created.
     *
     * @var bool
     */
    protected bool $isNew = true;

    /**
     * Indicates whether the current trainer owns the exercise.
     *
     * @var bool
     */
    protected bool $isOwner = false;

    /**
     * Indicates whether the current user may edit the exercise.
     *
     * @var bool
     */
    protected bool $canEdit = false;

    /**
     * Indicates whether the current user may delete the exercise.
     *
     * @var bool
     */
    protected bool $canDelete = false;

    /**
     * URL of the exercises overview for the selected discipline.
     *
     * @var string
     */
    protected string $exercisesUrl = '';

    /**
     * URL of the edit form for the current exercise.
     *
     * @var string
     */
    protected string $editUrl = '';

    /**
     * Delete task URL for the current exercise.
     *
     * @var string
     */
    protected string $deleteUrl = '';

    /**
     * Available site content languages keyed by language tag.
     *
     * @var array<string, string>
     */
    protected array $availableLanguages = [];

    /**
     * Available tags for the active discipline.
     *
     * @var array<int, array<string, mixed>>
     */
    protected array $availableTags = [];

    /**
     * Available materials for the active discipline.
     *
     * @var array<int, array<string, string>>
     */
    protected array $availableMaterials = [];

    /**
     * Displays the exercise form or exercise detail view.
     *
     * @param string|null $template Template name.
     *
     * @return void
     *
     * @throws Exception
     */
    public function display($template = null): void
    {
        $application = Factory::getApplication();
        $identity    = $application->getIdentity();
        $input       = $application->getInput();
        $userId      = (int) ($identity->id ?? 0);

        if ($userId === 0) {
            $returnUrl = base64_encode(
                Uri::getInstance()->toString()
            );

            $loginUrl = Route::_(
                RouteHelper::getLoginRoute($returnUrl),
                false
            );

            $application->redirect(
                $loginUrl,
                Text::_(
                    'COM_DISCIPLINECOACH_LOGIN_TO_ACCESS_EXERCISES'
                )
            );

            return;
        }

        $model = $this->getModel();

        if ($model === null) {
            throw new RuntimeException(
                Text::_('COM_DISCIPLINECOACH_MODEL_NOT_FOUND'),
                500
            );
        }

        $exerciseId = $input->getInt('id', 0);
        $layout     = $this->getLayout();

        $this->isNew     = $exerciseId === 0;
        $this->isOwner   = false;
        $this->canEdit   = false;
        $this->canDelete = false;

        if ($this->isNew) {
            $this->isOwner = true;
            $this->canEdit = true;
        } else {
            $this->item = $model->getItem(
                $exerciseId
            );

            if ($this->item === null) {
                throw new RuntimeException(
                    Text::_(
                        'COM_DISCIPLINECOACH_EXERCISE_ACCESS_DENIED'
                    ),
                    403
                );
            }

            $this->isOwner =
                (int) ($this->item->created_by ?? 0) === $userId;

            if (
                !$this->isOwner
                && (int) ($this->item->published ?? 0) !== 1
            ) {
                throw new RuntimeException(
                    Text::_(
                        'COM_DISCIPLINECOACH_EXERCISE_ACCESS_DENIED'
                    ),
                    403
                );
            }

            $this->canEdit = method_exists($model, 'canEditExercise')
                ? (bool) $model->canEditExercise($this->item, $userId)
                : $this->isOwner;

            $this->canDelete = method_exists($model, 'canDeleteExercise')
                ? (bool) $model->canDeleteExercise($this->item, $userId)
                : $this->isOwner;
        }

        $disciplineId = $this->isNew
            ? $input->getInt('discipline_id', 0)
            : (int) $this->item->discipline_id;

        if ($disciplineId <= 0) {
            throw new RuntimeException(
                Text::_(
                    'COM_DISCIPLINECOACH_DISCIPLINE_ACCESS_DENIED'
                ),
                403
            );
        }

        $this->discipline = $model->getDiscipline(
            $disciplineId
        );

        if ($this->discipline === null) {
            throw new RuntimeException(
                Text::_(
                    'COM_DISCIPLINECOACH_DISCIPLINE_ACCESS_DENIED'
                ),
                403
            );
        }

        if (
            !$this->isNew
            && !$this->canEdit
            && $layout === 'edit'
        ) {
            $readOnlyUrl = Route::_(
                'index.php?option=com_disciplinecoach'
                . '&view=exercise'
                . '&id=' . $exerciseId
                . '&discipline_id=' . $disciplineId,
                false
            );

            $application->redirect($readOnlyUrl);

            return;
        }

        if ($layout === 'edit') {
            $form = $model->getForm();

            if ($form === false) {
                throw new RuntimeException(
                    Text::_(
                        'COM_DISCIPLINECOACH_EXERCISE_FORM_COULD_NOT_BE_LOADED'
                    ),
                    500
                );
            }

            $this->form = $form;
        }

        $this->availableLanguages = $this->resolveAvailableLanguages($model);
        $this->availableTags      = $this->resolveAvailableTags($model, $disciplineId);
        $this->availableMaterials = $this->resolveAvailableMaterials($model, $disciplineId);

        $this->exercisesUrl = Route::_(
            'index.php?option=com_disciplinecoach'
            . '&view=exercises'
            . '&discipline_id=' . $disciplineId,
            false
        );

        if (!$this->isNew && $this->canEdit) {
            $this->editUrl = Route::_(
                'index.php?option=com_disciplinecoach'
                . '&view=exercise'
                . '&layout=edit'
                . '&id=' . $exerciseId
                . '&discipline_id=' . $disciplineId,
                false
            );
        } else {
            $this->editUrl = '';
        }

        if (!$this->isNew && $this->canDelete) {
            $this->deleteUrl = Route::_(
                'index.php?option=com_disciplinecoach'
                . '&task=exercise.delete'
                . '&id=' . $exerciseId
                . '&discipline_id=' . $disciplineId,
                false
            );
        } else {
            $this->deleteUrl = '';
        }

        $this->prepareDocument();

        parent::display($template);
    }

    /**
     * Resolves available site content languages keyed by language tag.
     *
     * @param object $model Exercise model instance.
     *
     * @return array<string, string>
     */
    protected function resolveAvailableLanguages(object $model): array
    {
        if (method_exists($model, 'getAvailableLanguages')) {
            $modelLanguages = $model->getAvailableLanguages();

            if (is_array($modelLanguages) && $modelLanguages !== []) {
                return $modelLanguages;
            }
        }

        $languages = [];
        $contentLanguages = LanguageHelper::getLanguages('lang_code');

        foreach ($contentLanguages as $langTag => $langObj) {
            $code = trim((string) $langTag);
            $name = trim((string) ($langObj->title_native ?? $langObj->title ?? $code));

            if ($code !== '') {
                $languages[$code] = $name !== '' ? $name : $code;
            }
        }

        if ($languages !== []) {
            return $languages;
        }

        return [
            'nl-NL' => 'Nederlands',
            'en-GB' => 'English',
        ];
    }

    /**
     * Resolves available tags for the active discipline.
     *
     * @param object $model        Exercise model instance.
     * @param int    $disciplineId Active discipline ID.
     *
     * @return array<int, array<string, mixed>>
     */
    protected function resolveAvailableTags(object $model, int $disciplineId): array
    {
        if (method_exists($model, 'getAvailableTags')) {
            $modelTags = $model->getAvailableTags($disciplineId);

            if (is_array($modelTags)) {
                return $modelTags;
            }
        }

        if (method_exists($model, 'getDisciplineTags')) {
            $modelTags = $model->getDisciplineTags($disciplineId);

            if (is_array($modelTags)) {
                return $modelTags;
            }
        }

        return [];
    }

    /**
     * Resolves available materials for the active discipline.
     *
     * @param object $model        Exercise model instance.
     * @param int    $disciplineId Active discipline ID.
     *
     * @return array<int, array<string, string>>
     */
    protected function resolveAvailableMaterials(object $model, int $disciplineId): array
    {
        if (method_exists($model, 'getAvailableMaterials')) {
            $modelMaterials = $model->getAvailableMaterials($disciplineId);

            if (is_array($modelMaterials)) {
                return $modelMaterials;
            }
        }

        return [];
    }

    /**
     * Prepares the browser document title.
     *
     * @return void
     */
    protected function prepareDocument(): void
    {
        $disciplineTitle = trim(
            (string) ($this->discipline->title ?? '')
        );

        if ($this->isNew) {
            if ($disciplineTitle === '') {
                $title = Text::_(
                    'COM_DISCIPLINECOACH_NEW_EXERCISE'
                );
            } else {
                $title = Text::sprintf(
                    'COM_DISCIPLINECOACH_NEW_EXERCISE_FOR_DISCIPLINE',
                    $disciplineTitle
                );
            }
        } else {
            $exerciseTitle = trim(
                (string) ($this->item->title ?? '')
            );

            if (!$this->canEdit) {
                $title = $exerciseTitle !== ''
                    ? $exerciseTitle
                    : Text::_(
                        'COM_DISCIPLINECOACH_EXERCISE_VIEW_TITLE'
                    );
            } elseif ($exerciseTitle === '') {
                $title = Text::_(
                    'COM_DISCIPLINECOACH_EDIT_EXERCISE'
                );
            } else {
                $title = Text::sprintf(
                    'COM_DISCIPLINECOACH_EDIT_EXERCISE_TITLE',
                    $exerciseTitle
                );
            }
        }

        Factory::getApplication()
            ->getDocument()
            ->setTitle($title);
    }
}
