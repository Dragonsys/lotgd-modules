# Staff Notes

`classic-lotgd/staffnote.php` · **Category:** Administrative · **Version:** 3.03 · **Author:** DaveS
**Requires:** None
**Source:** staffnote0.zip from dragonprime-reborn.ca

## Summary
Lets staff attach a private note to a player that is shown at the top of that player's bio page to staff only.

## Resurrection compatibility
**Not planned for conversion.** It only shows a private staff note at the top of a player's bio.

## What it does
- **Bio page:** if the viewer has the Edit Users permission (or has the `staffsee` pref set) and the bio's player has a note, it shows "Staff Note: ..." in red.
- Viewers with Edit Users (or `staffedit`) get an **Admin Functions > Edit Staff Note** link.
- The edit page shows the current note and a one-line text field; submitting replaces the note. A "Return whence you came" link goes back to the bio.

## Settings
None.

## Player preferences
| Preference | Description | Default |
|---|---|---|
| staffedit | Allow user to edit notes without Edit Users permission | 0 |
| staffsee | Allow user to see notes without Edit Users permission | 0 |
| staffnote | Notes on this player | (empty) |

## Hooks
- `biostat` – shows the note and the edit link.

## Database & files
Reads `accounts` to look up the player; the note is stored as a module pref.

## Notes
- The edit page itself does not check permissions; it relies on the link only being offered to staff (forced navigation).
- `$session[user][acctid]` uses bare constants as array keys, a fatal error on PHP 8.
- The player's name is put unescaped into the form's `action` URL.
- The note field is a single-line input, though notes can be any length.
