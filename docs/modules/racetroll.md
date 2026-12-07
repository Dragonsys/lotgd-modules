# Race - Troll

`modules/racetroll.php` · **Category:** Races · **Version:** 1.0 · **Author:** Eric Stevens
**Requires:** None (city features need `cities`)

> **Bundled with Resurrection v1.1.0.** [Legend of the Green Dragon Resurrection](https://git.dragonroost.org/Dragonsys/legend-of-the-green-dragon-resurrection) ships its own modified copy of this module under the same version number, reworked for PHP 8.4 and its security rules. On a Resurrection server, use that copy, not this file. A fresh Resurrection install activates it by default.

## Summary
The core Troll player race. Trolls get an attack bonus and (with `cities`) their own swamp village, Glukmoore.

## What it does
- **Race choice:** always offered. Sets the `cities` home city to the troll village; new characters start there.
- **Combat buff "Trollish Strength"** (each new day, permanent, also in PvP and training): attack raised by about 1 + floor(level/5) points.
- When attacked in PvP or viewed via `adjuststats`, Trolls get +1+floor(level/5) attack.
- **Mine:** `minedeathchance`% (default 90) chance to die in the mine.
- **Village (with `cities`):** swamp description, clock/calendar text, nav names ("Barshem Gud", "Da Gud Stuff", "Eatz n' Such", "Da Infoz"), own chat section `village-Troll`; registered as a location, forest location and in moderation. Travel navs as for other race cities.
- On uninstall, players in the village go to the main village and Trolls are reset to "unknown" race.

## Settings
| Setting | Description | Default |
|---|---|---|
| villagename | Name for the troll village | Glukmoore |
| minedeathchance | Chance for Trolls to die in the mine | 90 |

## Player preferences
None.

## Hooks
- `chooserace`, `setrace` — race selection and home city.
- `newday` — racial buff, fixes home city.
- `pvpadjust`, `adjuststats` — attack bonus seen by others.
- `raceminedeath` — mine death chance.
- `villagetext` — troll village text.
- `travel`, `validlocation`, `validforestloc`, `moderate` — city registration and travel.
- `changesetting` — follows a rename of the village.
- `racenames` — registers "Troll".

## Database & files
None. Uninstall and rename update `accounts` and `cities` home-city prefs.

## Notes
- Uninstall SQL uses village names without escaping; rename escapes them.
- No `racesave` message is set for the mine.
