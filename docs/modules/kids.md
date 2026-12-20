# 12 year olds beat up players

`classic-lotgd/kids.php` · **Category:** Forest Specials · **Version:** 20070420 · **Author:** Sixf00t4, converted by Lurch
**Requires:** None
**Source:** kids.zip from dragonprime-reborn.ca

## Summary
A forest event that punishes veteran players: once a player has `dks` dragon kills, a gang of 12-year-olds with bats takes away some permanent max hitpoints.

## What it does
- Forest event with weight 100 for everyone.
- Below `dks` dragon kills: flavor text only.
- At or above: the player loses `minm`–`maxm` max hitpoints (default 1–5), unless that would take max HP below 10 × level.
  - In that case, if `hit` is on, they lose `minh`–`maxh` current HP (default 10–25) instead and can be killed (sent to the Shades). If `hit` is off, flavor text only.

## Settings
| Setting | Description | Default |
|---|---|---|
| dks | DKs until players get beat up | 6 |
| minm | Min max hitpoints lost | 1 |
| maxm | Max max hitpoints lost | 5 |
| hit | Subtract hitpoints if they don't have enough max hitpoints | 1 |
| minh | Min hitpoints lost | 10 |
| maxh | Max hitpoints lost | 25 |

## Player preferences
None.

## Hooks
- Event hook `forest` – fixed chance 100.

## Database & files
None.

## Notes
- No daily limit, and weight 100 is high, so veteran players can lose max HP repeatedly. This is a permanent drain on characters.
- The death branch sets the player dead but adds no news entry and keeps any gold.
