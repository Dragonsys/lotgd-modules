# Dragon Eggs Expansion

`classic-lotgd/dragoneggs.php` · **Category:** Dragon Expansion · **Version:** 1.01 · **Author:** DaveS
**Requires:** dragoneggpoints 1.0
**Source:** dragoneggs0.zip from dragonprime-reborn.ca

## Summary
A large expansion for players past a set number of dragon kills: they get a few "research" turns per day to search up to 25 town locations for dragon eggs. Each search rolls a random encounter (fights, allies, blessings/curses, gold/gem trades, small quests) and destroying eggs earns Dragon Egg Points. Locations unlock by dragon kills and/or Lodge-point passes. It ties into many optional modules and ships with companion modules (Dragon Egg Points, Jail, Library, Docks, Rumors, etc.).

## What it does
- **Who**: players with at least `mindk` (1) dragon kills. With `notice` on they get a system mail the first new day they qualify.
- **Research turns**: `research` (4) per day, shown in the character stats ("Dragon Egg Searches", with an info link in the village). All players' counters are reset on each server new day; with `reset` set to "Newdays" they are also reset on each player new day.
- **Locations**: a "Search ..." nav is added to each place, coloured by access (green = can search, yellow = need more DKs, blue = need a Lodge pass, orange = both, white = open to everyone today).
  - Core places: Healer, Bank, Warrior Training, Inn, Hall of Fame, Weapons, Armor, Gypsy tent, Stables, Gardens, Curious Looking Rock, Daily News and the capital's village square.
  - Optional places, when the module exists: Old House (`oldhouse`), Jail (`jail`/`djail`), Bakery (`bakery`), Heidi's (`heidi`), Library (`library`/`dlibrary`), Jeweler (`jeweler`), Petra's (`petra`), Gift Shop (`pqgiftshop`), Old Church (`oldchurch`), Docks (`docks`/`oceanquest`), Outhouse (`outhouse`) and Inner Sanctum (`sanctum`, members only, replaces the Inn).
  - Each location has a `<place>min` (extra DKs above `mindk`), a `<place>lodge` (Lodge points for a pass that lasts until the next dragon kill, bought from the Lodge) and a daily `<place>open` flag. Defaults range from 0 extra DKs (Healer, Bank, Old House) to 50 (Library); passes cost 0–50 points (e.g. Old House 10, Jail 25, Armor 35, Heidi/Stables/HoF/Docks 50).
  - Each server new day, every restricted location has a small chance (1 in min + lodge/10, clamped 5–50) to open for everyone, announced in the news. `allopen` forces all locations open for that many days, and `randomallopen` gives a random 1-in-N chance of an all-open day.
- **Encounters** (roll 1–35, or 1–36 when the `rumors` module applies). Typical results:
  - Fights with themed monsters (Fire Hound, Wraith, Rat, Heat Vampire, Zombie, Green Slime, Newsboy, etc.): a win gives experience and sometimes gems, and a loss means death or experience loss.
  - Finding and destroying an egg (+1 Dragon Egg Point, sometimes for a gem or gold cost).
  - Meeting one of 12 allies, who join as a buff that survives the new day (only one ally at a time; first meetings are recorded for the Dragon Egg Library).
  - Blessings and curses, which are buffs that survive the new day and cancel each other.
  - A daily "retainer" stipend, a marble-jar guessing game at the weapon shop, an antique lantern, and a missing puzzle piece for Heidi (the forest event below).
  - Two multi-step delivery quests across locations.
  - Case 36 starts a rumor from the `rumors` module.
- **Retainer**: once gained, each server day it may pay `retainerpay` (100) gold, 1.5× that, nothing, or (1 in 8) be lost.
- **Gem Exchange**: if a player triggers it at the Daily News, a shop named after them opens in the capital for `open` (24) days, buying gems for `minvalue` + 50 × (level − `minlevel`) gold, capped at `maxvalue` (100–500), up to `maxperday` (3) gems per player per day, levels `minlevel` (5) to 14.
- **Deserted egg**: one encounter can leave a "Destroy Deserted Egg" nav in the capital for the rest of the day.
- **Forest event**: chance 100 only while the player is looking for Heidi's puzzle piece; finding it lets them finish her puzzle that day.
- **Dragon kill**: clears research count, retainer, quest progress, Lodge passes and other per-DK state.
- **Install**: the readme (`modules/dragoneggs/readme.txt`) says to install `dragoneggpoints` first. Footer hooks for optional modules are only registered if those modules are active when this module is installed, so install the optional modules first (or reinstall this one afterwards).

