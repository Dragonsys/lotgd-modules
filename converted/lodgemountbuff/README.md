# Extended Mount Buff Rounds

`lodgemountbuff.php` · **Category:** Lodge · **Version:** 2.0.1 · **Author:** Iori, using Extra Forest Fights as a template

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A Hunter's Lodge item: for donation points (default 200) the player's mount buff lasts a percentage longer (default 50%) for
a number of game days (default 20). Each new day the mount's buff gets the extra rounds, and the player is told how many
days are left. The bonus starts the game day after the purchase.

## Installing on Resurrection
1. Copy `lodgemountbuff.php` into the game's `modules/` folder.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `lodgemountbuff` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'lodgemountbuff'` to `resurrection_bundled_modules()` and
   `'lodgemountbuff' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Type | Default |
|---|---|---|---|
| points | Donation points for the purchase | whole number 0-1000000 | 200 |
| percent | Percent more rounds | 5 to 200 in steps of 5 | 50 |
| length | Days the purchase lasts | whole number 1-365 | 20 |

| Preference | Description | Type | Default |
|---|---|---|---|
| left | Days left on the purchase | whole number 0-365 | 0 |

## Changes from the original
- Version raised from 1.01 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/lodgemountbuff/lodgemountbuff.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard and dropped the closing `?>`.
- **Buying is a POST that spends the points correctly** (scope `lodgemountbuff-buy`): one-use action token, the points and
  "no purchase running" rechecked on the locked account, a refusal with a way back, the purchase written to the debug log, a
  negative price counted as 0. The offer page of a player whose purchase is running shows the days left and no button.
- **The extra rounds are a whole number.** The original computed the longer buff with `ceil()`, which gives a float;
  Resurrection's buff validation accepts only whole rounds, so the buff would have been refused. The rounds are now cast to a
  whole number and held to the game's limit of 100000.
- Only the mount's buff is lengthened, and only when it has a fixed number of rounds (a permanent buff of -1 is left alone).
  Other buffs with rounds, such as a drug or potion buff, are not touched.
- The buff is lengthened from the mount's own base each day, so it does not compound over the days and a changed mount gets
  its own lengthened buff. The mount buff is applied before the new-day hooks run, so exactly `length` days are lengthened:
  the day after the purchase through the last paid day. A stored value below 0 is read as no purchase.

## Limits on Resurrection
None known.

## Original
The unconverted module and its documentation: [`modules/lodgemountbuff.php`](../../modules/lodgemountbuff.php),
[`docs/modules/lodgemountbuff.md`](../../docs/modules/lodgemountbuff.md).
