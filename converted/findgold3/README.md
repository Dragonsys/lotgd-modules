# Find Gold III

`findgold3.php` · **Category:** Forest Specials · **Version:** 2.0 · **Author:** Robert, based on Eric Stevens Findgold

**Conversion status:** 🚧 Converted - Not Tested (Resurrection v1.1.0)

## What it does
An additional (not replacement) find-gold forest event: the player finds between level × `mingold` and level ×
`maxgold` gold, shown with one of twelve flavour texts, mostly small rewards for helping someone (escorting a lost
boy, scaring off a bandit, teaching a farm boy and so on). Logged in the debug log.

## Installing on Resurrection
1. Copy `findgold3.php` into the game's `modules/` folder.
2. Resurrection only installs modules on its bundled list. Add `'findgold3'` to `resurrection_bundled_modules()` and
   `'findgold3' => '2.0'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php`.
   A Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page, install the module, then activate it.

## Settings
| Setting | Type | Description | Default |
|---|---|---|---|
| mingold | range 0–50 | Minimum gold to find (multiplied by level) | 10 |
| maxgold | range 20–150 | Maximum gold to find (multiplied by level) | 50 |

No player preferences.

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Added the entry guard.
- Removed the `<br>` from the author text (author text is shown escaped); it reads "Robert, based on ...".
- The settings are read as integers, and the gold found is cast to an integer (`e_rand()` can return a float).

## Limits on Resurrection
- The `travel` event (chance 20) never fires: it belongs to the Cities module, which Resurrection does not have. The
  registration is kept because it is harmless; only the forest event runs.
- It runs alongside the bundled `findgold` (or `findgold2`), so players find gold more often (as intended).

## Original
The unconverted module and its documentation: [`modules/findgold3.php`](../../modules/findgold3.php),
[`docs/modules/findgold3.md`](../../docs/modules/findgold3.md).
