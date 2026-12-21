# Find Gems II

`findgem2.php` · **Category:** Forest Specials · **Version:** 3.0.1 · **Author:** Robert, updated version of Eric Stevens Findgem

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A replacement for the core Find Gem forest event: the player finds one gem, shown with one of ten random flavour
texts (a pouch under a shrub, a sparkling stone, a wizard's stick, a corpse and so on). Logged in the debug log.

## Installing on Resurrection
1. Unzip `findgem2.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `findgem2.php` in `modules/` and this README in `docs/findgem2/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `findgem2` 3.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'findgem2'` to `resurrection_bundled_modules()` and
   `'findgem2' => '3.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it. It is meant to
   be used instead of the
   bundled `findgem` module; deactivate that one, or gem finds double.

## Settings
None.

## Changes from the original
- Version raised from 2.0 to 3.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 3.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/findgem2/findgem2.zip>). Nothing else changed from the tested 3.0.
- Added the entry guard.
- Removed the `<br>` from the author text (author text is shown escaped); it reads "Robert, updated version of ...".

## Limits on Resurrection
- The `travel` event (chance 20) never fires: it belongs to the Cities module, which Resurrection does not have. The
  registration is kept because it is harmless; only the forest event runs.
- Unlike the bundled `findgem`, this event is not one of Resurrection's secured events (no confirmation step); it
  gives its gem when it fires, as in 1.1.2.

## Original
The unconverted module and its documentation: [`classic-lotgd/findgem2.php`](../../classic-lotgd/findgem2.php),
[`docs/modules/findgem2.md`](../../docs/modules/findgem2.md).
