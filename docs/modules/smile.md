# Guiniveres Smile

`classic-lotgd/smile.php` · **Category:** Forest Specials · **Version:** 1.2 · **Author:** Robert, converted by Arune
**Requires:** None
**Source:** smile098.zip from dragonprime-reborn.ca

## Summary
A one-page forest event: a noble lady rides past and smiles at the player, who gains 1 charm. No choices.

## Resurrection compatibility
**Not planned for conversion.** A one-screen event with one small effect and no real choice.

## What it does
- Forest event (chance 100). Shows a short text naming `who` of `where` admiring the player's armor and gives +1 charm. No cost, no daily limit.

## Settings
| Setting | Description | Default |
|---|---|---|
| who | Name of the (female) traveller | Lady Guinivere |
| where | Her city | Camelot |

## Player preferences
None.

## Hooks
- Event hook `forest` (chance 100).

## Database & files
None.

## Notes
- A free +1 charm whenever the event fires; at chance 100 it is fairly common.
