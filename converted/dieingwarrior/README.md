# Dieing Warrior

`dieingwarrior.php` · **Category:** Graveyard Specials · **Version:** 2.0 · **Author:** Robert

**Conversion status:** 🚧 Converted - Not Tested (Resurrection v1.1.0)

## What it does
A small graveyard event with no choices: a dying warrior begs for water. One time in three the player wets his lips
and the underworld lord, displeased by the mercy, takes away some favour; one time in six the player taunts him and
gains favour; otherwise nothing happens. The amount is random between `minfavor` and `maxfavor` (5-10 by default).

## Installing on Resurrection
1. Copy `dieingwarrior.php` into the game's `modules/` folder.
2. Resurrection only installs modules on its bundled list. Add `'dieingwarrior'` to `resurrection_bundled_modules()` and
   `'dieingwarrior' => '2.0'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php`.
   A Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page, install the module, then activate it.

## Settings
| Setting | Description | Type | Default |
|---|---|---|---|
| lordname | Name of the underworld Lord | string | Ramius |
| minfavor | Minimum favour to gain or lose | range 1-10 | 5 |
| maxfavor | Maximum favour to gain or lose | range 1-25 | 10 |

## Changes from the original
- Version raised from 1.2 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Added the entry guard.
- Dropped the closing `?>` at the end of the file.
- Cast the favour settings to integers before `e_rand()` (an empty string there is a TypeError in PHP 8), and the
  roll to an integer.
- Favour lost is kept at 0 or more (`deathpower` is unsigned; strict MariaDB refuses a negative value). This is what
  1.1.2 stored on non-strict MySQL; the message still names the full amount, as before.

## Limits on Resurrection
- As in the original, one line names "Ramius" instead of `lordname`.

## Original
The unconverted module and its documentation: [`modules/dieingwarrior.php`](../../modules/dieingwarrior.php),
[`docs/modules/dieingwarrior.md`](../../docs/modules/dieingwarrior.md).
