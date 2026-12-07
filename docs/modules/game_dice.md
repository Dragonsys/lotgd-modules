# Dice Game for DarkHorse

`modules/game_dice.php` · **Category:** Darkhorse Game · **Version:** 1.1 · **Author:** Eric Stevens
**Requires:** None (shows up only through the `darkhorse` module's old man)

> **Bundled with Resurrection v1.1.0.** [Legend of the Green Dragon Resurrection](https://git.dragonroost.org/Dragonsys/legend-of-the-green-dragon-resurrection) ships its own modified copy of this module under the same version number, reworked for PHP 8.4 and its security rules. On a Resurrection server, use that copy, not this file. A fresh Resurrection install activates it by default.

## Summary
A simple gambling game with the old man in the Dark Horse Tavern: both sides roll one die up to three times, highest kept roll wins the bet.

## What it does
- Adds "Play Dice Game" to the old man's game list in the Dark Horse Tavern.
- The player enters a bet (any amount up to the gold on hand; must have some gold).
- The player rolls a d6 and can keep it or pass and reroll, up to three rolls.
- The old man then rolls: he keeps his first roll if it beats yours or is a 6, keeps a second roll if it ties or beats yours, otherwise takes a third roll.
- Higher die wins the bet amount (gold paid or received); a tie returns nothing either way.
- Navs return to the old man's other games or the tavern main room.

## Settings
None.

## Player preferences
None.

## Hooks
- `darkhorsegame` — adds the game nav at the old man.

## Database & files
None. The player's current roll is kept in `$session['user']['specialmisc']`.

## Notes
- There is no daily play limit.
