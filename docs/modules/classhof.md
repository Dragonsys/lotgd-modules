# Class Hall of Fame

`classic-lotgd/classhof.php` · **Category:** AW-Specialties · **Version:** 1.02+bw · **Author:** Aelia, with DaveS, modifications by blarg
**Requires:** None (useful only with a specialty module that supports the `classhof` hooks)
**Source:** lotgd-archivist/blargmedia_lotgd (modules)

## Summary
Adds a "Class HoF" page to the Hall of Fame listing the highest-ranked players of each class specialty. Specialty modules supply the data; in this repo only `specialtydrunkenmaster` does.

## Resurrection compatibility
**Not planned for conversion.** The converted `addahof` already does this and ranks any numeric preference.

## What it does
- Hall of Fame: "Class HoF" nav under "Warrior Rankings".
- The Class HoF page lists a nav for each specialty that registers via the `classhof` hook, or says no modules offer one.
- Choosing a class shows "Most Powerful <class>s In The Land": rank, name and level, ordered by the specialty's `<levelname>points` pref, `pp` per page with page navs. The viewing player's row is highlighted.

## Settings
| Setting | Description | Default |
|---|---|---|
| pp | Players per page | 25 |

## Player preferences
None.

## Hooks
- `footer-hof`: "Class HoF" nav.

Provides hooks `classhof` (specialties add their nav and set `any`) and `classhofspec` (a specialty fills `modulename`, `levelname`, `classname`, `ccode` for the requested `spec`).

## Database & files
Reads `module_userprefs` and `accounts`.

## Notes
- The total count uses the `<levelname>` pref but the list is ordered by `<levelname>points`; with a specialty whose two prefs differ in who has a non-zero value, page counts and rows can disagree.
- `bgccode` in the table tag is a typo for `bgcolor` (harmless).
- See also `drunkenhof`, a standalone copy for the Drunken Master specialty.
