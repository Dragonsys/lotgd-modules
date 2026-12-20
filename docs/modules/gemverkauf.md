# Edelsteine (An- und Verkauf) (Gem Trading)

`classic-lotgd/gemverkauf.php` · **Category:** General · **Version:** 1.01 · **Author:** Oliver Wellinghoff
**Requires:** None
**Source:** gemverkauf.zip from dragonprime-reborn.ca

## Summary
German-language module that lets the gypsy in the village buy and sell gems for gold from a shared server-wide stock. Prices move with the stock level. It has PHP 8 fatal errors, lets players with no gems sell one anyway, and returns broken hook arguments.

## What it does
- In the gypsy's tent (`gypsy` hook) the gypsy says how many gems she has in stock (`menge`, shared by all players) and whether she is buying.
- **Buying**: 1, 2 or 3 gems if in stock, priced 3500 - 10 x stock, 7300 - 20 x stock and 11000 - 32 x stock gold. Lowers the stock.
- **Selling**: one gem for 1180 - 4 x stock gold, offered while the stock is below `max` (default 50) and the player has sold fewer than `maxuser` times today (default 3). Raises the stock.
- The player's daily sale count resets at new day.
- All text is German.

## Settings
| Setting | Description | Default |
|---|---|---|
| menge | How many gems are in stock (shared) | 10 |
| max | Up to what stock level the gypsy buys | 50 |
| maxuser | Maximum sales per player per day | 3 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| menge | Times sold today | 0 |

## Hooks
- `gypsy`: shows stock and adds buy/sell navs (`modules/gemverkauf/gemverkauf_hook_gypsy.php`).
- `newday`: resets the player's sale count (`gemverkauf_hook_newday.php`).

## Database & files
No tables. Code split into `modules/gemverkauf/` (hook dispatcher, one file per hook, `gemverkauf_kauf.php` for buying, `gemverkauf_verkauf.php` for selling).

## Notes
- **PHP 8:** `$_GET[op]`, `$_GET[menge]` and `$_GET[subop]` use bare words; on PHP 8 these are fatal errors, so buying and selling do not work.
- **Bug:** the sell nav is shown and the sell page runs without checking that the player has a gem, so a player with 0 gems can sell up to `maxuser` "gems" a day for gold and go into negative gems.
- **Bug:** the hook dispatcher returns `func_get_args()` (an array of the hook name and the original arguments) instead of the arguments, so the `newday` hook hands a malformed array to later modules and to core (e.g. `turnstoday`/`resurrection` keys are lost).
- `gemverkauf_run()` builds an include path from `$_GET['op']`; forced navigation keeps players to the offered `kauf`/`verkauf` links, but the value is not whitelisted.
- The buy price uses the stock value carried in the link, so it can be slightly stale if other players traded in between.
- The "level 15" message branch is effectively unreachable.
- Source is ISO-8859-1 encoded (umlauts).
