# Popcorn

`classic-lotgd/popcorn.php` · **Category:** Amusement Park · **Version:** 1.11 · **Author:** Kalazaar, with text edits by Vanessa, tweaks by DaveS
**Requires:** amusementpark, parkprizes
**Source:** amusementpark0.zip from dragonprime-reborn.ca

## Summary
Amusement Park refreshment stall selling popcorn for small random bonuses, plus a park event where the player steps in spilled popcorn.

## Resurrection compatibility
**Not planned for conversion.** I have no plans to convert the popcorn stall.

## What it does
- **Refreshments nav** (street 3). Popcorn costs `gold` (default 20); up to `maxvisit` (default 4) per day. Each box, 1 in 3 each: 12-round defense x1.05 buff, +1 gem, or +1 forest fight.
- Visiting the stall after the daily limit: -2 charm, -1 turn, 15-round defense x0.95 "Greed" debuff and a news line (each visit).
- **Park event**: players without a ticket are pointed to the ticket booth. Ticket holders step in popcorn, 1 in 6 each: lose 6% of current HP; -2 charm; +2 charm; a link to the stall; a free popcorn (1 in 3 each: -2 charm, 15-round defense x0.85 debuff, -1 charm); or "gain" 6% HP.
- The event chance drops from 100 to 66, 33 and 0 as the player sees it; a new day restores it.

## Settings
| Setting | Description | Default |
|---|---|---|
| name | Stall name | Popcorn |
| gold | Cost in gold | 20 |
| owner | Who runs the stall | Rosey |
| maxvisit | Popcorn per day | 4 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| eaten | Popcorn eaten today | 0 |
| freepopcorn | Times the event fired today | 0 |

## Hooks
- `amusementpark-street3`: stall nav.
- `newday`: resets counters, restores event chance.
- Event hook `amusementpark` (chance changed at runtime).

## Database & files
No tables.

## Notes
- **Balance:** about 1 gem per 3 boxes at 20 gold each, i.e. roughly 60 gold per gem.
- The event chance is changed with `module_addeventhook()`, which rewrites the global event row for all players, not just the current one.
- The HP-gain outcome writes to `$sesson` (typo), so no HP is gained. `$op==httpget('op')` is a comparison, leaving `$op` undefined.
