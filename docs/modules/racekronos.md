# Race - Kronos

`classic-lotgd/racekronos.php` · **Category:** Races · **Version:** 1.0 · **Author:** Jigain To'lerean
**Requires:** None (the village needs `cities`)
**Source:** Races__racekronos.zip from dragonprime-reborn.ca

## Summary
A defensive race (modelled on the core Troll/Dwarf pattern) from a war-ruined brimstone city, Athanasius. Kronos get extra defense that scales with level.

## Resurrection compatibility
**Incompatible with Resurrection v1.1.0**, so it is not planned for conversion. New day would fail for anyone who picked this race. `racekronos` adds the race by setting `accounts.race` through `chooserace`/`setrace`, but Resurrection only accepts Human, Elf, Dwarf and Troll: `resurrection_newday_validate()` throws "Invalid bundled identity" for the rest (`lib/newday_daily.php:96-97`, Resurrection v1.1.0 source).

## What it does
- **Race choice:** always offered. Sets the `cities` home city; brand-new characters are moved there.
- **New day:** permanent "Kronos Barrier" buff, `+1 + floor(level/5)` defense (PvP and training).
- **Stats:** the same `+1 + floor(level/5)` defense is also added through `adjuststats`, and to a Kronos defender in PvP (`pvpadjust`).
- **Mine:** `minedeathchance`% (default 90).
- **Character stats:** "Race: Kronos".
- **Village (with `cities`):** ruined-city text, "lost souls" clock, calendar, "whispers" say line, navs renamed "Brimstone Gateway", "Ancient Castle", "The Square", "Cave Atruim"; chat section `village-Kronos` (moderation label "Ruins of ...").
- **Travel:** standard safer/more dangerous and superuser travel links.
- Uninstall moves residents to the capital and resets Kronos to "unknown".

## Settings
| Setting | Description | Default |
|---|---|---|
| villagename | Name for the kronos village | Athanasius |
| minedeathchance | Chance for Kronos to die in the mine (0-100) | 90 |

## Player preferences
None.

## Hooks
- `chooserace`, `setrace` — selection and home city.
- `newday` — defense buff.
- `adjuststats`, `pvpadjust` — level-based defense.
- `charstats`, `raceminedeath`, `racenames`.
- `villagetext`, `travel`, `validlocation`, `validforestloc`, `moderate`, `changesetting` — the village.

## Database & files
No tables.

## Notes
- The calendar schema is misspelled `modules-racekronos`, so that line uses a different translation namespace.
- Uninstall SQL and travel URLs use the village name unescaped/unencoded (rename SQL is escaped).
