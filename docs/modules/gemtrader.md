# The Gem Trader

`classic-lotgd/gemtrader.php` · **Category:** Village Specials · **Version:** 1.1 · **Author:** Gary Hartzell
**Requires:** None
**Source:** gemtrader.zip from dragonprime-reborn.ca

## Summary
A village event where a trader offers to buy one gem for a random amount of gold, intended as a gem sink on servers where players hoard gems. Most settings have no default, so it does nothing useful until the admin saves its settings.

## What it does
- Village special event (chance 100).
- If the player has at least one gem, is between `min_level` and `max_level`, and has been visited fewer than `max_times` times today, the trader (`gt_name`, default Don) offers a random `min_gold`–`max_gold` gold for one gem. **Yes** trades one gem for that gold; **No** ends the event.
- Otherwise the player finds something in an alley: a gem (1/5), a piece of tin foil (1/5), 1 gold (2/5), or nothing (1/5).
- The visit counter resets at new day.
- Readme: `modules/gemtrader/gemtrader.txt`.

## Settings
| Setting | Description | Default |
|---|---|---|
| gt_name | Gem trader's name | Don |
| max_times | Maximum visits per day (1–5) | (none) |
| min_gold | Minimum gold offered for a gem | (none) |
| max_gold | Maximum gold offered for a gem | (none) |
| min_level | Minimum player level | 1 |
| max_level | Maximum player level | 15 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| times_visited | Times visited by the trader today | (none) |

## Hooks
- Event hook `village` (chance 100).
- `newday`: resets `times_visited`.

## Database & files
None. The current offer is kept in the player's `specialmisc` field between pages.

## Notes
- `max_times`, `min_gold` and `max_gold` have no defaults. Until saved, `max_times` reads as 0, so the trader never appears and every trigger gives the alley result instead (including a free gem 1 time in 5).
- The "Yes" step doesn't check again that the player still has a gem and trusts the navigation that leads to it.
