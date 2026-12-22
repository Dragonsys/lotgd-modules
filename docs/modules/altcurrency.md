# Alternate Currencies

`classic-lotgd/altcurrency.php` · **Category:** General · **Version:** 3.0 · **Author:** Lonny Luberts, code revision by Dragon89
**Requires:** None
**Source:** altcurrency0.zip from dragonprime-reborn.ca

## Summary
Adds admin-defined extra currencies (for example "Salt") that players find in the forest and in battle, trade at the bank, and that other modules can price items in. Currencies with a gold value are lost at dragon kills and on death.

## What it does
- **Currency editor** (grotto, players with the `moderate` pref): add, edit or delete currencies with name, gold value, gem value, found in battle (yes/no), battle find %, max found, allow exchange and allow purchase.
- **Bank exchange** (if `exchange` is on): "Currency Exchange" in the bank. For each currency with exchange enabled, players can sell (for its gold/gem value each) and, if allowed, buy at the same price. Negative amounts are refused.
- **Forest/travel event** (forest chance 100; travel 20 if `cities` is active): a roll under `forestchance` finds 1–`findmax` of a random currency. Otherwise a roll under `banditchance` has bandits steal a share of every currency.
- **Battles:** after a non-training win, one random battle-enabled currency may drop (1–`findmax`, with its battle %). A PvP win takes all gold-valued currencies from the victim. Losing a non-training fight loses all gold-valued currency.
- **Dragon kill:** gold-valued currencies are reset to 0.
- **Stats:** each currency is shown under "Personal Info" (pref `user_showinstats`).
- **Hall of Fame:** one page per currency with gold value 0 (`hoflimit` rows).
- **Install** creates the table and adds "Salt" (100 gold, 1 gem, found in battle 5%, max 5, exchange and buy enabled) if the table is empty.
- The readme (`modules/altcurrency/readme.txt`) explains how other modules can use the API: `altcurrency_buildlist()`, `altcurrency_adjustup()`, `altcurrency_adjustdown()`, `altcurrency_checkamt()`.

## Settings
| Setting | Description | Default |
|---|---|---|
| exchange | Allow currency exchange | Yes |
| forestchance | Chance to find currency in the forest (0–100) | (none) |
| banditchance | Chance to meet bandits in the forest (0–100) | (none) |
| banditperc | % of currency the bandits take (0–100) | (none) |
| usehof | Enable Hall of Fame | Yes |
| hoflimit | Players shown in the HoF | 25 |

Hidden setting `currencylist` caches the currency list for other modules.

## Player preferences
| Preference | Description | Default |
|---|---|---|
| user_showinstats | Show alternate currency in stats | Yes |
| moderate | Admin/moderator access to the editor | 0 |
| *<currency name>* | Quantity held (one int pref per currency, added dynamically) | 0 |

## Hooks
- `battle-victory`, `battle-defeat`: battle drops and PvP/defeat losses.
- `dragonkill`: clears gold-valued currencies.
- `superuser`: editor link.
- `charstats`: currency display.
- `footer-bank`: exchange link.
- `footer-hof`: HoF links.
- Event hooks `forest` (100) and `travel` (20, only if `cities` was active at install).

## Database & files
- Creates table `altcurrency` (id, name, goldval, gemval, battle, battlepercent, findmax, exchange, allowbuy). **Uninstall drops it.**
- Helper files in `modules/altcurrency/`: `altcurrency_dohook.php`, `altcurrency_editor.php`, `altcurrency_exchange.php`, `altcurrency_hof.php`, `altcurrency_run.php` (also holds the API functions), `altcurrency_runevent.php`. `modules/altcurrency/altcurrency/` duplicates them.

## Notes
- **Install uses `mysql_fetch_assoc()`, removed in PHP 7**, so install fails on modern PHP.
- **Forest event is broken by default:** the chance settings have no defaults, so nothing is ever found or stolen. The event still fires at weight 100 and prints "The bandits leave as quickly as they appeared!" with no bandits. The bandit share reads the misspelt setting `banditprec`, so bandits never take anything even when configured.
- **PvP defeat is backwards:** the loser's message names the winner's amount, the winner's own holding is doubled, and the loser's is zeroed.
- The file header warns the battle hooks may not work on 1.1.1 because `$badguy['type']` changed.
- The HoF query uses unprefixed table names (`module_userprefs`, `accounts`), so it breaks on servers with a DB prefix.
- Editor input (POST) goes into SQL unescaped. Only `moderate` users can reach it, but the run page never checks the pref itself and counts on the navigation.
- Exchange amounts are POST values without an integer cast. Negatives are refused; fractional amounts are accepted.
- Currency names become pref names. Renaming a currency orphans players' balances.
