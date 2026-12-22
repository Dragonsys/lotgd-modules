# Lodge Gold

`classic-lotgd/lodgegold.php` · **Category:** Lodge · **Version:** 20060105 · **Author:** Sixf00t4
**Requires:** None
**Source:** lodgegold.zip from dragonprime-reborn.ca

## Summary
Lets players spend donator (lodge) points on gold in the Hunter's Lodge, at three configurable price tiers.

## What it does
- In the Lodge under "Use Points", up to three offers are shown, each only if the player has enough unspent points: by default 800/2500/6000 gold for 10/25/50 points.
- Buying adds the gold and the points to `donationspent`, and tries to log the purchase in the account's `donationconfig`.
- The core "points description" page gets a one-line description.

## Settings
| Setting | Description | Default |
|---|---|---|
| cost1 | Donation cost for 1st rank | 10 |
| gold1 | Gold amount for 1st rank | 800 |
| cost2 | Donation cost for 2nd rank | 25 |
| gold2 | Gold amount for 2nd rank | 2500 |
| cost3 | Donation cost for 3rd rank | 50 |
| gold3 | Gold amount for 3rd rank | 6000 |

## Player preferences
None.

## Hooks
- `lodge` – the purchase navs.
- `pointsdesc` – description line.

## Database & files
None (changes account fields only).

## Notes
- **Bug:** `$config = array_push($config, ...)` stores the *return value* of `array_push` (an integer) in `donationconfig`. Every purchase overwrites the account's `donationconfig` with a number. That erases whatever the core Lodge and other lodge modules had stored there (for example records of earlier purchases).
- The purchase page does not check the point balance itself; it counts on the Lodge nav being shown only when the player can afford the purchase.
