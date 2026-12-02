# DisciplineCoach Architecture

## Version 0.1.6

---

# Purpose

DisciplineCoach is a Joomla 6 component designed to manage disciplines, memberships, moderators and discipline requests in a multilingual environment.

The component allows users to participate in one or more disciplines and provides administrators with a controlled workflow for approving new disciplines requested by users.

---

# Design Principles

The architecture is based on the following principles:

- Joomla 6 native architecture
- Multilingual by design
- Separation of data and translations
- Reusable data structures
- Simple administration
- Controlled request workflow
- Future extensibility

---

# Joomla Architecture

DisciplineCoach follows the Joomla MVC pattern.

## Model

Responsible for:

- Data validation
- Data retrieval
- Database interaction
- Business rules

Examples:

```text
DisciplineModel
RequestModel
RequestsModel
```

---

## View

Responsible for:

- Preparing data
- Loading forms
- Loading translations
- Rendering screens

Examples:

```text
Discipline View
Disciplines View
Request View
Requests View
Dashboard View
```

---

## Controller

Responsible for:

- Saving records
- Deleting records
- Approving requests
- Rejecting requests
- Redirecting users

Examples:

```text
DisciplineController
DisciplinesController
RequestController
```

---

## Template

Responsible for:

- User interface
- Forms
- Lists
- Cards
- Visual presentation

Business logic is intentionally kept outside template files.

---

# Component Structure

## Administrator

```text
administrator
│
├── forms
│
├── language
│
├── services
│
├── sql
│
├── src
│   ├── Controller
│   ├── Model
│   ├── Table
│   └── View
│
└── tmpl
```

---

## Frontend

```text
site
│
├── language
│
├── src
│   ├── Controller
│   ├── Model
│   └── View
│
└── tmpl
```

---

## Media

```text
media
│
├── css
├── js
└── images
```

Static assets are stored outside the component code.

---

# Core Entities

## Discipline

A discipline represents an activity offered within the platform.

Examples:

```text
Gymnastics
Football
Judo
Swimming
```

A discipline contains:

```text
Shared data
+
Translations
+
Memberships
```

---

## Translation

A translation contains language-specific discipline information.

Examples:

```text
Title
Alias
```

Each discipline may contain multiple translations.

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

## Membership

A membership connects:

```text
User
↓
Discipline
```

Characteristics:

```text
A user can belong to multiple disciplines.

A discipline can contain multiple users.
```

---

## Moderator

A moderator is a membership with elevated permissions.

Moderators are stored inside memberships.

Example:

```text
is_moderator = 1
```

This avoids separate moderator tables.

---

## Request

A request is used when a user wants a discipline that does not yet exist.

A request contains:

```text
Requested discipline
Request explanation
Moderator preference
Status
Processing information
```

---

# Database Architecture

## Shared Discipline Data

Stored in:

```text
#__dc_disciplines
```

Contains:

```text
Image
Published State
Created Information
Modified Information
```

---

## Translation Data

Stored in:

```text
#__dc_disciplines_lang
```

Contains:

```text
Language
Title
Alias
```

---

## Membership Data

Stored in:

```text
#__dc_discipline_memberships
```

Contains:

```text
User
Discipline
Moderator Status
```

---

## Request Data

Stored in:

```text
#__dc_discipline_requests
```

Contains:

```text
Request Information
Discipline Link
Processing Information
Status
```

---

# Frontend Workflow

## Discipline Selection

Users can:

```text
View disciplines
Select disciplines
Maintain selections
```

---

## New Discipline Request

Users can:

```text
Request a discipline
Explain the request
Request moderator status
```

The request enters the system as:

```text
Pending
```

---

# Administrator Workflow

## Request Review

Administrators can:

```text
Open requests
Review details
Approve requests
Reject requests
Return requests to pending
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

---

## Automatic Processing

When an approved request is saved:

```text
Discipline Created
↓
Membership Created
↓
Moderator Assigned
↓
Request Updated
↓
Discipline Linked
```

---

# Status Workflow

## Pending

```text
pending
```

The request is waiting for review.

---

## Approved

```text
approved
```

The request is linked to a discipline.

Membership information has been generated.

---

## Rejected

```text
rejected
```

The request was declined.

---

## Reopen Request

```text
approved
↓
pending
```

or

```text
rejected
↓
pending
```

Administrators may return a request to pending.

---

# Automatic Membership Creation

Saving a discipline from an approved request automatically creates:

```text
User
↓
Membership
↓
Discipline
```

This removes administrative repetition.

---

# Automatic Moderator Assignment

If:

```text
Moderator Requested = Yes
```

then:

```text
Membership
↓
is_moderator = 1
```

is assigned automatically.

---

# Audit Trail

Every processed request stores:

```text
Processed Date
Processed User
```

This allows complete auditing of request handling.

---

# Security

## CSRF Protection

Forms use Joomla security tokens.

Example:

```php
HTMLHelper::_('form.token')
```

---

## Database Queries

All queries use:

```text
Joomla Query Builder
Named Parameters
```

Raw SQL input is avoided wherever possible.

---

## Validation

The application validates:

```text
Translations
Aliases
Language Records
Request Data
```

before data is stored.

---

# Current Functionality

Implemented in Version 0.1.6

## Disciplines

- Create
- Edit
- Delete
- Publish
- Images
- Translations

---

## Memberships

- Create memberships
- User discipline relationships
- Moderator assignments

---

## Requests

- Request creation
- Request overview
- Request details
- Approve
- Reject
- Return to pending

---

## Automation

- Request-to-discipline linking
- Automatic membership creation
- Automatic moderator assignment
- Processing logging

---

# Planned Version 0.1.7

## Dashboard

Add:

```text
Discipline Count
Membership Count
Moderator Count
Request Count
```

---

## Visual Improvements

Add:

```text
Moderator indicators
Improved dashboard information
Enhanced user feedback
```

---

## Administration

Improve:

```text
Navigation
Overview screens
Daily usability
```

---

# Long-Term Vision

DisciplineCoach should become a complete discipline management system that:

- Supports multiple disciplines
- Supports multilingual content
- Supports memberships
- Supports moderators
- Supports request workflows
- Remains simple to administer

while staying fully aligned with Joomla standards.

---

# Component

DisciplineCoach

# Status

Stable Release

# Version

0.1.6

# Author

Frits van Leeuwen
