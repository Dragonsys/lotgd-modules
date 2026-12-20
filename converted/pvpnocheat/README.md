# PvP NoCheat

`pvpnocheat.php` · **Category:** PVP · **Version:** 2.0.1 · **Author:** Daniel Kalchev

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
Hides PvP targets that share the attacker's browser ID (the `uniqueid` cookie) or last IP address, so players cannot farm
their own second characters. When such "clones" sleep in the attacker's town, a line tells how many ("You see 2 clones of
yourself sleeping here, sharing your ID."), and the count is written to the debug log.

## Installing on Resurrection
1. Unzip `pvpnocheat.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `pvpnocheat.php` in `modules/` and this README in `docs/pvpnocheat/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `pvpnocheat` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'pvpnocheat'` to `resurrection_bundled_modules()` and
   `'pvpnocheat' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Default |
|---|---|---|
| sameid | Hide players with the same ID | 1 |
| sameidmsg | The line shown for same-ID players (`%s` is the count) | `You see %s clones of yourself sleeping here, sharing your ID.` |
| showsameidmsg | Show that line | 1 |
| sameip | Hide players with the same IP address | 1 |
| sameipmsg | The line shown for same-IP players (`%s` is the count) | `You see %s clones of yourself sleeping here, sharing your IP.` |
| showsameipmsg | Show that line | 1 |

## Changes from the original
- Version raised from 1.3 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/pvpnocheat/pvpnocheat.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard.
- One database query (with bound values) finds the matches for all targets; the original asked once per target. The query
  only answers "same ID" and "same address" for each target, so no ID or address is ever shown to a player.
- An empty ID or address never counts as "the same", so players whose cookie or address is not recorded are not hidden by accident.
- The module also answers the game's `pvpadjust` hook, which the game asks when an attack starts. A clone is refused even
  from a PvP page or form made earlier, and nothing is changed.
- Fixed misspelled count variables and the missing braces around the IP debug log line, so the two counts and their log lines are right (the original wrote the IP line on every visit).
- The line is built with a plain replacement of `%s` by the count, so a stray `%` in the setting text cannot cause an error.
- Replaced `each()` (removed in PHP 8) with `foreach`.

## Limits on Resurrection
- Players on a shared network (a school, a family, a mobile network) share an IP address and are hidden from each other while
  "Hide same IP players" is on; switch that setting off for such a game. The count line is shown to them too (`showsameipmsg` turns it off).
- Only the game's PvP page uses the hooks.

## Original
The unconverted module and its documentation: [`classic-lotgd/pvpnocheat.php`](../../classic-lotgd/pvpnocheat.php),
[`docs/modules/pvpnocheat.md`](../../docs/modules/pvpnocheat.md).
