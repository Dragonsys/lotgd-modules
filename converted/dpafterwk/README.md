# Forest Fight DonationPoints

`dpafterwk.php` · **Category:** General · **Version:** 2.0.1 · **Author:** Daisuke

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
Gives donation points (the points spent in the Hunter's Lodge) for a flawless ("perfect") thrill-seeking forest
fight: when a foe found by "Go Thrillseeking" is beaten without having done the player any damage, the player gets `dp`
donation points (default 1) and a line saying so. "WK" in the file name is German shorthand for
Waldkampf (forest fight). It is the sister of `dpafterdk` (donation points for a dragon kill). The text was translated
from German.

## Installing on Resurrection
1. Unzip `dpafterwk.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `dpafterwk.php` in `modules/` and this README in `docs/dpafterwk/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `dpafterwk` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'dpafterwk'` to `resurrection_bundled_modules()` and
   `'dpafterwk' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Default |
|---|---|---|
| dp | Donation points for a perfect forest fight (1-15) | 1 |

| Preference | Description | Default |
|---|---|---|
| thrill | The last forest search was a thrill search (view only) | 0 |

## Changes from the original
- Version raised from 1.0 to 2.0, the download field added (blank), and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/dpafterwk/dpafterwk.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard; dropped the closing `?>`.
- Translated the message and the settings' labels from German into plain English, keeping the meaning and colour
  codes; the module name "WK DonationPoints" is now "Forest Fight DonationPoints", and "Du erhälst N DP's" is now
  "You receive N donation points!". The file is saved as UTF-8 (the original was Latin-1). The setting key is unchanged.
- The `dp` setting is read as a whole number, naming the module (`''` in arithmetic is a TypeError in PHP 8, and inside
  `battle-victory` the most recent module may be another).
- `$args['diddamage']` is read with `?? 0`: a foe from another kind of battle may carry no such key, which is a fatal
  warning on Resurrection; 1.1.2 read the missing key as "no damage", which `0` keeps.
- **It now pays for every flawless thrill fight.** The original read `type=thrill` from the current request, but only
  the thrill-seeking search itself carries it, and on that request the player never strikes (only the surprise round
  runs); every later round is `forest.php?op=fight` with no type. So, in 1.1.2 too, it almost never paid. It now hooks
  `forestsearch`, which fires on every forest search, and stores in the `thrill` preference whether that search was a
  thrill search; `battle-victory` pays when that preference is set, the battle is a forest battle and the foe did no
  damage.

## Limits on Resurrection
- `battle-victory` fires once per foe, so a flawless win over a group of thrill-seeking foes would pay once per foe
  (as in 1.1.2).
- A forest event that starts a fight during a thrill search (for example `cora`) counts as part of that search, so a
  flawless win there pays too.
- The points go into `donation`, the same total staff grants add to, with no debug log line and no `donation` hook
  (as in 1.1.2).

## Original
The unconverted module and its documentation: [`classic-lotgd/dpafterwk.php`](../../classic-lotgd/dpafterwk.php),
[`docs/modules/dpafterwk.md`](../../docs/modules/dpafterwk.md).
