# DisciplineCoach

## Discipline Management and Training Preparation Platform for Joomla

**Version / Versie:** 0.2.3

---

# Nederlands

## Over DisciplineCoach

DisciplineCoach is een Joomla-component voor het beheren van disciplines, memberships, moderators, oefeningen en trainingsvoorbereidingen.

Het platform ondersteunt trainers bij het organiseren, voorbereiden en delen van kennis, oefeningen en trainingen.

Versie 0.2.3 laat trainers vertalingen van geselecteerde tags en benodigde materialen beheren, materiaalafbeeldingen koppelen en per oefening een verplicht aantal per materiaal vastleggen. Oefenings- en materiaalafbeeldingen worden ook in het oefeningenoverzicht, de detailweergave en het mutatiescherm getoond.

---

## Huidige Functionaliteit (v0.2.3)

### Disciplinebeheer

Administrators kunnen:

- Disciplines aanmaken
- Disciplines wijzigen
- Disciplines verwijderen
- Disciplines publiceren
- Disciplines archiveren
- Afbeeldingen koppelen aan disciplines
- In het overzicht het aantal unieke trainers per discipline bekijken en sorteren

---

### Meertaligheid

Disciplines, oefeningen, tags en materialen ondersteunen meerdere talen.

Per taal kunnen bij disciplines worden beheerd:

- Titel
- Alias

Per taal kunnen bij oefeningen worden beheerd:

- Titel en alias
- Doel
- Uitvoering
- Aanwijzingen bij de oefening
- Benodigde materialen (gestructureerd per taal)
- Tags (gestructureerd per taal)

Ondersteunde talen volgen de Joomla Content Languages.

---

### Membershipbeheer

Gebruikers kunnen:

- Lid zijn van meerdere disciplines
- Zich aanmelden voor disciplines
- Disciplines verlaten

Administrators kunnen memberships beheren.

---

### Moderators

Moderators worden beheerd binnen memberships.

Een moderator is een gebruiker met extra bevoegdheden binnen een discipline.

Mogelijkheden:

- Moderator toewijzen
- Moderator verwijderen
- Moderator herkennen via een kroontje op disciplinekaarten

---

### Discipline Requests

Gebruikers kunnen nieuwe disciplines aanvragen.

Het workflowproces ondersteunt:

- Aanvraag indienen (inclusief optie om moderator te worden)
- Aanvraag beoordelen
- Goedkeuren
- Afwijzen
- Terugzetten naar behandeling

---

### Activiteitenkeuze op Disciplinekaarten

Op de frontend kunnen ingelogde trainers op een geselecteerde disciplinekaart klikken om een activiteitenkeuze-dialoog te openen:

- **Oefening uitwerken** — opent het oefeningenoverzicht voor de gekozen discipline.
- **Trainingsvoorbereiding maken** — gereserveerd voor een volgende release (*Binnenkort beschikbaar*).

---

### Oefeningenoverzicht (Frontend)

Ingelogde leden van een discipline krijgen toegang tot het oefeningenoverzicht (`view=exercises`):

- Toont gepubliceerde oefeningen binnen de discipline en eigen concepten (`Eigen oefening`)
- Zoeken op woorden (titel, doel, materialen, samenvatting)
- Filteren op tags van de discipline
- Filteren op status (`Alle statussen`, `Gepubliceerd`, `Concept`)
- Sorteren op titel of status
- Paginering en directe navigatie naar nieuwe of bestaande oefeningen
- Optionele oefeningsafbeelding per rij, begrensd tot maximaal 150 × 150 pixels
- Taalfallback naar `nl-NL` of een beschikbare vertaling zodat oefeningen zichtbaar blijven bij taalwissel

---

### Oefeningformulier, Afbeeldingen en Detailweergave (Frontend)

Trainers kunnen oefeningen aanmaken, bewerken en bekijken (`view=exercise`):

