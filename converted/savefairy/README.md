# Save Fairy

`savefairy.php` · **Category:** Forest Specials · **Version:** 2.0 · **Author:** Robert, converted by Arune

**Conversion status:** 🚧 Converted - Not Tested (Resurrection v1.1.0)

## What it does
A tiny forest event: the player hears a squeal, finds a fairy caught in a spider's web and frees her. She sprinkles
the player with pixie dust, giving 1 charm. Text only, no choices.

## Installing on Resurrection
1. Copy `savefairy.php` into the game's `modules/` folder.
2. Resurrection only installs modules on its bundled list. Add `'savefairy'` to `resurrection_bundled_modules()` and
   `'savefairy' => '2.0'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php`.
   A Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page, install the module, then activate it.

## Settings
None.

## Changes from the original
- Version raised from 1.4 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Added the entry guard; removed the closing `?>`.
- Removed the `<br>` from the author text (author text is shown escaped); it reads "Robert, converted by Arune".

## Limits on Resurrection
None known. (Weight 100 with a sure charm point makes charm easy to farm; consider a lower event weight.)

## Original
The unconverted module and its documentation: [`modules/savefairy.php`](../../modules/savefairy.php),
[`docs/modules/savefairy.md`](../../docs/modules/savefairy.md).
