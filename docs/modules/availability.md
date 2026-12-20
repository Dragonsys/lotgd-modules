# EquipmentAvailability

`classic-lotgd/availability.php` · **Category:** Equipment Modifications · **Version:** 1.0 · **Author:** Christian Rutsch
**Requires:** None
**Source:** lotgd-archivist/1.x_modules (shinobi_legends)

## Summary
Gives the weapon and armor shops a limited, server-wide stock per item level. Buying uses up stock, low stock raises prices for experienced players, and stock is refilled every game day.

## What it does
- Every weapon and armor level (1–15) has a stock counter. When it reaches 0 the item is shown as "currently not available" and a note at the bottom of the shop says to check again tomorrow.
- When stock is below 50 and the player has more than 2 DKs, the item is listed with "(only N left!)" and its price is multiplied by `1 + (0.004·N² − 0.4·N + 10)` (about ×10.6 at 1 left, ×1 at 49 left). The listed prices are saved in the player's `prices` pref so the purchase uses the same price.
- Buying an item the player can afford (including trade-in) lowers its stock by 1.
- Once per game day the stock of each level is raised by half its maximum, up to the maximum (220 for level 1, decreasing by 10 per level to 80 for level 15). The new stocks are written to the game log.
- Intended: if `purchasesame` is off, players cannot buy an item of the same strength they already have (see Notes).

## Settings
| Setting | Description | Default |
|---|---|---|
| weapon1 … weapon15 | Current stock of weapons for each level | 190, 180, … 50 |
| armor1 … armor15 | Current stock of armor for each level | 190, 180, … 50 |
| purchasesame | Allow buying equipment of the same strength already owned | 1 (yes) |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| prices | Last listed prices (view only, serialised) | (empty) |

## Hooks
- `modify-weapon`, `modify-armor` (priority INT_MAX-1, i.e. last) – availability, price changes and stock decrement.
- `footer-weapons`, `footer-armor` – "not stocked" note.
- `newday-runonce` – restock.

## Database & files
None besides module settings and prefs.

## Notes
- **Bug:** the code reads the setting `allowpurchase`, but the setting is named `purchasesame`. `allowpurchase` is always empty, so players can never buy a weapon or armor of the same strength they already hold, whatever the setting says.
- The restock maximum (220…80) is higher than the install defaults (190…50), so stock grows above the defaults after the first restock.
- Stock is decremented when the buy page runs and the player can afford it, before the core shop actually completes the sale.
