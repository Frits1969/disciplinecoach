# DisciplineCoach Architecture

## Version 0.2.0

A multilingual Joomla platform for discipline management, training preparation, exercise libraries and knowledge sharing.

---

# Nederlands

## Doel

DisciplineCoach is een Joomla-platform waarmee trainers disciplines kunnen beheren, oefeningen kunnen ontwikkelen en complete trainingsvoorbereidingen kunnen samenstellen.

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

- MVC-architectuur
- Query Builder
- Form API
- Content Languages
- Toolbar API
- ACL
- Security Tokens

---

### Multilingual First

Meertaligheid is een kernonderdeel van het systeem.

Alle inhoud die zichtbaar is voor gebruikers moet in meerdere talen ondersteund kunnen worden.

Voorbeelden:

- Disciplines
- Oefeningen
- Trainingsplannen
- Beschrijvingen

---

### Reuse Over Duplication

Inhoud wordt zoveel mogelijk hergebruikt.

Een oefening moet in meerdere trainingen gebruikt kunnen worden.

Een afbeelding moet in meerdere oefeningen gebruikt kunnen worden.

Een trainingsonderdeel moet niet onnodig gekopieerd hoeven worden.

---

### Shared Knowledge

Het platform stimuleert kennisdeling tussen trainers.

Gebruikers kunnen:

- Inhoud delen
- Inhoud verbeteren
- Elkaars werk hergebruiken
- Samen kennis opbouwen

---

### Simplicity Before Complexity

Nieuwe functies moeten zo eenvoudig mogelijk worden ontworpen.

Functionaliteit wordt alleen toegevoegd wanneer deze daadwerkelijk waarde toevoegt.

---

# Gebruikersrollen

## Trainer

Een trainer kan:

- Disciplines kiezen
- Oefeningen maken
- Oefeningen beheren
- Trainingsvoorbereidingen maken
- Oefeningen van anderen hergebruiken

---

## Moderator

Een moderator is een trainer met aanvullende bevoegdheden.

Moderators kunnen:

- Inhoud verbeteren
- Kwaliteit bewaken
- Basisafbeeldingen beheren
- Andere trainers ondersteunen

Moderatorstatus wordt opgeslagen in:

```text
#__dc_discipline_memberships.is_moderator
```

---

## Administrator

Administrators beheren:

- Disciplines
- Memberships
- Requests
- Instellingen
- Moderators

---

# Functionele Architectuur

## Disciplinebeheer

Disciplines vormen de basis van het platform.

Een discipline:

- Heeft vertalingen
- Heeft memberships
- Kan oefeningen bevatten
- Kan moderators bevatten

---

## Memberships

Een membership koppelt:

```text
Gebruiker
↓
Discipline
```

Een gebruiker kan meerdere disciplines hebben.

Een discipline kan meerdere gebruikers bevatten.

---

## Requests

Gebruikers kunnen nieuwe disciplines aanvragen.

Het requestproces ondersteunt:

```text
Pending
Approved
Rejected
```

Requests blijven bewaard voor historie en rapportage.

---

## Oefeningen

Oefeningen vormen de kern van toekomstige trainingsvoorbereiding.

Een oefening kan bevatten:

- Titel
- Beschrijving
- Afbeeldingen
- Discipline
- Auteur
- Tags

---

## Oefenbibliotheken

Iedere trainer kan een persoonlijke verzameling oefeningen opbouwen.

Oefeningen kunnen:

- Hergebruikt worden
- Gedeeld worden
- Verbeterd worden

---

## Trainingsvoorbereiding

Trainers kunnen oefeningen combineren tot:

- Trainingsblokken
- Trainingssessies
- Volledige trainingen

---

# Presentatiearchitectuur

## Frontend

Bestemd voor trainers.

Functionaliteit:

- Disciplines kiezen
- Oefeningen beheren
- Trainingsvoorbereiding maken
- Kennis delen

---

## Administrator

Bestemd voor beheer.

Functionaliteit:

- Disciplinebeheer
- Membershipbeheer
- Moderatorenbeheer
- Dashboard
- Configuratie

---

# Dashboard

Het dashboard biedt inzicht in het systeem.

Voorbeelden:

