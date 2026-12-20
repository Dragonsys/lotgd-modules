# Core Blocknavs

`blockcorenavs.php` · **Category:** Administrative · **Version:** 2.0.1 · **Author:** Stephen Kise

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
Lets the admin hide nav links on every page by listing their addresses in a setting. On every page hit it calls
`blocknav()` for each comma-separated entry in the `block` setting (for example `lodge.php, pvp.php`), so links to
exactly those addresses are left out of the nav menu.

## Installing on Resurrection
1. Unzip `blockcorenavs.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `blockcorenavs.php` in `modules/` and this README in `docs/blockcorenavs/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `blockcorenavs` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'blockcorenavs'` to `resurrection_bundled_modules()` and
   `'blockcorenavs' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Default |
|---|---|---|
| block | Links to block (separate them with commas), such as `lodge.php,pvp.php` | empty |

## Changes from the original
- Version raised from 1.0.0 to 2.0.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/blockcorenavs/blockcorenavs.zip>). Nothing else changed from the tested 2.0.0.
- Added the entry guard.
- Renamed from `blockCoreNavs` to `blockcorenavs` (file `blockcorenavs.php`, functions `blockcorenavs_*`). Resurrection opens a module's settings page only when its name is all lower case (`resurrection_editor_module()` in `lib/typed_editor.php`), so under the old name the `block` setting could never be saved. A game that has the original installed must uninstall `blockCoreNavs` and remove `blockCoreNavs.php` (and its bundled-list entries) first: the database matches module names without regard to case, so installing `blockcorenavs` alongside it reuses the old row under its old name, and the settings page stays closed. Then install `blockcorenavs` and set `block` again.
- The setting is cast to text before `explode()`.
- The setting's label is now "Links to block (separate them with commas)" with an empty default. The original declared it as `Which links should we block?, textarea| Separate with commas!`: the space before `textarea` left the type unreadable, so Resurrection showed no settings form, and the hint text was stored as the default value.
- **Bug fix (doc Notes):** with a single entry the value was not trimmed, so a leading space stopped it matching. Every
  entry is now trimmed, single or not.
- Empty entries (an empty setting, or `a,,b`) are skipped: `blocknav('')` would also hide every nav line that has no
  link of its own.

## Limits on Resurrection
- `blocknav()` matches the whole link address; a page stays reachable through links with another query string.
- Blocking a link the game needs (such as `village.php`) can leave a player with no way out; choose the entries with
  care.
- Test in a live game: set `block` to `lodge.php`, open the village; the Hunter's Lodge link is gone.

## Original
The unconverted module and its documentation: [`classic-lotgd/blockCoreNavs.php`](../../classic-lotgd/blockCoreNavs.php),
[`docs/modules/blockcorenavs.md`](../../docs/modules/blockcorenavs.md).
