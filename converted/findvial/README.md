# Find Vial

`findvial.php` · **Category:** Forest Specials · **Version:** 2.0.1 · **Author:** Ozental Gimwald

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A forest event: the player spots a glowing bottle by the roadside and chooses to quaff it, pick it up, kick it away,
examine it or leave it. Each choice has small random rewards or penalties (hitpoints, charm, forest fights, gold, a
gem, experience); examining it depends on the player's race (Dwarf, Elf, Human or Troll).

## Installing on Resurrection
1. Unzip `findvial.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `findvial.php` in `modules/` and this README in `docs/findvial/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `findvial` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'findvial'` to `resurrection_bundled_modules()` and
   `'findvial' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
None.

## Changes from the original
- Version raised from 1.4 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/findvial/findvial.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard; dropped the closing `?>`; line endings normalised to LF.
- The hitpoints lost or gained by quaffing are cast to integers (`round()` returns a float).
- **Behaviour change (bug fix):** the "kick it away, find a gem" outcome did not clear the event, so the player was
  left on the vial with no way on, and returning to the forest showed the vial again for another free choice (another
  gem). It now ends the event like every other outcome.

## Limits on Resurrection
- The `travel` event registration (chance 100) is kept but never fires: travel events belong to the Cities module,
  which Resurrection does not have. It is harmless.
- As in the original, a player with 1 hitpoint who quaffs and loses is left at 0 hitpoints (the "below 0" guard never
  triggers). This does not crash; it is kept as it was.
- The race checks know only the four races Resurrection ships (Dwarf, Elf, Human, Troll); any other race gets the
  "nothing happens" text.

## Original
The unconverted module and its documentation: [`classic-lotgd/findvial.php`](../../classic-lotgd/findvial.php),
[`docs/modules/findvial.md`](../../docs/modules/findvial.md).
