# Death

`classic-lotgd/death.php` · **Category:** Event · **Version:** 1.0 · **Author:** Night
**Requires:** None
**Source:** death.zip from dragonprime-reborn.ca

## Summary
A random event that simply kills the player (drinking a strange vial, or a bucket of acid falling on them) with no choice and no way to avoid it. Fires in the forest, village, gardens and while travelling.

## Resurrection compatibility
**Not planned for conversion.** It kills the player and takes 15 percent of experience, with no choice.

## What it does
- Event hooks `forest`, `village`, `gardens` and `travel`, each at chance 50.
- One of two texts is shown; either way the player's hit points are set to 0, they lose 15% of their experience, a news line describes the death, and a "The Graveyard" link is added.

## Settings
None.

## Player preferences
None.

## Hooks
- Event hooks `forest`, `village`, `gardens`, `travel` – chance 50 each.

## Database & files
None.

## Notes
- The module never sets `alive` to false; the player is left alive with 0 HP and a link to `graveyard.php` alongside the normal navigation of the page they were on. Depending on the page they may continue playing at 0 HP instead of going to the shades.
- Gold is not lost (unlike normal deaths).
- An unavoidable 15% experience loss on village and travel pages will frustrate players; consider lowering the event chances.
