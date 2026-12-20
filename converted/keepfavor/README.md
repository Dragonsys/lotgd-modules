# Keep Favor

`keepfavor.php` · **Category:** Dragonkill · **Version:** 2.0.1 · **Author:** Jigain To'lerean

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
When a player kills the dragon, the game resets most account fields. This module adds `deathpower` (Ramius's favor)
to the fields kept, so favor carries over the dragon kill. It has no player-visible interface.

## Installing on Resurrection
1. Unzip `keepfavor.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `keepfavor.php` in `modules/` and this README in `docs/keepfavor/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `keepfavor` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'keepfavor'` to `resurrection_bundled_modules()` and
   `'keepfavor' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
None.

## Changes from the original
- Version raised from 1.1 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/keepfavor/keepfavor.zip>). Nothing else changed from the tested 2.0.
- Replaced the short open tag `<?` with `<?php` (doc Notes: with `short_open_tag` off the module did not load).
- Added the entry guard.
- Dropped the closing `?>` at the end of the file.

## Limits on Resurrection
None known.

## Original
The unconverted module and its documentation: [`classic-lotgd/keepfavor.php`](../../classic-lotgd/keepfavor.php),
[`docs/modules/keepfavor.md`](../../docs/modules/keepfavor.md).