- **Taaltabbladen**: per actieve Joomla Content Language, standaard geopend op de actieve taal van de gebruiker
- **Velden per taal**: titel, doel, uitvoering en aanwijzingen
- **Oefeningsafbeeldingen**: uploaden, vervangen en verwijderen (max. 5 MB, MIME-check via `getimagesize()`, opgeslagen onder `images/disciplinecoach/exercises/<discipline_id>/`); maximaal 150 × 150 pixels in de lijst en 500 × 500 pixels in de detail- en mutatieweergave
- **Benodigde materialen**: per taal invoeren met automatische suggesties vanuit bestaande materialen in dezelfde discipline; bestaande materialen worden direct in alle beschikbare talen ingevuld en nieuwe materialen krijgen een vertaalvoorstel per andere taal
- **Materiaalaantallen**: per geselecteerd materiaal een verplicht geheel aantal vanaf 1; het aantal hoort bij de oefening-materiaal-koppeling en is niet taalafhankelijk
- **Materiaalafbeeldingen**: JPG, PNG of WebP tot 512 KB en maximaal 400 × 400 pixels uploaden bij toevoegen of wijzigen; afbeeldingen zijn gedeeld binnen de discipline en worden in de detail- en mutatieweergave op 100 × 100 pixels getoond
- **Discipline-gebonden tags**: bestaande tags direct in alle beschikbare talen selecteren of nieuwe tags aanmaken met een vertaalvoorstel per andere taal
- **Statusbeheer**: opslaan als *Concept* (`0`) of *Gepubliceerd* (`1`), met knoppen voor *Opslaan*, *Opslaan en sluiten* en *Annuleren*
- **Moderatorbeheer**: tags en materialen per discipline toevoegen, wijzigen en verwijderen; nieuwe materialen zijn beschikbaar als suggestie bij volgende oefeningen
- **Vertaalbeheer**: bestaande tags en materialen worden bij selectie in alle beschikbare talen ingevuld; voor nieuwe tags en materialen worden vertaalvelden voorgesteld
- **Alleen-lezen detailweergave**: gepubliceerde oefeningen van andere trainers worden alleen-lezen getoond; de eigenaar ziet ook een knop *Oefening wijzigen*. De oefeningsafbeelding is maximaal 500 × 500 pixels; materiaalaantallen worden naast de materialen getoond en tags zijn kommagescheiden.

---

### Meertalige Routing en Taalwisseling

Via `Router` en `AssociationHelper` (`AssociationServiceInterface` en `RouterServiceInterface`) behoudt DisciplineCoach bij het wisselen van taal op de frontend automatisch de actieve view (`disciplines`, `exercises`, `exercise`, `request`, `metadata`), `discipline_id`, `id`, `layout` en het juiste taalgebonden menu-item (`Itemid`). Op de moderatorpagina's blijven ook de gekozen beheerpagina (`tags` of `materials`) en discipline behouden.

---

### Dashboard

Het administrator-dashboard biedt snelle toegang tot:

- Disciplines
- Memberships
- Aanvragen
- Configuratie

Dashboardstatistieken:

- Aantal disciplines
- Aantal memberships
- Aantal openstaande aanvragen

---

## Projectvisie

DisciplineCoach ontwikkelt zich van een component voor disciplinebeheer tot een compleet platform voor trainingsvoorbereiding.

Trainers kunnen nu al oefeningen met afbeeldingen vastleggen en delen, en kunnen straks ook:

- Meerdere afbeeldingen en basisafbeeldingen samenstellen bij oefeningen
- Persoonlijke oefenbibliotheken en favorieten beheren
- Oefeningen van collega's kopiëren en verbeteren
- Volledige trainingsplannen en trainingsblokken opbouwen en hergebruiken

---

## Samenwerking

Trainers kunnen:

- Gepubliceerde oefeningen van andere trainers bekijken en gebruiken
- Eigen oefeningen delen binnen een discipline
- Elkaars oefeningen in de toekomst verbeteren
- Gezamenlijk kennis opbouwen

---

## Moderators

Moderators kunnen straks:

- Basisafbeeldingen uploaden
- Oefeningen verbeteren
- Oefeningen onderhouden
- Kwaliteit bewaken
- Trainers ondersteunen

---

## Einddoel

DisciplineCoach wordt een gedeeld kennisplatform waarin trainers:

- Samenwerken
- Kennis delen
- Bewezen oefeningen hergebruiken
- Uniforme trainingsprogramma's ontwikkelen
- De kwaliteit van trainingen verhogen

zonder hun eigen coachingstijl te verliezen.

---

## Ontwerpprincipes

Verdere ontwikkeling volgt deze principes:

- Joomla first
- Multilingual first
- Hergebruik boven duplicatie
- Eenvoud vóór complexiteit
- Kennisdeling
- Samenwerking
- Gebruiksvriendelijkheid
- Schaalbaarheid

---

## Technische Informatie

### Platform

- Joomla 6.2+
- PHP 8.2+ (getest op PHP 8.5+)
- MySQL / MariaDB

### Component

```text
com_disciplinecoach
```

### Kerntabellen in de Database

```text
#__dc_disciplines
#__dc_disciplines_lang
#__dc_discipline_memberships
#__dc_discipline_requests
#__dc_exercises
#__dc_exercises_lang
#__dc_tags
#__dc_tags_lang
#__dc_exercise_tag_map
#__dc_exercise_materials
#__dc_exercise_materials_lang
#__dc_exercise_material_map
```

Daarnaast wordt het contenttype `com_disciplinecoach.exercise` geregistreerd in `#__content_types` en maakt `script.php` automatisch `images/disciplinecoach/exercises/` aan.

