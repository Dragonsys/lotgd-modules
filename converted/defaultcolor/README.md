# Default Commentary Color Selection

`defaultcolor.php` · **Category:** General · **Version:** 2.0.1 · **Author:** Joshua Ecklund

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
Lets each player choose a default colour for their chat lines and another for their emotes. The colour code is put in front
of every line they post (after the colon, `::` or `/me` for an emote), so they do not have to type it each time.

## Installing on Resurrection
1. Unzip `defaultcolor.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `defaultcolor.php` in `modules/` and this README in `docs/defaultcolor/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `defaultcolor` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'defaultcolor'` to `resurrection_bundled_modules()` and
   `'defaultcolor' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
Player preferences (on the Preferences page):

| Preference | Description | Default |
|---|---|---|
| user_color | Default color code to use for commentary (for example `` `2 ``, up to six codes) | (empty) |
| user_emote | Default color code to use for emotes | (empty) |

## Changes from the original
- Version raised from 1.11 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/defaultcolor/defaultcolor.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard and removed the closing `?>`.
- `$string{$i}` curly-brace string offsets (removed in PHP 8) are gone.
- The two preferences were untyped; they are `string,12|`. A stored value is used only when it is one to six codes, each a grave
  accent and a colour or a bold, italic or emphasis code; anything else is ignored, so a damaged value cannot put markup into the chat.
- An empty line and a game master's `/game` line are left as they are.
- A line that the colour would push past the game's 200-character limit is left as typed instead of stopping the post.

## Limits on Resurrection
- The game has no default-colour feature of its own. The Hard module `chatcolor` does the same thing with different
  preference names (`user_speech`, `user_emote`); use one of them, not both.
- The colour is not applied to emotes when no emote colour is set.

## Original
The unconverted module and its documentation: [`classic-lotgd/defaultcolor.php`](../../classic-lotgd/defaultcolor.php),
[`docs/modules/defaultcolor.md`](../../docs/modules/defaultcolor.md).
