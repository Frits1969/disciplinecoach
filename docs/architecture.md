# DisciplineCoach Architecture

## Version 0.1.7

---

# Purpose

DisciplineCoach is a Joomla 6 component for managing:

- Disciplines
- Memberships
- Moderators
- Discipline Requests

The component is designed to provide a multilingual, user-friendly and administrator-controlled environment in which users can participate in one or more disciplines.

The architecture follows Joomla standards while remaining flexible enough for future expansion.

---

# Architectural Principles

## Joomla Native

DisciplineCoach follows Joomla 6 conventions wherever possible.

The component uses:

- Joomla MVC
- Joomla Form API
- Joomla Language System
- Joomla Query Builder
- Joomla Toolbar System
- Joomla Security Tokens

This ensures maintainability, compatibility and future upgradeability.

---

## Multilingual First

The entire discipline structure is multilingual by design.

Language-independent data is stored separately from language-dependent data.

Shared data:

```text
Image
Published State
Created Information
Modified Information
```

Language-specific data:

```text
Title
Alias
Language
```

---

## Simple Administration

The component favors:

```text
Few screens
Clear workflows
Visual feedback
Minimal administration effort
```

The administrator should be able to perform common tasks without requiring technical knowledge.

---

## User Self-Service

Where possible, users manage their own participation.

Examples:

```text
Select disciplines
Remove disciplines
Request disciplines
```

Administrative involvement is required only when creating new disciplines.

---

# MVC Structure

## Models

Responsible for:

- Data retrieval
- Validation
- Database interaction
- Business rules

Examples:

```text
DisciplinesModel
DisciplineModel
RequestsModel
RequestModel
MembershipsModel
```

---

## Views

Responsible for:

- Preparing data
- Loading dashboard information
- Preparing forms
- Rendering lists

Examples:

```text
Dashboard View
Disciplines View
Discipline View
Requests View
Request View
```

---

## Controllers

Responsible for:

- Saving data
- Processing workflows
- Redirecting users
- Approving requests
- Rejecting requests
- Returning requests to pending

Examples:

```text
DisciplineController
RequestController
DisciplinesController
```

---

## Templates

Responsible only for presentation.

Examples:

```text
Dashboard tiles
Discipline cards
Forms
Tables
Buttons
```

Business logic remains outside templates.

---

# Component Structure

## Administrator Application

```text
administrator
│
├── forms
├── language
├── services
├── sql
├── src
│   ├── Controller
│   ├── Model
│   ├── View
│   └── Service
└── tmpl
```

---

## Site Application

```text
site
│
├── language
├── src
│   ├── Model
│   └── View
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

All reusable frontend assets are stored in the media folder.

---

# Domain Objects

## Discipline

Represents an activity.

Examples:

```text
Gymnastics
Football
Judo
Swimming
Badminton
```

A discipline consists of:

```text
Shared Data
+
Translations
+
Memberships
```

---

## Translation

Represents language-specific discipline information.

Contains:

```text
Title
Alias
```

Examples:

```text
Turnen
Gymnastics
```

---

## Membership

Represents the relationship between:

```text
User
↓
Discipline
```

Characteristics:

```text
One user
↓
Many disciplines

