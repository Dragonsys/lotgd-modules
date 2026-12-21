# Small Hut

`classic-lotgd/smallhut.php` · **Category:** Forest Specials · **Version:** 1.0 · **Author:** Robert
**Requires:** None
**Source:** smallhut.zip from dragonprime-reborn.ca

## Summary
A small forest event (converted from a 0.9.7 event): an injured player finds a hut, which may contain a peasant woman offering healing tea. Minor HP gains only.

## Resurrection compatibility
**Not planned for conversion.** A small forest event that only heals a few hitpoints.

## What it does
- Forest event (chance 100). Only players below max HP get the **Enter the hut** option; full-HP players just walk on.
- Inside (roll 1-5): empty hut, bones, hunter's gear, or a sick woman (nothing happens); or a woman offering tea.
- **Drink some tea** (roll 1-5): +`minhp` HP; +`minhp`..`maxhp` HP (2 in 5); full heal (1 in 5); or nothing.
- No cost; **Return to Forest** is always offered.

## Settings
| Setting | Description | Default |
|---|---|---|
| minhp | Min hitpoint gain (1-20) | 1 |
| maxhp | Max hitpoint gain (2-50) | 10 |

## Player preferences
None.

## Hooks
- Event hook `forest` (chance 100).

## Database & files
None.

## Notes
- HP gains are not capped at max HP, so the tea can push a player slightly above maximum.
- A "Return to Forest" nav is added even while the tea choice is pending, which leaves `specialinc` set; the next forest visit returns to the event start.
