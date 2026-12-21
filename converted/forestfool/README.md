# Forest Fool

`forestfool.php` · **Category:** Forest Specials · **Version:** 2.0.1 · **Author:** Eth

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A silly forest event: another player, picked at random, jumps out of the bushes and hits the player in the face with
a cream pie, tomato, wet trout, baby diaper or smelly sock, and the news reports it. Sometimes the fool drops a gem
(1 in 5). If there is no other player, an unnamed "leering young fop" does it instead (no news, no gem). It happens
once per new day or once per dragon kill, as set.

## Installing on Resurrection
1. Unzip `forestfool.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `forestfool.php` in `modules/`, the `forestfool/` folder in `modules/` and this README in `docs/forestfool/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `forestfool` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'forestfool'` to `resurrection_bundled_modules()` and
   `'forestfool' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Type | Default |
|---|---|---|---|
| creepchance | Chance to appear | range 0-100 | 25 |
| happenwhen | Happen once per New Day (0) or Dragon Kill (1) | enum | 0 |

| Preference | Description | Type | Default |
|---|---|---|---|
| beenspooked | Has had the event already | bool | 0 |

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/forestfool/forestfool.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard; dropped the closing `?>` at the end of the file. The `forestfool/` folder holds only the
  original `readme.txt`, copied unchanged.
- `switch ($type) { case forest: ...}` used the bare word `forest`, an undefined constant (a fatal error on PHP 8, so
  the event could not run). It is now the string `"forest"`.
- **The player query.** It put the player's account id and an `e_rand()` seed into the SQL text
  (`acctid <> ...`, `ORDER BY rand(...)`); the account id is now a bound parameter and the order is `ORDER BY RAND()`.
  It still picks one unlocked, living player other than the current one, as before.
- **No other player.** With no row, the original read `$row['name']` and `$row['sex']` from `false` before checking
  the count (a PHP 8 warning, so the page stopped). The name and pronoun are now read only when a player was found;
  with none, the young fop appears as intended.
- The forest event chance was computed (`require_once(...); return forestfool_test();`), which Resurrection refuses
  at runtime. The event is now registered with the plain chance `"return 25;"`, and a new `collect-events` hook gives
  it, on every draw, the chance `forestfool_test()` gave in 1.1.2: the `creepchance` setting, or 0 once the player
  has had the event. It then shares the draw out among the events again exactly as the game's
  `module_collect_events()` does. An event the game has blocked stays at 0.
- The first page also answers `op=search` (the forest's search link), as converted alienencounter does.
- Settings and the pref are cast to integers; `get_module_setting()`/`set_module_pref()` name the module.

## Limits on Resurrection
- As in the original, the news line names an uninvolved, randomly picked player as the prankster, without their
  knowledge.
- The event chance shown in the module's event list is the registered 25; the chance actually used is the
  `creepchance` setting (or 0 once had), set by the `collect-events` hook.

## Original
The unconverted module and its documentation: [`classic-lotgd/forestfool.php`](../../classic-lotgd/forestfool.php),
[`classic-lotgd/forestfool/`](../../classic-lotgd/forestfool/), [`docs/modules/forestfool.md`](../../docs/modules/forestfool.md).
