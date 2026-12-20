/**
 * ========================================================================
 * DisciplineCoach
 * Joomla 6 Component
 * ========================================================================
 *
 * File        : disciplines-selection.js
 * Path        : media/com_disciplinecoach/js/disciplines-selection.js
 * Purpose     : Updates the visual selection state of discipline cards
 *               and controls the activity choice dialog for saved
 *               disciplines.
 *
 * Author      : Frits van Leeuwen
 * Created     : 2026-11-14
 * Modified    : 2026-12-03
 * Version     : 0.2.0
 *
 * Copyright   : Copyright (C) 2026 Frits van Leeuwen
 * License     : GNU General Public License version 2 or later
 *
 * ========================================================================
 */

'use strict';

document.addEventListener('DOMContentLoaded', () => {
    const checkboxes = document.querySelectorAll(
        '[data-discipline-checkbox]'
    );

    const openButtons = document.querySelectorAll(
        '[data-discipline-open]'
    );

    const dialog = document.querySelector(
        '[data-activity-dialog]'
    );

    const dialogContent = dialog?.querySelector(
        '.dc-activity-dialog-content'
    );

    const dialogTitle = dialog?.querySelector(
        '[data-activity-dialog-title]'
    );

    const dialogImageWrapper = dialog?.querySelector(
        '[data-activity-dialog-image-wrapper]'
    );

    const dialogImage = dialog?.querySelector(
        '[data-activity-dialog-image]'
    );

    const closeButtons = dialog?.querySelectorAll(
        '[data-activity-dialog-close]'
    ) ?? [];

    const exerciseAction = dialog?.querySelector(
        '[data-exercise-action]'
    );

    const moderatorOptions = dialog?.querySelectorAll(
        '[data-moderator-options]'
    ) ?? [];

    const managerActions = [
        dialog?.querySelector('[data-manage-tags-action]'),
        dialog?.querySelector('[data-manage-materials-action]'),
    ].filter(Boolean);

    let lastFocusedElement = null;

    /**
     * Updates the visual state of a discipline card.
     *
     * This only changes the appearance of the card. The membership is
     * saved by submitting the discipline selection form.
     *
     * @param {HTMLInputElement} checkbox Discipline checkbox.
     *
     * @returns {void}
     */
    const updateCardSelectionState = (checkbox) => {
        const card = checkbox.closest(
            '[data-discipline-card]'
        );

        if (!card) {
            return;
        }

        card.classList.toggle(
            'dc-is-selected',
            checkbox.checked
        );

        card.classList.toggle(
            'dc-is-unselected',
            !checkbox.checked
        );
    };

    /**
     * Sets the discipline image in the activity choice dialog.
     *
     * @param {string} imageUrl Discipline image URL.
     * @param {string} disciplineTitle Discipline title.
     *
     * @returns {void}
     */
    const setDialogImage = (
        imageUrl,
        disciplineTitle
    ) => {
        if (!dialogImageWrapper || !dialogImage) {
            return;
        }

        if (imageUrl === '') {
            dialogImage.removeAttribute('src');
            dialogImage.alt = '';
            dialogImageWrapper.hidden = true;

            return;
        }

        dialogImage.src = imageUrl;
        dialogImage.alt = disciplineTitle;
        dialogImageWrapper.hidden = false;
    };

    /**
     * Opens the activity choice dialog for a saved discipline.
     *
     * @param {HTMLElement} openButton Clicked discipline image button.
     *
     * @returns {void}
     */
    const openActivityDialog = (openButton) => {
        if (
            !dialog
            || !dialogContent
            || !dialogTitle
        ) {
            return;
        }

        const disciplineId =
            openButton.dataset.disciplineId ?? '';

        const disciplineTitle =
            openButton.dataset.disciplineTitle ?? '';

        const cardImage = openButton.querySelector(
            '.dc-discipline-image'
        );

        const disciplineImage =
            openButton.dataset.disciplineImage
            || cardImage?.currentSrc
            || cardImage?.src
            || '';

        if (
            disciplineId === ''
            || disciplineTitle === ''
        ) {
            return;
        }

        lastFocusedElement = openButton;

        dialogTitle.textContent = disciplineTitle;

        setDialogImage(
            disciplineImage,
            disciplineTitle
        );

        if (exerciseAction) {
            exerciseAction.dataset.disciplineId = disciplineId;
        }

        const isModerator = openButton.dataset.disciplineModerator === '1';
        moderatorOptions.forEach((option) => {
            option.hidden = !isModerator;
        });
        managerActions.forEach((action) => {
            const target = new URL(action.href, window.location.origin);
            target.searchParams.set('discipline_id', disciplineId);
            action.href = target.toString();
        });

        dialog.hidden = false;
        document.body.classList.add('dc-dialog-is-open');

        window.requestAnimationFrame(() => {
            dialogContent.focus();
        });
    };

    /**
     * Closes the activity choice dialog.
     *
     * @returns {void}
     */
    const closeActivityDialog = () => {
        if (!dialog || dialog.hidden) {
            return;
        }

        dialog.hidden = true;
        document.body.classList.remove('dc-dialog-is-open');

        if (dialogTitle) {
            dialogTitle.textContent = '';
        }

        if (dialogImage) {
            dialogImage.removeAttribute('src');
            dialogImage.alt = '';
        }

        if (dialogImageWrapper) {
            dialogImageWrapper.hidden = true;
        }

        if (exerciseAction) {
            exerciseAction.dataset.disciplineId = '';
        }

        moderatorOptions.forEach((option) => {
            option.hidden = true;
        });

        if (lastFocusedElement) {
            lastFocusedElement.focus();
            lastFocusedElement = null;
        }
    };

    /**
     * Keeps keyboard focus inside the open dialog.
     *
     * @param {KeyboardEvent} event Keyboard event.
     *
     * @returns {void}
     */
    const keepFocusInsideDialog = (event) => {
        if (
            event.key !== 'Tab'
            || !dialog
            || dialog.hidden
            || !dialogContent
        ) {
            return;
        }

        const focusableElements = dialogContent.querySelectorAll(
            [
                'button:not([disabled])',
                'a[href]',
                'input:not([disabled])',
                'select:not([disabled])',
                'textarea:not([disabled])',
                'not([tabindex="-1"])'
            ].join(', ')
        );

        if (focusableElements.length === 0) {
            event.preventDefault();
            dialogContent.focus();

            return;
        }

        const firstElement = focusableElements[0];
        const lastElement =
            focusableElements[focusableElements.length - 1];

        if (
            event.shiftKey
            && document.activeElement === firstElement
        ) {
            event.preventDefault();
            lastElement.focus();

            return;
        }

        if (
            !event.shiftKey
            && document.activeElement === lastElement
        ) {
            event.preventDefault();
            firstElement.focus();
        }
    };

    checkboxes.forEach((checkbox) => {
        checkbox.addEventListener('change', () => {
            updateCardSelectionState(checkbox);
        });
    });

    openButtons.forEach((openButton) => {
        openButton.addEventListener('click', (event) => {
            event.preventDefault();
            event.stopPropagation();

            openActivityDialog(openButton);
        });
    });

    closeButtons.forEach((closeButton) => {
        closeButton.addEventListener('click', () => {
            closeActivityDialog();
        });
    });

    if (exerciseAction) {
        exerciseAction.addEventListener('click', () => {
            const disciplineId =
                exerciseAction.dataset.disciplineId ?? '';

            const exercisesBaseUrl =
                exerciseAction.dataset.exercisesUrl ?? '';

            if (
                disciplineId === ''
                || exercisesBaseUrl === ''
            ) {
                return;
            }

            const exercisesUrl = new URL(
                exercisesBaseUrl,
                window.location.origin
            );

            exercisesUrl.searchParams.set(
                'discipline_id',
                disciplineId
            );

            window.location.assign(
                exercisesUrl.toString()
            );
        });
    }

    document.addEventListener('keydown', (event) => {
        if (
            event.key === 'Escape'
            && dialog
            && !dialog.hidden
        ) {
            closeActivityDialog();

            return;
        }

        keepFocusInsideDialog(event);
    });
});
