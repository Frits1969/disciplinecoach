# Glossary

## Version 0.2.1

Release / Uitgave: 2026-12-18

---

# Nederlands

## Begrippenlijst

### Administrator
Een Joomla-beheerder met toegang tot de backend van DisciplineCoach.

### Content Language
Een actieve taal die in Joomla is geconfigureerd en waarvoor vertalingen kunnen worden vastgelegd.

### Discipline
Een sport-, spel- of trainingsdomein waarvoor trainers, memberships, moderators, tags en oefeningen worden beheerd.

### Discipline Request
Een verzoek van een gebruiker om een nieuwe discipline toe te voegen.

### Exercise (Oefening)
Een trainingsonderdeel binnen een discipline met taalonafhankelijke metadata (`#__dc_exercises`), een optionele afbeelding (`ExerciseImageService`), vertalingen (`#__dc_exercises_lang`), tags en materialen.

### ExerciseImageService
Serviceklasse in `0.2.1` voor het valideren, uploaden, vervangen en verwijderen van oefeningafbeeldingen onder `images/disciplinecoach/exercises/<discipline_id>/` (max. 5 MB, MIME-validatie via `getimagesize()`, 16-hex bestandsnamen).

### ExerciseMetadataHelper
Helperklasse voor het opbouwen en verwerken van metadata en taalgebonden velden rondom oefeningen.

### Membership
De koppeling tussen een Joomla-gebruiker en een discipline (`#__dc_discipline_memberships`).

### Moderator
Een trainer met aanvullende bevoegdheden binnen een discipline (`is_moderator = 1`), herkenbaar aan het kroontje (`👑`).

### Trainer Count (`trainer_count`)
Het aantal unieke leden (`user_id`) gekoppeld aan een discipline in `#__dc_discipline_memberships`, zichtbaar en sorteerbaar in het backoffice-overzicht van disciplines.

### Training Plan (Trainingsvoorbereiding)
Toekomstige functionaliteit waarmee oefeningen en trainingsblokken worden samengebundeld tot een training.

---

### Componentinformatie

- **Component:** DisciplineCoach (`com_disciplinecoach`)
- **Versie:** 0.2.1
- **Auteur:** Frits van Leeuwen

---

# English

## Glossary

### Administrator
A Joomla backend user with permissions to manage DisciplineCoach.

### Content Language
An active language configured in Joomla for which localized content can be maintained.

### Discipline
A sport, game or training domain grouping trainers, memberships, moderators, tags and exercises.

### Discipline Request
A user submission proposing a new discipline for administrative review.

### Exercise
A training activity within a discipline containing language-neutral metadata (`#__dc_exercises`), an optional image (`ExerciseImageService`), translations (`#__dc_exercises_lang`), tags and materials.

### ExerciseImageService
Service class introduced in `0.2.1` that validates, uploads, replaces and deletes exercise images under `images/disciplinecoach/exercises/<discipline_id>/` (5 MB limit, `getimagesize()` MIME check, 16-hex filenames).

### ExerciseMetadataHelper
Helper class responsible for handling exercise metadata and localized field helpers.

### Membership
The association linking a Joomla user to a discipline (`#__dc_discipline_memberships`).

### Moderator
A trainer with additional responsibilities within a discipline (`is_moderator = 1`), indicated by a crown icon (`👑`).

### Trainer Count (`trainer_count`)
The count of unique members (`user_id`) assigned to a discipline in `#__dc_discipline_memberships`, displayed and sortable in the backoffice disciplines overview.

### Training Plan
Planned functionality combining exercises and training blocks into a structured training session.

---

### Component Information

- **Component:** DisciplineCoach (`com_disciplinecoach`)
- **Version:** 0.2.1
- **Author:** Frits van Leeuwen
