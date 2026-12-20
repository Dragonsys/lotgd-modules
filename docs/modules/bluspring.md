# Bluspring's Encounter

`classic-lotgd/bluspring.php` · **Category:** Forest Specials · **Version:** 1.0 · **Author:** Chris Vorndran
**Requires:** None
**Source:** bluspring.zip from dragonprime-reborn.ca

## Summary
A forest event for players who already challenged their master today: beat Bluspring at a small contest and you may challenge your master again.

## What it does
- Forest event, weight 100. Only does something if the player has already fought their master today (`seenmaster`) and has not met Bluspring today; otherwise just a rustle in the bushes.
- Bluspring proposes a random contest (chess, drinking game, spitting contest, caber toss, dwarf tossing). The player accepts or passes.
- Accepting: with `chance` percent (default 50) the player wins and `seenmaster` is cleared, allowing another master fight today.
- Once per day.

## Settings
| Setting | Description | Default |
|---|---|---|
| chance | Chance the player wins and may fight their master again | 50 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| seen | Met Bluspring today | 0 |

## Hooks
- `newday`: resets `seen`.
- Event hook `forest` – chance 100.

## Database & files
None.

## Notes
- Bluspring is called "her" and "he" in the same text.
