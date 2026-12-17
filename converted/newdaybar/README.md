# New Day Bar

`newdaybar.php` · **Category:** Stat Display · **Version:** 2.0 · **Author:** Joshua Ecklund

**Conversion status:** 🚧 Converted - Not Tested (Resurrection Enhanced)

## What it does
Adds a "Next day" line under Personal Info in the character stats: the real time left until the next game day as
"Hh MMm SSs", a small bar showing how much of the current game day remains, or both. With both settings off it reads
"hidden".

## Installing on Resurrection
1. Copy `newdaybar.php` into the game's `modules/` folder.
2. Resurrection only installs modules on its bundled list. Add `'newdaybar'` to `resurrection_bundled_modules()` and
   `'newdaybar' => '2.0'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php`.
   A Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page, install the module, then activate it.

## Settings
| Setting | Meaning | Default |
|---|---|---|
| `showtime` | Show time to new day | Yes |
| `showbar` | Show time as a bar | Yes |

## Changes from the original
- Version raised from 1.2 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Added the entry guard and removed the closing `?>`.
- The bar was an inline-styled `<table>` (`style=`, `bgcolor` are refused by the Content Security Policy); it is now the
  game's own bar classes (`rz-statbar-track` and `rz-statbar-fill rz-fill-N`, as the character panel's bars), in the
  same green-by-default look the panel gives its bars. No inline style, no script.
- The countdown was formatted by running `date()` over the number of seconds, which is only right when PHP's time zone
  is UTC and wraps at 24 hours; the hours, minutes and seconds are now worked out directly (a full day reads "24h 00m 00s").
- The percentage is not worked out when the game day length is 0 (division by zero); removed unused variables.

## Limits on Resurrection
- The bar has the game's single bar colour. The page does not refresh by itself, so the countdown is the time when the
  page was drawn.

## Original
The unconverted module and its documentation: [`modules/newdaybar.php`](../../modules/newdaybar.php),
[`docs/modules/newdaybar.md`](../../docs/modules/newdaybar.md).
