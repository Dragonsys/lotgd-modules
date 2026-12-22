# Extra Forest Fights

`classic-lotgd/extrafights.php` · **Category:** Lodge · **Version:** 1.0 · **Author:** Eric Stevens
**Requires:** None

## Summary
Hunter's Lodge (donation points) item: spend points for one extra forest fight per game day for a set number of days. Players can stack several purchases.

## Resurrection compatibility
**Not planned for conversion.** I'm not planning to convert this Lodge item.

## What it does
- **Lodge:** adds "Forest Fights (N points)". The buy page lists current purchases and days left, then offers to buy if the player has at least `points` unspent donation points and fewer than `maxactive` active purchases.
- **Buying** records a purchase dated today with `length` days left. Fights start the next game day.
- **Extending** (if `extend` is on): each existing purchase gets an "Extend Purchase #N" nav (shown when unspent points are more than `points`), adding `length` days for `points` points.
- **New day:** each active purchase gives +1 turn (shown as "Donate: N" in the turn breakdown) and counts down; expired purchases are removed.
- The points description page explains the offer.
- Migrates old purchases stored in `donationconfig['forestfights']` into the module pref.

## Settings
| Setting | Description | Default |
|---|---|---|
| points | How many points per purchase? | 100 |
| length | How many game days do purchases last for? | 30 |
| maxactive | How many may be active at once? | 5 |
| extend | Allow players to extend existing purchases? | off (see Notes) |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| currentbuys | Current purchases for user (view only, serialized list of `bought` date and `left` days) | (empty) |

## Hooks
- `lodge` — adds the buy nav.
- `pointsdesc` — describes the item on the points page.
- `validateprefs` — re-serializes `currentbuys` when saved in the user editor.
- `newday` — grants the extra turns and counts down.

## Database & files
None.

## Notes
- The `confirm` and `extend` ops don't check points or `maxactive` themselves. They count on the buy page only offering those links when it is allowed.
- Off-by-one: a purchase is removed when its remaining days reach 1, so a 30-day purchase gives 29 extra fights, and the "days left" message is one lower than the stored value.
- The `extend` setting is written `bool,0` instead of `bool|0`, so it has no proper default (treated as off).
- Uses `each()` (removed in PHP 8).
