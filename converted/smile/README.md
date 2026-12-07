# Guiniveres Smile

`smile.php` · **Category:** Forest Specials · **Version:** 2.0 · **Author:** Robert - Converted By: Arune

**Conversion status:** 🚧 Converted - Not Tested (Resurrection v1.1.0)

## What it does
A one-page forest event: the player steps aside for a lady on horseback (`who` of `where`), who smiles and seems to
admire the player's armor. The player gains 1 charm. No choices.

## Installing on Resurrection
1. Copy `smile.php` into the game's `modules/` folder.
2. Resurrection only installs modules on its bundled list. Add `'smile'` to `resurrection_bundled_modules()` and
   `'smile' => '2.0'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php`.
   A Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page, install the module, then activate it.

## Settings
| Setting | Type | Description | Default |
|---|---|---|---|
| who | text | Name of the (female) traveller | `` `!Lady Guinivere `` |
| where | text | Her city | Camelot |

No player preferences.

## Changes from the original
- Version raised from 1.2 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Added the entry guard; removed the closing `?>`.
- The `who` setting's label held a comma ("Name of person, must be Female! ,"), so its type read as "must be Female!",
  which Resurrection's settings editor refuses (the module could not be configured). The label is now "Name of person -
  must be Female!" with the plain text type, as 1.1.2 showed it.

## Limits on Resurrection
None known.

## Original
The unconverted module and its documentation: [`modules/smile.php`](../../modules/smile.php),
[`docs/modules/smile.md`](../../docs/modules/smile.md).
