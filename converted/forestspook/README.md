# Forest Spook

`forestspook.php` · **Category:** Forest Specials · **Version:** 2.0.1 · **Author:** Eth

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A light-hearted forest event: a ghost approaches, and the player can yell "Boo!" at it or run away. Yelling usually
does nothing (the ghost floats off, is ignored or laughs); sometimes the ghost yells back and the player flees,
losing a forest fight, or it floats through the player and the news says they were slimed. It happens once a game
day.

## Installing on Resurrection
1. Unzip `forestspook.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `forestspook.php` in `modules/` and this README in `docs/forestspook/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `forestspook` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'forestspook'` to `resurrection_bundled_modules()` and
   `'forestspook' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Type | Default |
|---|---|---|---|
| spookchance | Chance of encountering the spook | range 0-100, step 5 | 50 |

| Preference | Description | Type | Default |
|---|---|---|---|
| seenspook | Seen the spook today | bool | 0 |

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/forestspook/forestspook.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard; dropped the closing `?>` at the end of the file.
- `switch ($type) { case forest: ...}` used the bare word `forest`, an undefined constant (a fatal error on PHP 8, so
  the event could not run). It is now the string `"forest"`.
- The forest event chance was computed (`require_once(...); return forestspook_test();`), which Resurrection refuses
  at runtime. The event is now registered with the plain chance `"return 50;"`, and a new `collect-events` hook gives
  it, on every draw, the chance `forestspook_test()` gave in 1.1.2: the `spookchance` setting, or 0 once seen today.
  It then shares the draw out among the events again exactly as the game's `module_collect_events()` does. An event
  the game has blocked stays at 0.
- The `newday` reset checked a setting `spookencounter` that the module never declares; it read as empty, so the
  reset always happened. The reset now happens without that check (same behaviour).
- `$from` is set for every event type (it was only set for `forest`, the only type registered).
- The first page also answers `op=search` (the forest's search link), as converted alienencounter does.
- The setting and the pref are cast to integers; `get_module_setting()`/`set_module_pref()` name the module.

## Limits on Resurrection
- As in the original, `seenspook` is set only when the player picks an option, so leaving at the first screen does not
  use up the day's encounter.
- The event chance shown in the module's event list is the registered 50; the chance actually used is the
  `spookchance` setting (or 0 once seen today), set by the `collect-events` hook.
- As in the bundled events, the choices stay GET links (the brief's rule 7 allows that for events).

## Original
The unconverted module and its documentation: [`classic-lotgd/forestspook.php`](../../classic-lotgd/forestspook.php),
[`docs/modules/forestspook.md`](../../docs/modules/forestspook.md).
