# DisciplineCoach Database Documentation

## Version 0.1.7

---

# Overview

DisciplineCoach uses a relational database model designed for:

- Multilingual disciplines
- Membership management
- Moderator assignments
- Discipline requests
- Dashboard statistics
- Request processing workflows

The database architecture separates shared discipline data from translated discipline data and maintains full historical traceability of requests and memberships.

---

# Design Principles

## Multilingual First

Language-independent data is stored separately from language-specific content.

Advantages:

- Cleaner database design
- Unlimited Joomla content languages
- No duplication of shared data
- Easier maintenance

---

## Membership Based Architecture

Relationships between users and disciplines are stored in a dedicated membership table.

Advantages:

```text
One user
↓
Many disciplines

One discipline
↓
Many users
```

The same architecture also supports moderator assignments.

---

## Auditability

Important actions remain traceable.

Examples:

```text
Request creation
Request processing
Request approval
Moderator assignment
```

Historical information is retained.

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

Stores shared discipline information.

## Purpose

Contains data that is identical in all languages.

## Fields

| Field | Type | Purpose |
|---------|---------|---------|
| id | INT | Primary key |
| image | VARCHAR(255) | Discipline image |
| published | TINYINT(1) | Publication state |
| created | DATETIME | Creation date |
| created_by | INT | Creator |
| modified | DATETIME | Last modification |
| modified_by | INT | Last editor |

---

## Example

```text
id           : 12
image        : images/disciplines/badminton.jpg
published    : 1
created_by   : 541
```

---

# Table: #__dc_disciplines_lang

Stores discipline translations.

## Purpose

Contains language-dependent information.

## Fields

| Field | Type | Purpose |
|---------|---------|---------|
| id | INT | Primary key |
| discipline_id | INT | Linked discipline |
| language | VARCHAR(10) | Joomla language code |
| title | VARCHAR(255) | Discipline title |
| alias | VARCHAR(255) | Discipline alias |

---

## Example

```text
discipline_id : 12
language      : nl-NL
title         : Badminton
alias         : badminton
```

```text
discipline_id : 12
language      : en-GB
title         : Badminton
alias         : badminton
```

---

# Table: #__dc_discipline_memberships

Stores relationships between users and disciplines.

## Purpose

Links users to disciplines.

Also stores moderator information.

## Fields

| Field | Type | Purpose |
|---------|---------|---------|
| id | INT | Primary key |
| user_id | INT | Joomla user |
| discipline_id | INT | Discipline |
| is_moderator | TINYINT(1) | Moderator flag |
| created | DATETIME | Creation date |

---

## Example Membership

```text
user_id        : 544
discipline_id  : 12
is_moderator   : 0
```

---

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

Allows users to submit discipline requests.

Administrators review requests and decide whether a discipline should be created.

Requests remain stored permanently.

---

## Fields

| Field | Type | Purpose |
|---------|---------|---------|
| id | INT | Primary key |
| user_id | INT | Requesting user |
| discipline_name | VARCHAR(255) | Requested discipline |
| discipline_id | INT | Linked discipline |
| request_text | TEXT | Explanation |
| wants_moderator | TINYINT(1) | Moderator request |
| status | VARCHAR(20) | Request status |
| requested | DATETIME | Submission date |
| processed | DATETIME | Processing date |
| processed_by | INT | Processing administrator |
| remarks | TEXT | Internal remarks |

---

# Request Status Values

## Pending

```text
pending
```

Request is waiting for administrator review.

---

## Approved

```text
approved
```

Request has been approved.

The request is linked to a discipline.

---

## Rejected

```text
rejected
```

Request was rejected.

---

# Relationships

## Discipline Structure

```text
#__dc_disciplines
        |
        +---- #__dc_disciplines_lang
        |
        +---- #__dc_discipline_memberships
```

---

## User Structure

```text
#__users
        |
        +---- #__dc_discipline_memberships
                  |
                  +---- #__dc_disciplines
```

---

## Request Structure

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

# Request Workflow

## User

User submits:

```text
Discipline Name
Request Explanation
Moderator Preference
```

Request state:

```text
Pending
```

---

## Administrator

Administrator reviews:

```text
Request
↓
Approve
Reject
Return To Pending
```

---

## Approval Workflow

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

# Automatic Processing

When an approved request is saved:

```text
Create Discipline
↓
Create Membership
↓
Assign Moderator
↓
Update Request
↓
Link Request To Discipline
```

---

# Automatic Membership Creation

Saving a discipline from an approved request automatically creates:

```text
Membership
```

Example:

```text
User       : 544
Discipline : 12
```

---

# Automatic Moderator Assignment

If:

```text
wants_moderator = 1
```

then:

```text
is_moderator = 1
```

will automatically be assigned.

No manual intervention is required.

---

# Moderator Visibility

Version 0.1.7 introduces moderator indicators.

Moderator information comes directly from:

```text
#__dc_discipline_memberships.is_moderator
```

Frontend discipline cards can display:

```text
👑
```

to indicate moderator status for the current user.

---

# Audit Information

All processed requests store:

```text
processed
processed_by
```

Example:

```text
processed     = 2026-11-16 20:45:00
processed_by  = 541
```

This ensures full traceability.

---

# Dashboard Statistics

Version 0.1.7 introduces live dashboard counters.

Current statistics are generated directly from the database:

```text
Discipline Count
Membership Count
Pending Request Count
```

No manual maintenance is required.

---

# Current Database Features

Implemented in Version 0.1.7

## Disciplines

✅ Shared discipline data

✅ Translations

✅ Images

✅ Publication state

---

## Memberships

✅ User memberships

✅ Multiple discipline support

✅ Moderator assignments

---

## Requests

✅ Request submission

✅ Request management

✅ Approval workflow

✅ Rejection workflow

✅ Return to pending

✅ Request linking

---

## Automation

✅ Automatic membership creation

✅ Automatic moderator assignment

✅ Request-to-discipline linking

✅ Processing audit information

---

## Dashboard

✅ Discipline statistics

✅ Membership statistics

✅ Pending request statistics

---

## Frontend

✅ Discipline cards

✅ Membership visibility

✅ Moderator crown indicators

---

# Planned Database Extensions

## Version 0.1.8

Potential additions:

- Moderator reporting
- Membership statistics
- Advanced filtering

---

## Version 0.1.9

Potential additions:

- Reporting tables
- Historical statistics
- Export support

---

# Component

DisciplineCoach

# Database Version

0.1.7

# Status

Development Release

# Author

Frits van Leeuwen
