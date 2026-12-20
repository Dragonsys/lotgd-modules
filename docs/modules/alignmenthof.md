# Alignment for HoF

`classic-lotgd/alignmenthof.php` · **Category:** General · **Version:** 1.1 · **Author:** danbi
**Requires:** None (reads Alignment Core prefs)
**Source:** alignmenthof0.zip from dragonprime-reborn.ca

## Summary
Adds a Hall of Fame page that ranks players by their Alignment Core value, most good first.

## What it does
- "Warriors Alignment" under "Warrior Rankings" in the Hall of Fame.
- Lists players by their `alignment` pref (descending), `pp` per page, with page navs.

## Settings
| Setting | Description | Default |
|---|---|---|
| pp | Rows per page | 25 |

## Player preferences
None.

## Hooks
- `footer-hof`: adds the link.

## Database & files
Reads `module_userprefs` and `accounts`.

## Notes
- The row count counts every `alignment` module pref, not just the `alignment` setting, so the page navigation can be off.
- Players still at the default "none" sort as 0.
