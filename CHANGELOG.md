# CHANGELOG

All notable changes to DisciplineCoach are documented in this file.

This changelog serves both Dutch-speaking and English-speaking users and contributors.

---

# Nederlands

## [0.2.3] - 2026-12-27

### Samenvatting

Versie 0.2.3 breidt het frontend-oefeningformulier en de oefeningweergave uit met beheer van vertalingen, materiaalafbeeldingen en materiaalaantallen.

### Toegevoegd

- **Oefeningsafbeeldingen in de weergave**: afbeeldingen worden in het oefeningenoverzicht op maximaal 150 × 150 pixels en in de detail- en mutatieweergave op maximaal 500 × 500 pixels getoond.
- **Materiaalafbeeldingen**: trainers en moderators kunnen JPG-, PNG- en WebP-afbeeldingen uploaden (maximaal 512 KB en 400 × 400 pixels); ze worden bij benodigde materialen in de detail- en mutatieweergave op 100 × 100 pixels getoond.
- **Materiaalaantallen**: trainers geven per geselecteerd materiaal een verplicht geheel aantal vanaf 1 op. Dit aantal is per oefening opgeslagen, niet per taal. Bestaande koppelingen blijven leeg en vereisen invoer bij het opslaan.
- **Database-upgrade**: `script.php` voegt ontbrekende kolommen bij installatie of update toe. De handmatige phpMyAdmin-SQL voor `quantity` staat in [`docs/sql/material-quantity-upgrade-0.2.3.sql`](docs/sql/material-quantity-upgrade-0.2.3.sql); vervang `#__` door de databaseprefix.

### Gewijzigd & Verbeterd

- **Tagvertalingen bewerken**: klik op een geselecteerde tag om de vertaling per beschikbare taal in te voeren of aan te passen. De wijzigingen worden bij het opslaan van de oefening bewaard.
- **Materiaalvertalingen bewerken**: klik op een geselecteerd materiaal om de vertalingen per beschikbare taal in te voeren of aan te passen. De wijzigingen worden bij het opslaan van de oefening in de gedeelde materiaalcatalogus bewaard.
- **Detailweergave**: materiaalaantallen worden naast de materialen getoond en tags worden met komma's gescheiden.

### Componentinformatie

- **Component:** DisciplineCoach (`com_disciplinecoach`)
- **Status:** Release 0.2.3
- **Auteur:** Frits van Leeuwen

## [0.2.2] - 2026-12-19

### Samenvatting

Versie 0.2.2 verbetert het meertalige beheer van tags en benodigde materialen en geeft disciplinemoderators beheerfuncties voor hun eigen discipline.

### Toegevoegd

- **Moderatorbeheer vanuit de disciplinekeuze**: moderators zien kaarten om tags en materialen van hun discipline te beheren.
- **Tagbeheer**: tags toevoegen, vertalingen wijzigen en tags verwijderen; verwijderen haalt de tag ook weg bij gekoppelde oefeningen.
- **Overzicht tags en materialen**: bestaande items alfabetisch in tabellen tonen met de beschikbare talen naast elkaar.
- **Actieknoppen**: opslaan en verwijderen gebruiken Joomla-iconen met toegankelijke labels.
- **Materiaalbeheer**: materialen rechtstreeks aan de disciplinecatalogus toevoegen, vertalingen wijzigen en materialen verwijderen. Materialen die via een oefening worden ingevoerd, worden ook aan de catalogus toegevoegd.

### Gewijzigd & Verbeterd

