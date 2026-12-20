# Vessa's Clan Gem Shop

`classic-lotgd/vessaclan.php` · **Category:** Clan · **Version:** 9.3 · **Author:** CortalUX, based upon vessa by Reznarth
**Requires:** None (uses clanvault if active)
**Source:** vessaclan.zip from dragonprime-reborn.ca

## Summary
A clan-hall version of Vessa's gem exchange. Each clan has its own gem stock, and gold from purchases can go into (and payments for sales come out of) the clan vault. It has a negative-amount bug that lets players get gems cheaply and inflate their clan's vault.

## Resurrection compatibility
**Not planned for conversion.** A clan copy of a gem shop with a negative-amount bug.

## What it does
- Clan members see **Vessa's Clan Gem Exchange** on the clan hall main page.
- Level limits as in vessa: `enterlevel` (8) to `maxlevel` (14).
- The main page shows prices, daily limits, the clan's gem stock and, if clanvault is active, the vault's gold.
- **Buy Gems**: a drop-down (range field) from 1 to the most the player can afford, limited by the daily limit `gemsdailyb` (50) and the clan's stock. Each gem costs `gemcost` (2,000). If clanvault is active and `clango` is on, the gold paid goes into the clan vault.
- **Sell Gems**: drop-down from 1 to the most allowed by the player's gems, the daily limit `gemsdailys` (50) and, if `clanfrom` is on, the gold in the vault. Each gem pays `gemsell` (500); with `clanfrom` the gold comes out of the clan vault.
- **Talk to others**: a commentary area (section `vessaclan`) shared by all clans; listed in comment moderation.
- Daily counters reset on new day (not on resurrection).

## Settings
| Setting | Description | Default |
|---|---|---|
| clango | Money from purchases goes into the clan vault | 1 |
| clanfrom | Vessa pays for gems out of the clan vault | 1 |
| gemcost | Gold to buy a gem | 2000 |
| gemsell | Gold paid for selling a gem | 500 |
| gemsdailyb | Max gems bought per day | 50 |
| gemsdailys | Max gems sold per day | 50 |
| enterlevel | Minimum level to enter | 8 |
| maxlevel | Maximum level allowed | 14 |
| maxmessage | Message for players above max level | Don't you think it's time to kill the dragon? |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| gemsbuytoday | Gems bought today | 0 |
| gemsselltoday | Gems sold today | 0 |

Per clan (`prefs-clans`): `geminventory`, gems this clan stocks (default 100).

## Hooks
- `newday`: resets daily counters.
- `footer-clan`: shop nav for clan members.
- `moderate`: adds the commentary section to moderation.

## Database & files
No own tables. Reads and writes clanvault's per-clan pref `vaultgold`.

## Notes
- **Security:** the sell step (`gemsell2`) caps the POSTed amount from above but never checks for negative or fractional values. Posting `sell=-50` gives the player 50 gems for 25,000 gold (a quarter of the buy price), lets their gold go negative, lowers `gemsselltoday` (so the daily limit is never reached), and with `clanfrom` on adds 25,000 gold to the clan vault. The buy step clamps negatives but accepts fractions.
- In `gemsell2` the variable holding the new gem stock is overwritten by the vault balance when `clanfrom` is on, so the clan's `geminventory` is set to the vault's gold amount after every sale.
- The install message checks the misspelled module name `vessclan`.
