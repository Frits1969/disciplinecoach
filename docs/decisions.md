# DisciplineCoach Decisions Log

## Version 0.1.6

---

# Purpose

This document records important architectural, functional and technical decisions made during the development of DisciplineCoach.

The purpose is to:

- Preserve project knowledge
- Document architectural choices
- Explain implementation decisions
- Prevent repeating previous discussions
- Support future development

---

# Decision Log

---

## Version 0.1.0

### Component Foundation

#### Decision

Create a dedicated Joomla 6 component for discipline management.

#### Reason

Existing solutions did not provide the required flexibility and multilingual discipline structure.

#### Result

DisciplineCoach was started as a standalone Joomla 6 component.

---

## Version 0.1.1

### Separate Shared Data From Translations

#### Decision

Store language-independent data separately from language-specific data.

#### Reason

Supports unlimited content languages while avoiding data duplication.

#### Result

Tables created:

```text
#__dc_disciplines
#__dc_disciplines_lang
```

---

## Version 0.1.2

### Language Based Translation Storage

#### Decision

Use Joomla content language codes inside translations.

#### Reason

Native Joomla support for multilingual environments.

#### Result

Translations indexed by:

```text
language
```

Examples:

```text
nl-NL
en-GB
de-DE
```

---

## Version 0.1.3

### Discipline Images

#### Decision

Store discipline images in the shared discipline table.

#### Reason

Images are language-independent.

#### Result

Images are maintained once and reused by all translations.

---

## Version 0.1.4

### Frontend Discipline Selection

#### Decision

Allow users to select disciplines through a frontend interface.

#### Reason

Reduce administrator workload and improve user self-service.

#### Result

Discipline selection became available on the frontend.

---

## Version 0.1.5

### Membership Architecture

#### Decision

Introduce a membership table.

#### Reason

A user can belong to multiple disciplines.

A discipline can contain multiple users.

#### Result

Table introduced:

```text
#__dc_discipline_memberships
```

---

### Moderator Architecture

#### Decision

Store moderator status inside memberships.

#### Reason

A moderator is fundamentally a member with additional privileges.

#### Result

Field added:

```text
is_moderator
```

#### Alternative Rejected

Separate moderator table.

Reason:

Unnecessary complexity.

---

## Version 0.1.6

### Discipline Request Workflow

#### Decision

Users cannot create disciplines directly.

Users submit requests instead.

#### Reason

Disciplines must remain under administrator control.

#### Result

Table added:

```text
#__dc_discipline_requests
```

---

### Request Status Values

#### Decision

Three statuses are supported:

```text
pending
approved
rejected
```

#### Reason

Simple workflow with clear administrative control.

#### Result

Requests can be:

- Approved
- Rejected
- Returned to pending

---

### Requests Remain Stored Permanently

#### Decision

Requests are never automatically deleted.

#### Reason

Requests contain valuable audit information.

#### Result

Full request history remains available.

---

### Request Detail Screen

#### Decision

Every request receives its own detail screen.

#### Reason

Administrators need access to all request information before making a decision.

#### Result

Request details show:

```text
Discipline
Trainer
Moderator Request
Status
Request Text
Processing Information
```

---

### Request Approval Workflow

#### Decision

Approval opens the discipline creation form.

#### Reason

The administrator must confirm discipline information before final creation.

#### Result

Workflow:

```text
Request
↓
Approve
↓
Discipline Form
↓
Save Discipline
```

---

### Request Information Transfer

#### Decision

Discipline name is automatically transferred from the request.

#### Reason

Reduce duplicate data entry.

#### Result

Administrators start with prefilled information.

---

### Automatic Membership Creation

#### Decision

Approved requests automatically create a discipline membership.

#### Reason

The requesting trainer should immediately gain access to the approved discipline.

#### Result

Memberships are automatically created during discipline creation.

---

### Automatic Moderator Assignment

#### Decision

Moderator requests are handled automatically.

#### Reason

Users explicitly request moderator rights during creation.

#### Result

When:

```text
wants_moderator = 1
```

the created membership receives:

```text
is_moderator = 1
```

---

### Request-To-Discipline Linking

#### Decision

Approved requests are linked to the resulting discipline.

#### Reason

Maintain traceability.

#### Result

Field used:

```text
discipline_id
```

---

### Processing Information

#### Decision

Store processing date and processing administrator.

#### Reason

Provide complete audit information.

#### Result

Fields used:

```text
processed
processed_by
```

---

### Return To Pending

#### Decision

Approved and rejected requests can return to pending.

#### Reason

Administrators can make mistakes.

#### Result

Workflow:

```text
pending
↓
approved
↓
pending
```

and

```text
pending
↓
rejected
↓
pending
```

---

### Request Status Visualization

#### Decision

Use visual status indicators.

#### Reason

Improve usability.

#### Result

Colors:

```text
Pending   : Default
Approved  : Light Green
Rejected  : Light Red
```

---

# General Architecture Decisions

---

### Joomla Native Architecture

#### Decision

Follow Joomla 6 MVC conventions wherever possible.

#### Reason

Maintainability and compatibility.

#### Result

Standard Joomla structure is used throughout the component.

---

### Query Builder Usage

#### Decision

Use Joomla Database Query Builder.

#### Reason

Security and maintainability.

#### Result

Named parameters and protected queries are used.

---

### Multilingual First

#### Decision

Every discipline supports multiple languages.

#### Reason

Multilingual support is a core requirement.

#### Result

Translation support is built into the architecture.

---

### Business Logic Separation

#### Decision

Keep business logic outside templates.

#### Reason

Maintainable architecture.

#### Result

Templates only handle presentation.

---

# Planned Decisions For Version 0.1.7

These items are expected but not yet finalized.

---

## Dashboard Statistics

Possible counters:

```text
Disciplines
Memberships
Moderators
Requests
Pending Requests
```

---

## Moderator Visibility

Potential options:

```text
Icons
Badges
Status Labels
```

Final implementation still to be decided.

---

## User Experience Improvements

Under evaluation:

```text
Dashboard enhancements
Navigation improvements
Visual feedback
Relationship visibility
```

---

# Rejected Concepts

## Separate Moderator Table

Rejected because:

```text
Membership + Moderator Flag
```

is simpler.

---

## Direct User Discipline Creation

Rejected because:

```text
Request Review Workflow
```

provides better administrative control.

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

# Next Development Version

```text
Version 0.1.7
```

Status:

```text
Planned
```

---

# Component

DisciplineCoach

# Author

Frits van Leeuwen

# Last Updated

2026-11-16