One discipline
↓
Many users
```

---

## Moderator

A moderator is a membership with elevated privileges.

Moderators are stored directly inside memberships.

Example:

```text
is_moderator = 1
```

This avoids maintaining separate moderator tables.

---

## Request

Represents a request for a discipline that does not yet exist.

A request contains:

```text
Requested Discipline
Request Explanation
Moderator Preference
Status
Processing Data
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
Publication State
Dates
Audit Information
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
Requested Discipline
Status
Processing Information
Linked Discipline
```

---

# Frontend Architecture

## Discipline Selection

Users can:

```text
View disciplines
Select disciplines
Remove disciplines
```

Selected disciplines appear first.

---

## Discipline Cards

Each discipline is displayed as a visual card.

Features:

```text
Image
Checkbox
Selection State
Discipline Title
Moderator Indicator
```

---

## Visual Membership States

### Selected

```text
Full color image
Green selection styling
```

### Unselected

```text
Grayscale image
Neutral styling
```

---

## Moderator Indicator

Version 0.1.7 introduces moderator visibility.

When a user is moderator for a discipline:

```text
👑 Crown icon
```

is displayed on the discipline card.

Purpose:

```text
Immediate visual recognition of moderator roles.
```

The moderator status is retrieved from:

```text
#__dc_discipline_memberships.is_moderator
```

---

# Request Workflow

## Phase 1

User submits request.

```text
Pending
```

---

## Phase 2

Administrator reviews request.

Actions:

```text
Approve
Reject
Return To Pending
```

---

## Phase 3

Approved request opens discipline creation.

Information transferred:

```text
Requested Discipline Name
Moderator Preference
Request Information
```

---

## Phase 4

Discipline saved.

Automatic processing occurs.

---

# Automatic Processing

When a request is approved and saved:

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

## Automatic Membership Creation

Creates:

```text
User
↓
Discipline Membership
```

automatically.

No manual membership creation is required.

---

## Automatic Moderator Assignment

If:

```text
wants_moderator = 1
```

then:

```text
is_moderator = 1
```

is assigned automatically.

---

# Dashboard Architecture

## Dashboard Tiles

Current dashboard provides:

```text
Disciplines
Memberships
Requests
Configuration
```

---

## Dashboard Statistics

Version 0.1.7 introduces live statistics.

Current counters:

```text
Discipline Count
Membership Count
Pending Request Count
```

Statistics are loaded directly from the database.

---

## Dashboard Goals

Provide administrators with:

```text
Quick Overview
Pending Work Visibility
System Insight
```

without opening additional screens.

---

# Request Status Architecture

Supported statuses:

```text
pending
approved
rejected
```

---

## Pending

Waiting for administrator action.

---

## Approved

Linked to a created discipline.

Memberships and moderator assignments are processed.

---

## Rejected

Request declined.

Can be returned to:

```text
pending
```

later if necessary.

---

# Security

## CSRF Protection

Administrative forms use Joomla form tokens.

Example:

```php
HTMLHelper::_('form.token');
```

---

## Database Queries

Use:

```text
Joomla Query Builder
Named Parameters
```

to prevent SQL injection.

---

## Validation

The component validates:

```text
Translations
Aliases
Request Data
Membership Data
```

before storage.

---

# Current Functionality

Implemented in Version 0.1.7

## Disciplines

✅ Create

✅ Edit

✅ Delete

✅ Publish

✅ Images

✅ Multilingual Titles

✅ Multilingual Aliases

---

## Memberships

✅ User Memberships

✅ Multiple Discipline Support

✅ Moderator Support

---

## Requests

✅ Create Requests

✅ Review Requests

✅ Approve Requests

✅ Reject Requests

✅ Return To Pending

---

## Automation

✅ Automatic Membership Creation

✅ Automatic Moderator Assignment

✅ Request-To-Discipline Linking

✅ Processing Audit Information

---

## Dashboard

✅ Discipline Counter

✅ Membership Counter

✅ Pending Request Counter

---

## Frontend

✅ Discipline Cards

✅ Grayscale Selection States

✅ Moderator Crown Indicator

---

# Planned Version 0.1.8

## Moderator Management

Planned:

- Moderator overview
- Moderator administration
- Moderator filtering

---

## Membership Improvements

Planned:

- Membership statistics
- Membership reporting
- Advanced filtering

---

## Request Improvements

Planned:

- Search
- Advanced filtering
- Additional navigation

---

# Long-Term Vision

DisciplineCoach should provide:

```text
Complete Discipline Management
Complete Membership Management
Complete Moderator Management
Complete Request Workflow
Reporting Capabilities
Excellent User Experience
```

while remaining fully aligned with Joomla standards.

---

# Component

DisciplineCoach

# Status

Development Release

# Version

0.1.7

# Author

Frits van Leeuwen
