# PVP Immunity

`pvpimmunity.php` · **Category:** PVP · **Version:** 2.0.1 · **Author:** JT Traub

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
Lets players opt out of player-versus-player fighting with a "Willing to engage in PvP?" option on an options page linked from their Preferences
page. Unwilling players are removed from everyone's PvP target list, and the village "Slay Other Players" link and the
inn's "Who's upstairs?" link are hidden from them. The choice can be changed only once per dragon kill: changing it, or
attacking someone in PvP, locks it until the next dragon kill. Willing, unlocked players are warned before their first
attack that it locks them in.

## Installing on Resurrection
1. Unzip `pvpimmunity.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `pvpimmunity.php` in `modules/` and this README in `docs/pvpimmunity/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `pvpimmunity` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'pvpimmunity'` to `resurrection_bundled_modules()` and
   `'pvpimmunity' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php`
   instead. That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
Player preferences:

| Preference | Description | Default |
|---|---|---|
| locked | Is this player blocked from changing their immunity status? (bool) | 1 |
| willing | Willing to engage in PvP? (bool, the player sets it on the options page) | 1 |

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/pvpimmunity/pvpimmunity.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard and dropped the closing `?>`.
- **Player options page.** Resurrection's Preferences page refuses every module preference a player posts, so while
  this module was active nobody could save Preferences. The player preference lost its `check_` prefix
  (`check_willing` → `willing`) and moved to the module's own page, `runmodule.php?module=pvpimmunity&op=options`: a POST form with a one-use
  action token, linked as "PvP immunity" under "Module Options" on Preferences. Installing or reinstalling the module
  moves each player's stored value to the new name.
  The `checkuserpref` and `notifyuserprefchange` hooks are gone with the Preferences field: while the choice is
  locked the page shows it read-only, and changing it locks it until the next dragon kill, as before.

## Limits on Resurrection
- The `heidi-end` hook never fires: it belongs to the Heidi module, which Resurrection does not have. The registration
  is kept because it is harmless; the blue-candle blocking and Heidi's remarks simply never happen.
- Because `locked` defaults to 1, players who existed before the module was installed cannot change the option until
  their next dragon kill (as in 1.1.2). New characters start unlocked.
- Hiding the links does not stop an unwilling player from opening `pvp.php` by typing the address (as in 1.1.2); they
  are still never shown as a target to others.

## Original
The unconverted module and its documentation: [`classic-lotgd/pvpimmunity.php`](../../classic-lotgd/pvpimmunity.php),
[`docs/modules/pvpimmunity.md`](../../docs/modules/pvpimmunity.md).
