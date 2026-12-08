# Basic Training

`improbable-island/modules/basictraining.php` · **Category:** Improbable · **Version:** 2009-02-21 · **Author:** Dan Hall
**Requires:** None
**Source:** lotgd-archivist/Improbable-Island

## Summary
Improbable Island's new-player tutorial: Corporal Punishment, a shouting drill sergeant in NewHome, explains the game's stats, stamina, items, travel and the FailBoat. The text is written entirely for Improbable Island and would be wrong on any other server.

## What it does
- **New players:** on a new day, until the player has visited, the `village.php` and `news.php` navs are blocked and a "Get on with it" link sends them to Basic Training.
- **First visit:** an introduction that teaches keyboard hotkeys (press F), then a talk about hitpoints, stamina, requisition, banking and buying weapons. Visiting sets the `visited` pref.
- **Later visits:** a village nav "Basic Training" in NewHome only (hook condition `location == "NewHome"`) opens a menu of questions: the Improbability Drive, objective, the head-up display (level, hitpoints, attack, defence, stamina, requisition, cigarettes, experience, new day, weapons and armour, buffs), mounts, food and drink, the FailBoat, combat, travel, backpack and bandolier.
- **"Why do you shout so much":** a random shouting match; each round increments the `shoutingmatch` pref. It was meant to award the "Sore Throat" medal after 10 rounds.
- All pages are flavour text only; no costs, rewards or stat changes.

## Settings
None.

## Player preferences
| Preference | Description | Default |
|---|---|---|
| shoutingmatch | Length of the player's shouting match with Corporal Punishment | 0 |

The `visited` pref is used but its declaration is commented out, so it is not shown in the pref editor.

## Hooks
- `village` (only when location is "NewHome") – adds the Basic Training nav under the fight nav heading.
- `newday` – until visited, blocks the village and news navs and adds "Get on with it".

## Database & files
None.

## Notes
- Text refers to Improbable Island content (stamina system, iitems backpack/bandolier, Sheila's Shack, the FailBoat, Kittania, Improbable Central). Mechanically the module only needs a village called "NewHome", so it would run on stock core, but the content would not match.
- The medal check is wrong: `is_module_active("medals" && get_module_pref("shoutingmatch")>=10)` passes a boolean to `is_module_active`, so the medal is never awarded.
- Because `visited` is undeclared, an admin cannot reset it from the user editor.
