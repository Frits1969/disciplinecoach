# DisciplineCoach Architecture

## Version 0.2.3

Release / Uitgave: 2026-12-27

A multilingual Joomla platform for discipline management, training preparation, exercise libraries and knowledge sharing.

---

# Nederlands

## Doel

DisciplineCoach is een Joomla-platform waarmee administrators disciplines en memberships beheren en waarmee trainers meertalige oefeningen (inclusief afbeeldingen) kunnen ontwikkelen en in de toekomst complete trainingsvoorbereidingen kunnen samenstellen.

Het platform ondersteunt zowel individuele trainers als een gemeenschap van trainers die kennis, ervaring en oefeningen met elkaar willen delen.

De architectuur is ontworpen om:

- Eenvoudig te beheren
- Meertalig te zijn
- Schaalbaar te blijven
- Kennisdeling mogelijk te maken
- Hergebruik van inhoud te stimuleren

---

## Architectuurprincipes

### Joomla First

DisciplineCoach volgt Joomla-standaarden waar mogelijk.

Gebruikte Joomla-technieken:

- MVC-architectuur (`BaseController`, `FormModel`, `ListModel`, `HtmlView`, `Table`)
- Dependency Injection via `administrator/services/provider.php`
- Query Builder (`DatabaseInterface` & `ParameterType` bindings)
- Form API (`site/forms/exercise.xml`, `administrator/forms/`)
- Content Languages (`LanguageHelper::getLanguages`)
- Router & Associations (`RouterServiceInterface`, `AssociationServiceInterface`)
- Toolbar API
- ACL & gebruikersrechten
- Security Tokens (`checkToken()`, `form.token`)

---

### Multilingual First

Meertaligheid is een kernonderdeel van het systeem.

Alle inhoud die zichtbaar is voor gebruikers ondersteunt meerdere talen via gescheiden vertaaltabellen:

- Disciplines (`#__dc_disciplines_lang`)
- Oefeningen (`#__dc_exercises_lang`)
- Tags (`#__dc_tags_lang`)
- Materialen (`#__dc_exercise_materials_lang`)
- Toekomstig: Trainingsplannen

Daarbij hanteert DisciplineCoach twee vaste patronen:

1. **Overzichten en detailweergave**: tonen de actieve websitetaal met fallback naar `nl-NL` of de eerst beschikbare vertaling, zodat inhoud nooit verdwijnt bij wisselen van taal.
2. **Bewerken op het formulier**: gebruikt taaltabbladen met strikte scheiding per taal voor zowel oefenvelden als tags en materialen, zonder automatische kruis-taal fallbacks bij opslag.
3. **Nieuwe of bestaande tags en materialen**: een bestaande tag of bestaand materiaal wordt direct in alle beschikbare taalvelden gekoppeld; bij een nieuwe tag of nieuw materiaal krijgt de gebruiker per andere taal een invulvoorstel.
4. **Server-side materiaalkoppeling**: bij het opslaan worden de vertalingen van een herkend bestaand materiaal vanuit `#__dc_exercise_materials_lang` samengevoegd met de oefening, zodat ontbrekende browser-velden niet tot verlies van vertalingen leiden.

---

### Reuse Over Duplication

Inhoud wordt zoveel mogelijk hergebruikt.

- Materialen per discipline worden voorgesteld bij nieuwe oefeningen zonder duplicaten in de invoer.
- Tags worden per discipline gedeeld tussen oefeningen via `#__dc_tags` en `#__dc_exercise_tag_map`.
- Oefeningen blijven als taalonafhankelijk object (`#__dc_exercises`) bestaan en kunnen in toekomstige versies in meerdere trainingen worden hergebruikt.
- Afbeeldingen moeten in toekomstige versies in meerdere oefeningen hergebruikt kunnen worden.

---

### Shared Knowledge

Het platform stimuleert kennisdeling tussen trainers.

In versie 0.2.3 kunnen trainers:

