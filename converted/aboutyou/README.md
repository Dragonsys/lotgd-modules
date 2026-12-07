# About Your Site

`aboutyou.php` · **Category:** Administrative · **Version:** 2.0 · **Author:** DaveS

**Conversion status:** 🚧 Converted - Not Tested (Resurrection v1.1.0)

## What it does
Adds up to three info pages, written by the admin, linked from the login page under an "Other Info" heading (for
rules, server information and the like). A link appears only when its nav text is filled in. Each page shows its
header and text (colour codes allowed) with a "Login Page" link back. Logged-out visitors can open the pages.

## Installing on Resurrection
1. Copy `aboutyou.php` into the game's `modules/` folder.
2. Resurrection only installs modules on its bundled list. Add `'aboutyou'` to `resurrection_bundled_modules()` and
   `'aboutyou' => '2.0'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php`.
   A Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page, install the module, then activate it.

## Settings
| Setting | Description | Default |
|---|---|---|
| addnav1 / addnav2 / addnav3 | Nav link text for page 1/2/3 (no link when empty) | (empty) |
| header1 / header2 / header3 | Page header for page 1/2/3 | (empty) |
| text1 / text2 / text3 | Page text for page 1/2/3 (textarea, up to 4096 characters) | (empty) |

## Changes from the original
- Version raised from 1.02 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Added the entry guard and removed the closing `?>`.
- `op` is now accepted only as `1`, `2` or `3`; any other value (or an array) shows an empty page, as before, instead of
  reading a setting that does not exist and passing `null` to `sanitize()` (PHP 8.1 deprecation, fatal here).
- Cast setting values to strings before comparing and printing them.

## Limits on Resurrection
None known. The pages change nothing, so they need no POST form.

## Original
The unconverted module and its documentation: [`modules/aboutyou.php`](../../modules/aboutyou.php),
[`docs/modules/aboutyou.md`](../../docs/modules/aboutyou.md).
