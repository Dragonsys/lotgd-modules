# Metal Mine

`classic-lotgd/metalmine.php` · **Category:** Materials · **Version:** 5.32 · **Author:** DaveS and MaryAnn
**Requires:** None (optional: alignment, drinks, musicshop, lumberyard, quarry, jonescave, bearhof, allprefseditor, metalmine_raceminedeath)
**Source:** metalmine00.zip from dragonprime-reborn.ca

## Summary
A large forest-side mining mini-game. Players travel to a mine, buy equipment, spend daily "mine turns" digging Iron Ore, Copper and Mithril, run into dozens of random events (fights, secret chambers, an elevator, quests), and sell the metal for gold. It also supplies metal to other DaveS "Materials" modules such as the Material Store.

## What it does
**Getting there.** A forest nav "Go to the Mine" appears in every forest (`limitloc` 0), only in `metalloc1` (1), or as three separate mine entrances in `metalloc1-3`, each fixed to one metal (2). The trip costs `ffs` forest turns (0 = direct link).

**Mine surface.**
- First visit: Lily, the owner, brings the player to her office for an introduction.
- **General Store** (Grober): pickaxes (Basic/Standard/Quality, 250/1200/4700 gold), helmets (220/1630/4025), helmet oil refill (5 gold; a helmet lasts about 1000 "swings"), a canary (25 gold, player names it), and a free "XXX" pick-me-up drink (max 3 per day, only below half HP and not too drunk: heals half/all/all+20 of missing HP with turn +1/0/-1, adds 35 drunkenness if the drinks module is active).
- **Rules** board: shows days without an accident and the daily turn limit.
- **Lily's Office**: sell metal per kilogram at `kilo` x `ffs` gold (optionally scaled by level/15 with `leveladj`; minimum level `levelreq`; daily cap `maximumsell`), trade 200 g of one metal for 100 g of another, and Lily's quests (find one of six items in the mine for a reward, which can include a permanent hitpoint).
- **Mine / Rescue**: enter the mine, or help rescue trapped miners if it is closed.

