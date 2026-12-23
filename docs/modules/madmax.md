# Mad Max

`classic-lotgd/madmax.php` · **Category:** Games · **Version:** 1.0 · **Author:** Oliver Brendel
**Requires:** playergames 1.0
**Source:** playergames.zip from dragonprime-reborn.ca

## Summary
"Mad Max - TwentyOne", a multi-player bluffing dice game (the German drinking game *Mäxchen*) played turn by turn inside the `playergames` parlor. Players roll two dice in secret, announce a result (true or not) and the next player believes or calls the bluff.

## Resurrection compatibility
**Not planned for conversion.** A bluffing dice minigame that only runs inside the `playergames` parlor, which is not planned.

## What it does
- Registers itself in the `playergames` game list. Game creation, joining and turn notifications are handled by `playergames`.
- **Setup:** the patron (player one) sets everyone's life points (1 to `maxpoints`, default 5).
- **Turn:** the player whose turn it is sees the life points and game log, then can:
  - **Roll!** – two dice are rolled and ordered high-low (e.g. 5-3). The player types what to announce, `x-x` optionally followed by a comment (up to `maxlength` characters). The roll is passed to the next living player, who is mailed.
  - **Disbelieve!** – reveals the last roll. If the announcement was true the doubter loses 1 point (2 for a Mad Max, 2-1); if it was a lie the previous player loses 1 (2 for a claimed Mad Max).
  - **Believe!** – offered when a Mad Max was announced: the player accepts and loses 1 point.
  - **Pass this roll over untouched** – forward the previous claim to the next player.
- Ranking: 3-1 lowest, up through 6-5, then pairs 1-1 to 6-6, then 2-1 (Mad Max) highest. An announcement not higher than the previous one costs the announcer 1 point when the next player opens the turn.
- A player at 0 points is out and mailed; the last player with points wins and ends the game. Player one can also end the game. A rules page explains all this.

## Settings
| Setting | Description | Default |
|---|---|---|
| fee | Fee for this game | 50 |
| maxplayers | Maximum players (server performance) | 10 |
| minplayers | Minimum players | 2 |
| gamename | Name of the game in the parlor | Mad Max |
| maxpoints | Max life points assignable | 5 |
| maxlength | Max length of an announcement (at least 3) | 200 |

## Player preferences
None.

## Hooks
- `parlorgames` – adds "Mad Max - TwentyOne" to the playergames list.

## Database & files
- Stores game state in the `playergames` table (owned by the `playergames` module) as a serialized `gamedata` log.
- `modules/playergames/func.php` and `modules/playergames/madmax_func.php` – shared game functions and the dice/validation helpers (belong to `playergames`).

## Notes
- The `parlorgames` hook only passes module and name, so `fee`, `minplayers` and `maxplayers` have no effect unless `playergames` reads them itself; `gamename` is only used in log text for 2-1 announcements.
- Only `resume` checks that it is the player's turn; the other steps assume the navigation only offered them at the right time.
- `showflow()` uses `$session` without `global`, so the "End this game forcefully" link never appears.
- When a player loses by believing or wrongly disbelieving, the win mail goes to an undefined `$prevplayer` and is never delivered.
- Uses `each()` throughout (removed in PHP 8); helper files use short open tags (`<?`).