- **Synchronisatie bij bestaande items**: bij selectie worden bestaande tags en materialen met hun beschikbare vertalingen automatisch toegevoegd aan de oefening.
- **Vertaalvoorstellen**: nieuwe tags en materialen kunnen per andere beschikbare taal een vertaling krijgen.
- **Server-side materiaalvertalingen**: bij opslaan worden ontbrekende vertalingen van herkende bestaande materialen aangevuld vanuit de materiaalvertaaltabel.
- **Databasebindingen moderatorpagina's**: vaste waarden worden vooraf in variabelen gezet zodat de tag- en materiaalpagina's correct laden op PHP 8+.
- **Joomla-controllercompatibiliteit**: de interne actiehelper heeft een eigen naam gekregen om conflicten met `BaseController::execute()` te voorkomen.
- **Taalwissel op moderatorpagina's**: bij het wisselen van taal blijven de gekozen tag- of materiaalpagina en discipline behouden.
- **Gedeelde materiaalcatalogus**: materialen zijn disciplinegebonden catalogusitems en worden via een koppeltabel aan oefeningen gekoppeld.
- **Veiligheid**: beheerpagina's en acties vereisen een ingelogde moderator van de betreffende discipline en gebruiken Joomla-formuliertokens.
- **Documentatie**: README, visie, roadmap, architectuur-, database- en beslissingsdocumentatie bijgewerkt.

### Database & Upgrade

- `install.sql` maakt de disciplinegebonden materiaalcatalogus en de oefeningkoppeltabel aan. De componentversie blijft 0.2.2; bestaande installaties moeten eenmalig de phpMyAdmin-SQL uitvoeren uit [`docs/sql/material-catalog-upgrade-moofe.sql`](docs/sql/material-catalog-upgrade-moofe.sql), na een databaseback-up.

### Componentinformatie

- **Component:** DisciplineCoach (`com_disciplinecoach`)
- **Status:** Release 0.2.2
- **Auteur:** Frits van Leeuwen

## [0.2.1] - 2026-12-18

### Samenvatting

Versie 0.2.1 is een stabiele uitbreidings- en kwaliteitsrelease bovenop 0.2.0. Trainers kunnen nu afbeeldingen uploaden, vervangen en verwijderen bij oefeningen, de installer maakt automatisch de benodigde mediamappen aan, PHP 8+ referentiefouten bij database-aanroepen zijn opgelost en het backoffice-overzicht van disciplines toont en sorteert het aantal trainers.

---

### Toegevoegd

- **Afbeeldingen bij oefeningen**: uploaden, vervangen en verwijderen van afbeeldingen via `ExerciseImageService`, met een limiet van 5 MB, MIME-validatie via `getimagesize()`, 16-hex bestandsnamen en opslag onder `images/disciplinecoach/exercises/<discipline_id>/`.
- **Automatische mediamappen**: `script.php` maakt bij installatie en upgrade `images/disciplinecoach/` en `images/disciplinecoach/exercises/` (inclusief `index.html`-bescherming) aan.
- **Backoffice Disciplines — trainerskolom**: kolom en sorteerbaarheid (`trainer_count`) toegevoegd aan `DisciplinesModel.php` en `administrator/tmpl/disciplines/default.php` op basis van unieke leden uit `#__dc_discipline_memberships`.
- **Vertaalsleutels voor uploads**: `COM_DISCIPLINECOACH_EXERCISE_IMAGE_UPLOAD_FAILED`, `COM_DISCIPLINECOACH_EXERCISE_IMAGE_TOO_LARGE` en `COM_DISCIPLINECOACH_EXERCISE_IMAGE_INVALID_TYPE` toegevoegd in `nl-NL` en `en-GB`.

### Gewijzigd & Verbeterd

- **Modulaire oefeningarchitectuur**: oefeninglogica opgesplitst in `ExerciseModel`, `ExerciseImageService` en `ExerciseMetadataHelper`.
- **PHP 8+ referentieveiligheid**: inline `(object)`-casts bij `insertObject()` en `updateObject()` vervangen door objectvariabelen in `ExerciseModel` (o.a. `updateExercise()`, `saveCustomTags()` en `saveExerciseMaterials()`) en gecontroleerd in `ExerciseMetadataHelper`.
- **Installer & XML**: `com_disciplinecoach.xml` en `script.php` bijgewerkt voor mediamappen, content types en release `0.2.1`.
- **Taalbestanden**: administrator `.ini`-bestanden (`nl-NL` en `en-GB`) opgeschoond (dubbele sleutels verwijderd) en voorzien van uniforme kolomkoppen.
- **Documentatie**: projectdocumentatie bijgewerkt naar versie `0.2.1` in zowel Nederlands als Engels.

