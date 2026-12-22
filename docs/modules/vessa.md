# Vessa's Gem Shop

`classic-lotgd/vessa.php` · **Category:** Village · **Version:** 8.0 · **Author:** Reznarth
**Requires:** None
**Source:** vessa98.zip from dragonprime-reborn.ca

## Summary
A village gem exchange where players buy gems for gold and sell gems back, with daily limits, a level range and a shared stock of gems.

## Resurrection compatibility
**Not planned for conversion.** I'm not planning to convert this gem exchange.

## What it does
- Nav **Vessa's Gem Shop** under the market heading in every village.
- Only players from level `enterlevel` (8) to `maxlevel` (14) can trade; lower levels are told to come back later, higher levels see `maxmessage`.
- **Buy**: type how many gems to buy. Each costs `gemcost` (2,000) gold. Capped by the daily limit `gemsdailyb` (50) and the shop's stock `geminventory`. Buying lowers the stock.
- **Sell**: type how many gems to sell. Each pays `gemsell` (500) gold. Capped by `gemsdailys` (50) and the player's gems. Selling raises the stock.
- Daily counters reset on new day (not on resurrection).

## Settings
| Setting | Description | Default |
|---|---|---|
| geminventory | Gems in stock | 1000 |
| gemcost | Gold needed to buy a gem | 2000 |
| gemsell | Gold paid to sell a gem | 500 |
| gemsdailyb | Max gems bought per new day | 50 |
| gemsdailys | Max gems sold per new day | 50 |
| enterlevel | Min level to enter | 8 |
| maxlevel | Max level allowed | 14 |
| maxmessage | Message for players above max level | Don't you think it's time to kill the dragon? |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| gemsbuytoday | Gems bought today | 0 |
| gemsselltoday | Gems sold today | 0 |

## Hooks
- `village`: shop nav.
- `newday`: resets daily counters unless resurrecting.

## Database & files
None (stock is a module setting).

## Notes
- **Security:** the typed amounts are not converted to whole numbers. Fractional values such as 0.5 are accepted; gold and gems are then stored in integer columns, where MySQL rounds them. For example selling 0.5 gems pays 250 gold while the gem count can round back up, and buying 0.5 gems for 1,000 gold can round up to a whole gem. Negative amounts are clamped to 0.
- The buy/sell navs appear even for players outside the level range (the pages then just show the message).
- The stock is a single global setting shared by all villages.
