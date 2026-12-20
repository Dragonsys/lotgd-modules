# About Page Server Info

`aboutinfo.php` · **Category:** General · **Version:** 2.0.1 · **Author:** Chris Vorndran

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
Lets the admin add free text (colour codes and HTML) to the game's About page without editing `about.php`. When the
`info` setting is not empty, it is shown at the end of the About page, with line breaks kept.

## Installing on Resurrection
1. Copy `aboutinfo.php` into the game's `modules/` folder.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `aboutinfo` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'aboutinfo'` to `resurrection_bundled_modules()` and
   `'aboutinfo' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Default |
|---|---|---|
| info | Server info text shown on the About page (textarea) | (empty) |

## Changes from the original
- Version raised from 1.01 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/aboutinfo/aboutinfo.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard; dropped the closing `?>`.
- Added a settings note that images must be on this server and that style attributes and scripts are blocked (the
  Content Security Policy). Nothing else changed.

## Limits on Resurrection
- The text is still printed as raw HTML (only trusted admins can edit it), but the game's Content Security Policy
  blocks anything in it that loads from another site (images), inline `style` attributes, `<style>`, `<font>`
  and scripts. Use colour codes and images stored on the game's own server.
- A textarea setting holds at most 4096 bytes on Resurrection.
- The info key `allow_anonymous` does nothing (the module has no page of its own), as in 1.1.2.

## Original
The unconverted module and its documentation: [`classic-lotgd/aboutinfo.php`](../../classic-lotgd/aboutinfo.php),
[`docs/modules/aboutinfo.md`](../../docs/modules/aboutinfo.md).
