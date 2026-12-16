# Sichae's Apple Bobbing

`applebob.php` · **Category:** Village · **Version:** 5.0.1 · **Author:** Chris Vorndran & Shannon Brown

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A stand where, for a little gold, the player bobs for an apple, up to a few times a day. Most apples heal a little;
one in ten is the rare blue apple, which gives a small defense bonus for 20 rounds; a poisoned apple gives a small
defense penalty for 20 rounds and ends the day's bobbing.

## Installing on Resurrection
1. Copy `applebob.php` into the game's `modules/` folder.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `applebob` 5.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'applebob'` to `resurrection_bundled_modules()` and
   `'applebob' => '5.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Type | Default |
|---|---|---|---|
| eatallowed | Apples a player may bob for each day | int | 3 |
| cost | Gold a try costs | int | 2 |
| applebobloc | Where the stand is (village name) | string, 50 | the village's name |

| Preference | Description | Type | Default |
|---|---|---|---|
| eattoday | Tries taken today | int | 0 |

## Changes from the original
- Version raised from 4.1 to 5.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 5.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/applebob/applebob.zip>). Nothing else changed from the tested 5.0.
- Added the entry guard; dropped the closing `?>`. `applebobloc` was a `location` setting, which Resurrection refuses;
  it is now a `string` of 50 characters with the same default and follows a renamed village.
- **Bobbing is a POST.** The "Try your luck" and "Try again" links took the gold on a GET. They are now a button in a
  form with the game's one-use action token (scope `applebob-bob`), whose context holds the price and the tries taken.
  A bare GET, a form sent twice and a forged post take nothing. A form from before the day rolled over is refused (the
  count restarts at the new day), and the stand's front page starts a due new day first.
- The try runs in `resurrection_player_mutation()` with the module's preference rows locked, and checks again what the
  page checked (tries left, gold). The gold can never go below 0. A full stomach or an empty purse after the page was
  drawn is told on the page and costs nothing. Each try is logged with `debuglog`.
- The heal is a whole number of hitpoints (the original added a fraction), and is still given only while the player has
  at most 110% of their maximum.
- Every `get_module_setting()`/`get_module_pref()`/`set_module_pref()` names the module, and `eattoday` is reset by the
  `newday` hook.

## Limits on Resurrection
- None known. The random outcomes (blue apple, poisoned apple, heal) cannot be forced in a test; they were checked over
  300 tries.

## Original
The unconverted module and its documentation: [`modules/applebob.php`](../../modules/applebob.php),
[`docs/modules/applebob.md`](../../docs/modules/applebob.md).
