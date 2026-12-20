# User controlled inns as dwellings

`classic-lotgd/dwinns.php` · **Category:** Dwellings · **Version:** 2.16 · **Author:** SexyCook and Maeher
**Requires:** dwellings 20060724
**Source:** Dwellings__dwinns0.zip from dragonprime-reborn.ca

## Summary
A dwelling type that lets players own and run an inn. Other players rent rooms, eat meals and drink the owner's ale there, and the owner collects the takings (minus 10% tax) each new day. Inns can be upgraded from 0 to 10 stars, which improves what guests get from sleeping there.

## What it does
**Buying**: an "Establish an Inn" link in the hamlet for players with `dkreq` (default 10) DKs; default cost 25,000 gold, 25 gems, 25 turns. Inns are public by default (`maxkeys` = 123456789): the registry shows "Tresspass", key management is hidden, and non-owners cannot see the coffers. The hamlet lists open inns in the village with their star rating; inns with a paid advert also get a link in the village tavern section.

**Guests** (and the owner, if `ownerguest`):
- **Get a room**: costs the inn's room price × player level (base `basisprice` 12, +6 per star, owner adjustable ±3 per star). One room per day, only while rooms > guests. Then "Go to sleep (Logout)". At the next new day the guest wakes with an effect by star level: 0 = 1 HP, 1–4 = 25/50/75/90% HP, 5 = nothing, 6 = 110% HP, 7 = +2 charm, 8 = 1–20 × level gold, 9 = 125% HP and +1 turn, 10 = 150% HP, +1 turn, +1 charm.
- **Sit at a table** (meals, up to `maxdwinnsmeals` per day): injured players are fully healed for log(level) × (missing HP + 10) gold; at full health in a starred inn a meal adds level + stars HP for (level + stars) × (120 − 2 × stars) gold.
- **Sit at the bar**: buys the inn's ale for 10 × (brew experience + licence quality) × level gold. It gives a combat buff whose rounds, attack and defence come from the owner's ale customisation and grow with brew experience and licence. Adds `aledrunk` drunkenness and a hard drink in the core drinks module, and is blocked when the drinks module's limits are reached.

**Owner** (Dwellings Extras inside the inn):
- **Kitchen**: cook a meal for 1 turn or buy one for (5 + stars) × (120 − 2 × stars) gold. Meals may rot overnight (up to `maxrottenmeals`%).
- **Brewery**: name the ale once, buy a 30-day brewing licence (1,000 / 10,000 / 100,000 gold for quality 1/2/3), brew 1, 5 or 10 litres for that many turns. Every 1,000 litres raises brew experience (max 10). Ales may go stale overnight (up to `maxstaleales`%). "Customize your Ale" distributes up to `maxalepoints` (15) points over rounds/attack/defence, max `maxalepointseach` (10) each.
- **Build new rooms**: `roomgold`/`roomgems` × (stars + 1)/2 each.
- **Improve the place**: next star costs `multimpgold` × star gold and `multimpgems` × star gems, plus star-count wood and stone if `lumberyard`/`quarry` are active. Stars 7–10 close the inn to guests for 3–6 days.
- **Change room price**, **Pay for adds** (30 days in the village tavern list for price × `multaddgold` gold and stars × `multaddgems` gems; inn must be named), **Check Statistics**.
- 30% of what is spent on rooms and stars is added to the dwelling's resale value.
- Each new day the owner gets the previous day's room, meal and drink income paid into the bank, minus 10% tax. A dragon kill wipes the not-yet-paid income.

## Settings
| Setting | Description | Default |
|---|---|---|
| dwname / dwnameplural | Display names | inn / inns |
| globallimit | How many allowed globally (0 = unlimited) | 0 |
| goldcost / gemcost | Purchase cost | 25000 / 25 |
| turncost | Turns to build | 25 |
| maxkeys | Max keys (123456789 = public) | 123456789 |
| ownersleep / othersleep | Allow sleeping for owner / others | Yes / Yes |
| maxsleep | Max sleepers | 2 |
| dkreq | DKs before this type is visible | 10 |
| typeid | Type number in the db (view only) | 10 |
| enablecof | Enable coffers | Yes |
| maxgold / maxgems | Coffer limits (0 disables, 12345 unlimited) | 10000 / 0 |
| goldxfer / gemsxfer | Per-transaction coffer limits | 250 (per level) / 2 |
| roomgold / roomgems | Cost of a new room (× stars/2) | 5000 / 3 |
| maxmealrand | Meal-rot roll range factor (× stars) | 3 |
| maxdwinnsmeals | Max meals a player can eat per day | 3 |
| maxrottenmeals | Max % of meals rotting per day | 50 |
| maxstaleales | Max % of ales going stale per day | 50 |
| basisrooms | Rooms in a new inn | 2 |
| basisprice | Base room price | 12 |
| multaddgold / multaddgems | Advert cost multipliers | 1000 / 2 |
| multimpgold / multimpgems | Improvement cost multipliers | 5000 / 5 |
| ownerguest | Owner may use the inn as a guest | Yes |
| aledrunk | Drunkenness added per ale (1–100) | 50 |
| maxalepoints | Total ale customisation points | 15 |
| maxalepointseach | Max points per ale attribute | 10 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| sleepingindwinn | Inn the user rented a room in (0 = none) | 0 |
| dwinnsmeals | Meals eaten today | 0 |

City prefs: `showdwinns` (Yes), `loclimitdwinns` (0), `userloclimitdwinns` (1).

## Hooks
- `village` – tavern-section links to advertised, open inns.
- `newday` – guest wake-up effects; owner income, meal rot, ale staleness, licence and advert countdown.
- `newday-runonce` – counts down renovation closures.
- `dwellings` (priority 100) – Establish link and list of inns in the hamlet.
- `dwellings-inside` – creates the inn row on first entry, shows the plaque and star text, guest and owner navs, hides coffers/keys/logout from guests.
- `dwellings-manage` – hides key management.
- `dwellings-list-type`, `dwellings-list-interact` – registry filter and Tresspass link.
- `dragonkill` – clears the owner's unpaid income logs.
- `dwellings-addsleepers` – raises the sleeper limit by rooms (when renting) or current guests.

## Database & files
- Creates table `dwinns` (rooms, guests, stars, price, ale data, stock, logs, statistics); uninstall drops it and removes the type row.
- Code in `modules/dwinns/install.php`, `uninstall.php`, `dohook/` and `run/` (one file per op). `modules/dwinns/changelog.txt` is the version history. A nested `modules/dwinns/dwinns/` copy from the archive is not used.

## Notes
- **Security:** the ale name (`run/drinks.php`, POST `newname`) and the ale customisation (`run/confirm-alechange.php`, POST `rounds`/`attack`/`defense`) are written into SQL unescaped. An inn owner can inject SQL, for example to set ale attack far beyond the 10-point cap and give everyone who drinks it a huge attack buff. The ale values are only range-checked as strings/numbers loosely.
- Almost every file under `dohook/` and `run/`, and `install.php`/`uninstall.php`, start with the short open tag `<?`. With `short_open_tag` off the module will not work (and install prints source).
- `run/buy-meal.php` and `run/stats.php` call `db_prefix(dwinns)` with an unquoted constant, which is an Error on PHP 8.
- The injured-meal price is log(level) × …, which is 0 at level 1, so level-1 players get free full heals.
- The bar caps brew experience at 10 when showing the price but `buy-drink.php` does not, so price and buff can differ from what was shown once over 10,000 litres are brewed.
- Five-star inns give no wake-up bonus. Closed inns are hidden in the hamlet list and village ads but can still be entered through the registry's Tresspass link.
