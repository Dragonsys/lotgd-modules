# Text Transformation

`text_talk.php` · **Category:** General · **Version:** 2.0.1 · **Author:** CortalUX

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
Lets each player pick a way of speaking: normal, "Elflike" or "Trollike". Their chat lines are rewritten as they are posted
("you" becomes "thee" or "'oo", "the " becomes "ye " or "t' ", and so on) and the line reads "X elvishly says" or "X trollishly says".
Other modules can add speech styles through the `texttalk-str`, `texttalk-preg`, and `texttalk-cline` hooks.

## Installing on Resurrection
1. Unzip `text_talk.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `text_talk.php` in `modules/`, the `text_talk/` folder in `modules/` and this README in `docs/text_talk/`. The
   `text_talk/` folder holds the original `readme.txt`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `text_talk` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'text_talk'` to `resurrection_bundled_modules()` and
   `'text_talk' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
Player preference (on the Preferences page):

| Preference | Description | Default |
|---|---|---|
| user_type | How the player's chat appears: Don't change it (0), Elflike (1), Trollike (2) | 0 |

## Changes from the original
- Version raised from 1.2 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/text_talk/text_talk.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard and removed the closing `?>`.
- A stray `count()` of an undefined variable in `getmoduleinfo` is gone, and the preference is read as a number.
- The Elvish and Trollish pattern lists had patterns written with the wrong delimiters (a pseudo-delimiter of brackets and a
  trailing space); they are proper `~...~` patterns with the intended trailing space.
- "your" is listed before "you", so "your hat" becomes "thy hat" (the original gave "theer hat").
- A pattern that cannot run leaves the text as it was; before, the line was blanked.
- A line that the rewrite would push past the game's 200-character limit (with the talk word) is left as typed.

## Limits on Resurrection
- The word-for-word replacements also match inside words (for example "hi" in "this"); that is how the original worked.
- One entry in the troll list (the random "!" change) is in the list of plain replacements and never matches; it was already dead in the original.
- The module changes the talk word, so every line of a player who uses it is shown as an emote with their talk word, even on
  pages where the plain "says" would not be.

## Original
The unconverted module and its documentation: [`classic-lotgd/text_talk.php`](../../classic-lotgd/text_talk.php),
[`docs/modules/text_talk.md`](../../docs/modules/text_talk.md).
Support folder: [`classic-lotgd/text_talk/`](../../classic-lotgd/text_talk/). The same folder has `text_talk_demo.php`, a demo module that was not converted.
