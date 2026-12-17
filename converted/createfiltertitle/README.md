# Title Filter at Creation

`createfiltertitle.php` · **Category:** Administrative · **Version:** 1.0 · **Author:** dying

**Conversion status:** 🚧 Converted - Not Tested (Resurrection Enhanced)

## What it does
Refuses a new character whose name begins or ends with one of the in-game titles (the ones given for dragon kills, or
none): "SirGalahad", "BobKing" and "PAGEboy" are refused, whatever the case, so a new player cannot pass as a titled
one. It checks every male and female title in the title table.

## Installing on Resurrection
1. Copy `createfiltertitle.php` into the game's `modules/` folder.
2. Resurrection only installs modules on its bundled list. Add `'createfiltertitle'` to `resurrection_bundled_modules()` and
   `'createfiltertitle' => '1.0'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php`.
   A Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page, install the module, then activate it.

## Settings
None.

## Changes from the original
- Version raised from 0.1 to 1.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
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
The unconverted module and its documentation: [`modules/createfiltertitle.php`](../../modules/createfiltertitle.php),
[`docs/modules/createfiltertitle.md`](../../docs/modules/createfiltertitle.md).