- Aantal disciplines
- Aantal memberships
- Aantal openstaande requests
- Toekomstige statistieken

---

# Technische Architectuur

## Model

Verantwoordelijk voor:

- Data ophalen
- Validatie
- Businesslogica

---

## View

Verantwoordelijk voor:

- Presentatie
- Voorbereiding van data

---

## Controller

Verantwoordelijk voor:

- Opslaan
- Verwerken van workflows
- Redirects

---

## Templates

Verantwoordelijk voor:

- HTML
- CSS
- Gebruikersinterface

Businesslogica hoort niet thuis in templates.

---

# Toekomstige Richting

DisciplineCoach ontwikkelt zich richting:

```text
Disciplinebeheer
↓
Oefeningen
↓
Kennisdeling
↓
Trainingsvoorbereiding
↓
Trainingsplatform
```

---

# English

## Purpose

DisciplineCoach is a Joomla platform that allows trainers to manage disciplines, build exercises and create complete training preparations.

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

- MVC Architecture
- Query Builder
- Form API
- Content Languages
- Toolbar API
- ACL
- Security Tokens

---

### Multilingual First

Multilingual support is a core requirement.

All user-facing content should be capable of supporting multiple languages.

Examples:

- Disciplines
- Exercises
- Training plans
- Descriptions

---

### Reuse Over Duplication

Content should be reusable.

Exercises should be usable in multiple training plans.

Images should be usable in multiple exercises.

Training content should not require duplication.

---

### Shared Knowledge

The platform encourages collaboration.

Users should be able to:

- Share content
- Improve content
- Reuse content
- Build collective knowledge

---

### Simplicity Before Complexity

New functionality should remain as simple as possible.

Complexity should only be introduced when it provides clear value.

---

# User Roles

## Trainer

A trainer can:

- Select disciplines
- Create exercises
- Manage exercises
- Build training plans
- Reuse exercises from others

---

## Moderator

A moderator is a trainer with additional permissions.

Moderators can:

- Improve content
- Maintain quality
- Manage base images
- Support trainers

Moderator status is stored in:

```text
#__dc_discipline_memberships.is_moderator
```

---

## Administrator

Administrators manage:

- Disciplines
- Memberships
- Requests
- Settings
- Moderators

---

# Functional Architecture

## Discipline Management

Disciplines form the foundation of the platform.

A discipline:

- Has translations
- Has memberships
- Can contain exercises
- Can contain moderators

---

## Memberships

A membership connects:

```text
User
↓
Discipline
```

A user can belong to multiple disciplines.

A discipline can contain multiple users.

---

## Requests

Users can request new disciplines.

The workflow supports:

```text
Pending
Approved
Rejected
```

Requests remain available for audit and reporting purposes.

---

## Exercises

Exercises form the foundation of future training preparation.

An exercise may contain:

- Title
- Description
- Images
- Discipline
- Author
- Tags

---

## Exercise Libraries

Every trainer can build a personal exercise library.

Exercises can be:

- Reused
- Shared
- Improved

---

## Training Preparation

Trainers can combine exercises into:

- Training blocks
- Training sessions
- Complete training plans

---

# Presentation Architecture

## Frontend

Intended for trainers.

Functionality:

- Select disciplines
- Manage exercises
- Create training plans
- Share knowledge

---

## Administrator

Intended for administrators.

Functionality:

- Discipline management
- Membership management
- Moderator management
- Dashboard
- Configuration

---

# Dashboard

The dashboard provides system insight.

Examples:

- Discipline count
- Membership count
- Pending request count
- Future statistics

---

# Technical Architecture

## Model

Responsible for:

- Data retrieval
- Validation
- Business logic

---

## View

Responsible for:

- Presentation
- Data preparation

---

## Controller

Responsible for:

- Saving actions
- Workflow processing
- Redirect handling

---

## Templates

Responsible for:

- HTML
- CSS
- User interface

Business logic should never be placed in templates.

---

# Future Direction

DisciplineCoach is evolving towards:

```text
Discipline Management
↓
Exercises
↓
Knowledge Sharing
↓
Training Preparation
↓
Training Platform
```

---

# Component

DisciplineCoach

# Status

0.2.0 Development

# Author

Frits van Leeuwen
