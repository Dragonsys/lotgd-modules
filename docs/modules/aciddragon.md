# Acid Dragon

`classic-lotgd/aciddragon.php` · **Category:** RPGSL · **Version:** 1.01 · **Author:** RPGSL
**Requires:** None
**Source:** aciddragon.zip from dragonprime-reborn.ca

## Summary
A forest event in which a dragon may spit acid at players who have more charm than their dragon kills allow, burning off part of the excess. It works as a charm cap.

## What it does
- Forest event (chance 85). A dragon lands in front of the player; the only option is "Run like the wind!".
- If charm > dragon kills × `maxcharmperdk` (default 30), a 1–100 roll ≤ `acidchance` (default 25) hits the player. They lose ceil(excess charm × random 1–`maxpercentlost`% / 100). A news line and a debuglog entry are written.
- Otherwise the player escapes with no change.
- Players with 0 DKs have a limit of 0, so any positive charm is "too much".

## Settings
| Setting | Description | Default |
|---|---|---|
| maxcharmperdk | Max charm allowed per DK | 30 |
| maxpercentlost | Max % of the excess charm lost | 50 |
| acidchance | % chance the dragon spits when over the limit | 25 |

## Player preferences
None.

## Hooks
- Event hook `forest` (chance 85).

## Database & files
None. Readme at `modules/aciddragon/readme.txt` (standard install steps only).

## Notes
- The install check looks for the misspelt module name `acidragon`, so it always prints "Installing". This is cosmetic.
