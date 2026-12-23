# Bazaar Witch Garden

`classic-lotgd/bazaarwitch.php` · **Category:** Bazaar · **Version:** 0.9.3 · **Author:** Derek
**Requires:** bazaar 0.9.3, witchgarden 1.1
**Source:** BazaarPack0.zip from dragonprime-reborn.ca

## Summary
A Bazaar shelf for selling Witch Garden potion ingredients (monkhood, basilisk venom, hemlock, mandrake, obsidian dragon scale). Inherits the Bazaar's exploits.

## Resurrection compatibility
**Not planned for conversion.** A shelf for Witch Garden potion ingredients that needs `bazaar`, which is not planned, and `witchgarden`.

## What it does
- **Seller**: "Ingredient Shelf" add/remove; pick an ingredient, quantity and price. Ingredients move between the player's `witchgarden` prefs and the stall.
- **Buyer**: one buy nav per stocked ingredient, one unit per purchase.

## Settings
| Setting | Description | Default |
|---|---|---|
| enabled | Can players sell ingredients | 1 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| monkhood / monkhoodcost | Stock / price | 0 |
| venom / venomcost | Stock / price | 0 |
| hemlock / hemlockcost | Stock / price | 0 |
| mandrake / mandrakecost | Stock / price | 0 |
| scale / scalecost | Stock / price | 0 |

## Hooks
- `bazaar-shop`, `bazaar-create`: shelf display and add/remove links.

## Database & files
None.

## Notes
- See the Bazaar doc for the negative quantity/price exploits. The ingredient key comes from the POST field `args`, so any `witchgarden` pref name can be submitted.
- The remove form says "Which ingredient would you like to add?".
