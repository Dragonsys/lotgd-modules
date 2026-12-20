# Lightning Rod

`classic-lotgd/lightningrod.php` · **Category:** Forest Specials · **Version:** 1.1 · **Author:** Lightbringer, tweaked by Enderandrew
**Requires:** None
**Source:** lightningrod.zip from dragonprime-reborn.ca

## Summary
A harsh forest event: lightning strikes the player's weapon. The outcome depends on the player's spirits for the day, and in most cases the player dies.

## What it does
Forest event, weight 100, no choices, no daily limit. Outcome by the player's `spirits` value:
- -6 (just resurrected), -2 (very low), -1 (low): the player dies and loses 5% experience; news line.
- 0 (normal): survives but forest turns are set to 0; news line.
- 1 (high): if HP is above 95% of max, survives with HP set to 5% of max; otherwise dies (5% experience lost).
- 2 (very high): finds level × 25–75 gold and loses one turn.
- Any other spirits value: nothing happens.

## Settings
None.

## Player preferences
None.

## Hooks
- Event hook `forest` – fixed chance 100.

## Database & files
None. `modules/lightningrod/readme.txt` has only standard install steps.

## Notes
- With weight 100 and death for three of the six spirits values (and often a fourth), this event is very punishing compared with typical forest events; consider lowering its chance in the module event settings.
- Deaths do not take gold and do not add a "back to forest" path; only "Daily News" is offered.
- News text uses wrong pronouns ("found only his/him charred remains").
- Experience is multiplied by 0.95 without rounding.
