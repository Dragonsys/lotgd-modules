# Yggdrasil - The Tree Of Life

`classic-lotgd/yggdrasil.php` · **Category:** Valhalla Specials · **Version:** 1.01 · **Author:** Chris Vorndran (Ramius Crystals), Kalisiin modifications
**Requires:** None (written for the Valhalla pack)
**Source:** ValhallaTenPack.zip from dragonprime-reborn.ca

## Summary
A gem sink: at the Tree of Life in a chosen village, players offer gems to Odin for favour (`deathpower`), up to a daily limit, optionally at the cost of forest fights or grave fights.

## What it does
- "Yggdrasil, The Tree of Life" link in the market section of the village set by `where`.
- With at least one gem and fewer than `max` offerings today (default 3), the player can offer a gem.
- Each offering: -1 gem, + a random favour amount within `range` (default 5–20) added to `deathpower`, logged to debuglog. If `take` is on, the player also loses `amnt` forest fights (alive) or grave fights (dead).
- Declining makes Odin "spit at your shadow" (no effect).
- Leaving goes back to the village, or to Valhalla (`runmodule.php?module=valhalla&op=enter`) if the player is dead.
- The daily counter resets at new day; the location follows a village rename.

## Settings
| Setting | Description | Default |
|---|---|---|
| take | Take torments/turns in exchange for favour | 0 |
| amnt | How many torments/turns to take | 1 |
| max | Gems that can be given daily | 3 |
| range | Favour range, written as `x-y` | 5-20 |
| where | Village where it exists | game's village name |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| times | Offerings made today | 0 |

## Hooks
- `village`: tree link in the configured village.
- `changesetting`: follows a village rename.
- `newday`: resets `times`.

## Database & files
None.

## Notes
- With `take` on, turns/grave fights are subtracted without a floor, so they can go negative.
- The exchange step never checks the gem count or the daily limit itself, and counts on the link being offered only when it is allowed.
