# DisciplineCoach Glossary

## Version 0.2.0

A multilingual reference glossary for the DisciplineCoach platform.

---

# Nederlands

## Doel

Dit document bevat de officiële begrippen die binnen DisciplineCoach worden gebruikt.

Het doel is:

- Consistente terminologie
- Duidelijke communicatie
- Ondersteuning van documentatie
- Ondersteuning van ontwikkeling

Wanneer een begrip in meerdere documenten voorkomt, heeft de betekenis in deze glossary voorrang.

---

## A

### Activiteitenkeuze

De keuze-dialoog op de frontend die verschijnt wanneer een trainer op een geselecteerde disciplinekaart klikt.

Opties in v0.2.0:

- Oefening uitwerken
- Trainingsvoorbereiding maken *(binnenkort beschikbaar)*

### Afbeelding

Een afbeelding die gebruikt wordt ter ondersteuning van een discipline, oefening of trainingsvoorbereiding.

Afbeeldingen voor oefeningen worden in toekomstige versies uitgebreid voor hergebruik en beheer door moderators.

### Auteur

De gebruiker die een object heeft gemaakt (`created_by`).

Voorbeelden:

- Discipline
- Oefening
- Tag
- Trainingsplan *(toekomstig)*

---

## B

### Basisafbeelding

*(Toekomstig)* Een afbeelding die beschikbaar wordt gesteld voor gebruik door meerdere trainers en beheerd wordt door moderators.

### Businesslogica

De regels die bepalen hoe DisciplineCoach werkt.

Businesslogica hoort thuis in `Models`, `Helpers`, `Services` en `Controllers`, en niet in templates.

---

## C

### Concept

Een oefening met publicatiestatus `0` die nog in voorbereiding is. Een concept is alleen zichtbaar en bewerkbaar voor de eigenaar.

---

## D

### Dashboard

Het startscherm van het administratieve gedeelte van DisciplineCoach.

Het dashboard geeft inzicht in:

- Disciplines
- Memberships
- Requests
- Statistieken

### Dashboard Teller

Een dynamische waarde die rechtstreeks uit de database wordt berekend (bijv. aantal disciplines, aantal memberships, aantal openstaande requests).

### Discipline

Een vakgebied, sport, activiteit of categorie waarin gebruikers actief kunnen zijn (bijv. Badminton, Judo, Turnen, Atletiek).

### Disciplinekaart

De visuele weergave van een discipline op de frontend.

Een disciplinekaart kan bevatten:

- Afbeelding
- Titel
- Selectiestatus
- Moderatorindicator (`👑`)
- Actieknop naar de activiteitenkeuze (bij geselecteerde disciplines)

### Discipline Request

Een aanvraag voor een discipline die nog niet bestaat. Requests worden beoordeeld door een administrator.

---

## G

### Gebruiker

Een Joomla-gebruiker binnen DisciplineCoach. Een gebruiker kan meerdere rollen hebben.

### Gepubliceerd

Een status (`published = 1`) waarbij een discipline zichtbaar is voor selectie of een oefening zichtbaar is voor alle leden van die discipline.

---

## K

### Kennisdeling

Het delen van oefeningen, ervaringen en trainingsmethoden tussen trainers. Kennisdeling is een kernonderdeel van DisciplineCoach.

### Kennisplatform

De langetermijnvisie van DisciplineCoach waarin trainers samenwerken, kennis hergebruiken en trainingskwaliteit verbeteren.

---

## M

### Materiaal

Een benodigdheid voor een oefening, gestructureerd en meertalig opgeslagen in `#__dc_exercise_materials` en `#__dc_exercise_materials_lang`. Bestaande materialen binnen een discipline worden automatisch voorgesteld bij nieuwe oefeningen.

### Meertaligheid

Ondersteuning voor meerdere talen binnen DisciplineCoach op basis van Joomla Content Languages.

### Membership

De koppeling tussen een gebruiker en een discipline in `#__dc_discipline_memberships`.

### Moderator

Een gebruiker met aanvullende bevoegdheden binnen een discipline. Een moderator is altijd ook een member.

### Moderator Indicator

Een visuele aanduiding (`👑` kroontje) die laat zien dat een gebruiker moderator is voor een discipline.

### Moderatorstatus

De actuele moderatorstatus, vastgelegd in `#__dc_discipline_memberships.is_moderator`.

---

## O

### Oefening

De basiseenheid van een trainingsvoorbereiding, opgeslagen in `#__dc_exercises` en `#__dc_exercises_lang`.

Een oefening bevat in v0.2.0:

- Discipline en auteur
- Publicatiestatus (*Concept* of *Gepubliceerd*)
- Per taal: Titel, Alias, Doel, Uitvoering, Aanwijzingen en Materialen
- Tags

### Oefenbibliotheek

*(Toekomstig)* Een persoonlijke of gedeelde verzameling oefeningen die doorzocht en hergebruikt kan worden.

### Oefeningenoverzicht

De frontend-view (`view=exercises`) per discipline waar leden gepubliceerde oefeningen en eigen concepten kunnen bekijken, doorzoeken, filteren op tags en status, en sorteren.

---

## P

### Pending

Een request dat nog niet verwerkt is (`status = 'pending'`).

### Platform

De complete DisciplineCoach omgeving voor disciplinebeheer, oefeningen, kennisdeling en (toekomstig) trainingsvoorbereiding.

---

## Q

### Query Builder

De Joomla-technologie die gebruikt wordt voor veilige, onderhoudbare en consistente databasecommunicatie.

---

## R

### Request

Een aanvraag die door een gebruiker wordt ingediend voor een nieuwe discipline.

### Reuse

Het principe waarbij bestaande inhoud (zoals oefeningen, tags, materialen en afbeeldingen) opnieuw wordt gebruikt in plaats van gedupliceerd.

### Router

De frontend-componentrouter (`Site\Service\Router`) die in combinatie met `AssociationHelper` het juiste taalgebonden menu-item (`Itemid`) behoudt zonder query-parameters te verstoren.

---

## S

### Selectiestatus

Geeft aan of een gebruiker een discipline heeft geselecteerd (lid is van die discipline).

### Shared Knowledge

Gedeelde kennis binnen de community, zoals gepubliceerde oefeningen, materialen, afbeeldingen en trainingsplannen.

### Source Of Truth

De plaats waar de actuele waarheid wordt bepaald. Voor moderatorrechten is dit `#__dc_discipline_memberships`.

---

## T

### Taalassociatie

De koppeling via `AssociationHelper` en `AssociationsHelper` die ervoor zorgt dat bij een taalwissel op de frontend dezelfde oefening, discipline en view actief blijven.

### Taalfallback

Het mechanisme in overzichten en detailweergaven waarbij wordt teruggevallen op `nl-NL` (of een beschikbare vertaling) als een item nog geen vertaling heeft in de actieve websitetaal.

### Tag

Een discipline-gebonden trefwoord dat wordt gebruikt om oefeningen te categoriseren, meertalig opgeslagen in `#__dc_tags` en `#__dc_tags_lang` en gekoppeld via `#__dc_exercise_tag_map`.

### Trainer

De primaire gebruiker van DisciplineCoach die disciplines kiest, oefeningen uitwerkt en (toekomstig) trainingsplannen opstelt.

### Trainingsblok

*(Toekomstig)* Een verzameling oefeningen binnen een training.

### Trainingsplan

*(Toekomstig)* Een complete trainingsvoorbereiding bestaande uit trainingsblokken en oefeningen.

### Trainingsvoorbereiding

Het proces van het ontwerpen van een volledige training op basis van oefeningen.

---

## V

### Vertaling

Taalafhankelijke inhoud opgeslagen in `*_lang` tabellen (zoals disciplinetitels, oefeninginhoud, tags en materialen).

### Visie

Het langetermijndoel van DisciplineCoach, vastgelegd in `VISION.md`.

---

### Componentinformatie

- **Component:** DisciplineCoach (`com_disciplinecoach`)
- **Status:** Release 0.2.0
- **Auteur:** Frits van Leeuwen

---

# English

## Purpose

This document contains the official terminology used within DisciplineCoach.

Its purpose is to provide:

- Consistent terminology
- Clear communication
- Documentation support
- Development guidance

The definitions in this glossary take precedence whenever terms appear elsewhere.

---

## A

### Activity Choice

The frontend modal dialog shown when a trainer clicks a selected discipline card.

Options in v0.2.0:

- Create an exercise
- Create a training plan *(coming soon)*

### Author

The user who created an object (`created_by`).

Examples:

- Discipline
- Exercise
- Tag
- Training Plan *(future)*

---

## B

### Base Image

*(Future)* An image intended for reuse by multiple trainers and maintained by moderators.

### Business Logic

The rules that determine how DisciplineCoach works.

Business logic belongs in `Models`, `Helpers`, `Services` and `Controllers`, not in templates.

---

## D

### Dashboard

The administrative start page of DisciplineCoach, providing insight into disciplines, memberships, requests and statistics.

