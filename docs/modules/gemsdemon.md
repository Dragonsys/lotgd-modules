# Gems Demon

`classic-lotgd/gemsdemon.php` · **Category:** Graveyard · **Version:** 1.0 · **Author:** Pulni4kiya
**Requires:** None
**Source:** gemsdemon.zip from dragonprime-reborn.ca

## Summary
A shop in the Shades where dead players trade gems for favor with Ramius (`favor` per gem, default 15). No daily limit.

## What it does
- Adds **The Gems Demon** under "Places" in the Shades.
- The player types a number of gems and clicks Sell. If they have that many, the gems are removed and `deathpower` (favor) rises by `favor` x gems. Negative input is made positive; zero or non-numbers are rejected.

## Settings
| Setting | Description | Default |
|---|---|---|
| favor | Favor received per gem | 15 |

## Player preferences
None.

## Hooks
- `shades`: adds the link.

## Database & files
None.

## Notes
- There is no limit per day; at the default rate seven gems buy the 100 favor needed for a resurrection, which makes death much cheaper for gem-rich players.
- Purchases are not written to the debug log.
