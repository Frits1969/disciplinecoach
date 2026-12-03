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

# A

## Afbeelding

Een afbeelding die gebruikt wordt ter ondersteuning van een oefening of trainingsvoorbereiding.

Afbeeldingen kunnen:

- Door trainers worden gebruikt
- Door moderators worden beheerd
- In meerdere oefeningen worden hergebruikt

---

## Auteur

De gebruiker die een object heeft gemaakt.

Voorbeelden:

- Discipline
- Oefening
- Trainingsplan

---

# B

## Basisafbeelding

Een afbeelding die beschikbaar wordt gesteld voor gebruik door meerdere trainers.

Basisafbeeldingen worden beheerd door moderators.

---

## Businesslogica

De regels die bepalen hoe DisciplineCoach werkt.

Businesslogica hoort thuis in:

```text
Models
Services
Controllers
```

en niet in templates.

---

# D

## Dashboard

Het startscherm van het administratieve gedeelte van DisciplineCoach.

Het dashboard geeft inzicht in:

- Disciplines
- Memberships
- Requests
- Statistieken

---

## Dashboard Teller

Een dynamische waarde die rechtstreeks uit de database wordt berekend.

Voorbeelden:

```text
Aantal disciplines
Aantal memberships
Aantal requests
```

---

## Discipline

Een vakgebied, sport, activiteit of categorie waarin gebruikers actief kunnen zijn.

Voorbeelden:

```text
Badminton
Judo
Turnen
Atletiek
```

---

## Disciplinekaart

De visuele weergave van een discipline op de frontend.

Een disciplinekaart kan bevatten:

- Afbeelding
- Titel
- Selectiestatus
- Moderatorindicator

---

## Discipline Request

Een aanvraag voor een discipline die nog niet bestaat.

Requests worden beoordeeld door een administrator.

---

# G

## Gebruiker

Een Joomla-gebruiker binnen DisciplineCoach.

Een gebruiker kan meerdere rollen hebben.

---

# K

## Kennisdeling

Het delen van oefeningen, ervaringen en trainingsmethoden tussen trainers.

Kennisdeling is een kernonderdeel van DisciplineCoach.

---

## Kennisplatform

De langetermijnvisie van DisciplineCoach.

Het platform moet trainers ondersteunen bij:

- Samenwerking
- Hergebruik van kennis
- Verbetering van trainingskwaliteit

---

# M

## Membership

De koppeling tussen een gebruiker en een discipline.

Een membership bepaalt:

```text
Wie deelneemt
Aan welke discipline
```

---

## Moderator

Een gebruiker met aanvullende bevoegdheden binnen een discipline.

Een moderator is altijd ook een member.

---

## Moderator Indicator

Een visuele aanduiding die laat zien dat een gebruiker moderator is voor een discipline.

Huidige vorm:

```text
👑 Kroontje
```

---

## Moderatorstatus

De actuele moderatorstatus.

Bron:

```text
#__dc_discipline_memberships.is_moderator
```

---

## Meertaligheid

Ondersteuning voor meerdere talen binnen DisciplineCoach.

Dit geldt voor alle gebruikersgerichte inhoud.

---

# O

## Oefening

De basiseenheid van een trainingsvoorbereiding.

Een oefening kan bevatten:

- Titel
- Beschrijving
- Afbeeldingen
- Discipline
- Auteur

---

## Oefenbibliotheek

Een verzameling oefeningen.

Een bibliotheek kan:

- Persoonlijk zijn
- Gedeeld worden
- Doorzocht worden

---

# P

## Pending

Een request dat nog niet verwerkt is.

---

## Platform

De complete DisciplineCoach omgeving.

Niet alleen disciplinebeheer, maar ook:

- Oefeningen
- Kennisdeling
- Trainingsvoorbereiding

---

# Q

## Query Builder

De Joomla-technologie die gebruikt wordt voor databasecommunicatie.

Voordeel:

```text
Veilig
Onderhoudbaar
Consistent
```

---

# R

## Request

Een aanvraag die door een gebruiker wordt ingediend.

---

## Reuse

Het principe waarbij bestaande inhoud opnieuw gebruikt wordt in plaats van opnieuw aangemaakt.

---

# S

## Shared Knowledge

Gedeelde kennis binnen de community.

Kan bestaan uit:

- Oefeningen
- Afbeeldingen
- Trainingsplannen
- Ervaringen

---

## Selectiestatus

Geeft aan of een gebruiker een discipline heeft geselecteerd.

---

## Source Of Truth

De plaats waar de actuele waarheid wordt bepaald.

Voor moderatorrechten is dit:

```text
#__dc_discipline_memberships
```

---

# T

## Tag

Een trefwoord dat wordt gebruikt om inhoud te categoriseren.

Voorbeelden:

```text
Techniek
Conditie
Jeugd
Beginner
```

