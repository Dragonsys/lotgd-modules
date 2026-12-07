# Talk Ramius

`talktoram.php` · **Category:** Graveyard Specials · **Version:** 2.0 · **Author:** Harry Balzitch

**Conversion status:** 🚧 Converted - Not Tested (Resurrection v1.1.0)

## What it does
A graveyard event: the dead player sits on a bench with Ramius, chats about politics, sports and religion, and gains
5 grave fights and 20 to 75 favor. There are no choices, no daily limit and no cost.

## Installing on Resurrection
1. Copy `talktoram.php` into the game's `modules/` folder.
2. Resurrection only installs modules on its bundled list. Add `'talktoram'` to `resurrection_bundled_modules()` and
   `'talktoram' => '2.0'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php`.
   A Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page, install the module, then activate it.

## Settings
None.

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Added the entry guard.
- Removed the closing `?>` at the end of the file.

## Limits on Resurrection
- The graveyard only runs events when the game's graveyard event chance is above 0.
- The text names "Ramius" directly; a server that renamed its death overlord (the `deathoverlord` setting) still
  sees "Ramius" here, as in 1.1.2.
- Favor is generous (resurrection costs 100 favor by default), as in the original.

## Original
The unconverted module and its documentation: [`modules/talktoram.php`](../../modules/talktoram.php),
[`docs/modules/talktoram.md`](../../docs/modules/talktoram.md).
