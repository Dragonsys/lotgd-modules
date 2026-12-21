# About Your Site

`aboutyou.php` · **Category:** Administrative · **Version:** 2.0.1 · **Author:** DaveS

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
Adds up to three info pages, written by the admin, linked from the login page under an "Other Info" heading (for
rules, server information and the like). A link appears only when its nav text is filled in. Each page shows its
header and text (colour codes allowed) with a "Login Page" link back. Logged-out visitors can open the pages.

## Installing on Resurrection
1. Unzip `aboutyou.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `aboutyou.php` in `modules/` and this README in `docs/aboutyou/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `aboutyou` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'aboutyou'` to `resurrection_bundled_modules()` and
   `'aboutyou' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Default |
|---|---|---|
| addnav1 / addnav2 / addnav3 | Nav link text for page 1/2/3 (no link when empty) | (empty) |
| header1 / header2 / header3 | Page header for page 1/2/3 | (empty) |
| text1 / text2 / text3 | Page text for page 1/2/3 (textarea, up to 4096 characters) | (empty) |

## Changes from the original
- Version raised from 1.02 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/aboutyou/aboutyou.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard and removed the closing `?>`.
- `op` is now accepted only as `1`, `2` or `3`; any other value (or an array) shows an empty page, as before, instead of
  reading a setting that does not exist and passing `null` to `sanitize()` (PHP 8.1 deprecation, fatal here).
- Cast setting values to strings before comparing and printing them.

## Limits on Resurrection
None known. The pages change nothing, so they need no POST form.

## Original
The unconverted module and its documentation: [`classic-lotgd/aboutyou.php`](../../classic-lotgd/aboutyou.php),
[`docs/modules/aboutyou.md`](../../docs/modules/aboutyou.md).
