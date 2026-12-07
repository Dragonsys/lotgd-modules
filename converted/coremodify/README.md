# Core Modification

`coremodify.php` · **Category:** Administrative · **Version:** 4.0 · **Author:** DaveS

**Conversion status:** 🚧 Converted - Not Tested (Resurrection v1.1.0)

## What it does
Adds a notice at the top of the About page's module list (`about.php?op=listmodules`) saying which core files the
server has modified, as a courtesy for licence disclosure. It prints the `wording` text, then the `coremodify` list
centred in green. There is no player interaction.

## Installing on Resurrection
1. Copy `coremodify.php` into the game's `modules/` folder.
2. Resurrection only installs modules on its bundled list. Add `'coremodify'` to `resurrection_bundled_modules()` and
   `'coremodify' => '4.0'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php`.
   A Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page, install the module, then activate it.

## Settings
| Setting | Description | Default |
|---|---|---|
| wording | Announcement shown on the modules listing page (text, up to 255 characters) | The following core modules have been modified. Please  contact the site administrator if you wish copies or to review the modifications: |
| coremodify | Which core files have been modified (text, up to 255 characters) | commentary.php, motd.php |

## Changes from the original
- Version raised from 3.0 to 4.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Added the entry guard and removed the closing `?>`.

## Limits on Resurrection
- The default list ("commentary.php, motd.php") is only an example; change it to match your server or blank it.

## Original
The unconverted module and its documentation: [`modules/coremodify.php`](../../modules/coremodify.php),
[`docs/modules/coremodify.md`](../../docs/modules/coremodify.md).
