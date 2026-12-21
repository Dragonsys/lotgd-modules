# Lu-Tze, History Monk

`lutze.php` · **Category:** Forest Specials · **Version:** 2.0.1 · **Author:** Kai Borschinsky

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A forest event based on Lu-Tze, the history monk from Terry Pratchett's Discworld. With no choice for the player, the
monk either takes forest fights or experience from the player into a shared pool (players with many turns or much
experience lose most often), or hands turns or experience from that pool to the player, or simply recites one of his
Rules. Every take or give is announced in the daily news as "an urgent time adjustment".

## Installing on Resurrection
1. Unzip `lutze.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts `lutze.php` in
   `modules/` and this README in `docs/lutze/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `lutze` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'lutze'` to `resurrection_bundled_modules()` and
   `'lutze' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead. That
   skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Type | Description | Default |
|---|---|---|---|
| XPFonds | int | Experience points stored in the pool (running total the module keeps) | 0 |
| FFFonds | int | Forest fights stored in the pool (running total the module keeps) | 0 |

No player preferences.

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/lutze/lutze.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard; removed the closing `?>`.
- The two pool settings are read as integers (`get_module_setting()` returns strings), and every amount rolled with
  `e_rand()` (turns and experience taken or given) is cast to an integer, since `e_rand()` returns a float when its
  limits come from `round()`.

## Limits on Resurrection
- The `travel` event (chance 20) never fires: it belongs to the Cities module, which Resurrection does not have. The
  registration is kept because it is harmless; only the forest event runs.
- The event calls `page_header("Lu-Tze")` itself, as in the original; it only changes the page's title.
- The functions are named `LuTze_...`; PHP function names ignore case, so they still match the module name `lutze`.

## Original
The unconverted module and its documentation: [`classic-lotgd/lutze.php`](../../classic-lotgd/lutze.php),
[`docs/modules/lutze.md`](../../docs/modules/lutze.md).
