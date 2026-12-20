# Drunk Stumble

`classic-lotgd/drunkstumble.php` · **Category:** Village Specials · **Version:** 1.2 · **Author:** Qwyxzl
**Requires:** drinks 1.0 (core module)
**Source:** drunkstumble0.zip from dragonprime-reborn.ca

## Summary
A village event where a drunk player stumbles around and may lose gold, gems, a forest fight or charm. The drunker the player, the worse the outcome.

## What it does
- Village event, chance `howoften` (default 50). Limited to `maxstumbles` (default 3) per day.
- The roll is 1–100 plus the player's `drunkeness` from the drinks module:
  - up to 70: trips over a rock; chance equal to drunkenness of losing charm.
  - 71–120: bumps into someone (a random bartender, bard, barmaid, master, MightyE or random player name) and loses between drunkenness/2 and drunkenness/2 + `goldloss` gold, plus charm.
  - 121–170: falls on their face and loses 1 to `gemloss` gems, plus charm.
  - over 170: lands in a horse trough and loses a forest fight, or, with no turns left, is robbed of gold and gems; plus charm.
- Charm loss is 1 to `charmloss`, never below 0. If `addtonews` is on, a news line reports who laughed at the player.
- Each event is written to the debug log with the roll details.

## Settings
| Setting | Description | Default |
|---|---|---|
| dkmin | DK at which stumbling starts | 0 |
| levelmin | Level at which stumbling starts (1–15) | 1 |
| dkmax | DK at which stumbling stops (0 = never) | 0 |
| howoften | Event chance (5–100) | 50 |
| maxstumbles | Max stumbles per day (0 = unlimited) | 3 |
| goldloss | Range of gold a player can lose | 100 |
| gemloss | Max gems lost (1–10) | 1 |
| charmloss | Max charm lost (1–10) | 1 |
| addtonews | Add a news message on charm loss | No |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| numstumbles | Times stumbled today | 0 |

## Hooks
- `newday` – resets `numstumbles`.
- Event hook `village` – chance `howoften`.

## Database & files
Reads random names from `masters` and `accounts`.

## Notes
- The event sets `specialinc` to `module:stumble` instead of `module:drunkstumble`, so the "Continue" step (and the case where the daily limit stops the event) does not route back to this module.
- The DK/level limits are only checked when `dkmax` is non-zero, and `levelmin` is compared against dragon kills rather than level.
- `if($amountgemloss = 1)` is an assignment, so the text always says 1 gem was lost (even when 0 or several were taken).
- Declares global helper functions `does_stumble()`, `lose_charm()` and `get_name()`, which may clash with other modules using the same names.
