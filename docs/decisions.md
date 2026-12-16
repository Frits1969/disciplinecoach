# DisciplineCoach Design Decisions

## Version 0.2.0

This document contains the active design decisions that guide the development of DisciplineCoach.

The purpose of this document is not to describe history, but to document the choices that are currently valid for the project.

---

# Nederlands

## Doel

Dit document beschrijft de ontwerpbesluiten die richting geven aan het huidige systeem en de verdere ontwikkeling van DisciplineCoach.

Wanneer nieuwe functionaliteit wordt ontwikkeld, moet deze passen binnen de hier beschreven uitgangspunten.

---

## Actieve Ontwerpbesluiten

### Joomla First

#### Besluit

DisciplineCoach volgt Joomla-standaarden waar mogelijk.

#### Reden

Dit zorgt voor:

- Betere onderhoudbaarheid
- Betere compatibiliteit
- Eenvoudigere upgrades
- Lagere leercurve voor ontwikkelaars

#### Gevolg

Functionaliteit maakt gebruik van:

- Joomla MVC
- Joomla Query Builder (`DatabaseInterface`)
- Joomla Forms
- Joomla ACL & toegangscontrole
- Joomla Content Languages
- Joomla Router & Associations (`RouterServiceInterface`, `AssociationServiceInterface`)

---

### Multilingual First

#### Besluit

Alle gebruikersgerichte inhoud ondersteunt meerdere talen via gescheiden vertaaltabellen.

#### Reden

DisciplineCoach moet bruikbaar zijn voor internationale organisaties en meertalige verenigingen.

#### Gevolg

Vertaalbare inhoud wordt gescheiden opgeslagen van taalonafhankelijke gegevens:

- `#__dc_disciplines` ↔ `#__dc_disciplines_lang`
- `#__dc_exercises` ↔ `#__dc_exercises_lang`
- `#__dc_tags` ↔ `#__dc_tags_lang`
- `#__dc_exercise_materials` ↔ `#__dc_exercise_materials_lang`

---

### Strikte Taalscheiding bij Bewerken versus Fallback bij Weergave

#### Besluit

Bij het bewerken van oefeningen (inclusief tags en materialen) worden talen strikt gescheiden gehouden op eigen taaltabbladen, terwijl overzichten en detailweergaven een taal-fallback gebruiken.

#### Reden

Zonder strikte scheiding bij het bewerken kunnen vertalingen per ongeluk worden overschreven door fallback-teksten. Zonder fallback in overzichten zou een oefening verdwijnen zodra een gebruiker wisselt naar een taal waarin de vertaling nog ontbreekt.

#### Gevolg

- Het oefeningformulier toont alleen ingevulde waarden, tags en materialen die exact bij dat taaltabblad horen.
- Het oefeningenoverzicht en de detailweergave tonen de actieve taal met fallback naar `nl-NL` of de eerst beschikbare vertaling.

---

### Eén Taalonafhankelijke Oefening-ID over Talen Heen

#### Besluit

Een oefening heeft één uniek ID in `#__dc_exercises`, waaraan meerdere taalvertalingen in `#__dc_exercises_lang` zijn gekoppeld.

#### Reden

In plaats van aparte gekoppelde artikelen per taal te beheren in `com_associations`, hoort alle vertaling van één oefening bij dezelfde entiteit.

#### Gevolg

`Site\Helper\AssociationHelper`, `Administrator\Helper\AssociationsHelper` en `Site\Service\Router` behouden automatisch dezelfde view, `id`, `discipline_id`, `layout` en het bijbehorende taalmenu-item (`Itemid`) wanneer de gebruiker van websitetaal wisselt.

---

### Discipline-gebonden Tags en Materialen

#### Besluit

Tags en materiaalsuggesties voor oefeningen worden per discipline beheerd en opgeslagen in eigen meertalige tabellen (`#__dc_tags` / `#__dc_tags_lang` en `#__dc_exercise_materials` / `#__dc_exercise_materials_lang`).

#### Reden

Terminologie en materialen verschillen sterk per sport of discipline en vereisen meertalige ondersteuning per discipline.

#### Gevolg

