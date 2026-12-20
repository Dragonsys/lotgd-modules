# Casino

`classic-lotgd/pqcasino.php` · **Category:** PQcomp · **Version:** 2.0 · **Author:** Lonny Luberts
**Requires:** None
**Source:** pqcasino98.zip from dragonprime-reborn.ca

## Summary
A village casino with a chat area and a simple "High Card" game against the dealer. It also acts as a hub that other casino game modules can add navs to.

## What it does
- Adds "<town> Casino" to the tavern nav section in the village set by `casinoloc` only.
- The lobby shows a scrolling welcome marquee, a commentary area (section `casino`) and the "High Card Table".
- **High Card**: the player picks one of four fixed bets (`bet1`–`bet4`, default 25/50/75/100 gold; a bet of 0 hides that option). Player and dealer each draw a random card (2–ace); higher card wins the bet, lower loses it, equal values are a push. The game is even odds with no house edge. Bets larger than the player's gold are refused.
- Card images are shown from `images/<card>of<suit>.gif`. Install step: copy the 53 GIFs in `modules/pqcasino/images/` into the game's `images/` folder.
- Every page shows a credit link to pqcomp.com.

## Settings
| Setting | Description | Default |
|---|---|---|
| casinoloc | Village where the Casino appears | server village name |
| bet1 | Hi-Low bet amount 1 | 25 |
| bet2 | Hi-Low bet amount 2 | 50 |
| bet3 | Hi-Low bet amount 3 | 75 |
| bet4 | Hi-Low bet amount 4 | 100 |

## Player preferences
None.

## Hooks
- `village`: Casino nav in the configured village.

Provides hook `pqcasino` (called on the lobby page) so other games can add navs.

## Database & files
No tables. Commentary section `casino`. Page logic in `modules/lib/pqcasino.php`. Card images in `modules/pqcasino/images/`. External link `http://www.pqcomp.com`.

## Notes
- The bet amount is a query-string value; it is safe only because forced navigation limits it to the offered bet links.
- There is no daily play limit.
- The lobby calls `villagenav()` without `require_once("lib/villagenav.php")`; it works only if that library is already loaded.
- The `<marquee>` and `Filter:Alpha` styling is obsolete HTML/IE markup.
