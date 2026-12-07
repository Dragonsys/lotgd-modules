# The RSP gnome

`rspgnome.php` · **Category:** Forest Specials · **Version:** 1.0 · **Author:** Markus Wienhoefer

**Conversion status:** 🚧 Converted - Not Tested (Resurrection v1.1.0)

## What it does
A forest special event: a three-armed gnome challenges the player to rock-paper-scissors. The first side to two
points wins (ties score nothing) and the gnome picks at random. Winning pays `e_rand(1,3)` × level × 10 gold; losing
costs the same amount, capped at the gold on hand.

## Installing on Resurrection
1. Copy `rspgnome.php` into the game's `modules/` folder.
2. Resurrection only installs modules on its bundled list. Add `'rspgnome'` to `resurrection_bundled_modules()` and
   `'rspgnome' => '1.0'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php`.
   A Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page, install the module, then activate it.

## Settings
No settings.

| Preference | Type | Description | Default |
|---|---|---|---|
| playerpoints | int | Player's score in the current match | 0 |
| gnomepoints | int | Gnome's score in the current match | 0 |

## Changes from the original
- Version raised from 0.9 to 1.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Added the entry guard; removed the closing `?>`.
- The two score preferences are read as integers (a preference is a string, and `'' + 1` is a TypeError in PHP 8).
- The gold won or lost is cast to an integer.

## Limits on Resurrection
None known. The event's choices stay GET links, as the bundled events' do.

## Original
The unconverted module and its documentation: [`modules/rspgnome.php`](../../modules/rspgnome.php),
[`docs/modules/rspgnome.md`](../../docs/modules/rspgnome.md).
