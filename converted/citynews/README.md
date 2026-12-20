# City News

`citynews.php` · **Category:** Village · **Version:** 2.0.1 · **Author:** Robert, based on dying Clan News

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
Shows the latest game news item or items (one to five) and the time left until the next game day in the village
description, and the same time-left line in the Land of the Shades. Each part can be switched off. It is a hack of the
Clan News module.

## Installing on Resurrection
1. Copy `citynews.php` into the game's `modules/` folder.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `citynews` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'citynews'` to `resurrection_bundled_modules()` and
   `'citynews' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Default |
|---|---|---|
| maxevents | Number of news lines in the village, 1 to 5 | 1 |
| cityloc | The city the news appears in (text, up to 25 characters; kept in step with a village rename, but not used to limit anything, as in the original) | the game's village name |
| newdaytime | Show the time to the next new day in the village | Yes |
| newdaytime2 | Show it in the Shades | Yes |

## Changes from the original
- Version raised from 1.1 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/citynews/citynews.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard and removed the closing `?>`.
- `cityloc` had the type `location`, which Resurrection does not support (it would make the module unconfigurable). It is
  now a text setting of up to 25 characters with the game's village name as the default. The `changesetting` hook still
  moves it when the village is renamed.
- The news query is a bound query (`LIMIT ?`).
- **The hook's `$args` was overwritten** by each news line's arguments, so the hook returned the news arguments instead of
  the village's own arguments. The news arguments now have their own variable.
- News arguments are read through the game's own reader (`NewsArguments::read()`, as news.php and the converted Clan News
  do); a line whose stored arguments cannot be read is skipped instead of breaking the page. A line is printed through
  `%s`, so a `%` in it cannot break the output.
- **The clock** was formatted with `date()` on a timestamp, which is off by the server's time-zone offset on some servers.
  The time left is now taken straight from the game's clock (`gametimedetails()['realsecstotomorrow']`) and printed as
  `Xh, YYm, ZZs (real time)`, the same wording as before.
- The separator table's attributes are quoted (`height='3'`).

## Limits on Resurrection
- Resurrection has no Cities module, so there is one village and the news shows there. `cityloc` is only kept in step
  with the village's name; as in the original it does not limit where the news appears.
- The game already shows the time to the next new day in its page footer, and has a Daily News page; this module adds the
  latest line(s) and a clock to the village text itself. It overlaps with the Village News module: both put the latest
  news in the village description (Village News adds a per-player switch, more lines and the login page; City News adds the
  clock and the Shades line). They can run together and then show two blocks; a host will normally pick one.

## Original
The unconverted module and its documentation: [`classic-lotgd/citynews.php`](../../classic-lotgd/citynews.php),
[`docs/modules/citynews.md`](../../docs/modules/citynews.md).
