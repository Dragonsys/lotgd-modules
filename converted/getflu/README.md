# Get Flu

`getflu.php` · **Category:** Forest Specials · **Version:** 2.0.1 · **Author:** MR Zone, modified by MarcTheSlayer

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A contagious illness. Players can catch the flu in the forest, which gives a small attack and defence penalty for
several game days; a player who already has it may be cured by a box of tissues or feel a little better. The flu
spreads to clan members at the new day and between players in PvP, and a cured player is immune for a few days. A
Hall of Fame page lists everyone who has the flu.

## Installing on Resurrection
1. Copy `getflu.php` into the game's `modules/` folder.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `getflu` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'getflu'` to `resurrection_bundled_modules()` and
   `'getflu' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Type | Default |
|---|---|---|---|
| fluchance | Chance to get the Flu | range 20-100, step 5 | 20 |
| fluclanchance | Chance to get the Flu from another clan member | range 0-100, step 10 | 20 |
| dayssafe | Safe from catching the Flu again for this many new days | int | 5 |
| buffname | Name of the Flu buff | text | `` `@Flu Sickness `` |
| elast | Number of days the Flu lasts | range 1-6 | 3 |
| defeffect | Defence multiplier while ill | floatrange 0.8-0.99 | 0.95 |
| atkeffect | Attack multiplier while ill | floatrange 0.8-0.99 | 0.98 |
| trainapply | Flu affects users when fighting masters | bool | 1 |
| pvpapply | Flu affects users in PvP | bool | 1 |

| Preference | Description | Type | Default |
|---|---|---|---|
| hasflu | Has the Flu | bool | 0 |
| fludays | Days the Flu has left | int | 0 |
| dayssafe | Days left this player is immune | int | 0 |

## Changes from the original
- Version raised from 1.2d to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/getflu/getflu.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard; dropped the closing `?>` at the end of the file.
- **SQL.** The clan query put the clan id into the SQL text, and both queries compared the pref value with a bare
  number; every value is now a bound parameter. The clan query had `AND acctid <> $clanid` (an account id compared
  with the clan id), where it meant to leave out the player; it now leaves out the player's account id. The result is
  the same (the player is known not to have the flu there).
- **Hall of Fame page.** The table's `bgcolor` attribute (refused by the Content Security Policy) is replaced by the
  game's `resurrection_presentation('grid-fit')` class; the translated header and "Everyone is healthy!" texts are
  escaped with `htmlspecialchars()`. The page only shows data (a GET), as before.
- The flu buff is built by one helper, `getflu_buff()`, instead of being written out four times. Its values are the
  same, but the multipliers are numbers and the PvP/training flags 0 or 1 (they were the settings' text).
- Prefs and settings are cast to integers before comparisons and arithmetic (`get_module_pref()` returns text; on
  PHP 8 an empty `fludays` would never equal 0, so a player whose pref was missing would never recover). Every
  `get_module_pref()`/`set_module_pref()`/`get_module_setting()` names the module.
- The flu buff's `atkmod`/`defmod` are read as numbers (with a default) before the tissues improve them.
- `pvpwin`/`pvploss`: the victim's account id and name are read with defaults, and nothing happens without an id.
- `increment_module_pref('dayssafe', -1)` takes a number instead of the text `'-1'`.
- Removed the colour code from the author (it is shown as plain text).

## Limits on Resurrection
- The `travel` event registration (chance 25) is kept but never fires: travel events belong to the Cities module,
  which Resurrection does not have.
- When the PvP defender gives the attacker the flu, the system mail "You gave X the Flu" goes to the defender with
  the defender's own name in it; this is the original's behaviour, kept as written.
- In-game system mail (`systemmail()`) is used for the PvP infection notice, as in the original; it is the game's own
  mail, not email.
- The forest event chance (80) is high, as in the original.
- Worth a live test: the `newday` buff and clan spread, the PvP hooks (they run inside the PvP fight's save), and the
  Hall of Fame page (link "The Flu" under "Illnesses").

## Original
The unconverted module and its documentation: [`modules/getflu.php`](../../modules/getflu.php),
[`docs/modules/getflu.md`](../../docs/modules/getflu.md).
