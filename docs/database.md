# DisciplineCoach Database Schema

## Version 0.2.1

Release / Uitgave: 2026-12-18

---

# Nederlands

## Overzicht

DisciplineCoach maakt gebruik van een relationeel database-ontwerp met strikte scheiding tussen taalonafhankelijke kernrecords en taalgebonden vertaaltabellen (`_lang`).

Alle tabelnamen gebruiken de Joomla-prefix `#__dc_`.

---

## Tabellenoverzicht

| Tabel | Beschrijving |
| --- | --- |
| `#__dc_disciplines` | Hoofdtabel voor disciplines |
| `#__dc_disciplines_lang` | Meertalige titels en aliassen per discipline |
| `#__dc_discipline_memberships` | Koppeling tussen gebruikers en disciplines, inclusief moderatorstatus |
| `#__dc_discipline_requests` | Aanvragen voor nieuwe disciplines en bijbehorende workflow |
| `#__dc_exercises` | Hoofdtabel voor oefeningen (inclusief afbeelding, status en eigenaar) |
| `#__dc_exercises_lang` | Meertalige teksten en metadata per oefening |
| `#__dc_tags` | Discipline-gebonden tags |
| `#__dc_tags_lang` | Meertalige tagnamen en aliassen |
| `#__dc_exercise_tag_map` | Koppeltabel tussen oefeningen en tags |
| `#__dc_exercise_materials` | Gestructureerde materialen per oefening |
| `#__dc_exercise_materials_lang` | Meertalige materiaalnamen per oefening |

Daarnaast wordt in `#__content_types` het contenttype `com_disciplinecoach.exercise` geregistreerd.

---

## Disciplines & Beheer

### `#__dc_disciplines`

Slaat de taalonafhankelijke eigenschappen van een discipline op.

Belangrijke kolommen:

- `id` (INT, PK, AI) — unieke discipline-ID
- `state` (TINYINT) — publicatiestatus (`1` = gepubliceerd, `0` = gedepubliceerd, `2` = gearchiveerd, `-2` = prullenbak)
- `image` (VARCHAR) — optionele afbeelding van de discipline
- `tags_parent_id` (INT) — optionele verwijzing naar een bovenliggende tagcategorie
- `ordering` (INT) — sorteervolgorde
- `created`, `created_by`, `modified`, `modified_by` — auditvelden

### `#__dc_disciplines_lang`

Slaat vertalingen per discipline en taal op.

- `id` (INT, PK, AI)
- `discipline_id` (INT, FK)
- `language` (VARCHAR) — Joomla Content Language tag (bijv. `nl-NL`, `en-GB`)
- `title` (VARCHAR) — titel in deze taal
- `alias` (VARCHAR) — URL-alias in deze taal

### `#__dc_discipline_memberships`

Koppelt gebruikers aan disciplines en houdt moderatorstatus bij.

- `id` (INT, PK, AI)
- `discipline_id` (INT, FK)
- `user_id` (INT, FK naar `#__users`)
- `is_moderator` (TINYINT) — `1` als de gebruiker moderator is binnen deze discipline
- `created` (DATETIME)

*Opmerking (v0.2.1):* In het backoffice-overzicht van disciplines wordt `trainer_count` via een subquery berekend op basis van het aantal unieke `user_id`-waarden in deze tabel per `discipline_id`.

### `#__dc_discipline_requests`

Houdt aanvragen voor nieuwe disciplines bij.

- `id` (INT, PK, AI)
- `user_id` (INT) — aanvrager
- `title` (VARCHAR) — voorgestelde disciplinenaam
- `description` (TEXT) — toelichting
- `request_moderator` (TINYINT) — geeft aan of de aanvrager moderator wil worden
- `status` (VARCHAR) — `pending`, `approved` of `rejected`
- `created`, `modified`, `modified_by` — auditvelden

---

## Oefeningen, Tags & Materialen

### `#__dc_exercises`

Taalonafhankelijke hoofdgegevens van een oefening.

