# Casper RPS Game - Haunted House

`classic-lotgd/casperhh.php` · **Category:** Haunted House · **Version:** 1.2 · **Author:** Robert, incorporated and edited by KainStrider
**Requires:** None declared (needs `hauntedhouse` to be reachable)
**Source:** lotgd-archivist/1.x_modules (shinobi_legends)

## Summary
A rock-paper-scissors game against the ghost Casper, played from a room of the Haunted House module. No stakes.

## Resurrection compatibility
**Not planned for conversion.** I'm not offering holiday modules on Resurrection Enhanced, and this Haunted House game is one of them.

## What it does
- Reached from the `hauntedhouse` module's "Speak To Casper" link (`op=playgame`).
- The player picks Rock, Paper or Scissors (or reads the rules); Casper picks at random. Win, lose or draw is shown, and "Return to Casper" goes back to the haunted house room.
- A gold wager exists in the code but is switched off (`$money = 0`, `$cost = 0`).
- Every win, draw, and some losses post a line to the daily news. There is no limit on plays.

## Settings
None.

## Player preferences
None.

## Hooks
- `shades` – registered but does nothing (the nav is commented out).

## Database & files
None.

## Notes
- Each game adds a news entry, so repeated play can flood the news.
- The "Exit Game" and return links go to `hauntedhouse&op=hbleftroom`, so it only fits that module (present in the repo).