## Settings
| Setting | Description | Default |
|---|---|---|
| notice | How players find out about the expansion (No notice / mail) | mail |
| mindk | Base DKs needed to search for eggs | 1 |
| research | Researches per day | 4 |
| allopen | System days that all locations are open | 0 |
| randomallopen | Random all-open days (No, 1 in 10/20/50/100) | 1 in 20 |
| retainerpay | Retainer pay per system day | 100 |
| reset | Reset researches on new days or system new days | System Newdays |
| jar | Extra gold in the marble-jar prize | 0 |
| marbles | Marbles in the jar (current answer) | 0 |
| townegg | Is there a town egg available? | 0 |
| deserter | Name of the deserter | (empty) |
| open | Days the Gem Exchange stays open (0 = never) | 24 |
| left | Days the Gem Exchange has left | 0 |
| found | Who caused the Gem Exchange to open | (empty) |
| minlevel | Minimum level to exchange gems (1–14) | 5 |
| minvalue | Minimum gem exchange rate (100–300) | 100 |
| maxvalue | Maximum gem exchange rate (350–600) | 500 |
| maxperday | Maximum gems to exchange per day (1–10) | 3 |
| `<place>min` | Extra DKs above base to research `<place>` | 0–50 (see above) |
| `<place>lodge` | Lodge points for a research pass to `<place>` | 0–50 (see above) |
| `<place>open` | Is `<place>` open for all players today? | 0 |

`<place>` is one of: heal, bank, witch (Old House), uni (Training), police (Jail), inn, weapons, diner (Bakery), gypsy, armor, jewelry, tattoo, magic (Gift Shop), heidi, gardens, animal (Stables), rock, church, hof, news, docks, bath (Outhouse), library.

## Player preferences
| Preference | Description | Default |
|---|---|---|
| notice | Has the player received the notice mail? | 0 |
| inform | Informed that all locations are open today? | 0 |
| researches | Researches used so far | 0 |
| retainer | Has a retainer (No / Yes / Owed payment) | 0 |
| monster | Which monster the player is fighting | 0 |
| quest1 | Phase of the first quest (0–6) | 0 |
| quest2 | Phase of the second quest (0–5) | 0 |
| marblecount | Heard the current marble count? | 0 |
| exchange | Exchanged egg points for permanent HP this DK? | 0 |
| puzzlepiece | Looking for the missing puzzle piece (No / Yes / Found) | 0 |
| lantern | Has the lantern (No / Yes / Yes - old) | 0 |
| sold | Gems sold to the exchange today | 0 |
| book | Has a book from the library? | 0 |
| `<place>access` | Bought a Lodge pass to `<place>` this DK | 0 |

Undeclared prefs used: `marblecheck`, and `rumor`/`progress` (cleared at DK).

## Hooks
- `village` – research nav in the capital, Gem Exchange, deserted egg.
- `footer-armor`, `footer-bank`, `footer-gardens`, `footer-gypsy`, `footer-healer`, `footer-hof`, `footer-inn`, `footer-news`, `footer-rock`, `footer-stables`, `footer-train`, `footer-weapons` – research navs and quest steps at core locations.
- `footer-bakery`, `footer-heidi`, `footer-oldchurch`, `footer-oldhouse`, `footer-outhouse`, `footer-petra`, `footer-pqgiftshop`, `footer-jeweler`, `footer-jail` or `footer-djail`, `footer-oceanquest` or `footer-docks`, `footer-library` or `footer-dlibrary`, `footer-sanctum` – same for optional modules (registered only if active at install).
- `charstats` – searches left and retainer status.
- `dragonkill` – per-DK resets.
- `lodge` – research pass purchases.
- `pointsdesc` – Lodge description of passes.
- `newday` – notice mail, quest/puzzle resets, retainer pay.
- `newday-runonce` – resets researches/retainer/sold for everyone, random location openings, all-open days, Gem Exchange countdown.
- Event hook `forest` – puzzle piece, chance from `dragoneggs_chance()`.

## Database & files
- Over 170 helper files in `modules/dragoneggs/`: `dragoneggs.php` (op dispatcher), one file per location (`dragoneggs_<place>.php`) plus one per multi-step encounter (`dragoneggs_<place><case>.php`), `dragoneggs_attack.php`/`_victory.php`/`_defeat.php` (monster fights), `_exchange.php`, `_lodge.php`, `_install.php`, and `dohook/*.php`.
- Calls `rumors_rumor()` from `modules/rumors.php` (the separate Rumors module) for encounter 36.
- Direct `UPDATE`s on `module_userprefs` each server day; picks random creatures from `creatures` for some fights.
- `modules/dragoneggs/readme.txt` – overview, list of optional modules and companion modules.

## Notes
- **Leftover debug code:** three locations ignore the random roll and always run one encounter: the capital square always gives case 5 (`switch(5)`, Zithria the Gypsy), the Stables always case 25 (`switch(25)`) and the Daily News always case 27 (`switch(27)`, Newsboy fight). As a result most of their content, including the Gem Exchange (news case 21), can never trigger.
- **Gem Exchange:** the POSTed gem count is not cast to an integer. Fractional amounts (e.g. 0.4) pay gold while the fractional gem loss is rounded away when the integer `gems` column is saved, so players can get gold for free up to the daily limit.
- The Lodge purchase page maps location 20 to `oldchurch` while everything else uses `church`, so a Church pass charges nothing and grants no access (only matters if `churchlodge` is set above 0).
- The daily auto-open check tests `is_module_active("hiedi")` (typo), so Heidi's Place never opens for everyone at random.
- The Lodge hook checks `dlibrary` twice, so with only the original `library` module the Library pass is not offered.
- `dragoneggs_install()` does not return the include's `true`.
- The `reset` setting definition is malformed (`enum,...,bool|1`).
- Most result pages trust the links that lead to them (for example, the Lodge confirm page does not check points again).