---

## Trainer

De belangrijkste gebruiker van DisciplineCoach.

Een trainer kan:

- Disciplines kiezen
- Oefeningen maken
- Oefeningen delen
- Trainingsplannen maken

---

## Trainingsblok

Een verzameling oefeningen binnen een training.

---

## Trainingsplan

Een complete trainingsvoorbereiding.

Een trainingsplan bestaat uit:

```text
Trainingsblokken
↓
Oefeningen
```

---

## Trainingsvoorbereiding

Het proces van het ontwerpen van een training.

Dit is de centrale toekomstige functionaliteit van DisciplineCoach.

---

# V

## Vertaling

Taalafhankelijke inhoud.

Voorbeelden:

- Discipline titel
- Oefeningstitel
- Beschrijving

---

## Visie

Het langetermijndoel van DisciplineCoach.

Vastgelegd in:

```text
VISION.md
```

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

# A

## Author

The user who created an object.

Examples:

- Discipline
- Exercise
- Training Plan

---

# B

## Base Image

An image intended for reuse by multiple trainers.

Base images are maintained by moderators.

---

## Business Logic

The rules that determine how DisciplineCoach works.

Business logic belongs in:

```text
Models
Services
Controllers
```

not in templates.

---

# D

## Dashboard

The administrative start page of DisciplineCoach.

Provides insight into:

- Disciplines
- Memberships
- Requests
- Statistics

---

## Dashboard Counter

A dynamic value calculated directly from database records.

Examples:

```text
Discipline Count
Membership Count
Request Count
```

---

## Discipline

A category, activity, sport or area of expertise.

Examples:

```text
Badminton
Judo
Gymnastics
Athletics
```

---

## Discipline Card

The visual representation of a discipline on the frontend.

A discipline card may contain:

- Image
- Title
- Selection State
- Moderator Indicator

---

## Discipline Request

A request for a discipline that does not yet exist.

Requests are reviewed by an administrator.

---

# E

## Exercise

The fundamental building block of training preparation.

An exercise may contain:

- Title
- Description
- Images
- Discipline
- Author

---

## Exercise Library

A collection of exercises.

A library may be:

- Personal
- Shared
- Searchable

---

# I

## Image

An image used to support an exercise or training preparation.

Images may:

- Be created by trainers
- Be managed by moderators
- Be reused across exercises

---

# K

## Knowledge Platform

The long-term vision of DisciplineCoach.

The platform supports:

- Collaboration
- Knowledge sharing
- Exercise reuse
- Training quality

---

## Knowledge Sharing

The sharing of exercises, experience and training methods between trainers.

Knowledge sharing is a core feature.

---

# M

## Membership

The relationship between a user and a discipline.

A membership defines:

```text
Who participates
In which discipline
```

---

## Moderator

A user with additional permissions within a discipline.

A moderator is always a member.

---

## Moderator Indicator

A visual indicator showing moderator status.

Current implementation:

```text
👑 Crown
```

---

## Moderator Status

The current moderator status.

Source:

```text
#__dc_discipline_memberships.is_moderator
```

---

## Multilingual Support

Support for multiple languages throughout the platform.

Applies to all user-facing content.

---

# P

## Pending

A request waiting for review.

---

## Platform

The complete DisciplineCoach environment.

Includes:

- Discipline Management
- Exercises
- Knowledge Sharing
- Training Preparation

---

# Q

## Query Builder

The Joomla technology used for database communication.

Benefits:

```text
Secure
Maintainable
Consistent
```

---

# R

## Request

A request submitted by a user.

---

## Reuse

The principle of using existing content instead of creating duplicates.

---

# S

## Selection State

Indicates whether a user has selected a discipline.

---

## Shared Knowledge

Knowledge shared within the community.

Examples:

- Exercises
- Images
- Training Plans
- Experience

---

## Source Of Truth

The location that defines the current reality.

For moderator rights this is:

```text
#__dc_discipline_memberships
```

---

# T

## Tag

A keyword used to categorize content.

Examples:

```text
Technique
Conditioning
Youth
Beginner
```

---

## Trainer

The primary user of DisciplineCoach.

A trainer can:

- Select disciplines
- Create exercises
- Share exercises
- Create training plans

---

## Training Block

A collection of exercises within a training session.

---

## Training Plan

A complete training preparation.

A training plan consists of:

```text
Training Blocks
↓
Exercises
```

---

## Training Preparation

The process of designing a training session.

This is the central long-term function of DisciplineCoach.

---

# T

## Translation

Language-dependent content.

Examples:

- Discipline Title
- Exercise Title
- Description

---

# V

## Vision

The long-term goal of DisciplineCoach.

Documented in:

```text
VISION.md
```

---

# Component

DisciplineCoach

# Status

0.2.0 Development

# Author

Frits van Leeuwen
