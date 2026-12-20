# The Lumber Yard

`classic-lotgd/lumberyard.php` · **Category:** Materials · **Version:** 5.23 · **Author:** DaveS, help from Chris Vorndran
**Requires:** None (optional tie-ins: orchard, treeguard, bakery, alignment, bearhof, cityprefs, cities, allprefseditor)
**Source:** lumberyard.zip from dragonprime-reborn.ca

## Summary
A forest location where players spend turns chopping trees in three phases to earn "squares of wood", which they can sell to the foreman for gold or keep for other modules that use wood. The yard has a shared, server-wide tree supply that players deplete and replant, and it is periodically clear-cut.

## What it does
- **Location:** a "Lumber Yard" link in the forest. See Notes for the `limitloc` logic.
- **Daily limit:** `lumberturns` activities per day (default 7), reset on the player's new day or, with `runonce`, the system new day. Every activity also costs forest turns.
- **First visit:** the foreman explains the rules (shown again via "Remind Me of the Rules").
- **Cutting (op=work)** cycles through three phases, 1 turn and 1 activity each; finishing phase 3 gives 1 square and removes 1 tree from the yard. Each phase rolls 1–20:
  - Phase 1 (chop): mostly success; events include bear droppings (100 gold, `beargem` gems, -1 charm), a near-fatal leg cut (HP set to 1, phase not done), two phases at once, a gem, losing up to 100 gold, a falling tree (HP 1, half gold, 5% experience, done for the day), minstrels debuff, "Ni!" attack buff, and orchard events (see below). With the orchard module and lemon seed quest (`seed`==13, `alloworchard`), a 4 in 20 roll redirects to the orchard.
  - Phase 2 (drag): mostly success; extra turn losses, +2 turns, a free square, `crushgold`/`crushgem`, experience, the gnome buff + `gnomegold`, poison ivy (survives new day), or a **Great Big Bear** fight (2 in 20).
  - Phase 3 (saw): mostly success with the square; buffs, charm, 50 or 10 gold + `fingergem` gems, a second square for an extra turn, a **Burly Lumberjack** fight (1 in 20), a trip to Hara's Bakery (bakery module: square and tree are given back and the player's location changes to the bakery city), or paying 200 gold to save a turn.
  - Fights: winning gives experience and refunds the turn. Losing to the bear kills the player (all gold, 10% experience). Losing to the lumberjack leaves 1 HP, takes all gold and the square just earned, and ends the day's lumber work.
- **Orchard tie-in** (orchard active, `chopop` on, players with orchard tree level > 1 exist): you may be fined 200 gold that goes to a random orchard owner's bank; accidentally chop someone's tree (they lose a tree level and get mail; you get +3 turns); or be offered to deliberately chop or spare a tree (alignment -/+ `fruitalign`). Odds depend on how many orchard trees exist and on the treeguard module.
- **Planting:** 2 turns and 2 activities per tree, +1 tree in the yard and +1 on the Arborists list. Random bonus: a gem (or 1 in 10 of that, being "mostly dead": HP 1, 5% experience, done for the day, tree not counted), +25 HP, +5 turns, 200 gold and 1 charm, or a defense buff.
- **Shortage / clear-cut:** if trees fall below `plantneed`, the foreman asks for planting; players may still chop ("evil chop": possible alignment loss of `alignevil`, news, and a 150-gold tax). If the yard is clear-cut, chopping is closed until enough trees are planted.
- **Foreman's office:** shows the ledger and sells squares at today's `squarepay` (random between min and max, set each system new day). With `leveladj`, pay = price × level / 15. `levelreq` and `maximumsell` restrict sales.
- **Hall of Fame:** "Lumberjacks" (total squares) and "Arborists" (trees planted) lists in the HoF.
- **System new day:** grows the yard by `daygrowth` up to `fullsize`; rolls `cutpercent`% to add a clear-cut counter; at `clearcut` counters the yard is set to 0 trees and marked cut down; the flag clears once trees exceed `plantneed`.
- The readme mentions a "dwcostwood" file for dwellings; it is not in this package. Upgrades from pre-5.0 need `lumberyardconvert` (steps in `modules/lumberyard/readme.txt`).

