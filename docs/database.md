# DisciplineCoach Database Documentation

## Version 0.1.6

---

# Overview

DisciplineCoach uses a relational database model designed for:

- Multilingual disciplines
- Trainer memberships
- Moderator assignments
- Discipline requests
- Request processing workflows

The database separates shared discipline data from language-specific content and stores all request history for auditing purposes.

---

# Database Tables

## Core Tables

```text
#__dc_disciplines
#__dc_disciplines_lang
#__dc_discipline_memberships
#__dc_discipline_requests
```

---

# Table: #__dc_disciplines

Stores the shared discipline information.

## Purpose

Contains data common to all languages.

## Fields

| Field | Type | Purpose |
|---------|---------|---------|
| id | INT | Primary key |
| image | VARCHAR(255) | Discipline image |
| published | TINYINT(1) | Published state |
| created | DATETIME | Creation date |
| created_by | INT | Creating user |
| modified | DATETIME | Last modification date |
| modified_by | INT | User that modified the record |

## Example

```text
id           : 12
image        : images/disciplines/turnen.jpg
published    : 1
created      : 2026-11-16 20:00:00
created_by   : 541
```

---

# Table: #__dc_disciplines_lang

Stores multilingual discipline information.

## Purpose

Allows every discipline to have titles and aliases in multiple languages.

## Fields

| Field | Type | Purpose |
|---------|---------|---------|
| id | INT | Primary key |
| discipline_id | INT | Linked discipline |
| language | VARCHAR(10) | Joomla language code |
| title | VARCHAR(255) | Discipline title |
| alias | VARCHAR(255) | SEO alias |

## Example

```text
discipline_id : 12
language      : nl-NL
title         : Turnen
alias         : turnen
```

```text
discipline_id : 12
language      : en-GB
title         : Gymnastics
alias         : gymnastics
```

---

# Table: #__dc_discipline_memberships

Stores trainer memberships and moderator assignments.

## Purpose

Creates the relationship between users and disciplines.

A user may belong to multiple disciplines.

A discipline may contain multiple users.

## Fields

| Field | Type | Purpose |
|---------|---------|---------|
| id | INT | Primary key |
| user_id | INT | Joomla user |
| discipline_id | INT | Discipline |
| is_moderator | TINYINT(1) | Moderator flag |
| created | DATETIME | Creation date |

## Example Member

```text
user_id        : 544
discipline_id  : 12
is_moderator   : 0
```

## Example Moderator

```text
user_id        : 544
discipline_id  : 12
is_moderator   : 1
```

---

# Table: #__dc_discipline_requests

Stores requests for disciplines that do not yet exist.

## Purpose

Allows trainers to request new disciplines from the frontend.

Administrators can review and process these requests.

Requests are never automatically removed and remain available for audit purposes.

## Fields

| Field | Type | Purpose |
|---------|---------|---------|
| id | INT | Primary key |
| user_id | INT | Requesting trainer |
| discipline_name | VARCHAR(255) | Requested discipline |
| discipline_id | INT | Linked discipline after approval |
| request_text | TEXT | Explanation |
| wants_moderator | TINYINT(1) | Moderator request |
| status | VARCHAR(20) | Request status |
| requested | DATETIME | Submission date |
| processed | DATETIME | Processing date |
| processed_by | INT | Processing administrator |
| remarks | TEXT | Internal remarks |

## Status Values

### Pending

```text
pending
```

Request is waiting for administrator review.

### Approved

```text
approved
```

Request has been approved and linked to a discipline.

### Rejected

```text
rejected
```

Request has been rejected.

---

# Request Workflow

## Frontend

Trainer submits:

```text
Discipline Name
Moderator Request
Explanation
```

Request is stored as:

```text
status = pending
```

---

## Administrator

Administrator reviews request.

Available actions:

```text
Approve
Reject
Return to Pending
```

---

## Approval Workflow

```text
Request
↓
Approve
↓
Discipline Form
↓
Save Discipline
```

Automatic processing:

```text
Create discipline
↓
Create membership
↓
Assign moderator (optional)
↓
Update request
```

---

# Automatic Membership Creation

When a request is approved and saved:

```text
Trainer
↓
Membership
```

is automatically created.

Example:

```text
user_id       = 544
discipline_id = 12
```

---

# Automatic Moderator Assignment

When:

```text
wants_moderator = 1
```

the created membership receives:

```text
is_moderator = 1
```

This automatically assigns moderator permissions for the newly created discipline.

---

# Request Linking

When approval is completed:

```text
discipline_id
```

is written back to the request.

Example:

```text
request_id    = 17
discipline_id = 12
```

This creates a permanent relationship between the request and the created discipline.

---

# Audit Information

All processed requests store:

```text
processed
processed_by
```

Example:

```text
processed     = 2026-11-16 22:14:31
processed_by  = 541
```

This allows complete auditing of request handling.

---

# Relationships

## Discipline

```text
#__dc_disciplines
        |
        +---- #__dc_disciplines_lang
        |
        +---- #__dc_discipline_memberships
```

---

## Trainer

```text
#__users
        |
        +---- #__dc_discipline_memberships
                |
                +---- #__dc_disciplines
```

---

## Discipline Request

```text
#__dc_discipline_requests
            |
            +---- approved
                    |
                    +---- #__dc_disciplines
                    |
                    +---- #__dc_discipline_memberships
```

---

# Current Database Status

Implemented in Version 0.1.6:

- Disciplines
- Discipline translations
- Membership management
- Moderator assignments
- Discipline requests
- Request processing
- Automatic membership creation
- Automatic moderator assignment
- Request-to-discipline linking
- Processing audit logging

---

# Future Expansion

Planned for future versions:

- Membership history
- Moderator administration views
- Request statistics
- Dashboard statistics
- Reporting
- Export functionality
- Notifications

---

# Author

Frits van Leeuwen

# Component

DisciplineCoach

# Database Version

0.1.6
