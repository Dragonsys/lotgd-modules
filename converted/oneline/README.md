# Oneliners

`oneline.php` · **Category:** General · **Version:** 2.0.1 · **Author:** Lurch

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
Shows a random one-liner on the login (home) page, as "Oneliner: ...", on every view of it. The lines are in the text
file `oneline/oneline.txt`, one per line; the admin can add, change or remove lines by editing the file. The converted
file has 19 lines.

## Installing on Resurrection
1. Copy `oneline.php` and the `oneline/` folder into the game's `modules/` folder. The text file is read from there,
   beside the module (it is not in the game's root folder as in the original).
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `oneline` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'oneline'` to `resurrection_bundled_modules()` and
   `'oneline' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
None. The lines are edited in `modules/oneline/oneline.txt`.

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/oneline/oneline.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard and removed the closing `?>`.
- **Fatal on PHP 8:** `getmoduleinfo` contained a stray `cccc` before its closing bracket (an undefined constant); removed.
- Removed `define("ALLOWANONYMOUS", true)` from the hook: it did nothing useful there.
- The text file is read from the module's own folder (`__DIR__ . "/oneline/oneline.txt"`), not from the current
  directory, so it no longer has to be in the game's root. If the file is missing, empty or unreadable the module
  prints nothing instead of failing (`file()` returned `false`, and `sizeof(false)` is a TypeError on PHP 8).
- The line is chosen with the game's `e_rand()` instead of `rand()`.
- The line is printed as an argument (`%s`) instead of being glued into the format text, so a `%` in a line cannot
  break the output; blank lines are skipped and each line is trimmed.
- **The jokes were reviewed.** Six of the 25 sample lines were removed as sexual or crude; the other 19 are unchanged
  except that "your ugly" now reads "you're ugly". The `Readme.txt` in the module's folder now describes the new location
  of the text file.

## Limits on Resurrection
- Each page view of the login page reads the whole text file; it is short, so this is cheap.

## Original
The unconverted module and its documentation: [`classic-lotgd/oneline.php`](../../classic-lotgd/oneline.php),
its support folder [`classic-lotgd/oneline/`](../../classic-lotgd/oneline/) and
[`docs/modules/oneline.md`](../../docs/modules/oneline.md).