- Eigen oefeningen als concept (`0`) opslaan of publiceren (`1`)
- Gepubliceerde oefeningen van andere trainers binnen dezelfde discipline inzien (alleen-lezen)
- Per benodigd materiaal een verplicht geheel aantal opgeven; dit aantal hoort bij de oefeningkoppeling en is gedeeld over talen
- Oefeningsafbeeldingen in de lijst, detailweergave en het mutatiescherm bekijken; materiaalafbeeldingen in de detailweergave en het mutatiescherm bekijken

In toekomstige versies kunnen trainers ook inhoud verbeteren, kopiëren en samenbrengen in trainingsplannen.

---

### Simplicity Before Complexity

Nieuwe functies moeten zo eenvoudig mogelijk worden ontworpen.

Functionaliteit wordt alleen toegevoegd wanneer deze daadwerkelijk waarde toevoegt.

---

## Gebruikersrollen

### Trainer

Een trainer kan (in v0.2.3):

- Disciplines kiezen en verlaten
- Nieuwe disciplines aanvragen
- Per geselecteerde discipline het oefeningenoverzicht openen
- Oefeningen aanmaken, bewerken (eigen oefeningen), afbeeldingen beheren, opslaan als concept of publiceren
- Gepubliceerde oefeningen van andere trainers binnen de discipline bekijken
- Per benodigd materiaal een verplicht geheel aantal vanaf 1 invullen

Toekomstig:

- Trainingsvoorbereidingen maken en oefeningen van anderen hergebruiken/kopiëren

---

### Moderator

Een moderator is een trainer met aanvullende bevoegdheden.

Moderatorstatus wordt opgeslagen in:

```text
#__dc_discipline_memberships.is_moderator
```

Op de frontend wordt moderatorstatus zichtbaar gemaakt met een kroontje (`👑`) op de disciplinekaart.

Moderators kunnen tags en materialen beheren voor disciplines waar zij moderator zijn. Tagbeheer ondersteunt toevoegen, wijzigen en verwijderen. Moderators kunnen materialen toevoegen aan de disciplinecatalogus, vertalingen wijzigen en materialen verwijderen; materialen uit een oefening worden ook toegevoegd aan de catalogus.

Toekomstige moderatorfunctionaliteit:

- Inhoud verbeteren
- Kwaliteit bewaken
- Basisafbeeldingen beheren
- Andere trainers ondersteunen

---

### Administrator

Administrators beheren in de backend:

- Disciplines (inclusief vertalingen, afbeeldingen en een sorteerbaar aantal trainers)
- Memberships
- Discipline Requests (goedkeuren, afwijzen, terugzetten naar behandeling)
- Moderators
- Dashboard & instellingen

---

## Functionele Architectuur

### Disciplinebeheer

Disciplines vormen de basis van het platform.

Een discipline:

- Heeft vertalingen (`#__dc_disciplines_lang`)
- Heeft memberships (`#__dc_discipline_memberships`)
- Bevat oefeningen (`#__dc_exercises`)
- Bevat discipline-gebonden tags (`#__dc_tags`)
- Kan moderators bevatten

---

### Memberships

Een membership koppelt:

```text
Gebruiker
↓
Discipline
```

Een gebruiker kan lid zijn van meerdere disciplines. Een discipline kan meerdere gebruikers bevatten.

---

### Requests

Gebruikers kunnen nieuwe disciplines aanvragen (`view=request`).

Het requestproces ondersteunt:

```text
pending
approved
rejected
```

Requests blijven bewaard voor historie en rapportage.

---

### Activiteitenkeuze & Oefeningen (v0.2.3)

Op de frontend opent een klik op een geselecteerde disciplinekaart de activiteitenkeuze-dialoog (`disciplines/default.php` + `disciplines-selection.js`):

- **Oefening uitwerken** opent `view=exercises&discipline_id=...`
- **Trainingsvoorbereiding maken** staat voorbereid als *Binnenkort beschikbaar*

Een oefening (`#__dc_exercises` + `#__dc_exercises_lang`) bevat in v0.2.3:

- Disciplinekoppeling (`discipline_id`) en auteur (`created_by`)
- Publicatiestatus (`0` = Concept, `1` = Gepubliceerd, `-2` = Verwijderd/Prullenbak)
- Afbeelding (`image`), opgeslagen onder `images/disciplinecoach/exercises/<discipline_id>/` via `ExerciseImageService`
- Per taal: Titel, Alias, Samenvatting, Doel, Materialen, Uitvoering en Aanwijzingen
- Gekoppelde meertalige tags (`#__dc_tags`, `#__dc_tags_lang`, `#__dc_exercise_tag_map`)
- Gekoppelde meertalige materialen (`#__dc_exercise_materials`, `#__dc_exercise_materials_lang`) met een verplicht positief geheel aantal in `#__dc_exercise_material_map.quantity`
- Oefeningsafbeeldingen worden maximaal 150 × 150 pixels in de lijst en 500 × 500 pixels in de detail- en mutatieweergave getoond; materiaalafbeeldingen maximaal 100 × 100 pixels in de detail- en mutatieweergave
- Databaseruimte voor `duration`, `checked_out` en `checked_out_time`

Disciplinemoderators krijgen vanuit de disciplinekeuzedialoog toegang tot tag- en materiaalbeheer voor hun eigen disciplines. Tagvertalingen kunnen worden aangepast en tags verwijderd; verwijderen haalt de tag ook weg bij gekoppelde oefeningen. Moderators kunnen materialen toevoegen aan de disciplinecatalogus, vertalingen wijzigen en materialen verwijderen. Materialen die via het oefenformulier worden toegevoegd, komen eveneens in de disciplinecatalogus en zijn beschikbaar als suggestie bij volgende oefeningen.

---

### Oefenbibliotheken & Trainingsvoorbereiding (Toekomst)

In volgende versies worden persoonlijke oefenbibliotheken, favorieten en trainingsvoorbereidingen toegevoegd, waarbij trainers oefeningen kunnen combineren tot:

- Trainingsblokken
- Trainingssessies
- Volledige trainingsplannen

---

## Presentatiearchitectuur

### Frontend (`site/`)

Bestemd voor trainers.

Beschikbare views in v0.2.3:

- `disciplines`: disciplinekeuze, lopende aanvragen en activiteitenkeuze-dialoog
- `request`: aanvragen van een nieuwe discipline
- `exercises`: oefeningenoverzicht per discipline met woordzoekfunctie, tagfilter, statusfilter, sortering, paginering en oefeningsafbeeldingen tot 150 × 150 pixels
- `exercise`: formulier voor aanmaken/bewerken (`layout=edit`, inclusief aantallen en afbeeldingsbeheer) met taaltabbladen en alleen-lezen detailweergave (`default`); oefeningsafbeeldingen tot 500 × 500 en materiaalafbeeldingen tot 100 × 100 pixels
- `metadata`: moderatorbeheer van discipline-tags en materialen

Ondersteunende frontend-assets (`media/com_disciplinecoach/`):

- `disciplines-site.css` & `disciplines-selection.js`
- `exercises.css` & `exercises.js`
- `exercise-form.css` & `exercise-tags.js`

---

### Administrator (`administrator/`)

Bestemd voor beheer.

Beschikbare views:

- `dashboard`: overzicht met directe database-statistieken
- `disciplines` & `discipline`: disciplinebeheer met meertalige velden en sorteerbaar trainersaantal
- `memberships` & `membership`: membership- en moderatorenbeheer
- `requests` & `request`: beoordelen van discipline-aanvragen

---

## Dashboard

Het dashboard biedt inzicht in het systeem op basis van directe database-tellingen:

- Aantal disciplines
- Aantal memberships
- Aantal openstaande requests
- Toekomstige statistieken (o.a. aantal oefeningen en trainingsplannen)

---

## Technische Architectuur

### Component & DI Container

`DisciplineCoachComponent` implementeert `AssociationServiceInterface` en `RouterServiceInterface` en wordt geconfigureerd via `administrator/services/provider.php`.

### Model & Services

Verantwoordelijk voor:

- Data ophalen met Query Builder en language fallback (inclusief `trainer_count` via subquery in `DisciplinesModel`)
- Validatie en voorbereiden van formuliergegevens
- Afbeeldingsvalidatie, -opslag en -verwijdering via `ExerciseImageService`
- Metadata- en vertaalhelpers via `ExerciseMetadataHelper`
- Transactionele opslag (zoals in `ExerciseModel::save()`) met PHP 8+ referentieveilige objectvariabelen
- Businesslogica

### View

Verantwoordelijk voor:

- Toegangscontrole en login-redirects voor frontend views
- Data voorbereiden voor presentatie
- Documenttitel en assets instellen

### Controller

Verantwoordelijk voor:

- Tokenvalidatie (`checkToken()`)
- Verwerken van formulieracties (`save`, `apply`, `cancel`) en workflows
- Beheren van gebruikersstatus (`setUserState`) en redirects

### Table & Field

- `ExerciseTable` (`TaggableTableInterface`) normaliseert oefeningrecords en koppelt `com_disciplinecoach.exercise`.
- `DisciplineTagsField` biedt een gecombineerd invoerveld voor bestaande en nieuwe tags.

### Router & Associations

- `Site\Service\Router` behoudt een geldig taalgebonden `Itemid` zonder standaard query-parameters te breken.
- `Site\Helper\AssociationHelper` en `Administrator\Helper\AssociationsHelper` leveren taalwissellinks voor `exercise`, `exercises`, `request` en `metadata`. De moderatorpagina's behouden `layout` (`tags` of `materials`) en `discipline_id` bij het wisselen van taal.

### Templates

Verantwoordelijk voor:

- HTML en ARIA-toegankelijkheid
- Koppelen van CSS en JS
- Gebruikersinterface

Businesslogica hoort niet thuis in templates.

---

## Toekomstige Richting

DisciplineCoach ontwikkelt zich volgens het pad:

```text
Disciplinebeheer (0.1.x)
↓
Oefeningen, Tags & Materialen (0.2.0 — gerealiseerd)
↓
Media & Backoffice-inzicht (0.2.1 — gerealiseerd)
↓
Meertalige metadata & moderatorbeheer (0.2.2 — gerealiseerd)
↓
Bibliotheken & Kennisdeling (0.2.x)
↓
Trainingsvoorbereiding & Planning (0.3.0+)
↓
Compleet Trainingsplatform
```

---

### Componentinformatie

- **Component:** DisciplineCoach (`com_disciplinecoach`)
- **Status:** Release 0.2.3
- **Auteur:** Frits van Leeuwen

---

# English

## Purpose

DisciplineCoach is a Joomla platform that enables administrators to manage disciplines and memberships, and enables trainers to develop multilingual exercises (including images) and eventually create complete training preparations.

The platform supports both individual trainers and communities of trainers who want to share knowledge, experience and training content.

The architecture is designed to be:

- Easy to manage
- Multilingual
- Scalable
- Collaborative
- Reusable

---

## Architectural Principles

### Joomla First

DisciplineCoach follows Joomla standards whenever possible.

Used Joomla technologies:

- MVC Architecture (`BaseController`, `FormModel`, `ListModel`, `HtmlView`, `Table`)
- Dependency Injection via `administrator/services/provider.php`
- Query Builder (`DatabaseInterface` & `ParameterType` bindings)
- Form API (`site/forms/exercise.xml`, `administrator/forms/`)
- Content Languages (`LanguageHelper::getLanguages`)
- Router & Associations (`RouterServiceInterface`, `AssociationServiceInterface`)
- Toolbar API
- ACL & access checks
- Security Tokens (`checkToken()`, `form.token`)

---

### Multilingual First

Multilingual support is a core requirement.

All user-facing content supports multiple languages through dedicated translation tables:

- Disciplines (`#__dc_disciplines_lang`)
- Exercises (`#__dc_exercises_lang`)
- Tags (`#__dc_tags_lang`)
- Materials (`#__dc_exercise_materials_lang`)
- Future: Training plans

DisciplineCoach applies two consistent patterns:

1. **Overviews and detail views**: display the active site language with fallback to `nl-NL` or the first available translation so content never disappears when switching site language.
2. **Form editing**: uses per-language tabs with strict per-language separation for exercise fields, tags and materials, without cross-language fallback when saving.