- Bij het invoeren van tags en materialen worden alleen items van de actieve discipline getoond en voorgesteld.
- Nieuwe tags vereisen een expliciete bevestiging van de trainer voordat ze worden aangemaakt.
- Het loskoppelen van materialen bij één oefening verwijdert alleen de koppeling voor die oefening, zodat materiaalregistraties bij andere oefeningen intact blijven.

---

### Eigenaarschap en Alleen-lezen Toegang voor Oefeningen

#### Besluit

Concepten (`published = 0`) zijn alleen zichtbaar en bewerkbaar voor de maker; gepubliceerde oefeningen (`published = 1`) zijn zichtbaar voor leden van de discipline, maar alleen bewerkbaar door de eigenaar.

#### Reden

Trainers moeten veilig kunnen werken aan onafgeronde oefeningen en gepubliceerde oefeningen met collega's kunnen delen zonder dat deze onbedoeld door anderen worden gewijzigd.

#### Gevolg

- Niet-eigenaren kunnen gepubliceerde oefeningen inzien via de alleen-lezen detailweergave en worden bij toegang tot `layout=edit` doorgestuurd naar de alleen-lezen weergave.
- Alleen leden met een actief membership voor de discipline hebben toegang tot de oefeningen van die discipline.

---

### Moderators Zijn Memberships

#### Besluit

Een moderator is geen apart object.

#### Reden

Een moderator is een lid van een discipline met aanvullende rechten.

#### Gevolg

Moderatorstatus wordt opgeslagen in:

```text
#__dc_discipline_memberships.is_moderator
```

---

### Requests Zijn Historische Gegevens

#### Besluit

Requests beschrijven een aanvraag en bepalen niet de actuele rechten.

#### Reden

Actuele rechten mogen niet afhankelijk zijn van historische aanvraaggegevens.

#### Gevolg

De actuele moderatorstatus wordt altijd bepaald vanuit:

```text
#__dc_discipline_memberships
```

en nooit vanuit `#__dc_discipline_requests`.

---

### Hergebruik Boven Duplicatie

#### Besluit

Inhoud wordt zoveel mogelijk hergebruikt.

#### Reden

Duplicatie maakt onderhoud moeilijker en vergroot de kans op inconsistentie.

#### Gevolg

- Tags en materialen worden binnen een discipline hergebruikt.
- Een oefening moet in toekomstige versies in meerdere trainingen gebruikt kunnen worden.
- Een afbeelding moet in toekomstige versies in meerdere oefeningen gebruikt kunnen worden.

---

### Trainers Staan Centraal

#### Besluit

Nieuwe functionaliteit wordt beoordeeld vanuit het perspectief van de trainer.

#### Reden

Trainers zijn de primaire gebruikers van het platform.

#### Gevolg

Gebruiksgemak voor trainers heeft voorrang boven technische complexiteit.

---

### Kennisdeling Is Een Kernfunctie

#### Besluit

DisciplineCoach stimuleert actief kennisdeling.

#### Reden

De waarde van het platform groeit door samenwerking.

#### Gevolg

Gebruikers moeten inhoud kunnen:

- Delen
- Hergebruiken
- Verbeteren (toekomstig)

---

### Visuele Duidelijkheid

#### Besluit

Belangrijke informatie moet direct zichtbaar zijn.

#### Reden

Gebruikers moeten snel kunnen zien wat relevant is.

#### Voorbeelden

- Dashboard statistieken
- Moderator kroontje (`👑`)
- Selectiestatus van disciplines
- Label *Eigen oefening* en statusweergave (*Concept* / *Gepubliceerd*) in het oefeningenoverzicht

---

### Businesslogica Buiten Templates

#### Besluit

Templates zijn uitsluitend bedoeld voor presentatie.

#### Reden

Dit houdt de architectuur onderhoudbaar en testbaar.

#### Gevolg

Businesslogica hoort thuis in `Models`, `Helpers`, `Services` en `Controllers`, niet in `Templates`.

---

### Database Is De Waarheid

#### Besluit

De database is de enige bron van waarheid.

#### Reden

Voorkomt inconsistent gedrag.

