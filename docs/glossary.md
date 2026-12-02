# DisciplineCoach Glossary

## Version 0.1.7

---

# Introduction

This glossary defines the key terms used throughout the DisciplineCoach project.

The purpose of this document is to maintain consistent terminology in:

- Source code
- Database design
- User interface
- Documentation
- Development discussions

All future development should use the terminology defined in this glossary.

---

# A

## Active Membership

A membership linking a user to a discipline.

Example:

```text
User
↓
Badminton
```

Active memberships are stored in:

```text
#__dc_discipline_memberships
```

---

## Administrator

A Joomla administrator who manages disciplines, memberships and requests.

An administrator may:

- Create disciplines
- Edit disciplines
- Delete disciplines
- Approve requests
- Reject requests
- Manage memberships

---

## Alias

A language-specific, SEO-friendly identifier.

Example:

```text
Title : Badminton
Alias : badminton
```

Aliases must be unique per language.

---

## Approved Request

A request that has been accepted by an administrator.

Status:

```text
approved
```

Approval initiates automatic processing.

---

# C

## Component

The Joomla extension:

```text
com_disciplinecoach
```

which provides all DisciplineCoach functionality.

---

## Crown Indicator

A visual moderator indicator shown on discipline cards.

Displayed as:

```text
👑
```

Purpose:

```text
Identify disciplines where the current user is moderator.
```

Introduced in:

```text
Version 0.1.7
```

---

# D

## Dashboard

The administrator start page.

Provides access to:

- Disciplines
- Memberships
- Requests
- Configuration

---

## Dashboard Counter

A live statistic displayed on a dashboard tile.

Examples:

```text
Discipline Count
Membership Count
Pending Request Count
```

Counters are generated directly from database records.

Introduced in:

```text
Version 0.1.7
```

---

## Dashboard Statistic

A system-generated value shown on the dashboard.

Purpose:

```text
Provide immediate administrative insight.
```

Examples:

```text
12 Disciplines
48 Memberships
3 Pending Requests
```

---

## Discipline

A category, sport, activity or specialization within the system.

Examples:

```text
Badminton
Judo
Gymnastics
Swimming
Football
```

A discipline may contain:

- Translations
- Memberships
- Moderators

---

## Discipline Card

The visual representation of a discipline on the frontend.

A card may display:

```text
Image
Selection State
Moderator Crown
Title
Checkbox
```

---

## Discipline Request

A request submitted by a user for a discipline that does not yet exist.

A request contains:

```text
Discipline Name
Request Explanation
Moderator Request
```

Stored in:

```text
#__dc_discipline_requests
```

---

## Discipline Selection

The frontend page where users select disciplines.

Functions:

- Select discipline
- Deselect discipline
- View selected disciplines
- Submit discipline requests

---

## Discipline Translation

Language-specific discipline information.

Contains:

```text
Title
Alias
```

Stored in:

```text
#__dc_disciplines_lang
```

---

# F

## Frontend

The public part of the Joomla website.

Accessible by regular users rather than administrators.

---

# G

## Grayscale Image

Visual presentation used for disciplines that are not selected.

Purpose:

```text
Improve distinction between selected and unselected disciplines.
```

---

# I

## is_moderator

Membership field indicating moderator status.

Values:

```text
0 = Regular Member
1 = Moderator
```

Stored in:

```text
#__dc_discipline_memberships
```

---

# M

## Membership

The relationship between:

```text
User
↓
Discipline
```

Stored in:

```text
#__dc_discipline_memberships
```

---

## Membership Count

Dashboard statistic showing the number of memberships.

Displayed on the administrator dashboard.

Introduced in:

```text
Version 0.1.7
```

---

## Moderator

A user with elevated permissions within a discipline.

Moderators are not stored separately.

Moderator information is stored inside memberships.

---

## Moderator Assignment

The process of assigning moderator status to a membership.

This may happen:

```text
Automatically
```

through approval workflows.

or:

```text
Manually
```

through administration.

---

## Moderator Crown

The visual representation of moderator status.

Displayed using:

```text
👑
```

on frontend discipline cards.

---

## Moderator Indicator

Any visual element used to indicate moderator status.

Current implementation:

```text
Crown Icon
```

Introduced in:

```text
Version 0.1.7
```

---

## Moderator Membership

A membership with:

```text
is_moderator = 1
```

---

## Multilingual Discipline

A discipline supporting multiple languages.

Example:

```text
nl-NL
Badminton
```

```text
en-GB
Badminton
```

---

# P

## Pending Request

A request awaiting review.

Status:

```text
pending
```

Pending requests appear in dashboard statistics.

---

## Processing Date

Date a request was handled.

Stored in:

```text
processed
```

---

## Processing User

Administrator who handled a request.

Stored in:

```text
processed_by
```

---

# Q

## Query Builder

Joomla database API used by DisciplineCoach.

Provides:

```text
Security
Maintainability
Parameter Binding
```

---

# R

## Rejected Request

A request declined by an administrator.

Status:

```text
rejected
```

Rejected requests remain stored.

---

## Request Workflow

The complete request process.

```text
Request
↓
Review
↓
Approve or Reject
↓
Discipline Creation
↓
Membership Creation
↓
Moderator Assignment
```

---

# S

## Selected Discipline

A discipline currently linked to the user through a membership.

Displayed using:

```text
Full Color Image
```

on the frontend.

---

## Shared Discipline Data

Discipline data independent of language.

Examples:

```text
Image
Published State
Created Information
Modified Information
```

Stored in:

```text
#__dc_disciplines
```

---

## Status

Current state of a request.

Possible values:

```text
pending
approved
rejected
```

---

# T

## Tile

A clickable dashboard card.

Examples:

```text
Disciplines
Memberships
Requests
Configuration
```

Tiles can contain live statistics.

---

## Trainer

A Joomla user participating in one or more disciplines.

A trainer may:

- Select disciplines
- Submit requests
- Become moderator

---

## Translation

Language-specific content belonging to a discipline.

Examples:

```text
Title
Alias
```

---

# U

## Unselected Discipline

A discipline not currently linked to the user.

Displayed using:

```text
Grayscale Image
```

on the frontend.

---

## User

A Joomla account.

Users may have one or more roles:

```text
Member
Moderator
Administrator
```

depending on context.

---

# V

## Version 0.1.6

Introduced:

- Discipline Requests
- Request Administration
- Approval Workflow
- Automatic Membership Creation
- Automatic Moderator Assignment

---

## Version 0.1.7

Introduced:

- Dashboard Counters
- Moderator Crown Indicators
- Membership Statistics
- Request Statistics
- Improved Dashboard Visibility

---

# W

## Wants Moderator

A request option indicating that the requester wishes to become moderator.

Stored as:

```text
wants_moderator
```

within:

```text
#__dc_discipline_requests
```

When approved:

```text
is_moderator = 1
```

is automatically assigned.

---

# Component

DisciplineCoach

# Status

Development Release

# Version

0.1.7

# Author

Frits van Leeuwen
