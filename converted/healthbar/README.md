# Health Bar

`healthbar.php` · **Category:** Stat Display · **Version:** 2.0 · **Author:** JT Traub

**Conversion status:** 🚧 Converted - Not Tested (Resurrection Enhanced)

## What it does
Changes the Hitpoints line of the character stats (Soulpoints while dead): the current number in a colour that follows
how full it is (green above 60%, yellow above 25%, red below; grey for the dead), optionally with "/max", or hidden. In
1.1.2 it also drew a small bar. Resurrection's own character panel already draws the hitpoints and soulpoints bar, so
the module now only sets the coloured number beside it.

## Installing on Resurrection
1. Copy `healthbar.php` into the game's `modules/` folder.
2. Resurrection only installs modules on its bundled list. Add `'healthbar'` to `resurrection_bundled_modules()` and
   `'healthbar' => '2.0'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php`.
   A Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page, install the module, then activate it.

## Settings
| Setting | Meaning | Default |
|---|---|---|
| `showcurrent` | Show current health number | Yes |
| `showmax` | Show max health (only if current is shown) | Yes |
| `showbar` | Show health level as a bar | Yes |

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Added the entry guard and removed the closing `?>`.
- Removed the inline-styled `<table>` bar (`style=`, `bgcolor` are refused by the Content Security Policy). The bar is
  drawn by the game's own panel, from the same numbers.
- Hitpoints, maximum and soulpoints are cast to integers, and the percentage is not worked out when the maximum is 0
  (division by zero on PHP 8); removed the unused `$hicode`, `$color` and `$nonpct`.

## Limits on Resurrection
- The `showbar` setting no longer has an effect on its own: Resurrection's panel always draws the bar. With the number
  and the bar settings both off the line reads "hidden" next to the bar, as before; with the number off and the bar on
  the line shows the bar alone.
- The bar's own colour (green, yellow, red) is not reproduced: the game's bar has one colour. The number carries the
  colour instead.

## Original
The unconverted module and its documentation: [`modules/healthbar.php`](../../modules/healthbar.php),
[`docs/modules/healthbar.md`](../../docs/modules/healthbar.md).
