/**
 * ========================================================================
 * DisciplineCoach
 * Joomla 6 Component
 * ========================================================================
 *
 * File        : exercise-tags.js
 * Path        : media/com_disciplinecoach/js/exercise-tags.js
 * Purpose     : Handles language tabs, focus dropdown lists with live
 *               typing filter, confirm-on-blur for tags and materials,
 *               stacked list of materials, light-green pill chips for tags,
 *               and exercise-scoped material removal.
 *
 * Author      : Frits van Leeuwen
 * Created     : 2026-12-06
 * Modified    : 2026-12-14
 * Version     : 0.2.0
 *
 * Copyright   : Copyright (C) 2026 Frits van Leeuwen
 * License     : GNU General Public License version 2 or later
 *
 * ========================================================================
 */

document.addEventListener('DOMContentLoaded', () => {
    injectDropdownAndChipStyles();
    initLanguageTabs();
    document.querySelectorAll('[data-lang-materials]').forEach(initLanguageMaterials);
    document.querySelectorAll('[data-discipline-tags]').forEach(initDisciplineTags);
});

/**
 * Injects styles for dropdowns, stacked material list, and light-green tag pills.
 */
function injectDropdownAndChipStyles() {
    if (document.getElementById('dc-inline-dropdown-chip-styles')) {
        return;
    }

    const style = document.createElement('style');
    style.id = 'dc-inline-dropdown-chip-styles';
    style.textContent = `
        .dc-material-entry-wrapper,
        .dc-discipline-tags-entry-wrapper {
            position: relative;
            flex: 1 1 auto;
        }
        .dc-material-suggestions,
        .dc-discipline-tags-suggestions {
            position: absolute;
            top: 100%;
            left: 0;
            right: 0;
            z-index: 999;
            margin-top: 2px;
            max-height: 220px;
            overflow-y: auto;
            background: #ffffff;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            box-shadow: 0 8px 20px rgba(15, 23, 42, 0.14);
        }
        .dc-material-suggestions[hidden],
        .dc-discipline-tags-suggestions[hidden] {
            display: none !important;
        }
        .dc-suggestion-item {
            display: block;
            width: 100%;
            text-align: left;
            padding: 0.45rem 0.75rem;
            border: 0;
            border-bottom: 1px solid #f1f5f9;
            background: #ffffff;
            color: #0f172a;
            cursor: pointer;
            font-size: 0.95rem;
        }
        .dc-suggestion-item:last-child {
            border-bottom: 0;
        }
        .dc-suggestion-item:hover,
        .dc-suggestion-item:focus {
            background: #dcfce7;
            color: #166534;
            outline: none;
        }
        .dc-lang-materials-list {
            list-style: none;
            margin: 0.5rem 0 0;
            padding: 0;
            display: flex;
            flex-direction: column;
            gap: 0.4rem;
        }
        .dc-lang-materials-list[hidden] {
            display: none !important;
        }
        .dc-lang-material-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
            padding: 0.4rem 0.7rem;
            border: 1px solid #e2e8f0;
            border-radius: 6px;
            background: #f8fafc;
        }
        .dc-lang-material-title {
            font-size: 0.95rem;
            color: #0f172a;
        }
        .dc-discipline-tags-selected {
            display: flex;
            flex-wrap: wrap;
            gap: 0.4rem;
            margin-bottom: 0.5rem;
        }
        .dc-discipline-tags-selected[hidden] {
            display: none !important;
        }
        .dc-tag-chip {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            padding: 0.25rem 0.7rem;
            border-radius: 999px;
            background-color: #dcfce7;
            border: 1px solid #86efac;
            color: #166534;
            font-size: 0.9rem;
            font-weight: 500;
            line-height: 1.3;
        }
        .dc-tag-chip-remove {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 0;
            margin: 0;
            border: 0;
            background: transparent;
            color: #166534;
            cursor: pointer;
            opacity: 0.8;
        }
        .dc-tag-chip-remove:hover {
            opacity: 1;
            color: #991b1b;
        }
    `;
    document.head.appendChild(style);
}

/**
 * Switches active language tab panels and updates the active language hidden input.
 */
