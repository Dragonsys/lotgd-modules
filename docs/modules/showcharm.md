# Charm Display

`classic-lotgd/showcharm.php` · **Category:** Stat Display · **Version:** 1.11 · **Author:** Joshua Ecklund
**Requires:** None
**Source:** showcharm.zip from dragonprime-reborn.ca

## Summary
Adds the player's charm value to the character stats bar. Nothing else.

## Resurrection compatibility
**Not planned for conversion.** A clean-room rewrite, [Stat Panel](statpanel.md) (`statpanel`), replaces it, together with the nine other stat display modules: a new module for Resurrection Enhanced, in [enhanced/statpanel/](../../enhanced/statpanel/README.md).

## What it does
- Adds a "Charm" line (in yellow) under "Vital Info" in the stats sidebar, showing `$session['user']['charm']`.

## Settings
None.

## Player preferences
None.

## Hooks
- `charstats`: adds the Charm stat.

## Database & files
None.

## Notes
- Shows the exact charm number, which core normally keeps hidden; some servers may prefer it hidden.
