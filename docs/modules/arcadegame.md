# Arcade Game

`classic-lotgd/arcadegame.php` · **Category:** Inn · **Version:** 0.7 · **Author:** Maeher
**Requires:** None (respects the breakin module's guilt flag if installed)
**Source:** arcadegame0.zip from dragonprime-reborn.ca

## Summary
An arcade machine in the inn. Players pay a few gold to play for small random effects and a shared progressive jackpot, or hit the machine hoping for change.

## What it does
- **Inn**: "Arcade-Game" navs: Play (price `price`, default 10 gold) and "Hit it!". Hidden if the breakin module marks the player as guilty.
- **Play** (up to `playcount` times per day, default 3): the price is added to a server-wide jackpot. Then:
  - 1 in `chance` (default 600): win the whole jackpot (news line), jackpot resets to 0.
  - Otherwise 1 in 8 each: lose a forest turn; gain a forest turn; a 15-round "Videogame Rage" buff (attack ×1.2, defense ×0.8); remaining 5 in 8 nothing.
  - On the last allowed play the machine breaks ("Out of order") for the rest of the day.
- **Hit it!** (free, while the machine still works): 1 in 6 chance to get level × (`minchange`..`maxchange`) gold (default 5–15 per level), taken from the jackpot and capped by it; otherwise the machine breaks for the day.
- `played` resets each new day.

## Settings
| Setting | Description | Default |
|---|---|---|
| name | Name of the game | Space Invaders |
| price | Price for playing the game | 10 |
| playcount | Times the arcade can be played per day | 3 |
| minchange | Minimum gold gained by hitting the machine (× level) | 5 |
| maxchange | Maximum gold gained by hitting the machine (× level) | 15 |
| chance | Chance of winning the jackpot is 1/n | 600 |
| jackpot | The current jackpot | 0 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| played | How many times they played today | 0 |

## Hooks
- `inn`: arcade navs.
- `newday`: resets `played`.

## Database & files
None. The jackpot is a module setting shared by all players.

## Notes
- Hitting is free and each successful hit offers another try, so players can drain the shared jackpot without playing.
- The "not enough gold" message always says 10 gold regardless of `price`.
- The breakin check reads `get_module_setting("guilt","breakin")`, which looks like a mistake for a setting that does not exist; the nav is shown unless both the pref and that setting are set.
