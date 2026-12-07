# Wannabe Knight II

`wannabe2.php` · **Category:** Forest Specials · **Version:** 2.0 · **Author:** Robert

**Conversion status:** 🚧 Converted - Not Tested (Resurrection v1.1.0)

## What it does
A forest event: the player fends off a Wannabe Knight and gains 2% experience straight away, then may return to the
forest or chase him. The chase costs a forest turn and has five equal outcomes: badly injured (lose 2 more turns, if
the player has them), fight him off (+2% experience), knocked down (hitpoints set to 2, lose 3% experience), killed
(lose 5% experience and all gold on hand, news line), or he apologises and pays level x 30–50 gold for silence.
No combat screen is involved; every outcome is told in text.

## Installing on Resurrection
1. Copy `wannabe2.php` into the game's `modules/` folder.
2. Resurrection only installs modules on its bundled list. Add `'wannabe2'` to `resurrection_bundled_modules()` and
   `'wannabe2' => '2.0'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php`.
   A Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page, install the module, then activate it.

## Settings
None.

## Changes from the original
- Version raised from 1.1 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Added the entry guard.
- Removed the closing `?>` at the end of the file.
- **Bug fix:** the chase took the turn with `$session[user][turns]--` (bare-word keys, a fatal error in PHP 8, so
  the chase could not run). The keys are now quoted, and the turn is only taken while the player has one left
  (strict MariaDB refuses a negative in the unsigned `turns` column; non-strict MySQL stored 0, so play is the same).
- **Bug fix that changes what the player sees:** in the "he apologises" outcome the message printed `$gold` before it
  was set (an undefined variable, fatal on Resurrection; in 1.1.2 the amount showed blank). The gold is now rolled
  first, so the message shows the amount. The gold given is unchanged.
- Each experience change (x 1.02, x 0.97, x 0.95) is rounded to an integer, as MySQL rounded the stored float, so
  no float reaches the integer column.

## Limits on Resurrection
None known.

## Original
The unconverted module and its documentation: [`modules/wannabe2.php`](../../modules/wannabe2.php),
[`docs/modules/wannabe2.md`](../../docs/modules/wannabe2.md).
