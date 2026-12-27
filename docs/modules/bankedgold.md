# Banked Gold Display

`classic-lotgd/bankedgold.php` · **Category:** Stat Display · **Version:** 1.3 · **Author:** Kurt P., fixes by SexyCook
**Requires:** None
**Source:** bankedgold0.zip from dragonprime-reborn.ca

## Summary
Shows the player's bank balance in the character stats panel.

## Resurrection compatibility
**Not planned for conversion.** A clean-room rewrite, [Stat Panel](statpanel.md) (`statpanel`), replaces it, together with the nine other stat display modules: a new module for Resurrection Enhanced, in [enhanced/statpanel/](../../enhanced/statpanel/README.md).

## What it does
Adds a "Banked Gold" line under "Personal Info" in the stats sidebar, showing `goldinbank` rounded down (a negative value shows debt).

## Settings
None.

## Player preferences
None.

## Hooks
- `charstats`: adds the Banked Gold line.

## Database & files
None.

## Notes
None.
