# Donator Kills

`classic-lotgd/donatorkills.php` · **Category:** Forest · **Version:** 1.0 · **Author:** Maynard Price
**Requires:** None
**Source:** donatorkills.zip from dragonprime-reborn.ca

## Summary
Gives players donation points for every fight they win.

## Resurrection compatibility
**Not planned for conversion.** I have no plans to convert donation points for won fights.

## What it does
- After every battle victory, `pointsperkill` donation points (default 1) are added and the player is told their new total.

## Settings
| Setting | Description | Default |
|---|---|---|
| pointsperkill | How many points per kill | 1 |

## Player preferences
None.

## Hooks
- `battle-victory` – adds the points.

## Database & files
None.

## Notes
- Fires on every victory that runs the `battle-victory` hook, including module fights, not only forest creatures.
- Adds to `donation` (lifetime total); the "you now have" figure is the lifetime total, not points available to spend.
