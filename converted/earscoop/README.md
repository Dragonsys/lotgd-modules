# Ear Scoop

`earscoop.php` · **Category:** Forest Specials · **Version:** 2.0 · **Author:** Harry B and Kenny Chu

**Conversion status:** 🚧 Converted - Not Tested (Resurrection v1.1.0)

## What it does
A forest event based on a Chinese fairy tale: a poor old woman offers her silver ear scoop for 10 gems. A player with
more than 10 gems pays and then either gains 250 forest fights (60%) or sells the scoop for 15 gems (40%). A player
without enough gems escorts her home instead and loses a forest fight. Giving her nothing costs a charm point.

## Installing on Resurrection
1. Copy `earscoop.php` into the game's `modules/` folder.
2. Resurrection only installs modules on its bundled list. Add `'earscoop'` to `resurrection_bundled_modules()` and
   `'earscoop' => '2.0'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php`.
   A Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page, install the module, then activate it.

## Settings
None.

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Added the entry guard.
- Dropped the closing `?>` at the end of the file.
- The forest fight lost escorting the woman home and the charm point lost by giving nothing keep `turns` and `charm` at 0 or more (`max(0, ...)`): both are unsigned and strict MariaDB refuses a negative value (1.1.2 on non-strict MySQL stored 0 too).

## Limits on Resurrection
- None known. Kept as in the original: the +250 forest fights reward is hard-coded (very generous), exactly 10 gems
  is not enough to pay (the check is `gems > 10`), and the "not enough gems" branch still costs a forest fight when the player has none left (turns now stay at 0).
  The choices stay GET links, as the bundled random events' do.

## Original
The unconverted module and its documentation: [`modules/earscoop.php`](../../modules/earscoop.php),
[`docs/modules/earscoop.md`](../../docs/modules/earscoop.md).
