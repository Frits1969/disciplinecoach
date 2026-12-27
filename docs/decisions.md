# Architectural Decisions

## Version 0.2.3

Release / Uitgave: 2026-12-27

---

# Nederlands

## Overzicht

Dit document legt belangrijke architecturale en functionele keuzes vast voor DisciplineCoach (`com_disciplinecoach`).

---

## ADR-001 — Joomla-first Architectuur

### Status
Geaccepteerd

### Context
DisciplineCoach draait binnen Joomla 6.2+ en moet aansluiten bij moderne Joomla-conventies.

### Beslissing
Gebruik Joomla's MVC-architectuur, Dependency Injection (`provider.php`), Query Builder, Form API, Toolbar API, ACL en Content Languages.

### Gevolgen
- Betere onderhoudbaarheid
- Minder maatwerk-hacks
- Duidelijke structuur voor uitbreidingen

---

## ADR-002 — Meertaligheid via Gescheiden Tabbladen en Vertaaltabellen

### Status
Geaccepteerd

### Context
Disciplines, oefeningen, tags en materialen moeten in meerdere talen beschikbaar zijn.

### Beslissing
Scheid taalonafhankelijke kernrecords (`#__dc_disciplines`, `#__dc_exercises`, `#__dc_tags`, `#__dc_exercise_materials`) van taalgebonden vertaaltabellen (`_lang`), en toon vertalingen in het formulier via taaltabbladen.

### Gevolgen
- Eenvoudig toevoegen van nieuwe talen
- Duidelijke datastructuur
- Extra joins bij queries, ondervangen met taalfallback in overzichten en detailweergave
- Bestaande tags en materialen worden bij selectie in alle beschikbare talen van de oefening ingevuld
- Nieuwe tags en materialen vragen per andere taal om een vertaalvoorstel

---

## ADR-003 — Memberships als Koppeling tussen Gebruikers en Disciplines

### Status
Geaccepteerd

### Context
Een trainer kan bij meerdere disciplines betrokken zijn.

### Beslissing
Gebruik een koppeltabel (`#__dc_discipline_memberships`) in plaats van een direct veld op de gebruiker of discipline.

### Gevolgen
- Flexibele N:M-relatie
- Eenvoudige plek voor moderatorstatus (`is_moderator`)
- Directe bron voor unieke trainerstellingen (`trainer_count`) per discipline

---

## ADR-004 — Discipline Requests als Workflow

### Status
Geaccepteerd

### Context
Gebruikers moeten nieuwe disciplines kunnen voorstellen zonder direct beheerrechten te hebben.

### Beslissing
Gebruik een aparte workflowtabel (`#__dc_discipline_requests`) met statussen `pending`, `approved` en `rejected`.

### Gevolgen
- Transparante beoordeling
- Historie blijft behouden
- Eenvoudige koppeling met dashboardstatistieken

---

## ADR-005 — Gescheiden Oefeningen-, Tag- en Materiaaltabellen

### Status
Geaccepteerd

### Context
Oefeningen moeten meertalig zijn, doorzoekbaar op materialen en koppelbaar aan discipline-gebonden tags zonder vrije tekstduplicatie.

### Beslissing
Splits de oefeningopslag in `#__dc_exercises`, `#__dc_exercises_lang`, `#__dc_tags`, `#__dc_tags_lang`, `#__dc_exercise_tag_map`, de disciplinecatalogus `#__dc_exercise_materials`, `#__dc_exercise_materials_lang` en de oefeningkoppeltabel `#__dc_exercise_material_map`. Sla de benodigde hoeveelheid op als `quantity` in de oefening-materiaalkoppeling, omdat een hoeveelheid per oefening verschilt en niet bij het gedeelde materiaal hoort. Registreer ook `com_disciplinecoach.exercise` in `#__content_types`.

### Gevolgen
- Herbruikbare tags en materialen per discipline; oefeningen bewaren alleen koppelingen naar de materiaalcatalogus
- De materiaalaantallen staan op de oefening-materiaalkoppeling en worden niet per taal gedupliceerd; nieuwe invoer vereist een positief geheel getal
- Strikte scheiding tussen taalgebonden velden bij het bewerken
- Duidelijke uitbreidingsbasis voor bibliotheken en trainingsplannen

