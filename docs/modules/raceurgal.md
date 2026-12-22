# Race - Urgal

`classic-lotgd/raceurgal.php` · **Category:** Races · **Version:** 1.01 · **Author:** Fiend Race: Jonathan Newton, edited by Matthew Crouse
**Requires:** None (`cities` optional for the village)
**Source:** Races__raceurgal0.zip from dragonprime-reborn.ca

## Summary
A player race based on the Urgals of the Inheritance books, with its own fire-and-brimstone village (Orthiad). Urgals get a small defence bonus. It is an edit of an older "Fiend" race module and still carries some leftovers from it.

## Resurrection compatibility
**Incompatible with Resurrection v1.1.0**, so it is not planned for conversion. New day would fail for anyone who picked this race. `raceurgal` adds the race by setting `accounts.race` through `chooserace`/`setrace`, but Resurrection only accepts Human, Elf, Dwarf and Troll: `resurrection_newday_validate()` throws "Invalid bundled identity" for the rest (`lib/newday_daily.php:96-97`, Resurrection v1.1.0 source).

## What it does
- Offered on the race choice screen to players with at least `mindk` dragon kills (default 0). On choosing, home city is set to the Urgal village; new characters become its newest resident.
- **Combat buff "Urgal Awareness"** (every new day, permanent, PvP and training): defence increased by about 1+floor(level/5).
- **PvP:** an Urgal defender gets +1 defence.
- **Mine:** `minedeathchance`% (default 15) death chance (no custom save message).
- **Village** (`villagename`, default Orthiad) with `cities`: travel links from the capital/other cities, superuser link, custom text and clock, renamed navs ("Fire and Brimstone", "Fields of Death", "Hells Bells", "The Brimstone Inn"), and its own commentary section `village-Urgal`. Also registered as a valid forest location.
- Character stats show Race. Registers "Urgal" with `racenames`.
- Uninstall moves residents to the capital and resets Urgals' race.

## Settings
| Setting | Description | Default |
|---|---|---|
| villagename | Name for the Urgal village | Orthiad |
| minedeathchance | Chance for Urgal to die in the mine | 15 |
| mindk | DKs needed before the race is available | 0 |

## Player preferences
None.

## Hooks
- `chooserace`, `setrace` — race option and home city.
- `newday` — defence buff.
- `villagetext`, `travel`, `validlocation`, `validforestloc`, `moderate`, `changesetting` — the village.
- `charstats` — Race line.
- `raceminedeath` — mine death chance.
- `racenames` — registers the race.
- `pvpadjust` — +1 defence for Urgal defenders.

## Database & files
No tables. Updates `accounts` (location, race) and `module_userprefs` (cities homecity).

## Notes
- Install runs `UPDATE commentary SET section='village-Fiend' WHERE section='village-Pythirian'`, a leftover from the Fiend race that has nothing to do with Urgals and moves another module's commentary if that section exists.
- `changesetting` does not check which module's setting changed, so renaming any module's `villagename` also triggers this module's location update (same old/new values, mostly a harmless duplicate).
- Uninstall checks the current session for race `urgal` (lowercase), so the admin doing the uninstall is not reset in-session.
- `$lzrd` reads a non-existent `$session['user']['Urgal Awareness']` field and is unused.
- The chooserace code also registers a stray `newday.php?setrace=Fiend` link.
