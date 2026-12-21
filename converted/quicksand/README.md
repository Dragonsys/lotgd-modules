# Quicksand

`quicksand.php` · **Category:** Forest Specials · **Version:** 2.0.1 · **Author:** Shannon Brown

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A forest hazard: the player stumbles into quicksand and loses a forest fight on every page of the event while
struggling. They can yell for help or try to wade out (two or three more pages, each costing a forest fight), or
stay perfectly still and be rescued at once, by a passing traveller or by their mount fetching help. Every rescue
leaves the player with 1 hitpoint. A mount that fetches help has a 1 in 20 chance of sinking and being lost for
good. The event only happens to players with at least `dkprot` dragon kills, no more than `ffprot` forest fights
left, and more than `dayprot` days since their last fall.

## Installing on Resurrection
1. Unzip `quicksand.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `quicksand.php` in `modules/` and this README in `docs/quicksand/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `quicksand` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'quicksand'` to `resurrection_bundled_modules()` and
   `'quicksand' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Type | Default |
|---|---|---|---|
| dkprot | Protect users under this many DKs | int | 0 |
| ffprot | Protect users with more than this many remaining fights | int | 10 |
| dayprot | Days between falls (0 = no spacing beyond one a day) | range 0-10 | 5 |

| Preference | Description | Type | Default |
|---|---|---|---|
| lastsink | Days since the player last fell in | int | 0 |
| tcount | Turns they have panicked for (this event) | int | 0 |

## Changes from the original
- Version raised from 1.1 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/quicksand/quicksand.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard; dropped the closing `?>` at the end of the file.
- The forest event chance was computed (`require_once(...); return quicksand_sinktest();`), which Resurrection
  refuses at runtime. The event is now registered with the plain chance `"return 100;"`, and a new `collect-events`
  hook gives it, on every draw, the chance `quicksand_sinktest()` gave in 1.1.2 (0 or 100). It then shares the draw
  out among the events again exactly as the game's `module_collect_events()` does. An event the game has blocked
  stays at 0.
- **Losing the mount.** After `hashorse` is set to 0 (and the mount buff stripped), the request's mount is reloaded
  (`$playermount = getmount(...)`), so the stat bar no longer shows the drowned mount on that page. The mount's name
  for the debug log is read with a default.
- **No mount.** Resurrection's `getmountname()` returns an empty name when there is no mount (1.1.2 returned
  "your "), so the original's test would have sent a player without a mount into the mount rescue (with an empty
  name, and a chance to "lose" a mount they did not have). The test now also checks `hashorse`, and a player without
  a mount gets the traveller rescue as in 1.1.2.
- Settings and prefs are cast to integers before they are compared or counted (they are stored as text); the module
  is named in every `get_module_pref()`/`set_module_pref()`/`get_module_setting()`. `op` is read as text.

## Limits on Resurrection
- The event chance shown in the module's event list is the registered 100; the chance actually used (0 or 100) is set
  by the `collect-events` hook.
- Losing a mount is permanent, with no refund, as in the original.
- As in the original: the panic link on the first page ("HELP!") reopens the first page, which repeats the "you've
  stumbled into some quicksand" text and usually offers the three choices (each page still costs a forest fight).
- With the default `lastsink` of 0 and `dayprot` 5, a new player cannot fall in until their sixth new day, as in the
  original.
- As in the bundled events, the choices stay GET links (the brief's rule 7 allows that for events).

## Original
The unconverted module and its documentation: [`classic-lotgd/quicksand.php`](../../classic-lotgd/quicksand.php),
[`docs/modules/quicksand.md`](../../docs/modules/quicksand.md).
