# Display charm in Bio

`biocharm.php` · **Category:** Moi · **Version:** 2.0.1 · **Author:** moi

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
Adds a "Charm: N" line to the stats on every character biography page.

## Installing on Resurrection
1. Copy `biocharm.php` into the game's `modules/` folder.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `biocharm` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'biocharm'` to `resurrection_bundled_modules()` and
   `'biocharm' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
None.

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/biocharm/biocharm.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard.
- Removed the closing `?>` at the end of the file.
- **Bug fix that changes what the module shows:** the original printed `$session['user']['charm']`, the charm of the
  person *viewing* the bio, on every bio. It now reads the charm of the player whose bio is shown, with one bound
  query (`SELECT charm FROM accounts WHERE acctid=?`), because the account row the `biostat` hook receives has no
  charm column.

## Limits on Resurrection
- None known. Note that this shows every player's charm to everyone who opens their bio, which the game itself keeps
  private.

## Original
The unconverted module and its documentation: [`classic-lotgd/biocharm.php`](../../classic-lotgd/biocharm.php),
[`docs/modules/biocharm.md`](../../docs/modules/biocharm.md).
