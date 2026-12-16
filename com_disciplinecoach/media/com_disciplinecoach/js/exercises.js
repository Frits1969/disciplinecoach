/**
 * ========================================================================
 * DisciplineCoach
 * Joomla 6 Component
 * ========================================================================
 *
 * File        : exercises.js
 * Path        : media/com_disciplinecoach/js/exercises.js
 * Purpose     : Handles interactive behaviour on the frontend exercises
 *               overview, preserves the selected discipline when switching
 *               site language, and supports row click, word search, tag
 *               filtering, status filtering and column sorting.
 *
 * Author      : Frits van Leeuwen
 * Created     : 2026-12-06
 * Modified    : 2026-12-09
 * Version     : 0.2.0
 *
 * Copyright   : Copyright (C) 2026 Frits van Leeuwen
 * License     : GNU General Public License version 2 or later
 *
 * ========================================================================
 */

'use strict';

document.addEventListener('DOMContentLoaded', () => {
    const exercisesPage = document.querySelector('[data-exercises-page]');

    if (!exercisesPage) {
        return;
    }

    const disciplineId = exercisesPage.getAttribute('data-discipline-id') ?? '';

    if (disciplineId !== '') {
        const languageLinks = document.querySelectorAll('.mod-languages a[href]');

        languageLinks.forEach((languageLink) => {
            const languageUrl = new URL(languageLink.href, window.location.origin);
            languageUrl.searchParams.set('discipline_id', disciplineId);
            languageLink.href = languageUrl.toString();
        });
    }

    const tbody = exercisesPage.querySelector('[data-exercises-tbody]');
    const searchInput = exercisesPage.querySelector('[data-exercise-search]');
    const tagInput = exercisesPage.querySelector('[data-filter-tag-input]');
    const suggestionsBox = exercisesPage.querySelector('[data-filter-tag-suggestions]');
    const selectedTagsBox = exercisesPage.querySelector('[data-filter-selected-tags]');
    const statusFilter = exercisesPage.querySelector('[data-exercise-status-filter]');
    const sortButtons = exercisesPage.querySelectorAll('[data-sort-col]');
    const selectAllCheckbox = exercisesPage.querySelector('[data-select-all]');

    if (!tbody) {
        return;
    }

    let disciplineTags = [];
    let exercisesData = [];
    let i18nStrings = {};

    try {
        disciplineTags = JSON.parse(exercisesPage.getAttribute('data-discipline-tags') ?? '[]');
    } catch (e) {
        disciplineTags = [];
    }

    try {
        exercisesData = JSON.parse(exercisesPage.getAttribute('data-exercises-data') ?? '[]');
    } catch (e) {
        exercisesData = [];
    }

    try {
        i18nStrings = JSON.parse(exercisesPage.getAttribute('data-i18n') ?? '{}');
    } catch (e) {
        i18nStrings = {};
    }

    if (!Array.isArray(disciplineTags)) {
        disciplineTags = [];
    }

    if (!Array.isArray(exercisesData)) {
        exercisesData = [];
    }

    const removeFilterAriaTemplate = String(
        i18nStrings.removeFilterAria ?? 'Remove filter %s'
    );

    const rowElementsById = new Map();

    tbody.querySelectorAll('[data-exercise-row]').forEach((row) => {
        const id = Number(row.getAttribute('data-exercise-id') ?? 0);

        if (id > 0) {
            rowElementsById.set(id, row);
        }

        row.addEventListener('click', (event) => {
            if (event.target.closest('input, a, button, [data-no-row-click]')) {
                return;
            }

            const url = row.getAttribute('data-row-url');

            if (url) {
                window.location.assign(url);
            }
        });
    });

    let selectedTagIds = [];
    let sortColumn = 'title';
    let sortDirection = 'asc';

    const normalise = (str) => String(str ?? '').trim().toLowerCase();

    const updateSortIndicators = () => {
        sortButtons.forEach((btn) => {
            const col = btn.getAttribute('data-sort-col');
            const th = btn.closest('th');
            const arrow = exercisesPage.querySelector(`[data-sort-arrow="${col}"]`);
            const isActive = col === sortColumn;

            btn.setAttribute('data-sort-dir', isActive ? sortDirection : 'none');

            if (th) {
                if (!isActive) {
                    th.setAttribute('aria-sort', 'none');
                } else {
                    th.setAttribute(
                        'aria-sort',
                        sortDirection === 'asc' ? 'ascending' : 'descending'
                    );
                }
            }

            if (arrow) {
                if (!isActive) {
                    arrow.textContent = '↕';
                } else {
                    arrow.textContent = sortDirection === 'asc' ? '↑' : '↓';
                }
            }
        });
    };

    const closeSuggestions = () => {
        if (!suggestionsBox) {
            return;
        }

        suggestionsBox.replaceChildren();
        suggestionsBox.hidden = true;
    };

    const renderSelectedFilterTags = () => {
        if (!selectedTagsBox) {
            return;
        }

        selectedTagsBox.replaceChildren();

        selectedTagIds.forEach((tagId) => {
            const tagObj = disciplineTags.find((t) => Number(t.id) === Number(tagId));
            const label = tagObj ? String(tagObj.title) : String(tagId);

            const pill = document.createElement('span');
            pill.className = 'dc-filter-tag-pill';
            pill.setAttribute('data-no-row-click', '');

            const labelSpan = document.createElement('span');
            labelSpan.className = 'dc-filter-tag-pill-label';
            labelSpan.textContent = label;

            const removeBtn = document.createElement('button');
            removeBtn.type = 'button';
            removeBtn.className = 'dc-filter-tag-pill-remove';
            removeBtn.setAttribute(
                'aria-label',
                removeFilterAriaTemplate.replace('%s', label)
            );
            removeBtn.textContent = '×';

            removeBtn.addEventListener('click', (e) => {
                e.stopPropagation();
                selectedTagIds = selectedTagIds.filter((id) => Number(id) !== Number(tagId));
                renderSelectedFilterTags();
                renderSuggestions(tagInput ? tagInput.value : '');
                applyFiltersAndSort();
            });

            pill.appendChild(labelSpan);
            pill.appendChild(removeBtn);
            selectedTagsBox.appendChild(pill);
        });

        selectedTagsBox.hidden = selectedTagIds.length === 0;
    };

    const renderSuggestions = (queryText) => {
        if (!suggestionsBox) {
            return;
        }

        const q = normalise(queryText);
        suggestionsBox.replaceChildren();

        if (q === '') {
            closeSuggestions();
            return;
        }

        const matches = disciplineTags.filter((tag) => {
            const id = Number(tag.id);

            if (selectedTagIds.includes(id)) {
                return false;
            }

            return normalise(tag.title).includes(q);
        });

        if (matches.length === 0) {
            closeSuggestions();
            return;
        }

        matches.forEach((tag) => {
            const btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'dc-filter-tag-suggestion-item';
            btn.textContent = String(tag.title ?? '');

            btn.addEventListener('mousedown', (e) => e.preventDefault());
            btn.addEventListener('click', () => {
                selectedTagIds.push(Number(tag.id));

                if (tagInput) {
                    tagInput.value = '';
                }

                closeSuggestions();
                renderSelectedFilterTags();
                applyFiltersAndSort();
            });

            suggestionsBox.appendChild(btn);
        });

        suggestionsBox.hidden = false;
    };

    const compareItems = (a, b) => {
        if (sortColumn === 'status') {
            const statusCmp = Number(a.status ?? 0) - Number(b.status ?? 0);

            if (statusCmp !== 0) {
                return sortDirection === 'asc' ? statusCmp : -statusCmp;
            }
        }

        const titleA = String(a.title ?? '');
        const titleB = String(b.title ?? '');
        const titleCmp = titleA.localeCompare(titleB, undefined, { sensitivity: 'base' });

        if (sortColumn === 'status') {
            return titleCmp;
        }

        return sortDirection === 'asc' ? titleCmp : -titleCmp;
    };

    const applyFiltersAndSort = () => {
        const searchWords = normalise(searchInput ? searchInput.value : '')
            .split(/\s+/)
            .filter(Boolean);

        const statusValue = statusFilter ? String(statusFilter.value) : 'all';

        const filtered = exercisesData.filter((item) => {
            if (statusValue !== 'all' && Number(item.status ?? 0) !== Number(statusValue)) {
                return false;
            }

            if (searchWords.length > 0) {
                const haystack = normalise(item.search || item.title);
                const matchesWords = searchWords.every((word) => haystack.includes(word));

                if (!matchesWords) {
                    return false;
                }
            }

            if (selectedTagIds.length > 0) {
                const itemTags = Array.isArray(item.tagIds) ? item.tagIds.map(Number) : [];
                const matchesTags = selectedTagIds.every((tagId) => itemTags.includes(Number(tagId)));

                if (!matchesTags) {
                    return false;
                }
            }

            return true;
        });

        filtered.sort(compareItems);

        const visibleIds = new Set(filtered.map((item) => Number(item.id)));

        rowElementsById.forEach((row, id) => {
            row.hidden = !visibleIds.has(id);
        });

        filtered.forEach((item) => {
            const row = rowElementsById.get(Number(item.id));

            if (row) {
                tbody.appendChild(row);
            }
        });

        updateSortIndicators();
    };

    if (searchInput) {
        searchInput.addEventListener('input', applyFiltersAndSort);
    }

    if (statusFilter) {
        statusFilter.addEventListener('change', applyFiltersAndSort);
    }

    if (tagInput) {
        tagInput.addEventListener('input', () => {
            renderSuggestions(tagInput.value);
        });

        tagInput.addEventListener('focus', () => {
            if (normalise(tagInput.value) === '') {
                closeSuggestions();
                return;
            }

            renderSuggestions(tagInput.value);
        });
    }

    document.addEventListener('click', (event) => {
        if (
            !exercisesPage.contains(event.target) ||
            !event.target.closest('[data-filter-tags-box]')
        ) {
            closeSuggestions();
        }
    });

    sortButtons.forEach((btn) => {
        btn.addEventListener('click', () => {
            const clickedCol = btn.getAttribute('data-sort-col') || 'title';

            if (sortColumn === clickedCol) {
                sortDirection = sortDirection === 'asc' ? 'desc' : 'asc';
            } else {
                sortColumn = clickedCol;
                sortDirection = 'asc';
            }

            applyFiltersAndSort();
        });
    });

    if (selectAllCheckbox) {
        selectAllCheckbox.addEventListener('change', () => {
            const checked = selectAllCheckbox.checked;

            rowElementsById.forEach((row) => {
                if (row.hidden) {
                    return;
                }

                const cb = row.querySelector('[data-row-checkbox]');

                if (cb) {
                    cb.checked = checked;
                }
            });
        });
    }

    applyFiltersAndSort();
});
