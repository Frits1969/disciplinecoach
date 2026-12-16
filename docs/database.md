# DisciplineCoach Database Documentation

## Version 0.2.0

A multilingual Joomla database architecture for discipline management, memberships, exercises, tags, materials, training preparation and knowledge sharing.

---

# Nederlands

## Doel

De database van DisciplineCoach ondersteunt in versie 0.2.0:

- Disciplinebeheer (meertalig)
- Membershipbeheer
- Moderatorbeheer
- Discipline Requests
- Oefeningen (meertalig)
- Discipline-gebonden tags (meertalig)
- Oefenmaterialen (meertalig)

Daarnaast is de database voorbereid op toekomstige uitbreidingen zoals:

- Oefenafbeeldingen en basisafbeeldingen
- Trainingsvoorbereidingen en trainingsplannen

De database is ontworpen om schaalbaar te blijven terwijl hergebruik van gegevens wordt gestimuleerd. Alle tabellen gebruiken `InnoDB` met `utf8mb4` / `utf8mb4_unicode_ci`.

---

## Ontwerpprincipes

### Meertaligheid

Alle gebruikersgerichte inhoud ondersteunt meerdere talen.

Daarom wordt taalonafhankelijke informatie gescheiden opgeslagen van vertaalbare velden in gekoppelde `*_lang` tabellen.

### Hergebruik

Gegevens worden zoveel mogelijk genormaliseerd opgeslagen:

- Een discipline heeft één kernrecord en meerdere vertalingen.
- Een trainer kan lid zijn van meerdere disciplines.
- Een oefening heeft één taalonafhankelijk kernrecord en meerdere taalvertalingen.
- Tags zijn gekoppeld aan een discipline en worden via een koppeltabel aan meerdere oefeningen gekoppeld.

### Koppelingen en Referentiële Integriteit

Relaties worden vastgelegd met koppelings- en vreemde-sleutelrelaties (`ON DELETE CASCADE`) waar gepast, zodat gerelateerde vertalingen en koppelingen consistent blijven.

---

## Geïmplementeerde Tabellen (v0.2.0)

### 1. Disciplines (`#__dc_disciplines`)

Bevat disciplinegegevens die niet afhankelijk zijn van taal.

Kolommen:

- `id` (`INT UNSIGNED`, PK, AI)
- `image` (`VARCHAR(255)`, NULL)
- `tags_parent_id` (`INT UNSIGNED`, NOT NULL, default `0`)
- `published` (`TINYINT(1)`, NOT NULL, default `1`)
- `created` (`DATETIME`, NOT NULL)
- `created_by` (`INT UNSIGNED`, NOT NULL)
- `modified` (`DATETIME`, NULL)
- `modified_by` (`INT UNSIGNED`, NULL)

---

### 2. Discipline Vertalingen (`#__dc_disciplines_lang`)

Bevat taalafhankelijke disciplinegegevens.

Kolommen:

- `id` (`INT UNSIGNED`, PK, AI)
- `discipline_id` (`INT UNSIGNED`, NOT NULL, FK → `#__dc_disciplines.id` `ON DELETE CASCADE`)
- `language` (`VARCHAR(7)`, NOT NULL)
- `title` (`VARCHAR(100)`, NOT NULL)
- `alias` (`VARCHAR(100)`, NOT NULL)

Unieke sleutels op `(discipline_id, language)` en `(alias, language)`.

---

### 3. Memberships (`#__dc_discipline_memberships`)

Koppelt gebruikers aan disciplines en legt de moderatorstatus vast.

Kolommen:

- `id` (`INT UNSIGNED`, PK, AI)
- `user_id` (`INT`, NOT NULL, FK → `#__users.id` `ON DELETE CASCADE`)
- `discipline_id` (`INT UNSIGNED`, NOT NULL, FK → `#__dc_disciplines.id` `ON DELETE CASCADE`)
- `is_moderator` (`TINYINT(1)`, NOT NULL, default `0`)
- `created` (`DATETIME`, NOT NULL)

Unieke sleutel op `(user_id, discipline_id)`.

---

### 4. Discipline Requests (`#__dc_discipline_requests`)

Bevat aanvragen voor nieuwe disciplines en bewaart de volledige historie.

Kolommen:

