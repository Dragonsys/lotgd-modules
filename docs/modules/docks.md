# Dragon Eggs Docks

`classic-lotgd/docks.php` · **Category:** Dragon Expansion · **Version:** 1.01 · **Author:** DaveS
**Requires:** dragoneggs 1.0
**Source:** dragoneggs0.zip from dragonprime-reborn.ca

## Summary
Part of the Dragon Eggs expansion: a fishing area reached from the forest, with a bait shop, dock fishing, a deep-sea fishing ship with a map, fishing leaderboards and a server-wide record fish. It also adds a forest event where players dig up bait.

## Resurrection compatibility
**Not planned for conversion.** It is an older, cut-down copy of the docks in `oceanquest`, and the two use the same forest nav, so they cannot run together.

## What it does
- **Access**: "The Docks" nav in the forest for players with at least `dockdks` dragon kills (default 1), in every forest or only in `oceanloc` if `limitloc` is on.
- **Bait and Tackle Shack** (Hoglin): buy a fishing pole (`fishingpole`, 500 gold; lost at each dragon kill), a fishing book (125 gold; explains how gauge readings affect catches), a daily box of nightcrawlers (`fishingbait`, 25 gold; bait expires at each new day), or sell your nightcrawlers back (75% of the price, scaled by casts left; selling ends fishing for the day). Also notices/joke ads and leaderboards (biggest fish, most weight, most fish).
- **Dock fishing**: needs a pole and bait, and the 5 casts per day are shared with the ship. Each cast (roll 1–50) can catch nothing, fish of different sizes (bigger fish also give 1–4 extra forest turns), or a gold piece. It can also hook a talking "wishing fish" (take a gem or weigh it), lose the pole, cost a little HP or charm, or start a fight with a burly fisherman (win: experience; lose: experience and down to 1 HP). A new dock record stores the angler's name, and the top record (100 oz) gives +10 turns.
- **The Corinth (deep-sea expedition)**: needs at least `fishmin` ounces (500) caught in total, a pole and bait, and no more than 1 cast used today, and it costs 1 forest turn. The player sails a 6×5 grid map (images in `modules/docks/images/`, or a text-only version if the interface is disabled) to four fishing spots. Each spot has a random temperature, depth and wind (check them with "Check Gauges"), and the combination decides the catch quality.
  - Outcomes include big fish, fights with a crew member or a shark, paying for damage (wood, a gem, 300 gold or turns), and searching a body.
  - A bag of gold on deck can be kept (+200 gold but drop to 1 HP), ignored (50% chance of a gem) or returned (+100 gold; adjusts `alignment` if active).
  - A very rare catch is **Captain Crouton** (`croutongold` 100000 gold and `croutongems` 25 gems, once per server). Later catches of "Baby Crouton" give a tenth of the gold and a fifth of the gems.
- **Forest event** (weight 100): the player finds soft soil and can spend a turn digging up nightcrawlers (gives bait if they have none) and also finds tin foil (57%), 100 gold (21%), a gem (14%) or both (7%).

## Settings
| Setting | Description | Default |
|---|---|---|
| dockdks | Minimum DKs required to go to the docks | 1 |
| limitloc | Limit Docks to exist in only one forest? | 0 |
| oceanloc | If limited: where the Docks appear (must be a city with a forest) | Main village name |
| interface | Disable the graphics interface? | 0 |
| pictures | Disable pictures? | 0 |
| fishingpole | Price of a fishing pole | 500 |
| fishingbait | Price of nightcrawlers per day | 25 |
| dockfish | Biggest fish caught on the dock (oz) | 0 |
| dockfishangler | Who caught the biggest dock fish | (empty) |
| fishmin | Ounces of fish the player must have caught to fish on the Corinth | 500 |
| captaincrouton | Who caught Captain Crouton | (empty) |
| croutongold | Gold reward for catching Captain Crouton | 100000 |
| croutongems | Gem reward for catching Captain Crouton | 25 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| bait | Does the player have bait? | 0 |
| pole | Does the player have a fishing pole? | 0 |
| stickstring | Has the player been offered a stick and a string? | 0 |
| fishbook | Does the player have the fish book? | 0 |
| readbook | Has the player read the book at least once? | 0 |
| fishingtoday | Number of casts today (0–5) | 0 |
| bigfish | Largest fish ever caught (oz) | 0 |
| fishweight | Total ounces of fish caught | 0 |
| numberfish | Number of fish caught | 0 |
| forestworms | Found nightcrawlers to sell to Hoglin? | 0 |
| wind1–4, depth1–4, temp1–4 | Conditions at the four ship fishing spots | various |
| quality | Quality of fishing spot (1–4) | 1 |
| direction | Which direction the ship faces | East |
| user_interface | Disable the graphics interface (player choice) | 0 |
| mazeturn | Maze turn | |
| fishmap | Fishing map (view only) | |
| pqtemp | Temporary information (current map square) | |

Undeclared pref `fishmaze` stores the map layout.

## Hooks
- `forest` – "The Docks" nav.
- `newday` – bait expires.
- `dragonkill` – fishing pole is lost.
- `newday-runonce` – resets every player's `fishmap` and `fishingtoday` (direct SQL on `module_userprefs`).
- `footer-hof` – leaderboard links in the Hall of Fame (see Notes).
- Event hook `forest` – dig for nightcrawlers, chance 100.

## Database & files
- Code split across `modules/docks/` (`docks.php` dispatcher, `docks_docks.php` dock/shop pages, `docks_fishingexpedition.php` map version, `docks_fishingexpeditiona.php` text version, `docks_fishmisc.php` ship outcomes, `docks_func.php` navs and fights, `docks_event.php` forest event, `dohook/*.php`).
- Map images `modules/docks/images/1.gif`–`30.gif`, `ship1.gif`, `ship2.gif`.
- Leaderboards query `module_userprefs` joined with `accounts`.

## Notes
- The Hall of Fame links check a setting `hof` that is not declared, so they never appear.
- The `pictures` setting is never used.
- The forest event uses `case forest:` (bare constant) and the map code uses `implode($maze, ",")` (reversed arguments); both are fatal errors on PHP 8.
- Dock fishing "pulled into the water" says you lose 2 charm but adds 1 charm.
- The Captain Crouton news lines have no `%s` placeholder, so the catcher's name is missing from the news; the debuglog uses an undefined `$gem`.
- The bait sell price travels in the nav URL, and nothing checks it again.
