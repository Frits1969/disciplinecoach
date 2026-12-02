# DisciplineCoach

## Version 0.1.6

DisciplineCoach is a Joomla 6 component for managing disciplines, trainers, memberships, moderators and discipline requests.

The component is designed to be multilingual from the start and can be used in sports organisations, associations and other communities where members participate in one or more disciplines.

---

## Current Status

Current Stable Release:

**v0.1.6**

This release introduces the complete Discipline Request workflow, allowing users to request new disciplines and administrators to process those requests.

---

## Features

### Disciplines

- Create disciplines
- Edit disciplines
- Delete disciplines
- Multilingual discipline titles
- Multilingual aliases
- Discipline images
- Publish / unpublish disciplines

### Memberships

- Link trainers to disciplines
- Assign moderators to disciplines
- View memberships in the administrator

### Discipline Requests

- Submit discipline requests from the frontend
- Request overview in administrator
- Clickable request list
- Request detail screen
- Approve requests
- Reject requests
- Return requests to pending
- Dutch status translations
- Status highlighting in request lists

### Automatic Processing

When a request is approved and a discipline is created:

- The request is linked to the created discipline.
- The trainer is automatically assigned to the discipline.
- Moderator rights are automatically assigned when requested.
- Request status is set to Approved.
- Processing date is stored.
- Processing user is stored.

### Multilingual Support

Supported through Joomla content languages.

For every language:

- Title
- Alias

can be maintained independently.

---

## Database Tables

### Core

```text
#__dc_disciplines
#__dc_disciplines_lang
#__dc_discipline_memberships
#__dc_discipline_requests
```

### Discipline Requests

Stores:

- Requesting user
- Requested discipline name
- Request explanation
- Moderator request
- Processing information
- Linked discipline

### Memberships

Stores:

- Trainer assignments
- Moderator assignments

---

## Frontend

Currently available:

- Discipline selection
- Discipline request form
- Request submission

---

## Administrator

Currently available:

### Dashboard

- Discipline management
- Membership management
- Request management

### Request Management

Administrators can:

- Review requests
- Approve requests
- Reject requests
- Reopen requests

### Discipline Management

Administrators can:

- Create disciplines
- Edit disciplines
- Delete disciplines
- Manage translations

---

## Workflow

### New Discipline Request

```text
User submits request
        ↓
Request stored
        ↓
Administrator reviews request
        ↓
Approve or Reject
        ↓
Discipline created
        ↓
Membership created
        ↓
Moderator assigned (optional)
```

---

## Roadmap

### Version 0.1.7

Planned improvements:

#### Dashboard

- Discipline counters
- Membership counters
- Request counters
- Moderator counters

#### User Experience

- Additional dashboard information
- Improved navigation
- Better administrator feedback
- Visual moderator indicators

#### Administration

- Easier overview of discipline relationships
- Improved request handling
- Additional management tools

---

## Requirements

- Joomla 6.x
- PHP 8.2 or newer
- MySQL / MariaDB

---

## License

GNU General Public License version 2 or later.

---

## Author

Frits van Leeuwen
