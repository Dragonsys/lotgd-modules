# Village module switcher

`vmodswitch.php` · **Category:** Village · **Version:** 2.0.1 · **Author:** Simon Welsh

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
Each game day the module picks a few of the active modules that add something to the village, at random. Depending on
the setting, the village page then either hides what those modules add (blocked), or hides what all the other modules add
and shows only the picks (unblocked), so the village looks a little different every day. A list of modules to leave alone
(`%` is a wildcard) is kept. Nothing is ever deactivated: it only holds the village hook of those modules back for the
page.

## Installing on Resurrection
1. Unzip `vmodswitch.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `vmodswitch.php` in `modules/` and this README in `docs/vmodswitch/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `vmodswitch` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'vmodswitch'` to `resurrection_bundled_modules()` and
   `'vmodswitch' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Default |
|---|---|---|
| amount | How many modules to pick each day (0 to 50) | 3 |
| what | Block the picked modules (1) or show only the picked ones (2) | blocked |
| ignore | Modules never blocked and never picked, separated by commas (`%` is a wildcard, letters do not matter) | `extlinks,pvp%,race%,stafflist,tutor,weather` |
| modules | The day's picks (set by the module, shown only) | empty list |

## Changes from the original
- Version raised from 1.1.1 to 2.0.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/vmodswitch/vmodswitch.zip>). Nothing else changed from the tested 2.0.0.
- The module is named `vmodswitch` in lower case (the original file is `Vmodswitch.php`; function names are not case
  sensitive in PHP). The game's settings page accepts only module names that start with a lower-case letter and hold
  lower-case letters, digits and underscores, so a capital V would have made the settings (amount, mode, ignore list)
  impossible to change on the game's own Modules page. A server that already runs the original under the capital name
  installs this as a new module and sets its settings again.
- Added the entry guard and removed the closing `?>`.
- The picks are made from the modules that are active and hook the village, and not the ignored ones nor the switch itself
  (the original picked from every row of the hook table, active or not). The random choice uses the
  game's `e_rand()`; the original's SQL `ORDER BY RAND()` and the old MySQL escape call are gone.
- The original's second village hook, which lifted the blocks at priority 100, cannot exist on Resurrection (the game
  calls only the module's one `_dohook` function, and two hooks with the same function on the same hook replace each
  other). Unblocked mode now blocks only the active village modules that are not picked or ignored, and lifts those blocks
  from a `blockcommentarea` hook that runs right after the village is drawn, so the rest of the page (the stat panel,
  commentary, footer) still gets the hooks of every module. In blocked mode a picked module stays blocked for the whole page.
- Stored picks are read with `unserialize()` allowing no classes, and anything that is not a list of names counts as no
  picks (a damaged setting cannot stop the village page).
- The ignore list handles empty entries, spaces, upper and lower case, and signs that would mean something in a pattern
  (`.`, `(`, `[`, ...) as plain letters. The amount is held to 0 to 50 whatever is stored.
- The `debug()` lines at install and uninstall are kept as in the original.

## Limits on Resurrection
- Blocking works through the game's own `blockmodule()` for the page, so a module that adds to the village from a hook
  other than `village` (for example `village-desc` or a location hook of its own) is not affected.
- The picks are made by the daily maintenance (`newday-runonce`, the game's cron), so the first day after installing has
  no picks until it has run once.

## Original
The unconverted module and its documentation: [`classic-lotgd/Vmodswitch.php`](../../classic-lotgd/Vmodswitch.php),
[`docs/modules/vmodswitch.md`](../../docs/modules/vmodswitch.md).
