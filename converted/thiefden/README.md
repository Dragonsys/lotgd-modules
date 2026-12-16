# The Thieves Den and Upstairs

`thiefden.php` · **Category:** Inn · **Version:** 2.0.1 · **Author:** Sneakabout

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
After renting a room, or after the bartender's list of rooms upstairs, the inn offers to prowl the corridors for a
forest fight. Ten things can happen: Randall's hidden room (if the lock can be picked), Cedrik's storeroom (a
drunken gamble, with or without a key bought from Randall), angry bodyguards, a diary that raises or dung that lowers
charm, and a guard who has to be fought for the gold in a room. Randall sells thieves training in the Thieving Skills
specialty, a storeroom key, potions of concealment, vials of poison, a Truesight Gem (35% more gold from creatures for a
day) and, for gems and gold, extra player fights with a hard morning after.

## Installing on Resurrection
1. Copy `thiefden.php` into the game's `modules/` folder.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `thiefden` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'thiefden'` to `resurrection_bundled_modules()` and
   `'thiefden' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it. The Thieving Skills specialty
   (`specialtythiefskills`) is needed for training and for picking the lock; the `drinks` module is optional.

## Settings
| Setting | Description | Type | Default |
|---|---|---|---|
| traintimes | Trainings a player may buy each day | int | 3 |
| traincost | Gold per level of Thieving Skills for one training (the lower limit; a roll of 1 to 2 times it) | int | 200 |
| storelockcost | Gold per player level for the storeroom key | int | 500 |
| inviscost | Gems for a potion of concealment | int | 10 |
| poisoncost | Gems for a vial of poison | int | 8 |
| dkclear | Potions, vials and the key are lost at a dragon kill | bool | 1 |
| truegemcost | Gems for the Truesight Gem | int | 15 |
| pvpdrug | Randall sells extra player fights | bool | 1 |
| pvpdruggemcost | Gems for one dose | int | 4 |
| pvpdruggoldcost | Gold for one dose | int | 1500 |
| pvpdrugbuff | Rounds of the morning-after penalty per dose | int | 35 |
| pvpdrugamount | Doses a player may take each day | int | 2 |

| Preference | Description | Type | Default |
|---|---|---|---|
| hastrained | Trainings bought today | int | 0 |
| invispotions | Potions of concealment held | int | 0 |
| poisonvials | Vials of poison held | int | 0 |
| storekey | The player holds the storeroom key | bool | 0 |
| truegem | The player holds a Truesight Gem (today) | bool | 0 |
| pvpdrugs | Doses taken today | int | 0 |
| shopdoor | Randall's door stands open (shown only; set while a visit lasts) | int | 0 |
| encounter | The forest encounter id of the guard fight in progress (shown only) | string | (empty) |

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/thiefden/thiefden.zip>). Nothing else changed from the tested 2.0.
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Added the entry guard; dropped the closing `?>`. Every setting and preference call names the module. Two new
  preferences, `shopdoor` and `encounter`, are shown but not editable.
- **Everything that changes the player is a POST.** 1.1.2 did it on the GET of a link: prowling, the storeroom, every
  purchase and the potion's use. Each is now a button in a form with the game's one-use action token (scope
  `thiefden-<action>`), and the form is tied to the things it depends on (the player's level, forest fights, trainings,
  the key, the gem, the doses, the goods held, the open door). The change runs in `resurrection_player_mutation()` with
  the module's preference rows locked, and checks again what the page checked. A bare GET of any of these shows the page
  it comes from; a form sent twice, a stale form and a forged post change nothing. A form from before a new day is refused.
- **Prowling.** The forest fight is spent in the same step as the roll, and never below 0. In 1.1.2 the page text was
  written before `page_header()`; the pages are now in order. Rolls 7 (bodyguards) and 10 (a guard) are logged with
  `debuglog`; the hitpoints after the bodyguards are 1 and the gold 0, as before.
- **Randall's room has a door.** The shop pages could be visited directly by anyone, with the lock never picked. The lock
  now sets a `shopdoor` preference that every shop page and purchase requires; it is cleared when the player goes to
  the village (the shop's only exit), at the new day and at a dragon kill. A direct visit with the door shut is refused.
- **The storeroom.** The key is used up when the storeroom is entered, as the original's text says. The "thrown out"
  outcome with the key set the Break-in module's "guilt" marker without asking whether that module is there; it is now
  set only while that module is on, like the other thrown-out outcomes. Hitpoints stay whole numbers and never go below
  1 (2 when thrown out, as the original), forest fights never go below 0, drunkenness is set to 100 only while the
  `drinks` module is on, and the move to a random location after a blackout (`array_rand()` on the places that
  `validforestloc` supplies, an error on PHP 8 when there are none) happens only where something supplies them (see Limits).
- **Training.** A fourth training a day was possible (`<=` against the daily limit); it is now `<`. The price is rounded to
  whole gold. A player of skill above 35, who was charged and taught nothing, is told there is nothing more to teach and
  is not charged. Training is offered, as in the original, to thieves only; the skill line comes from the specialty
  module and is shown after the lecture.
- **Truesight Gem.** The buy test compared the gem price with the player's gold, so a player with gold but too few gems
  could be taken below 0 gems. It now checks gems. The `creatureencounter` hook that adds the 35% gold was written but
  never registered; it is now, and the bonus is a whole number of gold.
- **The strange powder.** The "no more today" test compared the doses taken with a preference that does not exist; it now
  uses the `pvpdrugamount` setting. The purchase checked gold only, and could take the gems below 0; it checks both
  gems and gold. The price text printed a raw `%s`; the prices show as numbers. The new-day penalty never takes the
  forest fights below 0, and the buff lasts `pvpdrugbuff` rounds per dose.
- **Potions and vials are used before a fight.** In 1.1.2 they were entries added to the fight menu by the
  `fightnav-specialties` and `apply-specialties` hooks. Resurrection's fight form builds its own list of specialty
  abilities and does not fire those hooks (see Limits). The forest page now shows "Use Randall's Goods" while a player holds
  some; the page lists the counts and has a button for each. Using one applies the same buff (invisibility: 6 rounds, the
  enemy's attack 0; poison: 3 rounds, attack x2.5) to the next fight and takes one from the stock. A buff already on
  the player is not replaced and the item is kept.
- **The dragon-kill hook now fires.** 1.1.2 listened for `dragonkilltext`, which Resurrection does not run; the module
  now uses `dragonkill`. It clears the potions, vials and key when `dkclear` is on, and always shuts Randall's door.
- **The guard's fight is handed to the forest.** In 1.1.2 the guard (roll 10) was fought inside the module, with its own
  fight pages and its own result. Resurrection's forest combat will not run a module's own fight loop. Now the prowl
  stores the guard as an ordinary forest fight (type `forest`, a fresh encounter id, creature "Inn Guard" with the
  player's level, 80% of their maximum hitpoints, attack and defense, the original's sword and its death line) after the
  forest's own check that the player may start a fight. If that check fails nothing is stored and the player slips
  into a side passage and loses the guard in the maze instead. The player gets one link, "Fight the guard", to the forest's fight page, which shows the
  guard with the normal Fight and Run buttons.
  - Run is now possible (1 in 3 succeeds); the original gave no way to run. A flight ends the fight with no reward and no penalty.
  - A win is paid by the module's `battle-victory` hook: between 90 gold and 100 times the player's level in gold (as the original),
    with the original's text; the guard carries 0 gold and 0 experience, so the forest adds nothing, and its random gem is
    suppressed through `alter-gemchance` (the chance becomes 1 in 2147483647). The win page also says "You have slain Inn Guard!".
  - A flawless win gives no extra turn (the original gave none); the fight carries the forest's `denyflawless` text.
  - A loss is the forest's death: the forest's rules for gold, experience (the `forestexploss` setting, 10% by default) and its news line apply. The
    original's own text "the guard takes your gold" is shown as the guard's win line.
  - The extra click: the original ran the first round when its "fight" link was pressed; now the link opens the fight page and the first round is the Fight button there.
  - A stale `encounter` preference is cleared at the new day, unless that fight is still stored.
  - The guard's `creatureid` is 2147483647 and has no row in the creatures table.
- The `thiefshop` hook (other modules may add items to Randall's shop menu) still runs.

## Limits on Resurrection
- **The Break-in module (`breakin`) is not part of Resurrection** (it is a Hard-plan module). The extra "Prowl the
  Corridors" link on its "force the lock" page appears only where that module is active; here it never does. The
  storeroom's "guilt" marker for `breakin` is written only where the module is active.
- **Potions and vials cannot be chosen in the middle of a fight** (the fight menu is Resurrection's own); they are used
  from "Use Randall's Goods" in the forest before the fight, and last as long as their buff does.
- **The storeroom's new location.** Waking up elsewhere after the storeroom needs the `validforestloc` hook, which only
  the Cities module fills (it is not in Resurrection). Without it the player stays where they are.
- **The guard fight is a forest fight**, with the forest's rules for death, news, gold and experience (above), and one more click.
- The hooks `fightnav-specialties` and `apply-specialties` of 1.1.2 are not registered here; they would never fire.
- With `drinks` off the "blotto" outcomes still apply their buff, but no drunkenness is recorded.

## Original
The unconverted module and its documentation: [`modules/thiefden.php`](../../modules/thiefden.php),
[`docs/modules/thiefden.md`](../../docs/modules/thiefden.md).