---

### Reuse Over Duplication

Content is reused whenever possible.

- Materials used within a discipline are suggested when creating or editing exercises without duplicating input.
- Discipline tags are shared across exercises via `#__dc_tags` and `#__dc_exercise_tag_map`.
- Exercises exist as language-neutral entities (`#__dc_exercises`) so future versions can reuse them across multiple training plans.
- Images will be reusable across multiple exercises in upcoming releases.

---

### Shared Knowledge

The platform encourages collaboration between trainers.

In the current release (0.2.3), trainers can:

- Save their own exercises as drafts (`0`) or publish them (`1`)
- View published exercises created by other trainers in the same discipline (read-only)
- Select existing tags and materials with available translations automatically filled across exercise languages
- Receive translation prompts when adding new tags or materials
- Enter a required whole-number quantity for each material; quantities belong to the exercise link and are shared across languages
- View exercise images in the overview, detail view and edit form, and material images in the detail view and edit form

In future versions, trainers will also be able to copy, improve and assemble exercises into training plans.

---

### Simplicity Before Complexity

New functionality should remain as simple as possible.

Complexity should only be introduced when it provides clear value.

---

## User Roles

### Trainer

A trainer can (in v0.2.3):

- Select and leave disciplines
- Request new disciplines
- Open the exercises overview for a selected discipline
- Create and edit own exercises, manage exercise images, save as draft or publish
- View published exercises created by peers within the same discipline
- Enter a required whole-number quantity of at least 1 for each selected material

Future capabilities:

- Build training plans and copy/reuse exercises from others

---

### Moderator

A moderator is a trainer with additional permissions.

Moderator status is stored in:

```text
#__dc_discipline_memberships.is_moderator
```

On the frontend, moderator status is displayed with a crown indicator (`👑`) on the discipline card.

Moderators can manage tags and materials for disciplines where they are moderators. Tag management supports adding, editing and deleting tags. Moderators can add materials to the discipline catalog, edit translations and delete materials; materials added through an exercise are also reused as suggestions in later exercises.

Future moderator capabilities:

- Improve content
- Maintain quality
- Manage base images
- Support trainers

---

### Administrator

Administrators manage in the backend:

- Disciplines (including translations, images and a sortable trainer count)
- Memberships
- Discipline Requests (approve, reject, return to pending)
- Moderators
- Dashboard & settings

---

## Functional Architecture

### Discipline Management

Disciplines form the foundation of the platform.

A discipline:

- Has translations (`#__dc_disciplines_lang`)
- Has memberships (`#__dc_discipline_memberships`)
- Contains exercises (`#__dc_exercises`)
- Contains discipline-scoped tags (`#__dc_tags`)
- Can contain moderators

---

### Memberships

A membership connects:

```text
User
↓
Discipline
```

A user can belong to multiple disciplines. A discipline can contain multiple users.

---

### Requests

Users can request new disciplines (`view=request`).

The workflow supports:

```text
pending
approved
rejected
```

Requests remain stored for audit and reporting purposes.

---

### Activity Choice & Exercises (v0.2.3)

On the frontend, clicking a selected discipline card opens the activity choice dialog (`disciplines/default.php` + `disciplines-selection.js`):

- **Create an exercise** opens `view=exercises&discipline_id=...`
- **Create a training plan** is prepared as *Coming soon*

An exercise (`#__dc_exercises` + `#__dc_exercises_lang`) includes in v0.2.3:

- Discipline link (`discipline_id`) and author (`created_by`)
- Publication state (`0` = Draft, `1` = Published, `-2` = Trashed)
- Image (`image`), stored under `images/disciplinecoach/exercises/<discipline_id>/` via `ExerciseImageService`
- Per language: Title, Alias, Summary, Goal, Materials, Execution/Instructions and Points of Attention
- Linked multilingual tags (`#__dc_tags`, `#__dc_tags_lang`, `#__dc_exercise_tag_map`)
- Linked multilingual materials (`#__dc_exercise_materials`, `#__dc_exercise_materials_lang`) with a required positive whole-number quantity in `#__dc_exercise_material_map.quantity`
- Exercise images are displayed up to 150 × 150 pixels in the list and 500 × 500 pixels in detail and edit views; material images are displayed up to 100 × 100 pixels in detail and edit views
- Schema support for `duration`, `checked_out` and `checked_out_time`

