# Configure Torments

`classic-lotgd/tormentsconfig.php` · **Category:** Graveyard · **Version:** 1.0 · **Author:** Iori
**Requires:** None
**Source:** tormentsconfig.zip from dragonprime-reborn.ca

## Summary
Changes how many graveyard torments (grave fights) players get each new day, optionally only within a dragon-kill range.

## What it does
- On each new day (except a resurrection day, `spirits` = -6), for players with at least `mindk` dragon kills and fewer than `maxdk` (if `maxdk` is set), it adds `torments` - 10 to the player's grave fights. With the default of 10 nothing changes.

## Settings
| Setting | Description | Default |
|---|---|---|
| torments | Torments players start with on a new day | 10 |
| mindk | Minimum DK before the effect applies | 0 |
| maxdk | DK at which the effect stops (0 = no maximum) | 0 |

## Player preferences
None.

## Hooks
- `newday` – adjusts `gravefights`.

## Database & files
None.

## Notes
- It assumes the core grave-fights-per-day setting is 10; if the core value differs the result is core value + (`torments` - 10). Setting `torments` below 10 can make the count negative only if the core value is small.
- Leftover `debug()` call prints the new count (visible to staff with debug output).
