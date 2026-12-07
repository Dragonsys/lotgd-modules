# Mount DK and ID Display for Mount Editor

`mountdkdisplay.php` · **Category:** Mounts · **Version:** 2.0 · **Author:** Iori and Kickme

**Conversion status:** 🚧 Converted - Not Tested (Resurrection v1.1.0)

## What it does
Adds a mount's dragon-kill requirement ("DK", its `mountdkcost`) and its database ID ("ID") to the Features column of
the mount editor's list, each controlled by a setting.

## Installing on Resurrection
1. Copy `mountdkdisplay.php` into the game's `modules/` folder.
2. Resurrection only installs modules on its bundled list. Add `'mountdkdisplay'` to `resurrection_bundled_modules()`
   and `'mountdkdisplay' => '2.0'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php`.
   A Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page, install the module, then activate it.

## Settings
| Setting | Description | Type | Default |
|---|---|---|---|
| booldk | Display Mount DK requirement? | bool | Yes |
| boolid | Display Mount ID? | bool | Yes |

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Added the entry guard.
- Removed the closing `?>` at the end of the file.
- A mount `getmount()` cannot find (it returns an empty array) no longer reads missing keys (PHP 8 warning, fatal
  here); its DK and ID show empty.

## Limits on Resurrection
- On Resurrection the `mountfeatures` hook fires only in the staff mount editor (`mounts.php`), so players never see
  these entries.
- `getmount()` is called twice per mount when both settings are on, as in the original (its result is cached).

## Original
The unconverted module and its documentation: [`modules/mountdkdisplay.php`](../../modules/mountdkdisplay.php),
[`docs/modules/mountdkdisplay.md`](../../docs/modules/mountdkdisplay.md).
