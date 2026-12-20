# oasis

`classic-lotgd/oasis.php` · **Category:** Graveyard Specials · **Version:** 1.0 · **Author:** Zachery Delafosse
**Requires:** None
**Source:** oasis.zip from dragonprime-reborn.ca

## Summary
A graveyard (death realm) event: a sprite at an oasis offers gold, gems or wisdom. Greed is punished; choosing wisdom gives gold, gems and/or an immediate new day (which brings the dead player back).

## What it does
- Graveyard event, weight 60. The player can approach the oasis or leave.
- **Ask for gold / gems**: the sprite is angered; soulpoints and grave fights set to 0.
- **Ask for wisdom**: a roll of 1-4 decides which reward is withheld: 2-4 gems, 300-1500 gold, and a "Continue" link to `newday.php` ("A new life"). On a 4 the player gets all three. So there is a 3 in 4 chance of a free new day while dead.

## Settings
None.

## Player preferences
None.

## Hooks
- Event hook `graveyard`, chance 60.

## Database & files
None.

## Notes
- The new-day link gives a full new day (and revives the player) without spending favor; with a 75% chance per wisdom choice this is a strong escape from death.
- The file ends with blank lines after `?>`, which are sent as output when the module is loaded and can cause "headers already sent" problems on redirects.
