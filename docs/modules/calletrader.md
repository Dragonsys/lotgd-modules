# Calle Trader

`classic-lotgd/calletrader.php` · **Category:** Village · **Version:** 1.0 · **Author:** Shannon Brown
**Requires:** None (works with `highcity`, `caravan`+`ghosttown`, `icecaravan`+`icetown`)

## Summary
Vernon's market stall: trades calle shells for gems (the currency used to reach the High City) and sells caravan tickets to the Ghost Town and Ice Town. It only offers what the related installed modules need.

## What it does
- Adds "Vernon's Trade Stall" under the market nav in the village set by `traderloc` (default capital), or in every village if `allowall` is on.
- If `highcity` is active: **Buy 5 Calle Shells** for `sellrate` gems (default 14) and **Sell 5 Calle Shells** for `buyrate` gems (default 11). If `sellrate` is not higher than `buyrate`, it is forced to `buyrate + 1` and saved.
- If `caravan` and `ghosttown` are active and caravan's `canvisit` is on: buy a ticket to the Ghost Town for caravan's `ticketcost` gold (one ticket at a time).
- Same for `icecaravan` + `icetown`.
- If nothing applies, Vernon has nothing to sell.

## Settings
| Setting | Description | Default |
|---|---|---|
| buyrate | Gems paid to the player for five shells (2–50) | 11 |
| sellrate | Gems the player pays for five shells (3–51) | 14 |
| allowall | Trader appears in all villages | 0 |
| traderloc | Village where the trader appears | game's village name (capital) |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| callecount | Calle shells the player has | 0 |

## Hooks
- `village` – adds the stall link.
- `changesetting` – follows the capital if the village is renamed.

## Database & files
None.

## Notes
- After a trade the only nav is back to the village; you must re-enter the stall to trade again.
- When a buy fails for lack of gems the page offers "Sell" instead, and vice versa.
- `callecount` is also written by `calleman` and presumably read by `highcity`.
