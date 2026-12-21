# Punji Stakes

`punjistakes.php` · **Category:** Forest Specials · **Version:** 2.0.1 · **Author:** Peter Corcoran

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A harsh forest trap with no choices. 1 time in 6 the player walks into old punji stakes and dies, losing all gold on
hand and 10% of their experience (with a news line). 4 times in 6 the stakes hit but miss the heart, and the player
loses a random number of hitpoints. 1 time in 6 they notice the stakes and walk around them.

## Installing on Resurrection
1. Unzip `punjistakes.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `punjistakes.php` in `modules/` and this README in `docs/punjistakes/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `punjistakes` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'punjistakes'` to `resurrection_bundled_modules()` and
   `'punjistakes' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
None.

## Changes from the original
- Version raised from 1.2 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/punjistakes/punjistakes.zip>), and the trap's two rolls use the game's `e_rand()` instead of PHP's `rand()` (same ranges and odds). Nothing else changed from the tested 2.0.
- Added the entry guard; dropped the closing `?>` at the end of the file.
- **The death.** It is the event's own death, as in the original and as the bundled Glowing Stream event kills:
  `alive` off, hitpoints 0, all gold on hand lost, 10% experience lost, a "Daily News" link (which takes the dead
  player on to the Shades) and a news line. Two fixes: the experience loss is rounded to a whole number (a float in
  an integer column is a PHP 8 deprecation, fatal here), and the event now ends (`specialinc` cleared). 1.1.2 left
  `specialinc` set after the death because the page has a nav, so the event stayed pending for the dead player.
- **The hitpoint loss leaves at least 1 hitpoint.** The original took 1 to all of the player's hitpoints, so it
  could leave them alive at 0 hitpoints (the doc's Notes), a state in which Resurrection's forest refuses every
  search. The loss is now at most current hitpoints - 1, which matches the text ("it misses your heart"). With 1
  hitpoint the player loses nothing.

## Limits on Resurrection
- The event is very punishing: chance 100 and a 1-in-6 death, as in the original. Consider lowering its chance in the
  module's event settings.
- The death is the module's own, not the forest's: it does not go through `forestdefeat()` (no "slain in the forest
  by" news line, and the experience loss is the fixed 10% of the original, not the game's `forestexploss` setting).
- The `travel` event (chance 100) is kept registered but never fires: travel events belong to the Cities module, which
  Resurrection does not have.

## Original
The unconverted module and its documentation: [`classic-lotgd/punjistakes.php`](../../classic-lotgd/punjistakes.php),
[`docs/modules/punjistakes.md`](../../docs/modules/punjistakes.md).