#### Gevolg

Dashboardstatistieken en autorisatiecontroles worden rechtstreeks uit actuele databasegegevens bepaald.

---

## Functionele Richting

### DisciplineCoach Is Meer Dan Disciplinebeheer

- **Besluit:** Disciplinebeheer is het fundament van het platform, niet het einddoel.
- **Gevolg:** Versie 0.2.0 levert de eerste oefeningmodule; verdere ontwikkeling richt zich op media, oefenbibliotheken, trainingsvoorbereiding en samenwerking.

### Oefeningen Zijn De Centrale Bouwstenen

- **Besluit:** Toekomstige functionaliteit draait om oefeningen.
- **Gevolg:** Nieuwe modules voor oefenbibliotheken, trainingsblokken en trainingsplannen bouwen voort op `#__dc_exercises`.

### Trainingsvoorbereiding Wordt Opgebouwd Uit Oefeningen

- **Besluit:** Trainingen worden samengesteld uit bestaande oefeningen.
- **Gevolg:** Trainingsobjecten verwijzen bij voorkeur naar oefeningen in plaats van gegevens te kopiëren.

### Samenwerking Boven Individualisme

- **Besluit:** DisciplineCoach ondersteunt zowel persoonlijk gebruik als samenwerking.
- **Gevolg:** Gebruikers kunnen eigen concepten privé voorbereiden én gepubliceerde inhoud met andere trainers delen.

---

### Componentinformatie

- **Component:** DisciplineCoach (`com_disciplinecoach`)
- **Status:** Release 0.2.0
- **Auteur:** Frits van Leeuwen

---

# English

## Purpose

This document describes the active design decisions that guide the current system and future development of DisciplineCoach.

New functionality should align with these principles.

---

## Active Design Decisions

### Joomla First

#### Decision

DisciplineCoach follows Joomla standards whenever possible.

#### Reason

This provides:

- Better maintainability
- Better compatibility
- Easier upgrades
- Lower learning curve for developers

#### Consequence

Functionality uses:

- Joomla MVC
- Joomla Query Builder (`DatabaseInterface`)
- Joomla Forms
- Joomla ACL & access control
- Joomla Content Languages
- Joomla Router & Associations (`RouterServiceInterface`, `AssociationServiceInterface`)

---

### Multilingual First

#### Decision

All user-facing content supports multiple languages via dedicated translation tables.

#### Reason

DisciplineCoach should remain usable for international organizations and multilingual clubs.

#### Consequence

Translatable content is stored separately from language-neutral entity data:

- `#__dc_disciplines` ↔ `#__dc_disciplines_lang`
- `#__dc_exercises` ↔ `#__dc_exercises_lang`
- `#__dc_tags` ↔ `#__dc_tags_lang`
- `#__dc_exercise_materials` ↔ `#__dc_exercise_materials_lang`

---

### Strict Per-Language Separation in Editing vs. Fallback in Display

#### Decision

When editing exercises (including tags and materials), languages remain strictly separated per language tab, whereas overviews and detail views apply language fallback.

#### Reason

Without strict separation during editing, fallback text could unintentionally overwrite missing translations. Without fallback in display views, exercises would disappear whenever a user switches to a site language without a translation.

#### Consequence

- The exercise form displays only field values, tags and materials belonging to that exact language tab.
- The exercises overview and detail view show the active language with fallback to `nl-NL` or the first available translation.

---

### One Language-Neutral Exercise ID Across Languages

#### Decision

Each exercise has one unique ID in `#__dc_exercises` linked to multiple translations in `#__dc_exercises_lang`.

#### Reason

All translations of an exercise belong to one shared entity rather than requiring separate linked items in `com_associations`.

#### Consequence

`Site\Helper\AssociationHelper`, `Administrator\Helper\AssociationsHelper` and `Site\Service\Router` automatically preserve the active view, `id`, `discipline_id`, `layout` and language-matching menu `Itemid` when switching site languages.

---

### Discipline-Scoped Tags and Materials

#### Decision

Exercise tags and material suggestions are scoped per discipline and stored in dedicated multilingual tables (`#__dc_tags` / `#__dc_tags_lang` and `#__dc_exercise_materials` / `#__dc_exercise_materials_lang`).

