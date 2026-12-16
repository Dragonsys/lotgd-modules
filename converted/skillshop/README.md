# Minzer's Skill Shop

`skillshop.php` · **Category:** Village · **Version:** 3.0.1 · **Author:** Reznarth, updated by Chris Vorndran

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A small shop where Minzer, for gold (`cost` times the player's level), refreshes the player's specialty uses. A refresh
sets the uses to the number the player's skill gives plus one extra. A player may refresh `max` times a day, and only
when the uses are below that number; the count restarts at each new day.

## Installing on Resurrection
1. Copy `skillshop.php` into the game's `modules/` folder.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `skillshop` 3.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'skillshop'` to `resurrection_bundled_modules()` and
   `'skillshop' => '3.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Type | Default |
|---|---|---|---|
| cost | Gold per level of the player for a refresh | int | 1000 |
| max | Refreshes per day | int | 1 |
| race | Minzer's race | text | Elf |
| descrip | What Minzer looks like | textarea | (a short description) |
| mindk | Dragon kills needed before the shop shows | int | 0 |
| shoploc | Where the shop is (village name) | string, 25 | the village's name |

| Preference | Description | Type | Default |
|---|---|---|---|
| refresh | Refreshes taken today | int | 0 |

## Changes from the original
- Version raised from 2.3 to 3.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 3.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/skillshop/skillshop.zip>). Nothing else changed from the tested 3.0.
- Added the entry guard; dropped the closing `?>`. `shoploc` was a `location` setting, which Resurrection refuses; it
  is now a `string` of 25 characters with the same default and follows a renamed village (the original's `changesetting`
  hook is kept, reading its arguments with defaults).
- **The daily limit works.** The original stored a 1 in `refresh` after a refresh, so with `max` above 1 the limit was
  never reached and a player could refresh without end. It now adds 1 each time.
- **Refreshing is a POST.** The link took the gold on a GET. It is now a button in a form with the game's one-use
  action token (scope `skillshop-refresh`). A bare GET, or a form sent twice, takes nothing. A form from before the day
  rolled over is refused (the count restarts at the new day), and the shop's front step starts a due new day first.
- The refresh runs in `resurrection_player_mutation()` with the module's and the specialty module's preference rows
  locked, and checks again what the page checked: a specialty, the daily limit, the gold and that the uses are below the
  skill's number. The gold can never go below 0. The price is part of the form's token context.
- Every `get_module_setting()`/`get_module_pref()`/`set_module_pref()` names the module, and the `newday` hook resets
  `refresh` for the module.

## Limits on Resurrection
- The specialty's `skill` and `uses` are kept by the specialty module (the bundled Dark Arts, Mystical Powers and Thief
  Skills modules do); a specialty module that keeps no `skill` is never "in need" of a refresh.
- A player with no specialty is shown "You do not need to refresh today" and no button.

## Original
The unconverted module and its documentation: [`modules/skillshop.php`](../../modules/skillshop.php),
[`docs/modules/skillshop.md`](../../docs/modules/skillshop.md).
