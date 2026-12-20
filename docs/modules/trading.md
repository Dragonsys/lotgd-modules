# Trading

`classic-lotgd/trading.php` · **Category:** PQcomp · **Version:** 2.2 · **Author:** Lonny Luberts
**Requires:** None
**Source:** trading98.zip from dragonprime-reborn.ca

## Summary
A trading post in every village where players buy and sell twelve trade goods at prices that re-roll per town, carrying up to 50 items in a pack. A forest event sends robbers after the goods (or the player's gold and gems).

## What it does
- **Village**: "<Town> Trading Post" under the market section.
- **Prices and stock**: when a player enters a trading post in a different town from their last one, prices are rolled for that visit: fox pelts 1–5, fish eyes 5–10, worms 3–8, bat wings 8–13, eye of newt 10–15, puppy dog tails 15–20, frog legs 13–18, wort 20–60, shrunken heads 100–200 gold; wool 3–4, cloth 3–4, leather 4–6 gems. A random availability roll decides which goods are offered (rarer goods need higher rolls). In single-town mode the shop is reset each new day so prices re-roll daily.
- **Buy / Sell** at the same posted price; quantity typed in a form. The pack holds 50 items total. Each transaction uses one of `trades` daily trades (default 20).
- Inventory shows in the stats panel (or via the `tradebackpack` hook if a `backpack` module is active). All goods are lost on dragon kill.
- **Forest event "A Band of Robbers"** (weight 100): Fight or Give them what they want ("Run" also starts the fight). Robbers have the player's attack/defense +1–3, level +1, and HP = player's current HP × `robberhp`. Losing or giving in: 2 in 3 chance (if carrying goods) they take a random number of items, otherwise a random amount of gold and gems.

## Settings
| Setting | Description | Default |
|---|---|---|
| trades | Daily trades | 20 |
| robberhp | Robber hitpoints multiplier (0.75 Low to 4 Very High) | none set |
| singletown | Is this a single-town installation | 0 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| fox, fish, worms, bat, newt, dog, frog, wort, heads, wool, cloth, leather | Quantity of each good carried | 0 |
| foxprice … leatherprice | Current price of each good at the last shop | 0 |
| foxavail … leatheravail | Availability roll of each good at the last shop | 0 |
| dailytrades | Trades left today | 20 |
| shop | Last visited shop (town) | (empty) |

(`message` is also used as a pref for the result text but is not declared.)

## Hooks
- `charstats` – inventory list.
- `dragonkill` – clears all goods.
- `newday` – resets daily trades; clears the last shop in single-town mode.
- `village` – Trading Post link.
- Event hook `forest` – robbers, chance 100.
- Provides `tradebackpack`.

## Database & files
No tables. Shop code in `modules/lib/trading.php`, forest event in `modules/lib/trading_event.php`.

## Notes
- Gem arbitrage: wool, cloth and leather are bought and sold for gems, and prices re-roll in each town (or each day in single-town mode). Buying 50 wool at 3 gems and selling at 4 elsewhere gains 50 gems per round trip, so players can generate gems freely. Gold goods allow the same with gold.
- Quantities come straight from `$_POST` without an integer cast: fractional amounts are accepted, and non-numeric input causes errors on PHP 8. Negative values are clamped to 0.
- `robberhp` has no default value, so until an admin saves the settings robbers start with 0 HP.
- In the event, the item-theft branch never clears `specialinc`, so "Return to Forest" starts a new robbery. Gem theft uses an undefined `$gmes`, so it steals 0–1 gem regardless of what the player has (gems or gold can go to -1 when the player has none). A defeated player gets HP 0 but is not marked dead.
- The Shrunken Heads offer checks `wortavail` instead of `headsavail`.
- Buying does not reduce the shop's availability.
- Adds a credit link to pqcomp.com on every shop page.
