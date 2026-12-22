# Stadtmauer-Geheimgang (City Wall Secret Passage)

`classic-lotgd/geheimgang.php` · **Category:** Stadttor · **Version:** 1.0 · **Author:** BansheeElhayn
**Requires:** stadttor (V1.7 by Apollon und BansheeElhayn)
**Source:** stadttor-pack.zip from dragonprime-reborn.ca

## Summary
German-language add-on for the Stadttor (city gate) module: while sneaking along the city wall, the player may find a secret passage and walk it step by step, finding gold, gems, treasure chests, a wall ghost to fight, or a deadly rolling boulder. It has a PHP 8 fatal error and a bug that permanently raises the player's attack and defence by 5 every time the ghost fight starts.

## Resurrection compatibility
**Not planned for conversion.** I decided not to convert this one. It is an add-on for the Stadttor pack, which is not planned either.

## What it does
- **Entry**: on the Stadttor wall-sneaking page (`mauer_nav`), a 1-in-4 chance per view of "a loud click" with a link **Näher untersuchen** (investigate), once per day. The player can step in (**Weiter im Gang**) or back out to the wall.
- **Walking**: each step (up to `maxschritte`, default 10) rolls 1–50:
  - 37/50 nothing.
  - 3/50 gold: 10–100 x level.
  - 2/50 one gem.
  - 2/50 sewage splash: +1 odor if the `odor` module is active, otherwise "lose a charm point".
  - 2/50 slip: HP x0.95 and a 1/3 chance of a message about losing gold.
  - 1/50 treasure chest: open or leave. Opening: 3/10 gold (100–500 x level), 2/10 3 gems, 1/10 wall ghost fight, 2/10 cobwebs, 1/10 "legendary Dragon Armor" (armour defence set to 16, value 20000, plus the difference added to defence), 1/10 "legendary Dragon Sword" (weapon damage 16, value 20000). The armour/sword are only taken if better than the current one; a news line is posted. If the `customeq` module has a custom name set, the item keeps its old name.
  - 1/50 wall ghost (**Mauergeist**): fight a creature of level+1 with `minleben`–`maxleben` x level HP (+10 per DK if `dk` is on). Win: +5% experience, news line. Lose: death, all gold lost, -10% experience, any bounty on the player is forfeited to the treasury.
  - 1/50 black cat: 4/6 nothing, 1/6 Puss in Boots gives 2 extra free travels today (`cities` module `traveltoday`), 1/6 a hole to follow the cat. Following leads to the village well (village), a cave in the forest with hints about the chests, or (if the `burg` module is active) the castle courtyard.
  - 1/50 rolling boulder: instant death, all gold lost, -10% experience, bounty forfeited.
- At the end of the passage the player comes out on the wall again and is done for the day.
- All text is German.

## Settings
| Setting | Description | Default |
|---|---|---|
| maxschritte | Steps the player must take to reach the end of the passage | 10 |
| minleben | Wall ghost minimum hitpoints per player level | 10 |
| maxleben | Wall ghost maximum hitpoints per player level | 15 |
| dk | Wall ghost gets stronger with each of the player's DKs (+10 HP per DK) | Yes |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| heutebetreten | Has entered the passage today | No |
| schritte | Steps taken in the passage | 10 |

## Hooks
- `mauer_nav` (from stadttor): random "click" link.
- `mauer_beschreibung` (from stadttor): adds a line to the wall description.
- `newday`: resets `heutebetreten` and sets `schritte` to 1.

## Database & files
Reads the core `bounty` table (sums open bounties on the player; marks them paid on death). Sets the `vonmodul` pref of `stadttor`. Optionally uses prefs of `odor`, `cities`, `customeq` and links to `burg`.

## Notes
- **PHP 8:** the bounty loop reads `$row[amount]` (bare word) at the start of every page of the module; on PHP 8 this is a fatal error, so the passage cannot be used.
- **Bug (stat inflation):** the ghost is built with `"creatureattack"=>$session['user']['attack']+=5` and the same for defence, which permanently adds 5 attack and 5 defence to the player every time a ghost fight starts.
- The sewage result decrements `$session['user']['charme']` (typo; no such field), so charm is never lost; with `odor` active it reads the odor *setting* instead of the player's pref.
- The slip result announces lost gold but never subtracts it.
- The Dragon Armor/Sword set item value to 20000, which can be sold back at the armour/weapon shop for a large amount of gold.
- `sql_error()` in the bounty query's `or die()` is not a core function.
- New players have `schritte` = 10 until their first new day, so their first walk is only one step.
- Source is ISO-8859-1 encoded; German umlauts will be garbled on a UTF-8 server unless converted.
