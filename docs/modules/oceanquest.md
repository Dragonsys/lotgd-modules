# Ocean Quest

`classic-lotgd/oceanquest.php` · **Category:** Forest · **Version:** 5.25 · **Author:** DaveS
**Requires:** None (the superuser prefs editor uses `allprefseditor`; `bearhof`, `jobs` and `potions` are used if active)
**Source:** oceanquest0.zip from dragonprime-reborn.ca

## Summary
A large quest area reached from the forest: the Docks, with fishing, a pub, a trade store and ships. Players collect and restore a Royal Decree of Passage, sail to South Island and the kingdom of Pilinoria, free its king, defeat a Red Dragon and the sorcerer Xavicon, and are then made a trade Envoy who can run a profitable trade route. Includes fishing leaderboards and a trader Hall of Fame.

## What it does
- **Access**: "The Docks" in the forest for players with at least `dockdks` DKs (optionally only in `oceanloc`).
- **Forest event** (weight 100): soft soil with nightcrawlers. Digging costs 1 turn and gives bait plus a chance of 100 gold and/or a gem. The first decree piece can be found here.
- **Docks locations**:
  - Bait and Tackle Shack: fishing pole (`fishingpole` gold, kept until DK), bait (`fishingbait` gold, lasts a day), a fishing book (125 gold), notices, IOUs to pay off, selling nightcrawlers and coconuts, and the fishing leaderboards (biggest fish, total weight, number caught).
  - Dock fishing: up to 5 casts a day with pole and bait. Random fish weights, junk, a fight with a burly fisherman, a wishing fish, charm changes. Beating the all-time dock record at 100+ oz gives +10 turns. The record holder is stored in settings.
  - Seaside Pub: drinks priced per level (`price1`-`price4`), daily limit; buying rounds for `round` patrons unlocks hints and decree pieces.
  - Talk to the Sailors: random chatter, hints, and a 500-gold coin flip (40% win).
  - International Trade Store: sells Pilinoria goods others have traded in (see Trading).
  - Ships: Albania, Rhodando, Free Stone (flavour), Corinth (fishing expeditions), Luckstar (the quest ship).
- **The Decree**: four pieces (forest event, Hall of Fame "Peruse Documents", bait shop IOU, pub). With all four the healer offers "Paper Healing" (1000 gold, ready next day), then the bank notarizes it (free with more than 10,000 gold banked, else 500 gold).
- **Luckstar**: free passage with the decree; each trip costs a forest turn; in port every `inport` game days. A graphical sea map (or text navigation if `interface`/`user_interface` is set) leads to South Island and Pilinoria.
  - South Island: coconut, stream, a cave with a Water Guardian fight, a magic scroll, and a bear that can reappear.
  - Pilinoria: castle, cursed king (break the spell), village, healer, mystic, outhouse, Red Dragon fight (+450 gold), and Xavicon's fortress. Beating Xavicon gives experience and one reward: +10 charm, `xgold` gold, `xgems` gems, Xavicon's Wand (weapon damage 20) or Robe (armor 20). The king then grants the title "Envoy".
- **Corinth fishing expeditions**: once at least `fishmin` oz of fish have been caught, a daily expedition costs a turn; a map with wind/depth/temperature gauges. Rare catches "Captain Crouton" (`croutongold`/`croutongems`) and his son (one tenth of the gold).
- **Trading** (after freeing Pilinoria, from level `tradelevel`, up to `tradeperdk` times per DK, once a day): buy item 1-5 at the Pilinoria pier for `costN`, sell it at the docks store for 1.5x (with `chanceN`% it is junk worth 3 gold). Sold items appear in the store the next day for other players at 3x cost; buying gives a short buff (attack, defense, genie minion, attack+defense, or +1 charm) unless it breaks (`buyN`%). Trades count toward the "Traders" Hall of Fame.
- Many daily flags (fishing, drinks, shore visits, searches) reset at `newday-runonce`; pole and DK trade count reset at dragon kill.