---

### Huidige Status

Beschikbare functionaliteit in versie 0.2.1:

- Disciplinebeheer (Administrator), inclusief aantal trainers per discipline en sortering
- Membershipbeheer & Moderatorbeheer
- Discipline Requests workflow
- Dashboard statistieken & Moderator-indicatoren (👑)
- Meertalige disciplines, oefeningen, tags en materialen
- Afbeeldingen uploaden, vervangen en verwijderen bij oefeningen
- Frontend oefeningenoverzicht, zoek- en filteropties, aanmaken/bewerken en detailweergave
- Meertalige frontend routing en taalwisseling

---

### Componentinformatie

- **Component:** DisciplineCoach (`com_disciplinecoach`)
- **Status:** Release 0.2.1
- **Auteur:** Frits van Leeuwen

---

## [0.2.0] - 2026-12-16

### Samenvatting

Versie 0.2.0 markeert de overgang van puur disciplinebeheer naar daadwerkelijke trainingsinhoud. Trainers kunnen binnen hun geselecteerde disciplines meertalige oefeningen aanmaken, beheren, doorzoeken en delen.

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

### Componentinformatie

- **Component:** DisciplineCoach (`com_disciplinecoach`)
- **Status:** Release 0.2.0
- **Auteur:** Frits van Leeuwen

---

# English

## [0.2.3] - 2026-12-27

### Summary

Version 0.2.3 extends the frontend exercise form and detail view with translation management, material images and material quantities.

### Added

- **Exercise image display**: images are limited to 150 × 150 pixels in the exercises overview and 500 × 500 pixels in detail and edit views.
- **Material images**: trainers and moderators can upload JPG, PNG and WebP images (up to 512 KB and 400 × 400 pixels); images appear beside required materials at 100 × 100 pixels in detail and edit views.
- **Material quantities**: trainers enter a required whole number of at least 1 for each selected material. The quantity belongs to the exercise link, not a translation. Existing links remain empty and require input before saving.
- **Database upgrade**: `script.php` adds missing columns during install or update. Manual phpMyAdmin SQL for `quantity` is in [`docs/sql/material-quantity-upgrade-0.2.3.sql`](docs/sql/material-quantity-upgrade-0.2.3.sql); replace `#__` with the database prefix.

### Changed & Improved

- **Edit tag translations**: click a selected tag to enter or update its translation in each available language. Changes are saved when the exercise is saved.
- **Edit material translations**: click a selected material to enter or update translations in each available language. Changes are saved to the shared material catalog when the exercise is saved.
- **Detail view**: material quantities are shown beside materials and tags are separated by commas.

### Component Information

- **Component:** DisciplineCoach (`com_disciplinecoach`)
- **Status:** Release 0.2.3
- **Author:** Frits van Leeuwen

## [0.2.2] - 2026-12-19

### Summary

Version 0.2.2 improves multilingual management of tags and required materials and gives discipline moderators management tools for their own discipline.

### Added

- **Moderator tools in discipline selection**: moderators see cards to manage tags and materials for their discipline.
- **Tag management**: add tags, edit translations and delete tags; deletion also removes the tag from linked exercises.
- **Tag and material overview**: display existing items alphabetically in tables with available languages side by side.
- **Action buttons**: save and delete use Joomla icons with accessible labels.
- **Material management**: add materials directly to the discipline catalog, edit translations and delete materials. Materials entered through an exercise are also added to the catalog.

### Changed & Improved

