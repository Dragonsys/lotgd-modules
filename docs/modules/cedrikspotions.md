# Cedrik's Potion Shop

`modules/cedrikspotions.php` · **Category:** Inn · **Version:** 2.6 · **Author:** Eric Stevens, modifications by Chris Vorndran
**Requires:** None

> **Bundled with Resurrection v1.1.0.** [Legend of the Green Dragon Resurrection](https://git.dragonroost.org/Dragonsys/legend-of-the-green-dragon-resurrection) ships its own modified copy of this module under the same version number, reworked for PHP 8.4 and its security rules. On a Resurrection server, use that copy, not this file. A fresh Resurrection install activates it by default.

## Summary
Modular version of the classic "give Cedrik gems for a potion" bartender option in the inn. Players trade gems for charm, max HP, temporary HP, a specialty reset or a race reset, with configurable prices and effects.

## What it does
- Adds a "Gems" nav under the barkeep's name when talking to the bartender in the inn.
- The player enters a number of gems and picks a potion. Gems are converted to whole doses (excess returned):
  - **Charm** – `charmgain` charm per dose (default 1).
  - **Vitality** – `vitalgain` max HP (and current HP) per dose (default 1). Tracked in `extrahps`; permanent across dragon kills if `carrydk` is on (and, if `globalhp` is active, only if its own `carrydk` allows).
  - **Health** – heals to full, then adds `tempgain` HP per dose above max (default 20).
  - **Forgetfulness** – one dose only; clears the player's specialty.
  - **Transmutation** – one dose only; resets race (choose again on next new day), removes racial buff, and applies "Transmutation Sickness" (attack x`atkmod`, defence x`defmod`, default 0.75 each, for `transmuteturns` rounds, default 10; survives new day if `survive`). Buying again while sick extends the rounds.
- **Pricing:** each potion has its own gem cost (default 2 each). If `random` is on, every potion costs `randcost`, re-rolled each game day between `minrand` and `maxrand`.
- Each potion can be disabled individually.

## Settings
| Setting | Description | Default |
|---|---|---|
| ischarm | Charm potion available | 1 |
| ismax | Vitality potion available | 1 |
| istemp | Health potion available | 1 |
| isforget | Forgetfulness potion available | 1 |
| istrans | Transmutation potion available | 1 |
| charmcost | Gems per Charm dose (1–10) | 2 |
| maxcost | Gems per Vitality dose | 2 |
| tempcost | Gems per Health dose | 2 |
| forgcost | Gems for Forgetfulness | 2 |
| transcost | Gems for Transmutation | 2 |
| random | Use a random daily cost for all potions | 0 |
| minrand | Minimum random cost (1–9) | 2 |
| maxrand | Maximum random cost (2–10) | 5 |
| randcost | Current random cost | 2 |
| transmuteturns | Rounds of transmutation sickness (1–20) | 10 |
| defmod | Sickness defence multiplier | 0.75 |
| atkmod | Sickness attack multiplier | 0.75 |
| survive | Sickness carries over new days | 1 |
| charmgain | Charm per potion | 1 |
| vitalgain | Max HP per potion | 1 |
| tempgain | Current HP per potion | 20 |
| carrydk | Vitality HP carry across dragon kills | 1 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| extrahps | Extra max HP bought | (blank/0) |

## Hooks
- `header-inn` – adds the "Gems" nav on the bartender page.
- `newday-runonce` – rolls the daily random cost.
- `hprecalc` – on dragon kill HP recalculation, excludes bought HP from the total; if `carrydk` is off, also removes them from the carried-over extra and zeroes `extrahps`.

## Database & files
None.

## Notes
- The `randcost` setting type is misspelt `rang` (it still stores a value).
- If the posted `wish` is not 1–5 and random pricing is off, cost stays 0 and the dose calculation divides by zero.
- The "permanent vs temporary" HP wording checks `globalhp`'s `carrydk`, but the actual HP handling here only uses this module's `carrydk`.
