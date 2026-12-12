# Punji Stakes

`punjistakes.php` · **Category:** Forest Specials · **Version:** 2.0 · **Author:** Peter Corcoran

**Conversion status:** 🚧 Converted - Not Tested (Resurrection Enhanced)

## What it does
A harsh forest trap with no choices. 1 time in 6 the player walks into old punji stakes and dies, losing all gold on
hand and 10% of their experience (with a news line). 4 times in 6 the stakes hit but miss the heart, and the player
loses a random number of hitpoints. 1 time in 6 they notice the stakes and walk around them.

## Installing on Resurrection
1. Copy `punjistakes.php` into the game's `modules/` folder.
2. Resurrection only installs modules on its bundled list. Add `'punjistakes'` to `resurrection_bundled_modules()` and
   `'punjistakes' => '2.0'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php`.
   A Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page, install the module, then activate it.

## Settings
None.

## Changes from the original
- Version raised from 1.2 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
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
The unconverted module and its documentation: [`modules/punjistakes.php`](../../modules/punjistakes.php),
[`docs/modules/punjistakes.md`](../../docs/modules/punjistakes.md).
