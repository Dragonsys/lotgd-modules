# the Tablet

`tablet.php` · **Category:** Gardens · **Version:** 2.0 · **Author:** Robert

**Conversion status:** 🚧 Converted - Not Tested (Resurrection v1.1.0)

## What it does
Flavour only: "the Tablet" under "View" in the gardens shows a memorial stone tablet dedicated to the fallen heroes of a
city (the `village` setting) who died to the Green Dragon, with a link back to the gardens. No game effects.

## Installing on Resurrection
1. Copy `tablet.php` into the game's `modules/` folder.
2. Resurrection only installs modules on its bundled list. Add `'tablet'` to `resurrection_bundled_modules()` and
   `'tablet' => '2.0'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php`.
   A Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page, install the module, then activate it.

## Settings
| Setting | Type | Description | Default |
|---|---|---|---|
| village | string | What is the name of city the tablet is dedicated to? | the game's village name (`villagename`) |

No player preferences.

## Changes from the original
- Version raised from 1.1 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Added the entry guard.
- Removed the closing `?>` at the end of the file.
- The `village` setting's type was `location` (a select of the Cities module's places), which Resurrection does not
  support and which would make the module unconfigurable. It is now a plain `string` (text box) with the same default.
- The setting is read as a string before it is printed.

## Limits on Resurrection
- The `village` setting is free text now, not a list of places; type the city name. As before, it does not follow a
  later rename of the village.

## Original
The unconverted module and its documentation: [`modules/tablet.php`](../../modules/tablet.php),
[`docs/modules/tablet.md`](../../docs/modules/tablet.md).
