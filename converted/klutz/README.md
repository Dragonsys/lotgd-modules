# Village Klutz

`klutz.php` · **Category:** Village Specials · **Version:** 2.0.1 · **Author:** Shannon Brown

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A village random event with no choices: a clumsy lady bumps into the player and the player helps her gather her
belongings. There is a 1 in 4 chance she gives 1 gem as thanks, at most once a day per player. The chance of the event
itself is `max(1, (200 - dragon kills) / 2)`: 100 for a new player, falling as the player's dragon kills rise.

## Installing on Resurrection
1. Copy `klutz.php` into the game's `modules/` folder.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `klutz` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'klutz'` to `resurrection_bundled_modules()` and
   `'klutz' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
None.

| Preference | Description | Type | Default |
|---|---|---|---|
| gotgem | Has the player received a gem today | bool | 0 |

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/klutz/klutz.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard; dropped the closing `?>` at the end of the file.
- **Event chance.** 1.1.2 registered the village event with a chance computed from the player's dragon kills
  (`return (max(1,(200-$session['user']['dragonkills'])/2));`), which Resurrection refuses at runtime. The event is now
  registered with `"return 100;"`, and a `collect-events` hook gives it, on every draw, the original chance for the
  player, then shares the draw out among the events again as the game's `module_collect_events()` does. A blocked event
  stays at 0.
- The preference is read as a whole number and every `get_module_pref()`/`set_module_pref()` names the module; the
  unused `global $session` in `klutz_install()` is gone.

## Limits on Resurrection
- The chance shown in the module's event list is the registered 100; the chance used is the player's, set by the
  `collect-events` hook.
- The chance can be a half value (for example 99.5 with one dragon kill); the game's share-out accepts it.
- The event shows no links of its own: after it the player is on the village page.

## Original
The unconverted module and its documentation: [`classic-lotgd/klutz.php`](../../classic-lotgd/klutz.php),
[`docs/modules/klutz.md`](../../docs/modules/klutz.md).
