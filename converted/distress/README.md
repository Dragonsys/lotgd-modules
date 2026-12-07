# Damsel In Distress

`distress.php` · **Category:** Forest Specials · **Version:** 2.0 · **Author:** Joe Naylor and Matt Clift

**Conversion status:** 🚧 Converted - Not Tested (Resurrection v1.1.0)

## What it does
A forest event: the player finds a dead messenger carrying a plea for help and may storm Wyvern Keep, Castle Slaag or
Draco's Dungeon to rescue a princess (or a prince, for female characters), or ignore it. The castle is flavour only;
a 1-10 roll decides the result: a rescue with a random reward (gems, gold, +10% experience, charm, or a forest fight
and a full heal), a lonely troll, an old hag, a clumsy fop, death, a retreat with most hit points lost, or a fine of
all gold on hand.

## Installing on Resurrection
1. Copy `distress.php` into the game's `modules/` folder.
2. Resurrection only installs modules on its bundled list. Add `'distress'` to `resurrection_bundled_modules()` and
   `'distress' => '2.0'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php`.
   A Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page, install the module, then activate it.

## Settings
None.

## Changes from the original
- Version raised from 1.1 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Added the entry guard.
- Dropped the closing `?>` at the end of the file.
- Added a `default` to the castle `switch`, so an `op` other than 1, 2, 3 or `no` (only possible from a hand-made
  address) uses Wyvern Keep instead of reading an undefined `$loc` (a warning, fatal on Resurrection).
- Cast the experience gain and the reduced hit points to integers after `round()` (PHP 8 float-to-int deprecation).

## Limits on Resurrection
- None known. The choices stay GET links, as the bundled random events' do.

## Original
The unconverted module and its documentation: [`modules/distress.php`](../../modules/distress.php),
[`docs/modules/distress.md`](../../docs/modules/distress.md).
