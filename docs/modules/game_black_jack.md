# Black Jack Game for DarkHorse

`classic-lotgd/game_black_jack.php` · **Category:** Darkhorse Game · **Version:** 0.81 · **Author:** Hazardy, fix by SexyCook
**Requires:** None (appears through the Dark Horse Tavern's old man games)
**Source:** game_black_jack0.zip from dragonprime-reborn.ca

## Summary
Adds a simple blackjack game to the old man's table in the Dark Horse Tavern. Players bet gold at even money against the old man. The code uses bare constant names that are a fatal error on PHP 8.

## What it does
- Adds **Play Black Jack Game** to the old man's game list (`darkhorsegame` hook).
- The player enters a bet (must be more than 0 and no more than gold on hand; a player with no gold is turned away).
- The player gets two face-up cards; the old man shows one and hides one. The player can take more cards (**Card**) or stand (**Rest**). Going over 21 loses immediately.
- On standing, the old man draws until he has at least 16 points. Higher total without busting wins; equal is a tie. Aces count 11 or 1.
- Payout is 1:1: win +bet gold, loss -bet gold, tie no change. Wins and losses are written to the debug log.
- No daily limit; "Play again?" restarts.

## Settings
None.

## Player preferences
None. The deck state is kept in the player's `specialmisc` field between pages.

## Hooks
- `darkhorsegame`: adds the game link (uses the `return` URL the tavern passes in).

## Database & files
None.

## Notes
- **PHP 8:** array keys are written as bare words (`$cards[left]`, `$cards[man]`, `$cards[user]`). On PHP 7 these raise warnings and fall back to strings; on PHP 8 they are a fatal "undefined constant" error, so the game does not run.
- The natural blackjack branch compares `$what == $bljack` (an undefined variable) instead of the string `"bljack"`, so it never triggers; a natural 21 is resolved like any other stand (still pays 1:1).
- When the player draws an extra card, the "cards left" counter is decremented with a wrong index, so the 6-deck shoe tracking is only correct for the opening cards.
- The bet amount is carried in the query string of later links; this is safe under forced navigation, and gold is re-checked against the bet on each page.