function initLanguageTabs() {
    const containers = document.querySelectorAll('[data-exercise-lang-tabs]');

    containers.forEach((container) => {
        const tabs = Array.from(container.querySelectorAll('[data-lang-tab]'));
        const panels = Array.from(container.querySelectorAll('[data-lang-panel]'));
        const form = container.closest('form');
        const activeLangInput = form ? form.querySelector('[data-active-language-input]') : null;

        if (!tabs.length || !panels.length) {
            return;
        }

        const activateTab = (langTag) => {
            tabs.forEach((tab) => {
                const isMatch = tab.getAttribute('data-lang-tab') === langTag;
                tab.classList.toggle('is-active', isMatch);
                tab.setAttribute('aria-selected', isMatch ? 'true' : 'false');
            });

            panels.forEach((panel) => {
                const isMatch = panel.getAttribute('data-lang-panel') === langTag;
                panel.classList.toggle('is-active', isMatch);
                panel.hidden = !isMatch;
            });

            if (activeLangInput) {
                activeLangInput.value = langTag;
            }
        };

        tabs.forEach((tab) => {
            tab.addEventListener('click', () => {
                const targetLang = tab.getAttribute('data-lang-tab');
                if (targetLang) {
                    activateTab(targetLang);
                }
            });
        });

        const defaultLang = container.getAttribute('data-default-tab')
            || (tabs[0] ? tabs[0].getAttribute('data-lang-tab') : '');

        if (defaultLang) {
            activateTab(defaultLang);
        }
    });
}

function parseJsonArray(raw) {
    if (!raw) {
        return [];
    }

    try {
        const parsed = JSON.parse(raw);
        return Array.isArray(parsed) ? parsed : [];
    } catch (_) {
        return [];
    }
}

function parseJsonObject(raw) {
    if (!raw) {
        return {};
    }

    try {
        const parsed = JSON.parse(raw);
        return parsed && typeof parsed === 'object' && !Array.isArray(parsed) ? parsed : {};
    } catch (_) {
        return {};
    }
}

function createTrashIcon() {
    const svgNS = 'http://www.w3.org/2000/svg';
    const svg = document.createElementNS(svgNS, 'svg');
    svg.setAttribute('viewBox', '0 0 24 24');
    svg.setAttribute('width', '15');
    svg.setAttribute('height', '15');
    svg.setAttribute('fill', 'none');
    svg.setAttribute('stroke', 'currentColor');
    svg.setAttribute('stroke-width', '2');
    svg.setAttribute('stroke-linecap', 'round');
    svg.setAttribute('stroke-linejoin', 'round');
    svg.setAttribute('aria-hidden', 'true');

    const paths = [
        ['polyline', { points: '3 6 5 6 21 6' }],
        ['path', { d: 'M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2' }],
        ['line', { x1: '10', y1: '11', x2: '10', y2: '17' }],
        ['line', { x1: '14', y1: '11', x2: '14', y2: '17' }],
    ];

    paths.forEach(([tag, attrs]) => {
        const el = document.createElementNS(svgNS, tag);
        Object.entries(attrs).forEach(([k, v]) => el.setAttribute(k, v));
        svg.appendChild(el);
    });

    return svg;
}

/**
 * Initializes material input with focus pulldown, live typing filter,
 * confirm-on-blur, stacked list below input, and exercise-link-only removal.
 */