### Database-upgrade voor bestaande installaties

Schone installaties krijgen het volledige 0.2.3-schema via de installer. Bij installatie of update voegt `script.php` ontbrekende materiaalafbeeldings- en materiaalaantal-kolommen toe. Als de kolom `quantity` nog ontbreekt, kan de migratie ook handmatig via phpMyAdmin worden uitgevoerd met [`docs/sql/material-quantity-upgrade-0.2.3.sql`](docs/sql/material-quantity-upgrade-0.2.3.sql); vervang daarin `#__` door de Joomla-databaseprefix en voer de SQL slechts eenmaal uit. Bestaande materiaalkoppelingen krijgen geen standaardhoeveelheid: trainers vullen die bij het bewerken van de oefening in. Installaties van vóór 0.2.2 die de materiaalcatalogus nog niet hebben, moeten daarnaast de eerdere migratie [`docs/sql/material-catalog-upgrade-moofe.sql`](docs/sql/material-catalog-upgrade-moofe.sql) uitvoeren; die gebruikt prefix `moofe_`.

---

## Repositorystructuur

Kerndocumentatie:

```text
README.md
VISION.md
ROADMAP.md
CHANGELOG.md
docs/architecture.md
docs/database.md
docs/decisions.md
docs/glossary.md
```

Componentbroncode:

```text
com_disciplinecoach/
```

---

## Projectstatus

Huidige release:

```text
0.2.2
```

Huidige focus:

```text
Oefeningenbeheer & Media (Frontend)
Meertalige oefeningen, tags en materialen
Kennisdeling binnen disciplines
Voorbereiding op trainingsplannen
```

---

## Auteur

Frits van Leeuwen

---

# English

## About DisciplineCoach

DisciplineCoach is a Joomla component for managing disciplines, memberships, moderators, exercises and training preparation.

The platform supports trainers in organizing, preparing and sharing knowledge, exercises and training plans.

Version 0.2.3 lets trainers manage translations for selected tags and required materials, attach material images, and set a required quantity for each material in an exercise. Exercise and material images are also shown in the exercises overview, detail view and edit form.

---

## Current Functionality (v0.2.3)

### Discipline Management

Administrators can:

- Create disciplines
- Edit disciplines
- Delete disciplines
- Publish disciplines
- Archive disciplines
- Assign images to disciplines
- View and sort by unique trainer count per discipline in the overview

---

### Multilingual Support

Disciplines, exercises, tags and materials support multiple languages.

The following can be maintained per language for disciplines:

- Title
- Alias

The following can be maintained per language for exercises:

- Title and alias
- Goal
- Instructions / execution
- Points of attention
- Required materials (structured per language)
- Tags (structured per language)

Supported languages follow Joomla Content Languages.

---

### Membership Management

Users can:

- Participate in multiple disciplines
- Join disciplines
- Leave disciplines

Administrators can manage memberships.

---

### Moderators

Moderators are managed through memberships.

A moderator is a user with additional permissions within a discipline.

Features:

- Assign moderator status
- Remove moderator status
- Display moderator indicators (crown icon) on discipline cards

---

### Discipline Requests

Users can request new disciplines.

The workflow supports:

- Request submission (including optional moderator request)
- Request review
- Approval
- Rejection
- Return to pending

---

### Activity Choice on Discipline Cards

On the frontend, logged-in trainers can click a selected discipline card to open the activity choice dialog:

- **Create an exercise** — opens the exercises overview for the selected discipline.
- **Create a training plan** — reserved for a future release (*Coming soon*).

---

### Exercises Overview (Frontend)

Logged-in members of a discipline can access the exercises overview (`view=exercises`):

- Displays published exercises within the discipline alongside the trainer's own drafts (`Own exercise`)
- Word search across title, goal, materials and summary
- Filter by discipline tags
- Filter by status (`All statuses`, `Published`, `Draft`)
- Sort by title or status
- Pagination and direct navigation to create or open exercises
- Optional exercise thumbnail per row, limited to 150 × 150 pixels
- Language fallback to `nl-NL` or another available translation so items remain visible when switching site language

---

### Exercise Form, Images and Detail View (Frontend)

Trainers can create, edit and view exercises (`view=exercise`):

