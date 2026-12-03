# DisciplineCoach Design Decisions

## Version 0.2.0

This document contains the active design decisions that guide the development of DisciplineCoach.

The purpose of this document is not to describe history, but to document the choices that are currently valid for the project.

---

# Nederlands

# Doel

Dit document beschrijft de ontwerpbesluiten die richting geven aan de verdere ontwikkeling van DisciplineCoach.

Wanneer nieuwe functionaliteit wordt ontwikkeld, moet deze passen binnen de hier beschreven uitgangspunten.

---

# Actieve Ontwerpbesluiten

## Joomla First

### Besluit

DisciplineCoach volgt Joomla-standaarden waar mogelijk.

### Reden

Dit zorgt voor:

- Betere onderhoudbaarheid
- Betere compatibiliteit
- Eenvoudigere upgrades
- Lagere leercurve voor ontwikkelaars

### Gevolg

Nieuwe functionaliteit maakt gebruik van:

- Joomla MVC
- Joomla Query Builder
- Joomla Forms
- Joomla ACL
- Joomla Content Languages

---

## Multilingual First

### Besluit

Alle gebruikersgerichte inhoud moet voorbereid zijn op meertaligheid.

### Reden

DisciplineCoach moet bruikbaar zijn voor internationale organisaties.

### Gevolg

Vertaalbare inhoud wordt gescheiden opgeslagen van gedeelde gegevens.

Voorbeelden:

```text
Discipline namen
Oefeningstitels
Trainingsbeschrijvingen
```

---

## Moderators Zijn Memberships

### Besluit

Een moderator is geen apart object.

### Reden

Een moderator is in feite een lid met extra rechten.

### Gevolg

Moderatorstatus wordt opgeslagen in:

```text
#__dc_discipline_memberships.is_moderator
```

---

## Requests Zijn Historische Gegevens

### Besluit

Requests beschrijven een aanvraag.

Requests bepalen niet de actuele situatie.

### Reden

Actuele rechten moeten niet afhankelijk zijn van historische gegevens.

### Gevolg

De actuele moderatorstatus wordt altijd bepaald vanuit:

```text
#__dc_discipline_memberships
```

en nooit vanuit requests.

---

## Hergebruik Boven Duplicatie

### Besluit

Inhoud moet zoveel mogelijk worden hergebruikt.

### Reden

Duplicatie maakt onderhoud moeilijker.

### Gevolg

Een oefening moet in meerdere trainingen gebruikt kunnen worden.

Een afbeelding moet in meerdere oefeningen gebruikt kunnen worden.

---

## Trainers Staan Centraal

### Besluit

Nieuwe functionaliteit wordt beoordeeld vanuit het perspectief van de trainer.

### Reden

Trainers zijn de primaire gebruikers van het platform.

### Gevolg

Gebruiksgemak voor trainers heeft voorrang boven technische elegantie.

---

## Kennisdeling Is Een Kernfunctie

### Besluit

DisciplineCoach stimuleert actief kennisdeling.

### Reden

De waarde van het platform groeit door samenwerking.

### Gevolg

Gebruikers moeten inhoud kunnen:

- Delen
- Hergebruiken
- Verbeteren

---

## Visuele Duidelijkheid

### Besluit

Belangrijke informatie moet direct zichtbaar zijn.

### Reden

Gebruikers moeten snel kunnen zien wat relevant is.

### Voorbeelden

- Dashboard statistieken
- Moderator kroontje
- Selectiestatus van disciplines

---

## Businesslogica Buiten Templates

### Besluit

Templates zijn uitsluitend bedoeld voor presentatie.

### Reden

Dit houdt de architectuur onderhoudbaar.

### Gevolg

Businesslogica hoort thuis in:

```text
Models
Services
Controllers
```

niet in:

```text
Templates
```

---

## Database Is De Waarheid

### Besluit

De database is de enige bron van waarheid.

### Reden

Voorkomt inconsistent gedrag.

### Gevolg

Dashboardstatistieken worden rechtstreeks uit databasegegevens berekend.

---

# Functionele Richting

## DisciplineCoach Is Meer Dan Disciplinebeheer

### Besluit

Disciplinebeheer is een onderdeel van het platform, niet het einddoel.

### Gevolg

Nieuwe ontwikkelingen richten zich op:

- Oefeningen
- Trainingsvoorbereiding
- Kennisdeling
- Samenwerking

---

## Oefeningen Zijn De Centrale Bouwstenen

### Besluit

