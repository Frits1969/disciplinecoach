# DisciplineCoach Roadmap

## Version 0.2.3

Release / Uitgave: 2026-12-27

---

# Nederlands

## Richting van het Project

DisciplineCoach ontwikkelt zich van een component voor disciplinebeheer naar een compleet platform voor trainingsvoorbereiding.

De focus verschuift van administratie naar ondersteuning van trainers tijdens het voorbereiden, beheren en verbeteren van trainingen.

Het uiteindelijke doel is om binnen Joomla een gedeeld kennisplatform te bieden waarin trainers oefeningen, kennis en trainingsplannen kunnen opbouwen en hergebruiken.

---

## Huidige Basis (t/m Versie 0.2.3)

Beschikbaar:

- Disciplinebeheer (Administrator), inclusief aantal unieke trainers per discipline en sortering
- Membershipbeheer
- Moderatorbeheer
- Discipline Requests workflow
- Dashboard statistieken
- Moderator-indicatoren (`👑`)
- Meertalige disciplines
- Activiteitenkeuze op geselecteerde disciplinekaarten
- Frontend oefeningenoverzicht per discipline (`view=exercises`) met zoeken, tagfilter, statusfilter, sorteren en paginering
- Oefeningsafbeeldingen in het overzicht (max. 150 × 150 pixels) en in de detail- en mutatieweergave (max. 500 × 500 pixels)
- Frontend oefeningformulier (`view=exercise&layout=edit`) met taaltabbladen, titel, doel, uitvoering, aanwijzingen, afbeeldingen en status (*Concept* / *Gepubliceerd*)
- Alleen-lezen detailweergave voor gepubliceerde oefeningen
- Meertalige discipline-gebonden tags en herbruikbare meertalige materialen met kruistalige synchronisatie en vertaalvoorstellen
- Verplicht positief geheel aantal per benodigd materiaal en per oefening; bestaande koppelingen vereisen invoer van het aantal
- Tagvertalingen vanuit het frontend-oefeningformulier toevoegen en verbeteren
- Vertalingen van geselecteerde materialen vanuit het frontend-oefeningformulier toevoegen en verbeteren
- Materiaalafbeeldingen koppelen vanuit het oefeningformulier of moderatorbeheer (uploadlimiet 512 KB en 400 × 400 pixels; weergave 100 × 100 pixels in de oefening)
- Tags in de oefeningdetailweergave kommagescheiden tonen
- Moderatorbeheer voor tags en materialen binnen de eigen discipline
- Meertalige frontend routing; bij taalwisseling blijven ook moderatorweergave (`view=metadata`, `layout=tags|materials`) en `discipline_id` behouden

Deze functionaliteit vormt de basis voor verdere uitbreiding van het trainingsplatform.

---

# Gerealiseerd in Versie 0.2.0 t/m 0.2.3

## Oefeningen & Media

Gerealiseerd:

- Oefening aanmaken op de frontend
- Oefening wijzigen (door eigenaar)
- Oefening opslaan als concept of publiceren
- Oefening meertalig beschrijven (titel, doel, uitvoering, aanwijzingen)
- Afbeeldingen uploaden, vervangen en verwijderen bij oefeningen (`ExerciseImageService`)
- Automatische aanmaak van mediamappen (`images/disciplinecoach/exercises/`) via `script.php`
- Oefening koppelen aan een discipline
- Oefeningen bekijken in detailweergave (alleen-lezen voor overige leden)
- Oefeningsafbeeldingen begrensd weergeven: 150 × 150 pixels in de lijst en 500 × 500 pixels in detail- en mutatiescherm

## Oefenmaterialen & Tags

Gerealiseerd:

- Disciplinegebonden meertalige materiaalcatalogus met oefeningkoppelingen en suggesties
- Discipline-gebonden meertalige tags met kruistalige synchronisatie en vertaalvoorstellen voor nieuwe tags
- Moderatorpagina's voor het toevoegen, wijzigen en verwijderen van tags en disciplinegebonden materialen
- Zoeken op woorden en filteren op tags en status in het oefeningenoverzicht

## Meertalige Navigatie & Backoffice

