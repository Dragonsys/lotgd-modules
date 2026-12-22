# Advanced Equipment Editor

`classic-lotgd/adveqedit.php` · **Category:** Administrative · **Version:** 1.3 · **Author:** Chris Vorndran
**Requires:** None
**Source:** adveqedit.zip from dragonprime-reborn.ca

## Summary
A replacement for the core weapon and armor editors that shows both per dragon-kill level on one screen, with bulk delete and bulk rename.

## Resurrection compatibility
**Not planned for conversion.** Its bulk edit is unreliable, because changing only an attack or defence value does nothing, so I'm not converting it.

## What it does
- In the grotto, users with Edit Equipment **and** the `access` pref get "Weapon/Armor Editor". The core armor and weapon editor links are hidden for them.
- **Main page:** one row per DK level in the weapons table, with weapon/armor counts and, if `dk` is on, the male/female DK title.
- **Level page:** weapon and armor tables with checkboxes. "Delete" removes the checked items; "Edit" opens a form to change their name and attack/defense level (1–15).
- **Add Equipment:** type (weapon/armor), DK level, name and equipment level 1–15. The value is taken from a fixed price table (48, 225, 585 … 10350).

## Settings
| Setting | Description | Default |
|---|---|---|
| ahead | How far ahead equipment can be created (unused) | 5 |
| dk | Display DK titles (off reduces queries) | Yes |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| access | User has access to the editor | 0 |

## Hooks
- `superuser`: editor link and blocking of the core editors.

## Database & files
Reads and writes the core `weapons` and `armor` tables.

## Notes
- **The bulk edit is unreliable:** it runs `array_unique` on the posted attribute values, which shifts them against the item list, and it updates a row only when the name changed. Changing only the attack/defense value does nothing.
- Posted names and levels go into SQL unescaped (admin-only).
- Clicking Delete or Edit with nothing ticked passes `null` to `array_keys`, an error on PHP 8.
- The Main Editor lists only levels that have weapons. Levels with only armor are not shown.
