# Bio Commentary

`classic-lotgd/biocomment.php` · **Category:** Administrative · **Version:** 1.1 · **Author:** Sneakabout
**Requires:** None

## Summary
Adds a private commentary area to each character's bio, visible and writable only by accounts given permission. Typically used by staff to leave notes about a player.

## Resurrection compatibility
**Not planned for conversion.** It only adds a private commentary area to bios for permitted accounts.

## What it does
When a user with the `canaddcomments` pref views any bio, a "Commentary from others" box for that character appears (section `pet-bio-<acctid>`), where they can read and add comments. Other viewers see nothing. The module also asks the bio page not to collapse its sections.

## Settings
None.

## Player preferences
| Preference | Description | Default |
|---|---|---|
| canaddcomments | Can this person see and add bio comments | 0 |

## Hooks
- `bioinfo` – shows the commentary box to permitted viewers and sets `nocollapse`.

## Database & files
No tables of its own; comments are stored in the core `commentary` table under `pet-bio-<acctid>`. On install, if upgrading from version 1.0, it converts old `pet-bio-<login>` sections to acctid-based sections, deleting comments whose login prefix matches more than one account.

## Notes
- The upgrade loop uses an uninitialised `$i` (works in practice) and matches logins with `LIKE 'login%'`, so the ambiguity check is broad.
- The pref is the viewer's, not the bio owner's.
