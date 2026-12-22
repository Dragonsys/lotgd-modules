# Coffee Shop

`classic-lotgd/coffeeshop.php` · **Category:** Village · **Version:** 1.1 · **Author:** Bradinn mod by RebelTaz
**Requires:** None
**Source:** coffeeshop.zip from dragonprime-reborn.ca

## Summary
A village coffee shop (named "Starbucks" or "Tim Hortons") selling coffee and doughnuts that give extra forest turns and hit points, with a "Roll up the Rim" prize draw after buying coffee. Generous for its price.

## Resurrection compatibility
**Not planned for conversion.** I'm not converting the coffee shop.

## What it does
- **Village** (market nav): "<name> Coffee Shop", in every village or only `shoploc` if `hook` is on.
- Limited to `allow` purchases per day (default 1). The waitress (`waitress`) shows the menu. Prices scale with level:

| Item | Cost | Effect |
|---|---|---|
| Extra Large Double Double | 5 x level | +3 turns |
| Black/triple sugar | 10 x level | +5 turns, HP x1.15 |
| Ice Cap | 20 x level | +5 turns, HP x2.15 |
| Non-dairy, non-fat Latte | 5 x level | nothing (a joke) |
| 1/2 dozen doughnuts | 5 x level | +3 turns |
| 1 dozen doughnuts | 10 x level | +5 turns, HP x1.15 |
| Family pack of doughnut holes | 20 x level | +5 turns, HP x2.15 |

- **Roll up the rim** (after any coffee): 60% chance to win: spirits set to 2 and a 20-round buff (attack x0.8, defense x1.6).
- New day resets the daily count.

## Settings
| Setting | Description | Default |
|---|---|---|
| shopname | Name of the coffee shop (Starbucks / Tim Hortons) | Starbucks |
| waitress | Name of the waitress | Betty |
| allow | Visits allowed per day | 1 |
| shoploc | Where the shop appears | main village |
| hook | Hook to a single city? | 0 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| times | Purchases today | 0 |
| rollup | Roll up the rim (unused) | 0 |

## Hooks
- `village`: shop nav.
- `changesetting`: follows a village rename.
- `newday`: resets `times`.

## Database & files
None.

## Notes
- Purchases only check that the player has at least the cheapest price (5 x level), not the price of the chosen item, so gold can go negative (e.g. buying the 20 x level item with 5 x level gold).
- The HP multipliers (up to x2.15) ignore maximum hit points.
- The newday message always says "Starbucks" regardless of the shop name.
- Uses real-world brand names; rename if that matters for your server.
