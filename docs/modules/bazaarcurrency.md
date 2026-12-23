# Bazaar Alternate Currencies

`classic-lotgd/bazaarcurrency.php` · **Category:** Bazaar · **Version:** 0.9.3 · **Author:** Derek
**Requires:** bazaar 0.9.3, altcurrency 3.0
**Source:** BazaarPack0.zip from dragonprime-reborn.ca

## Summary
A Bazaar shelf that lets players sell their `altcurrency` balances to other players for gold. Inherits the Bazaar's negative-quantity and negative-price exploits.

## Resurrection compatibility
**Not planned for conversion.** It needs `bazaar` and `altcurrency`, and the bazaar set is not planned.

## What it does
- **Seller** (Set up your stall): "Currency Shelf" add/remove links. Add form lists every currency in the `altcurrency` table as radio buttons; the chosen amount moves from the player's altcurrency pref into the stall, with a per-unit gold price.
- **Buyer**: the stall shows a currency shelf if any currency is stocked; buy 1, 10 or 100 units of each currency at the seller's price. Units move to the buyer's altcurrency pref; gold goes to the seller's Bazaar revenue.

## Settings
| Setting | Description | Default |
|---|---|---|
| enabled | Can players put currencies up for sale | 1 |

## Player preferences
Built from the `altcurrency` table, two per currency:
| Preference | Description | Default |
|---|---|---|
| <currency> | Amount up for sale | 0 |
| <currency>cost | Gold per unit | 0 |

## Hooks
- `bazaar-shop`: shows the shelf in a stall.
- `bazaar-create`: add/remove links and stock summary.

## Database & files
Reads the `altcurrency` table (if it exists).

## Notes
- See the Bazaar doc: negative quantities create currency; negative prices create gold.
- The currency name is taken from the POST field `args`, so any name can be submitted, not only listed currencies.
- Labels say "Bazaar Witch Garden" and "ingredient" (copied from the witch shelf).
