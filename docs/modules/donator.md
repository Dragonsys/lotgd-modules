# Status Donatora (Donator Status)

`classic-lotgd/donator.php` · **Category:** Ciuf · **Version:** 0.1.0 · **Author:** Ciuf
**Requires:** None declared (calls `add_title()` / `rm_title()`, which are not in stock 1.1.x)
**Source:** lotgd-archivist/smok (modules)

## Summary
An unfinished Polish module that sells a timed "Donator" status in the Hunter's Lodge for donation points, giving a title. The benefits text is a placeholder and the expiry is still set to a 3-minute test value.

## Resurrection compatibility
**Not planned for conversion.** It is an unfinished Polish module.

## What it does
- Hunter's Lodge: "Status Donatora (5000 Pkt)" for players without the status.
- Opening that page buys the status immediately (no confirmation) if the player has at least `price` unspent donation points: points are spent, `isdonator` and `since` are set, and the title "DETonator" (coloured) is added with `add_title()`. Otherwise "Nie stac cie!" (you can't afford it).
- On each new day, if more than 3 minutes have passed since purchase, the status ends ("30 days are over"), the prefs are cleared and the title is removed with `rm_title()`. In practice the status lasts until the player's next new day.
- The `eq` module triples the stone-trading listing limit for donators.

## Settings
| Setting | Description | Default |
|---|---|---|
| price | Cost of donator status (donation points) | 5000 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| isdonator | Player has donator status | No |
| since | When the status was granted (Unix time) | 0 |
| homereturn | Has used the teleport to home city today | No |
| hidebar | Has hidden the green bar | No |

## Hooks
- `lodge`: purchase nav.
- `newday`: expiry check.

## Database & files
No tables. Requires `lib/titles.php` functions `add_title()` and `rm_title()`, which come from the original server's core; on stock 1.1.x the purchase and expiry are fatal errors.

## Notes
- The expiry constant is `60 * 3` seconds with the intended 30-day value (2592000) commented out.
- `homereturn` and `hidebar` are never used. The purchase text lists placeholder benefits ("do this, that, ...").
- File-level `require_once("common.php")`.
