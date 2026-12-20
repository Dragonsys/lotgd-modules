# Configurable Questing Module

`classic-lotgd/questing.php` · **Category:** Questing · **Version:** 1.0 · **Author:** Jeremy Darling
**Requires:** Multiple Cities (`cities`) must be installed
**Source:** NB-Core/modules, _old_dragonprime_snapshot (YourFirstModule.zip)

## Summary
Example code from an unfinished module-writing tutorial ("Developing a LotGD Module", 2nd draft). It does not work: the file contains a syntax error and will break any page that loads it. Do not install it; keep it only as tutorial material.

## Resurrection compatibility
**Not planned for conversion.** It has a PHP parse error and is an unfinished example.

## What it does
Intended behaviour (as written in the code and the tutorial):
- A forest event where a "quest master" elf offers a quest ("Ask about a Quest") or lets the player run away.
- Two hard-coded quests: kill a creature that stole an item (reward 900 gold, completed with a 29% chance (roll 21–49 of 100) on any battle victory) or travel to a random city (reward 1 gem, completed on reaching that village).
- The tutorial (`modules/questing/Building a module.htm` with `style.css`) walks through building this module step by step.

## Settings
None declared (the code reads and writes `CurrentQuest` and `VillageName` as module settings).

## Player preferences
| Preference | Description | Default |
|---|---|---|
| CurrentQuest | Current user quest | (empty) |
| VillageName | Village to travel to | (empty) |

## Hooks
- `battle-victory`: intended to complete the creature quest.
- `village`: intended to complete the travel quest.
- Event hook `forest`: chance 100, the quest master encounter.

## Database & files
- No tables.
- `modules/questing/Building a module.htm` and `modules/questing/style.css`: the tutorial document (not loaded by the game).

## Notes
- `swtich($hookname){` and `swtich($type){` (misspelt `switch`) are PHP parse errors; the module file cannot be loaded at all, and the module manager page that includes it will fail.
- Even with that fixed it would not work: the `$quests` array is never made global inside functions; quest state is kept in module *settings* (shared by all players) while the declared storage is prefs; `questing_HandleVitory()` evals an undefined `$quest`; `runevent` uses `$session` without `global`; quest rewards are stored as PHP strings run through `eval()`.
- The pref declarations lack a type (`"Current user quest|"`).