- `id` (INT, PK, AI)
- `discipline_id` (INT, FK naar `#__dc_disciplines`)
- `state` (TINYINT) — `0` = concept, `1` = gepubliceerd, `-2` = prullenbak
- `image` (VARCHAR) — relatief pad naar de afbeelding (opgeslagen onder `images/disciplinecoach/exercises/<discipline_id>/` in v0.2.1)
- `duration` (INT, nullable) — voorbereid voor tijdsduur in minuten
- `created` (DATETIME), `created_by` (INT)
- `modified` (DATETIME), `modified_by` (INT)
- `checked_out` (INT), `checked_out_time` (DATETIME)

### `#__dc_exercises_lang`

Taalgebonden inhoud van een oefening.

- `id` (INT, PK, AI)
- `exercise_id` (INT, FK naar `#__dc_exercises`)
- `language` (VARCHAR) — Joomla Content Language tag
- `title` (VARCHAR) — titel van de oefening
- `alias` (VARCHAR) — alias in deze taal
- `summary` (TEXT) — korte samenvatting
- `goal` (TEXT) — doel van de oefening
- `materials` (TEXT) — vrije/gecombineerde materiaaltekst (voor zoeken & weergave)
- `execution` (TEXT) — uitvoering / beschrijving
- `notes` (TEXT) — aanwijzingen / aandachtspunten

### `#__dc_tags` & `#__dc_tags_lang`

Discipline-gebonden meertalige tags:

- `#__dc_tags`: `id`, `discipline_id`, `state`, `created`, `created_by`
- `#__dc_tags_lang`: `id`, `tag_id`, `language`, `title`, `alias`

### `#__dc_exercise_tag_map`

Koppelt oefeningen aan tags:

- `exercise_id` (INT, FK)
- `tag_id` (INT, FK)

### `#__dc_exercise_materials` & `#__dc_exercise_materials_lang`

Gestructureerde meertalige materialen per oefening:

- `#__dc_exercise_materials`: `id`, `exercise_id`, `ordering`
- `#__dc_exercise_materials_lang`: `id`, `material_id`, `language`, `title`

---

## Installatie & Updates

- Schone installaties bouwen het volledige schema op via `administrator/sql/install.mysql.utf8.sql`.
- Verwijderen ruimt alle `#__dc_`-tabellen op via `administrator/sql/uninstall.mysql.utf8.sql`.
- Updatescript `0.2.0.sql` verzorgt de overgang van `0.1.x` naar de oefeningenstructuur.
- Versie `0.2.1` voegt geen nieuwe tabellen of kolommen toe aan het schema van `0.2.0`, maar gebruikt `script.php` om de mediamappen (`images/disciplinecoach/` en `images/disciplinecoach/exercises/`) automatisch aan te maken.

---

### Componentinformatie

- **Component:** DisciplineCoach (`com_disciplinecoach`)
- **Versie:** 0.2.1
- **Auteur:** Frits van Leeuwen

---

# English

## Overview

DisciplineCoach uses a relational database design with strict separation between language-neutral core records and language-specific translation tables (`_lang`).

All table names use the Joomla prefix `#__dc_`.

---

## Table Overview

| Table | Description |
| --- | --- |
| `#__dc_disciplines` | Main table for disciplines |
| `#__dc_disciplines_lang` | Multilingual titles and aliases per discipline |
| `#__dc_discipline_memberships` | User-to-discipline mapping including moderator status |
| `#__dc_discipline_requests` | Requests for new disciplines and workflow state |
| `#__dc_exercises` | Main table for exercises (including image, state and owner) |
| `#__dc_exercises_lang` | Multilingual texts and metadata per exercise |
| `#__dc_tags` | Discipline-scoped tags |
| `#__dc_tags_lang` | Multilingual tag titles and aliases |
| `#__dc_exercise_tag_map` | Mapping table between exercises and tags |
| `#__dc_exercise_materials` | Structured materials per exercise |
| `#__dc_exercise_materials_lang` | Multilingual material names per exercise |

In addition, the content type `com_disciplinecoach.exercise` is registered in `#__content_types`.

---

## Disciplines & Management

### `#__dc_disciplines`

Stores the language-neutral properties of a discipline.

Key columns:

- `id` (INT, PK, AI) — unique discipline ID
- `state` (TINYINT) — publication state (`1` = published, `0` = unpublished, `2` = archived, `-2` = trashed)
- `image` (VARCHAR) — optional discipline image
- `tags_parent_id` (INT) — optional reference to a parent tag category
- `ordering` (INT) — display order
- `created`, `created_by`, `modified`, `modified_by` — audit fields

### `#__dc_disciplines_lang`

Stores translations per discipline and language.

- `id` (INT, PK, AI)
- `discipline_id` (INT, FK)
- `language` (VARCHAR) — Joomla Content Language tag (e.g. `nl-NL`, `en-GB`)
- `title` (VARCHAR) — localized title
- `alias` (VARCHAR) — localized URL alias

### `#__dc_discipline_memberships`

Connects users to disciplines and stores moderator status.

- `id` (INT, PK, AI)
- `discipline_id` (INT, FK)
- `user_id` (INT, FK to `#__users`)
- `is_moderator` (TINYINT) — `1` when the user is a moderator for this discipline
- `created` (DATETIME)

*Note (v0.2.1):* In the administrator disciplines overview, `trainer_count` is calculated via a subquery counting unique `user_id` values in this table per `discipline_id`.

### `#__dc_discipline_requests`

Tracks requests for new disciplines.

- `id` (INT, PK, AI)
- `user_id` (INT) — requester
- `title` (VARCHAR) — proposed discipline title
- `description` (TEXT) — motivation / details
- `request_moderator` (TINYINT) — indicates whether the requester asks to become a moderator
- `status` (VARCHAR) — `pending`, `approved` or `rejected`
- `created`, `modified`, `modified_by` — audit fields

---

## Exercises, Tags & Materials

### `#__dc_exercises`

Language-neutral core record of an exercise.

- `id` (INT, PK, AI)
- `discipline_id` (INT, FK to `#__dc_disciplines`)
- `state` (TINYINT) — `0` = draft, `1` = published, `-2` = trashed
- `image` (VARCHAR) — relative path to the exercise image (stored under `images/disciplinecoach/exercises/<discipline_id>/` in v0.2.1)
- `duration` (INT, nullable) — prepared for duration in minutes
- `created` (DATETIME), `created_by` (INT)
- `modified` (DATETIME), `modified_by` (INT)
- `checked_out` (INT), `checked_out_time` (DATETIME)

### `#__dc_exercises_lang`

Language-specific content of an exercise.

- `id` (INT, PK, AI)
- `exercise_id` (INT, FK to `#__dc_exercises`)
- `language` (VARCHAR) — Joomla Content Language tag
- `title` (VARCHAR) — exercise title
- `alias` (VARCHAR) — localized alias
- `summary` (TEXT) — short summary
- `goal` (TEXT) — exercise goal
- `materials` (TEXT) — combined material text (for search & display)
- `execution` (TEXT) — execution / instructions
- `notes` (TEXT) — points of attention

### `#__dc_tags` & `#__dc_tags_lang`

Discipline-scoped multilingual tags:

- `#__dc_tags`: `id`, `discipline_id`, `state`, `created`, `created_by`
- `#__dc_tags_lang`: `id`, `tag_id`, `language`, `title`, `alias`

### `#__dc_exercise_tag_map`

Links exercises to tags:

- `exercise_id` (INT, FK)
- `tag_id` (INT, FK)

### `#__dc_exercise_materials` & `#__dc_exercise_materials_lang`

Structured multilingual materials per exercise:

- `#__dc_exercise_materials`: `id`, `exercise_id`, `ordering`
- `#__dc_exercise_materials_lang`: `id`, `material_id`, `language`, `title`

---

## Installation & Updates

- Fresh installations create the full schema via `administrator/sql/install.mysql.utf8.sql`.
- Uninstallation removes all `#__dc_` tables via `administrator/sql/uninstall.mysql.utf8.sql`.
- Update script `0.2.0.sql` migrates `0.1.x` installations to the exercise schema.
- Version `0.2.1` introduces no new tables or columns beyond `0.2.0`, and uses `script.php` to automatically create the media directories (`images/disciplinecoach/` and `images/disciplinecoach/exercises/`).

---

### Component Information

- **Component:** DisciplineCoach (`com_disciplinecoach`)
- **Version:** 0.2.1
- **Author:** Frits van Leeuwen