function initLanguageMaterials(container) {
    const lang = container.getAttribute('data-lang') || 'nl-NL';
    const input = container.querySelector('[data-material-input]');
    const dropdown = container.querySelector('[data-material-suggestions]');
    const listEl = container.querySelector('[data-lang-materials-list]');
    const hiddenInputsEl = container.querySelector('[data-material-hidden-inputs]');

    if (!input || !dropdown || !listEl || !hiddenInputsEl) {
        return;
    }

    const availableMaterials = parseJsonArray(container.getAttribute('data-available-materials'))
        .map((item) => String(item || '').trim().replace(/\s+/g, ' '))
        .filter((item, idx, arr) => item !== '' && arr.indexOf(item) === idx);

    let selectedMaterials = parseJsonArray(container.getAttribute('data-initial-items'))
        .map((item) => String(item || '').trim().replace(/\s+/g, ' '))
        .filter((item, idx, arr) => item !== '' && arr.indexOf(item) === idx);

    const syncHiddenInputs = () => {
        hiddenInputsEl.innerHTML = '';

        selectedMaterials.forEach((title, index) => {
            const hidden = document.createElement('input');
            hidden.type = 'hidden';
            hidden.name = `jform[material_items][${index}][translations][${lang}]`;
            hidden.value = title;
            hiddenInputsEl.appendChild(hidden);
        });
    };

    const renderList = () => {
        listEl.innerHTML = '';

        if (!selectedMaterials.length) {
            listEl.hidden = true;
            return;
        }

        selectedMaterials.forEach((title) => {
            const li = document.createElement('li');
            li.className = 'dc-lang-material-item';

            const span = document.createElement('span');
            span.className = 'dc-lang-material-title';
            span.textContent = title;

            const removeBtn = document.createElement('button');
            removeBtn.type = 'button';
            removeBtn.className = 'btn btn-outline-danger btn-sm dc-material-remove-btn';
            removeBtn.title = 'Verwijderen uit deze oefening';
            removeBtn.setAttribute('aria-label', 'Verwijderen uit deze oefening');
            removeBtn.appendChild(createTrashIcon());

            removeBtn.addEventListener('click', () => {
                selectedMaterials = selectedMaterials.filter((item) => item !== title);
                syncHiddenInputs();
                renderList();
                if (!dropdown.hidden) {
                    renderSuggestions();
                }
            });

            li.appendChild(span);
            li.appendChild(removeBtn);
            listEl.appendChild(li);
        });

        listEl.hidden = false;
    };

    const addMaterial = (rawTitle) => {
        const cleanTitle = String(rawTitle || '').trim().replace(/\s+/g, ' ');
        if (cleanTitle === '') {
            input.value = '';
            dropdown.hidden = true;
            return;
        }

        const alreadyPresent = selectedMaterials.some(
            (item) => item.toLowerCase() === cleanTitle.toLowerCase()
        );

        if (!alreadyPresent) {
            selectedMaterials.push(cleanTitle);
            syncHiddenInputs();
            renderList();
        }

        input.value = '';
        dropdown.hidden = true;
    };

    const renderSuggestions = () => {
        const query = input.value.trim().toLowerCase();
        const matches = availableMaterials.filter((title) => {
            const alreadySelected = selectedMaterials.some(
                (item) => item.toLowerCase() === title.toLowerCase()
            );
            if (alreadySelected) {
                return false;
            }
            if (query === '') {
                return true;
            }
            return title.toLowerCase().includes(query);
        });

        dropdown.innerHTML = '';

        if (!matches.length) {
            dropdown.hidden = true;
            return;
        }

        matches.forEach((title) => {
            const optionBtn = document.createElement('button');
            optionBtn.type = 'button';
            optionBtn.className = 'dc-suggestion-item';
            optionBtn.textContent = title;

            optionBtn.addEventListener('mousedown', (event) => {
                event.preventDefault();
                addMaterial(title);
                input.focus();
            });

            dropdown.appendChild(optionBtn);
        });

        dropdown.hidden = false;
    };

    input.addEventListener('focus', renderSuggestions);
    input.addEventListener('click', renderSuggestions);
    input.addEventListener('input', renderSuggestions);

    input.addEventListener('keydown', (event) => {
        if (event.key === 'Enter') {
            event.preventDefault();
            addMaterial(input.value);
        }
    });

    input.addEventListener('blur', () => {
        setTimeout(() => {
            dropdown.hidden = true;
            addMaterial(input.value);
        }, 140);
    });

    syncHiddenInputs();
    renderList();
}

/**
 * Initializes discipline tags per language with focus pulldown, live typing
 * filter, confirm-on-blur, light-green pill chips, and hidden inputs.
 */
