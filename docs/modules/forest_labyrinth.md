# Forest Labyrinth

`classic-lotgd/forest_labyrinth.php` · **Category:** RPGSL · **Version:** 1.02 · **Author:** RPGSL and Joker
**Requires:** None
**Source:** forest_labyrinth.zip from dragonprime-reborn.ca

## Summary
A forest event meant as a balancing tool: players whose max hitpoints exceed a limit based on dragon kills and level can get lost in a labyrinth and permanently lose some of the excess max HP. Because of a bug, with default settings nobody ever loses anything (see notes).

## What it does
- Random forest event (weight 85). The player is caught in a maze and can only "Run back the way you came".
- Allowed max HP = DKs x `maxhpperdk` + level x `hpperlevel` (defaults 20 and 10).
- If the player is above the limit, there is a `lostchance`% chance (default 25) of getting lost: they lose a random 1..`maxpercentlost`% (default 25) of the excess, from both max and current HP. A news line and debug log entry are written.
- Otherwise (under the limit, or the roll fails) the player finds the way out and nothing happens.
- The readme (`modules/forest_labyrinth/readme.txt`) lists only the normal install steps.

## Settings
| Setting | Description | Default |
|---|---|---|
| maxhpperdk | Maximum hit points per DK allowed | 20 |
| hpperlevel | Hit points added to the allowed amount per level | 10 |
| maxpercentlost | Maximum percentage of the excess max HP lost | 25 |
| lostchance | Chance the character gets lost if above the limit | 25 |
| dkzero | Allow characters with 0 DK to lose max hitpoints | 0 (no) |

## Player preferences
None.

## Hooks
- Event hook `forest` (chance 85).

## Database & files
None.

## Notes
- **Bug:** the loss condition is `roll <= lostchance && get_module_setting("dkzero")`; it never looks at the player's DK count. With `dkzero` off (the default) no one ever loses max HP; with it on, every player over the limit can, including those with 0 DKs.
- Current HP can go to 0 or below after the loss; the player is not killed.
