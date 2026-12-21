# Squash a Fairy

`squashfairy.php` · **Category:** Forest Specials · **Version:** 2.0.1 · **Author:** Eth

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A small comic forest event: the player sits or steps on a fairy. One of six intros leads to Stand Up or Lift Boot,
and one of five random outcomes follows (the fairy is dead, unconscious or angry). In one outcome of each branch an
angry fairy steals a gem, if the player has one. Every outcome posts a news line, and the event happens at most once
a day.

## Installing on Resurrection
1. Unzip `squashfairy.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `squashfairy.php` in `modules/` and this README in `docs/squashfairy/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `squashfairy` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'squashfairy'` to `resurrection_bundled_modules()` and
   `'squashfairy' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Type | Default |
|---|---|---|---|
| fairychance | Chance of encountering the fairy | range 0-100 | 50 |

| Preference | Description | Type | Default |
|---|---|---|---|
| squashedfairy | Squashed a fairy today (reset each new day) | bool | 0 |

## Changes from the original
- Version raised from 1.1 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/squashfairy/squashfairy.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard; dropped the closing `?>` at the end of the file.
- `case forest:` used the bare word `forest`, an undefined constant (a fatal error on PHP 8, so the event could not
  run). It is now the string `"forest"`. `$from` is always set (`forest.php?`).
- The forest event chance was computed (`require_once(...); return squashfairy_test();`), which Resurrection refuses
  at runtime. The event is now registered with the plain chance `"return 50;"`, and a new `collect-events` hook gives
  it, on every draw, the chance `squashfairy_test()` gave in 1.1.2: the `fairychance` setting, or 0 once the player
  has squashed a fairy today. It then shares the draw out among the events again exactly as the game's
  `module_collect_events()` does. An event the game has blocked stays at 0.
- The first page also answers `op=search` (the forest's search link).
- The setting and the pref are cast to integers; `set_module_pref()` names the module; `op` is read as text.

## Limits on Resurrection
- The event chance shown in the module's event list is the registered 50; the chance actually used is the
  `fairychance` setting (or 0 once squashed today), set by the `collect-events` hook.

## Original
The unconverted module and its documentation: [`classic-lotgd/squashfairy.php`](../../classic-lotgd/squashfairy.php),
[`docs/modules/squashfairy.md`](../../docs/modules/squashfairy.md).
