# DisciplineCoach Decisions Log

## Version 0.1.7

---

# Purpose

This document records important architectural, functional and technical decisions made during the development of DisciplineCoach.

The purpose is to:

- Preserve project knowledge
- Document architectural choices
- Explain implementation decisions
- Avoid repeating discussions
- Support future development
- Record reasoning behind major features

---

# Decision Log

---

# Version 0.1.0

## Create Dedicated Joomla Component

### Decision

Create a dedicated Joomla component named DisciplineCoach.

### Reason

Existing extensions did not provide the required multilingual discipline structure and membership flexibility.

### Result

DisciplineCoach was started as an independent Joomla component.

---

# Version 0.1.1

## Shared And Language-Specific Data Separation

### Decision

Separate discipline data into:

```text
Shared Data
Translations
```

### Reason

Improves scalability and multilingual support.

### Result

Tables introduced:

```text
#__dc_disciplines
#__dc_disciplines_lang
```

---

# Version 0.1.2

## Joomla Language Codes

### Decision

Use Joomla content language codes.

### Reason

Provides compatibility with Joomla's multilingual system.

### Result

Translations use:

```text
nl-NL
en-GB
de-DE
fr-FR
```

as identifiers.

---

# Version 0.1.3

## Shared Discipline Images

### Decision

Store discipline images in the shared discipline table.

### Reason

Images are language-independent.

### Result

One image can serve all translations.

---

# Version 0.1.4

## Visual Discipline Cards

### Decision

Use image-based discipline cards on the frontend.

### Reason

Provides a more intuitive and attractive user experience.

### Result

Disciplines became visual rather than list-based.

---

## Card-Based Selection

### Decision

Allow selecting disciplines directly from cards.

### Reason

Improves usability and reduces clicks.

### Result

Discipline selection moved to card interaction.

---

# Version 0.1.5

## Membership Architecture

### Decision

Create a separate membership table.

### Reason

Users can belong to multiple disciplines.

Disciplines can contain multiple users.

### Result

Table introduced:

```text
#__dc_discipline_memberships
```

---

## Moderator Storage

### Decision

Store moderator status within memberships.

### Reason

Moderators are members with additional permissions.

### Result

Field used:

```text
is_moderator
```

### Alternative Rejected

Separate moderator table.

Reason:

Unnecessary complexity.

---

# Version 0.1.6

## Discipline Requests

### Decision

Users may request new disciplines instead of creating them directly.

### Reason

Disciplines should remain under administrator control.

### Result

Table introduced:

```text
#__dc_discipline_requests
```

---

## Request Status Workflow

### Decision

Use three status values:

```text
pending
approved
rejected
```

### Reason

Keeps workflow simple and understandable.

### Result

Requests can be:

- Approved
- Rejected
- Returned to pending

---

## Permanent Request History

### Decision

Requests remain stored permanently.

### Reason

Processing history is valuable.

### Result

Requests are never automatically removed.

---

## Request Detail Screen

### Decision

Create a dedicated detail screen.

### Reason

Administrators need complete information before making a decision.

### Result

Request details show:

```text
Request Information
Trainer
Status
Moderator Request
Processing Information
```

---

## Approval Workflow

### Decision

Approval opens discipline creation.

### Reason

Administrators may need to adjust information before saving.

### Result

Workflow:

```text
Request
↓
Approve
↓
Discipline Creation
↓
Save Discipline
```

---

## Automatic Membership Creation

### Decision

Create memberships automatically after approval.

### Reason

The requesting user should immediately become a member.

### Result

Memberships are automatically created.

---

## Automatic Moderator Assignment

### Decision

Assign moderator rights automatically when requested.

### Reason

Eliminates duplicate administration.

### Result

Moderator status is created automatically.

---

## Request-To-Discipline Linking

### Decision

Store the resulting discipline in the request record.

### Reason

Provides complete traceability.

### Result

Field used:

```text
discipline_id
```

---

## Request Audit Trail

### Decision

Store who processed the request and when.

### Reason

Improves accountability.

### Result

Fields used:

```text
processed
processed_by
```

---

# Version 0.1.7

## Dashboard Statistics

### Decision

Display live database statistics on dashboard cards.

### Reason

Administrators should immediately see the current status of the system.

### Result

Dashboard now displays:

```text
Discipline Count
Membership Count
Pending Request Count
```

---

## Database-Driven Dashboard Counters

### Decision

Calculate dashboard counts directly from the database.

### Reason

Manual maintenance is unreliable.

### Result

Dashboard values always reflect real data.

---

## Pending Requests Only

### Decision

Dashboard request counter shows only pending requests.

### Reason

Administrators mainly need visibility of outstanding work.

### Result

Approved and rejected requests are excluded.

---

## Moderator Visibility

### Decision

Show moderator status directly on discipline cards.

### Reason

Users should immediately recognize where they have moderator responsibilities.

### Result

Moderator information is visible without opening additional screens.

---

## Crown Indicator

### Decision

Represent moderator status with a crown icon.

### Reason

Instant recognition without language dependence.

### Result

Moderator disciplines display:

```text
👑
```

on the discipline card.

---

## Crown Position

### Decision

Place the crown icon in the upper-left corner of the discipline image.

### Reason

The location is visually clear without hiding important image content.

### Result

Moderator status remains visible regardless of the discipline title.

---

## Moderator Source Of Truth

### Decision

Retrieve moderator status exclusively from memberships.

### Reason

Requests represent historical data, not current permissions.

### Result

Source table:

```text
#__dc_discipline_memberships
```

Source field:

```text
is_moderator
```

---

## Dashboard Card Statistics

### Decision

Display statistics directly on dashboard cards.

### Reason

Reduces navigation and improves overview.

### Result

Statistics are visible immediately after opening the administrator dashboard.

---

# General Architecture Decisions

## Joomla MVC

### Decision

Follow Joomla MVC architecture.

### Reason

Maintainability and compatibility.

### Result

Standard Joomla organization throughout the component.

---

## Query Builder

### Decision

Use Joomla Query Builder for all database interaction.

### Reason

Improved security and maintainability.

### Result

Named parameters are used where possible.

---

## Multilingual First

### Decision

All disciplines support translation.

### Reason

Multilingual support is a core requirement.

### Result

Translation support is built into the architecture.

---

## Template Simplicity

### Decision

Keep business logic outside templates.

### Reason

Improves maintainability.

### Result

Views prepare data, templates display data.

---

# Rejected Concepts

## Separate Moderator Table

Rejected because:

```text
Membership + Moderator Flag
```

is simpler and avoids data duplication.

---

## User-Created Disciplines

Rejected because:

```text
Request Review Workflow
```

provides better administrative control.

---

## Moderator Information In Requests

Rejected because:

```text
Requests are historical records.
Memberships define current permissions.
```

Moderator status must come from:

```text
#__dc_discipline_memberships
```

---

# Current Stable Release

```text
Version 0.1.6
```

Status:

```text
Stable
```

---

# Current Development Release

```text
Version 0.1.7
```

Status:

```text
Development
```

---

# Next Planned Release

```text
Version 0.1.8
```

Focus:

- Moderator administration
- Reporting
- Additional statistics
- Enhanced filtering

---

# Component

DisciplineCoach

# Author

Frits van Leeuwen

# Last Updated

2026-12-02
