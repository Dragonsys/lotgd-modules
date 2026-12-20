# Tunnel

`classic-lotgd/tunnel.php` · **Category:** Graveyard · **Version:** 20070509 · **Author:** Sixf00t4 - enhanced by enderwiggin and eth
**Requires:** None (optional: alignment)
**Source:** tunnel.zip from dragonprime-reborn.ca

## Summary
Gives dead players another way out of the Shades: pay torments to climb Hades' tunnel, with a random outcome that may resurrect them, send them back, cost them favor, or make them fight a monster for their freedom.

## What it does
- **Shades**: "Take the tunnel" link while the player has attempts left today (`attempts`, default 1).
- Taking the tunnel costs `gf` torments (default 5) and rolls 1–10:
  - 1, 3, 4: fail and return to the graveyard.
  - 2: Ramius takes all favor.
  - 5: escape (resurrected via a new day).
  - 6: escape, plus a chance of `gems` gems (see Notes).
  - 7, 8, 9: fight Cerberus, the Minotaur or a Yama King using soul points as HP; winning gives level-based experience (14–172) and escape; losing sets torments to 0. Running is impossible.
  - 10: alignment above 50 (from the `alignment` module, or a random 1–100 without it): an angel lifts the player out; otherwise Ramius drags them back.
- On the new day after an escape the player gets +100 favor (offsets the core resurrection favor cost). Attempts reset each new day.

## Settings
| Setting | Description | Default |
|---|---|---|
| gemchance | Chance to find gems on success | 33 |
| attempts | Tunnel attempts allowed per day | 1 |
| gems | Gems given on success | 1 |
| gf | Grave fights (torments) it costs to try | 5 |
| hades | Who runs the tunnel | `4Hades |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| escaped | Has the user escaped | 0 |
| attempts | Tunnel attempts today | 0 |

## Hooks
- `footer-shades` – tunnel link.
- `newday` – favor refund after an escape, resets attempts.

## Database & files
None (reads the spouse's name from `accounts`).

## Notes
- The gem roll is inverted: gems are given when `gemchance <= rand(0,100)`, so with 33 the chance is about 67%. The message says "a gem" whenever `gems` is non-zero.
- Monster stats come from 15-element arrays indexed by level (some by level + 1), so at level 14–15 some entries are missing and the stat becomes 0.
- Escape (about 4 in 10 attempts including won fights) bypasses the normal favor requirement for resurrection.
