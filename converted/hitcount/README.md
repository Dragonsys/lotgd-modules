# Hit Counter

`hitcount.php` · **Category:** General · **Version:** 1.0 · **Author:** Chris Vorndran

**Conversion status:** 🚧 Converted - Not Tested (Resurrection v1.1.0)

## What it does
Shows a simple hit counter, "Current Hit Count: N", on the game's front (login) page, and adds 1 to the stored count on
every view. It can show above the login form or at the foot of the page.

## Installing on Resurrection
1. Copy `hitcount.php` into the game's `modules/` folder.
2. Resurrection only installs modules on its bundled list. Add `'hitcount'` to `resurrection_bundled_modules()` and
   `'hitcount' => '1.0'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php`.
   A Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page, install the module, then activate it.

## Settings
| Setting | Description | Default |
|---|---|---|
| count | Current hit count | 100 |
| hook | Where to show it: 1 Above Login (near statue), 2 Below Display Selector (page foot) | 2 |

## Changes from the original
- Version raised from 0.4 to 1.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Added the entry guard; dropped the closing `?>`.
- The count is read as an integer before `number_format()` (a `''` or `null` value is a TypeError on PHP 8).

## Limits on Resurrection
- Every view of the front page writes the setting (extra database load on a busy site), and reloads count as hits,
  as in the original.
- Resurrection's front page has no display selector; with `hook` = 2 the count shows at the foot of the page's content.

## Original
The unconverted module and its documentation: [`modules/hitcount.php`](../../modules/hitcount.php),
[`docs/modules/hitcount.md`](../../docs/modules/hitcount.md).
