# Mechanical Turk

`improbable-island/modules/mechanicalturk.php` · **Category:** Administrative · **Version:** 2008-09-24 · **Author:** Dan Hall
**Requires:** None
**Source:** lotgd-archivist/Improbable-Island

## Summary
A monster-submission system: players write up new creature ideas from the jungle (forest), and staff review them in the superuser grotto, rejecting them with a canned mail or accepting them for a donation-point reward. It uses only stock core features (it posts accepted monsters to core `creatures.php`), but it relies on the removed `mysql_*` API and has an XSS hole in the review page.

## What it does
**Player side** (forest nav **Other > Report a monster sighting**):
- A story intro, a link to the (external) Improbable Island submission guidelines and a form: name, weapon, win message, death message, level 1–17, jungle/forest flag, FailBoat/graveyard flag, long description.
- Saving inserts the submission with the player's name and account id.

**Staff side** (superuser grotto nav **Show list of submitted monsters**):
- Lists every submission with its texts and links: Edit, four Reject reasons (nonspecific; writing quality; "has potential, rewrite"; overused pop-culture reference) and Accept.
- **Edit** shows the submission in a form and saves changes.
- **Reject** sends the author a system mail with the chosen reason and the creature text, then deletes the submission.
- **Accept** shows a creature form pre-filled from the submission that posts to `creatures.php?op=save` (staff then save it as a real creature and copy the description by hand), mails the author, adds `addpoints` donation points to their account and deletes the submission.

## Settings
| Setting | Description | Default |
|---|---|---|
| addpoints | Donator points awarded when a monster is accepted | 50 |

## Player preferences
None.

## Hooks
- `forest` – Report a monster sighting.
- `superuser` – submission list in the grotto.

## Database & files
Creates table `mechanicalturk` (creatureid, creaturename, creatureweapon, creaturewin, creaturelose, creaturelevel, forest, graveyard, description, submittedby, uid); dropped on uninstall. Links to `http://enquirer.improbableisland.com/dokuwiki/...` for guidelines.

## Notes
- **Stored XSS:** the Accept page prints the player-submitted description with `rawoutput()`, so HTML/JavaScript in a submission runs in the reviewing admin's browser.
- **PHP 7:** saving a submission uses `mysql_real_escape_string()`, which no longer exists, so player submissions fail with a fatal error on PHP 7+.
- The staff Edit/Update step writes POST fields into SQL without escaping (a quote breaks it; admin-only form).
- The staff ops do not check superuser flags themselves; they depend on the grotto link, which any superuser can see, so any staff member can accept monsters and grant donation points.
- Accepting awards the points even if the staff member never saves the creature in `creatures.php`.
