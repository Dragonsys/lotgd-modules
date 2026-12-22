# Race - gefallener Engel

`classic-lotgd/racegefallenerEngel.php` · **Category:** Spezialrassen · **Version:** 1.0 · **Author:** Haku
**Requires:** None (village needs `cities`)
**Source:** Races__racegefallenrEngel.zip from dragonprime-reborn.ca

## Summary
A German "fallen angel" race with its own village, Glorfindal (a copy of the Elf village text). Its daily buff roughly doubles both attack and defense, which is far stronger than any core race. Unrelated to `racefallenangel` despite the name.

## Resurrection compatibility
**Incompatible with Resurrection v1.1.0**, so it is not planned for conversion. Picking this race would lock a player out of the new day. `chooserace`/`setrace` store a race that is not one of the four bundled ones in `accounts.race`, and `resurrection_newday_validate()` (`lib/newday_daily.php:96-97` in the Resurrection v1.1.0 source) throws "Invalid bundled identity" for every race but Human, Elf, Dwarf and Troll.

## What it does
- **Race choice:** always offered (no DK requirement). With `cities`, home city becomes Glorfindal; new characters (age 0) are moved there.
- **Combat buff "Engelsinne"** (each new day, permanent, PvP and training): `defmod` = 2 + (1+floor(level/5))/defense and `atkmod` = 2 + (1+floor(level/5))/defense — i.e. about double attack and double defense.
- **PvP:** when attacked, +2+floor(level/5) attack and defense.
- **Mine:** `minedeathchance`% (90).
- **Village (with `cities`):** German forest-city text (copied from the Elf village), fairy clock and calendar, navs "Honor Avenue", "Mercantile", "Towering Halls", chat section `village-gefallener Engel`; travel navs, valid location/forest location, moderation.
- The setrace text claims immunity to vampire races; there is no code for that.

## Settings
| Setting | Description | Default |
|---|---|---|
| villagename | Name for the village | Glorfindal |
| minedeathchance | Chance to die in the mine | 90 |

## Player preferences
None.

## Hooks
- `chooserace`, `setrace` — offer and home city.
- `newday` — attack/defense buff, fixes home city.
- `pvpadjust` — PvP attack/defense bonus.
- `raceminedeath` — mine death chance.
- `villagetext`, `travel`, `validlocation`, `validforestloc`, `moderate`, `changesetting` — village.
- `charstats`, `racenames` — race display.

## Database & files
None. Uninstall/rename update `accounts` and `cities` prefs (not escaped).

## Notes
- **Balance:** the buff formulas start at 2 instead of 1, doubling attack and defense; `atkmod` also divides by `<defense>` instead of `<attack>`.
- The buff's schema is given as a bare array value (`"module-racegefallenerEngel"` with no `schema` key).
- Race name has a space and lowercase "g" ("gefallener Engel"); it goes unencoded into the `setrace` URL and the chat section name.
- Calendar schema typo `modules-racegefallenerEngel`.