---

## ADR-006 — Taalwisseling met Behoud van Context

### Status
Geaccepteerd

### Context
Bij het wisselen van websitetaal op de frontend viel de gebruiker soms terug op de verkeerde view of een verkeerd `Itemid`.

### Beslissing
Implementeer `RouterServiceInterface` (`Site\Service\Router`) en `AssociationServiceInterface` (`Site\Helper\AssociationHelper`, `Administrator\Helper\AssociationsHelper`) zodat view, `discipline_id`, `id`, `layout` en het taalgebonden menu-item behouden blijven. Voor `view=metadata` blijven ook `layout=tags|materials` en de geselecteerde discipline behouden; als er geen metadata-menu-item voor de doeltaal is, wordt het discipline-menu-item gebruikt.

### Gevolgen
- Consistente meertalige navigatie
- Behoud van hetzelfde oefening-ID over talen heen
- Behoud van de moderatorpagina en discipline bij taalwisseling

---

## ADR-007 — Afbeeldingsopslag & Media-architectuur per Discipline

### Status
Geaccepteerd (0.2.1)

### Context
Trainers willen afbeeldingen bij oefeningen kunnen uploaden, vervangen en verwijderen zonder handmatige serverconfiguratie.

### Beslissing
Breng afbeeldingsvalidatie en bestandsbeheer onder in `ExerciseImageService` (limiet 5 MB, MIME-controle via `getimagesize()`, 16-hex bestandsnamen, opslag onder `images/disciplinecoach/exercises/<discipline_id>/`) en laat `script.php` bij installatie en upgrade de mappen `images/disciplinecoach/` en `images/disciplinecoach/exercises/` (met `index.html`) aanmaken.

### Gevolgen
- Voorkomt ontbrekende mappen na installatie of update
- Beschermt media-uploads tegen ongeldige bestandstypen en naamconflicten
- Bereidt latere herbruikbare basisafbeeldingen voor

---

## ADR-008 — PHP 8+ Referentieveiligheid in Database-aanroepen

### Status
Geaccepteerd (0.2.1)

### Context
Onder PHP 8+ leiden inline `(object)`-casts bij `insertObject()` en `updateObject()` tot fouten of onverwacht gedrag bij pass-by-reference.

### Beslissing
Gebruik expliciete objectvariabelen bij `insertObject()` en `updateObject()` in `ExerciseModel` (en controleer helpers zoals `ExerciseMetadataHelper`) in plaats van inline `(object)`-casts.

### Gevolgen
- Stabiele werking op moderne PHP-versies (PHP 8.2+ / 8.5+)
- Duidelijkere mutatie van primary keys en velden tijdens opslag

---

### Componentinformatie

- **Component:** DisciplineCoach (`com_disciplinecoach`)
- **Versie:** 0.2.3
- **Auteur:** Frits van Leeuwen

---

# English

## Overview

This document records key architectural and functional decisions for DisciplineCoach (`com_disciplinecoach`).

---

## ADR-001 — Joomla-First Architecture

### Status
Accepted

### Context
DisciplineCoach runs inside Joomla 6.2+ and should follow modern Joomla conventions.

### Decision
Use Joomla's MVC architecture, Dependency Injection (`provider.php`), Query Builder, Form API, Toolbar API, ACL and Content Languages.

### Consequences
- Better maintainability
- Fewer custom workarounds
- Clear structure for future extensions

---

## ADR-002 — Multilingual Content via Tabs and Translation Tables

### Status
Accepted

### Context
Disciplines, exercises, tags and materials must be available in multiple languages.

### Decision
Separate language-neutral core records (`#__dc_disciplines`, `#__dc_exercises`, `#__dc_tags`, `#__dc_exercise_materials`) from language-specific translation tables (`_lang`), and expose translations in the editor via language tabs.

