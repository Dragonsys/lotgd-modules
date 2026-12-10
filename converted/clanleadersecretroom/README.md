# Clanleader Secret Room (Chatroom)

`clanleadersecretroom.php` · **Category:** Gypsy · **Version:** 2.0 · **Author:** Oliver Brendel

**Conversion status:** 🚧 Converted - Not Tested (Resurrection v1.1.0)

## What it does
Two private chat rooms behind the Gypsy's curtain for the leaders and founders of every clan. At the Gypsy, players
in a clan with rank 30 or higher see "Secret Conversation Room #1" and "#2" under "Clanleader Rooms". Each room is a
commentary area (sections `clsecretroom-1` and `clsecretroom-2`, 30 lines, verb "converses") with links to the other
room, the village and the Gypsy.

## Installing on Resurrection
1. Copy `clanleadersecretroom.php` into the game's `modules/` folder.
2. Resurrection only installs modules on its bundled list. Add `'clanleadersecretroom'` to
   `resurrection_bundled_modules()` and `'clanleadersecretroom' => '2.0'` to `resurrection_bundled_module_versions()`
   in `lib/installer/bundled_modules.php`.
   A Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page, install the module, then activate it.

## Settings
None.

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Added the entry guard and dropped the closing `?>`.
- The Shinobi Legends wording "...and even higher shinobis..." now reads "...and even mightier warriors...".
- The room number is read from `op` as a whole number and only rooms 1 and 2 show a commentary area. Before, any
  text after the `-` became part of the comment section's name, and Resurrection refuses a section name with other
  characters (the page would stop with an error).

## Limits on Resurrection
- Posting goes through the game's own comment form (`addcommentary()` / `commentdisplay()`), which does the POST,
  CSRF check and comment rate limit.
- The sections are not on the Moderation list (no `moderate` hook, as in the original); moderators see them in the
  general commentary view under their keys.
- As in the original, the room page does not check the clan rank again; it relies on the Gypsy link. Rank 30 is
  hard-coded (Resurrection's `CLAN_LEADER` is also 30).

## Original
The unconverted module and its documentation:
[`modules/clanleadersecretroom.php`](../../modules/clanleadersecretroom.php),
[`docs/modules/clanleadersecretroom.md`](../../docs/modules/clanleadersecretroom.md).
