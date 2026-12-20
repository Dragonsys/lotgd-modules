# Creation Color

`creationColor.php` · **Category:** Account · **Version:** 2.0.1 · **Author:** Stephen Kise

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
Adds a colour choice (blue, green, cyan, red, magenta, yellow, white or gray) to the character creation form. The
chosen colour code is stored for the new character, and on the character's first page after signing in (and on any
later page where the name has lost its colour) the module puts that colour code in front of the name, after the
title. A sign-up without a valid colour is refused.

## Installing on Resurrection
1. Unzip `creationColor.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `creationColor.php` in `modules/` and this README in `docs/creationColor/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `creationColor` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'creationColor'` to `resurrection_bundled_modules()` and
   `'creationColor' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
None. Player preference `color` (view only): the colour code the player chose. Characters that existed before the
module was installed have no stored choice and get white.

## Changes from the original
- Version raised from 1.0.0 to 2.0.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/creationColor/creationColor.zip>). Nothing else changed from the tested 2.0.0.
- Added the entry guard.
- **Only the eight colour codes.** The check used a loose `in_array()` on the posted value, and the stored value was
  taken from the post unchecked. The posted value must now be exactly one of the eight codes (an array, a code with
  anything added, a code the game does not know such as `` `9 `` is refused), the stored one is checked again at
  sign-up, and the value read back on a hit must be one of the eight too, otherwise white is used.
- **Default.** The preference's default was " `&" with a leading space, which would have put a space in front of the
  name of every older character; it is now "`&".
- **Backtick at the end.** A name that ends in a lone backtick has it dropped before the colour is put in front (the
  game's text encoder stops on it), and a name that would not fit the 60 characters of the name column with the added
  colour is left as it is (it would otherwise be rewritten on every page). The log line carries the name without it.
- **The form field.** It had no `id`, so its label pointed at nothing; the select has an id the label names, and the
  values and texts are escaped (the `&` code needed it). The colour names are translated.
- The sign-up's `process-create` hook takes the account id from its arguments and stores the colour for that account.

## Limits on Resurrection
- Resurrection names are letters and digits only, so a name cannot start with or hold a colour code at sign-up; the
  check on every hit is for characters from before the module and for names an admin edited.
- Resurrection shows a refused sign-up as "Invalid account details..." and does not show this module's message ("You
  must choose a proper color!").
- The module reads the name on every hit of a signed-in player (as the original did); a name an admin changes to one with
  no leading colour code gets the player's colour put back.

## Original
The unconverted module and its documentation: [`classic-lotgd/creationColor.php`](../../classic-lotgd/creationColor.php),
[`docs/modules/creationColor.md`](../../docs/modules/creationColor.md).