## Settings
| Setting | Description | Default |
|---|---|---|
| ruler | Ruler of this kingdom | King Arthur |
| dockdks | Minimum DKs to go to the docks | 1 |
| limitloc | Docks only in one forest | 0 |
| oceanloc | Docks location if limited | game's village name |
| interface | Disable the graphics interface | 0 |
| pictures | Disable pictures | 0 |
| fishingpole | Price of a fishing pole | 500 |
| fishingbait | Price of nightcrawlers per day | 25 |
| dockfish | Biggest fish caught on the dock (oz) | 0 |
| dockfishangler | Who caught the biggest dock fish | (empty) |
| fishmin | Ounces caught needed to fish on the Corinth | 500 |
| captaincrouton | Who caught Captain Crouton | (empty) |
| croutongold | Gold reward for Captain Crouton | 100000 |
| croutongems | Gem reward for Captain Crouton | 25 |
| price1 / price2 / price3 / price4 | Ale / Mead / Rum / Salty Dog price per level | 10 / 15 / 20 / 25 |
| round | Patrons in the bar when buying a round | 25 |
| inport | Game days between Luckstar visits | 1 |
| cookgold | Gold the ship's cook has (flavour) | 1000 |
| xgold | Xavicon reward: gold (0 disables) | 5000 |
| xgems | Xavicon reward: gems (0 disables) | 10 |
| xweapon | Xavicon reward: wand (attack 20) | 1 |
| xarmor | Xavicon reward: robe (defense 20) | 1 |
| freepil | Last person to free Pilinoria | (empty) |
| tradeperdk | Trades allowed per DK | 5 |
| tradelevel | Minimum level to trade (1-15) | 6 |
| item1-item5 | Trade item names | Glass Goblet, Hand Woven Rug, Exotic Wood Sculpture, Sheepskin Drum, Bead Necklace |
| cost1-cost5 | Trade item gold cost (0 disables) | 200, 1000, 300, 250, 500 |
| chance1-chance5 | % chance the dock store rejects the item as junk | 5, 10, 6, 7, 7 |
| buy1-buy5 | % chance a store purchase gives no buff | 10, 10, 5, 5, 5 |
| avail1-avail5 | Number in the store now | 0 |
| tocome1-tocome5 | Number arriving next day | 0 |
| tradehof | Use the Trade HoF | 1 |
| nosuper | Exclude superusers from the HoF | 0 |
| perpage | Players per HoF page | 40 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| trades | Trades made (HoF) | 0 |
| user_interface | Disable the graphics interface | 0 |
| user_pictures | Disable the basic pictures | 0 |
| allprefs | Serialized quest state (decree pieces, fishing stats, flags, boss HP, trade item, ...) | (empty) |
| fishmap / travelmap / thronemap | Map state (view only) | (empty) |
| pqtemp | Temporary map position | |

## Hooks
- `forest`: Docks link.
- `newday`: clears bait, advances the decree healing, resets the outhouse.
- `dragonkill`: removes the fishing pole, resets DK trades.
- `newday-runonce`: per-account daily resets and countdowns; moves `tocome` stock to `avail`.
- `footer-hof`: decree piece link, Traders ranking link.
- `footer-bank`: notary link.
- `header-healer`: Paper Healing link.
- `allprefs`, `allprefnavs`: links for the Allprefs Editor.
- Event hook `forest`, chance 100.

## Database & files
- No tables; all state is in the serialized `allprefs` pref.
- Code in `modules/oceanquest/` (docks, fishing, sailing, island, Pilinoria, throne, fights in `oceanquest_func.php`, HoF, dohook/). Images (map tiles, ship, notarized/recovered pictures) in `modules/oceanquest/images/` and are referenced from there.

## Notes
- PHP 8: the forest event uses `case forest:` (bare constant, fatal on PHP 8), and the sea, fishing and throne maps call `implode($maze, ",")` with the old argument order (fatal on PHP 8).
- `op=explore` requires `modules/oceanquest/oceanquest_explore.php`, which is not in the package (dead link target; nothing visible links to it).
- Performance: `newday-runonce` loads and re-saves the prefs of every account, and each fishing leaderboard view unserializes every account's prefs. Slow on large servers.
- The superuser prefs editor (`op=superuser`) has no rights check of its own, so only the game's forced navigation keeps players out, and it needs `modules/allprefseditor.php`.
- The Captain Crouton news lines have no `%s`, so the catcher's name is missing.
- Traders HoF: `$total` is overwritten by a label before the paging check and `$session` is not global, so paging and own-row highlighting do not work; `nosuper` is never used.
- Pilinoria checks `dktrades > tradeperdk` while the Luckstar uses `>=`, allowing one extra trade per DK. The pier purchase page never checks the player's gold again.
- The Envoy title replaces the player's dragon-kill title. Xavicon's wand/robe give 20 attack/defense at any level.
