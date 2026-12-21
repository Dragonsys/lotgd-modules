# Clan Requirements

`clanrequirements.php` · **Category:** Clan · **Version:** 2.0.1 · **Author:** Oliver Brendel

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
Requires a number of dragon kills before a player can found a clan. On the clan page of a player in no clan (no `op`,
or after withdrawing an application), a player with fewer than `mindks` dragon kills loses the "Apply for a New Clan"
link (`clan.php?op=new`), and the clan registrar explains how many dragon kills are needed.

## Installing on Resurrection
1. Unzip `clanrequirements.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `clanrequirements.php` in `modules/` and this README in `docs/clanrequirements/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `clanrequirements` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'clanrequirements'` to `resurrection_bundled_modules()` and
   `'clanrequirements' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Default |
|---|---|---|
| mindks | How many dks do founders need (range 1-30) | 8 |

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/clanrequirements/clanrequirements.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard and dropped the closing `?>`.

## Limits on Resurrection
None known. Blocking the link is enough: Resurrection's forced navigation refuses a page that was not offered, so the
new-clan form cannot be reached by typing its address.

## Original
The unconverted module and its documentation: [`classic-lotgd/clanrequirements.php`](../../classic-lotgd/clanrequirements.php),
[`docs/modules/clanrequirements.md`](../../docs/modules/clanrequirements.md).