**Inside the mine.** Each day the player has `mineturnset` mine turns (reset on the player's new day, or on the server day if `runonce`). Without a helmet or oil the player wanders and loses all turns; otherwise travelling costs 1–3 turns depending on helmet quality. The metal section is random, weighted by alignment if `alignbase` and the alignment module are used, or fixed per entrance in 3-mine mode. Each "Work the Mine" rolls 1–100 plus 3 x pickaxe quality across about 46 events, including:
- ordinary veins (grams scaled by 1/`mineturnset`), broken/found pickaxes, sandstone, gems, gold;
- fights with a Burly Miner, a bear, a random real player (who gets a system mail and news), a Cave Troll, a mummy, Toothy McPicker's ghost and the Under the Well Troll;
- three "secret chamber" mazes built from images, a magic black ball, a wishing well (take/leave/give gold, with alignment changes), an elevator with a gnome and the multi-step "Search for Toothy McPicker" story;
- canary events (the bird warns of gas or dies; the player may save it);
- free wood or stone if the lumberyard/quarry modules are active;
- a race-based collapse check using the `raceminedeath` hook (see metalmine_raceminedeath);
- permanent hitpoint artifacts (if `permhps`).
- **Accidents**: some events add to an accident counter; at `collapse` triggers the mine collapses. The player who caused it is named in the news, optionally every account gets a system mail (`massyom`), every account's mine turns are reset so they can help, and the mine is closed. Each rescue attempt uses all of a player's mine turns; after `rescue` attempts the miners are freed, the last rescuer gets metal and a buff, and (if `massyom`) every player who visited the mine gets a mail: thanks, or an alignment penalty and a news line if they logged in during the disaster and did not help (`losealign`).

**Other.** Optional stat display of metals (pref `user_stat`), a "Metal Mining" stat block while in the mine, and Hall of Fame pages "Master Miners" and "Mine Rescuers". Superusers with Edit Users can edit a player's mine data through the Allprefs Editor.

## Settings
| Setting | Description | Default |
|---|---|---|
| minename | Name of the mine | Metal Mine |
| ffs | Forest fights needed to get to the mine | 2 |
| mineturnset | Mine turns per day | 10 |
| runonce | Reset mine turns only on server-generated game day | 0 |
| permhps | Allow permanent hitpoints from the mine | 1 |
| alignbase | Base metal type on alignment (a lot / a little / no) | 0 |
| losealign | Players who visited but did not help with a rescue lose alignment | 1 |
| limitloc | Mine location: All Forests / One City / 3 Mines with Different Metals | 0 |
| metalloc1 | Location of one-city mine or Ore mine | game village name |
| name1 | Name of Ore mine entrance | Hydra |
| metalloc2 | Location of Copper mine | game village name |
| name2 | Name of Copper mine entrance | Arrow |
| metalloc3 | Location of Mithril mine | game village name |
| name3 | Name of Mithril mine entrance | Swan |
| kilo | Base price per kilo (multiplied by ffs) | 150 |
| leveladj | Divide pay by player level (x level/15) | 0 |
| levelreq | Level required to sell metal | 1 |
| maximumsell | Max kilograms a player can sell per day (0 = unlimited) | 0 |
| metalsold1 | Iron Ore in stock from sales (used by Material Store) | 0 |
| metalsold2 | Copper in stock from sales | 0 |
| metalsold3 | Mithril in stock from sales | 0 |
| dayssince | Days without an accident | 0 |
| whodoneit | Who caused the last accident | (blank) |
| collapse | Triggers needed to collapse a section | 3 |
| accident | Triggers so far | 0 |
| down | Mine currently closed due to accident | 0 |
| rescue | Rescue attempts needed to free the miners | 15 |
| effort | Rescue attempts so far | 0 |
| massyom | Mail all players when miners are trapped (no penalty if off) | 1 |
| pickaxe1 / pickaxe2 / pickaxe3 | Price of Basic / Standard / Quality pickaxe | 250 / 1200 / 4700 |
| helmet1 / helmet2 / helmet3 | Price of Basic / Standard / Quality helmet | 220 / 1630 / 4025 |
| canary | Price of a canary | 25 |
| nosuper | Exclude superusers from the HoF | 0 |
| usehof | Use Metal Hall of Fame | 1 |
| usehofr | Use Rescue Hall of Fame | 1 |
| perpage | Players per HoF page | 25 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| user_stat | Show metals in stat bar (No / Personal Info / Materials) | 0 |
| maze | Secret chamber map (view only) | (blank) |
| pqtemp | Temporary information | (blank) |
| allprefs | Serialized array of all other player data (metals in grams, equipment, oil, canary name, turns used, quest and chamber progress, HoF counters) | (blank) |

## Hooks
- `charstats` (priority 111) – metal amounts and the in-mine status block.
- `footer-hof` – Master Miners / Mine Rescuers links.
- `forest` – mine entrance navs.
- `newday` – resets daily counters (unless `runonce`), reminds players of trapped miners.
- `newday-runonce` – increments days since accident; with `runonce`, resets every account's counters.
- `allprefs`, `allprefnavs` – links into the Allprefs Editor.

Fires the `raceminedeath` hook (used by metalmine_raceminedeath) during the collapse event.

## Database & files
No tables. All player data is in the serialized `allprefs` pref. Reads/writes prefs of lumberyard, quarry, musicshop, jonescave, bearhof, drinks and alignment when active. Code is split into `modules/metalmine/` (`dohook/*.php` per hook, `metalmine.php` dispatcher, `metalmine_*.php` per page, `metalmine_func.php` for fights and chamber events). Maze images are served from `modules/metalmine/metalmineimg/`. The Allprefs Editor page needs `modules/allprefseditor.php`.

## Notes
- Several operations loop over every account and load/save its prefs: the mass mail and turn reset on a collapse, the rescue completion mail, `rescue4`, the `runonce` new-day reset and every Hall of Fame view. These get slow on large servers.
- `maximumsell` is counted in kilograms but `metalsold` is incremented in grams, so with a cap set the player can effectively make only one sale per day.
- In the rescue-complete mail the alignment penalty uses the rescuer's own `since` counter instead of each recipient's.
- In `metalmine_mineortravel.php` the "lose your way" branch can never trigger (compares used turns to the limit plus the move) and adds an undefined `$mineturnsset`.
- The canary name is free text from a form; it is shown in stats and the HoF through LotGD's colour-code output.
- Price and metal type for selling and trading come from query-string values set by the module's own navs; this relies on forced navigation rather than re-checking.
- Defines an empty `metalmine_runevent()` inside the included run file.