---

### Exercise Libraries & Training Preparation (Future)

Upcoming versions will introduce personal exercise libraries, favorites and training preparation, allowing trainers to combine exercises into:

- Training blocks
- Training sessions
- Complete training plans

---

## Presentation Architecture

### Frontend (`site/`)

Intended for trainers.

Available views in v0.2.3:

- `disciplines`: discipline selection, pending requests and activity choice dialog
- `request`: new discipline request form
- `exercises`: per-discipline exercises overview with word search, tag filter, status filter, sorting, pagination and exercise thumbnails up to 150 × 150 pixels
- `exercise`: create/edit form (`layout=edit`, including quantities and image management) with language tabs and read-only detail view (`default`); exercise images up to 500 × 500 and material images up to 100 × 100 pixels
- `metadata`: moderator management for discipline tags and materials

Supporting frontend assets (`media/com_disciplinecoach/`):

- `disciplines-site.css` & `disciplines-selection.js`
- `exercises.css` & `exercises.js`
- `exercise-form.css` & `exercise-tags.js`

---

### Administrator (`administrator/`)

Intended for administrators.

Available views:

- `dashboard`: overview with live database statistics
- `disciplines` & `discipline`: discipline management with multilingual fields and sortable trainer count
- `memberships` & `membership`: membership and moderator management
- `requests` & `request`: discipline request review

---

## Dashboard

The dashboard provides system insight calculated directly from database records:

- Discipline count
- Membership count
- Pending request count
- Future statistics (such as exercise and training plan counts)

---

## Technical Architecture

### Component & DI Container

`DisciplineCoachComponent` implements `AssociationServiceInterface` and `RouterServiceInterface` and is wired in `administrator/services/provider.php`.

### Model & Services

Responsible for:

- Data retrieval via Query Builder with language fallback (including `trainer_count` via subquery in `DisciplinesModel`)
- Validation and form data preparation
- Image validation, storage and cleanup via `ExerciseImageService`
- Metadata and translation helpers via `ExerciseMetadataHelper`
- Transactional persistence (such as `ExerciseModel::save()`) using PHP 8+ reference-safe object variables
- Business logic

### View

Responsible for:

- Access checks and login redirects on frontend views
- Data preparation for presentation
- Document title and asset registration

### Controller

Responsible for:

- Token verification (`checkToken()`)
- Processing form actions (`save`, `apply`, `cancel`) and workflows
- User state management (`setUserState`) and redirects

### Table & Field

- `ExerciseTable` (`TaggableTableInterface`) normalizes exercise records and registers `com_disciplinecoach.exercise`.
- `DisciplineTagsField` provides a combined input for selecting existing and creating new tags.

### Router & Associations

- `Site\Service\Router` preserves a valid language-appropriate `Itemid` without altering query-parameter routing.
- `Site\Helper\AssociationHelper` and `Administrator\Helper\AssociationsHelper` generate language-switch links for `exercise`, `exercises`, `request` and `metadata`. Moderator pages preserve `layout` (`tags` or `materials`) and `discipline_id` when switching languages.

### Templates

Responsible for:

- HTML and ARIA accessibility
- CSS and JS inclusion
- User interface

Business logic should never be placed in templates.

---

## Future Direction

DisciplineCoach is evolving along this path:

```text
Discipline Management (0.1.x)
↓
Exercises, Tags & Materials (0.2.0 — completed)
↓
Media & Backoffice Insights (0.2.1 — completed)
↓
Multilingual Metadata & Moderator Management (0.2.2 — completed)
↓
Libraries & Knowledge Sharing (0.2.x)
↓
Training Preparation & Planning (0.3.0+)
↓
Complete Training Platform
```

---

### Component Information

- **Component:** DisciplineCoach (`com_disciplinecoach`)
- **Status:** Release 0.2.3
- **Author:** Frits van Leeuwen