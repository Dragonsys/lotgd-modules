# Dwarven Gem Shop

`classic-lotgd/dwarvengemshop.php` · **Category:** Village · **Version:** 1.1 · **Author:** modified by eph from Dwarven Hold by Strider
**Requires:** None
**Source:** dwarvengemshop.zip from dragonprime-reborn.ca

## Summary
A village gem exchange with a shared stock of gems. Players buy and sell gems for gold; prices move with how many gems the shop holds.

## Resurrection compatibility
**Not planned for conversion.** I'm leaving the Dwarven Gem Shop out of the conversion.

## What it does
- "Dwarven Gem Shop" appears in the market section of the village set by `holdloc`.
- The shop has a server-wide stock (`selledgems`, default 1000) and a capacity (`totalgems`, default 1500).
- **Buy price** per gem = `gemcost` − stock + 10% of stock (default 3000 − 900 = 2100 gold). **Sell price** per gem = `gemprof` + 90% of (capacity − stock) (default 1000 + 450 = 1450 gold). Selling raises the stock and lowers both prices; buying does the opposite. The buy price is always 650 gold above the sell price with these formulas.
- Players type an amount into a form. Up to 300 gems per transaction; buying is limited to the stock and the player's gold, selling to the player's gems. Negative numbers are made positive.
- Selling is blocked when the stock is at or above capacity; buying is blocked at zero stock. Transactions go to the debug log.

## Settings
| Setting | Description | Default |
|---|---|---|
| selledgems | Gems in the treasury (current stock) | 1000 |
| totalgems | Gems the treasury can hold | 1500 |
| gemprof | Base gold for selling a single gem | 1000 |
| gemcost | Base gold for buying 1 gem | 3000 |
| holdloc | Village where the shop appears | game's village name |

## Player preferences
None.

## Hooks
- `village` – shop nav in the market section.
- `changesetting` – follows a village rename.

## Database & files
None besides module settings.

## Notes
- At file level the module echoes `file("dwarvengemshop.php")` whenever any request has `op=download`, which runs on any page that loads this module (e.g. the village with `op=download`). The relative path normally does not resolve from the game root, so it only produces a warning, but the code should be removed.
- The capacity check only hides the Sell nav at the entry page; a single sale can still push the stock up to 300 over `totalgems`. If an admin sets the stock above about `gemcost`/0.9 the buy price goes negative and buying would pay the player.
- The sell debug log line uses an undefined `$goldcount`.