- `id` (`INT UNSIGNED`, PK, AI)
- `user_id` (`INT UNSIGNED`, NOT NULL)
- `discipline_name` (`VARCHAR(255)`, NOT NULL)
- `discipline_id` (`INT UNSIGNED`, NULL)
- `request_text` (`TEXT`, NULL)
- `wants_moderator` (`TINYINT(1)`, NOT NULL, default `0`)
- `status` (`VARCHAR(20)`, NOT NULL, default `'pending'`)
- `requested` (`DATETIME`, NOT NULL)
- `processed` (`DATETIME`, NULL)
- `processed_by` (`INT UNSIGNED`, NULL)
- `remarks` (`TEXT`, NULL)

Ondersteunde statuswaarden: `pending`, `approved`, `rejected`.

---

### 5. Oefeningen (`#__dc_exercises`)

Bevat de taalonafhankelijke kerngegevens van een oefening.

Kolommen:

- `id` (`INT UNSIGNED`, PK, AI)
- `discipline_id` (`INT UNSIGNED`, NOT NULL)
- `created_by` (`INT UNSIGNED`, NOT NULL)
- `image` (`VARCHAR(255)`, NOT NULL, default `''`)
- `duration` (`SMALLINT UNSIGNED`, NULL)
- `published` (`TINYINT`, NOT NULL, default `0` — `0` = Concept, `1` = Gepubliceerd, `-2` = Verwijderd)
- `created` (`DATETIME`, NOT NULL)
- `modified` (`DATETIME`, NULL)
- `modified_by` (`INT UNSIGNED`, NOT NULL, default `0`)
- `checked_out` (`INT UNSIGNED`, NOT NULL, default `0`)
- `checked_out_time` (`DATETIME`, NULL)

---

### 6. Oefening Vertalingen (`#__dc_exercises_lang`)

Bevat alle taalafhankelijke inhoud van een oefening.

Kolommen:

- `id` (`INT UNSIGNED`, PK, AI)
- `exercise_id` (`INT UNSIGNED`, NOT NULL)
- `language` (`VARCHAR(10)`, NOT NULL)
- `title` (`VARCHAR(255)`, NOT NULL)
- `alias` (`VARCHAR(255)`, NOT NULL, default `''`)
- `summary` (`TEXT`, NULL)
- `goal` (`TEXT`, NULL)
- `materials` (`TEXT`, NULL)
- `execution` (`MEDIUMTEXT`, NULL)
- `attention_points` (`TEXT`, NULL)

Unieke sleutel op `(exercise_id, language)`.

---

### 7. Tags (`#__dc_tags`) & Tag Vertalingen (`#__dc_tags_lang`)

Bevat discipline-gebonden tags en hun per-taal vertalingen.

`#__dc_tags`:

- `id` (`INT UNSIGNED`, PK, AI)
- `discipline_id` (`INT UNSIGNED`, NOT NULL, FK → `#__dc_disciplines.id` `ON DELETE CASCADE`)
- `alias` (`VARCHAR(255)`, NOT NULL)
- `default_language` (`VARCHAR(10)`, NOT NULL, default `'nl-NL'`)
- `published` (`TINYINT(1)`, NOT NULL, default `1`)
- `created` (`DATETIME`, NOT NULL)
- `created_by` (`INT UNSIGNED`, NOT NULL, default `0`)

`#__dc_tags_lang`:

- `id` (`INT UNSIGNED`, PK, AI)
- `tag_id` (`INT UNSIGNED`, NOT NULL, FK → `#__dc_tags.id` `ON DELETE CASCADE`)
- `language` (`VARCHAR(10)`, NOT NULL)
- `title` (`VARCHAR(255)`, NOT NULL)

Unieke sleutel op `(tag_id, language)`.

---

### 8. Oefening-Tag Koppeltabel (`#__dc_exercise_tag_map`)

Veel-op-veel koppeling tussen oefeningen en discipline-tags.

Kolommen:

- `exercise_id` (`INT UNSIGNED`, PK, FK → `#__dc_exercises.id` `ON DELETE CASCADE`)
- `tag_id` (`INT UNSIGNED`, PK, FK → `#__dc_tags.id` `ON DELETE CASCADE`)

---

### 9. Oefenmaterialen (`#__dc_exercise_materials`) & Materiaal Vertalingen (`#__dc_exercise_materials_lang`)

Slaat benodigde materialen per oefening gestructureerd en meertalig op.

`#__dc_exercise_materials`:

- `id` (`INT UNSIGNED`, PK, AI)
- `exercise_id` (`INT UNSIGNED`, NOT NULL, FK → `#__dc_exercises.id` `ON DELETE CASCADE`)
- `default_language` (`VARCHAR(10)`, NOT NULL, default `'nl-NL'`)
- `ordering` (`INT UNSIGNED`, NOT NULL, default `0`)

