# Clan Editor

`classic-lotgd/claneditor.php` · **Category:** Administrative · **Version:** 1.2 · **Author:** CortalUX
**Requires:** None

## Summary
Superuser grotto tool to list, create, edit and delete clans, manage their members, and edit clan module preferences (the clan equivalent of the mount/drink editors).

## What it does
For staff with Edit Users, adds "Clan Editor" under Editors in the grotto. Pages:
- **List Clans** – all clans with member counts (applicants not counted), linked to each clan. Clans with no non-applicant members are deleted automatically when the list is viewed.
- **Create a New Clan** – search for an account (by login, not in a clan, not locked), then enter a clan name (5–50 letters, spaces, apostrophes, dashes) and short name (2–5 letters). Names must be unique. The chosen player becomes the clan Leader and receives a system mail.
- **Main View** – clan MoTD and description with authors, the clan's chat (staff can post), and member counts per rank. If no officer or higher remains, the highest-ranking/oldest member is promoted to Leader.
- **Update Clan Information** – edit MoTD, long/short name, description and custom "says" verb; block or unblock the clan description.
- **Update Members** – list members with level, DKs, join date and last on; promote, demote or remove each one (removal also deletes unread clan application mails).
- **Delete this Clan** – with a JavaScript confirm; mails all members, removes everyone from the clan, deletes the clan and its module objprefs.
- **Module Prefs** – edit `prefs-clans` objprefs from any module for this clan.

## Settings
None.

## Player preferences
None.

## Hooks
- `superuser` – adds the Clan Editor link for Edit Users staff.
- Calls `clanranks` to get rank names.

## Database & files
None of its own; edits `clans`, `accounts`, `mail` and module objprefs.

## Notes
- The run function has no `check_su_access()`; it relies on the grotto link being the only way in.
- Hardening (staff-only input): the posted MoTD, custom say line and renamed long/short names (only colour-stripped) go into SQL without escaping, so an apostrophe breaks the query. The `who`/`remove`/`setrank`/`dt` URL parameters are also unescaped but come from offered links and cannot be edited.
- Promote/demote has no bounds, so ranks can go below Applicant or above Founder.
- Removing a member only works if the target's rank is <= the editing admin's own clan rank (copied from the player clan code), so an admin not in a clan can only remove applicants. The Operations header column is shown only if the admin's own clan rank is above Member, though the links always appear.
- Undefined variables: `$apply_short` (so the application-mail cleanup never matches), `$detail` in two cache invalidations (wrong cache key after renames).
- Just viewing the clan list deletes empty clans.
- Uses `each()`, removed in PHP 8.
