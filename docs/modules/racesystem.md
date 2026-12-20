# Race System

`classic-lotgd/racesystem.php` · **Category:** Races · **Version:** 1.0 · **Author:** Oliver Brendel
**Requires:** None declared (uses cities, alignment, calendar if active; built for Shinobi Legends)
**Source:** lotgd-archivist/1.x_modules (shinobi_legends)

## Summary
Shinobi Legends' all-in-one race and city module. Six Naruto-style "races" (Leaf, Mist, Sand, Rock, Lightning, Sound), each with its own village, village texts, racial buff and travel links, are defined in one data file instead of separate race modules. It is meant to be the only race module on the server.

## Resurrection compatibility
**Not planned for conversion.** Only matters with Cities (`cities`), which is not planned because the Villages module replaces it.

## What it does
- **Race choice**: lists each race with its description. Races can have DK, gem and alignment requirements; those not met appear under "Not Available" with the reason. The six bundled races have no requirements.
- **On choosing**: shows the race text, sets the cities module home city, and moves a brand-new character to that city. A new character also becomes the city's "newest resident".
- **New day racial buffs** (permanent, allowed in PvP and training):
  - Leaf (Konohagakure): defense buff, +2 strength. Extra defense via `adjuststats`/`pvpadjust`.
  - Mist (Kirigakure): defense buff, +2 dexterity. Extra defense as Leaf. Has its own stable ("Beasts", Bertold's Bestiary).
  - Sand (Sunagakure): +1 forest fight per day, +2 constitution.
  - Rock (Iwagakure): attack buff, +2 wisdom.
  - Lightning (Kumogakure), Sound (Otogakure): attack buff, +2 intelligence.
- **Villages**: each city gets its own description, clock, calendar, newest-player and nav-section texts, and commentary section. Sunagakure's text shows a random temperature, cold around Christmas and 110–150 °F otherwise.
- **Travel**: replaces the cities travel list. From the capital, all cities are under "Safer Travel"; elsewhere they are under "More Dangerous Travel". Superusers with SU_EDIT_USERS get extra superuser travel links (`su=1`). If the `count-travels` hook reports no free travels, the player is told they are too tired.
- **Mine death**: meant to use `minedeathchance` for everyone (see Notes).
- `runmodule.php?module=racesystem&op=ale`: an untested dwarf "Great Kegs of Ale" page, not linked anywhere.
- Renaming `worldname` updates the location and home city of everyone in the old city.
- Uninstall moves every account to the capital and is meant to reset all races.

## Settings
| Setting | Description | Default |
|---|---|---|
| worldname | Name for the city in the outside world | Konoha Gakure |
| minedeathchance | Chance for all folks to die in the mine (0–100) | 15 |

## Player preferences
**prefs-drinks** (per drink):
| Preference | Description | Default |
|---|---|---|
| servedincity | Is this drink served in the outside world? | No |

## Hooks
- `chooserace`, `setrace`: race list and selection.
- `newday` (priority INT_MAX, runs last): evaluates the race's `raceevalnewday` code (buffs, Sand's extra turn).
- `pvpadjust`, `adjuststats`: evaluate per-race stat adjustments.
- `racenames`: registers all race names.
- `raceminedeath`: mine death chance.
- `villagetext`: per-city village texts.
- `travel`: travel navs (replaces cities' own list).
- `validlocation`, `validforestloc`: register the race cities.
- `scrylocation`, `moderate`: commentary sections per city.
- `stabletext`, `stablelocs`: stable texts and stable locations for races with `mounts`.
- `changesetting`: handles renaming `worldname`.
- `creatureencounter`, `village`, `drinks-text`, `drinks-check`: registered, but there are no handlers for them.

## Database & files
- Race data: `modules/racesystem/races.php` (edit this to change races, cities and texts; its code strings are `eval`'d). Stable texts: `modules/racesystem/sand.php`.
- Updates `accounts.location`/`race` and the cities module's `homecity` prefs on rename and uninstall.

## Notes
- **Shinobi Legends dependencies:** uses `modules/alignment/func.php` when alignment is active. The repo has a different file at that path; this module expects the Shinobi Legends version (`is_evil()`, `is_good()`, `is_chaotic()`, `is_lawful()`, `is_trueneutral()`, `is_demneutral()`, `is_alneutral()`). The `count-travels` and `travel-notravelpossible` hooks and the `adjuststats` behaviour come from Shinobi Legends' cities module and core.
- `races.php` does `require_once("sand.php")`. PHP searches the include path (normally the game root) first and only then the including file's folder, so the bundled `modules/racesystem/sand.php` is used only when there is no `sand.php` in the game root.
- Uninstall's race reset SQL is missing its closing quote (`SET race='<unknown>`), so it fails, and only the location reset runs.
- `raceminedeath` compares against an undefined `$race`, so the custom mine death chance effectively never applies.
- Lightning's village text fills its second placeholder with the Sound village name (`$sound`) instead of `$lightning`.
- Rock and Sound share colour code `` `L ``. The `travel` hook uses an undefined `$city` before its loop (harmless). `stablelocs` has a duplicate case label.
- `racesystem_getraces()` re-includes `races.php` on every hook call, which re-runs the random temperature roll each time.
