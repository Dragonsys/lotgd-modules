# Extra Stats

`extrastats.php` · **Category:** User Interface · **Version:** 2.0 · **Author:** UnderDark

**Conversion status:** 🚧 Converted - Not Tested (Resurrection Enhanced)

## What it does
Adds three numbers to the character stats: "Weapon Damage" and "Armor Strength" under Equipment Info and
"Drunkenness" under Vital Info.

## Installing on Resurrection
1. Copy `extrastats.php` into the game's `modules/` folder.
2. Resurrection only installs modules on its bundled list. Add `'extrastats'` to `resurrection_bundled_modules()` and
   `'extrastats' => '2.0'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php`.
   A Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page, install the module, then activate it.

## Settings
None.

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Replaced the short open tag `<?` with `<?php` and added the entry guard; removed the tabs before it (sent as output).
- The array keys were bare words (`$session[user][weapondmg]`), a fatal error on PHP 8; they are quoted, cast to
  integers and default to 0 when missing.
- 1.1.2 read a `drunkenness` field of the account, which does not exist. The Drunkenness line now reads the drinks
  module's `drunkeness` preference, as the Stat Display Control Panel does (0 without the drinks module).
- The hook now acts only for `charstats`.

## Limits on Resurrection
- Overlaps the Stat Display Control Panel (`displaycp`), which can show a "Drunkeness" bar under Extra Info: with both
  on, the player sees extrastats' number under Vital Info and the bar under Extra Info. Different labels and sections,
  so neither replaces the other.

## Original
The unconverted module and its documentation: [`modules/extrastats.php`](../../modules/extrastats.php),
[`docs/modules/extrastats.md`](../../docs/modules/extrastats.md).
