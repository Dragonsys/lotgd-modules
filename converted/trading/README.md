# Trading

`trading.php` · **Category:** PQcomp · **Version:** 3.0.1 · **Author:** Lonny Luberts

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A trading post in each village where players buy and sell twelve goods (Fox Pelts, Fish Eyes, Worms, Bat Wings, Eye of
Newt, Puppy Dog Tails, Frog Legs, Wort and Shrunken Heads for gold; Wool, Cloth and Leather for gems), carrying up to 50
items and making a limited number of trades a day. The goods are shown in the character stats. A forest event, "A Band of
Robbers", can take goods, gold or gems. Dragon kills empty the pack.

## Installing on Resurrection
1. Copy `trading.php` into the game's `modules/` folder. (The original is split into `trading.php` and the support files
   `lib/trading.php` and `lib/trading_event.php`; they are merged into this one file, so there is no support folder.)
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `trading` 3.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'trading'` to `resurrection_bundled_modules()` and
   `'trading' => '3.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Type | Default |
|---|---|---|---|
| trades | Trades a player may make each day | int | 20 |
| robberhp | The robbers' hitpoints as a multiple of the player's | enum | 1.5 |
| sellpercent | Percent of the posted price the post pays for goods sold for gold | int, 10 to 100 | 80 |
| singletown | Whether this is a single-town game (not used: the prices are fixed per town) | bool | 0 |

| Preference | Description | Type | Default |
|---|---|---|---|
| fox, fish, worms, bat, newt, dog, frog, wort, heads, wool, cloth, leather | Items carried of each good | int | 0 |
| dailytrades | Trades left today | int | 20 |
| encounter | The robbers' fight in progress (the forest's fight id) | view only | none |

## Changes from the original
- Version raised from 2.2 to 3.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 3.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/trading/trading.zip>). Nothing else changed from the tested 3.0.
- Added the entry guard; dropped the closing `?>`. The two support files are merged into the module and the code is table
  driven (one list of the goods). The credit link to pqcomp.com is dropped. The 24 per-player price and availability
  preferences, the `shop` preference and the undeclared `message` preference are dropped (see the next item).
- **The gem exploit is closed.** In the original the prices were rolled again for each player each time a player entered
  a town that was not the last one visited (and, in a one-town game, at every new day), and the three gem goods paid in
  gems. A player could buy Wool, Cloth or Leather with gems at one roll and sell it for more gems at the next, or move
  between towns for the same trick, and the gem total grew without limit. Now:
  - A good's price is a fixed number in its range drawn from the town's name and the good alone: the same for every
    player, every visit and every day. The goods on sale in a town on a day are drawn the same way (from the town, the
    good and the game day), at the original odds.
  - Gem goods are bought at the town's price and sold at the **lowest price the good ever has** (3, 3 and 4 gems), so a
    round trip can never make a gem. Gold goods are sold at `sellpercent` of the price (80% by default), so a round trip
    never gains (it loses about 20%; a good posted at 1 gold ties). The item page tells the player the buying and the selling price.
  - Resurrection has one village, so the post is a place to spend, not to earn: there is no profit in trading there. Prices
    follow the village's name, so renaming the village changes the prices once; goods carried across a rename are then
    sold at the new name's prices, a one-time effect that is at most one price range of a good (the loss per round
    trip stays for new purchases).
- **A trade is a POST.** Buying and selling were GET links; each is now a quantity box and a button in a form with the
  game's one-use action token (a scope each for buying and selling), whose context holds the town and the price. A bare
  GET shows the form; a form sent twice, a form from before a price change and a forged post change nothing. A form from
  before the day rolled over is refused, and the post's front page starts a due new day first. The quantity must be a
  whole number of at most 6 digits. A buy is cut to the room left in the pack of 50. Buying more than the player can pay
  for, or selling more than they carry, is told on the page and does not use up a trade.
- The trade runs in `resurrection_player_mutation()` with the module's preference rows locked, and checks again the
  trades left, that the good is on sale, the room, the gold or gems and the goods carried. The gold, gems and goods can
  never go below 0. Each trade is logged with `debuglog`.
- The check on the original's "heads" availability read the wrong roll; every good now uses its own.
- **The robbers' forest event** (see below). The "Give them what they want" robbery fixes two bugs: the gem loss read an
  undefined variable (a misspelling) and took 0 or 1 gem whatever the player had, and a player with 0 gold made the
  random call with a reversed range. A player with nothing to take loses nothing. `robberhp` had no default in the
  original, so a new install made robbers with no hitpoints; it now defaults to 1.5 times the player's.
- The pack lines in the character stats and the dragon kill reset (the goods are lost) are kept; the display still defers
  to the `backpack` module when that is active.

### The robbers' fight: handed to the forest
- The robbers are now an ordinary forest fight. "Fight" stores the robbers (level one above the player, attack and
  defense a few points above the player's, hitpoints as set) and offers "Fight the Band of Robbers"; the fight is then
  run by `forest.php` (the extra click). "Give them what they want" robs the player with no fight.
- Winning pays no gold, experience or gem and gives no extra forest fight for a flawless win (the original paid none);
  the forest's win page tells the player they beat the robbers.
- **Losing is the forest's loss.** The forest kills a defeated player, takes all their gold and some experience, as for
  any forest monster; the original robbed the player and let them live. The robbers then also take goods, or gems, as in
  the original. The loss is announced in the news.
- A mark kept in the `encounter` preference tells the two forest hooks that the fight is the robbers'; it is cleared at
  a win or loss, and at the new day when no robbers' fight is stored any more (for example after running away).

## Limits on Resurrection
- A defeat now kills (see above); the original's "robbed but alive" outcome cannot be kept in a forest fight.
- `singletown` and the per-town idea of the original are replaced by prices that follow the village's name; the setting is
  kept so an old configuration loads, and does nothing.
- The goods list and prices are fixed in the module's code (`trading_goods()`); changing them means editing the file.

## Original
The unconverted module and its documentation: [`modules/trading.php`](../../modules/trading.php),
[`modules/lib/trading.php`](../../modules/lib/trading.php), [`modules/lib/trading_event.php`](../../modules/lib/trading_event.php),
[`docs/modules/trading.md`](../../docs/modules/trading.md).