- **Language tabs**: one tab per active Joomla Content Language, defaulting to the user's active language
- **Per-language fields**: title, goal, instructions and points of attention
- **Exercise images**: upload, replace and delete (max 5 MB, MIME check via `getimagesize()`, stored under `images/disciplinecoach/exercises/<discipline_id>/`); displayed up to 150 × 150 pixels in the list and 500 × 500 pixels in detail and edit views
- **Required materials**: entered per language with autocomplete suggestions from existing materials in the same discipline; existing materials are filled directly in all available languages, while new materials receive a translation proposal for each other language
- **Material quantities**: each selected material requires a positive whole-number quantity; the value belongs to the exercise-material link and is shared across translations
- **Material images**: upload JPG, PNG or WebP images up to 512 KB and 400 × 400 pixels when adding or editing a material; images are shared within the discipline and displayed at 100 × 100 pixels in exercise detail and edit views
- **Discipline-scoped tags**: existing tags are selected in all available languages directly, while new tags receive a translation proposal for each other language
- **Status management**: save as *Draft* (`0`) or *Published* (`1`), with *Save*, *Save and close* and *Cancel* actions
- **Moderator management**: add, edit and delete tags; add materials to the discipline catalog, edit their translations and remove material entries
- **Translation management**: selecting existing tags and materials fills all available languages; new entries provide translation fields
- **Read-only detail view**: published exercises created by other trainers are displayed read-only; the owner also sees an *Edit exercise* button. The exercise image is limited to 500 × 500 pixels; material quantities appear next to their items and tags are comma-separated.

---

### Multilingual Routing and Language Switching

Through `Router` and `AssociationHelper` (`AssociationServiceInterface` and `RouterServiceInterface`), DisciplineCoach preserves the active frontend view (`disciplines`, `exercises`, `exercise`, `request`, `metadata`), `discipline_id`, `id`, `layout` and the appropriate language menu `Itemid` across language switches. Moderator pages also retain the selected management page (`tags` or `materials`) and discipline.

---

### Dashboard

The administrator dashboard provides quick access to:

- Disciplines
- Memberships
- Requests
- Configuration

Dashboard statistics:

- Discipline count
- Membership count
- Pending request count

---

## Project Vision

DisciplineCoach is evolving from a discipline management component into a complete training preparation platform.

Trainers can already create, illustrate and share exercises, and will soon be able to:

- Add multiple images and compose instructional base images for exercises
- Build personal exercise libraries and favorites
- Copy and improve exercises created by peers
- Create and reuse complete training blocks and training plans

---

## Collaboration

Trainers can:

- View and use published exercises created by other trainers
- Share their own exercises within a discipline
- Improve exercises created by others in future releases
- Build shared knowledge

---

## Moderators

Moderators will be able to:

- Upload base images
- Improve exercises
- Maintain exercises
- Monitor quality
- Support trainers

---

## Long-Term Goal

DisciplineCoach will become a shared knowledge platform where trainers can:

- Collaborate
- Share knowledge
- Reuse proven exercises
- Develop consistent training programs
- Improve training quality

while maintaining the flexibility to apply their own coaching style.

---

## Design Principles

Future development follows these principles:

- Joomla first
- Multilingual first
- Reuse over duplication
- Simplicity before complexity
- Knowledge sharing
- Collaboration
- Usability
- Scalability

---

## Technical Information

### Platform

- Joomla 6.2+
- PHP 8.2+ (tested on PHP 8.5+)
- MySQL / MariaDB

### Component

```text
com_disciplinecoach
```

### Core Database Tables

```text
#__dc_disciplines
#__dc_disciplines_lang
#__dc_discipline_memberships
#__dc_discipline_requests
#__dc_exercises
#__dc_exercises_lang
#__dc_tags
#__dc_tags_lang
#__dc_exercise_tag_map
#__dc_exercise_materials
#__dc_exercise_materials_lang
#__dc_exercise_material_map
```

In addition, the content type `com_disciplinecoach.exercise` is registered in `#__content_types` and `script.php` automatically creates `images/disciplinecoach/exercises/`.

### Database upgrade for existing installations

Fresh installations receive the complete 0.2.3 schema through the installer. During installation or update, `script.php` adds missing material-image and material-quantity columns. If `quantity` is still missing, run [`docs/sql/material-quantity-upgrade-0.2.3.sql`](docs/sql/material-quantity-upgrade-0.2.3.sql) once in phpMyAdmin after replacing `#__` with the Joomla database prefix. Existing exercise-material links remain unset; trainers enter quantities when editing exercises. Installations from before 0.2.2 that do not yet have the material catalog also need the earlier [`docs/sql/material-catalog-upgrade-moofe.sql`](docs/sql/material-catalog-upgrade-moofe.sql) migration, which targets the `moofe_` prefix.

---

## Repository Structure

Core documentation:

```text
README.md
VISION.md
ROADMAP.md
CHANGELOG.md
docs/architecture.md
docs/database.md
docs/decisions.md
docs/glossary.md
```

Component source code:

```text
com_disciplinecoach/
```

---

## Project Status

Current Release:

```text
0.2.2
```

Current Focus:

```text
Exercise & Media Management (Frontend)
Multilingual Exercises, Tags and Materials
Knowledge Sharing within Disciplines
Preparation for Training Plans
```

---

## Author

Frits van Leeuwen