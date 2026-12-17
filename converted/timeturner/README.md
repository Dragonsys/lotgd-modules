# Time Turner

`timeturner.php` · **Category:** Lodge · **Version:** 2.0.1 · **Author:** JT Traub

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A Hunter's Lodge item: for donation points (default 500) a player buys a Time Turner. Breaking one in the village gives an
extra new day at once, with fresh turns and hitpoints, but adds days of feebleness (`daysperuse`, default 3). Feebleness
counts down one day per new day; once it reaches `maxdays` (default 5) a Feeble buff cuts the player's attack, defense and
damage to a quarter, and the buff stays until the feebleness has run out.

## Installing on Resurrection
1. Copy `timeturner.php` into the game's `modules/` folder.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `timeturner` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'timeturner'` to `resurrection_bundled_modules()` and
   `'timeturner' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Type | Default |
|---|---|---|---|
| cost | Donation points for one Time Turner | whole number 0-1000000 | 500 |
| maxdays | Days of feebleness after which the effects show | 3 to 20 | 5 |
| daysperuse | Days of feebleness one use adds | 3 to 20 | 3 |

| Preference | Description | Type | Default |
|---|---|---|---|
| count | Time Turners the player holds | whole number 0-1000000 | 0 |
| feeble | Days of feebleness built up | whole number 0-10000 | 0 |
| affected | Whether the Feeble buff is in effect | yes/no | no |

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/timeturner/timeturner.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard and dropped the closing `?>`.
- **Buying is a POST that spends the points correctly** (scope `timeturner-buy`): one-use action token, points rechecked on
  the locked account, a refusal with a way back, a negative price counted as 0, the purchase written to the debug log.
- **Using one is a POST and runs the game's real new day.** The original reset the player's day marker and counters itself.
  The village link now opens a page with one POST button (scope `timeturner-use`). The press, in one locked update, uses up
  a Time Turner, adds the feebleness, lowers the age by one (the new day adds it back, as the original did), writes the debug
  log, and sets the day marker to yesterday so that the game's own `newday.php` is due once; its Continue link goes there,
  and the new day sets today's marker. The turns, hitpoints, daily hooks and buffs are the game's own.
- It cannot be repeated by reloading or by sending the form again: the token is used once, the count goes down in the same
  update, a use while a new day is already due is refused (with a link to begin that day), and a stale form is refused. A
  form is also refused for a dead player, during an event or stored fight, and with no Time Turner left.
- The feebleness counter: a stored value below 0 is put right at the next new day (counters reset to 0 and no buff). The day
  the count reaches 0 still has the buff, as in the original; the next day has none.
- The Lodge purchase page now has a "Return to the Lodge" link on the offer page too.

## Limits on Resurrection
As in the original, the Feeble buff is suspended in training and PvP fights (it has no `allowintrain` or `allowinpvp` flag),
and the "Your muscles ache" warning after a use is shown whenever the feebleness is above `maxdays` - `daysperuse` - 1.

## Original
The unconverted module and its documentation: [`modules/timeturner.php`](../../modules/timeturner.php),
[`docs/modules/timeturner.md`](../../docs/modules/timeturner.md).