### Dashboard Counter

A dynamic value calculated directly from database records (e.g., Discipline Count, Membership Count, Pending Request Count).

### Discipline

A category, activity, sport or area of expertise (e.g., Badminton, Judo, Gymnastics, Athletics).

### Discipline Card

The visual representation of a discipline on the frontend, displaying its image, title, selection state, moderator indicator (`👑`), and activity choice trigger when selected.

### Discipline Request

A request for a discipline that does not yet exist. Requests are reviewed by an administrator.

### Draft

An exercise with publication status `0` that is still being prepared. A draft is visible and editable only to its owner.

---

## E

### Exercise

The fundamental building block of training preparation, stored in `#__dc_exercises` and `#__dc_exercises_lang`.

In v0.2.0, an exercise includes:

- Discipline and author
- Publication state (*Draft* or *Published*)
- Per language: Title, Alias, Goal, Instructions, Points of Attention and Materials
- Tags

### Exercise Library

*(Future)* A personal or shared collection of exercises that can be searched and reused.

### Exercises Overview

The per-discipline frontend view (`view=exercises`) where discipline members can browse, search, filter by tags and status, and sort published exercises and their own drafts.

---

## I

### Image

An image used to support a discipline, exercise or training preparation. Exercise image management and reusable base images are planned for upcoming releases.

---

## K

### Knowledge Platform

The long-term vision of DisciplineCoach where trainers collaborate, share knowledge, reuse exercises and improve training quality.

### Knowledge Sharing

The sharing of exercises, experience and training methods between trainers. Knowledge sharing is a core feature.

---

## L

### Language Association

The linking mechanism via `AssociationHelper` and `AssociationsHelper` that preserves the active exercise, discipline and view when switching site languages on the frontend.

### Language Fallback

The mechanism in overviews and detail views that falls back to `nl-NL` (or an available translation) when an item does not yet have a translation in the active site language.

---

## M

### Material

A required item for an exercise, stored in a structured multilingual format in `#__dc_exercise_materials` and `#__dc_exercise_materials_lang`. Existing materials within a discipline are suggested automatically when editing exercises.

### Membership

The relationship between a user and a discipline stored in `#__dc_discipline_memberships`.

### Moderator

A user with additional permissions within a discipline. A moderator is always a member.

### Moderator Indicator

A visual indicator (`👑` crown) showing that a user is a moderator for a discipline.

### Moderator Status

The current moderator status, stored in `#__dc_discipline_memberships.is_moderator`.

### Multilingual Support

Support for multiple languages throughout the platform based on Joomla Content Languages.

---

## P

### Pending

A request waiting for administrator review (`status = 'pending'`).

### Platform

The complete DisciplineCoach environment covering discipline management, exercises, knowledge sharing and (future) training preparation.

### Published

A state (`published = 1`) in which a discipline is available for selection or an exercise is visible to all members of that discipline.

---

## Q

### Query Builder

The Joomla technology used for secure, maintainable and consistent database communication.

---

## R

### Request

A request submitted by a user for a new discipline.

### Reuse

The principle of using existing content (such as exercises, tags, materials and images) instead of creating duplicates.

### Router

The frontend component router (`Site\Service\Router`) working together with `AssociationHelper` to preserve a valid language-matching menu `Itemid` without altering query-parameter routing.

---

## S

### Selection State

Indicates whether a user has selected a discipline (holds a membership).

### Shared Knowledge

Knowledge shared within the community, such as published exercises, materials, images and training plans.

### Source Of Truth

The location that defines the current reality. For moderator rights, this is `#__dc_discipline_memberships`.

---

## T

### Tag

A discipline-scoped keyword used to categorize exercises, stored multilingually in `#__dc_tags` and `#__dc_tags_lang` and linked via `#__dc_exercise_tag_map`.

### Trainer

The primary user of DisciplineCoach who selects disciplines, creates exercises and (in the future) builds training plans.

### Training Block

*(Future)* A collection of exercises within a training session.

### Training Plan

*(Future)* A complete training preparation consisting of training blocks and exercises.

### Training Preparation

The process of designing a complete training session from exercises.

### Translation

Language-dependent content stored in `*_lang` tables (such as discipline titles, exercise content, tags and materials).

---

## U

### User

A Joomla user within DisciplineCoach who may hold multiple roles.

---

## V

### Vision

The long-term goal of DisciplineCoach, documented in `VISION.md`.

---

### Component Information

- **Component:** DisciplineCoach (`com_disciplinecoach`)
- **Status:** Release 0.2.0
- **Author:** Frits van Leeuwen
