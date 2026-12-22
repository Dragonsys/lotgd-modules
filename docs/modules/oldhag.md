# Old Hag

`classic-lotgd/oldhag.php` · **Category:** Forest Specials · **Version:** 2.0 · **Author:** Gary Hartzell
**Requires:** None
**Source:** oldhag2.zip from dragonprime-reborn.ca

## Summary
A forest event where an old hag asks for a gem in exchange for healing, or +1 max HP if the player is already at full health.

## Resurrection compatibility
**Not planned for conversion.** It is a forest event that only trades a gem for healing or one max hitpoint.

## What it does
- Forest event, weight 100, but only when the `cities` module is not active (chance 0 otherwise).
- **Give her a gem**: with no gems the hag hits the player and HP drops to 1. Otherwise -1 gem and a full heal, or, if already at full HP, +1 max HP (and +1 HP).
- **Don't do it**: she vanishes.

## Settings
None.

## Player preferences
None.

## Hooks
- Event hook `forest`, chance 100 when `cities` is inactive, else 0.

## Database & files
None.

## Notes
- Never appears on multi-village servers using `cities`.
- Uses unquoted array keys (`$session[user][gems]`, `$session[user][maxhitpoints]`); on PHP 8 these are fatal "undefined constant" errors, so the gem branch crashes.
- No limit on repeat encounters; at full HP each meeting can trade a gem for permanent (until DK) max HP.
