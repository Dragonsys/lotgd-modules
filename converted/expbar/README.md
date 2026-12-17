# Experience Bar

`expbar.php` · **Category:** Stat Display · **Version:** 2.0 · **Author:** JT Traub, based on idea by Dan Van Dyke

**Conversion status:** 🚧 Converted - Not Tested (Resurrection Enhanced)

## What it does
Changes the Experience line of the character stats: it can show the current experience number, the experience needed
for the next level after it ("1000/3515"), or hide both. In 1.1.2 it also drew a small bar toward the next level.
Resurrection's own character panel already draws that bar (and says when the player is ready to challenge the master),
so the module now only sets the number beside it.

## Installing on Resurrection
1. Copy `expbar.php` into the game's `modules/` folder.
2. Resurrection only installs modules on its bundled list. Add `'expbar'` to `resurrection_bundled_modules()` and
   `'expbar' => '2.0'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php`.
   A Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page, install the module, then activate it.

## Settings
| Setting | Meaning | Default |
|---|---|---|
| `showexpnumber` | Show current experience number | Yes |
| `shownextgoal` | Show the exp needed for next level (only if current exp is shown) | No |
| `showbar` | Show the experience toward next level as a bar | Yes |

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Added the entry guard and removed the closing `?>`; removed the HTML (`<br>`) from the author text.
- Removed the inline-styled `<table>` bar (`style=`, `bgcolor` are refused by the Content Security Policy) and the bar
  maths that fed it. The experience bar is drawn by the game's own panel from the player's experience, which keeps its
  fill.
- The old bar maths compared the experience with the temporary-stat note appended (a string such as `100 (90+10)`),
  which is a warning or a TypeError on PHP 8; the module no longer does arithmetic on that text.
- The stat row is read with `getcharstat_value()` (the old `getcharstat()` reads an undefined array key when the row is
  missing), and the level and dragon kills are cast to integers.
- With the number shown and the goal off, the value ends in a colour reset (`` `0 ``): without it the value is identical
  to the game's own and the panel draws its "number / goal" text instead of the number alone.

## Limits on Resurrection
- The `showbar` setting no longer has an effect on its own: Resurrection's panel always draws the experience bar. With
  both the number and the bar settings off the line reads "hidden" next to the bar, as before; with the number off and
  the bar on the line shows the bar alone.
- The blue bar colour at "ready to level" is not reproduced; the panel's "You are ready to challenge your master" line
  says the same.

## Original
The unconverted module and its documentation: [`modules/expbar.php`](../../modules/expbar.php),
[`docs/modules/expbar.md`](../../docs/modules/expbar.md).
