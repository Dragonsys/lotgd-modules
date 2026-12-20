# The Quarry

`classic-lotgd/quarry.php` · **Category:** Materials · **Version:** 5.27 · **Author:** DaveS
**Requires:** None (optional: lostruins, alignment, masons, orchard, allprefseditor, bearhof)
**Source:** quarry0.zip from dragonprime-reborn.ca

## Summary
A village work site where players spend daily quarry turns (and forest fights) cutting blocks of stone, with random fights, gems, gold and the occasional Stone Giant siege. Stone can be sold for gold or used by other modules (e.g. dwellings). Large but well-contained.

## What it does
- **Location**: "The Quarry" in the gate nav of `quarryloc`. If `lostruins` is active and `usequarry` is off, the quarry only appears after it has been "discovered" in the Lost Ruins, carries a finder's name, and has a limited stock (`blocksleft`); when that runs out it closes and must be found again. Otherwise it is always open with unlimited stone.
- **First visit**: an intro with Slatemaker Shylle and Engineer Uraal, then the Rules page.
- **Working** ("Work the Quarry"): costs one forest fight and one of `quarryturns` daily quarry turns (default 3). Roll 1–30:
  - 4–8, 17, 27 (mostly): no block. 9–12: 1 block. 18: 2 blocks. 13: 1 block + gems (`case13ge`). 26: 1 block + 325–650 gold (`case26g`). 14: 1 block, +3 forest fights and a free quarry turn.
  - 15: drink water: +20 HP, −20 HP (min 1) or nothing. 16: 1 block, HP set to 1. 19: lose 750 gold (or all gold). 30: HP set to 7, no block.
  - 20: 1 block and a stranger: with `masons` active, a chance to be invited to the Secret Order of Masons (or a mason's reward of 250 gold + gems); without it, a ruler's envoy may give gems (also from `case20ge`).
  - 21–25: fights (Rock Lobster, Fossil Dinosaur, Great Big Bear, stone collapse, avalanche). Winning gives experience scaled by level and DKs, usually a block, sometimes gems (`caseb`, `casef`) and a refunded forest fight. Losing kills the player: all gold and 7–10% experience lost.
  - 27 (1 in 16 of its sub-rolls): "mostly dead": HP 1, lose 5% experience and all gold, no more quarry today.
  - 28–29: 1 block, then an ant-burning choice that shifts alignment (if active): burn (+1 charm, more evil), wander off (+1 gem, more neutral), stop them (full heal or +1 max HP, more good).
  - 1–3: if the `orchard` module needs the lime seed (seed stage 15) and `alloworchard` is on, redirects to the orchard; otherwise counts as a failure.
- **Office**: buy Death Insurance for the day (`insurecost`, 100 gold), which pays `inspaygold` (1000) gold and `inspaygems` (5) gems if killed by a quarry fight (not by giants). Sell blocks at today's price (`blockpay`, rerolled daily between `blockpaymin` and `blockpaymax`, optionally × level/15), subject to `levelreq` and `maximumsell` per day.
- **Stone Giant siege**: with lostruins off (or `usequarry` on), each new day has `sgpercent`% chance to add a counter; at `giantatk` counters the quarry is under attack by `numbgiant` giants. With lostruins on, the siege starts when the stock falls to half of `blockmin`. During a siege a player entering the quarry must fight one giant per day (small/medium/large/huge); wins give experience and 1–4 forest fights; the last giant killed ends the siege with a news line. Players are told about sieges at new day.
- **Hall of Fame**: "Master Masons" (blocks cut) and "Giant Killers".
- **Stats**: optional "Stone" count in the stat bar (player pref).
- Superusers with Edit Users can edit a player's quarry data from the Allprefs Editor (requires `allprefseditor`).
- The readme (`modules/quarry/readme.txt`) mentions using a "dwcoststone" dwellings add-on for stone costs; that file is not in this archive.

## Settings
| Setting | Description | Default |
|---|---|---|
| quarryfinder | Who found the quarry | 0 |
| quarryloc | Where the quarry is | server village name |
| quarryturns | Quarry turns per day | 3 |
| runonce | Reset quarry turns only on server-generated game day | 0 |
| usequarry | Use quarry without finding it in Lost Ruins | 0 |
| blockmin / blockmax | Range of blocks available in a new quarry (lostruins) | 85 / 115 |
| blocksleft | Blocks left in this quarry (lostruins) | 100 |
| newsclosed | Closure already announced | 0 |
| alloworchard | Allow finding the orchard lime seed here | 1 |
| ruler | Name of the ruler | The King |
| blockpaymin / blockpaymax | Daily stone price range (gold) | 250 / 350 |
| blockpay | Today's stone price | 350 |
| leveladj | Scale price by player level (÷15) | 0 |
| levelreq | Level required to sell stone | 1 |
| maximumsell | Max stone sold per player per day (0 = unlimited) | 0 |
| stonesold | Stone in stock from sales | 0 |
| case13ge | Gems for a gem pocket (1–2/2–3/3–5/5–10) | 2–3 |
| case20ge | Gems from a mason's reward | 5–10 |
| case20bge | Gems for perfect work without masons (unused, see notes) | 8–15 |
| case26g | Gold for a gold pocket (max) | 650 |
| caseb | Gems for destroying the boulder | 2–3 |
| casef | Gems from the Fossil Dinosaur | 3–5 |
| giantatk | Counters before a giant attack | 3 |
| sgcount | Current counters | 0 |
| sgpercent | Percent chance per day to add a counter | 30 |
| underatk | Quarry under attack | 0 |
| numbgiant | Giants per attack | 40 |
| giantleft | Giants left | 40 |
| insurecost | Insurance cost | 100 |
| inspaygold | Insurance gold payout | 1000 |
| inspaygems | Insurance gem payout | 5 |
| usehof | HoF for blocks | 1 |
| usehofgiants | HoF for giant killers | 1 |
| nosuper | Exclude superusers from HoF | 0 |
| perpage | Players per HoF page | 50 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| user_stat | Show stone in stat bar (0 no, 1 Personal Info, 2 Materials) | 0 |
| allprefs | Serialized data: `firstq`, `usedqts`, `blocks`, `blockshof`, `gianthof`, `insured`, `sgfought`, `sgattack`, `sgend`, `stonesold` | (empty) |

City pref (`prefs-city`): `quarryhere` – allow the quarry here (default 1; not used by the code).

## Hooks
- `village`: Quarry nav.
- `newday`: resets daily counters (unless `runonce`), announces siege start/end and discovery.
- `newday-runonce`: rerolls stone price, advances the siege counter, resets all players' counters when `runonce` is on, clears the masons daily offer.
- `footer-hof`: HoF links.
- `charstats` (priority 100): stone count.
- `changesetting`: follows a renamed capital.
- `allprefs`, `allprefnavs`: Allprefs Editor links.

## Database & files
No tables; all player data is a serialized `allprefs` pref. Code in `modules/quarry/` (`quarry.php` run page, `quarry_work.php`, `quarry_enter.php`, `quarry_rules.php`, `quarry_hof.php`, `quarry_func.php`, `quarry_install.php`, `dohook/*.php`). Readme in `modules/quarry/readme.txt`.

## Notes
- The sell form's POST `sell` is clamped to 0..available, but not to whole numbers, so fractional blocks can be sold.
- Several `newday-runonce` tasks and the HoF loop over every account and unserialize prefs one by one; slow on large servers.
- `$ndmg==translate_inline(...)` (comparison instead of assignment) leaves the giant fights' "dodge" messages empty; the huge-giant death text says "Large Stone Giant".
- `quarry_dead()` subtracts an undefined `$exploss` (no effect).
- The Allprefs Editor page (`op=superuser`) has no superuser check of its own and relies on the nav link, which is only shown to `SU_EDIT_USERS`.
- `prefs-city` `quarryhere` and the `case20bge` setting are defined but never read (the envoy reward uses `case20ge`).
