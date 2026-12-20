# Staff Rules

`staffrules.php` · **Category:** Rule Modules · **Version:** 2.0.1 · **Author:** Christopher King

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
Adds a **Staff Rules** link for staff (the `superuser` hook). The page shows "The Staff Rules", the top blurb, each
non-empty rule ("Rule N."), the middle blurb, a "Notes" heading (only when Note 1 is filled in) and each non-empty note,
a divider, the bottom blurb and a "Last Updated" line, all typed into the module settings. Links back to the village and
to refresh. It fires its own `staffrules` hook on the page.

## Installing on Resurrection
1. Unzip `staffrules.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `staffrules.php` in `modules/` and this README in `docs/staffrules/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `staffrules` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'staffrules'` to `resurrection_bundled_modules()` and
   `'staffrules' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Default |
|---|---|---|
| Rule, Rule2 ... Rule10 | Staff rules 1-10 (textarea) | (empty) |
| add, add2 ... add10 | Notes 1-10 (textarea) | (empty) |
| topblurb | Blurb at top | (empty) |
| midblurb | Middle blurb | (empty) |
| botblurb | Blurb at bottom | (empty) |
| lastupdate | Last updated text | (empty) |

No player preferences.

## Changes from the original
- Version raised from 1.1 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/staffrules/staffrules.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard and removed the closing `?>`.
- `$op` was never set, so `if ($op=="")` read an undefined variable (fatal on Resurrection). It is now set to `""`,
  so the page always shows, as before.
- **Behaviour change:** the top, middle and bottom blurb settings were never loaded, so the page read three undefined
  variables (fatal on Resurrection) and in 1.1.x never showed them. They are now read from the settings, so a blurb
  the admin fills in now appears. Left empty (the default), the page looks as it did.

## Limits on Resurrection
- The link is added in the `superuser` hook, so Resurrection's staff shell lists it under World, "Module editors"
  (the original put it under "Specials" in the Grotto).
- The page itself does not call `superusernav()`, so it opens in the normal player frame with its own "Return to the
  Village" and "Refresh" links rather than in the staff shell, and, as in the original, it has no permission check of
  its own: it relies on the link being offered only to staff (Resurrection refuses navigation to a link it did not
  offer). It shows text only and changes nothing.

## Original
The unconverted module and its documentation: [`classic-lotgd/staffrules.php`](../../classic-lotgd/staffrules.php),
[`docs/modules/staffrules.md`](../../docs/modules/staffrules.md).
