# Title Filter at Creation

`createfiltertitle.php` · **Category:** Administrative · **Version:** 1.0.1 · **Author:** dying

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
Refuses a new character whose name begins or ends with one of the in-game titles (the ones given for dragon kills, or
none): "SirGalahad", "BobKing" and "PAGEboy" are refused, whatever the case, so a new player cannot pass as a titled
one. It checks every male and female title in the title table.

## Installing on Resurrection
1. Unzip `createfiltertitle.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `createfiltertitle.php` in `modules/` and this README in `docs/createfiltertitle/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `createfiltertitle` 1.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'createfiltertitle'` to `resurrection_bundled_modules()` and
   `'createfiltertitle' => '1.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
None.

## Changes from the original
- Version raised from 0.1 to 1.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 1.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/createfiltertitle/createfiltertitle.zip>). Nothing else changed from the tested 1.0.
- Added the entry guard and removed the closing `?>`.
- **No regular expressions.** The original put each title into a regular expression without `preg_quote()` (the doc's
  Notes), so a title holding `.`, `(`, `?` or `/` could match wrongly or raise an error, and an empty title matched every
  name. The check is now a plain, case-insensitive "starts with" and "ends with" on the name and the title (spaces
  removed from both, UTF-8 safe), an empty title never matches, and a colour code in a title is ignored (a title such as
  "`4Bard`0" is compared as "Bard").
- The refusal message is read and built with defaults (`$args['msg']` did not exist on the first match, fatal on PHP 8).

## Limits on Resurrection
- Resurrection allows only letters and digits in a name, so the name has no spaces or colour codes to hide a title in.
- Resurrection answers a refused sign-up with "Invalid account details..." and does not show this module's text
  ("Your name contains the in-game title ..."), which is still built for modules that read it.
- As in the original, short titles ("God", "Sir", "King") also block ordinary names that begin or end with the same
  letters, such as "Godfrey" or "Kingston".

## Original
The unconverted module and its documentation: [`classic-lotgd/createfiltertitle.php`](../../classic-lotgd/createfiltertitle.php),
[`docs/modules/createfiltertitle.md`](../../docs/modules/createfiltertitle.md).
