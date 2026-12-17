# Amulet of Fingol

`fingol.php` · **Category:** Lodge · **Version:** 2.0.1 · **Author:** JT Traub

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A Hunter's Lodge item: an amulet bought with donation points (lodge points). For a random number of game days (the
`days` setting, plus or minus 2, at least 1 and at most 12) it gives 1 to 3 extra forest fights each morning and an
all-day buff of 5-10% attack and the rest of 15% defence (the buff can be switched off for master fights and PvP). When
the days are up the amulet vanishes and the player can buy another. The amulet does nothing until the next new day, so it
has no effect on the day it is bought.

## Installing on Resurrection
1. Copy `fingol.php` into the game's `modules/` folder.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `fingol` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'fingol'` to `resurrection_bundled_modules()` and
   `'fingol' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Type | Default |
|---|---|---|---|
| days | Average number of game days the amulet lasts | range 1-10 | 3 |
| cost | Amulet cost in donation points | whole number 0-1000000 | 150 |
| trainapply | Amulet helps in master fights | yes/no | Yes |
| pvpapply | Amulet helps in PvP | yes/no | Yes |

| Preference | Description | Type | Default |
|---|---|---|---|
| hasamulet | Player has an amulet | yes/no | No |
| amuletdays | Days the player has had the amulet | whole number | 0 |
| curdays | Days the current amulet will last | whole number | 0 |

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/fingol/fingol.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard and dropped the closing `?>`.
- **Buying is a POST that spends the points correctly.** The original's "Yes" page took the points on any visit to its
  address and checked neither the points nor whether the player already had an amulet, so a direct link spent points the
  player did not have (the balance could go past what was earned) or sold a second amulet over the first. The Lodge link
  now opens the offer with one button, "Yes, buy an Amulet of Fingol", a form with the game's one-use action token (scope
  `fingol-buy`). The purchase runs in `resurrection_player_mutation()` and checks again, on the locked account, that
  the player has no amulet and has the points. A bare GET of the confirming address, a form sent twice, a form from
  before the points were spent elsewhere or an amulet was bought, and a forged post change nothing. "No" is still a link.
- A new amulet starts its day counter at 0 (a counter left over from an old amulet is cleared).
- A player who already wears an amulet is told so, instead of the "not enough points" line the original showed.
- A price set below 0 behind the settings page's back counts as 0 (it could have paid points out); the `cost` setting is
  now a whole number from 0 to 1000000. The days setting's random range cannot invert.
- The preferences are cast to integers (a preference that was never stored is an empty string, which PHP 8 refuses in
  arithmetic) and the master-fight and PvP flags are cast to 0 or 1 for the buff.
- The purchase is written to the debug log ("spent N donation points on an Amulet of Fingol that lasts D days").
- The description in the Lodge's points list prints the same text with the price and the average days read through
  the same helpers.

## Limits on Resurrection
- The buff has no `survivenewday`, so Resurrection removes it at the next new day, as the original intended; the amulet
  puts a fresh one on each morning while it lasts.
- `amuletru`, a similar module, is not part of this batch (Not planned in favour of this one).

## Original
The unconverted module and its documentation: [`modules/fingol.php`](../../modules/fingol.php),
[`docs/modules/fingol.md`](../../docs/modules/fingol.md).
