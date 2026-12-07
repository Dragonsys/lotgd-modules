# Samurai

`samurai.php` · **Category:** Forest Specials · **Version:** 2.0 · **Author:** Harry B and Kenny Chu

**Conversion status:** 🚧 Converted - Not Tested (Resurrection v1.1.0)

## What it does
A forest event where the player meets a Samurai practising his sword skills. Below level 15 the player spends all
remaining turns helping him and gains a full level (+1 level, +1 attack, +1 defense, +10 maximum hitpoints, +500
experience). At level 15 or higher the player trains the Samurai instead and is paid 500-5000 gold.

## Installing on Resurrection
1. Copy `samurai.php` into the game's `modules/` folder.
2. Resurrection only installs modules on its bundled list. Add `'samurai'` to `resurrection_bundled_modules()` and
   `'samurai' => '2.0'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php`.
   A Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page, install the module, then activate it.

## Settings
None.

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Added the entry guard; removed the closing `?>`.

## Limits on Resurrection
- None known for running. Balance is unchanged and generous: the free level skips the master fight, can repeat each
  time the event fires, and the event weight is 100. Consider a lower weight in the module's event settings.

## Original
The unconverted module and its documentation: [`modules/samurai.php`](../../modules/samurai.php),
[`docs/modules/samurai.md`](../../docs/modules/samurai.md).
