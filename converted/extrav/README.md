# Exhausted Traveller

`extrav.php` · **Category:** Forest Specials · **Version:** 1.0.1 · **Author:** Chris Vorndran

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A forest event: a tall traveller offers to swap his blanket-covered mount for yours, sight unseen. It only happens if
you have a mount, at least one mount is marked as tradeable (and, with `dkbase`, within your dragon kills), and a
1-100 roll is below `ch`. Trading gives you a random tradeable mount; the difference in the two mounts' gold and gem
prices, times `mult`, is paid to you or taken from you (never below 0). Departing shows what he was offering. Staff
mark the tradeable mounts in the mount editor ("Exhausted Traveller Mount Prefs").

## Installing on Resurrection
1. Unzip `extrav.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts `extrav.php` in
   `modules/` and this README in `docs/extrav/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `extrav` 1.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'extrav'` to `resurrection_bundled_modules()` and
   `'extrav' => '1.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Default |
|---|---|---|
| dkbase | Tradeable mounts are limited by their dragon-kill cost | Yes |
| mult | Rate at which the trade-in is valued (0-1) | .66 |
| ch | Chance (1-100) that the traveller shows up once the event fires | 50 |

| Mount preference | Description | Default |
|---|---|---|
| ist | This mount can be carried by the Exhausted Traveller | No |

## Changes from the original
- Version raised from 0.66 to 1.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 1.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/extrav/extrav.zip>). Nothing else changed from the tested 1.0.
- Added the entry guard.
- Added an empty `extrav_dohook()` (the module registers no hooks; it is there so nothing looks for a missing
  function).
- SQL: the player's mount id, the dragon-kill limit and the random seed are bound parameters, no longer written into
  the query text.
- A player without a mount (no row for mount 0) and a server with no tradeable mount no longer read keys of `false`
  (a warning, which stops the page on Resurrection): the missing values count as none, so the "left your keys
  behind" text shows, as in 1.1.2.
- Prices, `mult` and `ch` are cast to numbers and the gold and gem amounts to integers (`round()` returned floats;
  settings are text).
- After a trade the module loads the new mount for the page (`getmount()`, as the stables do), so the stat bar shows
  the new mount at once (it showed the old one until the next page, and a player whose mount was gone by the time of
  the trade got an error page).

## Limits on Resurrection
- **The travel event never fires.** The module also registers itself as a `travel` event, which belongs to the Cities
  module; Resurrection has no Cities module, so only the forest event runs. The registration is kept because it is
  harmless.
- As in 1.1.2, the new mount's buff is not applied at the trade: the old mount's buff stays until the next new day,
  which gives the new mount's buff.
- As in 1.1.2, each page picks a fresh random mount, so what "Depart" reveals is not necessarily what "Trade" would
  have given.

## Original
The unconverted module and its documentation: [`classic-lotgd/extrav.php`](../../classic-lotgd/extrav.php),
[`docs/modules/extrav.md`](../../docs/modules/extrav.md).
