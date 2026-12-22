# Class HoF - Drunken Master

`classic-lotgd/drunkenhof.php` · **Category:** AW-Specialties · **Version:** 1.02+bw · **Author:** Aelia, with DaveS, modified by Ben Wong
**Requires:** None declared (reads prefs of `specialtydrunkenmaster`)
**Source:** lotgd-archivist/lotgd_1.x (1.0.6+classic+jt+ext/modules)

## Summary
A Hall of Fame page ranking players of the Drunken Master specialty by their class level, shown as rank titles. A standalone variant of `classhof` hard-wired to `specialtydrunkenmaster`.

## Resurrection compatibility
**Not planned for conversion.** It is `classhof` hard-wired to the drunken master specialty, and `classhof` already covers it.

## What it does
- Hall of Fame: "Drunkeness" nav under "Warrior Rankings".
- The page "Followers Stumbling Down the Path of the Drunken Master" lists players with `dmlevel` > 0 from `specialtydrunkenmaster`, highest first, `pp` per page, with their rank name:
  - 1–5 Drunken Initiate, 6–17 Drunken Novice, 18–31 Drunken Adept, 32–47 Drunken Master, 48–99 Drunken Grand Master, 100+ Drunken Master Guru.
- The viewing player's row is highlighted.

## Settings
| Setting | Description | Default |
|---|---|---|
| pp | Players per page | 25 |

## Player preferences
None.

## Hooks
- `footer-hof`: "Drunkeness" nav.

## Database & files
Reads `module_userprefs` (module `specialtydrunkenmaster`, setting `dmlevel`) and `accounts`.

## Notes
- Overlaps with `classhof`, which also lists Drunken Masters when `specialtydrunkenmaster` is installed.
