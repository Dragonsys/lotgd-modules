# Petition Link

`petlink.php` · **Category:** Administrative · **Version:** 2.0.1 · **Author:** CortalUX

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
Puts a "Petition Viewer" link under a "Superuser" nav heading on every page for staff with petition rights
(`SU_EDIT_PETITIONS`), except the Grotto and the petition viewer itself, so they can reach petitions without going
through the Grotto. Each staff member can turn the link off on an options page linked from Preferences ("Show petition link?"); that preference is
only offered to accounts with petition rights.

## Installing on Resurrection
1. Copy `petlink.php` and the `petlink/` folder into the game's `modules/` folder.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `petlink` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'petlink'` to `resurrection_bundled_modules()` and
   `'petlink' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
None.

| Preference | Description | Type | Default |
|---|---|---|---|
| showlink | Show petition link? | bool | 1 |

## Changes from the original
- Version raised from 1.1 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/petlink/petlink.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard and dropped the closing `?>`.
- Removed the colour code from the author (`` `@CortalUX ``): Resurrection shows the author as plain escaped text.
- The script name is read as a string and `strrpos()` returning `false` is handled, so `substr()` never gets `null`
  or `false`.
- `superuser` is read with `?? 0` and cast to an integer, and the link is only considered for a signed-in account
  (a signed-out visitor has no staff flags, so nothing it saw changes; this avoids reading a preference with no account).
- `petlink/readme.txt` is copied unchanged.
- **Player options page.** Resurrection's Preferences page refuses every module preference a player posts, so while
  this module was active nobody could save Preferences. The player preference lost its `check_` prefix
  (`check_link` → `showlink`) and moved to the module's own page, `runmodule.php?module=petlink&op=options`: a POST form with a one-use
  action token, linked as "Petition link" under "Module Options" on Preferences. Installing or reinstalling the module
  moves each player's stored value to the new name.
  Only staff with `SU_EDIT_PETITIONS` get the link and the page (the `checkuserpref` hook that hid the field is gone).

## Limits on Resurrection
- On staff pages Resurrection shows the staff shell, whose side navigation already has Petitions; there the extra
  "Superuser > Petition Viewer" link goes under "This page". Only the Grotto home (`superuser.php`) and the petition
  viewer are skipped, as before.
- `override_forced_nav` is kept in the module info (as in the original); the module has no page of its own, so it does nothing.

## Original
The unconverted module and its documentation: [`classic-lotgd/petlink.php`](../../classic-lotgd/petlink.php),
[`classic-lotgd/petlink/`](../../classic-lotgd/petlink/), [`docs/modules/petlink.md`](../../docs/modules/petlink.md).
