# Turn cap for dragonkillers

`turnscap.php` · **Category:** General · **Version:** 2.0.1 · **Author:** Sixf00t4

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
Caps the number of forest turns a player can have at the start of a new day, for servers where buffs, mounts and
other modules stack up very large turn counts. On each new day a player with more than `cap` turns is cut down to
`cap` and told that `who` wants them to spend more time helping in the village. Turns gained later in the day are not
capped.

## Installing on Resurrection
1. Unzip `turnscap.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `turnscap.php` in `modules/` and this README in `docs/turnscap/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `turnscap` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'turnscap'` to `resurrection_bundled_modules()` and
   `'turnscap' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Type | Default |
|---|---|---|---|
| cap | What is the cap? | int | 100 |
| who | Who is imposing the cap? | text | The Gods |

## Changes from the original
- Version raised from 20070207 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/turnscap/turnscap.zip>). Nothing else changed from the tested 2.0.
- Replaced the short open tag `<?` with `<?php` and added the entry guard.
- Dropped the closing `?>` at the end of the file.
- Cast the `cap` setting to an integer before comparing and storing it (settings are strings).
- The stored turn count is kept at 0 or more (`turns` is unsigned), in case the cap is set below 0.

## Limits on Resurrection
- None known. As in the original, modules that add turns in their own `newday` hook after this one runs are not capped.

## Original
The unconverted module and its documentation: [`classic-lotgd/turnscap.php`](../../classic-lotgd/turnscap.php),
[`docs/modules/turnscap.md`](../../docs/modules/turnscap.md).
