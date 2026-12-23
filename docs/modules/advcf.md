# Advanced Commentary Functions

`classic-lotgd/advcf.php` · **Category:** Administrative · **Version:** 0.12 · **Author:** Chris Vorndran
**Requires:** None
**Source:** advcf.zip from dragonprime-reborn.ca

## Summary
A grotto tool for wiping all commentary in a chosen section, or optionally the whole commentary table.

## Resurrection compatibility
**Not planned for conversion.** I decided to leave this out. It wipes one section's chat, or the whole commentary table, with no confirmation and no undo.

## What it does
- "Adv. Commentary Functions" appears under "Mechanics" in the grotto for megausers, and for players with the `boo` pref when `access` is on.
- The page lists every commentary section in a drop-down. Selecting one deletes all its comments at once.
- If `delall` is on, a "Delete All Commentary" nav empties the table.

## Settings
| Setting | Description | Default |
|---|---|---|
| access | Players with the pref have access | Yes |
| delall | Allow deleting all comments | No |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| boo | Has access to these functions | 0 |

## Hooks
- `superuser`: grotto link.

## Database & files
Deletes from `commentary`.

## Notes
- Deletions cannot be undone and there is no confirmation step.
- The posted `section` goes into the DELETE query unescaped. Only grotto users can reach the form.
- `boo` users still need some grotto access to see the link.
