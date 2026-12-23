# Bazaar Gems

`classic-lotgd/bazaargems.php` · **Category:** Bazaar · **Version:** 0.9.3 · **Author:** Derek
**Requires:** bazaar 0.9.3
**Source:** BazaarPack0.zip from dragonprime-reborn.ca

## Summary
A Bazaar shelf for selling gems to other players for gold. Inherits the Bazaar's exploits, which here let a player create gems.

## Resurrection compatibility
**Not planned for conversion.** A shelf for selling gems through `bazaar`, which is not planned, and the inherited exploits let a player create gems.

## What it does
- **Seller**: "Gem Shelf" add/remove. Adding takes gems from the player into the stall at a per-gem gold price.
- **Buyer**: buy 1, 5, 10 or 50 gems (larger lots only if stocked). Gems go to the buyer, gold to the seller's revenue.

## Settings
| Setting | Description | Default |
|---|---|---|
| enabled | Can players put gems up for sale | 1 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| gems | Gems up for sale | 0 |
| goldcost | Gold per gem | 0 |

## Hooks
- `bazaar-shop`, `bazaar-create`: shelf display and add/remove links.

## Database & files
None.

## Notes
- See the Bazaar doc: adding a negative quantity gives the player that many gems; a negative price creates gold via a second account.
- "Buy a Gem" is always shown once the shelf is visible; the buy function does not check stock.
