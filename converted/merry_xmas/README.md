# Merry Christmas

`merry_xmas.php` · **Category:** Holidays|Christmas · **Version:** 2.0.1 · **Author:** Oliver Brendel

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
While it is active, the login page (the game's front page) shows a large "Merry Christmas!" banner, or "Merry Christmas, <name>!" when a signed-in player's name is known to the page. Every letter has its own colour.

## Installing on Resurrection
1. Unzip `merry_xmas.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `merry_xmas.php` in `modules/` and this README in `docs/merry_xmas/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `merry_xmas` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'merry_xmas'` to `resurrection_bundled_modules()` and
   `'merry_xmas' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
None.

## Changes from the original
- Version raised from 1.1 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/merry_xmas/merry_xmas.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard, and dropped the closing `?>`.
- **No script.** The file began with raw HTML (`<HEAD><script>...</script></HEAD>`) that was sent to the browser whenever the module file was loaded, and the banner was coloured by a JavaScript "rainbow" that Resurrection's Content Security Policy blocks. Both are gone. The banner is now a static heading built with the game's colour codes: each letter takes the next colour of a fixed rainbow (red, orange, yellow, green, cyan, blue, magenta), and the heading is centred with the game's own class. There is nothing to animate, so the colours no longer move.
- The player's name is cleaned of colour codes and of stray backticks before it is coloured (a lone backtick at the end of a colour-coded text is a fatal error in the game's output code), and a missing name is treated as empty.
- The check for `forest.php` in the request path is gone: the `index` hook only runs on the login page.

## Limits on Resurrection
- There is no date check: the banner shows for as long as the module is active, so deactivate it by hand after Christmas, as with the original.
- The `index` hook runs on the login page, where nobody is signed in, so the banner normally reads "Merry Christmas!" without a name.
- The banner is static; the original's moving colours cannot be done without a script.

## Original
The unconverted module and its documentation: [`classic-lotgd/merry_xmas.php`](../../classic-lotgd/merry_xmas.php),
[`docs/modules/merry_xmas.md`](../../docs/modules/merry_xmas.md).
