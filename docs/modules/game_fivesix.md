# Five Sixes Dice Game

`modules/game_fivesix.php` · **Category:** Darkhorse Game · **Version:** 1.7 · **Author:** Talisman
**Requires:** None (shows up only through the `darkhorse` module's old man)

> **Bundled with Resurrection v1.1.0.** [Legend of the Green Dragon Resurrection](https://git.dragonroost.org/Dragonsys/legend-of-the-green-dragon-resurrection) ships its own modified copy of this module under the same version number, reworked for PHP 8.4 and its security rules. On a Resurrection server, use that copy, not this file. A fresh Resurrection install installs it but leaves it inactive.

## Summary
A jackpot dice game at the Dark Horse Tavern: pay a small fee to roll five dice; five sixes wins the growing jackpot, three or four sixes win a share of it.

## What it does
- Adds "Play Sixes Dice Game" to the old man's game list. The intro shows cost, current jackpot, and the last winners of 5, 4 and 3 sixes.
- Each roll costs `cost` gold (up to `dailyuses` plays per day, 0 = unlimited). The fee is added to the jackpot, which is capped at `maxjackpot` (fees above the cap are kept by the old man).
- Five dice are rolled:
  - 5 sixes (1 in 7776): win the whole jackpot; it resets to 100. News entry.
  - 4 sixes (about 0.3%): win 10% of the jackpot. News entry.
  - 3 sixes (about 3.2%): win 5% of the jackpot. News entry.
  - otherwise nothing.
- Daily play count resets on new day.

## Settings
| Setting | Description | Default |
|---|---|---|
| cost | Cost to play | 5 |
| dailyuses | Plays per day (0 = unlimited) | 10 |
| jackpot | Gold in the pot | 100 |
| maxjackpot | Maximum payout | 5000 |
| lastwin5 | Last jackpot winner | Nobody...yet |
| lastpot5 | Last jackpot won | 0 |
| lastwin4 | Last winner of 4 sixes | Nobody...yet |
| lastpot4 | Last 4-sixes prize | 0 |
| lastwin3 | Last winner of 3 sixes | Nobody...yet |
| lastpot3 | Last 3-sixes prize | 0 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| playstoday | Times played today | 0 |

## Hooks
- `darkhorsegame` — adds the game nav.
- `newday` — resets `playstoday`.

## Database & files
None. News lines use the `darkhorse` module's `tavernname` setting.

## Notes
- After a jackpot win the pot resets to a hard-coded 100, not to a setting.
