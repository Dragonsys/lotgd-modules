# Improbable Stuff Trading

`improbable-island/modules/improbablestufftrading.php` · **Category:** Improbable · **Version:** 2009-02-07 · **Author:** Dan Hall
**Requires:** None declared (needs improbablestuff and cityprefs)
**Source:** lotgd-archivist/Improbable-Island

## Summary
eBoy's Trading Station: a market in every village that buys and sells the 13 improbablestuff consumables for gold (Requisition), with per-town stock and prices that are re-rolled each game day. Needs improbablestuff (item counts) and cityprefs (per-town prefs); otherwise it uses only stock features and could run on a stock server with those two modules.

## What it does
- **Village nav** "eBoy's Trading Station" (market section) in every town.
- The page shows a chalk board with, for each item, the town's stock, selling price (`<item>-current`) and buying price (`current x buypct / 100`, default 75%).
- **Buy**: offered when the player has enough gold and the town has stock; takes the price, adds 1 to the player's improbablestuff count and lowers town stock by 1.
- **Sell**: offered for items the player holds; pays the buying price, removes 1 item and raises town stock by 1.
- **Daily** (`newday-runonce`): for city ids 0–7 each item's current price is re-rolled between its min and max, the bribe price is set to 1000–3000, and eBoy's "accepting bribes" flag may flip. Bribery itself is not implemented (nav commented out).
- Stock is never restocked automatically; it only changes through player buying and selling.

## Settings
None.

## Player preferences
None declared (the code increments an undeclared `soldtoday` pref on each sale).

## Per-city preferences (prefs-city)
For each item key `smallmedkit`, `largemedkit`, `energydrink`, `nicotinegum`, `powerpill`, `teleporter`, `banggrenade`, `whoomphgrenade`, `zapgrenade`, `repellentspray`, `rationpack`, `improbabilitybomb`, `kittencard`:

| Preference | Description | Default |
|---|---|---|
| `<item>-current` | Current selling price | 50 |
| `<item>-min` | Minimum price | 20–800 depending on item (e.g. smallmedkit 30, powerpill 500, teleporter 800) |
| `<item>-max` | Maximum price | 100–1500 depending on item (e.g. smallmedkit 100, powerpill 1500, teleporter 1200) |
| `<item>-buypct` | Buy-back price as % of selling price | 75 |
| `<item>-avail` | Stock at this town | 10 |

Plus `bribe` (cost to see the global rates card, 1500) and `acceptingbribes` (bool, 0).

## Hooks
- `village` – trading station nav.
- `newday-runonce` – re-rolls prices and bribe state.

## Database & files
No tables. Uses `modules/cityprefs/lib.php` (`get_cityprefs_cityid`) and module objprefs of type `city`.

## Notes
- Needs improbablestuff and the Improbable Island cityprefs module.
- The daily re-roll reads min/max with an undefined `$cityid`, so every town gets prices from the default min/max rather than its own configured range; it also hard-codes city ids 0–7.
- Until the first daily re-roll, every item sells at the default 50, far below the intended minimum for items like teleporters (800) or power pills (500).
- Buy and sell do not check the player's gold or item count again; the links are only offered when the trade is valid.
