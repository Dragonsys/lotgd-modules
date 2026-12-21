# Leprechaun

`classic-lotgd/lep.php` · **Category:** Forest Specials · **Version:** 1.3 · **Author:** Robert, converted by Arune
**Requires:** None
**Source:** lep.zip from dragonprime-reborn.ca

## Summary
A one-page forest event: the player finds a leprechaun's unattended pot of gold and takes some.

## Resurrection compatibility
**Not planned for conversion.** A one-page forest event that only gives some gold.

## What it does
Forest event, weight 100, no daily limit and no choices. The player gains a random amount between `mingold` × level and `maxgold` × level gold (default 10–25 gold per level). The amount is written to the debug log.

## Settings
| Setting | Description | Default |
|---|---|---|
| mingold | Minimum gold to steal, per player level (1–100) | 10 |
| maxgold | Maximum gold to steal, per player level (5–200) | 25 |

## Player preferences
None.

## Hooks
- Event hook `forest` – fixed chance 100.

## Database & files
None.

## Notes
- If `mingold` is set higher than `maxgold`, `e_rand` gets reversed bounds (it still returns a value in the range).
