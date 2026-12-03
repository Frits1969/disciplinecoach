# DisciplineCoach Database Documentation

## Version 0.2.0

A multilingual Joomla database architecture for discipline management, memberships, training preparation and knowledge sharing.

---

# Nederlands

## Doel

De database van DisciplineCoach ondersteunt:

- Disciplinebeheer
- Membershipbeheer
- Moderatorbeheer
- Discipline Requests
- Oefeningen
- Trainingsvoorbereidingen
- Kennisdeling

De database is ontworpen om schaalbaar te blijven terwijl hergebruik van gegevens wordt gestimuleerd.

---

# Ontwerpprincipes

## Meertaligheid

Alle gebruikersgerichte inhoud moet meerdere talen kunnen ondersteunen.

Daarom wordt taalafhankelijke informatie gescheiden opgeslagen van gedeelde informatie.

---

## Hergebruik

Gegevens worden slechts één keer opgeslagen en daarna zoveel mogelijk hergebruikt.

Voorbeelden:

- Een afbeelding kan in meerdere oefeningen gebruikt worden.
- Een oefening kan in meerdere trainingen gebruikt worden.
- Een trainer kan meerdere disciplines hebben.

---

## Koppelingen

Relaties worden zoveel mogelijk vastgelegd met koppelings- of referentietabellen.

Dit zorgt voor flexibiliteit en uitbreidbaarheid.

---

# Kern Tabellen

## Disciplines

```text
#__dc_disciplines
```

Bevat disciplinegegevens die niet afhankelijk zijn van taal.

Voorbeelden:

- Afbeelding
- Publicatiestatus
- Aanmaakdatum
- Wijzigingsdatum

---

## Discipline Vertalingen

```text
#__dc_disciplines_lang
```

Bevat taalafhankelijke disciplinegegevens.

Voorbeelden:

- Titel
- Alias
- Taalcode

---

## Memberships

```text
#__dc_discipline_memberships
```

Koppelt gebruikers aan disciplines.

Daarnaast bevat deze tabel moderatorinformatie.

Voorbeelden:

```text
user_id
discipline_id
is_moderator
```

---

## Discipline Requests

```text
#__dc_discipline_requests
```

Bevat aanvragen voor nieuwe disciplines.

Voorbeelden:

```text
discipline_name
request_text
status
requested
processed
processed_by
```

---

# Relaties

## Gebruiker naar Discipline

```text
Gebruiker
↓
Membership
↓
Discipline
```

Een gebruiker kan meerdere disciplines hebben.

Een discipline kan meerdere gebruikers bevatten.

---

## Discipline naar Vertaling

```text
Discipline
↓
Vertalingen
```

Een discipline kan meerdere vertalingen bevatten.

---

## Discipline naar Moderator

```text
Discipline
↓
Membership
↓
Moderator
```

Moderatorstatus wordt bepaald door:

```text
is_moderator = 1
```

---

# Requests

## Statuswaarden

Ondersteunde statuswaarden:

```text
pending
approved
rejected
```

---

## Workflow

```text
Aanvraag
↓
Beoordeling
↓
Goedkeuren of Afwijzen
↓
Discipline
↓
Membership
↓
Moderator
```

---

## Historie

Requests blijven bewaard.

Hierdoor blijft zichtbaar:

- Wie een aanvraag deed
- Wanneer dit gebeurde
- Hoe deze werd verwerkt

---

# Oefeningen (Toekomstige Structuur)

## Doel

Oefeningen vormen de basis van trainingsvoorbereiding.

Een oefening zal onder andere bevatten:

```text
Titel
Beschrijving
Auteur
Discipline
```

---

## Mogelijke Tabel

```text
#__dc_exercises
```

---

## Mogelijke Velden

```text
id
title
description
created_by
created
modified
published
```

---

# Oefenafbeeldingen

## Doel

Visualiseren van oefeningen.

Een afbeelding kan gekoppeld worden aan:

- Eén oefening
- Meerdere oefeningen

---

## Mogelijke Tabellen

```text
#__dc_images
#__dc_exercise_images
```

---

# Trainingsvoorbereiding

## Doel

Trainers ondersteunen bij het opbouwen van trainingen.

---

## Mogelijke Structuur

```text
Training
↓
Training Blocks
↓
Exercises
```

