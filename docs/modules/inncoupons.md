# Inn Coupons

`classic-lotgd/inncoupons.php` · **Category:** Lodge · **Version:** 1.0 · **Author:** Eric Stevens
**Requires:** None

## Summary
A Hunter's Lodge perk: spend donation points for ten free inn stays, then use them from the inn's room menu.

## What it does
- Lodge nav "Inn Coupons (30 points)": confirming spends `cost` donation points (if available) and adds 10 stays.
- At the inn's room menu, "Show him your coupon(s) for N inn stay(s)" uses one stay: logs the player out into an inn room (same as buying a room) without paying gold.
- Migrates old stays stored in `donationconfig['innstays']` into the pref.
- Adds a line to the Lodge points description page.

## Settings
| Setting | Description | Default |
|---|---|---|
| cost | Donation points needed for ten free stays | 30 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| availablestays | How many inn stays are available | 0 |

## Hooks
- `lodge` — purchase link.
- `pointsdesc` — description on the points page.
- `innrooms` — coupon link in the inn room menu.

## Database & files
None.

## Notes
- Hardening: `op=room` doesn't confirm that any stays remain. The coupon link is only offered when the count is at least 1, and the page leaves it at that.
- `hitch` blocks this module at the inn while a player owes errands.
