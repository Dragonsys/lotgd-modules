# Newbie Mute

`faqmute.php` · **Category:** Administrative · **Version:** 2.0.1 · **Author:** Booger

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
Stops new players (no dragon kills) from posting comments until they have opened the FAQ: their comment box is
replaced by "You have to read the FAQ before you can post comments." Opening the FAQ marks it as seen. On a player's
biography, staff with the comment-editing flag get "FAQmute player" (under "Mute Player Options") for 0-DK players who
have seen the FAQ, which resets the flag so they must read it again.

## Installing on Resurrection
1. Unzip `faqmute.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts `faqmute.php`
   in `modules/` and this README in `docs/faqmute/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `faqmute` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'faqmute'` to `resurrection_bundled_modules()` and
   `'faqmute' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
None.

| Preference | Description | Default |
|---|---|---|
| seenfaq | Has the player seen the FAQ (bool) | 0 |

## Changes from the original
- Version raised from 1.1 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/faqmute/faqmute.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard and removed the closing `?>`.
- **Behaviour change (staff reset):** the reset used to happen on a GET of `bio.php?op=faqmute`, with no permission
  check of its own. "FAQmute player" now opens the module's own page (`runmodule.php?module=faqmute&op=faqmute`),
  which checks the comment-editing flag (`SU_EDIT_COMMENTS`), names the player and shows a "FAQmute player" button;
  the button POSTs with a CSRF and one-use action token and then resets the flag, as Resurrection requires for any
  change. So the reset now takes one more click, and only staff with the flag can do it.
- The FAQ marks itself seen only for a signed-in player; a visitor reading the FAQ signed out used to hit an undefined
  `acctid` (a warning, fatal here).
- Read `acctid`, `dragonkills`, the superuser flags and `ret` with defaults and type checks (undefined keys and arrays
  in the query string are fatal on Resurrection).

## Limits on Resurrection
None known.

## Original
The unconverted module and its documentation: [`classic-lotgd/faqmute.php`](../../classic-lotgd/faqmute.php),
[`docs/modules/faqmute.md`](../../docs/modules/faqmute.md).