---

## Mogelijke Tabellen

```text
#__dc_training_plans
#__dc_training_blocks
#__dc_training_plan_items
```

---

# Zoekfunctionaliteit

Zoeken moet uiteindelijk mogelijk zijn op:

```text
Disciplines
Oefeningen
Auteurs
Tags
Trainingsplannen
```

---

# Dashboardgegevens

Dashboardstatistieken worden rechtstreeks uit de database berekend.

Voorbeelden:

```text
Discipline Count
Membership Count
Pending Request Count
```

---

# Audit Gegevens

Belangrijke wijzigingen moeten herleidbaar blijven.

Voorbeelden:

```text
created
created_by
modified
modified_by
processed
processed_by
```

---

# Engelse Versie

# Purpose

The DisciplineCoach database supports:

- Discipline Management
- Membership Management
- Moderator Management
- Discipline Requests
- Exercises
- Training Preparation
- Knowledge Sharing

The database is designed to remain scalable while encouraging content reuse.

---

# Design Principles

## Multilingual Support

All user-facing content should support multiple languages.

Language-dependent data is therefore stored separately from shared data.

---

## Reuse

Data should be stored once and reused whenever possible.

Examples:

- One image can be used by multiple exercises.
- One exercise can be used in multiple training plans.
- One trainer can belong to multiple disciplines.

---

## Relationships

Relationships are stored through linking or reference tables whenever possible.

This provides maximum flexibility.

---

# Core Tables

## Disciplines

```text
#__dc_disciplines
```

Stores shared discipline information.

Examples:

- Image
- Publication state
- Created date
- Modified date

---

## Discipline Translations

```text
#__dc_disciplines_lang
```

Stores language-dependent discipline information.

Examples:

- Title
- Alias
- Language code

---

## Memberships

```text
#__dc_discipline_memberships
```

Connects users to disciplines.

Also stores moderator information.

Examples:

```text
user_id
discipline_id
is_moderator
```

---

## Discipline Requests

```text
#__dc_discipline_requests
```

Stores requests for new disciplines.

Examples:

```text
discipline_name
request_text
status
requested
processed
processed_by
```

---

# Relationships

## User To Discipline

```text
User
↓
Membership
↓
Discipline
```

A user can belong to multiple disciplines.

A discipline can contain multiple users.

---

## Discipline To Translation

```text
Discipline
↓
Translations
```

A discipline can contain multiple translations.

---

## Discipline To Moderator

```text
Discipline
↓
Membership
↓
Moderator
```

Moderator status is determined by:

```text
is_moderator = 1
```

---

# Requests

## Status Values

Supported statuses:

```text
pending
approved
rejected
```

---

## Workflow

```text
Request
↓
Review
↓
Approve or Reject
↓
Discipline
↓
Membership
↓
Moderator
```

---

## History

Requests remain stored.

This allows tracking:

- Who submitted a request
- When it was submitted
- How it was processed

---

# Exercises (Future Structure)

## Purpose

Exercises form the foundation of training preparation.

An exercise may contain:

```text
Title
Description
Author
Discipline
```

---

## Possible Table

```text
#__dc_exercises
```

---

## Possible Fields

```text
id
title
description
created_by
created
modified
published
```

---

# Exercise Images

## Purpose

Provide visual support for exercises.

One image may be linked to:

- One exercise
- Multiple exercises

---

## Possible Tables

```text
#__dc_images
#__dc_exercise_images
```

---

# Training Preparation

## Purpose

Support trainers while building training sessions.

---

## Possible Structure

```text
Training
↓
Training Blocks
↓
Exercises
```

---

## Possible Tables

```text
#__dc_training_plans
#__dc_training_blocks
#__dc_training_plan_items
```

---

# Search Functionality

Search should eventually support:

```text
Disciplines
Exercises
Authors
Tags
Training Plans
```

---

# Dashboard Data

Dashboard statistics are calculated directly from database records.

Examples:

```text
Discipline Count
Membership Count
Pending Request Count
```

---

# Audit Information

Important changes should remain traceable.

Examples:

```text
created
created_by
modified
modified_by
processed
processed_by
```

---

# Component

DisciplineCoach

# Status

0.2.0 Development

# Author

Frits van Leeuwen