### Consequences
- Easy addition of new languages
- Clear data model
- Additional joins in queries, mitigated by language fallback in overviews and detail views
- Moderators can edit tags and materials only for their own discipline; the frontend model enforces moderator membership server-side.

---

## ADR-003 — Memberships as User-Discipline Mapping

### Status
Accepted

### Context
A trainer can participate in multiple disciplines.

### Decision
Use a junction table (`#__dc_discipline_memberships`) instead of direct fields on users or disciplines.

### Consequences
- Flexible N:M relationship
- Natural place for moderator status (`is_moderator`)
- Direct source for unique trainer counts (`trainer_count`) per discipline

---

## ADR-004 — Discipline Requests as a Workflow

### Status
Accepted

### Context
Users should be able to propose new disciplines without administrative access.

### Decision
Use a dedicated workflow table (`#__dc_discipline_requests`) with statuses `pending`, `approved` and `rejected`.

### Consequences
- Transparent review process
- Preserved request history
- Straightforward dashboard metrics

---

## ADR-005 — Separated Exercise, Tag and Material Tables

### Status
Accepted

### Context
Exercises must be multilingual, searchable by materials and linkable to discipline-scoped tags without free-text duplication.

### Decision
Split exercise persistence across `#__dc_exercises`, `#__dc_exercises_lang`, `#__dc_tags`, `#__dc_tags_lang`, `#__dc_exercise_tag_map`, the discipline-scoped `#__dc_exercise_materials` catalog, `#__dc_exercise_materials_lang` and the `#__dc_exercise_material_map` exercise link table. Store each required amount as `quantity` on the exercise-material link because an amount varies by exercise and does not belong to the shared material. Also register `com_disciplinecoach.exercise` in `#__content_types`.

### Consequences
- Reusable tags and materials per discipline; exercises store links to catalog materials
- Material quantities belong to the exercise-material link and are not duplicated by language; new input requires a positive whole number
- Strict per-language separation when editing
- Clear foundation for libraries and training plans

---

## ADR-006 — Context-Preserving Language Switching

### Status
Accepted

### Context
Switching site language on the frontend could drop the active view or resolve an unintended `Itemid`.

### Decision
Implement `RouterServiceInterface` (`Site\Service\Router`) and `AssociationServiceInterface` (`Site\Helper\AssociationHelper`, `Administrator\Helper\AssociationsHelper`) so view, `discipline_id`, `id`, `layout` and the language-appropriate menu item are preserved. For `view=metadata`, preserve `layout=tags|materials` and the selected discipline; use the discipline menu item when the target language has no metadata menu item.

### Consequences
- Consistent multilingual navigation
- Shared exercise identity across languages
- Preserve the moderator page and discipline when switching languages

---

## ADR-007 — Per-Discipline Image Storage & Media Architecture

### Status
Accepted (0.2.1)

### Context
Trainers need to upload, replace and delete exercise images without manual server setup.

### Decision
Centralize image validation and file management in `ExerciseImageService` (5 MB limit, `getimagesize()` MIME check, 16-hex filenames, stored under `images/disciplinecoach/exercises/<discipline_id>/`) and have `script.php` create `images/disciplinecoach/` and `images/disciplinecoach/exercises/` (with `index.html`) on install and upgrade.

### Consequences
- Prevents missing directories after install or upgrade
- Protects media uploads against invalid file types and naming collisions
- Prepares future reusable base images

---

## ADR-008 — PHP 8+ Reference Safety in Database Calls

### Status
Accepted (0.2.1)

### Context
Under PHP 8+, inline `(object)` casts in `insertObject()` and `updateObject()` cause errors or unexpected pass-by-reference behavior.

### Decision
Use explicit object variables for `insertObject()` and `updateObject()` in `ExerciseModel` (and verify helpers such as `ExerciseMetadataHelper`) instead of inline `(object)` casts.

### Consequences
- Reliable execution on modern PHP versions (PHP 8.2+ / 8.5+)
- Clearer primary-key and field mutation during persistence

---

### Component Information

- **Component:** DisciplineCoach (`com_disciplinecoach`)
- **Version:** 0.2.3
- **Author:** Frits van Leeuwen
