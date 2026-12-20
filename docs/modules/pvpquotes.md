# PvP Quotes

`classic-lotgd/pvpquotes.php` · **Category:** PVP · **Version:** 1.0 · **Author:** Oliver Brendel, inspired by XChrisX
**Requires:** None
**Source:** lotgd-archivist/1.x_modules (shinobi_legends)

## Summary
Lets players set taunts that an attacker sees after losing a PvP fight to them.

## What it does
- Players enter quotes separated by `;` in their preferences.
- When an attacker loses a PvP fight, one random quote from the defender's "defeat" list is shown: "The last words you hear are: "<quote>"". Bold, italic and center codes are stripped.
- The "win" quotes (shown when you attack and win) are read but never displayed; that output is commented out.

## Settings
None.

## Player preferences
| Preference | Description | Default |
|---|---|---|
| user_win | Quotes shown to the enemy if you attack and defeat them (`;`-separated); currently unused | (empty) |
| user_defeat | Quotes shown to the enemy if they attack you and you defeat them (`;`-separated) | (empty) |

## Hooks
- `pvpwin`: does nothing visible (output commented out).
- `pvploss`: shows the defender's quote.

## Database & files
None.

## Notes
- Quotes are player-written text shown to other players. Colour codes are allowed, and HTML is escaped by `output_notl`.
