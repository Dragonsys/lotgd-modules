# Revival Potion

`classic-lotgd/revivalpotion.php` · **Category:** Lodge · **Version:** 1.0 · **Author:** Shannon Brown
**Requires:** None
**Source:** revivalpotion.zip from dragonprime-reborn.ca

## Summary
A Hunter's Lodge item bought with donation points: a dead player can drink it in the Shades to come back to life with a fresh new day.

## Resurrection compatibility
**Incompatible with Resurrection v1.1.0**, so it is not planned for conversion. Lodge item whose purpose is an extra full new day from the Shades. Details: Same as revive: newday.php gives one new day per game day only, lib/newday_daily.php:126-131 and 193-199. (File paths are in the Resurrection v1.1.0 source.)

## What it does
- **Lodge:** "Revival Potion (N points)" costs `serumcost` donation points (default 100). A player can carry only one.
- **Shades:** if the player owns one, "Use Revival Potion" appears. Using it consumes the potion and sends the player to `newday.php`, which gives them a full new day.
- Adds a line to the lodge points description page.

## Settings
| Setting | Description | Default |
|---|---|---|
| serumcost | Potion cost in points | 100 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| serum | Player owns a potion | 0 |

## Hooks
- `lodge`: purchase link.
- `pointsdesc`: description line.
- `shades`: use link.

## Database & files
None.

## Notes
- A stand-alone copy of the Revive Serum module (`revive`) without its tournament limit. Do not run both unless you want two items.
- There is no limit on how often it can be bought and used, so it is effectively "buy extra new days with points".
