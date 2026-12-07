# Restore Specialty

`restorespecialty.php` · **Category:** General · **Version:** 2.0 · **Author:** Chris Vorndran

**Conversion status:** 🚧 Converted - Not Tested (Resurrection v1.1.0)

## What it does
A repair tool for a damaged database. On each player's first new day after it is activated, it rewrites the skill
points of the player's specialty from their level: the specialty's `skill` becomes the player's level and its `uses`
becomes the level divided by 3, rounded up. Each player is processed once.

## Installing on Resurrection
1. Copy `restorespecialty.php` into the game's `modules/` folder.
2. Resurrection only installs modules on its bundled list. Add `'restorespecialty'` to `resurrection_bundled_modules()`
   and `'restorespecialty' => '2.0'` to `resurrection_bundled_module_versions()` in
   `lib/installer/bundled_modules.php`. A Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page, install the module, then activate it.

## Settings
| Preference | Description | Default |
|---|---|---|
| hasuser | This player's specialty has been fixed up | No |

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Added the entry guard; dropped the closing `?>`.
- The specialty lookup uses `?? ''`, so a player whose specialty no module claims raises no undefined-key warning.
- **Behaviour change:** for such a player the original wrote the `skill` and `uses` preferences under an empty module
  name (listed in the doc's Notes); Resurrection refuses an empty module name and the new day would fail, so nothing is
  written for that player (they are still marked as done).
- The level is read as an integer and `uses` is stored as an integer.

## Limits on Resurrection
- It overwrites whatever skill the player had: enable it only when the data really is damaged, then deactivate it.
- It finds the specialty through the `specialtymodules` hook, which the three bundled specialty modules (Dark Arts,
  Mystical Powers, Thievery) answer.

## Original
The unconverted module and its documentation: [`modules/restorespecialty.php`](../../modules/restorespecialty.php),
[`docs/modules/restorespecialty.md`](../../docs/modules/restorespecialty.md).
