# Race - Elf

`modules/raceelf.php` · **Category:** Races · **Version:** 1.0 · **Author:** Eric Stevens
**Requires:** None (city features need `cities`)

> **Bundled with Resurrection v1.1.0.** [Legend of the Green Dragon Resurrection](https://git.dragonroost.org/Dragonsys/legend-of-the-green-dragon-resurrection) ships its own modified copy of this module under the same version number, reworked for PHP 8.4 and its security rules. On a Resurrection server, use that copy, not this file. A fresh Resurrection install activates it by default.

## Summary
The core Elf player race. Elves get a defence bonus and (with `cities`) their own forest village, Glorfindal, with a themed weapon shop.

## What it does
- **Race choice:** always offered. Sets the `cities` home city to the elven village; new characters start there.
- **Combat buff "Elvish Awareness"** (each new day, permanent, also in PvP and training): defence increased by about 1 + floor(level/5) points.
- When attacked in PvP or viewed via `adjuststats`, Elves get +1+floor(level/5) defence.
- **Mine:** `minedeathchance`% (default 90) chance to die in the mine.
- **Village (with `cities`):** custom description, fairy clock/calendar, nav names ("Honor Avenue", "Mercantile", "Towering Halls"), own chat section `village-Elf`; registered as a location, forest location and in moderation. Travel navs as for other race cities.
- **Gadriel's Weapons:** in the elven village the weapon shop is re-themed; elves get a friendly welcome, other races a cold one (prices and the 75% trade-in are unchanged).
- On uninstall, players in the village go to the main village and Elves are reset to "unknown" race.

## Settings
| Setting | Description | Default |
|---|---|---|
| villagename | Name for the elven village | Glorfindal |
| minedeathchance | Chance for Elves to die in the mine | 90 |

## Player preferences
None.

## Hooks
- `chooserace`, `setrace` — race selection and home city.
- `newday` — racial buff, fixes home city.
- `pvpadjust`, `adjuststats` — defence bonus seen by others.
- `raceminedeath` — mine death chance.
- `villagetext` — elven village text.
- `weaponstext` — re-themes the weapon shop.
- `travel`, `validlocation`, `validforestloc`, `moderate` — city registration and travel.
- `changesetting` — follows a rename of the village.
- `racenames` — registers "Elf".

## Database & files
None. Uninstall and rename update `accounts` and `cities` home-city prefs.

## Notes
- The calendar text uses translation schema `modules-raceelf` (typo for `module-raceelf`).
- Uninstall SQL uses village names without escaping; rename escapes them.
- No `racesave` message is set for the mine.
