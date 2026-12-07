# Configure Starting Equipment

`configstartingeq.php` · **Category:** General · **Version:** 2.0 · **Author:** Torne

**Conversion status:** 🚧 Converted - Not Tested (Resurrection v1.1.0)

## What it does
Lets the admin change the names of the starting weapon and armor from the usual Fists and T-Shirt. New characters get
the configured names, and so do players after a dragon kill. Only the names change; attack, defence and values stay as
the core sets them. The original was released under CC BY-NC-SA 2.5; this conversion is released under CC BY-NC-SA 4.0.

## Installing on Resurrection
1. Copy `configstartingeq.php` into the game's `modules/` folder.
2. Resurrection only installs modules on its bundled list. Add `'configstartingeq'` to `resurrection_bundled_modules()` and
   `'configstartingeq' => '2.0'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php`.
   A Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page, install the module, then activate it.

## Settings
| Setting | Description | Default |
|---|---|---|
| startingweapon | Weapon to start a new character with (up to 50 characters) | Fists |
| startingarmor | Armor to start a new character with (up to 50 characters) | T-Shirt |

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Added the entry guard.
- The new-character update binds the names and the account id as parameters (they were pasted into the SQL with
  `addslashes()`).
- The two settings are now `string,50` (they had no type): the weapon and armor columns hold 50 characters, and
  strict MariaDB refuses a longer name. The code also cuts a stored name to 50 characters.

## Limits on Resurrection
None known.

## Original
The unconverted module and its documentation: [`modules/configstartingeq.php`](../../modules/configstartingeq.php),
[`docs/modules/configstartingeq.md`](../../docs/modules/configstartingeq.md).
