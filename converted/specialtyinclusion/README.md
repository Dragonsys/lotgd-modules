# Specialtyinclusion for v1.11

`specialtyinclusion.php` · **Category:** Administrative · **Version:** 2.0.1 · **Author:** Christian Rutsch

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
An admin helper for the Accounts user editor. It adds a "Specialty points" section listing, for every specialty that
answers the `specialtymodules` hook, the edited player's skill points and uses in that specialty. On Resurrection the
values are shown read-only (see below).

## Installing on Resurrection
1. Copy `specialtyinclusion.php` into the game's `modules/` folder.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `specialtyinclusion` 2.0.1 is on the
   game's compatible module list, and the Modules page installs it only while each of its PHP files is the tested one
   (line ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On
   Resurrection itself, which installs only its bundled modules, add `'specialtyinclusion'` to
   `resurrection_bundled_modules()` and `'specialtyinclusion' => '2.0.1'` to `resurrection_bundled_module_versions()` in
   `lib/installer/bundled_modules.php` instead. That skips the check, and a Resurrection update replaces that file, so
   add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
None.

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/specialtyinclusion/specialtyinclusion.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard.
- Dropped the closing `?>` at the end of the file.
- **Behaviour change:** the specialty fields are now `viewonly` and the code that saved posted `specialty-<module>-<pref>`
  fields is removed. Resurrection's user editor save (`resurrection_user_editor_save()`) refuses the whole save with
  "Unexpected field." when the form posts any field it does not know, so editable fields here would have broken every
  save of the user editor. Staff change the points on each specialty module's own prefs page (the module list under
  the user editor). This also removes the doc's note that the save code could write any pref of any module.
- A specialty that answers `specialtymodules` but not `specialtynames` is labelled with its module name instead of
  reading a missing array key (PHP 8 warning); the account id is read with `?? 0`.

## Limits on Resurrection
- Read-only, as above: the points cannot be edited from the main user editor.
- Only specialties that answer the `specialtymodules` hook appear; the three bundled specialties (Dark Arts, Mystical
  Powers, Thievery) do.

## Original
The unconverted module and its documentation: [`classic-lotgd/specialtyinclusion.php`](../../classic-lotgd/specialtyinclusion.php),
[`docs/modules/specialtyinclusion.md`](../../docs/modules/specialtyinclusion.md).
