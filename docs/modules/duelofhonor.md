# Duel of Honor

`classic-lotgd/duelofhonor.php` · **Category:** Forest Specials · **Version:** 1.0 · **Author:** Eth
**Requires:** None (optional: alignment)
**Source:** duelofhonor.zip from dragonprime-reborn.ca

## Summary
A forest event where an offended young nobleman challenges the player to a duel. Winning lets the player spare him (gem and experience) or kill him (gold, maybe a gem, alignment loss).

## What it does
- Forest event, chance `findchance` (default 60), once per day after a duel is finished.
- **Refuse**: the noble runs off; nothing happens.
- **Duel**: a fight against an "Insolent Noble" of the player's level with health equal to the player's max hitpoints and attack/defence from a fixed per-level table. Running is not possible.
  - **Victory → Spare**: +1 gem, + level × 15 experience, alignment + `aligngood`; news entry.
  - **Victory → Dispatch**: + level × 35 gold, 50% chance of +1 gem, no experience, alignment - `alignbad`; news entry.
  - **Defeat**: 50% the player is killed and loses all gold; otherwise left at 1 hitpoint and loses 1 forest fight. News entry either way.

## Settings
| Setting | Description | Default |
|---|---|---|
| findchance | Chance of encountering the noble | 60 |
| aligngood | Alignment points for sparing him (needs alignment) | 1 |
| alignbad | Alignment points lost for killing him (needs alignment) | 1 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| dueled | Dueled the noble today | 0 |

## Hooks
- `newday` – resets `dueled`.
- Event hook `forest` – chance from `duelofhonor_test()`.

## Database & files
None. Readme in `modules/duelofhonor/readme.txt` (drop-in install only).

## Notes
- `runevent` uses `case forest:` (unquoted constant), which throws an Error on PHP 8.
- The stat tables are indexed by level with 15 entries (0–14), so at level 15 the noble's attack and defence are undefined (0).
- `dueled` is only set after sparing or killing him; refusing or losing lets the event recur the same day.
