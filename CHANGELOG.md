# CHANGELOG

All notable changes to DisciplineCoach are documented in this file.

This changelog serves both Dutch-speaking and English-speaking users and contributors.

---

# Nederlands

## [0.2.0] - 2026-12-16

### Samenvatting

Versie 0.2.0 markeert de overgang van puur disciplinebeheer naar daadwerkelijke trainingsinhoud. Trainers kunnen nu binnen hun geselecteerde disciplines meertalige oefeningen aanmaken, beheren, doorzoeken en delen.

---

### Toegevoegd

#### Activiteitenkeuze op Disciplinekaarten

- Activiteitenkeuze-dialoog toegevoegd wanneer een trainer op een geselecteerde disciplinekaart klikt.
- Directe actie **Oefening uitwerken** toegevoegd die naar het oefeningenoverzicht van de discipline navigeert.
- Voorbereide actie **Trainingsvoorbereiding maken** toegevoegd met status *Binnenkort beschikbaar*.

#### Frontend Oefeningenoverzicht (`view=exercises`)

- Nieuw oefeningenoverzicht per discipline voor ingelogde leden van die discipline.
- Nieuw Joomla menu-itemtype voor het oefeningenoverzicht (`site/tmpl/exercises/default.xml`).
- Zoekfunctie op woorden (titel, doel, materialen, samenvatting).
- Filteren op discipline-gebonden tags met suggesties en actieve filterchips.
- Filteren op status (*Alle statussen*, *Gepubliceerd*, *Concept*).
- Sorteren op titel of status.
- Herkenning van eigen oefeningen (*Eigen oefening*) en paginering.
- Taalfallback naar `nl-NL` of een andere beschikbare vertaling zodat oefeningen bij elke websitetaal zichtbaar blijven.

#### Frontend Oefeningformulier & Detailweergave (`view=exercise`)

- Nieuw formulier voor het aanmaken en bewerken van oefeningen (`layout=edit`) met taaltabbladen per Joomla Content Language (standaard geopend op de actieve taal van de gebruiker).
- Meertalige velden voor titel, alias, doel, uitvoering en aanwijzingen.
- Statusbeheer (*Concept* / *Gepubliceerd*) en acties voor *Opslaan*, *Opslaan en sluiten* en *Annuleren*.
- Alleen-lezen detailweergave (`default.php`) voor gepubliceerde oefeningen of oefeningen van andere trainers, met knop *Oefening wijzigen* voor de eigenaar.

#### Meertalige Tags en Materialen per Discipline

- Discipline-gebonden meertalige tags (`#__dc_tags`, `#__dc_tags_lang`, `#__dc_exercise_tag_map`) met automatische suggesties, aanmaakbevestiging en strikte taalscheiding per taal.
- Gestructureerde meertalige materialen (`#__dc_exercise_materials`, `#__dc_exercise_materials_lang`) met directe invoer, suggesties vanuit de discipline en strikte taalscheiding per taal.

#### Database & Installatie

- Nieuwe databasetabellen toegevoegd aan `install.sql` en `uninstall.sql`:
  - `#__dc_exercises`
  - `#__dc_exercises_lang`
  - `#__dc_tags`
  - `#__dc_tags_lang`
  - `#__dc_exercise_tag_map`
  - `#__dc_exercise_materials`
  - `#__dc_exercise_materials_lang`
- Kolom `tags_parent_id` toegevoegd aan `#__dc_disciplines`.
- Registratie van contenttype `com_disciplinecoach.exercise` in `#__content_types` via `install.sql` en `script.php`.

#### Meertalige Routing & Taalwisseling

- Frontend `Router` (`site/src/Service/Router.php`), `AssociationHelper` (`site/src/Helper/AssociationHelper.php`) en administrator `AssociationsHelper` (`administrator/src/Helper/AssociationsHelper.php`) toegevoegd.
- `DisciplineCoachComponent` uitgebreid met `AssociationServiceInterface` en `RouterServiceInterface` en geregistreerd in `administrator/services/provider.php`.
- Taalwisseling behoudt automatisch de actieve view, `discipline_id`, `id`, `layout` en het bijbehorende taalmenu-item (`Itemid`).

#### Talen & Documentatie

- Nederlandse en Engelse taalbestanden uitgebreid voor het oefeningenoverzicht, het oefeningformulier, materialen, tags, meldingen en menu-items.
- Complete projectdocumentatie bijgewerkt naar versie 0.2.0 in zowel Nederlands als Engels (`README.md`, `VISION.md`, `ROADMAP.md`, `CHANGELOG.md`, `docs/architecture.md`, `docs/database.md`, `docs/decisions.md`, `docs/glossary.md`).

---

### Gewijzigd & Verbeterd

- Updatescript `0.2.0.sql` ingericht en verouderde tussenliggende SQL-updatescripts (`0.1.3.sql` t/m `0.1.6.sql`) opgeruimd; schone installaties bouwen het volledige schema op via `install.sql`.
- Frontend disciplinekeuze (`DisciplinesModel`, `default.php`, CSS en JS) uitgebreid met interactie voor het openen van oefeningen per geselecteerde discipline.

---

### Huidige Status

Beschikbare functionaliteit in versie 0.2.0:

- Disciplinebeheer (Administrator)
- Membershipbeheer & Moderatorbeheer
- Discipline Requests workflow
- Dashboard statistieken & Moderator-indicatoren (👑)
- Meertalige disciplines, oefeningen, tags en materialen
- Frontend oefeningenoverzicht, zoek- en filteropties, aanmaken/bewerken en detailweergave
- Meertalige frontend routing en taalwisseling

