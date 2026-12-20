# Extended Mount Buff Rounds

`classic-lotgd/lodgemountbuff.php` · **Category:** Lodge · **Version:** 1.01 · **Author:** Iori, using Extra Forest Fights as a template
**Requires:** None
**Source:** lodgemountbuff0.zip from dragonprime-reborn.ca

## Summary
A Hunter's Lodge purchase: for donator points, the player's mount buff lasts longer (by a percentage) for a number of game days.

## What it does
- Lodge nav "Extended Mount Buff Rounds (N points)". The page explains the offer. If a purchase is already running it shows the days left; otherwise, if the player has enough unspent points, they can confirm.
- Buying costs `points` (default 200) and sets `left` to `length` days (default 20).
- While `left` > 0, whenever the mount buff is applied its rounds are increased by `percent`% (default 50%, rounded up). Permanent buffs (negative rounds) are not changed.
- Each new day `left` goes down by 1, with a message; at 0 the purchase has expired.

## Settings
| Setting | Description | Default |
|---|---|---|
| points | Points per purchase | 200 |
| percent | Percentage increase in buff rounds (5–200) | 50 |
| length | Game days a purchase lasts | 20 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| left | Days left on purchase | (none) |

## Hooks
- `lodge` – purchase nav.
- `pointsdesc` – description line.
- `modify-buff` – lengthens the buff named "mount".
- `newday` – counts down `left`.

## Database & files
None.

## Notes
- The confirm step does not re-check the point balance (relies on the confirm nav only being offered when affordable).
- The extension only applies to a buff with the exact name `mount`, the core mount buff key.
