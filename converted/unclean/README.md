# Unclean Commentary Tracker

`unclean.php` · **Category:** Administrative · **Version:** 1.0.1 · **Author:** dying

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A moderation aid that records text caught by the bad-word filter. Each time the filter trips (except on
`logdnet.php`) it adds "[player] (page) {village} text" to a shared history of the last `maxhistory` items, stores the
text as the player's last unclean comment and adds 1 to their filter-trip count. The history is listed, newest first,
on the bad-word editor (Nasty words) page, with a button to clear the newest entry; comment moderators see each
player's count and last filtered text on their bio.

## Installing on Resurrection
1. Unzip `unclean.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts `unclean.php`
   in `modules/` and this README in `docs/unclean/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `unclean` 1.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'unclean'` to `resurrection_bundled_modules()` and
   `'unclean' => '1.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Type | Default |
|---|---|---|---|
| hidenav | Hide the button to clear the most recent comment | bool | No |
| maxhistory | Maximum number of comments to keep in history | int | 5 |
| comments | History (serialized, shown only) | viewonly | (empty) |

| Preference | Description | Type | Default |
|---|---|---|---|
| filthiness | How many times this user has tripped the filter | int | 0 |
| usercomment | Last unclean comment | textarea | (empty) |

## Changes from the original
- Version raised from 0.23 to 1.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 1.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/unclean/unclean.zip>). Nothing else changed from the tested 1.0.
- Added the entry guard.
- Dropped the closing `?>` at the end of the file.
- **Clearing the newest entry is now a POST.** The original used a GET nav link, `badword.php?unclean_op=clearfirst`,
  that changed the stored history. It is now a "Clear Most Recent Comment" button under the history that posts to the
  module's own page (`runmodule.php?module=unclean&op=clearfirst`, new `unclean_run()`), with the CSRF field and a
  one-use action token bound to the staff member and the history shown, and checked for `SU_EDIT_COMMENTS`. It then
  returns to the bad-word page. A GET of that address just returns to the bad-word page. The `hidenav` setting now
  hides the button instead of the nav link.
- The history is read through a new `unclean_comments()` helper: `unserialize()` with `allowed_classes` off, and a
  damaged or non-array value reads as an empty history instead of a warning or a `count()` TypeError.
- Cast `maxhistory` and `filthiness` to integers; read `$_SERVER['REQUEST_URI']`, the player name, the hook's `input`
  and `acctid` with `?? default` (PHP 8 warnings).
- The `usercomment` pref had no type (read as a 255-byte string); it is now `textarea` so staff can save the prefs page
  when the stored comment is longer than 255 bytes.

## Limits on Resurrection
- As in the original, staff with `SU_EDIT_COMMENTS` never trip the hook (the core filter lets them through with a
  notice), although the pref note says only that the counter does not count them.
- The `censor` hook fires for any filtered input (commentary, character names on sign-up and so on), not only
  commentary. For a visitor who is not signed in the prefs are not saved, as in 1.1.2.
- Untested: the button is printed by the `header-badword` hook, so it shows above the bad-word page's own content.

## Original
The unconverted module and its documentation: [`classic-lotgd/unclean.php`](../../classic-lotgd/unclean.php),
[`docs/modules/unclean.md`](../../docs/modules/unclean.md).
