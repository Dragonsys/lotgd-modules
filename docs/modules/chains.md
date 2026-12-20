# Chains from the Shades

`classic-lotgd/chains.php` · **Category:** General · **Version:** 1.0 · **Author:** Gary Hartzell
**Requires:** None
**Source:** chains.zip from dragonprime-reborn.ca

## Summary
A penalty for being resurrected: a resurrected player may wake up wrapped in chains that weaken them in combat for a number of rounds.

## What it does
- On new day, if the player's spirits are below -2 (the core gives -6 on resurrection), there is a `chance`% (default 25) that they get the "Wrapped in Chains" buff: attack × 0.7 and defence × 0.9 for `roundsinchains` rounds.

## Settings
| Setting | Description | Default |
|---|---|---|
| chance | Percent chance of rising in chains | 25 |
| roundsinchains | Rounds the chains last | (none) |

## Player preferences
None.

## Hooks
- `newday`: rolls for and applies the chains buff.

## Database & files
None.

## Notes
- `roundsinchains` has no default. Until an admin sets it, the buff is created with an empty round count, so it has little or no effect. Set it after installing.
