# User

`user.php` · **Category:** Administrative · **Version:** 1.0.1 · **Author:** Arvex

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
An admin tool for punishing single players through their module preferences, set by staff on the Accounts page. With
punishments on, the player sees a message in large type on every new day, can lose a percentage of their turns each
new day for a number of days, and can be banished to the shades (killed on the new day, with a news line), where their
torments, favor and soul points can be set to 0 on every visit. Donation points can be taken away on the next new day
(a number of them, or all), even with punishments off. It also adds a "Refresh" link to the village named in its
setting. The punisher in the texts is the executioner Mythenmetz. The text was translated from German.

## Installing on Resurrection
1. Unzip `user.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts `user.php` in
   `modules/` and this README in `docs/user/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `user` 1.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'user'` to `resurrection_bundled_modules()` and
   `'user' => '1.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Default |
|---|---|---|
| ort | Village that gets a Refresh link (village name; text) | the game's village name |

Player preferences (Accounts page, under the player's module preferences):

| Preference | Description | Default |
|---|---|---|
| on | Turn punishments on (bool) | No |
| txt | Text to show in large type on each new day (text) | (empty) |
| wrp | Reduce the player's turns by X% each new day (int) | 0 |
| wrt | Reduce the turns for X game days (int) | 5 |
| wrc | Game days left (shown only) | (empty) |
| sr | Banish the player to the shades (bool) | No |
| srg | Set favor to 0 in the shades (bool) | No |
| srr | Set torments (grave fights) to 0 in the shades (bool) | No |
| srs | Set soul points to 0 in the shades (bool) | No |
| dp | Take X donation points on the next new day (int) | 0 |
| dpall | Take ALL donation points on the next new day (bool) | No |

## Changes from the original
- Version raised from 0.03 to 1.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 1.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/user/user.zip>). Nothing else changed from the tested 1.0.
- Added the entry guard; dropped the closing `?>`.
- Translated every text from German into plain English, keeping the meaning and colour codes: the setting and
  preference labels, the new-day, shades and news lines, the debug log lines and the village link ("Aktualisieren"
  is now "Refresh"). The judge "`` `&Scharf`7rich`)ter `)My`7then`&metz ``" is now
  "`` `&Exe`7cuti`)oner `)My`7then`&metz ``" with the same colours. Setting and preference keys are unchanged. The file
  is saved as UTF-8 (the originals were Latin-1).
- The five include files the original loaded from `modules/arvex/user/` (`user_install.php`, `user_newday.php`,
  `user_shades.php`, `user_village.php`, `user_changesetting.php`) are now in `user.php` itself, with the same code.
  That folder lay outside the module's own folder and would have needed its own entry guards.
- **Who can use it.** The module has no page of its own: every punishment is a preference staff set on the Accounts
  page, which needs the Edit Users flag and saves by POST with the game's CSRF and action tokens. `runmodule.php?module=user`
  (an empty page in 1.1.2) now answers 404 in the game's frame and changes nothing.
- `ort` was type `location` (a select of the Cities module's places), which Resurrection does not save (the module
  could not be configured); it is now `text`, holding the village name, with the same default.
- The `changesetting` hook now follows only a rename of the game's own `villagename` setting (module `core`), not a
  module setting that happens to have that name.
- Preferences are read as numbers before arithmetic or comparison (`''` in arithmetic is a TypeError in PHP 8).
- The turns lost are cast to a whole number (`round()` returns a float), and the turns never go below 0: a percentage
  over 100 would have made them negative, which Resurrection's new day check and the unsigned column both refuse.
  Donation points never go below 0 either (the column is unsigned; strict MariaDB refused it).
- The large message uses `resurrection_presentation('larger')` instead of a `<big>` tag.
- Every `get_module_pref()`/`set_module_pref()` names the module (`user`), since the `newday` and `shades` hooks run
  with other modules.

## Limits on Resurrection
- `blocknav("village")` blocks only a link that is exactly `village`, so it never blocked anything (also in 1.1.2). A
  banished player is dead after the new day; the Continue link and "Daily News" both lead on, and the village sends the
  dead to the shades.
- As in the original (doc Notes): banishment repeats on every new day until staff turn `on` or `sr` off; with `wrp` at
  0 nothing turns it off by itself. The shades zeroing goes on while `sr` is on, even with `on` off, and writes a debug
  log line on every visit to the shades.
- A negative `dp` adds donation points, as in the original; a negative `wrp` does nothing.
- The Refresh link is just a reload of the village (`village.php?refresh=1`); Resurrection has one village, so `ort`
  should stay the village's name.

## Original
The unconverted module and its documentation: [`classic-lotgd/user.php`](../../classic-lotgd/user.php),
[`classic-lotgd/arvex/user/`](../../classic-lotgd/arvex/user/), [`docs/modules/user.md`](../../docs/modules/user.md).
