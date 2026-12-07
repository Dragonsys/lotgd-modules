# Garden Bench

`gardenbench.php` · **Category:** Gardens · **Version:** 2.0 · **Author:** Robert

**Conversion status:** 🚧 Converted - Not Tested (Resurrection v1.1.0)

## What it does
A flavour-only place in the gardens: "Sit on a bench" under "View" shows one random scene. Usually you sit and watch
something (boredom, a bee, children chasing a puppy, a butterfly; 20% each); otherwise you decide not to sit, because
monsters still roam the forest (10%) or because of bird droppings (10%). "Continue" returns to the gardens. No costs,
rewards or limits.

## Installing on Resurrection
1. Copy `gardenbench.php` into the game's `modules/` folder.
2. Resurrection only installs modules on its bundled list. Add `'gardenbench'` to `resurrection_bundled_modules()` and
   `'gardenbench' => '2.0'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php`.
   A Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page, install the module, then activate it.

## Settings
None.

## Changes from the original
- Version raised from 1.1 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Added the entry guard.
- Removed the closing `?>` at the end of the file.
- Nothing else needed changing: the page only shows text, so it stays a plain GET page.

## Limits on Resurrection
None known.

## Original
The unconverted module and its documentation: [`modules/gardenbench.php`](../../modules/gardenbench.php),
[`docs/modules/gardenbench.md`](../../docs/modules/gardenbench.md).
