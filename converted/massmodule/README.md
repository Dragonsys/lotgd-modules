# Mass Module Things

`massmodule.php` · **Category:** Administrative · **Version:** 2.0.1 · **Author:** Chris Vorndran

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A tool for megausers with the module manager flag: three switches to activate, deactivate or reinstall all installed
modules at once, or all modules of one category. Each switch asks once more, naming how many modules it would
touch, before it moves.

## Installing on Resurrection
1. Unzip `massmodule.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `massmodule.php` in `modules/` and this README in `docs/massmodule/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `massmodule` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'massmodule'` to `resurrection_bundled_modules()` and
   `'massmodule' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it. The tool appears as Mass Module Options
   in the staff navigation for megausers who may also manage modules.

## Settings
None.

## Changes from the original
- Version raised from 1.1 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/massmodule/massmodule.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard and removed the closing `?>`.
- The original changed the `modules` table directly with SQL (with a zero date and the category typed into the
  query). The module now uses the game's own module manager for each module, exactly as the Modules page does, so
  hooks, settings and the module's own install and uninstall steps run as they should. A reinstalled module that was
  active is activated again.
- The Modules page's rules apply: only a module the game admits (a bundled one, or one on the compatible list whose
  files are the tested ones) is activated or reinstalled; the module that suspends the server is never activated;
  Mass Module Things itself is never deactivated or reinstalled.
- The page needs both the megauser flag and the module manager flag. Every change is a POST with a one-use token, an
  unknown operation or category is refused, and every operation, also the ones for a category, asks first on a page
  from the server. If the list of modules changed between the question and the answer nothing runs; a repeated answer
  does nothing. One module manager request runs at a time.
- Each run is written to the game log (category "massmodule") with the staff login, the operation and the count.

## Limits on Resurrection
- A module that the game does not admit (for example a changed file) is skipped and stays as it is.
- Deactivating all modules switches off every bundled module too (races, specialties, the inn). Activate them again
  with the Activate All switch.

## Original
The unconverted module and its documentation: [`classic-lotgd/massmodule.php`](../../classic-lotgd/massmodule.php),
[`docs/modules/massmodule.md`](../../docs/modules/massmodule.md).
