# Buy travel

`classic-lotgd/lodgetravel.php` · **Category:** Lodge · **Version:** 1.0.0 · **Author:** Simon Welsh
**Requires:** cities 1.0
**Source:** lodgetravel.tar.gz from dragonprime-reborn.ca

## Summary
Intended to let players spend Lodge points on extra daily travels between cities. As written it does not actually give any extra travel.

## Resurrection compatibility
**Not planned for conversion.** It never gives the extra travels it sells (see "What it does" below). `extratravels` does the same job and works, so only `extratravels` is kept (it is Not Started: it needs a rewrite to work with Villages).

## What it does
- Adds "Extra travel (N points)" to the Hunter's Lodge. After confirming, `cost` points (default 10) are deducted and the player's `bought` count goes up by 1.
- On every new day it rolls `amountmin`–`amountmax` (default 1–2) per purchase ever made, and tries to subtract that from the cities module's `turns` pref, then prints "you gain an extra N turns".
- Adds a line to the Lodge points description.

## Settings
| Setting | Description | Default |
|---|---|---|
| cost | Points per purchase | 10 |
| amountmin | Minimum extra travels per purchase | 1 |
| amountmax | Maximum extra travels per purchase | 2 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| bought | Number of purchases made | 0 |

## Hooks
- `lodge` – adds the purchase nav.
- `pointsdesc` – describes the purchase.
- `newday` (default priority) – applies the bonus travel.

## Database & files
None.

## Notes
- Bug: the cities module tracks used travel in its `traveltoday` pref, not `turns`, so the newday adjustment writes an unused pref and players get no extra travel even though they paid and are told they gained some.
- `bought` is never reset, so if fixed, each purchase would grant travel every day permanently.
- The newday message is printed for every player, including those who never bought anything ("gain an extra 0 turns").
