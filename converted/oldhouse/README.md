# The Old House

`oldhouse.php` · **Category:** Village · **Version:** 2.0.1 · **Author:** Shannon Brown

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A Halloween haunted house in the tavern section of the village menu in the configured village. The player walks in and picks a room: the parlor, the kitchen, the corridor, or upstairs to the chamber's bureau or bed, or the study's chest or desk. Searching a room is a ten-sided roll: a gem, 100 gold (three chances in ten), meeting a staff member in a costume (hitpoints x1.05), chocolates (+1 charm), a dancing queen (-1 charm), a staff member jumping out (hitpoints x0.9), a decaying head (hitpoints x0.95) or an icy hand (hitpoints x0.9). A scare ends visits until the next new day.

## Installing on Resurrection
1. Copy `oldhouse.php` into the game's `modules/` folder.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `oldhouse` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'oldhouse'` to `resurrection_bundled_modules()` and
   `'oldhouse' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Default |
|---|---|---|
| oldhouseloc | Where the old house appears (village name) | the game's village name |
| visitsperday | Rooms a player may search each day (0 to 1000; 0 means none) | 5 |

Preferences: `scaretoday` (scared already today, 0) and `visitstoday` (rooms searched today, 0).

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/oldhouse/oldhouse.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard and dropped the closing tag.
- New setting `visitsperday` and preference `visitstoday`, because the original had no daily cap. Every search counts as one visit. Both reset at the new day.
- The `location` setting type is not supported, so `oldhouseloc` is a text setting that defaults to the village name. The `changesetting` hook still moves it when the village is renamed.
- The search of a room is now a POST form with an action token; the roll and its changes happen only on that form. A page opened by address, a stale form, a double press, a forged post and a form pressed after the day rolled over change nothing. The scare lock and the daily cap are checked again at that moment.
- Hitpoints are rounded to whole numbers, charm never goes below 0, and gold and gem finds are written to the debug log.
- The staff member's name comes from the `stafflist` module only when it is active, with a bound query (staff with a rank above 0). Otherwise it falls back to the barkeep or MightyE.
- The partner's name comes from the game's `get_partner()`.
- While a player is scared the room pages show the entrance instead, so a forged address cannot continue a visit.
- A stray bracket in the room table, which broke the page on PHP 8, is fixed.

## Limits on Resurrection
- The `stafflist` module is not part of Resurrection. The module works without it, with the fallback names above.

## Original
The unconverted module and its documentation: [`modules/oldhouse.php`](../../modules/oldhouse.php),
[`docs/modules/oldhouse.md`](../../docs/modules/oldhouse.md).
