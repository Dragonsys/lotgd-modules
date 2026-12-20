# Coins Module

`classic-lotgd/coins.php` · **Category:** Coins · **Version:** 2.01 · **Author:** R4000, DaveS Repairs
**Requires:** None
**Source:** coins.zip from dragonprime-reborn.ca

## Summary
A light collecting side-game: players find rare coins in the forest one at a time and can sell some of them at a village coin shop.

## What it does
- **Forest event** (weight 50): the player picks up the first coin in this order they do not yet own: Tarnished, Rubber, Bronze, Silver, Gold, Rune, Magical, Unknown. Once all eight are owned, a platinum coin is "glued to the floor" and nothing happens.
- **Rare Coin Shop** (market nav in `storeloc`): nudge the old man Squib to ask about coins, ask whether he sells any (he doesn't), or, once the player has the Tarnished coin, sell Bronze (10 gold), Silver (20 gold) or Gold (200 gold) coins.
- **Bank**: players with the Tarnished coin can "Show Elessa your coins" for a list with short descriptions.
- Coins have no in-game effect beyond selling.

## Settings
| Setting | Description | Default |
|---|---|---|
| storeloc | Where does the store appear? | main village |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| unknowncoin, magicalcoin, runecoin, goldcoin, silvercoin, bronzecoin, rubbercoin, tarnishedcoin | Whether the player has each coin | 0 |

## Hooks
- `village`: shop nav.
- `footer-bank`: "Show Elessa your coins".
- `inn-footer`: meant to show a hidden shop door 1 time in 20 (see Notes).
- `changesetting`: follows a village rename.
- Event hook `forest` (chance 50).

## Database & files
None.

## Notes
- Selling a coin clears its pref, and the next forest find re-awards the first missing coin, so players can repeatedly find and sell the Gold coin for 200 gold each time.
- The inn hook is registered as `inn-footer` (core uses `footer-inn`) and checks a `shop` setting that does not exist, so the inn door never appears.
- The PHP-version check in install tests for `strtolower`, which always exists.