## Settings
| Setting | Description | Default |
|---|---|---|
| runonce | Reset lumber activities only on system new day | 0 |
| fullsize | Trees when the yard is full | 200 |
| remainsize | Trees currently in the yard | 200 |
| plantneed | Minimum trees before chopping is allowed normally | 100 |
| alignevil | Alignment lost for chopping during a shortage | 3 |
| daygrowth | Trees grown each system new day | 10 |
| clearcutter | Name of the clear-cutting madman | Evil Douglas |
| clearcut | Counters before the yard is clear-cut | 10 |
| cccount | Current clear-cut counters | 0 |
| cutpercent | Percent chance per system new day to add a counter | 50 |
| cutdown | Yard is currently clear-cut | 0 |
| lumberturns | Activities per day | 7 |
| limitloc | Limit location: 0 No, 1 one city, 2 by cityprefs | 0 |
| lumberloc | City when limited by location | game's village name |
| chopop | Allow chopping other players' orchard trees | 1 |
| fruitalign | Alignment lost/gained for chopping/sparing a fruit tree | 7 |
| alloworchard | Allow finding the orchard lemon seed here | 1 |
| squarepaymin | Minimum price per square | 250 |
| squarepaymax | Maximum price per square | 350 |
| squarepay | Today's price per square | 250 |
| leveladj | Scale price by level (× level / 15) | 1 |
| levelreq | Level needed to sell wood | 1 |
| maximumsell | Max squares sold per day (0 = unlimited) | 0 |
| woodsold | Running total of squares sold (stock for other modules) | 0 |
| beargem | Gems from bear droppings (phase 1) | 1 |
| crushgold | Gold from crushed adventurer (phase 2) | 250 |
| crushgem | Gems from crushed adventurer (phase 2) | 1 |
| gnomegold | Gold from the gnomes (phase 2) | 200 |
| fingergem | Gems from the cut fingers (phase 3) | 1 |
| nosuper | Exclude superusers from the HoF | 0 |
| usehof | Show the Lumberjacks HoF | 1 |
| usehofp | Show the Arborists HoF | 1 |
| perpage | Players per HoF page | 25 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| user_stat | Show squares in the stat bar: 0 No, 1 Personal Info, 2 Materials | 0 |
| allprefs | Serialized array: `firstl`, `usedlts`, `phase`, `squares`, `squareshof`, `planthof`, `ccspiel`, `fruitname`, `fruitid`, `squaresold` | empty |

prefs-city:
| Preference | Description | Default |
|---|---|---|
| chophere | Lumber Yard appears in this city (when `limitloc` = 2) | 1 |

## Hooks
- `forest` – adds the Lumber Yard link (location rules below).
- `newday` – resets activities and daily sales (unless `runonce`), shows the tree count, clears the clear-cut notice flag.
- `newday-runonce` – tree growth, daily price, clear-cut counter; with `runonce` resets every account's activities.
- `footer-hof` – adds the Lumberjacks / Arborists HoF links.
- `charstats` (priority 101) – shows squares of wood per `user_stat`.
- `allprefs` / `allprefnavs` – Allprefs Editor links (the first only for SU_EDIT_USERS).

## Database & files
- No tables. Writes `accounts.goldinbank` directly for the orchard fine; reads/writes `orchard`, `treeguard`, `bakery` and `bearhof` module prefs.
- Helpers in `modules/lumberyard/` (phases, office, planting, HoF, navs, `dohook/`). `modules/lumberyard/readme.txt` is install material.
- Several features (phase 1, HoF, `newday-runonce` with `runonce`) loop over every account and load its prefs, which is slow on large servers.

## Notes
- **Daily sell cap bypass:** `lumberyard_sellsquare()` computes the remaining cap from `$allprefs['woodsold']`, a key that is never set (the counter is `squaresold`). The office only offers the sell form while under the cap, but one sale can then sell up to the full `maximumsell` again. The POST `sell` value is clamped to 0..max but not to an integer, so fractional squares can be sold.
- **Location bug:** in the forest hook, if the `cities` module is active and `limitloc` is 0 (or 2 without cityprefs), the link is never shown.
- `op=superuser` (allprefs editor) has no superuser check itself and relies on only being linked from the Allprefs Editor; it requires `modules/allprefseditor.php`.
- `clearcutter` is declared as `int` but holds a name.
- Texts and effects differ in places: planting "3 forest fights" gives 5 turns; bear droppings say "lose 2 turns" but take 1; the accidental orchard chop says 2 extra fights but gives 3.
- In phase 1, `$n` is undefined when the orchard module is inactive (PHP notice only).
