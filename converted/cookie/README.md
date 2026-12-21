# Thalia's Cookie Stand

`cookie.php` · **Category:** Village Specials · **Version:** 2.0.1 · **Author:** Chris Vorndran

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A village random event: a girl called Thalia offers a free cookie sample from her cart, once a day per player. Taking
it has one of five results (1 in 5 each): lose 1-3 charm, lose 1-4 hitpoints, lose up to 100 gold (or a gem if there
is not enough gold, or gain 1 charm if the player has neither), gain 1-3 forest turns, or gain 1-3 charm. Saying no
does nothing. The flavour of the cookie is picked at random for the text only.

## Installing on Resurrection
1. Unzip `cookie.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts `cookie.php` in
   `modules/` and this README in `docs/cookie/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `cookie` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'cookie'` to `resurrection_bundled_modules()` and
   `'cookie' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
None.

| Preference | Description | Type | Default |
|---|---|---|---|
| count | Has the player had a cookie today | bool | 0 |

## Changes from the original
- Version raised from 1.1 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/cookie/cookie.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard; dropped the closing `?>` at the end of the file.
- **Event chance.** 1.1.2 registered the village event with a computed chance
  (`$count=get_module_pref("count","cookie");return ($count?0:50);`), which Resurrection refuses at runtime. The event
  is now registered with `"return 50;"`, and a `collect-events` hook gives it, on every draw, 0 once the player has had
  a cookie today and 50 otherwise, then shares the draw out among the events again as the game's
  `module_collect_events()` does. A blocked event stays at 0.
- **Cookie flavour.** The flavour was picked with `e_rand(1,5)` from a five-entry list numbered 0-4, so one draw in five
  read an undefined index (a fatal error on Resurrection). It now picks 0-4.
- Charm lost to the embarrassment outcome stops at 0 (`charm` is an unsigned column; the database refuses a negative
  value). The "You lose N charm" line still names the rolled amount.
- The nail scratch can no longer leave the player on 0 hitpoints: the floor is 1 (the original only raised a negative
  result to 1, so 0 stayed 0).
- The preference is read as a whole number and every `get_module_pref()`/`set_module_pref()` names the module.

## Limits on Resurrection
- The chance shown in the module's event list is the registered 50; the chance used is 0 or 50, set by the
  `collect-events` hook.
- The event shows no links of its own after the choice: the player is back on the village page (the event ends with no
  navs).

## Original
The unconverted module and its documentation: [`classic-lotgd/cookie.php`](../../classic-lotgd/cookie.php),
[`docs/modules/cookie.md`](../../docs/modules/cookie.md).
