# Find Potion

`findpotion.php` · **Category:** Forest Specials · **Version:** 2.0.1 · **Author:** Peter Corcoran

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A forest event: the player trips over a small bottle and may leave it or pick it up and drink it. Drinking succeeds
about 1 time in 3 up to 25 dragon kills (less often above that) for +2 charm; otherwise the player loses half their
current hitpoints.

## Installing on Resurrection
1. Unzip `findpotion.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `findpotion.php` in `modules/` and this README in `docs/findpotion/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `findpotion` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'findpotion'` to `resurrection_bundled_modules()` and
   `'findpotion' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
None.

## Changes from the original
- Version raised from 1.1 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/findpotion/findpotion.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard.
- The hitpoint loss is cast to an integer (`round()` returns a float).

## Limits on Resurrection
- The `travel` event (chance 100) never fires: it belongs to the Cities module, which Resurrection does not have.
  The registration is kept because it is harmless. Only the forest event (chance 20) runs, so on Resurrection this
  event is seen much less often than on a 1.1.2 server with Cities.
- As in the original, the "below 0 becomes 1" guard never triggers: a player with 1 HP loses 1 and is left alive at
  0 HP (the forest then refuses to start a fight until they heal).

## Original
The unconverted module and its documentation: [`classic-lotgd/findpotion.php`](../../classic-lotgd/findpotion.php),
[`docs/modules/findpotion.md`](../../docs/modules/findpotion.md).
