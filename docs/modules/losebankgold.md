# Lose Bank Gold

`classic-lotgd/losebankgold.php` · **Category:** Forest Specials · **Version:** 3.0 · **Author:** DaveS
**Requires:** None
**Source:** losebankgold.zip from dragonprime-reborn.ca

## Summary
A forest special where the player is knocked out and an impostor withdraws some of their bank gold. Pure loss, no choices.

## Resurrection compatibility
**Not planned for conversion.** A forest event that only takes some bank gold.

## What it does
- Forest event (chance 100). The player is hit on the head; then bank gold is taken:
  - **Percentage mode** (default): `percentage`% (default 5) of the bank balance, rounded.
  - **Amount mode:** a random amount between `numberlow` and `numberhigh` (default 100–1000), capped at the bank balance.
- Nothing is taken if the balance is zero or negative.
- The player is told either by a system mail from "Bank Management" (default) or directly in the event text. The loss is written to the debug log.

## Settings
| Setting | Description | Default |
|---|---|---|
| losegold | Lose a percentage or an amount | Percentage |
| percentage | Percentage of bank gold to lose (0–100) | 5 |
| numberlow | Minimum amount to lose | 100 |
| numberhigh | Maximum amount to lose | 1000 |
| inform | Tell the player by YoM or in the event | YoM |

## Player preferences
None.

## Hooks
- Event hook `forest` – the event, chance 100.

## Database & files
None.

## Notes
- The "ALL YOUR GOLD" wording is chosen by comparing the loss to the balance *after* it was deducted, so it shows when the loss equals the remaining balance rather than when the account was emptied.
- Reads an unused `number` setting before overwriting it.
