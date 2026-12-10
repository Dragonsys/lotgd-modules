# Clan Rooms (Chatroom)

`clanrooms.php` · **Category:** Clan · **Version:** 2.0.1 · **Author:** Oliver Brendel

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A private chat room for each clan's senior ranks. In the clan hall, members of rank 25 or higher (Leader and Founder
on Resurrection) see "Secret Conversation Room" under "Clan Rooms". The room is a commentary area (30 lines, verb
"converses") of its own for each clan, section `clanrooms-<clan id>`.

## Installing on Resurrection
1. Copy `clanrooms.php` into the game's `modules/` folder.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `clanrooms` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'clanrooms'` to `resurrection_bundled_modules()` and
   `'clanrooms' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
None.

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/clanrooms/clanrooms.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard and dropped the closing `?>`.

## Limits on Resurrection
- Resurrection has no `CLAN_ADMINISTRATIVE` rank, so the module uses its built-in fallback of rank 25: Leaders (30)
  and Founders (31) get the room, Officers (20) do not.
- Posting goes through the game's own comment form (`addcommentary()` / `commentdisplay()`), which does the POST,
  CSRF check and comment rate limit. A player can only post to a section the page showed them, so a player only
  ever reaches their own clan's room.
- The sections are not on the Moderation list (no `moderate` hook, as in the original); moderators see them in the
  general commentary view under their keys (`clanrooms-<id>`).
- As in the original, the room page does not check the rank again; it relies on the clan hall link.

## Original
The unconverted module and its documentation: [`modules/clanrooms.php`](../../modules/clanrooms.php),
[`docs/modules/clanrooms.md`](../../docs/modules/clanrooms.md).