Gerealiseerd:

- Behoud van actieve view, `discipline_id`, `id`, `layout` en menu-item bij wisselen van websitetaal
- Taalfallback in overzichten zodat oefeningen ook zichtbaar zijn als een vertaling in de actieve taal nog ontbreekt
- Sorteerbare trainerskolom in het backoffice-overzicht van disciplines
- PHP 8+ referentieveiligheid bij database-aanroepen

---

# Gepland voor Komende Versies

## Versie 0.2.x — Uitbreiding Oefeningen & Media

### Doel

Oefeningen verder verrijken, beheren en visueel ondersteunen.

### Gepland

- Oefeningen verwijderen en archiveren vanuit de interface
- Tijdsduur (`duration`) en samenvatting (`summary`) invullen en tonen in de interface
- Oefeningen koppelen aan meerdere disciplines (indien gewenst)
- Meerdere afbeeldingen per oefening ondersteunen
- Basisafbeeldingen beschikbaar stellen en beheren door moderators

---

## Oefenbibliotheken

### Doel

Iedere trainer bouwt eigen kennis op en vindt relevante oefeningen snel terug.

### Gepland

- Persoonlijke oefenbibliotheek
- Favoriete oefeningen
- Zoeken op auteur en moeilijkheidsgraad
- Hergebruik en kopiëren van bestaande oefeningen

---

## Gedeelde Kennis & Samenwerking

### Doel

Kennis tussen trainers delen en gezamenlijk verbeteren.

### Gepland

- Oefeningen van andere trainers kopiëren naar eigen bibliotheek
- Voorstellen doen voor verbeteringen
- Gezamenlijke kwaliteitsverbetering

---

## Moderators (Inhoudsbeheer)

### Doel

Kwaliteit van gedeelde inhoud binnen een discipline bewaken.

### Gepland

- Oefeningen beoordelen
- Oefeningen verbeteren
- Basisafbeeldingen beheren
- Gedeelde inhoud onderhouden

---

## Trainingsvoorbereiding

### Doel

Volledige trainingen kunnen opbouwen op basis van bestaande oefeningen.

### Gepland

- Trainingsblokken maken
- Oefeningen combineren
- Trainingsplannen opslaan
- Trainingsplannen hergebruiken

---

## Dashboard Uitbreidingen

### Gepland

- Oefeningen teller
- Trainingsplannen teller
- Moderators teller
- Activiteitsoverzicht

---

# Latere Fasen

## Versie 0.3.0

Mogelijke uitbreiding:

- Trainingskalender
- Trainingshistorie
- Versiebeheer van oefeningen
- Statistieken

---

## Versie 0.4.0

Mogelijke uitbreiding:

- Teams
- Groepen
- Seizoensplanning
- Trainingsprogramma's

---

# Eindbeeld

DisciplineCoach wordt een platform waarin:

- Trainers samenwerken
- Kennis gedeeld wordt
- Oefeningen hergebruikt worden
- Trainingsplannen opgebouwd worden
- Kwaliteit bewaakt wordt

zonder dat trainers hun eigen coachingstijl verliezen.

---

### Componentinformatie

- **Component:** DisciplineCoach (`com_disciplinecoach`)
- **Huidige Release:** 0.2.3
- **Auteur:** Frits van Leeuwen

---

# English

## Project Direction

DisciplineCoach is evolving from a discipline management component into a complete training preparation platform.

The focus is shifting from administration toward supporting trainers while preparing, managing and improving training sessions.

The long-term goal is to provide a shared knowledge platform within Joomla where trainers can build, reuse and improve exercises and training plans.

---

## Current Foundation (up to Version 0.2.3)

Available:

