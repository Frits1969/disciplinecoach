# DisciplineCoach Glossary

## Version 0.1.6

---

# Introduction

This glossary defines the most important terms used within DisciplineCoach.

The purpose of this document is to ensure consistent terminology throughout:

- Source code
- Database structure
- Documentation
- User interface
- Future development

---

# A

## Active Membership

A membership that connects a user to a discipline.

Example:

```text
User John
↓
Gymnastics
```

The connection is stored in:

```text
#__dc_discipline_memberships
```

---

## Alias

A language-specific, SEO-friendly identifier for a discipline.

Example:

```text
Title : Gymnastics
Alias : gymnastics
```

Aliases must be unique within the same language.

---

## Approved Request

A discipline request that has been accepted by an administrator.

Status value:

```text
approved
```

An approved request may automatically:

- Create a discipline
- Create a membership
- Assign moderator privileges
- Link the request to the discipline

---

# D

## Dashboard

The administrator start page of DisciplineCoach.

Provides access to:

- Disciplines
- Memberships
- Requests
- Statistics

Additional dashboard information will be introduced in later releases.

---

## Discipline

A discipline represents an activity within the system.

Examples:

```text
Gymnastics
Football
Judo
Swimming
```

Disciplines are multilingual and can contain:

- Translations
- Memberships
- Moderators

---

## Discipline Membership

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

## Discipline Request

A request submitted by a user for a discipline that does not yet exist.

A request contains:

- Requested discipline name
- Request explanation
- Moderator preference

Stored in:

```text
#__dc_discipline_requests
```

---

## Discipline Translation

Language-specific information belonging to a discipline.

Examples:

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

The public Joomla site visible to users.

Examples:

```text
Discipline Selection
Discipline Request Form
Personal Membership Views
```

---

# M

## Membership

The connection between a user and a discipline.

Characteristics:

```text
A user can belong to multiple disciplines.

A discipline can have multiple users.
```

---

## Moderator

A user with elevated permissions within a discipline.

Moderators are stored as memberships with:

```text
is_moderator = 1
```

---

## Moderator Assignment

The process of assigning moderator rights to a membership.

This can happen:

```text
Automatically
```

during request approval.

Or:

```text
Manually
```

through future administration tools.

---

## Multilingual Discipline

A discipline that has information available in multiple languages.

Example:

```text
nl-NL
Turnen
```

```text
en-GB
Gymnastics
```

---

# P

## Pending Request

A request awaiting administrator review.

Status value:

```text
pending
```

Administrators may:

- Approve
- Reject

or:

- Return the request to pending

---

## Processed Date

The date a request was handled by an administrator.

Stored in:

```text
processed
```

---

## Processed User

The administrator who handled a request.

Stored in:

```text
processed_by
```

---

# R

## Rejected Request

A request that has been declined.

Status value:

```text
rejected
```

Administrators may later return the request to:

```text
pending
```

if required.

---

## Request Workflow

The complete process:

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

## Shared Discipline Data

Discipline data that is language-independent.

Examples:

```text
Image
Published State
Created Date
Modified Date
```

Stored in:

```text
#__dc_disciplines
```

---

## Status

The current state of a request.

Possible values:

```text
pending
approved
rejected
```

Displayed to administrators in translated form.

Examples:

```text
In behandeling
Goedgekeurd
Afgekeurd
```

---

# T

## Trainer

A Joomla user who participates in one or more disciplines.

A trainer may:

- Request disciplines
- Join disciplines
- Become a moderator

---

## Translation

Language-specific content belonging to a discipline.

Includes:

```text
Title
Alias
```

---

# U

## User

A Joomla user account.

Users may become:

```text
Trainer
Moderator
Administrator
```

depending on their role inside DisciplineCoach.

---

# V

## Version 0.1.6

The release that introduced:

- Discipline request workflow
- Request administration
- Request details
- Automatic membership creation
- Automatic moderator assignment
- Request-to-discipline linking
- Processing audit information

---

# W

## Wants Moderator

A flag set by the requester indicating a desire to become moderator of the newly created discipline.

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

is automatically assigned to the created membership.

---

# Component

DisciplineCoach

# Status

Stable Release

# Version

0.1.6

# Author

Frits van Leeuwen
