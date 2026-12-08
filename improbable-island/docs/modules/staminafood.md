# Food for the Stamina System

`improbable-island/modules/staminafood.php` · **Category:** Stamina · **Version:** 20090127 · **Author:** Dan Hall, aka Caveman Joe, improbableisland.com
**Requires:** None declared (needs staminasystem / Improbable Island core stamina library and an item system)
**Source:** lotgd-archivist/Improbable-Island

## Summary
Adds a café to each of Improbable Island's five outposts where players buy food for Stamina, track nutrition, fat and fullness, and sell meat items for Requisition (gold). It is tied to Improbable Island's outpost names, races, Stamina library and item functions (`has_item`, `has_item_quantity`, `delete_item`), so it does not run on stock 1.1.x without rework.

## What it does
- **Village nav** (market section), one café per outpost: Joe's Diner (NewHome), Cool Springs Cafe (Kittania), BRAAAAAINS (New Pittsburgh), Kebabs 'n' Shite (Squat Hole), Mutated Munchies (Pleasantville).
- **Menu:** each café lists items from 10 to 750 Req; only affordable items are shown. Robots get no menu. When `fullness` is over 100 the player is "too full" and gets no menu.
- **Eating:** each item adds Stamina (5,000 to 585,000 points), nutrition, fat and fullness, and costs its price in gold. Some drinks give Stamina buffs instead:
  - Coffee / White Spring Water: all actions cost x0.8 for 20 actions.
  - Turquoise Spring Water: Hunting class x0.5 for 3 actions.
  - Red Spring Water / Crimson Pitbull: Combat class x0.5 for 20 actions.
- **Selling meat:** NewHome buys medium meat for 5 Req, New Pittsburgh medium meat for 6, Kittania high-quality meat for 12, Squat Hole low-quality meat for 2. Sell one or all.
- **New day (before stamina reset):** for players older than 1 day and not Robot/Joker, nutrition and fat drop by the percent of Stamina used yesterday (clamped to -200…200). Fullness drops by 100 (minimum -100).
- **New day (after reset):** for non-Robot/Gobot/Foebot/Joker/Stranger players, messages and Stamina changes:
  - Nutrition below 0 removes 25,000–200,000 Stamina by severity; 50–99 adds 50,000; 100+ adds 100,000.
  - Fat below 0 adds 50,000; 20–49 removes 25,000; 50–99 removes 50,000; 100+ removes 100,000.
- Dragon kill resets nutrition, fat and fullness to 0.

## Settings
None.

## Player preferences
| Preference | Description | Default |
|---|---|---|
| nutrition | Current Nutrition value | 0 |
| fullness | Current Fullness value | 0 |
| fat | Current Fat value | 0 |

## Hooks
- `village` – adds the café nav for the current outpost.
- `stamina-newday-intercept` – reduces nutrition, fat and fullness (fired by the Stamina system).
- `stamina-newday` – health messages and Stamina bonus/penalty.
- `dragonkill` – resets the counters.

## Database & files
- Uses item functions `has_item`, `has_item_quantity`, `delete_item` and item ids `meat_low`, `meat_medium`, `meat_high` from Improbable Island's item system.
- Includes `modules/staminasystem/lib/lib.php`.

## Notes
- The buy page does not re-check gold or fullness; it relies on the menu only offering affordable items (forced navigation blocks other requests). Gold is subtracted without a floor.
- `op=sellmeat` picks the price by current location, not by which café the player came from.
- The fullness cap only hides the menu; one large meal can take fullness well above 100.