De toekomstige functionaliteit draait om oefeningen.

### Reden

Trainingsvoorbereiding bestaat uiteindelijk uit oefeningen.

### Gevolg

Nieuwe modules moeten rekening houden met:

- Oefeningen
- Oefenbibliotheken
- Trainingsblokken
- Trainingsplannen

---

## Trainingsvoorbereiding Wordt Opgebouwd Uit Oefeningen

### Besluit

Trainingen worden samengesteld uit bestaande oefeningen.

### Reden

Dit stimuleert hergebruik.

### Gevolg

Trainingsobjecten verwijzen bij voorkeur naar oefeningen.

---

## Samenwerking Boven Individualisme

### Besluit

DisciplineCoach ondersteunt zowel persoonlijk gebruik als samenwerking.

### Gevolg

Gebruikers moeten eigen inhoud kunnen behouden én inhoud van anderen kunnen gebruiken.

---

# English

# Purpose

This document describes the active design decisions that guide the future development of DisciplineCoach.

New functionality should align with these principles.

---

# Active Design Decisions

## Joomla First

### Decision

DisciplineCoach follows Joomla standards whenever possible.

### Reason

This provides:

- Better maintainability
- Better compatibility
- Easier upgrades
- Lower learning curve

### Consequence

New functionality should use:

- Joomla MVC
- Joomla Query Builder
- Joomla Forms
- Joomla ACL
- Joomla Content Languages

---

## Multilingual First

### Decision

All user-facing content should support multiple languages.

### Reason

DisciplineCoach should remain useful for international organizations.

### Consequence

Translatable content is stored separately from shared data.

Examples:

```text
Discipline Names
Exercise Titles
Training Descriptions
```

---

## Moderators Are Memberships

### Decision

A moderator is not a separate entity.

### Reason

A moderator is simply a member with additional permissions.

### Consequence

Moderator status is stored in:

```text
#__dc_discipline_memberships.is_moderator
```

---

## Requests Are Historical Records

### Decision

Requests describe a request, not the current state.

### Reason

Current permissions should not depend on historical data.

### Consequence

Moderator status is always determined from:

```text
#__dc_discipline_memberships
```

and never from requests.

---

## Reuse Over Duplication

### Decision

Content should be reusable whenever possible.

### Reason

Duplication increases maintenance complexity.

### Consequence

Exercises should be reusable.

Images should be reusable.

Training structures should avoid copying data.

---

## Trainers Come First

### Decision

New functionality is evaluated from the trainer's perspective.

### Reason

Trainers are the primary users of the platform.

### Consequence

Trainer usability has priority over technical elegance.

---

## Knowledge Sharing Is Core Functionality

### Decision

DisciplineCoach actively promotes knowledge sharing.

### Reason

Platform value grows through collaboration.

### Consequence

Users should be able to:

- Share content
- Reuse content
- Improve content

---

## Visual Clarity

### Decision

Important information should be visible immediately.

### Reason

Users should quickly understand what is relevant.

### Examples

- Dashboard statistics
- Moderator crowns
- Discipline selection states

---

## Business Logic Outside Templates

### Decision

Templates are presentation only.

### Reason

This keeps architecture maintainable.

### Consequence

Business logic belongs in:

```text
Models
Services
Controllers
```

not in:

```text
Templates
```

---

## Database Is The Source Of Truth

### Decision

The database is the single source of truth.

### Reason

Prevents inconsistent behaviour.

### Consequence

Dashboard statistics are calculated directly from database records.

---

# Functional Direction

## DisciplineCoach Is More Than Discipline Management

### Decision

Discipline management is a foundation, not the final goal.

### Consequence

Future development focuses on:

- Exercises
- Training Preparation
- Knowledge Sharing
- Collaboration

---

## Exercises Are The Core Building Blocks

### Decision

Future functionality revolves around exercises.

### Reason

Training preparation is ultimately built from exercises.

### Consequence

New modules must support:

- Exercises
- Exercise Libraries
- Training Blocks
- Training Plans

---

## Training Preparation Is Built From Exercises

### Decision

Training sessions should be assembled from existing exercises.

### Reason

Encourages reuse.

### Consequence

Training-related objects should reference exercises whenever possible.

---

## Collaboration Over Isolation

### Decision

DisciplineCoach supports both individual use and collaboration.

### Consequence

Users should be able to maintain their own content while benefiting from the work of others.

---

# Component

DisciplineCoach

# Status

0.2.0 Development

# Author

Frits van Leeuwen
