# Riding Accident 1.1

`ridingaccident.php` · **Category:** Forest Specials · **Version:** 2.0.1 · **Author:** Fliquid

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A harsh forest event with no choices. A player with a mount has it trip and break a leg, and puts it down: the mount
and its buff are gone for good (no refund), with a news line. A player without a mount trips over a loose branch
instead and finds a gem under it.

## Installing on Resurrection
1. Unzip `ridingaccident.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `ridingaccident.php` in `modules/` and this README in `docs/ridingaccident/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `ridingaccident` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'ridingaccident'` to `resurrection_bundled_modules()` and
   `'ridingaccident' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
Added in the conversion (the original had none); the default keeps the original's behaviour.

| Setting | Description | Type | Default |
|---|---|---|---|
| mountchance | Forest event chance for players with a mount (the accident that loses it) | range 0-100 | 25 |

## Changes from the original
- Version raised from 1.1 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/ridingaccident/ridingaccident.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard; dropped the closing `?>` at the end of the file.
- **Losing the mount.** After `hashorse` is set to 0, the request's mount is reloaded (`$playermount = getmount(...)`),
  so the stat bar no longer shows the dead mount on that page. The mount buff is removed with the game's
  `strip_buff("mount")` (the original unset it from the buff list directly).
- **Chance setting.** Losing a bought mount without warning is severe, so a new setting, `mountchance`, sets the
  event's chance for players who have a mount. A new `collect-events` hook gives the event that chance for them (it
  shares the draw out again exactly as the game's `module_collect_events()` does; an event the game has blocked stays
  at 0). Players without a mount keep the registered 25. The default, 25, is the original's chance for everyone.

## Limits on Resurrection
- Live test: the mount loss (stat bar after the event, the mount buff gone, the stables afterwards).
- The `travel` event (chance 10) is kept registered but never fires: travel events belong to the Cities module, which
  Resurrection does not have.
- The event chance shown in the module's event list is the registered 25; for players with a mount the chance used is
  `mountchance`.
- The news line reads "<name> mount had an accident..." (no possessive), as in the original.

## Original
The unconverted module and its documentation: [`classic-lotgd/ridingaccident.php`](../../classic-lotgd/ridingaccident.php),
[`docs/modules/ridingaccident.md`](../../docs/modules/ridingaccident.md).
