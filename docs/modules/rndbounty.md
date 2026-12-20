# Random Bounty

`classic-lotgd/rndbounty.php` · **Category:** Forest Specials · **Version:** 1.23 · **Author:** Lonny Luberts
**Requires:** None (needs the `bounty` table from Dag Durnick's module)
**Source:** 98rndbounty.zip from dragonprime-reborn.ca

## Summary
A forest event where "the authorities" place a random bounty on the player, which other players can then collect through Dag Durnick's bounty system.

## What it does
- Forest event, weight 100.
- Adds a bounty of random 100 to (`max` x player level) gold (default max 1000) to the `bounty` table, with setter 0, and posts a news line.
- Shows the player's total open bounty.

## Settings
| Setting | Description | Default |
|---|---|---|
| max | Maximum bounty (multiplied by user level) | 1000 |

## Player preferences
None.

## Hooks
- Event hook `forest`: weight 100.

## Database & files
Inserts into `bounty` (created by the dag module) and reads it back.

## Notes
- Needs the dag (Dag Durnick) module installed; without the `bounty` table the queries fail.
- The total query uses the unprefixed table name `bounty`, so it fails on servers with a table prefix.
- **PHP 8:** `$row[amount]` uses a bare constant, which is a fatal error on PHP 8 whenever the player has a bounty.
- Weight 100 is high for an event that only hurts the player.
