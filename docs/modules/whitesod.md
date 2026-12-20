# White Screen of Death

`classic-lotgd/whitesod.php` · **Category:** Forest Specials · **Version:** 3.0 · **Author:** DaveS
**Requires:** None
**Source:** whitesod.zip from dragonprime-reborn.ca

## Summary
A joke forest encounter: the "White Screen of Death" (a nod to blank-page server errors) attacks as a monster matched to the player's stats and may steal forest turns during the fight. Once per day, for players above a set level.

## What it does
- Forest event (chance 100) for players whose level is above `levellimit` (default 5) and who have not met it today.
- The only choice is to fight. The monster has the player's attack, 90% of their defense, 95–104% of their max hitpoints, and level one below theirs.
- Each fight round, if the player has more than 5 turns, there is a 1 in `forestf` (default 8) chance it steals a forest turn.
- **Victory**: experience = level x 44 + 4 per dragon kill, +250 gold, +1 forest turn, news entry.
- **Defeat**: the player dies, loses all gold on hand and 10% experience, news entry with a taunt.
- Blocks the `strigoitower` module's auto-fight links during the battle.

## Settings
| Setting | Description | Default |
|---|---|---|
| forestf | One in X chance to lose a turn each round | 8 |
| levellimit | Player must be above this level to meet it | 5 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| whitescreen | Seen the White Screen today | 0 |

## Hooks
- `newday`: resets `whitescreen`.
- Event hook `forest`: chance 100 via `whitesod_chance()` (0 if already seen today or level <= `levellimit`).

## Database & files
None.

## Notes
- The settings description says "must be before encountering", but the check is `level <= levellimit` returns 0, so level 5 players do not see it; only level 6+.
- The turn theft is rolled on every fight page, including the first attack round.
