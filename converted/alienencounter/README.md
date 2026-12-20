# Alien Encounter

`alienencounter.php` · **Category:** Forest Events · **Version:** 2.0.1 · **Author:** Eth

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A comic forest event: two small green aliens beam down in front of the player. Greeting them ("Um...Hi?") can end
with them leaving (sometimes dropping a gem), chattering and leaving, zapping the player dead, or abducting the
player, who loses a forest fight. Running away may cost a gem. Once the player has greeted them, the aliens do not
come back until the next new day.

## Installing on Resurrection
1. Unzip `alienencounter.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `alienencounter.php` in `modules/` and this README in `docs/alienencounter/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `alienencounter` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'alienencounter'` to `resurrection_bundled_modules()` and
   `'alienencounter' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Type | Default |
|---|---|---|---|
| alienchance | Raw chance of encountering the aliens | range 0-100, step 5 | 25 |

| Preference | Description | Type | Default |
|---|---|---|---|
| alienencounter | Met (greeted) the aliens today | bool | 0 |

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/alienencounter/alienencounter.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard; dropped the closing `?>` at the end of the file.
- `switch ($type) { case forest: ...}` used the bare word `forest`, an undefined constant (a fatal error on PHP 8, so
  the event could not run). It is now the string `"forest"`.
- The forest event chance was computed (`require_once(...); return alienencounter_test();`), which Resurrection
  refuses at runtime. The event is now registered with the plain chance `"return 25;"`, and a new `collect-events`
  hook gives it, on every draw, the chance `alienencounter_test()` gave in 1.1.2: the `alienchance` setting, or 0 once
  the player has greeted the aliens today. It then shares the draw out among the events again exactly as the game's
  `module_collect_events()` does. An event the game has blocked stays at 0.
- The abduction's forest fight loss stops at 0 (the `turns` column is unsigned; Resurrection's strict database
  refuses a negative value).
- The setting and the pref are cast to integers before they are compared or returned.
- `get_module_pref()`/`set_module_pref()` in the `newday` hook and the event name the module.
- Removed the unused read of the `petshop` module's `haspet` pref.

## Limits on Resurrection
- The event chance shown in the module's event list is the registered 25; the chance actually used is the
  `alienchance` setting (or 0 after the aliens were met today), set by the `collect-events` hook.
- As in the original, only greeting the aliens sets the once-a-day flag; running away does not, so a player who ran
  can meet them again the same day.
- The zap kills without the forest's usual gold or experience loss and links to the Shades, as in the original.
- As in the bundled events, the choices stay GET links (the brief's rule 7 allows that for events).

## Original
The unconverted module and its documentation: [`classic-lotgd/alienencounter.php`](../../classic-lotgd/alienencounter.php),
[`docs/modules/alienencounter.md`](../../docs/modules/alienencounter.md).