#### Reason

Terminology and equipment differ significantly across sports and disciplines and require per-discipline multilingual support.

#### Consequence

- When entering tags and materials, only items belonging to the active discipline are shown and suggested.
- Creating a new tag requires explicit confirmation from the trainer.
- Detaching a material from one exercise only removes the mapping for that exercise so material records in other exercises remain intact.

---

### Ownership and Read-Only Access for Exercises

#### Decision

Drafts (`published = 0`) are only visible and editable by their creator; published exercises (`published = 1`) are visible to discipline members in read-only mode and editable only by the owner.

#### Reason

Trainers need a private workspace for unfinished exercises and safe sharing of published exercises without unintended edits by others.

#### Consequence

- Non-owners view published exercises in read-only mode and are redirected away from `layout=edit` to the read-only detail view.
- Only users with an active membership for the discipline can access that discipline's exercises.

---

### Moderators Are Memberships

#### Decision

A moderator is not a separate entity.

#### Reason

A moderator is simply a discipline member with additional permissions.

#### Consequence

Moderator status is stored in:

```text
#__dc_discipline_memberships.is_moderator
```

---

### Requests Are Historical Records

#### Decision

Requests describe a request, not the current state.

#### Reason

Current permissions should not depend on historical data.

#### Consequence

Moderator status is always determined from:

```text
#__dc_discipline_memberships
```

and never from `#__dc_discipline_requests`.

---

### Reuse Over Duplication

#### Decision

Content should be reusable whenever possible.

#### Reason

Duplication increases maintenance complexity and causes inconsistency.

#### Consequence

- Tags and materials are reused within a discipline.
- Exercises will be reusable across multiple training plans in future versions.
- Images will be reusable across multiple exercises in future versions.

---

### Trainers Come First

#### Decision

New functionality is evaluated from the trainer's perspective.

#### Reason

Trainers are the primary users of the platform.

#### Consequence

Trainer usability takes priority over technical complexity.

---

### Knowledge Sharing Is Core Functionality

#### Decision

DisciplineCoach actively promotes knowledge sharing.

#### Reason

Platform value grows through collaboration.

#### Consequence

Users should be able to:

- Share content
- Reuse content
- Improve content (planned)

---

### Visual Clarity

#### Decision

Important information should be visible immediately.

#### Reason

Users should quickly understand what is relevant.

#### Examples

- Dashboard statistics
- Moderator crowns (`👑`)
- Discipline selection states
- *Own exercise* label and status indicators (*Draft* / *Published*) in the exercises overview

---

### Business Logic Outside Templates

#### Decision

Templates are presentation only.

#### Reason

This keeps the architecture maintainable and testable.

#### Consequence

Business logic belongs in `Models`, `Helpers`, `Services` and `Controllers`, not in `Templates`.

---

### Database Is The Source Of Truth

#### Decision

The database is the single source of truth.

#### Reason

Prevents inconsistent behaviour.

#### Consequence

Dashboard statistics and authorization checks are derived directly from live database records.

---

## Functional Direction

### DisciplineCoach Is More Than Discipline Management

- **Decision:** Discipline management is the foundation, not the final goal.
- **Consequence:** Version 0.2.0 delivers the first exercises module; future development focuses on media, exercise libraries, training preparation and collaboration.

### Exercises Are The Core Building Blocks

- **Decision:** Future functionality revolves around exercises.
- **Consequence:** Upcoming modules for exercise libraries, training blocks and training plans build directly on `#__dc_exercises`.

### Training Preparation Is Built From Exercises

- **Decision:** Training sessions are assembled from existing exercises.
- **Consequence:** Training objects reference exercises rather than duplicating their data.

### Collaboration Over Isolation

- **Decision:** DisciplineCoach supports both individual use and collaboration.
- **Consequence:** Users can prepare private drafts while sharing published exercises with peers.

---

### Component Information

- **Component:** DisciplineCoach (`com_disciplinecoach`)
- **Status:** Release 0.2.0
- **Author:** Frits van Leeuwen
