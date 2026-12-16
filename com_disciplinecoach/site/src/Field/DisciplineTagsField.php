<?php
/**
 * ========================================================================
 * DisciplineCoach
 * Joomla 6 Component
 * ========================================================================
 *
 * File        : DisciplineTagsField.php
 * Path        : site/src/Field/DisciplineTagsField.php
 * Purpose     : Displays one combined field for selecting existing
 *               discipline tags and entering new discipline tags.
 *
 * Author      : Frits van Leeuwen
 * Created     : 2026-12-07
 * Modified    : 2026-12-09
 * Version     : 0.2.0
 *
 * Copyright   : Copyright (C) 2026 Frits van Leeuwen
 * License     : GNU General Public License version 2 or later
 *
 * ========================================================================
 */

namespace Fvl\Component\DisciplineCoach\Site\Field;

defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\CMS\Form\FormField;
use Joomla\CMS\Language\Text;
use Joomla\Database\DatabaseInterface;
use Joomla\Database\ParameterType;

/**
 * Combined discipline tags field.
 *
 * Existing tags are restricted to the active discipline. New tag
 * names are submitted with the prefix "new:" and processed by the
 * exercise model after the trainer confirms their creation.
 */
class DisciplineTagsField extends FormField
{
    /**
     * Form field type.
     *
     * @var string
     */
    protected $type = 'DisciplineTags';

    /**
     * Returns the HTML for the combined tags field.
     *
     * @return string
     */
    protected function getInput(): string
    {
        $disciplineId = $this->getDisciplineId();
        $availableTags = $this->getDisciplineTags(
            $disciplineId
        );
        $selectedValues = $this->getSelectedValues();

        $availableTagsJson = htmlspecialchars(
            (string) json_encode(
                $availableTags,
                JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT
            ),
            ENT_QUOTES,
            'UTF-8'
        );

        $selectedValuesJson = htmlspecialchars(
            (string) json_encode(
                $selectedValues,
                JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT
            ),
            ENT_QUOTES,
            'UTF-8'
        );

        if ($availableTagsJson === '') {
            $availableTagsJson = '[]';
        }

        if ($selectedValuesJson === '') {
            $selectedValuesJson = '[]';
        }

        $fieldId = htmlspecialchars(
            $this->id,
            ENT_QUOTES,
            'UTF-8'
        );

        $fieldName = htmlspecialchars(
            $this->name,
            ENT_QUOTES,
            'UTF-8'
        );

        $placeholder = htmlspecialchars(
            Text::_(
                'COM_DISCIPLINECOACH_EXERCISE_TAGS_PLACEHOLDER'
            ),
            ENT_QUOTES,
            'UTF-8'
        );

        $addLabel = htmlspecialchars(
            Text::_(
                'COM_DISCIPLINECOACH_EXERCISE_TAG_ADD'
            ),
            ENT_QUOTES,
            'UTF-8'
        );

        $confirmText = htmlspecialchars(
            Text::_(
                'COM_DISCIPLINECOACH_EXERCISE_TAG_CONFIRM'
            ),
            ENT_QUOTES,
            'UTF-8'
        );

        $emptyText = htmlspecialchars(
            Text::_(
                'COM_DISCIPLINECOACH_EXERCISE_TAGS_EMPTY'
            ),
            ENT_QUOTES,
            'UTF-8'
        );

        $availableLabel = htmlspecialchars(
            Text::_(
                'COM_DISCIPLINECOACH_EXERCISE_TAGS_AVAILABLE'
            ),
            ENT_QUOTES,
            'UTF-8'
        );

        return <<<HTML
<div
    class="dc-discipline-tags"
    id="{$fieldId}"
    data-discipline-tags
    data-field-name="{$fieldName}"
    data-available-tags="{$availableTagsJson}"
    data-selected-values="{$selectedValuesJson}"
    data-confirm-text="{$confirmText}"
    data-empty-text="{$emptyText}"
>
    <div
        class="dc-discipline-tags-selected"
        data-tags-selected
        aria-live="polite"
    ></div>

    <div class="dc-discipline-tags-entry-wrapper">
        <div class="dc-discipline-tags-entry">
            <input
                type="text"
                class="form-control"
                data-tags-input
                placeholder="{$placeholder}"
                autocomplete="off"
            >

            <button
                type="button"
                class="btn btn-outline-primary"
                data-tags-add
            >
                {$addLabel}
            </button>
        </div>

        <div
            class="dc-discipline-tags-suggestions"
            data-tags-suggestions
            hidden
        ></div>
    </div>

    <div
        class="dc-discipline-tags-available"
        data-tags-available-wrapper
        hidden
    >
        <div class="dc-discipline-tags-available-label">
            {$availableLabel}
        </div>
        <div
            class="dc-discipline-tags-available-list"
            data-tags-available
        ></div>
    </div>

    <div data-tags-hidden-inputs></div>
</div>
HTML;
    }

