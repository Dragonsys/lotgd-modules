# Bear HoF

`classic-lotgd/bearhof.php` · **Category:** Administrative · **Version:** 5.0 · **Author:** DaveS
**Requires:** None
**Source:** bearhof.zip from dragonprime-reborn.ca

## Summary
Adds a "Bear Slayers" ranking to the Hall of Fame. It only counts kills that other bear-related modules record; on its own it does nothing.

## Resurrection compatibility
**Not planned for conversion.** The converted `addahof` already does the same.

## What it does
- **Hall of Fame** ("Warrior Rankings" section): "Bear Slayers" lists players with at least one bear kill, highest first, 40 per page, with the viewer's row highlighted.
- Other modules record kills with `increment_module_pref("bearkills",1,"bearhof")` (instructions are in the file header).

## Settings
None.

## Player preferences
| Preference | Description | Default |
|---|---|---|
| bearkills | Number of bears killed | 0 |

## Hooks
- `footer-hof`: Hall of Fame nav.

## Database & files
Reads `module_userprefs` and `accounts`.

## Notes
- Paging is broken: `$total` (the row count) is overwritten with the translated column title before the "more than one page" check, so page links do not work correctly; the page link also uses an undefined `$op2`.
