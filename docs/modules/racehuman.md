# Race - Human

`modules/racehuman.php` · **Category:** Races · **Version:** 1.0 · **Author:** Eric Stevens
**Requires:** None (city features need `cities`; `racecat` requires this module)

> **Bundled with Resurrection v1.1.0.** [Legend of the Green Dragon Resurrection](https://git.dragonroost.org/Dragonsys/legend-of-the-green-dragon-resurrection) ships its own modified copy of this module under the same version number, reworked for PHP 8.4 and its security rules. On a Resurrection server, use that copy, not this file. A fresh Resurrection install activates it by default.

## Summary
The core Human player race. Humans get extra forest fights every day and (with `cities`) their own village, Romar, with a themed stable.

## What it does
- **Race choice:** always offered. Sets the `cities` home city to the human village; new characters start there.
- **Bonus:** +`bonus` forest fights (default 2, range 1–3) every new day, listed in the day's turn breakdown.
- **Mine:** `minedeathchance`% (default 90) chance to die in the mine.
- **Village (with `cities`):** "City of Men" description, sundial clock, own chat section `village-Human`; registered as a location, forest location and in moderation. Travel navs as for other race cities.
- **Bertold's Bestiary:** in the human village the stables are re-themed (text only; Bertold does not sell feed). The village is registered as a stable location.
- On uninstall, players in the village go to the main village and Humans are reset to "unknown" race.

## Settings
| Setting | Description | Default |
|---|---|---|
| villagename | Name for the human village | Romar |
| minedeathchance | Chance for Humans to die in the mine | 90 |
| bonus | Extra forest fights for humans (1–3) | 2 |

## Player preferences
None.

## Hooks
- `chooserace`, `setrace` — race selection and home city.
- `newday` — adds the extra turns.
- `raceminedeath` — mine death chance.
- `villagetext` — human village text; unblocks the stables.
- `stabletext`, `stablelocs` — stable theme and location.
- `travel`, `validlocation`, `validforestloc`, `moderate` — city registration and travel.
- `changesetting` — follows a rename of the village.
- `racenames` — registers "Human".

## Database & files
None. Uninstall and rename update `accounts` and `cities` home-city prefs.

## Notes
- `$bonus==1?$one:$bonus==2?$two:$three` is an unparenthesised nested ternary: with `bonus` = 1 it prints "two", and PHP 8 rejects this syntax (fatal error).
- The new-day message always says "fights" (plural).
- Uninstall SQL uses village names without escaping.
