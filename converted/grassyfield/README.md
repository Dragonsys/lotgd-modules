# Grassy Field

`grassyfield.php` · **Category:** Forest Specials · **Version:** 2.0.1 · **Author:** Sean McKillion, modified by Eric Stevens & JT Traub

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A peaceful forest event from the 1.1 core. The player finds a grassy field and is healed to full. A player with a
mount also has the mount's buff recharged and is sobered up, at the cost of one forest fight. Reloading the field
only shows "you relax a while", and there is a small chat area for the players lounging there.

## Installing on Resurrection
1. Unzip `grassyfield.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `grassyfield.php` in `modules/` and this README in `docs/grassyfield/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `grassyfield` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'grassyfield'` to `resurrection_bundled_modules()` and
   `'grassyfield' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
None.

## Changes from the original
- Version raised from 1.1 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/grassyfield/grassyfield.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard; dropped the closing `?>` at the end of the file.
- The forest event chance was computed (`require_once(...); return grassyfield_percent();`), which Resurrection refuses
  at runtime. The event is now registered with the plain chance `"return 40;"`, and a new `collect-events` hook gives
  it, on every draw, the chance `grassyfield_percent()` gave in 1.1.2: 40, or 100 when the player has a mount whose
  current buff rounds are above half of its maximum. It then shares the draw out among the events again exactly as
  the game's `module_collect_events()` does. An event the game has blocked stays at 0.
- **The mount's buff** was read with `unserialize()` from `$playermount['mountbuff']`, without checking that there was
  a mount row (reading an offset of `false` is a PHP 8 warning). It is now read with the game's own
  `\Resurrection\Security\ScalarState::read()` (as the new day does), and an empty array when there is no mount or no
  buff. A mount without a buff is no longer passed to `apply_buff()` (the game refuses an empty buff and the page
  would stop); the heal, sobering and forest fight cost still apply.
- The mount's `recharge`/`partrecharge` texts are read with defaults.
- The forest fight cost stops at 0 (the `turns` column is unsigned; 1.1.2 could store -1, Resurrection's strict
  database refuses it). The text still says a forest fight is lost.
- Removed the HTML (`<br>`) from the author.

## Limits on Resurrection
- Worth a live test: the mount recharge (the buff is re-applied from the mount editor's stored buff), the `soberup`
  hook (only modules that handle it, such as a drinks module, sober the player), and the chat area (its form posts
  back to the forest page while the event is open, as the Dark Horse Tavern's tables do).
- As in the original, the 100 chance applies when the mount still has *more* than half its rounds.
- The event chance shown in the module's event list is the registered 40; the chance actually used (40 or 100) is
  set by the `collect-events` hook.
- The mount itself does not change, so nothing reloads `$playermount`.

## Original
The unconverted module and its documentation: [`classic-lotgd/grassyfield.php`](../../classic-lotgd/grassyfield.php),
[`docs/modules/grassyfield.md`](../../docs/modules/grassyfield.md).