- Discipline Management (Administrator), including unique trainer counts and sorting
- Membership Management
- Moderator Management
- Discipline Requests workflow
- Dashboard Statistics
- Moderator Indicators (`👑`)
- Multilingual Disciplines
- Activity choice dialog on selected discipline cards
- Frontend exercises overview per discipline (`view=exercises`) with word search, tag filter, status filter, sorting and pagination
- Frontend exercise form (`view=exercise&layout=edit`) with language tabs, title, goal, instructions, points of attention, images and status (*Draft* / *Published*)
- Read-only detail view for published exercises
- Multilingual discipline-scoped tags and reusable materials with cross-language synchronization and translation prompts
- Small images for required materials uploaded in the exercise form or moderator management (up to 512 KB and 400 × 400 pixels)
- Moderator management of tags and materials within the moderator's own discipline
- Multilingual frontend routing; language switching also preserves the moderator view (`view=metadata`, `layout=tags|materials`) and `discipline_id`

This functionality forms the foundation for expanding the training preparation platform.

---

# Completed in Versions 0.2.0 through 0.2.3

## Exercises & Media

Implemented:

- Create exercises on the frontend
- Edit exercises (by owner)
- Save exercises as draft or publish them
- Describe exercises in multiple languages (title, goal, instructions, points of attention)
- Upload, replace and delete exercise images (`ExerciseImageService`)
- Automatic media folder creation (`images/disciplinecoach/exercises/`) via `script.php`
- Link exercises to a discipline
- View exercises in read-only detail view (for other discipline members)

## Exercise Materials & Tags

Implemented:

- Multilingual discipline-scoped material catalog with exercise links and suggestions
- Discipline-scoped multilingual tags with cross-language synchronization and translation proposals for new tags
- Add and improve tag translations directly from the frontend exercise form
- Add and improve translations for selected materials directly from the frontend exercise form
- Require a positive whole-number quantity for each material linked to an exercise
- Upload shared material images from the exercise form and moderator material management; display them at 100 × 100 pixels in exercise views
- Display exercise images at up to 150 × 150 pixels in the list and 500 × 500 pixels in detail and edit views
- Show detail-view tags separated by commas
- Moderator pages to add, edit and delete tags and to edit/delete material entries
- Word search, tag filtering and status filtering in the exercises overview

## Multilingual Navigation & Backoffice

Implemented:

- Preservation of active view, `discipline_id`, `id`, `layout` and menu item when switching site language
- Language fallback in overviews so exercises remain visible even if a translation in the active language is missing
- Sortable trainer count column in the backoffice disciplines overview
- PHP 8+ reference safety across database calls

---

# Planned for Upcoming Releases

## Version 0.2.x — Exercise & Media Extensions

### Goal

Further enrich, manage and visually support exercises.

### Planned

- Delete and archive exercises from the UI
- Expose duration (`duration`) and summary (`summary`) fields in the UI
- Link exercises to multiple disciplines (if needed)
- Support multiple images per exercise
- Shared base images managed by moderators

---

## Exercise Libraries

### Goal

Allow trainers to build their own knowledge base and quickly locate relevant exercises.

### Planned

- Personal exercise libraries
- Favorite exercises
- Search by author and difficulty level
- Reuse and copy existing exercises

---

## Shared Knowledge & Collaboration

### Goal

Enable collaboration between trainers and collective improvement.

### Planned

- Copy exercises from other trainers into a personal library
- Propose or apply exercise improvements
- Collaborative quality refinement

---

## Moderators (Content Management)

### Goal

Maintain the quality of shared content within a discipline.

### Planned

- Review exercises
- Improve exercises
- Manage base images
- Maintain shared content

---

## Training Preparation

### Goal

Build complete training sessions using existing exercises.

### Planned

- Training blocks
- Combine exercises
- Save training plans
- Reuse training plans

---

## Dashboard Enhancements

### Planned

- Exercise counter
- Training plan counter
- Moderator counter
- Activity overview

---

# Future Phases

## Version 0.3.0

Possible additions:

- Training calendar
- Training history
- Exercise versioning
- Statistics

---

## Version 0.4.0

Possible additions:

- Teams
- Groups
- Seasonal planning
- Training programs

---

# End Vision

DisciplineCoach will become a platform where:

- Trainers collaborate
- Knowledge is shared
- Exercises are reused
- Training plans are developed
- Quality is maintained

while allowing every trainer to keep their own coaching style.

---

### Component Information

- **Component:** DisciplineCoach (`com_disciplinecoach`)
- **Current Release:** 0.2.3
- **Author:** Frits van Leeuwen
