# Clan Log (Who Did What)

`clanlog.php` · **Category:** Clan · **Version:** 2.0.1 · **Author:** Oliver Brendel

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
Keeps a log for each clan of the rank changes and removals its leaders make. A clan leader (or founder) sees a "View Clan Log"
link in the clan hall; it opens the log as a short list of lines such as "BnLeader changed rank of BnMember to Officer (20)."
or "BnLeader removed BnMember from the clan.", and the leader can add notes below it. Only leaders of that clan can open the
log, and each clan has its own.

## Installing on Resurrection
1. Unzip `clanlog.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts `clanlog.php`
   in `modules/`, its banner and `LICENSE` in `assets/clanlog/` and this README in `docs/clanlog/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `clanlog` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'clanlog'` to `resurrection_bundled_modules()` and
   `'clanlog' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
None.

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/clanlog/clanlog.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard and removed the closing `?>`.
- The original read the rank change from the request address on the membership page (`footer-clan`). On Resurrection a rank
  change or removal is a form post that the game checks first, and those links only display, so that could never log
  anything. The module now uses the game's `clan-setrank` hook, which runs inside the change itself: a line is written
  only for a change that really happens, and it is rolled back together with the change if the game refuses it.
- The original used `CLAN_ADMINISTRATIVE`, which does not exist. Rank names come from the game's `clanranks` hook, with the
  game's five ranks as the fallback, so a module that adds ranks is named correctly.
- The log page now checks that the player is a leader (rank 30) or founder (31) of a clan and refuses anyone else
  (403) with a link back; the original relied on the link only.
- The player's name in a line is plain text, at most 40 characters, with the colour codes and stray grave accents taken out, so
  one line always fits the 200 characters of a comment. A line the game would refuse is skipped instead of stopping the change.
- The module has its own banner picture (`assets/clanlog/scene.webp`), shown above the log page through the game's `scene`
  hook (Resurrection Enhanced 1.8.0 or later; older versions ignore it and show their usual scene). The picture shipped is
  a placeholder copy of another module's banner until I generate this module's own.

## Limits on Resurrection
- The log starts when the module is switched on; earlier changes are not in it.
- Only the "rank changed" and "removed" actions are logged. Joining, applying, leaving and the game's other clan actions are not.
- The banner needs the game's `scene` hook with the `file` key (Resurrection Enhanced 1.8.0 or later).

## Original
The unconverted module and its documentation: [`classic-lotgd/clanlog.php`](../../classic-lotgd/clanlog.php),
[`docs/modules/clanlog.md`](../../docs/modules/clanlog.md).
