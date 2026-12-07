# PVP Immunity

`pvpimmunity.php` · **Category:** PVP · **Version:** 2.0 · **Author:** JT Traub

**Conversion status:** 🚧 Converted - Not Tested (Resurrection v1.1.0)

## What it does
Lets players opt out of player-versus-player fighting with a "Willing to engage in PvP?" option on their Preferences
page. Unwilling players are removed from everyone's PvP target list, and the village "Slay Other Players" link and the
inn's "Who's upstairs?" link are hidden from them. The choice can be changed only once per dragon kill: changing it, or
attacking someone in PvP, locks it until the next dragon kill. Willing, unlocked players are warned before their first
attack that it locks them in.

## Installing on Resurrection
1. Copy `pvpimmunity.php` into the game's `modules/` folder.
2. Resurrection only installs modules on its bundled list. Add `'pvpimmunity'` to `resurrection_bundled_modules()` and
   `'pvpimmunity' => '2.0'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php`.
   A Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page, install the module, then activate it.

## Settings
Player preferences:

| Preference | Description | Default |
|---|---|---|
| locked | Is this player blocked from changing their immunity status? (bool) | 1 |
| check_willing | Willing to engage in PvP? (bool, the player sets it in Preferences) | 1 |

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Added the entry guard and dropped the closing `?>`.
- Nothing else needed changing.

## Limits on Resurrection
- The `heidi-end` hook never fires: it belongs to the Heidi module, which Resurrection does not have. The registration
  is kept because it is harmless; the blue-candle blocking and Heidi's remarks simply never happen.
- Because `locked` defaults to 1, players who existed before the module was installed cannot change the option until
  their next dragon kill (as in 1.1.2). New characters start unlocked.
- Hiding the links does not stop an unwilling player from opening `pvp.php` by typing the address (as in 1.1.2); they
  are still never shown as a target to others.

## Original
The unconverted module and its documentation: [`modules/pvpimmunity.php`](../../modules/pvpimmunity.php),
[`docs/modules/pvpimmunity.md`](../../docs/modules/pvpimmunity.md).