`#__dc_exercise_materials_lang`:

- `id` (`INT UNSIGNED`, PK, AI)
- `material_id` (`INT UNSIGNED`, NOT NULL, FK → `#__dc_exercise_materials.id` `ON DELETE CASCADE`)
- `language` (`VARCHAR(10)`, NOT NULL)
- `title` (`VARCHAR(255)`, NOT NULL)

Unieke sleutel op `(material_id, language)`.

---

### 10. Joomla Content Type Registratie (`#__content_types`)

Tijdens installatie (`install.sql`) en upgrade (`script.php`) wordt het contenttype `com_disciplinecoach.exercise` geregistreerd in `#__content_types` ten behoeve van Joomla's tag-integratie met `#__dc_exercises` en `#__ucm_content`.

---

## Relaties

### Gebruiker naar Discipline & Moderator

```text
#__users
↓
#__dc_discipline_memberships (is_moderator = 0 of 1)
↓
#__dc_disciplines ←→ #__dc_disciplines_lang
```

### Discipline naar Oefeningen, Tags & Materialen

```text
#__dc_disciplines
├── #__dc_tags ←→ #__dc_tags_lang
│                     ↓
└── #__dc_exercises ←→ #__dc_exercise_tag_map
        ├── #__dc_exercises_lang
        └── #__dc_exercise_materials ←→ #__dc_exercise_materials_lang
```

### Requests Workflow

```text
Aanvraag (#__dc_discipline_requests: pending)
↓
Beoordeling door Administrator
↓
Approved of Rejected
↓
Bij Approved: Discipline + Membership (+ optioneel Moderator)
```

Requests blijven bewaard zodat altijd zichtbaar blijft wie een aanvraag deed, wanneer dit gebeurde en wie deze verwerkte.

---

## Dashboard- & Auditgegevens

Dashboardstatistieken worden rechtstreeks uit de database berekend:

- Discipline Count (`#__dc_disciplines`)
- Membership Count (`#__dc_discipline_memberships`)
- Pending Request Count (`#__dc_discipline_requests` met `status = 'pending'`)

Auditvelden zoals `created`, `created_by`, `modified`, `modified_by`, `requested`, `processed` en `processed_by` houden wijzigingen en acties herleidbaar.

---

## Toekomstige Structuur (Gepland)

### Oefenafbeeldingen

Voor visuele ondersteuning en herbruikbare basisafbeeldingen over meerdere oefeningen heen zijn toekomstige tabellen voorzien zoals:

```text
#__dc_images
#__dc_exercise_images
```

### Trainingsvoorbereiding

Voor het opbouwen van trainingen uit bestaande oefeningen zijn toekomstige tabellen voorzien zoals:

```text
#__dc_training_plans
#__dc_training_blocks
#__dc_training_plan_items
```

---

### Componentinformatie

- **Component:** DisciplineCoach (`com_disciplinecoach`)
- **Status:** Release 0.2.0
- **Auteur:** Frits van Leeuwen

---

# English

## Purpose

In version 0.2.0, the DisciplineCoach database supports:

- Discipline Management (multilingual)
- Membership Management
- Moderator Management
- Discipline Requests
- Exercises (multilingual)
- Discipline-scoped Tags (multilingual)
- Exercise Materials (multilingual)

In addition, the architecture anticipates future extensions such as:

- Exercise images and shared base images
- Training preparation and training plans

The database is designed to remain scalable while encouraging content reuse. All tables use `InnoDB` with `utf8mb4` / `utf8mb4_unicode_ci`.

---

## Design Principles

### Multilingual Support

All user-facing content supports multiple languages.

Language-dependent fields are stored separately from language-neutral entity fields in linked `*_lang` tables.

### Reuse

Data is normalized to avoid unnecessary duplication:

- One discipline has one core record and multiple translations.
- One trainer can belong to multiple disciplines.
- One exercise has one language-neutral core record and multiple language translations.
- Tags are scoped to a discipline and linked to multiple exercises via a mapping table.

### Relationships & Referential Integrity

Relationships are stored through linking tables and foreign keys (`ON DELETE CASCADE` where appropriate) to keep translations and associations consistent.

---

## Implemented Tables (v0.2.0)

### 1. Disciplines (`#__dc_disciplines`)

Stores language-neutral discipline data.

Columns:

