# Clan News

`clannews.php` · **Category:** Clan · **Version:** 1.0.1 · **Author:** dying

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
In the clan hall, lists the most recent news entries (up to `maxevents`, 5 by default) about any current member of the
player's clan, under "Recent News for <clan>", translated the same way as the daily news page.

## Installing on Resurrection
1. Unzip `clannews.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `clannews.php` in `modules/` and this README in `docs/clannews/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `clannews` 1.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'clannews'` to `resurrection_bundled_modules()` and
   `'clannews' => '1.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Type | Default |
|---|---|---|---|
| maxevents | Maximum number of news events to display | range 0-25 | 5 |

## Changes from the original
- Version raised from 0.1 to 1.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 1.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/clannews/clannews.zip>). Nothing else changed from the tested 1.0.
- Added the entry guard.
- Dropped the closing `?>` at the end of the file.
- The news query now binds the clan id and the limit as parameters (`?`) instead of concatenating them into the SQL;
  the limit is cast to a non-negative integer.
- Each news line's stored arguments are read with `\Resurrection\Security\NewsArguments::read()`, as Resurrection's
  `news.php` does, instead of a bare `unserialize()`. A line whose arguments fail the game's checks is skipped, as the
  news page skips it for players.
- **Bug fix (doc Notes):** the loop stored each news item's arguments in the hook's `$args`, so the hook returned that
  array instead of its own arguments. They now go in `$newsargs`; the hook returns its `$args` unchanged.
- `$claninfo['clanname']` is read with `?? ''`.

## Limits on Resurrection
None known. The list keeps its original markup (`<ul type='square'>` and a small spacer table); neither is inline
style.

## Original
The unconverted module and its documentation: [`classic-lotgd/clannews.php`](../../classic-lotgd/clannews.php),
[`docs/modules/clannews.md`](../../docs/modules/clannews.md).
