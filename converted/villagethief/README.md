# Village Thief

`villagethief.php` · **Category:** Village Specials · **Version:** 2.0.1 · **Author:** Eth

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A village random event, at most once a day per player: one of five short scenes (children swarm the player, someone
bumps into them, a stranger drops a basket, a brush against the sleeve, a woman barrels into them) and then a theft roll,
1 in 3 each. The thief takes 1 to `goldloss` percent of the gold on hand, or 1 to `gemsloss` gems (only if the player
has at least that many), or nothing. There are no choices; the player gets a link back to the village.

## Installing on Resurrection
1. Unzip `villagethief.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `villagethief.php` in `modules/` and this README in `docs/villagethief/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `villagethief` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'villagethief'` to `resurrection_bundled_modules()` and
   `'villagethief' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Type | Default |
|---|---|---|---|
| villagechance | Chance of seeing the thief in the village | range 0-100, step 1 | 50 |
| goldloss | Maximum percentage of gold the player can lose | range 0-100, step 1 | 75 |
| gemsloss | Maximum gem loss from the thief | int | 5 |

| Preference | Description | Type | Default |
|---|---|---|---|
| seenthief | Has the player met the thief today | bool | 0 |

## Changes from the original
- Version raised from 1.2 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/villagethief/villagethief.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard; dropped the closing `?>` at the end of the file; added `require_once("lib/http.php")`.
- **`case village:` (breaking on PHP 8).** The event's `switch` used the bare word `village`, a fatal error on PHP 8. It
  is now the string `"village"`.
- **Event chance.** 1.1.2 registered the village event with a computed chance
  (`require_once(...); return villagethief_test();`), which Resurrection refuses at runtime. The event is now
  registered with `"return 50;"`, and a `collect-events` hook gives it, on every draw, what `villagethief_test()` gives
  (0 once the player has met the thief today, else the `villagechance` setting), then shares the draw out among the
  events again as the game's `module_collect_events()` does. A blocked event stays at 0.
- The settings and the preference are read as whole numbers, the gold taken is a whole number kept between 0 and the
  gold on hand, and every `get_module_pref()`/`set_module_pref()` names the module.
- The preference label said "Seen the drunk today?" (left over from another module); it now says "Seen the thief
  today?".

## Limits on Resurrection
- The chance shown in the module's event list is the registered 50; the chance used is set by the `collect-events`
  hook from the `villagechance` setting.
- The scene wording for the helpful stranger is as in the original (the stranger is "fellow" for a female player and
  "lass" for a male one).
- The event ends with a "Return to the village" link (as in the original), so the village page is not shown straight
  after it.

## Original
The unconverted module and its documentation: [`classic-lotgd/villagethief.php`](../../classic-lotgd/villagethief.php),
[`docs/modules/villagethief.md`](../../docs/modules/villagethief.md).