- `id` (`INT UNSIGNED`, PK, AI)
- `image` (`VARCHAR(255)`, NULL)
- `tags_parent_id` (`INT UNSIGNED`, NOT NULL, default `0`)
- `published` (`TINYINT(1)`, NOT NULL, default `1`)
- `created` (`DATETIME`, NOT NULL)
- `created_by` (`INT UNSIGNED`, NOT NULL)
- `modified` (`DATETIME`, NULL)
- `modified_by` (`INT UNSIGNED`, NULL)

---

### 2. Discipline Translations (`#__dc_disciplines_lang`)

Stores language-dependent discipline data.

Columns:

- `id` (`INT UNSIGNED`, PK, AI)
- `discipline_id` (`INT UNSIGNED`, NOT NULL, FK → `#__dc_disciplines.id` `ON DELETE CASCADE`)
- `language` (`VARCHAR(7)`, NOT NULL)
- `title` (`VARCHAR(100)`, NOT NULL)
- `alias` (`VARCHAR(100)`, NOT NULL)

Unique keys on `(discipline_id, language)` and `(alias, language)`.

---

### 3. Memberships (`#__dc_discipline_memberships`)

Connects users to disciplines and stores moderator status.

Columns:

- `id` (`INT UNSIGNED`, PK, AI)
- `user_id` (`INT`, NOT NULL, FK → `#__users.id` `ON DELETE CASCADE`)
- `discipline_id` (`INT UNSIGNED`, NOT NULL, FK → `#__dc_disciplines.id` `ON DELETE CASCADE`)
- `is_moderator` (`TINYINT(1)`, NOT NULL, default `0`)
- `created` (`DATETIME`, NOT NULL)

Unique key on `(user_id, discipline_id)`.

---

### 4. Discipline Requests (`#__dc_discipline_requests`)

Stores requests for new disciplines and retains full history.

Columns:

- `id` (`INT UNSIGNED`, PK, AI)
- `user_id` (`INT UNSIGNED`, NOT NULL)
- `discipline_name` (`VARCHAR(255)`, NOT NULL)
- `discipline_id` (`INT UNSIGNED`, NULL)
- `request_text` (`TEXT`, NULL)
- `wants_moderator` (`TINYINT(1)`, NOT NULL, default `0`)
- `status` (`VARCHAR(20)`, NOT NULL, default `'pending'`)
- `requested` (`DATETIME`, NOT NULL)
- `processed` (`DATETIME`, NULL)
- `processed_by` (`INT UNSIGNED`, NULL)
- `remarks` (`TEXT`, NULL)

Supported status values: `pending`, `approved`, `rejected`.

---

### 5. Exercises (`#__dc_exercises`)

Stores language-neutral core exercise data.

Columns:

- `id` (`INT UNSIGNED`, PK, AI)
- `discipline_id` (`INT UNSIGNED`, NOT NULL)
- `created_by` (`INT UNSIGNED`, NOT NULL)
- `image` (`VARCHAR(255)`, NOT NULL, default `''`)
- `duration` (`SMALLINT UNSIGNED`, NULL)
- `published` (`TINYINT`, NOT NULL, default `0` — `0` = Draft, `1` = Published, `-2` = Trashed)
- `created` (`DATETIME`, NOT NULL)
- `modified` (`DATETIME`, NULL)
- `modified_by` (`INT UNSIGNED`, NOT NULL, default `0`)
- `checked_out` (`INT UNSIGNED`, NOT NULL, default `0`)
- `checked_out_time` (`DATETIME`, NULL)

---

### 6. Exercise Translations (`#__dc_exercises_lang`)

Stores all language-dependent exercise content.

Columns:

- `id` (`INT UNSIGNED`, PK, AI)
- `exercise_id` (`INT UNSIGNED`, NOT NULL)
- `language` (`VARCHAR(10)`, NOT NULL)
- `title` (`VARCHAR(255)`, NOT NULL)
- `alias` (`VARCHAR(255)`, NOT NULL, default `''`)
- `summary` (`TEXT`, NULL)
- `goal` (`TEXT`, NULL)
- `materials` (`TEXT`, NULL)
- `execution` (`MEDIUMTEXT`, NULL)
- `attention_points` (`TEXT`, NULL)

Unique key on `(exercise_id, language)`.

---

### 7. Tags (`#__dc_tags`) & Tag Translations (`#__dc_tags_lang`)

Stores discipline-scoped tags and their per-language translations.

`#__dc_tags`:

