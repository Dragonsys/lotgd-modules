# Village News

`villagenews.php` · **Category:** PQcomp · **Version:** 2.0.1 · **Author:** Lonny Luberts, modified by Oliver Brendel

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
Shows the latest few lines of the game's news in the village description, under a "Latest News" heading, with dashes
between the lines. A player can turn this off in the module's preferences. The administrator can also show the same list
on the login (home) page, above or below the login form.

## Installing on Resurrection
1. Unzip `villagenews.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `villagenews.php` in `modules/` and this README in `docs/villagenews/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `villagenews` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'villagenews'` to `resurrection_bundled_modules()` and
   `'villagenews' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Default |
|---|---|---|
| showhome | News on the login page: No, Above Login, Below Login | No |
| newslines | Number of news lines shown | 4 |

| Preference (per player) | Description | Default |
|---|---|---|
| user_villnews | Display the latest news in the village | Yes |

## Changes from the original
- Version raised from 1.05 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/villagenews/villagenews.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard and removed the closing `?>`.
- **Fatal on PHP 8:** `while (list($key,$val)=each(...))` (`each()` was removed in PHP 8) made every news line with
  arguments fail. The arguments are now read with the game's `NewsArguments::read()` (as news.php does), a line whose
  arguments cannot be read is skipped, and the three copies of the code are one function.
- With fewer news lines than `newslines` the original read a missing row (a PHP warning, which is fatal here) and printed
  empty lines; it now prints only the lines there are.
- `showhome` had no default; it is now `0` (No), which is what the original acted as. The `die(db_error(LINK))` after the
  query is gone, and the query is a bound query (`LIMIT ?`). The number of lines is read as a number.
- The translation schema is restored with `tlschema()` after the block; the original set it to `user` instead of going back.

## Limits on Resurrection
- Resurrection's login page is built differently from 1.1.2's. "Above Login" prints the news right after the realm's
  facts and before the version line (the `index` hook); "Below Login" prints it after the page (the `footer-home` hook).
- Overlaps with City News (see its README): both add the latest news to the village description; they can run together.

## Original
The unconverted module and its documentation: [`classic-lotgd/villagenews.php`](../../classic-lotgd/villagenews.php),
[`docs/modules/villagenews.md`](../../docs/modules/villagenews.md).