---

### Volgende Aandachtsgebieden

Gepland voor komende versies:

- Afbeeldingen toevoegen en basisafbeeldingen voor oefeningen
- Oefeningen archiveren, verwijderen en tijdsduur beheren
- Oefenbibliotheken en favorieten
- Oefeningen kopiëren en verbeteren (samenwerking & moderatortools)
- Trainingsblokken en volledige trainingsplannen
- Uitbreiding van dashboardstatistieken (aantal oefeningen, trainingsplannen, moderators)

---

### Componentinformatie

- **Component:** DisciplineCoach (`com_disciplinecoach`)
- **Status:** Release 0.2.0
- **Auteur:** Frits van Leeuwen

---

# English

## [0.2.0] - 2026-12-16

### Summary

Version 0.2.0 marks the transition from pure discipline administration to active training content. Trainers can now create, manage, search and share multilingual exercises within their selected disciplines.

---

### Added

#### Activity Choice on Discipline Cards

- Added an activity choice dialog when a trainer clicks a selected discipline card.
- Added the **Create an exercise** action navigating to the discipline's exercises overview.
- Added the prepared **Create a training plan** action marked as *Coming soon*.

#### Frontend Exercises Overview (`view=exercises`)

- Added the per-discipline exercises overview for logged-in members of that discipline.
- Added a Joomla menu item type for the exercises overview (`site/tmpl/exercises/default.xml`).
- Added word search across title, goal, materials and summary.
- Added filtering by discipline-scoped tags with suggestions and active filter chips.
- Added filtering by status (*All statuses*, *Published*, *Draft*).
- Added sorting by title or status.
- Added ownership indicator (*Own exercise*) and pagination.
- Added language fallback to `nl-NL` or another available translation so exercises remain visible across site languages.

#### Frontend Exercise Form & Detail View (`view=exercise`)

- Added the frontend exercise creation and edit form (`layout=edit`) with language tabs per Joomla Content Language (defaulting to the user's active language).
- Added multilingual fields for title, alias, goal, instructions and points of attention.
- Added status selection (*Draft* / *Published*) and *Save*, *Save and close* and *Cancel* actions.
- Added the read-only detail view (`default.php`) for published exercises or exercises by other trainers, with an *Edit exercise* button for the owner.

#### Discipline-Scoped Multilingual Tags and Materials

- Added discipline-scoped multilingual tags (`#__dc_tags`, `#__dc_tags_lang`, `#__dc_exercise_tag_map`) with autocomplete suggestions, creation confirmation and strict per-language separation.
- Added structured multilingual materials (`#__dc_exercise_materials`, `#__dc_exercise_materials_lang`) with direct input, discipline-level suggestions and strict per-language separation.

#### Database & Installation

- Added new database tables to `install.sql` and `uninstall.sql`:
  - `#__dc_exercises`
  - `#__dc_exercises_lang`
  - `#__dc_tags`
  - `#__dc_tags_lang`
  - `#__dc_exercise_tag_map`
  - `#__dc_exercise_materials`
  - `#__dc_exercise_materials_lang`
- Added `tags_parent_id` column to `#__dc_disciplines`.
- Registered content type `com_disciplinecoach.exercise` in `#__content_types` via `install.sql` and `script.php`.

#### Multilingual Routing & Language Switching

- Added frontend `Router` (`site/src/Service/Router.php`), `AssociationHelper` (`site/src/Helper/AssociationHelper.php`) and administrator `AssociationsHelper` (`administrator/src/Helper/AssociationsHelper.php`).
- Updated `DisciplineCoachComponent` to implement `AssociationServiceInterface` and `RouterServiceInterface`, registered in `administrator/services/provider.php`.
- Language switching automatically preserves the active view, `discipline_id`, `id`, `layout` and language-matching menu `Itemid`.

#### Languages & Documentation

- Expanded Dutch and English language files for the exercises overview, exercise form, materials, tags, validation messages and menu items.
- Updated all project documentation to version 0.2.0 in both Dutch and English (`README.md`, `VISION.md`, `ROADMAP.md`, `CHANGELOG.md`, `docs/architecture.md`, `docs/database.md`, `docs/decisions.md`, `docs/glossary.md`).

---

### Changed & Improved

- Configured `0.2.0.sql` update script and removed superseded intermediate SQL update scripts (`0.1.3.sql`–`0.1.6.sql`); fresh installations build the full schema from `install.sql`.
- Updated frontend discipline selection (`DisciplinesModel`, `default.php`, CSS and JS) to support launching exercises from selected discipline cards.

---

### Current State

Available functionality in version 0.2.0:

- Discipline Management (Administrator)
- Membership & Moderator Management
- Discipline Requests Workflow
- Dashboard Statistics & Moderator Indicators (👑)
- Multilingual Disciplines, Exercises, Tags and Materials
- Frontend Exercises Overview, Search & Filters, Create/Edit Form and Detail View
- Multilingual Frontend Routing and Language Switching

---

### Next Focus Areas

Planned for upcoming versions:

- Exercise image uploads and shared base images
- Exercise archiving, deletion and duration management in the UI
- Exercise libraries and favorites
- Copying and improving exercises (collaboration & moderator review tools)
- Training blocks and complete training plans
- Expanded dashboard statistics (exercise count, training plan count, moderator count)

---

### Component Information

- **Component:** DisciplineCoach (`com_disciplinecoach`)
- **Status:** Release 0.2.0
- **Author:** Frits van Leeuwen
