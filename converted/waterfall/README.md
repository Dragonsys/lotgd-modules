# Waterfall

`waterfall.php` · **Category:** Forest Specials · **Version:** 2.0 · **Author:** Kevin Kilgore with help from Jake Taft

**Conversion status:** 🚧 Converted - Not Tested (Resurrection v1.1.0)

## What it does
A forest event: a hidden trail leads to a waterfall. Following it, the player may get lost (lose a forest fight),
find a ledge behind the falls (1–2 gems; or slip and lose 25% of their hitpoints and 15% of their gold; or, 1 in 9,
fall to their death and lose all gold), or drink from the falls (heal to full; 1 in 6 also +1 maximum hitpoint; or
fall ill and lose a forest fight). The extra maximum hitpoints are kept across dragon kills if `carrydk` is on.

## Installing on Resurrection
1. Copy `waterfall.php` into the game's `modules/` folder.
2. Resurrection only installs modules on its bundled list. Add `'waterfall'` to `resurrection_bundled_modules()` and
   `'waterfall' => '2.0'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php`.
   A Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page, install the module, then activate it.

## Settings
| Setting | Type | Description | Default |
|---|---|---|---|
| carrydk | bool | Do max hitpoints gained carry across DKs? | Yes |

| Preference | Type | Description | Default |
|---|---|---|---|
| extrahps | int | How many extra hitpoints has the user gained? | (none, read as 0) |

## Changes from the original
- Version raised from 1.1 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Added the entry guard.
- Removed the closing `?>` at the end of the file.
- The `extrahps` preference is read as an integer in the `hprecalc` hook and when it is raised (it has no default, so
  it can be empty, and `''` in arithmetic throws in PHP 8).
- The hitpoints and gold lost on the ledge are cast to integers after rounding (`round()` returns a float).

## Limits on Resurrection
- The drink text checks the `globalhp` module's `carrydk` setting when that module is active. Resurrection does not
  have `globalhp`, so the check is simply false; nothing breaks.

## Original
The unconverted module and its documentation: [`modules/waterfall.php`](../../modules/waterfall.php),
[`docs/modules/waterfall.md`](../../docs/modules/waterfall.md).
