# Site Rules

`siterules.php` · **Category:** Rule Modules · **Version:** 2.0 · **Author:** Christopher King

**Conversion status:** 🚧 Converted - Not Tested (Resurrection v1.1.0)

## What it does
Adds **Other > Site Rules** to the village. The page ("The Law") shows, in order and skipping empty ones, the top blurb,
Rules 1-10, the middle blurb, Notes 1-15, the bottom blurb and a centred "Last Updated" line, all typed into the module
settings (colour codes allowed), then a link back to the village. It also fires its own `siterules` hook on the page.

## Installing on Resurrection
1. Copy `siterules.php` into the game's `modules/` folder.
2. Resurrection only installs modules on its bundled list. Add `'siterules'` to `resurrection_bundled_modules()` and
   `'siterules' => '2.0'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php`.
   A Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page, install the module, then activate it.

## Settings
| Setting | Description | Default |
|---|---|---|
| Rule, Rule2 ... Rule10 | Rule texts 1-10 (textarea) | (empty) |
| add, add2 ... add15 | Note texts 1-15 (textarea) | (empty) |
| topblurb | Blurb at top | (empty) |
| midblurb | Middle blurb | (empty) |
| botblurb | Blurb at bottom | (empty) |
| lastupdate | Last updated text | (empty) |

No player preferences.

## Changes from the original
- Version raised from 1.4 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Added the entry guard and removed the closing `?>`.
- `$op` was never set, so `if ($op=="")` read an undefined variable (a warning, fatal on Resurrection). It is now set to
  `""`, so the page always shows, as it did in 1.1.x.

## Limits on Resurrection
- The hook handler also has a case for `index` (the login page), but the module never registered that hook, so, as in the
  original, there is no link on the login page.
- The page always returns to the village, as before. It changes nothing, so it needs no POST form.

## Original
The unconverted module and its documentation: [`modules/siterules.php`](../../modules/siterules.php),
[`docs/modules/siterules.md`](../../docs/modules/siterules.md).
