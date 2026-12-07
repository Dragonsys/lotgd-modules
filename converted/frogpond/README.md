# Frog Pond

`frogpond.php` · **Category:** Gardens · **Version:** 2.0 · **Author:** Robert

**Conversion status:** 🚧 Converted - Not Tested (Resurrection v1.1.0)

## What it does
A flavour-only place in the gardens: a **Frog Pond** link under "View" shows one of five short random scenes (frogs on
lily pads, a feeling of calm, tadpoles, a fairy, children catching tadpoles), each equally likely, then "Continue"
returns to the gardens. No costs, rewards or limits.

## Installing on Resurrection
1. Copy `frogpond.php` into the game's `modules/` folder.
2. Resurrection only installs modules on its bundled list. Add `'frogpond'` to `resurrection_bundled_modules()` and
   `'frogpond' => '2.0'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php`.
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
The unconverted module and its documentation: [`modules/frogpond.php`](../../modules/frogpond.php),
[`docs/modules/frogpond.md`](../../docs/modules/frogpond.md).
