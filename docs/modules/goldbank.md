# Displays Gold in Bank Stat

`classic-lotgd/goldbank.php` · **Category:** Stat Display · **Version:** 1.0 · **Author:** Frederic Hutow
**Requires:** None
**Source:** lotgd-archivist/1.x_modules (misc_wayback)

## Summary
Shows the player's bank balance in brackets next to their gold in the character stats.

## Resurrection compatibility
**Not planned for conversion.** A clean-room rewrite, [Stat Panel](statpanel.md) (`statpanel`), replaces it, together with the nine other stat display modules: a new module for Resurrection Enhanced, in [enhanced/statpanel/](../../enhanced/statpanel/README.md).

## What it does
- For living players with more than 0 gold in the bank, the "Gold" stat under Personal Info becomes e.g. `120 (5000)`.
- Nothing is shown for dead players or for a zero or negative bank balance.

## Settings
None.

## Player preferences
None.

## Hooks
- `charstats`: appends the bank balance.

## Database & files
None. The download URL (`dragonprime.net/users/Moonlight/goldbank.zip`) is no longer online.

## Notes
None.
