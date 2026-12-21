# Nice Comments Comment Sanitizer

`nicecomments.php` · **Category:** Commentary · **Version:** 2.0.1 · **Author:** Eric Stevens

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
Rewrites chat lines as they are posted. Short chat words become emotes or full words ("hehe" alone becomes "/me chuckles.",
"omg" becomes "Goodness!", "ne1" becomes "any one", "ty" becomes "thank you"), and a line that is mostly capital letters is
lowered, keeping the first letter of each word. Each of the three groups can be switched off.

## Installing on Resurrection
1. Unzip `nicecomments.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `nicecomments.php` in `modules/`, the `nicecomments/` folder in `modules/` and this README in `docs/nicecomments/`.
   The `nicecomments/` folder holds `dohook.php`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `nicecomments` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'nicecomments'` to `resurrection_bundled_modules()` and
   `'nicecomments' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Default |
|---|---|---|
| do_emotes | Perform common emote replacements (such as hehe => /me chuckles) | 1 |
| do_aol | Perform common AOL chat replacements (such as ne1 => any one) | 1 |
| do_caps | Check for excessive capitalization | 1 |

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/nicecomments/nicecomments.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard to `nicecomments.php` and to `nicecomments/dohook.php`, and removed the closing `?>`.
- The `/e` modifier of `preg_replace` (removed in PHP 7) is replaced by `preg_replace_callback`; the replacement text is
  escaped, so a dollar sign or a backslash in the replacement cannot be read as a back-reference. A pattern that cannot run leaves the text as it was.
- The module name is given to the setting lookups, and the undefined values the hook used (the player's sex, a missing line) are guarded.
- A line that the replacements would grow past the game's 200-character limit (counting the emote wrapper of a page with its
  own talk word) is left as typed, instead of stopping the post with an error.

## Limits on Resurrection
- The hook runs at priority 25, before the other commentary modules; the order with them is unchanged.
- The module's second file, `nicecomments/dohook.php`, must be copied with it.

## Original
The unconverted module and its documentation: [`classic-lotgd/nicecomments.php`](../../classic-lotgd/nicecomments.php),
[`docs/modules/nicecomments.md`](../../docs/modules/nicecomments.md).
Support folder: [`classic-lotgd/nicecomments/`](../../classic-lotgd/nicecomments/).
