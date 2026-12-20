# Guiniveres Smile

`smile.php` · **Category:** Forest Specials · **Version:** 2.0.1 · **Author:** Robert - Converted By: Arune

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A one-page forest event: the player steps aside for a lady on horseback (`who` of `where`), who smiles and seems to
admire the player's armor. The player gains 1 charm. No choices.

## Installing on Resurrection
1. Copy `smile.php` into the game's `modules/` folder.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `smile` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'smile'` to `resurrection_bundled_modules()` and
   `'smile' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead. That
   skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Type | Description | Default |
|---|---|---|---|
| who | text | Name of the (female) traveller | `` `!Lady Guinivere `` |
| where | text | Her city | Camelot |

No player preferences.

## Changes from the original
- Version raised from 1.2 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/smile/smile.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard; removed the closing `?>`.
- The `who` setting's label held a comma ("Name of person, must be Female! ,"), so its type read as "must be Female!",
  which Resurrection's settings editor refuses (the module could not be configured). The label is now "Name of person -
  must be Female!" with the plain text type, as 1.1.2 showed it.

## Limits on Resurrection
None known.

## Original
The unconverted module and its documentation: [`classic-lotgd/smile.php`](../../classic-lotgd/smile.php),
[`docs/modules/smile.md`](../../docs/modules/smile.md).
