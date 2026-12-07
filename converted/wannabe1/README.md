# Wannabe Knight 1

`wannabe1.php` · **Category:** Forest Specials · **Version:** 2.0 · **Author:** Robert

**Conversion status:** 🚧 Converted - Not Tested (Resurrection v1.1.0)

## What it does
A one-screen forest event with no choices: a "Wannabe Knight" attacks with his battle axe, the player's armor
protects them, and they fight him off until he runs away. The player gains 2% of their current experience.
(Wannabe Knight II is the follow-up event.)

## Installing on Resurrection
1. Copy `wannabe1.php` into the game's `modules/` folder.
2. Resurrection only installs modules on its bundled list. Add `'wannabe1'` to `resurrection_bundled_modules()` and
   `'wannabe1' => '2.0'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php`.
   A Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page, install the module, then activate it.

## Settings
None.

## Changes from the original
- Version raised from 1.1 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Added the entry guard.
- Removed the closing `?>` at the end of the file.
- The experience gained is cast to an integer after rounding (`round()` returns a float).
- The experience line began with `` ` ^ `` (a stray space), which printed as text; it is now `` `^ `` (yellow).

## Limits on Resurrection
None known. As in the original, a formatting typo (`` ` ^ ``) leaves the experience line uncoloured, and the event
sets `alive` to true, which changes nothing in the forest.

## Original
The unconverted module and its documentation: [`modules/wannabe1.php`](../../modules/wannabe1.php),
[`docs/modules/wannabe1.md`](../../docs/modules/wannabe1.md).
