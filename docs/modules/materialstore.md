# Material Store

`classic-lotgd/materialstore.php` · **Category:** Materials · **Version:** 5.01 · **Author:** DaveS, idea by Kalisiin
**Requires:** At least one of lumberyard, quarry or metalmine (not declared; the store only shows when one is active)
**Source:** materialstore.zip from dragonprime-reborn.ca

## Summary
A village shop that sells building materials (wood, stone, metal) for gold, as an alternative to gathering them in the Lumberyard, Quarry or Metal Mine modules. Only useful if one or more of those modules is installed.

## What it does
- Adds the store (default name "Hank's Building Yard", owner "Hank") to the market nav of the village set in `matshoploc`, but only if lumberyard, quarry or metalmine is active.
- Inside, the player sees each material whose module is active and for which they have enough dragon kills (`wooddk`, `stonedk`, `metaldk`), and can "Discuss" it.
- Buying is restricted by level (`*min`/`*max`) and by a per-dragon-kill cap (`woodbuy`, `stonebuy`, `metalbuy`). The player types an amount in a form; it is clamped to stock and the remaining cap.
- Prices are the source module's sale price times a multiplier: wood = `woodprice` x lumberyard `squarepay`, stone = `stoneprice` x quarry `blockpay`, metal = `metalprice` x metalmine `kilo` per 100 g.
- Purchased material is added to the source module's `allprefs` (wood `squares`, stone `blocks`, metal `metal1`/`metal2`/`metal3` in grams), so it can be used where those modules use it.
- Restocking runs on `newday-runonce`: if the source module is new enough (metalmine/lumberyard 5.21+, quarry 5.22+) and players sold enough there (metal >= 10000 g, wood/stone >= 25 units), a percentage (`*perc`) of that becomes store stock and the source counter is reset. Otherwise there is a `*perc2` chance of 1–3 units (1–2 for each metal). If stock exceeds `clear` (and no restock from sales happened that day), it is reset to 0.
- Purchase counters are cleared on dragon kill.

## Settings
| Setting | Description | Default |
|---|---|---|
| matshoploc | Where the Material Store appears | game village name |
| storename | Name of the store | Hank's Building Yard |
| owner | Store owner | Hank |
| clear | Clear out stock if it reaches greater than | 12 |
| wooddk | DKs needed to purchase wood | 0 |
| woodmin | Minimum level to purchase wood | 3 |
| woodmax | Maximum level to purchase wood | 12 |
| woodbuy | Squares a player can buy each DK | 2 |
| woodprice | Multiplier of lumber price | 2.5 |
| woodavail | Squares available in the store | 8 |
| woodperc | Percent of Lumberyard sales that become store stock | 25 |
| woodperc2 | Chance 1–3 squares appear if nothing comes from the Lumberyard | 20 |
| stonedk | DKs needed to purchase stone | 0 |
| stonemin | Minimum level to purchase stone | 3 |
| stonemax | Maximum level to purchase stone | 12 |
| stonebuy | Stones a player can buy each DK | 2 |
| stoneprice | Multiplier of Quarry price | 4 |
| stoneavail | Stone available in the store | 8 |
| stoneperc | Percent of Quarry sales that become store stock | 25 |
| stoneperc2 | Chance 1–3 blocks appear if nothing comes from the Quarry | 20 |
| metaldk | DKs needed to purchase metal | 0 |
| metalmin | Minimum level to purchase metal | 1 |
| metalmax | Maximum level to purchase metal | 12 |
| metalbuy | Total metal (100 g units) a player can buy each DK | 3 |
| metalprice | Multiplier of Metal Mine price | 3.5 |
| metalavail1 | 100 g units of Iron Ore in stock | 6 |
| metalavail2 | 100 g units of Copper in stock | 6 |
| metalavail3 | 100 g units of Mithril in stock | 6 |
| metalperc | Percent of Metal Mine sales that become store stock | 25 |
| metalperc2 | Chance 1–2 units of each metal appear if nothing comes from the mine | 20 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| woodbuy | Lumber purchased this DK | 0 |
| stonebuy | Stone purchased this DK | 0 |
| metalbuy | Metal purchased this DK | 0 |

## Hooks
- `changesetting` – meant to follow a village rename.
- `newday-runonce` – restocks from lumberyard/quarry/metalmine sales or at random; clears overstock.
- `village` – adds the store link to the market nav.
- `dragonkill` – resets the purchase counters.

## Database & files
No tables of its own. Reads the `modules` table for the versions of lumberyard, quarry and metalmine, and reads/writes their module settings (`woodsold`, `stonesold`, `metalsold1-3`, prices) and their `allprefs` player pref. Run code is in `modules/materialstore/materialstore.php`.

## Notes
- The `changesetting` hook writes the new village name to `colorshoploc` instead of `matshoploc`, so renaming the village leaves the store pointing at the old name.
- The wood and stone random-restock checks use the metalmine version (`$info1`) instead of their own module's version; if metalmine is not active the "new version" branch never applies.
- The purchase amount is a POST field and is only clamped to >= 0 and to the caps; fractional values are not rounded.
- Works with the companion lumberyard, quarry and metalmine versions by the same author; older versions have different `allprefs` layouts.