- **Existing-item synchronization**: selecting an existing tag or material automatically adds its available translations to the exercise.
- **Translation prompts**: new tags and materials can receive a translation for each other available language.
- **Server-side material translations**: saving an exercise fills missing translations for recognized existing materials from the material translation table.
- **Moderator page database bindings**: fixed values are assigned to variables before binding so the tag and material pages load correctly on PHP 8+.
- **Joomla controller compatibility**: renamed the internal action helper to avoid conflicting with `BaseController::execute()`.
- **Moderator page language switching**: preserve the selected tag or material page and discipline when changing languages.
- **Shared material catalog**: materials are discipline-scoped catalog items linked to exercises through a mapping table.
- **Security**: management pages and actions require an authenticated moderator of the relevant discipline and use Joomla form tokens.
- **Documentation**: updated the README, vision, roadmap, architecture, database and decision documents.

### Database & Upgrade

- `install.sql` creates the discipline-scoped material catalog and exercise mapping table. The component remains at version 0.2.2; existing installations must run the phpMyAdmin SQL in [`docs/sql/material-catalog-upgrade-moofe.sql`](docs/sql/material-catalog-upgrade-moofe.sql) once, after backing up the database.

### Component Information

- **Component:** DisciplineCoach (`com_disciplinecoach`)
- **Status:** Release 0.2.2
- **Author:** Frits van Leeuwen

## [0.2.1] - 2026-12-18

### Summary

Version 0.2.1 is a stable feature and quality release on top of 0.2.0. Trainers can now upload, replace and delete exercise images, the installer automatically creates the required media folders, PHP 8+ reference-passing issues in database calls are resolved, and the backoffice disciplines overview displays and sorts by trainer count.

---

### Added

- **Exercise images**: upload, replace and delete images via `ExerciseImageService`, with a 5 MB limit, `getimagesize()` MIME validation, 16-hex filenames and storage under `images/disciplinecoach/exercises/<discipline_id>/`.
- **Automatic media directories**: `script.php` creates `images/disciplinecoach/` and `images/disciplinecoach/exercises/` (with `index.html` protection) during install and upgrade.
- **Backoffice Disciplines — trainer count column**: added a sortable `trainer_count` column to `DisciplinesModel.php` and `administrator/tmpl/disciplines/default.php` based on unique members in `#__dc_discipline_memberships`.
- **Upload error language keys**: added `COM_DISCIPLINECOACH_EXERCISE_IMAGE_UPLOAD_FAILED`, `COM_DISCIPLINECOACH_EXERCISE_IMAGE_TOO_LARGE` and `COM_DISCIPLINECOACH_EXERCISE_IMAGE_INVALID_TYPE` in `nl-NL` and `en-GB`.

### Changed & Improved

- **Modular exercise architecture**: split exercise logic into `ExerciseModel`, `ExerciseImageService` and `ExerciseMetadataHelper`.
- **PHP 8+ reference safety**: replaced inline `(object)` casts in `insertObject()` and `updateObject()` calls with object variables in `ExerciseModel` (including `updateExercise()`, `saveCustomTags()` and `saveExerciseMaterials()`) and verified `ExerciseMetadataHelper`.
- **Installer & XML**: updated `com_disciplinecoach.xml` and `script.php` for media folders, content types and release `0.2.1`.
- **Language files**: cleaned up administrator `.ini` files (`nl-NL` and `en-GB`), removing duplicate keys and aligning column headers.
- **Documentation**: updated project documentation to version `0.2.1` in both Dutch and English.

---

### Current State

Available functionality in version 0.2.1:

- Discipline Management (Administrator), including trainer counts and sorting
- Membership & Moderator Management
- Discipline Requests Workflow
- Dashboard Statistics & Moderator Indicators (👑)
- Multilingual Disciplines, Exercises, Tags and Materials
- Exercise image uploads, replacements and deletions
- Frontend Exercises Overview, Search & Filters, Create/Edit Form and Detail View
- Multilingual Frontend Routing and Language Switching

---

### Component Information

- **Component:** DisciplineCoach (`com_disciplinecoach`)
- **Status:** Release 0.2.1
- **Author:** Frits van Leeuwen

---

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

### Component Information

- **Component:** DisciplineCoach (`com_disciplinecoach`)
- **Status:** Release 0.2.0
- **Author:** Frits van Leeuwen