    /**
     * Returns the current discipline ID.
     *
     * @return int
     */
    protected function getDisciplineId(): int
    {
        if ($this->form !== null) {
            $disciplineId = (int) $this->form->getValue(
                'discipline_id'
            );

            if ($disciplineId > 0) {
                return $disciplineId;
            }
        }

        $application = Factory::getApplication();
        $input = $application->getInput();

        $formData = $input->post->get(
            'jform',
            [],
            'array'
        );

        $disciplineId = (int) (
            $formData['discipline_id'] ?? 0
        );

        if ($disciplineId > 0) {
            return $disciplineId;
        }

        return $input->getInt(
            'discipline_id',
            0
        );
    }

    /**
     * Returns published tags belonging to the current discipline.
     *
     * The parent tag is identified by the internal alias
     * dc-discipline-{discipline_id}.
     *
     * @param int $disciplineId Discipline ID.
     *
     * @return array
     */
    protected function getDisciplineTags(
        int $disciplineId
    ): array {
        if ($disciplineId <= 0) {
            return [];
        }

        $parentAlias = 'dc-discipline-'
            . $disciplineId;

        $database = Factory::getContainer()->get(
            DatabaseInterface::class
        );

        $published = 1;

        $query = $database->createQuery();

        $query
            ->select(
                [
                    $database->quoteName('child.id'),
                    $database->quoteName('child.title'),
                ]
            )
            ->from(
                $database->quoteName(
                    '#__tags',
                    'child'
                )
            )
            ->innerJoin(
                $database->quoteName(
                    '#__tags',
                    'parent'
                )
                . ' ON '
                . $database->quoteName(
                    'child.lft'
                )
                . ' > '
                . $database->quoteName(
                    'parent.lft'
                )
                . ' AND '
                . $database->quoteName(
                    'child.rgt'
                )
                . ' < '
                . $database->quoteName(
                    'parent.rgt'
                )
            )
            ->where(
                $database->quoteName(
                    'parent.alias'
                )
                . ' = :parent_alias'
            )
            ->where(
                $database->quoteName(
                    'parent.published'
                )
                . ' = :parent_published'
            )
            ->where(
                $database->quoteName(
                    'child.published'
                )
                . ' = :child_published'
            )
            ->order(
                $database->quoteName(
                    'child.title'
                )
                . ' ASC'
            )
            ->bind(
                ':parent_alias',
                $parentAlias,
                ParameterType::STRING
            )
            ->bind(
                ':parent_published',
                $published,
                ParameterType::INTEGER
            )
            ->bind(
                ':child_published',
                $published,
                ParameterType::INTEGER
            );

        $database->setQuery($query);

        $items = $database->loadObjectList();

        if (!is_array($items)) {
            return [];
        }

        return array_map(
            static function ($item): array {
                return [
                    'id'    => (int) $item->id,
                    'title' => (string) $item->title,
                ];
            },
            $items
        );
    }

    /**
     * Returns the current field values as strings.
     *
     * Existing tags use their numeric ID. New tags use the prefix
     * "new:" followed by the entered tag name.
     *
     * @return array
     */
    protected function getSelectedValues(): array
    {
        $values = $this->value;

        if ($values === null || $values === '') {
            return [];
        }

        if (!is_array($values)) {
            $values = [$values];
        }

        return array_values(
            array_filter(
                array_map(
                    static function ($value): string {
                        return trim((string) $value);
                    },
                    $values
                ),
                static function (string $value): bool {
                    return $value !== '';
                }
            )
        );
    }
}
