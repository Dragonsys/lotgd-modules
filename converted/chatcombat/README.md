# Chat Combat

`chatcombat.php` · **Category:** Village · **Version:** 2.0 · **Author:** Maynard Price, modeled after Fighting Zone Chatroom by Oliver Brendel

**Conversion status:** 🚧 Converted - Not Tested (Resurrection v1.1.0)

## What it does
Adds a "Chat Combat" link to the village's gate section leading to three role-play chat rooms for "typed" combat:
the Main Arena, the Space Arena and the Alternate Dimension. Each has a short description and its own commentary area
(20 lines, "yells"). There are no game mechanics.

## Installing on Resurrection
1. Copy `chatcombat.php` into the game's `modules/` folder.
2. Resurrection only installs modules on its bundled list. Add `'chatcombat'` to `resurrection_bundled_modules()` and
   `'chatcombat' => '2.0'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php`.
   A Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page, install the module, then activate it.

## Settings
None.

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Added the entry guard.
- An unknown or missing `op` now shows the Main Arena; before, it printed no page at all (no `page_header()` or
  `page_footer()`). Normal links always carry a valid `op`, so this only changes what a hand-typed address shows.

## Limits on Resurrection
- Posting a comment goes through the game's own commentary form (`addcommentary()`), which already does POST, CSRF and
  the comment rate limit, so the module needs no form of its own.
- The sections `chatcombat1`-`chatcombat3` are not added to the Moderation list (no `moderate` hook, as in the
  original); moderators find them in the general commentary view.

## Original
The unconverted module and its documentation: [`modules/chatcombat.php`](../../modules/chatcombat.php),
[`docs/modules/chatcombat.md`](../../docs/modules/chatcombat.md).
