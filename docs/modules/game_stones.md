# Stones Game for DarkHorse

`modules/game_stones.php` · **Category:** Darkhorse Game · **Version:** 1.1 · **Author:** Eric Stevens
**Requires:** None (shows up only through the `darkhorse` module's old man)

> **Bundled with Resurrection v1.1.0.** [Legend of the Green Dragon Resurrection](https://git.dragonroost.org/Dragonsys/legend-of-the-green-dragon-resurrection) ships its own modified copy of this module under the same version number, reworked for PHP 8.4 and its security rules. On a Resurrection server, use that copy, not this file. A fresh Resurrection install activates it by default.

## Summary
A gambling game at the Dark Horse Tavern: the old man draws pairs of coloured stones from a bag, and the player bets on whether pairs will match or not.

## What it does
- Adds "Play Stones Game" to the old man's game list.
- The bag holds 6 red and 10 blue stones. The player picks "Like Pair" or "Unlike Pair", then enters a bet (capped at gold on hand; a bet of 0 asks again).
- Each "Continue" draws two stones: a matching pair goes to the like-pair side, a mixed pair to the unlike-pair side (2 stones each time).
- The game ends when the bag is empty or either side has more than 8 stones. More stones wins the bet in gold; a tie is a draw.
- Navs return to the old man's other games or the tavern main room.

## Settings
None.

## Player preferences
None.

## Hooks
- `darkhorsegame` — adds the game nav at the old man.

## Database & files
None. Game state (side, bet, stones left, piles) is kept serialized in `$session['user']['specialmisc']`.

## Notes
- The bet is only checked against gold when entered; gold is taken or paid at the end. There is no daily play limit.
