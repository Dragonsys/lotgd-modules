# The Ice Castle

`icecastle.php` · **Category:** Village · **Version:** 2.0.1 · **Author:** Shannon Brown

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A winter attraction (shown as "The Ice Palace") in the tavern section of the village menu in the configured village. The player picks a route through coloured ice rooms. Every route ends in the same ten-sided roll: a gem, 100 gold, meeting a staff member in a snowman costume (hitpoints x1.05), mints (+1 charm), a dancing queen (-1 charm), a staff member jumping out (hitpoints x0.9), a candy cane (+1 forest fight, or +2 for players with 5 or fewer dragon kills), a slip near a polar bear (-1 forest fight and hitpoints x0.7) or an icy hand (hitpoints x0.9). A scare ends visits until the next new day.

## Installing on Resurrection
1. Copy `icecastle.php` into the game's `modules/` folder.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `icecastle` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'icecastle'` to `resurrection_bundled_modules()` and
   `'icecastle' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Default |
|---|---|---|
| icecastleloc | Where the castle appears (village name) | the game's village name |

Preference: `scaretoday` (scared already today, 0).

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/icecastle/icecastle.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard and dropped the closing tag.
- The `location` setting type is not supported, so `icecastleloc` is a text setting that defaults to the village name. The `changesetting` hook still moves it when the village is renamed.
- The last room of each route now shows its text and a "Look around" POST form with an action token; the roll and its changes happen only on that form. A page opened by address, a stale form, a double press, a forged post and a form pressed after the day rolled over change nothing. The roll is checked against the scare lock again at that moment.
- Hitpoints are rounded to whole numbers, charm and forest fights never go below 0, and gold and gem finds are written to the debug log.
- The staff member's name comes from the `stafflist` module only when it is active, with a bound query. Otherwise it falls back to the barkeep or MightyE.
- The costume (the `marquee` module's suits in the original) defaults to "snowman" when that module is absent.
- The partner's name comes from the game's `get_partner()`.
- While a player is scared the route pages show the entrance instead, so a forged address cannot continue a visit.

## Limits on Resurrection
- The `stafflist` and `marquee` modules are not part of Resurrection. The module works without them, with the fallback names above.
- There is no daily cap on good outcomes, as in the original.

## Original
The unconverted module and its documentation: [`modules/icecastle.php`](../../modules/icecastle.php),
[`docs/modules/icecastle.md`](../../docs/modules/icecastle.md).
