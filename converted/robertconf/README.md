# Confections Shop

`robertconf.php` · **Category:** Village · **Version:** 2.0.1 · **Author:** Chris Vorndran, idea: Robert

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A candy shop run by Robert (the name is a setting). Each confection (a cookie, tart, pastry or sugarbomb, which changes
every game day) costs `cost` gold and heals 1 to `tophp` hitpoints, which can raise HP above the maximum. A player who
buys more than `max` in a day gets a tummy ache: a news line, a ban from the shop for `oust` days, and the hitpoints
gained that day are lost again at each new day of the ban.

## Installing on Resurrection
1. Copy `robertconf.php` into the game's `modules/` folder.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `robertconf` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'robertconf'` to `resurrection_bundled_modules()` and
   `'robertconf' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Type | Default |
|---|---|---|---|
| max | Confections a player may buy a day before the tummy ache | int | 10 |
| cost | Gold per confection | int | 10 |
| tophp | Most hitpoints one confection gives | int | 4 |
| who | Name of the owner (no colour codes) | text | Robert |
| oust | Game days of the ban after a tummy ache | range 1 to 10 | 2 |
| shoploc | Where the shop is (village name) | string, 25 | the village's name |
| cycle | Which confection is served (cookies, tarts, pastries, sugarbombs) | enum | 0 |

| Preference | Description | Type | Default |
|---|---|---|---|
| amnt | Confections bought today | int | 0 |
| totalhp | Hitpoints gained (to be lost if banned) | int | 0 |
| tummy | Does the player have a tummy ache | bool | 0 |
| daysleft | Days of the ban left | int | 0 |

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/robertconf/robertconf.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard; dropped the closing `?>`. `shoploc` was a `location` setting, which Resurrection refuses; it
  is now a `string` of 25 characters with the same default and follows a renamed village.
- **Buying is a POST.** The purchase link took the gold on a GET. It is now a button in a form with the game's one-use
  action token (scope `robertconf-buy`); "Purchase another" is the same kind of form. A bare GET, or a form sent twice,
  buys nothing. A form from before the day rolled over is refused (the daily count restarts at the new day), and the
  shop's front step starts a due new day first so the form is never one that is refused.
- The purchase runs in `resurrection_player_mutation()` with the module's preference rows locked and checks again
  that the player is not banned and has the gold. The hitpoints gained, the count, the gold and any tummy ache happen
  together.
- The "reaches for your gold" line had a quoting error; fixed.
- The line "you are now allowed to visit the candy shop once more" was printed to every player at every new day; it is
  now shown only to a player whose ban has just ended.
- The hitpoints lost to the ache at the new day are whole numbers and never take the player below 1.
- The daily `cycle` change (`newday-runonce`) reads and writes the setting explicitly instead of `increment_module_setting()`.
- Every `get_module_setting()`/`get_module_pref()`/`set_module_pref()` names the module.

## Limits on Resurrection
- The `cycle` moves along when the game's daily maintenance runs (`cron.php`, the `newday-runonce` hook).
- The gold price and `tophp` are read at the page; a price changed between the page and the press makes the form stale
  (refused, nothing taken).

## Original
The unconverted module and its documentation: [`modules/robertconf.php`](../../modules/robertconf.php),
[`docs/modules/robertconf.md`](../../docs/modules/robertconf.md).
