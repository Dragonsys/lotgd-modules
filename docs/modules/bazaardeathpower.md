# Bazaar Deathpower

`classic-lotgd/bazaardeathpower.php` · **Category:** Bazaar · **Version:** 0.9.3 · **Author:** Magpie, based on Derek's Bazaar Gem module
**Requires:** bazaar 0.9.3
**Source:** BazaarPack0.zip from dragonprime-reborn.ca

## Summary
A Bazaar shelf for selling Ramius favor (deathpower) to other players for gold. Inherits the Bazaar's negative-quantity and negative-price exploits.

## Resurrection compatibility
**Not planned for conversion.** A shelf for selling Ramius favor through `bazaar`, which is not planned.

## What it does
- **Seller**: "Favor Shelf" add/remove. Adding moves favor from the player's `deathpower` into the stall at a per-point gold price.
- **Buyer**: buy 1, 5, 10 or 50 favor (5/10/50 shown only if stocked). Favor goes to the buyer; gold to the seller's revenue.

## Settings
| Setting | Description | Default |
|---|---|---|
| enabled | Can players put favor up for sale | 1 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| deathpower | Favor up for sale | 0 |
| goldcost | Gold per favor point | 0 |

## Hooks
- `bazaar-shop`, `bazaar-create`: shelf display and add/remove links.

## Database & files
None.

## Notes
- See the Bazaar doc: a negative quantity creates favor; a negative price creates gold.
- "Buy 1" is always offered even if the stock has dropped; there is no stock check in the buy function.
- The "not enough gold" message mentions gems (copied from the gem shelf).
