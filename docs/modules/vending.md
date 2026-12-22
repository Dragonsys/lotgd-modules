# Vending Machine

`classic-lotgd/vending.php` · **Category:** Village Specials · **Version:** 0.3 · **Author:** Chris Vorndran
**Requires:** None
**Source:** vending.zip from dragonprime-reborn.ca

## Summary
A village event where the player finds a vending machine and can buy a soda for gold. The soda has one of five random results, from a gem or extra turns to losing all gold on hand.

## What it does
- Village event, chance 50, once per day (after buying, the event does not appear again until the next new day).
- Shows the price (`cost`, default 50 gold). **Acquire Soda** is offered only if the player has at least that much gold.
- Results (1 in 5 each):
  1. The can explodes: lose max HP / level hit points.
  2. A gem in the can: +1 gem.
  3. Sugar rush: +1-3 forest turns.
  4. Kicking the machine: + `cost` x level gold.
  5. Crushed by cans: HP set to 1 and all gold on hand lost, with a news line.
- **Walk Off** leaves without effect.

## Settings
| Setting | Description | Default |
|---|---|---|
| cost | Cost of a soda | 50 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| count | Has had a soda today | 0 |

## Hooks
- `newday`: resets `count`.
- Event hook `village` (50, or 0 after a soda today).

## Database & files
None.

## Notes
- The exploding can can take HP to 0 or below without killing the player.
- The buy step never looks at the player's gold again; the nav is shown only when the soda is affordable.
