# Clan Requirements

`clanrequirements.php` · **Category:** Clan · **Version:** 2.0 · **Author:** Oliver Brendel

**Conversion status:** 🚧 Converted - Not Tested (Resurrection v1.1.0)

## What it does
Requires a number of dragon kills before a player can found a clan. On the clan page of a player in no clan (no `op`,
or after withdrawing an application), a player with fewer than `mindks` dragon kills loses the "Apply for a New Clan"
link (`clan.php?op=new`), and the clan registrar explains how many dragon kills are needed.

## Installing on Resurrection
1. Copy `clanrequirements.php` into the game's `modules/` folder.
2. Resurrection only installs modules on its bundled list. Add `'clanrequirements'` to
   `resurrection_bundled_modules()` and `'clanrequirements' => '2.0'` to `resurrection_bundled_module_versions()` in
   `lib/installer/bundled_modules.php`.
   A Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page, install the module, then activate it.

## Settings
| Setting | Description | Default |
|---|---|---|
| mindks | How many dks do founders need (range 1-30) | 8 |

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Added the entry guard and dropped the closing `?>`.

## Limits on Resurrection
None known. Blocking the link is enough: Resurrection's forced navigation refuses a page that was not offered, so the
new-clan form cannot be reached by typing its address.

## Original
The unconverted module and its documentation: [`modules/clanrequirements.php`](../../modules/clanrequirements.php),
[`docs/modules/clanrequirements.md`](../../docs/modules/clanrequirements.md).
