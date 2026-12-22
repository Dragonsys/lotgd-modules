# Derek's Stat Shop

`classic-lotgd/derek.php` · **Category:** Village · **Version:** 2.0 · **Author:** Derek0, Reznarth
**Requires:** None
**Source:** derek.zip from dragonprime-reborn.ca

## Summary
A village shop where players buy and sell permanent stat points (attack, defense, hit points, forest fights, charm) for gold, with daily limits and a shared stock. It is very generous by default and has exploitable input handling; review before enabling.

## Resurrection compatibility
**Not planned for conversion.** I'm leaving Derek's Stat Shop out of Resurrection Enhanced.

## What it does
- "Derek's Stat Shop" link in the village market section.
- Only players from level `enterlevel` (5) to `maxlevel` (14) can trade; below that Derek sends them away, above it `maxmessage` is shown. The buy/sell links are shown at every level but do nothing outside the range.
- **Buy:** type an amount and pick a stat. Each point costs `statcost` (2000) gold and gives +1 attack, +1 defense, +5 max and current HP, +1 forest fight or +1 charm (HP, fights and charm can each be turned off). The amount is capped by the daily limit `statsdailyb` (50) and by the shop stock `statinventory` (1000), which goes down.
- **Sell:** the reverse, paying `statsell` (500) gold per point and removing the same amounts; capped by `statsdailys` (50) per day. Sold points go back into stock.
- Daily counters reset on each new day (not on resurrection).

## Settings
| Setting | Description | Default |
|---|---|---|
| statinventory | Stat points in stock | 1000 |
| statcost | Gold to buy one stat | 2000 |
| statsell | Gold paid for selling one stat | 500 |
| statsdailyb | Max stats bought per day | 50 |
| statsdailys | Max stats sold per day | 50 |
| showhp | Allow buying HP | Yes |
| showff | Allow buying forest fights | Yes |
| showch | Allow buying charm | Yes |
| enterlevel | Minimum level to enter | 5 |
| maxlevel | Maximum level allowed | 14 |
| maxmessage | Message for players above max level | Don't you think it's time to kill the dragon? |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| statsbuytoday | Stats bought today | 0 |
| statsselltoday | Stats sold today | 0 |

## Hooks
- `village` – shop link in the market section.
- `newday` – resets the daily buy/sell counters.

## Database & files
Module settings and prefs only; changes the player's `gold`, `attack`, `defense`, `maxhitpoints`, `hitpoints`, `turns`, `charm`. Logs trades with `debuglog`.

## Notes
- Balance: 50 attack or defense per day for 100,000 gold is far beyond normal progression, and the points are permanent (they survive dragon kills unless another module resets them).
- The POSTed amounts are not converted to integers. Fractional amounts work: e.g. selling 0.4 attack pays 200 gold while the stored attack value is rounded back up when the account is saved, so players can farm gold. Buying fractions likewise consumes little of the daily limit.
- The sell form always checks the amount against **attack**, whatever stat is chosen, so players can sell defense, HP, forest fights or charm below zero (negative max HP or turns) as long as their attack is high enough. Selling HP also lowers current HP with no death check.
- The sell form's button is labelled "buy".
