# Forest Turn win/lose

`classic-lotgd/forestturn.php` · **Category:** Forest Specials · **Version:** 1.0 · **Author:** JT Traub, based on code from 4winz
**Requires:** None

## Summary
Simple forest event that randomly gives or takes one forest fight.

## Resurrection compatibility
**Not planned for conversion.** A forest event that only gives or takes one forest fight.

## What it does
- Forest event (chance 100), no choices. With `percentgain` percent chance the player drinks from a warrior's wineskin and gains 1 turn; otherwise they sniff a sleepy flower and lose 1 turn (only if they have any).

## Settings
| Setting | Description | Default |
|---|---|---|
| percentgain | Chance to gain a turn, otherwise lose (0-100) | 55 |

## Player preferences
None.

## Hooks
- `forest` (event hook) — chance 100.

## Database & files
None.