- `id` (`INT UNSIGNED`, PK, AI)
- `discipline_id` (`INT UNSIGNED`, NOT NULL, FK → `#__dc_disciplines.id` `ON DELETE CASCADE`)
- `alias` (`VARCHAR(255)`, NOT NULL)
- `default_language` (`VARCHAR(10)`, NOT NULL, default `'nl-NL'`)
- `published` (`TINYINT(1)`, NOT NULL, default `1`)
- `created` (`DATETIME`, NOT NULL)
- `created_by` (`INT UNSIGNED`, NOT NULL, default `0`)

`#__dc_tags_lang`:

- `id` (`INT UNSIGNED`, PK, AI)
- `tag_id` (`INT UNSIGNED`, NOT NULL, FK → `#__dc_tags.id` `ON DELETE CASCADE`)
- `language` (`VARCHAR(10)`, NOT NULL)
- `title` (`VARCHAR(255)`, NOT NULL)

Unique key on `(tag_id, language)`.

---

### 8. Exercise-Tag Mapping (`#__dc_exercise_tag_map`)

Many-to-many link between exercises and discipline tags.

Columns:

- `exercise_id` (`INT UNSIGNED`, PK, FK → `#__dc_exercises.id` `ON DELETE CASCADE`)
- `tag_id` (`INT UNSIGNED`, PK, FK → `#__dc_tags.id` `ON DELETE CASCADE`)

---

### 9. Exercise Materials (`#__dc_exercise_materials`) & Material Translations (`#__dc_exercise_materials_lang`)

Stores required materials per exercise in a structured, multilingual format.

`#__dc_exercise_materials`:

- `id` (`INT UNSIGNED`, PK, AI)
- `exercise_id` (`INT UNSIGNED`, NOT NULL, FK → `#__dc_exercises.id` `ON DELETE CASCADE`)
- `default_language` (`VARCHAR(10)`, NOT NULL, default `'nl-NL'`)
- `ordering` (`INT UNSIGNED`, NOT NULL, default `0`)

`#__dc_exercise_materials_lang`:

- `id` (`INT UNSIGNED`, PK, AI)
- `material_id` (`INT UNSIGNED`, NOT NULL, FK → `#__dc_exercise_materials.id` `ON DELETE CASCADE`)
- `language` (`VARCHAR(10)`, NOT NULL)
- `title` (`VARCHAR(255)`, NOT NULL)

Unique key on `(material_id, language)`.

---

### 10. Joomla Content Type Registration (`#__content_types`)

During installation (`install.sql`) and upgrades (`script.php`), the content type `com_disciplinecoach.exercise` is registered in `#__content_types` to support Joomla tag integration for `#__dc_exercises` and `#__ucm_content`.

---

## Relationships

### User to Discipline & Moderator

```text
#__users
↓
#__dc_discipline_memberships (is_moderator = 0 or 1)
↓
#__dc_disciplines ←→ #__dc_disciplines_lang
```

### Discipline to Exercises, Tags & Materials

```text
#__dc_disciplines
├── #__dc_tags ←→ #__dc_tags_lang
│                     ↓
└── #__dc_exercises ←→ #__dc_exercise_tag_map
        ├── #__dc_exercises_lang
        └── #__dc_exercise_materials ←→ #__dc_exercise_materials_lang
```

### Requests Workflow

```text
Request (#__dc_discipline_requests: pending)
↓
Review by Administrator
↓
Approved or Rejected
↓
When Approved: Discipline + Membership (+ optional Moderator)
```

Requests remain stored to preserve audit history: who submitted the request, when it occurred, and who processed it.

---

## Dashboard & Audit Data

Dashboard statistics are calculated directly from database records:

- Discipline Count (`#__dc_disciplines`)
- Membership Count (`#__dc_discipline_memberships`)
- Pending Request Count (`#__dc_discipline_requests` where `status = 'pending'`)

Audit fields such as `created`, `created_by`, `modified`, `modified_by`, `requested`, `processed` and `processed_by` ensure changes and actions remain traceable.

---

## Future Structure (Planned)

### Exercise Images

For visual support and reusable base images across multiple exercises, future tables are envisioned such as:

```text
#__dc_images
#__dc_exercise_images
```

### Training Preparation

For assembling training sessions from existing exercises, future tables are envisioned such as:

```text
#__dc_training_plans
#__dc_training_blocks
#__dc_training_plan_items
```

---

### Component Information

- **Component:** DisciplineCoach (`com_disciplinecoach`)
- **Status:** Release 0.2.0
- **Author:** Frits van Leeuwen
