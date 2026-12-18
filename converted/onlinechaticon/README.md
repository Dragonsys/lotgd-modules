# Online Chat Icon

`onlinechaticon.php` · **Category:** Commentary · **Version:** 1.0.0 · **Author:** MarcTheSlayer, idea (and images) from CavemanJoe

**Conversion status:** 🚧 Converted - Not Tested (Resurrection Enhanced)

## What it does
Puts a small status icon in front of every chat line showing whether the poster is online. "Nearby" is for the poster who is
you, or who is online and last viewed the same chat area; "Online" is for someone online elsewhere; "Offline" is for everyone
else; lines with no player (the game master's `/game` lines) get a blank icon so the lines stay aligned.

## Installing on Resurrection
1. Copy `onlinechaticon.php` into the game's `modules/` folder. Copy the four pictures in the `images/icons/onlinestatus` folder into the game's `images/icons/onlinestatus/` folder (create it).
2. Resurrection only installs modules on its bundled list. Add `'onlinechaticon'` to `resurrection_bundled_modules()` and
   `'onlinechaticon' => '1.0.0'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php`.
   A Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page, install the module, then activate it.

## Settings
None. The settings page shows a note about the four icon files. The module keeps one preference per player, the chat area
they last viewed (`section`, shown only), which it sets itself.

## Changes from the original
- Version raised from 0.0.3 to 1.0.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Added the entry guard and removed the closing `?>`.
- The note in the settings had colour codes and commas that the settings page does not allow; the text is rewritten.
- The preference was a text field that players could edit; it is now shown only.
- The poster is found by the bio link the game puts on the name (`bio.php?char=<id>&ret=`). The pattern is now exact, and
  the comment text itself is escaped by the game, so a line that contains such a link cannot change another player's icon.
- The database lookup is bound with `?`. The player's section preference is joined on in the `ON` condition, so a player
  who has none yet is shown (as online elsewhere or offline); the original left them out and showed them offline.
- A player counts as online when the account is logged in and was active within the game's `LOGINTIMEOUT` (as the game's own pages count it).
- The icon is built with escaped title and alt text and single-quoted attributes; no inline style or script.
- Only the first chat area of a page is stored, and the preference is written only when it changes.
- The install and uninstall messages are kept.

## Limits on Resurrection
- The four icon files must be in `images/icons/onlinestatus/` of the game; without them the lines show a broken icon.
- It adds one lookup for each poster on the page that is not you.


## Original
The unconverted module and its documentation: [`modules/onlinechaticon.php`](../../modules/onlinechaticon.php),
[`docs/modules/onlinechaticon.md`](../../docs/modules/onlinechaticon.md).
Support folder (the icon files): [`modules/onlinechaticon/`](../../modules/onlinechaticon/).