function initDisciplineTags(container) {
    const lang = container.getAttribute('data-lang') || 'nl-NL';
    const tagsFieldName = container.getAttribute('data-field-name') || 'jform[tags]';
    const transFieldName = container.getAttribute('data-lang-label-field-name') || 'jform[tag_translations]';

    const selectedListEl = container.querySelector('[data-tags-selected]');
    const input = container.querySelector('[data-tags-input]');
    const suggestionsEl = container.querySelector('[data-tags-suggestions]');
    const hiddenInputsEl = container.querySelector('[data-tags-hidden-inputs]');

    if (!input || !suggestionsEl || !selectedListEl || !hiddenInputsEl) {
        return;
    }

    const availableTags = parseJsonArray(container.getAttribute('data-available-tags'))
        .map((item) => ({
            id: String(item.id || '').trim(),
            title: String(item.title || '').trim(),
        }))
        .filter((item) => item.id !== '' && item.title !== '');

    const langTagLabels = parseJsonObject(container.getAttribute('data-lang-tag-labels'));
    const initialSelected = parseJsonArray(container.getAttribute('data-selected-values'))
        .map((v) => String(v || '').trim())
        .filter((v, idx, arr) => v !== '' && arr.indexOf(v) === idx);

    let selectedEntries = [...initialSelected];

    const getTagLabel = (key) => {
        if (key.startsWith('new:')) {
            return key.slice(4).trim();
        }
        if (langTagLabels[key] && String(langTagLabels[key]).trim() !== '') {
            return String(langTagLabels[key]).trim();
        }
        const found = availableTags.find((t) => t.id === key);
        return found ? found.title : key;
    };

    const syncHiddenInputs = () => {
        hiddenInputsEl.innerHTML = '';

        selectedEntries.forEach((key) => {
            const idInput = document.createElement('input');
            idInput.type = 'hidden';
            idInput.name = `${tagsFieldName}[]`;
            idInput.value = key;
            hiddenInputsEl.appendChild(idInput);

            const label = getTagLabel(key);
            if (label !== '') {
                const trInput = document.createElement('input');
                trInput.type = 'hidden';
                trInput.name = `${transFieldName}[${key}][${lang}]`;
                trInput.value = label;
                hiddenInputsEl.appendChild(trInput);
            }
        });
    };

    const renderSelectedChips = () => {
        selectedListEl.innerHTML = '';

        if (!selectedEntries.length) {
            selectedListEl.hidden = true;
            return;
        }

        selectedEntries.forEach((key) => {
            const chip = document.createElement('span');
            chip.className = 'dc-tag-chip';

            const labelSpan = document.createElement('span');
            labelSpan.textContent = getTagLabel(key);

            const removeBtn = document.createElement('button');
            removeBtn.type = 'button';
            removeBtn.className = 'dc-tag-chip-remove';
            removeBtn.setAttribute('aria-label', 'Tag verwijderen');
            removeBtn.appendChild(createTrashIcon());

            removeBtn.addEventListener('click', () => {
                selectedEntries = selectedEntries.filter((item) => item !== key);
                syncHiddenInputs();
                renderSelectedChips();
                if (!suggestionsEl.hidden) {
                    renderSuggestions();
                }
            });

            chip.appendChild(labelSpan);
            chip.appendChild(removeBtn);
            selectedListEl.appendChild(chip);
        });

        selectedListEl.hidden = false;
    };

    const addExistingTag = (tagId) => {
        if (!selectedEntries.includes(tagId)) {
            selectedEntries.push(tagId);
            syncHiddenInputs();
            renderSelectedChips();
        }
        input.value = '';
        suggestionsEl.hidden = true;
    };

    const confirmTypedTag = () => {
        const rawText = input.value.trim().replace(/\s+/g, ' ');
        if (rawText === '') {
            return;
        }

        const existingMatch = availableTags.find(
            (t) => t.title.toLowerCase() === rawText.toLowerCase()
        );

        if (existingMatch) {
            addExistingTag(existingMatch.id);
            return;
        }

        const newKey = `new:${rawText}`;
        if (!selectedEntries.some((entry) => entry.toLowerCase() === newKey.toLowerCase())) {
            langTagLabels[newKey] = rawText;
            selectedEntries.push(newKey);
            syncHiddenInputs();
            renderSelectedChips();
        }

        input.value = '';
        suggestionsEl.hidden = true;
    };

    const renderSuggestions = () => {
        const query = input.value.trim().toLowerCase();
        const matches = availableTags.filter((tag) => {
            if (selectedEntries.includes(tag.id)) {
                return false;
            }
            if (query === '') {
                return true;
            }
            return tag.title.toLowerCase().includes(query);
        });

        suggestionsEl.innerHTML = '';

        if (!matches.length) {
            suggestionsEl.hidden = true;
            return;
        }

        matches.forEach((tag) => {
            const btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'dc-suggestion-item';
            btn.textContent = tag.title;

            btn.addEventListener('mousedown', (event) => {
                event.preventDefault();
                addExistingTag(tag.id);
                input.focus();
            });

            suggestionsEl.appendChild(btn);
        });

        suggestionsEl.hidden = false;
    };

    input.addEventListener('focus', renderSuggestions);
    input.addEventListener('click', renderSuggestions);
    input.addEventListener('input', renderSuggestions);

    input.addEventListener('keydown', (event) => {
        if (event.key === 'Enter') {
            event.preventDefault();
            confirmTypedTag();
        }
    });

    input.addEventListener('blur', () => {
        setTimeout(() => {
            suggestionsEl.hidden = true;
            confirmTypedTag();
        }, 140);
    });

    syncHiddenInputs();
    renderSelectedChips();
}
