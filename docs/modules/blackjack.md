# BlackJack

`classic-lotgd/blackjack.php` · **Category:** PQcomp · **Version:** 2.0 · **Author:** Lonny Luberts
**Requires:** pqcasino (not declared; only hooks in if it is active at install)
**Source:** blackjack98.zip from dragonprime-reborn.ca

## Summary
A blackjack table for the PQcomp casino. Players bet up to 500 gold per hand against the dealer at even money.

## What it does
- **Casino nav**: "BlackJack", added through the `pqcasino` hook. The hook is only registered if `pqcasino` is active when this module is installed.
- **Bet**: the player types a bet; it must be at least 1 and no more than their gold; bets over 500 are reduced to 500. Bet is only taken if the player loses.
- **Play**: a shuffled 52-card deck is stored in a pref. Player and dealer get two cards (one dealer card face down). The player can Hit or Stay. Aces count 11 or 1.
- **Dealer**: draws up to three more cards, but only while its total is below the player's. Dealer bust or lower total = player wins; equal = push (redeal at the same stake).
- **Payout**: win +bet gold, loss −bet gold. No 3:2 blackjack payout.
- Card images are expected in the core `images/` folder (`2ofdiamonds.gif` … `aceofspades.gif`, `cardback.gif`); they are distributed with the casino module, not this archive.

## Settings
None (house limit 500 is hard-coded).

## Player preferences
| Preference | Description | Default |
|---|---|---|
| cards | Shuffled deck (comma-separated) | |
| dealt | Cards dealt | |

## Hooks
- `pqcasino`: casino nav.

## Database & files
No tables. Game code is in `modules/lib/blackjack.php` (identical copy in `modules/blackjack/lib/blackjack.php`). Prints a credit link to pqcomp.com.

## Notes
- Because the dealer stops drawing once it beats the player's total, the house rules favour the dealer compared with normal blackjack.
- `implode($cards, ",")` uses the old argument order, a fatal error on PHP 8.
- The bet is read from raw `$_POST['mybet']`; non-numeric input is not rejected on PHP 8 (string comparison) and becomes a 500 bet.
